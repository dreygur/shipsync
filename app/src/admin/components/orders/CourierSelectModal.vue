<script setup>
import { ref } from 'vue'
import BaseModal from '@/components/BaseModal.vue'
import { TruckIcon } from '@heroicons/vue/24/outline'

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
        class="ss-flex ss-items-center ss-gap-3 ss-p-3 ss-border ss-rounded-btn ss-cursor-pointer ss-transition-all ss-duration-150"
        :class="selectedCourier === courier.id
          ? 'ss-border-brand-500 ss-bg-brand-50 ss-ring-2 ss-ring-brand-500/20'
          : 'ss-border-gray-200 hover:ss-bg-gray-50'"
      >
        <input
          v-model="selectedCourier"
          type="radio"
          :value="courier.id"
          name="courier-select"
          class="ss-accent-brand-500"
        />
        <TruckIcon class="ss-w-5 ss-h-5 ss-text-gray-400" />
        <span class="ss-text-sm ss-font-medium ss-text-gray-900">{{ courier.name }}</span>
      </label>
    </div>
    <div class="ss-flex ss-justify-end ss-gap-2">
      <button class="ss-btn-secondary" @click="emit('close')">Cancel</button>
      <button
        class="ss-btn-primary"
        :disabled="!selectedCourier"
        @click="onSelect"
      >Send to Courier</button>
    </div>
  </BaseModal>
</template>
