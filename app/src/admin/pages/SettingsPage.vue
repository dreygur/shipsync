<script setup>
import { onMounted, ref, inject, watch, computed } from 'vue'
import { onBeforeRouteLeave } from 'vue-router'
import { useSettingsStore } from '@/stores/settings'
import { useCouriersStore } from '@/stores/couriers'
import LoadingSpinner from '@/components/LoadingSpinner.vue'
import {
  Cog6ToothIcon,
  LinkIcon,
  DocumentTextIcon,
  ArrowPathIcon,
  ExclamationCircleIcon,
} from '@heroicons/vue/24/outline'

const settingsStore = useSettingsStore()
const couriersStore = useCouriersStore()
const notify = inject('notify')

const general = ref({})
const webhook = ref({})
const logging = ref({})
const enabledCouriers = ref([])

const isDirty = ref(false)
const errors = ref({})
const showToken = ref(false)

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
  isDirty.value = false
  errors.value = {}
}

// Track changes after initial load
watch([general, webhook, logging], () => {
  if (!settingsStore.loading) isDirty.value = true
}, { deep: true })

// Nav guard — warn before leaving with unsaved changes
onBeforeRouteLeave((to, from, next) => {
  if (isDirty.value) {
    if (window.confirm('You have unsaved changes. Leave without saving?')) {
      next()
    } else {
      next(false)
    }
  } else {
    next()
  }
})

function validate() {
  errors.value = {}
  const perPage = Number(general.value.orders_per_page)
  if (!Number.isInteger(perPage) || perPage < 5 || perPage > 100) {
    errors.value.orders_per_page = 'Must be a whole number between 5 and 100'
  }
  if (webhook.value.auth_enabled && !webhook.value.auth_token?.trim()) {
    errors.value.auth_token = 'Token is required when authentication is enabled'
  }
  return Object.keys(errors.value).length === 0
}

function generateToken() {
  const bytes = new Uint8Array(32)
  crypto.getRandomValues(bytes)
  webhook.value.auth_token = Array.from(bytes, b => b.toString(16).padStart(2, '0')).join('')
  showToken.value = true
}

async function save() {
  if (!validate()) {
    notify({ message: 'Please fix the errors before saving', type: 'error' })
    return
  }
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

const AUTH_METHODS = [
  { value: 'header', label: 'Header (X-Webhook-Token)' },
  { value: 'bearer', label: 'Bearer Token (Authorization)' },
  { value: 'query', label: 'Query Parameter (?token=)' },
  { value: 'api_token', label: 'API Token (X-API-Token)' },
  { value: 'both', label: 'Accept any method' },
]
</script>

<template>
  <div>
    <LoadingSpinner v-if="settingsStore.loading" />

    <template v-else>
      <!-- Unsaved changes banner -->
      <Transition name="slide-down">
        <div
          v-if="isDirty"
          class="ss-flex ss-items-center ss-justify-between ss-gap-3 ss-px-4 ss-py-3 ss-mb-4 ss-bg-warning-50 ss-border ss-border-warning-200 ss-rounded-card ss-text-sm"
        >
          <div class="ss-flex ss-items-center ss-gap-2 ss-text-warning-700">
            <ExclamationCircleIcon class="ss-w-4 ss-h-4 ss-flex-shrink-0" />
            <span>You have unsaved changes</span>
          </div>
          <div class="ss-flex ss-gap-2">
            <button type="button" class="ss-btn-secondary ss-text-xs ss-py-1" @click="syncLocal">Discard</button>
            <button type="button" class="ss-btn-primary ss-text-xs ss-py-1" :disabled="settingsStore.saving" @click="save">
              {{ settingsStore.saving ? 'Saving…' : 'Save now' }}
            </button>
          </div>
        </div>
      </Transition>

      <!-- General Settings -->
      <div class="ss-card ss-p-5 ss-mb-4">
        <div class="ss-flex ss-items-center ss-gap-2 ss-mb-1">
          <Cog6ToothIcon class="ss-w-5 ss-h-5 ss-text-gray-400" />
          <h3 class="ss-text-base ss-font-semibold ss-text-gray-900 ss-m-0">General Settings</h3>
        </div>
        <p class="ss-text-xs ss-text-gray-400 ss-mb-4 ss-ml-7">Core plugin behaviour and defaults.</p>

        <div class="ss-space-y-5">
          <div>
            <label class="ss-block ss-text-sm ss-font-medium ss-text-gray-700 ss-mb-1">
              Orders per page
            </label>
            <input
              v-model.number="general.orders_per_page"
              type="number"
              min="5"
              max="100"
              class="ss-input ss-w-24"
              :class="errors.orders_per_page ? 'ss-border-danger-400 focus:ss-ring-danger-500/20 focus:ss-border-danger-500' : ''"
            />
            <p v-if="errors.orders_per_page" class="ss-flex ss-items-center ss-gap-1 ss-text-xs ss-text-danger-600 ss-mt-1">
              <ExclamationCircleIcon class="ss-w-3.5 ss-h-3.5" />
              {{ errors.orders_per_page }}
            </p>
            <p v-else class="ss-text-xs ss-text-gray-400 ss-mt-1">Between 5 and 100.</p>
          </div>

          <div>
            <label class="ss-block ss-text-sm ss-font-medium ss-text-gray-700 ss-mb-1">Default courier</label>
            <select v-model="general.default_courier" class="ss-input ss-max-w-xs">
              <option value="">None — ask each time</option>
              <option v-for="c in enabledCouriers" :key="c.id" :value="c.id">{{ c.name }}</option>
            </select>
            <p class="ss-text-xs ss-text-gray-400 ss-mt-1">Pre-selects this courier when shipping an order.</p>
          </div>

          <label class="ss-flex ss-items-center ss-gap-3 ss-cursor-pointer ss-group">
            <span class="shipsync-toggle" :class="{ 'is-on': general.enable_notifications }" role="switch" :aria-checked="general.enable_notifications" tabindex="0" @click="general.enable_notifications = !general.enable_notifications" @keydown.space.prevent="general.enable_notifications = !general.enable_notifications">
              <span class="shipsync-toggle__thumb" />
            </span>
            <span class="ss-text-sm ss-text-gray-700">Enable email notifications on shipment status changes</span>
          </label>

          <label class="ss-flex ss-items-center ss-gap-3 ss-cursor-pointer ss-group">
            <span class="shipsync-toggle" :class="{ 'is-on': general.show_courier_on_order_email }" role="switch" :aria-checked="general.show_courier_on_order_email" tabindex="0" @click="general.show_courier_on_order_email = !general.show_courier_on_order_email" @keydown.space.prevent="general.show_courier_on_order_email = !general.show_courier_on_order_email">
              <span class="shipsync-toggle__thumb" />
            </span>
            <span class="ss-text-sm ss-text-gray-700">Show courier info on WooCommerce order emails</span>
          </label>
        </div>
      </div>

      <!-- Webhook Settings -->
      <div class="ss-card ss-p-5 ss-mb-4">
        <div class="ss-flex ss-items-center ss-gap-2 ss-mb-1">
          <LinkIcon class="ss-w-5 ss-h-5 ss-text-gray-400" />
          <h3 class="ss-text-base ss-font-semibold ss-text-gray-900 ss-m-0">Webhook Settings</h3>
        </div>
        <p class="ss-text-xs ss-text-gray-400 ss-mb-4 ss-ml-7">Secure courier status callback endpoints.</p>

        <div class="ss-space-y-5">
          <label class="ss-flex ss-items-center ss-gap-3 ss-cursor-pointer">
            <span class="shipsync-toggle" :class="{ 'is-on': webhook.auth_enabled }" role="switch" :aria-checked="webhook.auth_enabled" tabindex="0" @click="webhook.auth_enabled = !webhook.auth_enabled" @keydown.space.prevent="webhook.auth_enabled = !webhook.auth_enabled">
              <span class="shipsync-toggle__thumb" />
            </span>
            <span class="ss-text-sm ss-text-gray-700">Require token authentication on webhook endpoints</span>
          </label>

          <Transition name="expand">
            <div v-if="webhook.auth_enabled" class="ss-space-y-4 ss-pl-0 ss-border-l-2 ss-border-brand-100 ss-ml-1 ss-pl-4">
              <div>
                <label class="ss-block ss-text-sm ss-font-medium ss-text-gray-700 ss-mb-1">Auth method</label>
                <select v-model="webhook.auth_method" class="ss-input ss-max-w-xs">
                  <option v-for="m in AUTH_METHODS" :key="m.value" :value="m.value">{{ m.label }}</option>
                </select>
              </div>

              <div>
                <label class="ss-block ss-text-sm ss-font-medium ss-text-gray-700 ss-mb-1">Auth token</label>
                <div class="ss-flex ss-items-center ss-gap-2 ss-max-w-md">
                  <input
                    v-model="webhook.auth_token"
                    :type="showToken ? 'text' : 'password'"
                    placeholder="Enter or generate a token"
                    class="ss-input ss-flex-1 ss-font-mono ss-text-xs"
                    :class="errors.auth_token ? 'ss-border-danger-400 focus:ss-ring-danger-500/20 focus:ss-border-danger-500' : ''"
                  />
                  <button
                    type="button"
                    class="ss-btn-secondary ss-text-xs ss-flex-shrink-0"
                    :title="showToken ? 'Hide token' : 'Show token'"
                    @click="showToken = !showToken"
                  >{{ showToken ? 'Hide' : 'Show' }}</button>
                  <button
                    type="button"
                    class="ss-btn-secondary ss-text-xs ss-flex-shrink-0"
                    title="Generate a secure random token"
                    @click="generateToken"
                  >
                    <ArrowPathIcon class="ss-w-3.5 ss-h-3.5 ss-mr-1" />
                    Generate
                  </button>
                </div>
                <p v-if="errors.auth_token" class="ss-flex ss-items-center ss-gap-1 ss-text-xs ss-text-danger-600 ss-mt-1">
                  <ExclamationCircleIcon class="ss-w-3.5 ss-h-3.5" />
                  {{ errors.auth_token }}
                </p>
                <p v-else class="ss-text-xs ss-text-gray-400 ss-mt-1">
                  Leave unchanged to keep the current token. Use Generate for a secure 64-character random token.
                </p>
              </div>
            </div>
          </Transition>
        </div>
      </div>

      <!-- Logging Settings -->
      <div class="ss-card ss-p-5 ss-mb-4">
        <div class="ss-flex ss-items-center ss-gap-2 ss-mb-1">
          <DocumentTextIcon class="ss-w-5 ss-h-5 ss-text-gray-400" />
          <h3 class="ss-text-base ss-font-semibold ss-text-gray-900 ss-m-0">Logging</h3>
        </div>
        <p class="ss-text-xs ss-text-gray-400 ss-mb-4 ss-ml-7">Debug logs are written to WooCommerce → Status → Logs.</p>

        <div class="ss-space-y-4">
          <label class="ss-flex ss-items-center ss-gap-3 ss-cursor-pointer">
            <span class="shipsync-toggle" :class="{ 'is-on': logging.enable_courier_logs }" role="switch" :aria-checked="logging.enable_courier_logs" tabindex="0" @click="logging.enable_courier_logs = !logging.enable_courier_logs" @keydown.space.prevent="logging.enable_courier_logs = !logging.enable_courier_logs">
              <span class="shipsync-toggle__thumb" />
            </span>
            <span class="ss-text-sm ss-text-gray-700">Log courier API requests and responses</span>
          </label>

          <label class="ss-flex ss-items-center ss-gap-3 ss-cursor-pointer">
            <span class="shipsync-toggle" :class="{ 'is-on': logging.enable_webhook_logs }" role="switch" :aria-checked="logging.enable_webhook_logs" tabindex="0" @click="logging.enable_webhook_logs = !logging.enable_webhook_logs" @keydown.space.prevent="logging.enable_webhook_logs = !logging.enable_webhook_logs">
              <span class="shipsync-toggle__thumb" />
            </span>
            <span class="ss-text-sm ss-text-gray-700">Log incoming webhook payloads</span>
          </label>
        </div>
      </div>

      <!-- Save (shown when no dirty banner) -->
      <div v-if="!isDirty" class="ss-flex ss-items-center ss-gap-3">
        <button
          type="button"
          class="ss-btn-primary"
          :disabled="settingsStore.saving"
          @click="save"
        >{{ settingsStore.saving ? 'Saving…' : 'Save Settings' }}</button>
        <span class="ss-text-xs ss-text-gray-400">All changes saved</span>
      </div>
    </template>
  </div>
</template>

<style scoped>
.slide-down-enter-active,
.slide-down-leave-active {
  transition: all 0.2s ease;
  overflow: hidden;
}
.slide-down-enter-from,
.slide-down-leave-to {
  opacity: 0;
  max-height: 0;
  transform: translateY(-4px);
}
.slide-down-enter-to,
.slide-down-leave-from {
  max-height: 80px;
}

.expand-enter-active,
.expand-leave-active {
  transition: all 0.25s ease;
  overflow: hidden;
}
.expand-enter-from,
.expand-leave-to {
  opacity: 0;
  max-height: 0;
}
.expand-enter-to,
.expand-leave-from {
  max-height: 300px;
}
</style>
