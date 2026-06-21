<template>
  <div class="min-h-screen bg-gray-50 py-10 px-4">
    <div class="max-w-6xl mx-auto">
      <!-- Header -->
      <div class="text-center mb-10">
        <h1 class="text-4xl font-bold text-gray-800 mb-2">Donation Campaigns</h1>
        <p class="text-gray-500 text-lg">Support causes that matter to you</p>
      </div>

      <!-- Stats Cards -->
      <div v-if="!loading && !error" class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
          <p class="text-gray-500 text-sm font-medium">Active Campaigns</p>
          <p class="text-3xl font-bold text-blue-600">{{ campaigns.length }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
          <p class="text-gray-500 text-sm font-medium">Total Raised</p>
          <p class="text-3xl font-bold text-green-600">€{{ totalRaised }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
          <p class="text-gray-500 text-sm font-medium">Total Goal</p>
          <p class="text-3xl font-bold text-purple-600">€{{ totalGoal }}</p>
        </div>
      </div>

      <!-- Search & Filter Controls -->
      <div v-if="!loading && !error" class="bg-white rounded-lg shadow p-6 mb-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Search Campaigns</label>
            <input
              v-model="searchQuery"
              type="text"
              placeholder="Search by campaign name..."
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Sort By</label>
            <select
              v-model="sortBy"
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
              <option value="newest">Newest</option>
              <option value="most-funded">Most Funded</option>
              <option value="closest">Closest to Goal</option>
              <option value="newest-first">Least Funded</option>
            </select>
          </div>
        </div>
      </div>

      <!-- Loading & Error States -->
      <div v-if="loading" class="text-center text-gray-500 py-12">Loading campaigns...</div>
      <div v-else-if="error" class="text-center text-red-500 py-12">{{ error }}</div>

      <!-- Campaigns Grid -->
      <div v-else>
        <p class="text-gray-500 mb-4">Showing {{ filteredCampaigns.length }} campaign(s)</p>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          <div
            v-for="campaign in filteredCampaigns"
            :key="campaign.id"
            class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-all cursor-pointer transform hover:-translate-y-1"
            @click="router.push('/campaigns/' + campaign.id)"
          >
            <!-- Campaign Image -->
            <div v-if="campaign.image_url" class="w-full h-48 bg-gray-200 overflow-hidden">
              <img
                :src="campaign.image_url"
                :alt="campaign.title"
                class="w-full h-full object-cover"
                @error="campaign.image_url = ''"
              />
            </div>
            <div v-else class="w-full h-48 bg-gradient-to-br from-blue-400 to-purple-400 flex items-center justify-center hover:from-blue-500 hover:to-purple-500 transition-all">
              <span class="text-white text-5xl">💛</span>
            </div>

            <!-- Campaign Info -->
            <div class="p-6">
              <h2 class="text-xl font-semibold text-gray-800 mb-2 line-clamp-2">{{ campaign.title }}</h2>
              <p class="text-gray-500 text-sm mb-4 line-clamp-2">{{ campaign.description || 'No description provided.' }}</p>

              <!-- Progress bar with percentage -->
              <div class="mb-3">
                <div class="flex justify-between mb-1">
                  <span class="text-sm font-medium text-gray-700">€{{ campaign.current_amount }}</span>
                  <span class="text-sm font-medium text-gray-600">{{ progressPercent(campaign) }}%</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-3">
                  <div
                    class="bg-gradient-to-r from-green-400 to-blue-500 h-3 rounded-full transition-all"
                    :style="{ width: progressPercent(campaign) + '%' }"
                  ></div>
                </div>
                <p class="text-xs text-gray-500 mt-1">Goal: €{{ campaign.goal_amount }}</p>
              </div>

              <!-- Donate Button -->
              <button
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 rounded-lg transition"
                @click.stop="router.push('/campaigns/' + campaign.id)"
              >
                View & Donate
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed, watch } from 'vue'
import { useRouter } from 'vue-router'
import axios from '../utils/axios.js'

const router = useRouter()
const campaigns = ref([])
const loading = ref(true)
const error = ref('')
const searchQuery = ref('')
const sortBy = ref('newest')

let searchDebounce = null

// Fetch campaigns from the backend, optionally filtered by a server-side search term
const fetchCampaigns = async (search = '') => {
  loading.value = true
  error.value = ''
  try {
    const params = new URLSearchParams({ page: '1', limit: '100' })
    if (search.trim()) params.set('search', search.trim())
    const response = await axios.get('/campaigns?' + params.toString())
    // Handle both old and new response formats
    campaigns.value = response.data.data || response.data.campaigns || []
  } catch (err) {
    error.value = 'Failed to load campaigns.'
  } finally {
    loading.value = false
  }
}

onMounted(() => fetchCampaigns())

// Re-query the backend (debounced) when the search box changes, so search works
// across all campaigns rather than only the ones already loaded on the page.
watch(searchQuery, (q) => {
  clearTimeout(searchDebounce)
  searchDebounce = setTimeout(() => fetchCampaigns(q), 300)
})

// Calculate percentage for the progress bar, capped at 100%
const progressPercent = (campaign) => {
  if (!campaign.goal_amount) return 0
  return Math.min((campaign.current_amount / campaign.goal_amount) * 100, 100)
}

// Filter campaigns by search query
const searchedCampaigns = computed(() => {
  if (!searchQuery.value.trim()) return campaigns.value
  return campaigns.value.filter((campaign) =>
    campaign.title.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
    campaign.description.toLowerCase().includes(searchQuery.value.toLowerCase())
  )
})

// Sort campaigns based on selected sort option
const filteredCampaigns = computed(() => {
  const sorted = [...searchedCampaigns.value]

  switch (sortBy.value) {
    case 'most-funded':
      return sorted.sort((a, b) => b.current_amount - a.current_amount)
    case 'closest':
      return sorted.sort((a, b) => {
        const aPercent = progressPercent(a)
        const bPercent = progressPercent(b)
        return bPercent - aPercent
      })
    case 'newest-first':
      return sorted.sort((a, b) => a.current_amount - b.current_amount)
    default: // newest
      return sorted.sort((a, b) => new Date(b.created_at) - new Date(a.created_at))
  }
})

// Calculate total raised and goal
const totalRaised = computed(() => {
  return campaigns.value.reduce((sum, c) => sum + parseFloat(c.current_amount || 0), 0).toFixed(2)
})

const totalGoal = computed(() => {
  return campaigns.value.reduce((sum, c) => sum + parseFloat(c.goal_amount || 0), 0).toFixed(2)
})
</script>