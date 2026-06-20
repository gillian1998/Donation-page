<template>
  <div class="min-h-screen bg-gray-50 py-10 px-4">
    <div class="max-w-4xl mx-auto">
      <h1 class="text-3xl font-bold text-center text-gray-800 mb-2">Donation Campaigns</h1>
      <p class="text-center text-gray-500 mb-8">Support a cause that matters</p>

      <div v-if="loading" class="text-center text-gray-500">Loading campaigns...</div>

      <div v-else-if="error" class="text-center text-red-500">{{ error }}</div>

      <div v-else class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div
          v-for="campaign in campaigns"
          :key="campaign.id"
          class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition cursor-pointer"
          @click="router.push('/campaigns/' + campaign.id)"
        >
          <!-- Campaign Image -->
          <div v-if="campaign.image_url" class="w-full h-40 overflow-hidden bg-gray-200">
            <img
              :src="campaign.image_url"
              :alt="campaign.title"
              class="w-full h-full object-cover"
            />
          </div>
          <div v-else class="w-full h-40 bg-gradient-to-br from-blue-400 to-purple-400 flex items-center justify-center">
            <span class="text-white text-4xl">💛</span>
          </div>

          <!-- Campaign Info -->
          <div class="p-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-2">{{ campaign.title }}</h2>
            <p class="text-gray-500 text-sm mb-4">{{ campaign.description || 'No description provided.' }}</p>

            <!-- Progress bar -->
            <div class="w-full bg-gray-200 rounded-full h-3 mb-2">
              <div
                class="bg-green-500 h-3 rounded-full transition-all"
                :style="{ width: progressPercent(campaign) + '%' }"
              ></div>
            </div>

            <div class="flex justify-between text-sm text-gray-600">
              <span>€{{ campaign.current_amount }} raised</span>
              <span>Goal: €{{ campaign.goal_amount }}</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import axios from '../utils/axios.js'

const router = useRouter()
const campaigns = ref([])
const loading = ref(true)
const error = ref('')

// Fetch all campaigns from the backend on page load
onMounted(async () => {
  try {
    const response = await axios.get('/campaigns')
    campaigns.value = response.data.campaigns
  } catch (err) {
    error.value = 'Failed to load campaigns.'
  } finally {
    loading.value = false
  }
})

// Calculate percentage for the progress bar, capped at 100%
const progressPercent = (campaign) => {
  if (!campaign.goal_amount) return 0
  return Math.min((campaign.current_amount / campaign.goal_amount) * 100, 100)
}
</script>