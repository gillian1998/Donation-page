<!--
  Note: This component is simplified for demonstration purposes.
  In a production application, this would typically be broken down into smaller,
  reusable components (e.g., Card, LoadingSpinner, UserInfo, etc.).
-->
<template>
  <div class="min-h-screen flex items-center justify-center bg-gray-50">
    <div class="max-w-md w-full bg-white shadow-md rounded-lg p-8">
      <h1 class="text-2xl font-bold mb-6 text-center">Welcome</h1>

      <div v-if="authStore.user" class="text-center">
        <p class="text-green-600 font-semibold">You are logged in!</p>
        <p class="mt-2 text-gray-600">{{ authStore.user.email }}</p>
        <button
          @click="handleLogout"
          class="mt-4 bg-red-600 text-white py-2 px-4 rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 cursor-pointer"
        >
          Logout
        </button>
      </div>

      <div v-else class="text-center">
        <p class="text-gray-600">You are not logged in.</p>
        <router-link
          to="/login"
          class="mt-4 inline-block text-blue-600 hover:text-blue-800 underline"
        >
          Go to Login
        </router-link>
      </div>

    </div>
  </div>
</template>

<script setup>
import { onMounted } from "vue";
import { useRouter } from "vue-router";
import { useAuthStore } from "../stores/auth.js";

const router = useRouter();
const authStore = useAuthStore();

onMounted(async () => {
  if (authStore.token) {
    try {
      await authStore.fetchCurrentUser();
    } catch (err) {
      if (err.response?.status === 401) {
        authStore.logout();
      }
    }
  }
});

const handleLogout = () => {
  authStore.logout();
};
</script>