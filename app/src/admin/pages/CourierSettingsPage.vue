<script setup>
import { onMounted, ref } from 'vue'
import { useCouriersStore } from '@/stores/couriers'
import { useSettingsStore } from '@/stores/settings'
import LoadingSpinner from '@/components/LoadingSpinner.vue'
import CourierCard from '@/components/couriers/CourierCard.vue'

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
    <LoadingSpinner v-if="couriersStore.loading" />

    <template v-else>
      <div v-if="couriersStore.couriers.length">
        <CourierCard
          v-for="courier in couriersStore.couriers"
          :key="courier.id"
          :courier="courier"
          :settings="getCourierSettings(courier.id)"
          :settings-fields="courierFields[courier.id] || {}"
          @saved="onSaved"
        />
      </div>
      <div v-else class="ss-bg-white ss-rounded-lg ss-border ss-border-gray-200 ss-p-8 ss-text-center ss-text-gray-500">
        <p class="ss-text-lg ss-mb-2">No couriers configured</p>
        <p class="ss-text-sm">Courier services will appear here once configured.</p>
      </div>
    </template>
  </div>
</template>
