<template>
  <div class="min-h-screen bg-gray-50 py-10 px-4">
    <div class="max-w-4xl mx-auto">
      <h1 class="text-3xl font-bold text-gray-800 mb-2">My Donations</h1>
      <p class="text-gray-500 mb-8">All donations you've made.</p>

      <!-- Stats Cards -->
      <div v-if="!loading && donations.length > 0" class="grid grid-cols-3 gap-4 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
          <p class="text-gray-500 text-sm">Total Donated</p>
          <p class="text-3xl font-bold text-green-600">€{{ totalDonated }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
          <p class="text-gray-500 text-sm">Donations Made</p>
          <p class="text-3xl font-bold text-blue-600">{{ donations.length }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
          <p class="text-gray-500 text-sm">Campaigns Supported</p>
          <p class="text-3xl font-bold text-purple-600">{{ uniqueCampaigns }}</p>
        </div>
      </div>

      <!-- Empty State -->
      <div v-if="loading" class="text-gray-500 text-center py-12">Loading...</div>
      <div v-else-if="error" class="text-red-500 text-center py-12">{{ error }}</div>
      <div v-else-if="donations.length === 0" class="bg-white rounded-xl shadow p-12 text-center">
        <p class="text-gray-400 mb-4">You haven't made any donations yet.</p>
        <router-link to="/campaigns" class="text-blue-600 hover:underline font-medium">Browse campaigns →</router-link>
      </div>

      <!-- Donations List -->
      <div v-else class="space-y-4">
        <div v-for="donation in donations" :key="donation.id"
          class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-green-500">
          <div class="flex justify-between items-start mb-3">
            <div>
              <p class="font-semibold text-gray-800 text-lg">{{ getCampaignName(donation.campaign_id) }}</p>
              <p class="text-sm text-gray-500">Campaign ID: {{ donation.campaign_id }}</p>
            </div>
            <span class="text-green-600 font-bold text-xl">€{{ donation.amount }}</span>
          </div>
          <p v-if="donation.message" class="text-gray-600 text-sm mb-2">{{ donation.message }}</p>
          <p class="text-xs text-gray-400">{{ formatDate(donation.created_at) }}</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import axios from '../utils/axios.js'

const donations = ref([])
const campaigns = ref([])
const loading = ref(true)
const error = ref('')

const totalDonated = computed(() => {
  return donations.value.reduce((sum, d) => sum + parseFloat(d.amount), 0).toFixed(2)
})

const uniqueCampaigns = computed(() => {
  return new Set(donations.value.map(d => d.campaign_id)).size
})

const getCampaignName = (campaignId) => {
  const campaign = campaigns.value.find(c => c.id === campaignId)
  return campaign ? campaign.title : `Campaign #${campaignId}`
}

const formatDate = (dateStr) => {
  const date = new Date(dateStr)
  return date.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' })
}

onMounted(async () => {
  try {
    const [donationsRes, campaignsRes] = await Promise.all([
      axios.get('/donations/my'),
      axios.get('/campaigns?limit=100')
    ])
    donations.value = donationsRes.data.donations || []
    campaigns.value = campaignsRes.data.data || []
  } catch (err) {
    error.value = 'Failed to load your donations.'
  } finally {
    loading.value = false
  }
})
</script>