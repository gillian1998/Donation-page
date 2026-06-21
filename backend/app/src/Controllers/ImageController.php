<?php

namespace App\Controllers;

use App\Framework\Controller;

class ImageController extends Controller
{
    /**
     * Handle an image file uploaded from the admin's computer.
     * Saves the file inside public/uploads (served directly by nginx)
     * and returns the public URL so it can be stored as a campaign image_url.
     */
    public function upload()
    {
        try {
            // The file must arrive under the form field name "image"
            if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
                return $this->sendErrorResponse('No image uploaded or upload failed', 400);
            }

            $file = $_FILES['image'];

            // Reject files larger than 5MB
            if ($file['size'] > 5 * 1024 * 1024) {
                return $this->sendErrorResponse('Image too large (max 5MB)', 400);
            }

            // Validate the real MIME type and map it to a safe extension
            $allowed = [
                'image/jpeg' => 'jpg',
                'image/png'  => 'png',
                'image/webp' => 'webp',
                'image/gif'  => 'gif',
            ];
            $finfo = new \finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            if (!isset($allowed[$mime])) {
                return $this->sendErrorResponse('Unsupported file type. Use JPG, PNG, WEBP or GIF.', 400);
            }

            // Make sure the uploads folder exists inside the public web root
            $uploadDir = dirname(__DIR__, 2) . '/public/uploads';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }

            // Generate a random, collision-free filename (never trust the original name)
            $filename = bin2hex(random_bytes(8)) . '.' . $allowed[$mime];
            $target = $uploadDir . '/' . $filename;

            if (!move_uploaded_file($file['tmp_name'], $target)) {
                return $this->sendErrorResponse('Failed to save uploaded image', 500);
            }

            // Build the public URL the browser can load the image from
            $domain = getenv('DOMAIN') ?: 'http://localhost';
            return $this->sendSuccessResponse([
                'url' => rtrim($domain, '/') . '/uploads/' . $filename,
            ]);

        } catch (\Exception $e) {
            error_log('Image upload error: ' . $e->getMessage());
            return $this->sendErrorResponse('Error uploading image', 500);
        }
    }
}
