<template>
  <nav class="bg-white shadow-sm border-b border-gray-200">
    <div class="max-w-5xl mx-auto px-4 py-3 flex items-center justify-between">

      <!-- Logo -->
      <router-link to="/" class="text-xl font-bold text-gray-800 hover:text-blue-600" @click="menuOpen = false">
        💛 Donation Page
      </router-link>

      <!-- Hamburger button (mobile only) -->
      <button
        @click="menuOpen = !menuOpen"
        class="md:hidden text-gray-600 hover:text-blue-600 focus:outline-none"
        aria-label="Toggle menu"
      >
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path v-if="!menuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
          <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
      </button>

      <!-- Desktop links -->
      <div class="hidden md:flex items-center gap-6">
        <router-link to="/campaigns" class="text-gray-600 hover:text-blue-600 font-medium text-sm">Campaigns</router-link>
        <router-link v-if="authStore.isAdmin()" to="/admin" class="text-gray-600 hover:text-blue-600 font-medium text-sm">Admin</router-link>
        <router-link v-if="authStore.user && !authStore.isAdmin()" to="/my-donations" class="text-gray-600 hover:text-blue-600 font-medium text-sm">My Donations</router-link>

        <template v-if="authStore.user">
          <span class="text-sm text-gray-500">{{ authStore.user.email }}</span>
          <button @click="handleLogout" class="text-sm bg-red-500 text-white px-3 py-1.5 rounded-md hover:bg-red-600">Logout</button>
        </template>
        <template v-else>
          <router-link to="/login" class="text-sm bg-blue-600 text-white px-3 py-1.5 rounded-md hover:bg-blue-700">Login</router-link>
        </template>
      </div>
    </div>

    <!-- Mobile dropdown menu -->
    <div v-if="menuOpen" class="md:hidden border-t border-gray-200 px-4 py-3 flex flex-col gap-3">
      <router-link to="/campaigns" class="text-gray-600 hover:text-blue-600 font-medium text-sm" @click="menuOpen = false">Campaigns</router-link>
      <router-link v-if="authStore.isAdmin()" to="/admin" class="text-gray-600 hover:text-blue-600 font-medium text-sm" @click="menuOpen = false">Admin</router-link>
      <router-link v-if="authStore.user && !authStore.isAdmin()" to="/my-donations" class="text-gray-600 hover:text-blue-600 font-medium text-sm" @click="menuOpen = false">My Donations</router-link>

      <template v-if="authStore.user">
        <span class="text-sm text-gray-500">{{ authStore.user.email }}</span>
        <button @click="handleLogout" class="text-sm bg-red-500 text-white px-3 py-1.5 rounded-md hover:bg-red-600 w-full text-left">Logout</button>
      </template>
      <template v-else>
        <router-link to="/login" class="text-sm bg-blue-600 text-white px-3 py-1.5 rounded-md hover:bg-blue-700 inline-block" @click="menuOpen = false">Login</router-link>
      </template>
    </div>
  </nav>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth.js'

const router = useRouter()
const authStore = useAuthStore()
const menuOpen = ref(false)

const handleLogout = () => {
  authStore.logout()
  menuOpen.value = false
  router.push('/')
}
</script>