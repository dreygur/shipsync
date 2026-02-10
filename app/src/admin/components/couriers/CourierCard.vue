<script setup>
import { ref, computed, inject } from 'vue'
import { useCouriersStore } from '@/stores/couriers'
import { settingsApi } from '@/api/client'
import {
  CheckCircleIcon,
  XCircleIcon,
  BanknotesIcon,
} from '@heroicons/vue/24/outline'

const props = defineProps({
  courier: { type: Object, required: true },
  settings: { type: Object, default: () => ({}) },
  settingsFields: { type: Object, default: () => ({}) },
})

const emit = defineEmits(['saved'])
const notify = inject('notify')
const store = useCouriersStore()

const localSettings = ref({ ...props.settings })
const saving = ref(false)

const testResult = computed(() => store.testResults[props.courier.id])
const balanceResult = computed(() => store.balanceResults[props.courier.id])

async function save() {
  saving.value = true
  try {
    await settingsApi.update({
      couriers: {
        [props.courier.id]: localSettings.value,
      },
    })
    notify({ message: `${props.courier.name} settings saved`, type: 'success' })
    emit('saved')
  } catch (error) {
    notify({ message: error.message || 'Failed to save settings', type: 'error' })
  } finally {
    saving.value = false
  }
}

function testConnection() {
  store.testConnection(props.courier.id).catch(() => {})
}

function getBalance() {
  store.getBalance(props.courier.id).catch(() => {})
}
</script>

<template>
  <div class="ss-card ss-p-5">
    <!-- Header -->
    <div class="ss-flex ss-items-center ss-justify-between ss-mb-4">
      <div class="ss-flex ss-items-center ss-gap-3">
        <h3 class="ss-text-base ss-font-semibold ss-text-gray-900 ss-m-0">{{ courier.name }}</h3>
        <span
          class="ss-inline-flex ss-items-center ss-gap-1 ss-text-xs ss-px-2 ss-py-0.5 ss-rounded-badge ss-font-medium"
          :class="courier.enabled
            ? 'ss-bg-success-100 ss-text-success-700'
            : 'ss-bg-gray-100 ss-text-gray-500'"
        >
          <span
            class="ss-w-1.5 ss-h-1.5 ss-rounded-full"
            :class="courier.enabled ? 'ss-bg-success-500' : 'ss-bg-gray-400'"
          ></span>
          {{ courier.enabled ? 'Enabled' : 'Disabled' }}
        </span>
      </div>
    </div>

    <!-- Settings Fields -->
    <div class="ss-space-y-4 ss-mb-5">
      <div v-for="(field, key) in settingsFields" :key="key">
        <!-- Checkbox -->
        <label v-if="field.type === 'checkbox'" class="ss-flex ss-items-center ss-gap-2 ss-cursor-pointer ss-p-2 ss-rounded-btn hover:ss-bg-gray-50 ss-transition-colors ss--ml-2">
          <input
            v-model="localSettings[key]"
            type="checkbox"
            class="ss-accent-brand-500"
            :true-value="true"
            :false-value="false"
          />
          <span class="ss-text-sm ss-font-medium ss-text-gray-700">{{ field.title }}</span>
        </label>

        <!-- Text / Password -->
        <div v-else-if="field.type === 'text' || field.type === 'password'">
          <label class="ss-block ss-text-sm ss-font-medium ss-text-gray-700 ss-mb-1">{{ field.title }}</label>
          <input
            v-model="localSettings[key]"
            :type="field.type"
            :placeholder="field.default || ''"
            class="ss-input ss-max-w-md"
          />
          <p v-if="field.description" class="ss-text-xs ss-text-gray-500 ss-mt-1">{{ field.description }}</p>
        </div>

        <!-- HTML (informational) -->
        <div v-else-if="field.type === 'html'">
          <label class="ss-block ss-text-sm ss-font-medium ss-text-gray-700 ss-mb-1">{{ field.title }}</label>
          <div class="ss-text-sm ss-text-gray-600">{{ field.description }}</div>
        </div>
      </div>
    </div>

    <!-- Actions -->
    <div class="ss-flex ss-flex-wrap ss-items-center ss-gap-3 ss-pt-4 ss-border-t ss-border-gray-100">
      <button
        class="ss-btn-primary"
        :disabled="saving"
        @click="save"
      >{{ saving ? 'Saving...' : 'Save Settings' }}</button>

      <button
        class="ss-btn-secondary"
        :disabled="testResult?.loading"
        @click="testConnection"
      >{{ testResult?.loading ? 'Testing...' : 'Test Connection' }}</button>

      <button
        class="ss-btn-secondary"
        :disabled="balanceResult?.loading"
        @click="getBalance"
      >{{ balanceResult?.loading ? 'Checking...' : 'Get Balance' }}</button>

      <!-- Test Result -->
      <span
        v-if="testResult && !testResult.loading"
        class="ss-inline-flex ss-items-center ss-gap-1.5 ss-text-sm"
        :class="testResult.success ? 'ss-text-success-600' : 'ss-text-danger-600'"
      >
        <CheckCircleIcon v-if="testResult.success" class="ss-w-4 ss-h-4" />
        <XCircleIcon v-else class="ss-w-4 ss-h-4" />
        {{ testResult.message }}
      </span>

      <!-- Balance Result -->
      <span
        v-if="balanceResult && !balanceResult.loading && !balanceResult.error"
        class="ss-inline-flex ss-items-center ss-gap-1.5 ss-text-sm ss-text-gray-700"
      >
        <BanknotesIcon class="ss-w-4 ss-h-4 ss-text-success-500" />
        Balance: &#2547;{{ balanceResult.balance ?? balanceResult.current_balance ?? '--' }}
      </span>
      <span
        v-if="balanceResult?.error"
        class="ss-inline-flex ss-items-center ss-gap-1.5 ss-text-sm ss-text-danger-600"
      >
        <XCircleIcon class="ss-w-4 ss-h-4" />
        {{ balanceResult.error }}
      </span>
    </div>
  </div>
</template>
