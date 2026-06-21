<template>
  <div class="min-h-screen bg-gray-50 py-10 px-4">
    <div class="max-w-6xl mx-auto">
      <h1 class="text-3xl font-bold text-gray-800 mb-2">Admin Dashboard</h1>
      <p class="text-gray-500 mb-8">Manage your campaigns and donations.</p>

      <!-- Tab Navigation -->
      <div class="flex gap-4 mb-8 border-b border-gray-200">
        <button
          @click="activeTab = 'stats'"
          :class="{ 'border-b-2 border-blue-600 text-blue-600': activeTab === 'stats' }"
          class="px-6 py-3 font-medium text-gray-600 hover:text-blue-600 transition"
        >
          Overview
        </button>
        <button
          @click="activeTab = 'campaigns'"
          :class="{ 'border-b-2 border-blue-600 text-blue-600': activeTab === 'campaigns' }"
          class="px-6 py-3 font-medium text-gray-600 hover:text-blue-600 transition"
        >
          Manage Campaigns
        </button>
        <button
          @click="activeTab = 'donations'"
          :class="{ 'border-b-2 border-blue-600 text-blue-600': activeTab === 'donations' }"
          class="px-6 py-3 font-medium text-gray-600 hover:text-blue-600 transition"
        >
          Manage Donations
        </button>
      </div>

      <!-- STATS TAB -->
      <div v-if="activeTab === 'stats'" class="space-y-6">
        <!-- Key Metrics -->
        <div class="grid grid-cols-4 gap-4">
          <div class="bg-white rounded-xl shadow p-6">
            <p class="text-gray-500 text-sm">Total Raised</p>
            <p class="text-4xl font-bold text-green-600">€{{ stats.totalRaised }}</p>
          </div>
          <div class="bg-white rounded-xl shadow p-6">
            <p class="text-gray-500 text-sm">Total Goal</p>
            <p class="text-4xl font-bold text-blue-600">€{{ stats.totalGoal }}</p>
          </div>
          <div class="bg-white rounded-xl shadow p-6">
            <p class="text-gray-500 text-sm">Active Campaigns</p>
            <p class="text-4xl font-bold text-purple-600">{{ stats.activeCampaigns }}</p>
          </div>
          <div class="bg-white rounded-xl shadow p-6">
            <p class="text-gray-500 text-sm">Total Donors</p>
            <p class="text-4xl font-bold text-orange-600">{{ stats.totalDonors }}</p>
          </div>
        </div>

        <!-- Top Campaigns -->
        <div class="bg-white rounded-xl shadow p-6">
          <h3 class="text-2xl font-bold text-gray-800 mb-4">Top 5 Campaigns</h3>
          <div v-if="stats.topCampaigns.length === 0" class="text-gray-500">No campaigns yet</div>
          <table v-else class="w-full text-left text-sm">
            <thead class="bg-gray-100 border-b border-gray-200">
              <tr>
                <th class="px-4 py-3 font-semibold text-gray-700">Campaign</th>
                <th class="px-4 py-3 font-semibold text-gray-700">Raised</th>
                <th class="px-4 py-3 font-semibold text-gray-700">Goal</th>
                <th class="px-4 py-3 font-semibold text-gray-700">Progress</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="campaign in stats.topCampaigns" :key="campaign.id" class="border-b border-gray-200 hover:bg-gray-50">
                <td class="px-4 py-3 font-medium text-gray-800">{{ campaign.title }}</td>
                <td class="px-4 py-3 font-semibold text-green-600">€{{ campaign.current_amount }}</td>
                <td class="px-4 py-3 text-gray-600">€{{ campaign.goal_amount }}</td>
                <td class="px-4 py-3">
                  <div class="w-32 bg-gray-200 rounded-full h-2">
                    <div
                      class="bg-green-500 h-2 rounded-full"
                      :style="{ width: Math.min((campaign.current_amount / campaign.goal_amount) * 100, 100) + '%' }"
                    ></div>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Recent Donations -->
        <div class="bg-white rounded-xl shadow p-6">
          <h3 class="text-2xl font-bold text-gray-800 mb-4">Recent Donations</h3>
          <div v-if="stats.recentDonations.length === 0" class="text-gray-500">No donations yet</div>
          <ul v-else class="space-y-3">
            <li v-for="donation in stats.recentDonations" :key="donation.id"
              class="flex justify-between items-center pb-3 border-b border-gray-100 last:border-0">
              <div>
                <p class="font-medium text-gray-800">{{ donation.donor_name }}</p>
                <p class="text-sm text-gray-500">{{ formatDate(donation.created_at) }}</p>
              </div>
              <span class="text-green-600 font-bold">€{{ donation.amount }}</span>
            </li>
          </ul>
        </div>
      </div>

      <!-- CAMPAIGNS TAB -->
      <div v-if="activeTab === 'campaigns'" class="bg-white rounded-xl shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
          <h2 class="text-2xl font-bold text-gray-800">Campaigns ({{ campaigns.length }} total)</h2>
          <button
            @click="openCreateCampaignModal"
            class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition"
          >
            + Add Campaign
          </button>
        </div>

        <!-- Loading State -->
        <div v-if="loadingCampaigns" class="text-center py-8">
          <div class="inline-block animate-spin text-blue-600">⏳</div>
          <p class="mt-2 text-gray-500">Loading campaigns...</p>
        </div>

        <!-- Error State -->
        <div v-else-if="campaignError" class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
          {{ campaignError }}
        </div>

        <!-- Campaigns Table -->
        <div v-else-if="campaigns.length > 0" class="overflow-x-auto">
          <table class="w-full text-left text-sm">
            <thead class="bg-gray-100 border-b border-gray-200">
              <tr>
                <th class="px-4 py-3 font-semibold text-gray-700">Title</th>
                <th class="px-4 py-3 font-semibold text-gray-700">Description</th>
                <th class="px-4 py-3 font-semibold text-gray-700">Goal</th>
                <th class="px-4 py-3 font-semibold text-gray-700">Raised</th>
                <th class="px-4 py-3 font-semibold text-gray-700">Status</th>
                <th class="px-4 py-3 font-semibold text-gray-700">Actions</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="campaign in campaigns" :key="campaign.id" class="border-b border-gray-200 hover:bg-gray-50">
                <td class="px-4 py-3 font-medium text-gray-800">{{ campaign.title }}</td>
                <td class="px-4 py-3 text-gray-600">{{ campaign.description?.substring(0, 40) }}...</td>
                <td class="px-4 py-3 text-gray-600">€{{ campaign.goal_amount }}</td>
                <td class="px-4 py-3 font-semibold text-green-600">€{{ campaign.current_amount }}</td>
                <td class="px-4 py-3">
                  <span v-if="campaign.is_active" class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs font-semibold">
                    Active
                  </span>
                  <span v-else class="bg-gray-100 text-gray-800 px-2 py-1 rounded text-xs font-semibold">
                    Inactive
                  </span>
                </td>
                <td class="px-4 py-3">
                  <button
                    @click="openEditCampaignModal(campaign)"
                    class="text-blue-600 hover:text-blue-800 font-medium mr-4"
                  >
                    Edit
                  </button>
                  <button
                    @click="deleteCampaign(campaign.id)"
                    class="text-red-600 hover:text-red-800 font-medium"
                  >
                    Delete
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Empty State -->
        <div v-else class="text-center py-8 text-gray-500">
          <p class="mb-4">No campaigns yet. Create one to get started!</p>
        </div>
      </div>

      <!-- DONATIONS TAB -->
      <div v-if="activeTab === 'donations'" class="bg-white rounded-xl shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
          <h2 class="text-2xl font-bold text-gray-800">Donations ({{ donations.length }} total)</h2>
          <div class="flex gap-3">
            <!-- Filter by Campaign -->
            <select
              v-model="donationFilterCampaignId"
              @change="() => { currentDonationPage = 1; loadDonations() }"
              class="px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
              <option value="">All Campaigns</option>
              <option v-for="campaign in campaigns" :key="campaign.id" :value="campaign.id">
                {{ campaign.title }}
              </option>
            </select>
          </div>
        </div>

        <!-- Loading State -->
        <div v-if="loadingDonations" class="text-center py-8">
          <div class="inline-block animate-spin text-blue-600">⏳</div>
          <p class="mt-2 text-gray-500">Loading donations...</p>
        </div>

        <!-- Error State -->
        <div v-else-if="donationError" class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
          {{ donationError }}
        </div>

        <!-- Donations Table -->
        <div v-else-if="donations.length > 0" class="overflow-x-auto">
          <table class="w-full text-left text-sm">
            <thead class="bg-gray-100 border-b border-gray-200">
              <tr>
                <th class="px-4 py-3 font-semibold text-gray-700">Donor Name</th>
                <th class="px-4 py-3 font-semibold text-gray-700">Email</th>
                <th class="px-4 py-3 font-semibold text-gray-700">Amount</th>
                <th class="px-4 py-3 font-semibold text-gray-700">Message</th>
                <th class="px-4 py-3 font-semibold text-gray-700">Date</th>
                <th class="px-4 py-3 font-semibold text-gray-700">Actions</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="donation in donations" :key="donation.id" class="border-b border-gray-200 hover:bg-gray-50">
                <td class="px-4 py-3 font-medium text-gray-800">{{ donation.donor_name }}</td>
                <td class="px-4 py-3 text-gray-600">{{ donation.donor_email }}</td>
                <td class="px-4 py-3 font-semibold text-green-600">€{{ donation.amount }}</td>
                <td class="px-4 py-3 text-gray-600">{{ donation.message || '—' }}</td>
                <td class="px-4 py-3 text-gray-600">{{ formatDate(donation.created_at) }}</td>
                <td class="px-4 py-3">
                  <button
                    @click="deleteDonation(donation.id)"
                    class="text-red-600 hover:text-red-800 font-medium"
                  >
                    Delete
                  </button>
                </td>
              </tr>
            </tbody>
          </table>

          <!-- Pagination -->
          <div v-if="totalDonationPages > 1" class="flex justify-center items-center gap-4 mt-6">
            <button
              @click="previousDonationPage"
              :disabled="currentDonationPage === 1"
              class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed"
            >
              Previous
            </button>
            <span class="text-gray-600 font-medium">
              Page {{ currentDonationPage }} of {{ totalDonationPages }}
            </span>
            <button
              @click="nextDonationPage"
              :disabled="currentDonationPage === totalDonationPages"
              class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed"
            >
              Next
            </button>
          </div>
        </div>

        <!-- Empty State -->
        <div v-else class="text-center py-8 text-gray-500">
          <p>No donations yet.</p>
        </div>
      </div>

      <!-- CAMPAIGN CREATE/EDIT MODAL -->
      <div v-if="showCampaignModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-xl shadow-2xl max-w-md w-full p-6">
          <div class="flex justify-between items-center mb-4">
            <h3 class="text-2xl font-bold text-gray-800">
              {{ isEditingCampaign ? 'Edit Campaign' : 'Create Campaign' }}
            </h3>
            <button
              @click="showCampaignModal = false"
              class="text-gray-400 hover:text-gray-600 text-2xl"
            >
              ×
            </button>
          </div>

          <form @submit.prevent="saveCampaign" class="space-y-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Title *</label>
              <input
                v-model="campaignForm.title"
                type="text"
                required
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Campaign title"
              />
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
              <textarea
                v-model="campaignForm.description"
                rows="3"
                autocomplete="off"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Campaign description"
              ></textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Goal Amount (€) *</label>
                <input
                  v-model.number="campaignForm.goal_amount"
                  type="number"
                  min="1"
                  step="0.01"
                  required
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                  placeholder="1000"
                />
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Current Amount (€)</label>
                <input
                  v-model.number="campaignForm.current_amount"
                  type="number"
                  min="0"
                  step="0.01"
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                  placeholder="0"
                />
              </div>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Campaign Image</label>
              <div class="space-y-3">
                <!-- Image upload from computer -->
                <div class="flex items-center gap-2">
                  <input
                    type="file"
                    accept="image/*"
                    @change="uploadImage"
                    :disabled="uploadingImage"
                    class="flex-1 text-sm text-gray-700 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-blue-600 file:text-white file:font-medium hover:file:bg-blue-700 file:cursor-pointer disabled:opacity-50"
                  />
                  <span v-if="uploadingImage" class="text-sm text-gray-500">Uploading...</span>
                </div>

                <!-- Image preview -->
                <div v-if="campaignForm.image_url" class="border border-gray-300 rounded-lg overflow-hidden bg-gray-100 h-32">
                  <img :src="campaignForm.image_url" alt="Preview" class="w-full h-full object-cover" @error="campaignForm.image_url = ''" />
                </div>

                <!-- Image error -->
                <div v-if="imageError" class="text-red-600 text-sm">{{ imageError }}</div>

                <!-- Manual URL input -->
                <input
                  v-model="campaignForm.image_url"
                  type="url"
                  placeholder="Or paste image URL manually"
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm"
                />
                <p class="text-xs text-gray-500">Upload an image from your computer, or paste a URL</p>
              </div>
            </div>

            <div v-if="isEditingCampaign">
              <label class="flex items-center gap-2 cursor-pointer">
                <input
                  v-model="campaignForm.is_active"
                  type="checkbox"
                  class="w-4 h-4 rounded border-gray-300"
                />
                <span class="text-sm text-gray-700">Active Campaign</span>
              </label>
              <p class="text-xs text-gray-500 mt-1">Uncheck to hide this campaign from public view</p>
            </div>

            <div v-if="campaignFormError" class="bg-red-50 border border-red-200 text-red-700 px-3 py-2 rounded-lg text-sm">
              {{ campaignFormError }}
            </div>

            <div v-if="campaignFormSuccess" class="bg-green-50 border border-green-200 text-green-700 px-3 py-2 rounded-lg text-sm">
              {{ campaignFormSuccess }}
            </div>

            <div class="flex gap-3 pt-4">
              <button
                type="button"
                @click="showCampaignModal = false"
                class="flex-1 px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition font-medium"
              >
                Cancel
              </button>
              <button
                type="submit"
                :disabled="savingCampaign"
                class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium disabled:opacity-50 disabled:cursor-not-allowed"
              >
                {{ savingCampaign ? 'Saving...' : isEditingCampaign ? 'Update' : 'Create' }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import axios from '../utils/axios.js'

// Tab state
const activeTab = ref('stats')

// Campaigns
const campaigns = ref([])
const loadingCampaigns = ref(false)
const campaignError = ref('')
const showCampaignModal = ref(false)
const isEditingCampaign = ref(false)
const savingCampaign = ref(false)
const campaignFormError = ref('')
const campaignFormSuccess = ref('')
const campaignForm = ref({
  title: '',
  description: '',
  goal_amount: '',
  current_amount: 0,
  image_url: '',
  is_active: true,
})
const editingCampaignId = ref(null)

// Image upload
const uploadingImage = ref(false)
const imageError = ref('')

// Donations
const donations = ref([])
const loadingDonations = ref(false)
const donationError = ref('')
const currentDonationPage = ref(1)
const totalDonationPages = ref(1)
const donationsPerPage = 10
const donationFilterCampaignId = ref('')

// Stats
const allDonations = ref([])
const stats = computed(() => {
  const totalRaised = campaigns.value.reduce((sum, c) => sum + parseFloat(c.current_amount || 0), 0).toFixed(2)
  const totalGoal = campaigns.value.reduce((sum, c) => sum + parseFloat(c.goal_amount || 0), 0).toFixed(2)
  const activeCampaigns = campaigns.value.filter(c => c.is_active).length
  const totalDonors = new Set(allDonations.value.map(d => d.donor_email)).size
  const topCampaigns = [...campaigns.value].sort((a, b) => b.current_amount - a.current_amount).slice(0, 5)
  const recentDonations = [...allDonations.value].sort((a, b) => new Date(b.created_at) - new Date(a.created_at)).slice(0, 5)

  return { totalRaised, totalGoal, activeCampaigns, totalDonors, topCampaigns, recentDonations }
})

// Load campaigns on mount
onMounted(async () => {
  await loadCampaigns()
  await loadDonations()
  await loadAllDonationsForStats()
})

const loadAllDonationsForStats = async () => {
  try {
    const response = await axios.get('/donations?limit=500')
    allDonations.value = response.data.data || response.data.donations || []
  } catch (error) {
    console.error('Failed to load donations for stats', error)
  }
}

// CAMPAIGNS FUNCTIONS 

const loadCampaigns = async () => {
  loadingCampaigns.value = true
  campaignError.value = ''
  try {
    // include_inactive=true so admins can see and manage inactive campaigns too
    const response = await axios.get('/campaigns?page=1&limit=100&include_inactive=true')
    // Handle both old and new response formats
    campaigns.value = response.data.data || response.data.campaigns || []
  } catch (error) {
    campaignError.value = 'Failed to load campaigns'
    console.error(error)
  } finally {
    loadingCampaigns.value = false
  }
}

const openCreateCampaignModal = () => {
  isEditingCampaign.value = false
  editingCampaignId.value = null
  campaignForm.value = {
    title: '',
    description: '',
    goal_amount: '',
    current_amount: 0,
    image_url: '',
    is_active: true,
  }
  campaignFormError.value = ''
  campaignFormSuccess.value = ''
  showCampaignModal.value = true
}

const openEditCampaignModal = (campaign) => {
  isEditingCampaign.value = true
  editingCampaignId.value = campaign.id
  campaignForm.value = {
    title: campaign.title,
    description: campaign.description || '',
    goal_amount: campaign.goal_amount,
    current_amount: campaign.current_amount || 0,
    image_url: campaign.image_url || '',
    is_active: campaign.is_active ?? true,
  }
  campaignFormError.value = ''
  campaignFormSuccess.value = ''
  showCampaignModal.value = true
}

const saveCampaign = async () => {
  campaignFormError.value = ''
  campaignFormSuccess.value = ''
  savingCampaign.value = true

  try {
    if (isEditingCampaign.value) {
      // Update
      await axios.put(`/campaigns/${editingCampaignId.value}`, campaignForm.value)
      campaignFormSuccess.value = 'Campaign updated successfully!'
    } else {
      // Create
      await axios.post('/campaigns', campaignForm.value)
      campaignFormSuccess.value = 'Campaign created successfully!'
    }

    // Reload campaigns and close modal
    setTimeout(() => {
      showCampaignModal.value = false
      loadCampaigns()
    }, 1000)
  } catch (error) {
    campaignFormError.value = error.response?.data?.error || 'Failed to save campaign'
    console.error(error)
  } finally {
    savingCampaign.value = false
  }
}

const deleteCampaign = async (id) => {
  if (!confirm('Are you sure you want to delete this campaign?')) return

  try {
    await axios.delete(`/campaigns/${id}`)
    await loadCampaigns()
  } catch (error) {
    campaignError.value = 'Failed to delete campaign'
    console.error(error)
  }
}

// DONATIONS FUNCTIONS

const loadDonations = async () => {
  loadingDonations.value = true
  donationError.value = ''
  try {
    const params = {
      page: currentDonationPage.value,
      limit: donationsPerPage,
    }

    // Add campaign_id filter if selected
    if (donationFilterCampaignId.value) {
      params.campaign_id = donationFilterCampaignId.value
    }

    const response = await axios.get('/donations', { params })

    // Handle both old and new response formats
    if (response.data.data && response.data.pagination) {
      // New paginated format
      donations.value = response.data.data || []
      totalDonationPages.value = Math.ceil(response.data.pagination.total / donationsPerPage)
    } else {
      // Old format (fallback)
      donations.value = response.data.donations || []
      const total = response.data.total || donations.value.length
      totalDonationPages.value = Math.ceil(total / donationsPerPage)
    }
  } catch (error) {
    donationError.value = 'Failed to load donations'
    console.error(error)
  } finally {
    loadingDonations.value = false
  }
}

const nextDonationPage = () => {
  if (currentDonationPage.value < totalDonationPages.value) {
    currentDonationPage.value++
    loadDonations()
  }
}

const previousDonationPage = () => {
  if (currentDonationPage.value > 1) {
    currentDonationPage.value--
    loadDonations()
  }
}

const deleteDonation = async (id) => {
  if (!confirm('Are you sure you want to delete this donation?')) return

  try {
    await axios.delete(`/donations/${id}`)
    await loadDonations()
  } catch (error) {
    donationError.value = 'Failed to delete donation'
    console.error(error)
  }
}

const formatDate = (dateInput) => {
  if (!dateInput) return ''
  // Handle both string dates and PHP DateTime objects with .date property
  const dateString = typeof dateInput === 'string' ? dateInput : dateInput?.date
  if (!dateString) return ''
  const date = new Date(dateString)
  return date.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' })
}

// Upload a campaign image
const uploadImage = async (event) => {
  const file = event.target.files[0]
  if (!file) return

  uploadingImage.value = true
  imageError.value = ''

  try {
    const formData = new FormData()
    formData.append('image', file)
    const response = await axios.post('/images/upload', formData, {
      headers: { 'Content-Type': 'multipart/form-data' },
    })
    campaignForm.value.image_url = response.data.url
  } catch (err) {
    imageError.value = 'Failed to upload image. Use a JPG, PNG, WEBP or GIF under 5MB.'
    console.error(err)
  } finally {
    uploadingImage.value = false
    // Reset the file input so the same file can be re-selected if needed
    event.target.value = ''
  }
}
</script>