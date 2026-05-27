<template>
  <div class="min-h-screen bg-gray-50 py-10 px-4">
    <div class="max-w-3xl mx-auto">
      <h1 class="text-2xl font-bold text-gray-800 mb-2">My Donations</h1>
      <p class="text-gray-500 mb-6">All donations made with your account email.</p>

      <div v-if="loading" class="text-gray-500">Loading...</div>
      <div v-else-if="error" class="text-red-500">{{ error }}</div>
      <div v-else-if="donations.length === 0" class="text-gray-400">
        You haven't made any donations yet.
        <router-link to="/campaigns" class="text-blue-600 underline ml-1">Browse campaigns</router-link>
      </div>

      <ul v-else class="space-y-4">
        <li v-for="donation in donations" :key="donation.id"
          class="bg-white rounded-xl shadow-sm p-5 flex justify-between items-center">
          <div>
            <p class="font-semibold text-gray-800">Campaign #{{ donation.campaign_id }}</p>
            <p class="text-sm text-gray-400">{{ donation.message || 'No message' }}</p>
            <p class="text-xs text-gray-300 mt-1">{{ new Date(donation.created_at.date).toLocaleDateString() }}</p>
          </div>
          <span class="text-green-600 font-bold text-lg">€{{ donation.amount }}</span>
        </li>
      </ul>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from '../utils/axios.js'

const donations = ref([])
const loading = ref(true)
const error = ref('')

onMounted(async () => {
  try {
    const response = await axios.get('/donations/my')
    donations.value = response.data.donations
  } catch (err) {
    error.value = 'Failed to load your donations.'
  } finally {
    loading.value = false
  }
})
</script>