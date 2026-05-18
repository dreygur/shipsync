<script setup>
import { onMounted } from 'vue'
import {
  CheckCircleIcon,
  ExclamationTriangleIcon,
  InformationCircleIcon,
  XMarkIcon,
} from '@heroicons/vue/24/outline'

const props = defineProps({
  id: { type: Number, required: true },
  message: { type: String, required: true },
  type: { type: String, default: 'success' },
  duration: { type: Number, default: 4000 },
})

const emit = defineEmits(['close'])

onMounted(() => {
  if (props.duration > 0) {
    setTimeout(() => emit('close', props.id), props.duration)
  }
})

const typeConfig = {
  success: {
    border: 'ss-border-l-success-500',
    bg: 'ss-bg-white',
    iconColor: 'ss-text-success-500',
    icon: CheckCircleIcon,
  },
  error: {
    border: 'ss-border-l-danger-500',
    bg: 'ss-bg-white',
    iconColor: 'ss-text-danger-500',
    icon: ExclamationTriangleIcon,
  },
  info: {
    border: 'ss-border-l-brand-500',
    bg: 'ss-bg-white',
    iconColor: 'ss-text-brand-500',
    icon: InformationCircleIcon,
  },
}

const cfg = typeConfig[props.type] ?? typeConfig.info
</script>

<template>
  <div
    class="ss-w-full ss-rounded-btn ss-shadow-elevated ss-border ss-border-gray-100 ss-border-l-4 ss-overflow-hidden"
    :class="[cfg.bg, cfg.border]"
  >
    <div class="ss-flex ss-items-start ss-gap-3 ss-px-4 ss-py-3">
      <component
        :is="cfg.icon"
        class="ss-w-5 ss-h-5 ss-flex-shrink-0 ss-mt-0.5"
        :class="cfg.iconColor"
      />
      <span class="ss-text-sm ss-text-gray-800 ss-flex-1">{{ message }}</span>
      <button
        type="button"
        class="ss-p-0.5 ss-rounded-full ss-text-gray-400 hover:ss-text-gray-600 hover:ss-bg-gray-100 ss-cursor-pointer ss-bg-transparent ss-border-0 ss-transition-colors ss-flex-shrink-0"
        @click="emit('close', id)"
      >
        <XMarkIcon class="ss-w-4 ss-h-4" />
      </button>
    </div>
  </div>
</template>
