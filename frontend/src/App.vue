<template>
  <Navbar />
  <router-view />
</template>

<script setup>
import { onMounted } from 'vue'
import Navbar from './components/Navbar.vue'
import { useAuthStore } from './stores/auth.js'

const authStore = useAuthStore()

// On page load/refresh: if a token is still stored, re-load the current user
// so their role (and the role-based UI/guards) survive a refresh.
onMounted(() => {
  if (authStore.isLoggedIn() && !authStore.user) {
    authStore.fetchCurrentUser().catch(() => authStore.logout())
  }
})
</script>