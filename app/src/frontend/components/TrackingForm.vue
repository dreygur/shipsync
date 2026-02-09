<script setup>
import LoadingSpinner from './LoadingSpinner.vue'

const props = defineProps({
  placeholder: { type: String, default: 'Enter your order number or tracking code' },
  buttonText: { type: String, default: 'Track Order' },
  loading: { type: Boolean, default: false },
})

const query = defineModel({ type: String, default: '' })

const emit = defineEmits(['search'])

function onSubmit() {
  if (query.value.trim() && !props.loading) {
    emit('search')
  }
}
</script>

<template>
  <form @submit.prevent="onSubmit" class="ss-flex ss-flex-col sm:ss-flex-row ss-gap-3">
    <input
      v-model="query"
      type="text"
      :placeholder="placeholder"
      :disabled="loading"
      class="ss-flex-1 ss-px-4 ss-py-2.5 ss-border ss-border-gray-300 ss-rounded-lg ss-text-sm ss-text-gray-900 ss-bg-white ss-outline-none focus:ss-border-blue-500 focus:ss-ring-1 focus:ss-ring-blue-500 disabled:ss-opacity-50 disabled:ss-cursor-not-allowed"
    />
    <button
      type="submit"
      :disabled="loading || !query.trim()"
      class="ss-inline-flex ss-items-center ss-justify-center ss-gap-2 ss-px-5 ss-py-2.5 ss-bg-blue-600 ss-text-white ss-text-sm ss-font-medium ss-rounded-lg hover:ss-bg-blue-700 disabled:ss-opacity-50 disabled:ss-cursor-not-allowed ss-transition-colors"
    >
      <LoadingSpinner v-if="loading" size="sm" />
      {{ loading ? 'Searching...' : buttonText }}
    </button>
  </form>
</template>
