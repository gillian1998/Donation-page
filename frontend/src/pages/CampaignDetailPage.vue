<template>
  <div class="min-h-screen bg-gray-50 py-10 px-4">
    <div class="max-w-3xl mx-auto">

      <!-- Back link -->
      <router-link to="/campaigns" class="text-blue-600 text-sm hover:underline">
        ← Back to campaigns
      </router-link>

      <!-- Loading / error -->
      <div v-if="loading" class="mt-6 text-gray-500">Loading...</div>
      <div v-else-if="error" class="mt-6 text-red-500">{{ error }}</div>

      <template v-else>
        <!-- Campaign Image -->
        <div v-if="campaign.image_url" class="mt-4 rounded-xl overflow-hidden shadow-md h-64 bg-gray-200">
          <img
            :src="campaign.image_url"
            :alt="campaign.title"
            class="w-full h-full object-cover"
          />
        </div>
        <div v-else class="mt-4 rounded-xl overflow-hidden shadow-md h-64 bg-gradient-to-br from-blue-400 to-purple-400 flex items-center justify-center">
          <span class="text-white text-6xl">💛</span>
        </div>

        <!-- Campaign info -->
        <div class="bg-white rounded-xl shadow-md p-6 mt-4">
          <h1 class="text-2xl font-bold text-gray-800 mb-2">{{ campaign.title }}</h1>
          <p class="text-gray-500 mb-4">{{ campaign.description || 'No description provided.' }}</p>

          <!-- Progress bar -->
          <div class="w-full bg-gray-200 rounded-full h-3 mb-2">
            <div
              class="bg-green-500 h-3 rounded-full"
              :style="{ width: progressPercent + '%' }"
            ></div>
          </div>
          <div class="flex justify-between text-sm text-gray-600 mb-2">
            <span>€{{ campaign.current_amount }} raised</span>
            <span>Goal: €{{ campaign.goal_amount }}</span>
          </div>
        </div>

        <!-- Donation form -->
        <div class="bg-white rounded-xl shadow-md p-6 mt-6">
          <h2 class="text-lg font-semibold text-gray-800 mb-4">Make a donation</h2>
          <form @submit.prevent="submitDonation" class="space-y-4">
            <div v-if="!isLoggedIn">
              <label class="block text-sm font-medium text-gray-700 mb-1">Your name</label>
              <input v-model="form.donor_name" type="text" required
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Jane Doe" />
            </div>
            <div v-if="!isLoggedIn">
              <label class="block text-sm font-medium text-gray-700 mb-1">Your email</label>
              <input v-model="form.donor_email" type="email" required
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="jane@example.com" />
            </div>
            <div v-else class="bg-blue-50 border border-blue-200 text-blue-700 px-4 py-3 rounded-md text-sm">
              ✓ Donating as <strong>{{ userEmail }}</strong>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Amount (€)</label>
              <input v-model="form.amount" type="number" min="1" required
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="10" />
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Message (optional)</label>
              <textarea v-model="form.message" rows="2"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Good luck!"></textarea>
            </div>
            <div v-if="formError" class="text-red-500 text-sm">{{ formError }}</div>
            <div v-if="formSuccess" class="text-green-600 text-sm">{{ formSuccess }}</div>
            <button type="submit" :disabled="submitting"
              class="w-full bg-blue-600 text-white py-2 rounded-md hover:bg-blue-700 disabled:opacity-50">
              {{ submitting ? 'Submitting...' : 'Donate' }}
            </button>
          </form>
        </div>

        <!-- Donations list -->
        <div class="bg-white rounded-xl shadow-md p-6 mt-6">
          <h2 class="text-lg font-semibold text-gray-800 mb-4">Donations</h2>
          <div v-if="donations.length === 0" class="text-gray-400 text-sm">No donations yet. Be the first!</div>
          <ul v-else class="space-y-3">
            <li v-for="donation in donations" :key="donation.id"
              class="flex justify-between items-center border-b border-gray-100 pb-2">
              <div>
                <p class="font-medium text-gray-700">{{ donation.donor_name }}</p>
                <p class="text-sm text-gray-400">{{ donation.message || '' }}</p>
              </div>
              <span class="text-green-600 font-semibold">€{{ donation.amount }}</span>
            </li>
          </ul>
        </div>
      </template>

    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import { useAuthStore } from '../stores/auth.js'
import axios from '../utils/axios.js'

const route = useRoute()
const campaignId = route.params.id
const authStore = useAuthStore()

const campaign = ref(null)
const donations = ref([])
const loading = ref(true)
const error = ref('')

const form = ref({ donor_name: '', donor_email: '', amount: '', message: '' })
const submitting = ref(false)
const formError = ref('')
const formSuccess = ref('')

const isLoggedIn = computed(() => authStore.isLoggedIn())
const userEmail = computed(() => authStore.user?.email || '')

onMounted(async () => {
  try {
    // Load campaign details and existing donations in parallel
    const [campaignRes, donationsRes] = await Promise.all([
      axios.get(`/campaigns/${campaignId}`),
      axios.get(`/campaigns/${campaignId}/donations`)
    ])
    campaign.value = campaignRes.data
    donations.value = donationsRes.data.donations

    // If user is logged in, automatically fill their email and name in donation form
    // This improves UX by skipping the need to re-enter contact info
    if (isLoggedIn.value && authStore.user) {
      form.value.donor_email = authStore.user.email
      form.value.donor_name = authStore.user.email.split('@')[0]
    }
  } catch (err) {
    error.value = 'Failed to load campaign.'
  } finally {
    loading.value = false
  }
})

const progressPercent = computed(() => {
  if (!campaign.value?.goal_amount) return 0
  const pct = Math.min((campaign.value.current_amount / campaign.value.goal_amount) * 100, 100)
  return Math.round(pct)
})

const submitDonation = async () => {
  submitting.value = true
  formError.value = ''
  formSuccess.value = ''
  try {
    const response = await axios.post(`/campaigns/${campaignId}/donations`, form.value)
    donations.value.unshift(response.data) // add to top of list

    // Reload campaign to update current_amount
    const campaignRes = await axios.get(`/campaigns/${campaignId}`)
    campaign.value = campaignRes.data

    formSuccess.value = 'Thank you for your donation!'
    form.value = { donor_name: '', donor_email: '', amount: '', message: '' }
  } catch (err) {
    formError.value = 'Something went wrong. Please try again.'
  } finally {
    submitting.value = false
  }
}
</script>