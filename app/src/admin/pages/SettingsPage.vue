<script setup>
import { onMounted, ref, inject } from 'vue'
import { useSettingsStore } from '@/stores/settings'
import { useCouriersStore } from '@/stores/couriers'
import LoadingSpinner from '@/components/LoadingSpinner.vue'

const settingsStore = useSettingsStore()
const couriersStore = useCouriersStore()
const notify = inject('notify')

const general = ref({})
const webhook = ref({})
const logging = ref({})

const enabledCouriers = ref([])

onMounted(async () => {
  await Promise.all([
    settingsStore.fetchSettings(),
    couriersStore.fetchCouriers(),
  ])
  syncLocal()
  enabledCouriers.value = couriersStore.couriers.filter(c => c.enabled)
})

function syncLocal() {
  general.value = { ...(settingsStore.settings?.general || {}) }
  webhook.value = { ...(settingsStore.settings?.webhook || {}) }
  logging.value = { ...(settingsStore.settings?.logging || {}) }
}

async function save() {
  try {
    await settingsStore.updateSettings({
      general: general.value,
      webhook: webhook.value,
      logging: logging.value,
    })
    notify({ message: 'Settings saved successfully', type: 'success' })
    await settingsStore.fetchSettings()
    syncLocal()
  } catch (error) {
    notify({ message: error.message || 'Failed to save settings', type: 'error' })
  }
}
</script>

<template>
  <div>
    <LoadingSpinner v-if="settingsStore.loading" />

    <template v-else>
      <!-- General Settings -->
      <div class="ss-bg-white ss-rounded-lg ss-border ss-border-gray-200 ss-p-5 ss-mb-4">
        <h3 class="ss-text-base ss-font-semibold ss-text-gray-900 ss-mb-4">General Settings</h3>
        <div class="ss-space-y-4">
          <div>
            <label class="ss-block ss-text-sm ss-font-medium ss-text-gray-700 ss-mb-1">Orders per page</label>
            <input
              v-model.number="general.orders_per_page"
              type="number"
              min="5"
              max="100"
              class="ss-w-24 ss-px-3 ss-py-2 ss-border ss-border-gray-300 ss-rounded ss-text-sm ss-bg-white focus:ss-outline-none focus:ss-ring-1 focus:ss-ring-blue-500"
            />
          </div>

          <div>
            <label class="ss-block ss-text-sm ss-font-medium ss-text-gray-700 ss-mb-1">Default courier</label>
            <select
              v-model="general.default_courier"
              class="ss-w-full ss-max-w-xs ss-px-3 ss-py-2 ss-border ss-border-gray-300 ss-rounded ss-text-sm ss-bg-white focus:ss-outline-none focus:ss-ring-1 focus:ss-ring-blue-500"
            >
              <option value="">None (ask each time)</option>
              <option
                v-for="c in enabledCouriers"
                :key="c.id"
                :value="c.id"
              >{{ c.name }}</option>
            </select>
          </div>

          <label class="ss-flex ss-items-center ss-gap-2 ss-cursor-pointer">
            <input v-model="general.enable_notifications" type="checkbox" class="ss-accent-blue-500" />
            <span class="ss-text-sm ss-text-gray-700">Enable notifications</span>
          </label>

          <label class="ss-flex ss-items-center ss-gap-2 ss-cursor-pointer">
            <input v-model="general.show_courier_on_order_email" type="checkbox" class="ss-accent-blue-500" />
            <span class="ss-text-sm ss-text-gray-700">Show courier info on order emails</span>
          </label>
        </div>
      </div>

      <!-- Webhook Settings -->
      <div class="ss-bg-white ss-rounded-lg ss-border ss-border-gray-200 ss-p-5 ss-mb-4">
        <h3 class="ss-text-base ss-font-semibold ss-text-gray-900 ss-mb-4">Webhook Settings</h3>
        <div class="ss-space-y-4">
          <label class="ss-flex ss-items-center ss-gap-2 ss-cursor-pointer">
            <input v-model="webhook.auth_enabled" type="checkbox" class="ss-accent-blue-500" />
            <span class="ss-text-sm ss-text-gray-700">Enable webhook authentication</span>
          </label>

          <div v-if="webhook.auth_enabled">
            <label class="ss-block ss-text-sm ss-font-medium ss-text-gray-700 ss-mb-1">Auth method</label>
            <select
              v-model="webhook.auth_method"
              class="ss-w-full ss-max-w-xs ss-px-3 ss-py-2 ss-border ss-border-gray-300 ss-rounded ss-text-sm ss-bg-white focus:ss-outline-none focus:ss-ring-1 focus:ss-ring-blue-500"
            >
              <option value="header">Header</option>
              <option value="bearer">Bearer Token</option>
              <option value="query">Query Parameter</option>
            </select>
          </div>

          <div v-if="webhook.auth_enabled">
            <label class="ss-block ss-text-sm ss-font-medium ss-text-gray-700 ss-mb-1">Auth token</label>
            <input
              v-model="webhook.auth_token"
              type="password"
              placeholder="Enter token or leave unchanged"
              class="ss-w-full ss-max-w-md ss-px-3 ss-py-2 ss-border ss-border-gray-300 ss-rounded ss-text-sm ss-bg-white focus:ss-outline-none focus:ss-ring-1 focus:ss-ring-blue-500"
            />
            <p class="ss-text-xs ss-text-gray-500 ss-mt-1">Leave unchanged to keep current token. Enter new value to update.</p>
          </div>
        </div>
      </div>

      <!-- Logging Settings -->
      <div class="ss-bg-white ss-rounded-lg ss-border ss-border-gray-200 ss-p-5 ss-mb-4">
        <h3 class="ss-text-base ss-font-semibold ss-text-gray-900 ss-mb-4">Logging</h3>
        <div class="ss-space-y-4">
          <label class="ss-flex ss-items-center ss-gap-2 ss-cursor-pointer">
            <input v-model="logging.enable_courier_logs" type="checkbox" class="ss-accent-blue-500" />
            <span class="ss-text-sm ss-text-gray-700">Enable courier API logs</span>
          </label>

          <label class="ss-flex ss-items-center ss-gap-2 ss-cursor-pointer">
            <input v-model="logging.enable_webhook_logs" type="checkbox" class="ss-accent-blue-500" />
            <span class="ss-text-sm ss-text-gray-700">Enable webhook logs</span>
          </label>
        </div>
      </div>

      <!-- Save -->
      <div class="ss-flex ss-items-center ss-gap-3">
        <button
          class="ss-px-5 ss-py-2.5 ss-text-sm ss-bg-blue-500 ss-text-white ss-rounded ss-border-0 ss-cursor-pointer hover:ss-bg-blue-600 ss-font-medium disabled:ss-opacity-50"
          :disabled="settingsStore.saving"
          @click="save"
        >{{ settingsStore.saving ? 'Saving...' : 'Save Settings' }}</button>
      </div>
    </template>
  </div>
</template>
