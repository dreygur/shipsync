<script setup>
import { useTracking } from './composables/useTracking'
import TrackingForm from './components/TrackingForm.vue'
import TrackingResult from './components/TrackingResult.vue'

const props = defineProps({
  title: { type: String, default: 'Track Your Order' },
  placeholder: { type: String, default: 'Enter your order number or tracking code' },
  buttonText: { type: String, default: 'Track Order' },
})

const { query, result, loading, error, search } = useTracking()
</script>

<template>
  <div class="shipsync-wrap">
    <div class="ss-bg-white ss-rounded-lg ss-shadow-sm ss-border ss-border-gray-200 ss-p-6">
      <h3 v-if="title" class="ss-text-lg ss-font-semibold ss-text-gray-900 ss-mb-4">{{ title }}</h3>

      <TrackingForm
        v-model="query"
        :placeholder="placeholder"
        :button-text="buttonText"
        :loading="loading"
        @search="search"
      />

      <div v-if="error" class="ss-mt-4 ss-p-3 ss-bg-red-50 ss-border ss-border-red-200 ss-rounded-lg">
        <p class="ss-text-sm ss-text-red-700">{{ error }}</p>
      </div>

      <TrackingResult v-if="result" :result="result" />
    </div>
  </div>
</template>
