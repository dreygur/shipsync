<script setup>
import { ref } from 'vue'
import BaseModal from '@/components/BaseModal.vue'

defineProps({
  visible: { type: Boolean, default: false },
  couriers: { type: Array, default: () => [] },
  orderId: { type: Number, default: null },
})

const emit = defineEmits(['select', 'close'])
const selectedCourier = ref('')

function onSelect() {
  if (selectedCourier.value) {
    emit('select', selectedCourier.value)
    selectedCourier.value = ''
  }
}
</script>

<template>
  <BaseModal :visible="visible" title="Select Courier Service" @close="emit('close')">
    <p class="ss-text-sm ss-text-gray-600 ss-mb-4">
      Multiple courier services are enabled. Please select which courier to send order #{{ orderId }} to:
    </p>
    <div class="ss-space-y-2 ss-mb-4">
      <label
        v-for="courier in couriers"
        :key="courier.id"
        class="ss-flex ss-items-center ss-gap-3 ss-p-3 ss-border ss-rounded ss-cursor-pointer hover:ss-bg-gray-50"
        :class="selectedCourier === courier.id ? 'ss-border-blue-500 ss-bg-blue-50' : 'ss-border-gray-200'"
      >
        <input
          v-model="selectedCourier"
          type="radio"
          :value="courier.id"
          name="courier-select"
          class="ss-accent-blue-500"
        />
        <span class="ss-text-sm ss-font-medium">{{ courier.name }}</span>
      </label>
    </div>
    <div class="ss-flex ss-justify-end ss-gap-2">
      <button
        class="ss-px-4 ss-py-2 ss-text-sm ss-border ss-border-gray-300 ss-rounded ss-bg-white ss-cursor-pointer hover:ss-bg-gray-50"
        @click="emit('close')"
      >Cancel</button>
      <button
        class="ss-px-4 ss-py-2 ss-text-sm ss-bg-blue-500 ss-text-white ss-rounded ss-border-0 ss-cursor-pointer hover:ss-bg-blue-600 disabled:ss-opacity-50 disabled:ss-cursor-not-allowed"
        :disabled="!selectedCourier"
        @click="onSelect"
      >Send to Courier</button>
    </div>
  </BaseModal>
</template>
