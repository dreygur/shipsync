<script setup>
import { onMounted, ref } from 'vue'
import { useCouriersStore } from '@/stores/couriers'
import { useSettingsStore } from '@/stores/settings'
import LoadingSpinner from '@/components/LoadingSpinner.vue'
import CourierCard from '@/components/couriers/CourierCard.vue'
import { Cog6ToothIcon } from '@heroicons/vue/24/outline'

const couriersStore = useCouriersStore()
const settingsStore = useSettingsStore()

const courierFields = ref({})

onMounted(async () => {
  await Promise.all([
    couriersStore.fetchCouriers(),
    settingsStore.fetchSettings(),
  ])
  // Fetch detail (including settings_fields) for each courier
  for (const courier of couriersStore.couriers) {
    try {
      const detail = await couriersStore.fetchCourierDetail(courier.id)
      courierFields.value[courier.id] = detail.settings_fields || {}
    } catch {
      courierFields.value[courier.id] = {}
    }
  }
})

function getCourierSettings(courierId) {
  return settingsStore.settings?.couriers?.[courierId] || {}
}

function onSaved() {
  settingsStore.fetchSettings()
}
</script>

<template>
  <div>
    <div class="ss-mb-6">
      <h2 class="ss-text-lg ss-font-semibold ss-text-gray-900 ss-m-0">Courier Integration</h2>
      <p class="ss-text-sm ss-text-gray-500 ss-mt-1">Configure your courier service API keys and settings.</p>
    </div>

    <LoadingSpinner v-if="couriersStore.loading" />

    <template v-else>
      <div v-if="couriersStore.couriers.length" class="ss-space-y-4">
        <CourierCard
          v-for="courier in couriersStore.couriers"
          :key="courier.id"
          :courier="courier"
          :settings="getCourierSettings(courier.id)"
          :settings-fields="courierFields[courier.id] || {}"
          @saved="onSaved"
        />
      </div>
      <div v-else class="ss-card ss-p-12 ss-text-center">
        <Cog6ToothIcon class="ss-w-12 ss-h-12 ss-text-gray-300 ss-mx-auto ss-mb-3" />
        <p class="ss-text-lg ss-font-medium ss-text-gray-600 ss-mb-1">No couriers configured</p>
        <p class="ss-text-sm ss-text-gray-400">Courier services will appear here once configured.</p>
      </div>
    </template>
  </div>
</template>
