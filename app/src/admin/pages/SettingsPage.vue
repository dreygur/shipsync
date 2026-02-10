<script setup>
import { onMounted, ref, inject } from 'vue'
import { useSettingsStore } from '@/stores/settings'
import { useCouriersStore } from '@/stores/couriers'
import LoadingSpinner from '@/components/LoadingSpinner.vue'
import {
  Cog6ToothIcon,
  LinkIcon,
  DocumentTextIcon,
} from '@heroicons/vue/24/outline'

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
      <div class="ss-card ss-p-5 ss-mb-4">
        <div class="ss-flex ss-items-center ss-gap-2 ss-mb-4">
          <Cog6ToothIcon class="ss-w-5 ss-h-5 ss-text-gray-400" />
          <h3 class="ss-text-base ss-font-semibold ss-text-gray-900 ss-m-0">General Settings</h3>
        </div>
        <div class="ss-space-y-4">
          <div>
            <label class="ss-block ss-text-sm ss-font-medium ss-text-gray-700 ss-mb-1">Orders per page</label>
            <input
              v-model.number="general.orders_per_page"
              type="number"
              min="5"
              max="100"
              class="ss-input ss-w-24"
            />
          </div>

          <div>
            <label class="ss-block ss-text-sm ss-font-medium ss-text-gray-700 ss-mb-1">Default courier</label>
            <select
              v-model="general.default_courier"
              class="ss-input ss-max-w-xs"
            >
              <option value="">None (ask each time)</option>
              <option
                v-for="c in enabledCouriers"
                :key="c.id"
                :value="c.id"
              >{{ c.name }}</option>
            </select>
          </div>

          <label class="ss-flex ss-items-center ss-gap-2 ss-cursor-pointer ss-p-2 ss-rounded-btn hover:ss-bg-gray-50 ss-transition-colors ss--ml-2">
            <input v-model="general.enable_notifications" type="checkbox" class="ss-accent-brand-500" />
            <span class="ss-text-sm ss-text-gray-700">Enable notifications</span>
          </label>

          <label class="ss-flex ss-items-center ss-gap-2 ss-cursor-pointer ss-p-2 ss-rounded-btn hover:ss-bg-gray-50 ss-transition-colors ss--ml-2">
            <input v-model="general.show_courier_on_order_email" type="checkbox" class="ss-accent-brand-500" />
            <span class="ss-text-sm ss-text-gray-700">Show courier info on order emails</span>
          </label>
        </div>
      </div>

      <!-- Webhook Settings -->
      <div class="ss-card ss-p-5 ss-mb-4">
        <div class="ss-flex ss-items-center ss-gap-2 ss-mb-4">
          <LinkIcon class="ss-w-5 ss-h-5 ss-text-gray-400" />
          <h3 class="ss-text-base ss-font-semibold ss-text-gray-900 ss-m-0">Webhook Settings</h3>
        </div>
        <div class="ss-space-y-4">
          <label class="ss-flex ss-items-center ss-gap-2 ss-cursor-pointer ss-p-2 ss-rounded-btn hover:ss-bg-gray-50 ss-transition-colors ss--ml-2">
            <input v-model="webhook.auth_enabled" type="checkbox" class="ss-accent-brand-500" />
            <span class="ss-text-sm ss-text-gray-700">Enable webhook authentication</span>
          </label>

          <div v-if="webhook.auth_enabled">
            <label class="ss-block ss-text-sm ss-font-medium ss-text-gray-700 ss-mb-1">Auth method</label>
            <select
              v-model="webhook.auth_method"
              class="ss-input ss-max-w-xs"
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
              class="ss-input ss-max-w-md"
            />
            <p class="ss-text-xs ss-text-gray-500 ss-mt-1">Leave unchanged to keep current token. Enter new value to update.</p>
          </div>
        </div>
      </div>

      <!-- Logging Settings -->
      <div class="ss-card ss-p-5 ss-mb-4">
        <div class="ss-flex ss-items-center ss-gap-2 ss-mb-4">
          <DocumentTextIcon class="ss-w-5 ss-h-5 ss-text-gray-400" />
          <h3 class="ss-text-base ss-font-semibold ss-text-gray-900 ss-m-0">Logging</h3>
        </div>
        <div class="ss-space-y-4">
          <label class="ss-flex ss-items-center ss-gap-2 ss-cursor-pointer ss-p-2 ss-rounded-btn hover:ss-bg-gray-50 ss-transition-colors ss--ml-2">
            <input v-model="logging.enable_courier_logs" type="checkbox" class="ss-accent-brand-500" />
            <span class="ss-text-sm ss-text-gray-700">Enable courier API logs</span>
          </label>

          <label class="ss-flex ss-items-center ss-gap-2 ss-cursor-pointer ss-p-2 ss-rounded-btn hover:ss-bg-gray-50 ss-transition-colors ss--ml-2">
            <input v-model="logging.enable_webhook_logs" type="checkbox" class="ss-accent-brand-500" />
            <span class="ss-text-sm ss-text-gray-700">Enable webhook logs</span>
          </label>
        </div>
      </div>

      <!-- Save -->
      <div class="ss-flex ss-items-center ss-gap-3">
        <button
          class="ss-btn-primary"
          :disabled="settingsStore.saving"
          @click="save"
        >{{ settingsStore.saving ? 'Saving...' : 'Save Settings' }}</button>
      </div>
    </template>
  </div>
</template>
