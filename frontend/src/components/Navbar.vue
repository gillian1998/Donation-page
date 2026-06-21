<template>
  <nav class="bg-white shadow-sm border-b border-gray-200">
    <div class="max-w-5xl mx-auto px-4 py-3 flex items-center justify-between">

      <!-- Logo -->
      <router-link to="/" class="text-xl font-bold text-gray-800 hover:text-blue-600">
        💛 Donation Page
      </router-link>

      <div class="flex items-center gap-6">

        <!-- Always visible -->
        <router-link to="/campaigns" class="text-gray-600 hover:text-blue-600 font-medium text-sm">
          Campaigns
        </router-link>

        <!-- Admin only -->
        <router-link
          v-if="authStore.isAdmin()"
          to="/admin"
          class="text-gray-600 hover:text-blue-600 font-medium text-sm"
        >
          Admin
        </router-link>

        <!-- Regular users only -->
        <router-link
          v-if="authStore.user && !authStore.isAdmin()"
          to="/my-donations"
          class="text-gray-600 hover:text-blue-600 font-medium text-sm"
        >
          My Donations
        </router-link>

        <!-- Logged in -->
        <template v-if="authStore.user">
          <span class="text-sm text-gray-500">{{ authStore.user.email }}</span>
          <button
            @click="handleLogout"
            class="text-sm bg-red-500 text-white px-3 py-1.5 rounded-md hover:bg-red-600"
          >
            Logout
          </button>
        </template>

        <!-- Logged out -->
        <template v-else>
          <router-link
            to="/login"
            class="text-sm bg-blue-600 text-white px-3 py-1.5 rounded-md hover:bg-blue-700"
          >
            Login
          </router-link>
        </template>

      </div>
    </div>
  </nav>
</template>

<script setup>
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth.js'

const router = useRouter()
const authStore = useAuthStore()

const handleLogout = () => {
  authStore.logout()
  router.push('/')
}
</script>