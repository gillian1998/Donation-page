<template>
  <tr class="border-b border-gray-200 hover:bg-gray-50">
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
        @click="emit('edit', campaign)"
        class="text-blue-600 hover:text-blue-800 font-medium mr-4"
      >
        Edit
      </button>
      <button
        @click="emit('delete', campaign.id)"
        class="text-red-600 hover:text-red-800 font-medium"
      >
        Delete
      </button>
    </td>
  </tr>
</template>

<script setup>
// A single row in the admin campaigns table.
// This child component only displays a campaign and emits events;
// the parent (AdminPage) decides what to do (open the edit modal, delete + refresh).
defineProps({
  campaign: { type: Object, required: true },
})

const emit = defineEmits(['edit', 'delete'])
</script>
