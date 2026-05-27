<template>
  <div class="min-h-screen bg-gray-50 py-10 px-4">
    <div class="max-w-4xl mx-auto">
      <h1 class="text-3xl font-bold text-gray-800 mb-2">Admin Dashboard</h1>
      <p class="text-gray-500 mb-8">Manage your campaigns and donations.</p>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <router-link to="/admin/campaigns"
          class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition cursor-pointer block">
          <h2 class="text-xl font-semibold text-gray-800 mb-2">Campaigns</h2>
          <p class="text-gray-500 text-sm">Create, edit and delete campaigns.</p>
        </router-link>

        <router-link to="/admin/donations"
          class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition cursor-pointer block">
          <h2 class="text-xl font-semibold text-gray-800 mb-2">Donations</h2>
          <p class="text-gray-500 text-sm">View and delete donations.</p>
        </router-link>
      </div>
    </div>
  </div>
</template>

<script setup>
</script>