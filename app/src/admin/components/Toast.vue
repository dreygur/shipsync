<script setup>
import { watch } from 'vue'
import {
  CheckCircleIcon,
  ExclamationTriangleIcon,
  InformationCircleIcon,
  XMarkIcon,
} from '@heroicons/vue/24/outline'

const props = defineProps({
  message: { type: String, default: '' },
  type: { type: String, default: 'success' }, // 'success', 'error', 'info'
  visible: { type: Boolean, default: false },
  duration: { type: Number, default: 3000 },
})

const emit = defineEmits(['close'])

watch(() => props.visible, (val) => {
  if (val && props.duration > 0) {
    setTimeout(() => emit('close'), props.duration)
  }
})

const typeConfig = {
  success: {
    border: 'ss-border-l-success-500',
    bg: 'ss-bg-success-50',
    text: 'ss-text-success-700',
    icon: CheckCircleIcon,
  },
  error: {
    border: 'ss-border-l-danger-500',
    bg: 'ss-bg-danger-50',
    text: 'ss-text-danger-700',
    icon: ExclamationTriangleIcon,
  },
  info: {
    border: 'ss-border-l-brand-500',
    bg: 'ss-bg-brand-50',
    text: 'ss-text-brand-700',
    icon: InformationCircleIcon,
  },
}
</script>

<template>
  <Transition name="toast">
    <div
      v-if="visible"
      class="ss-fixed ss-top-8 ss-right-8 ss-z-[100001] ss-max-w-sm ss-w-full ss-rounded-btn ss-shadow-elevated ss-border-l-4 ss-overflow-hidden"
      :class="[typeConfig[type]?.bg || typeConfig.info.bg, typeConfig[type]?.border || typeConfig.info.border]"
    >
      <div class="ss-flex ss-items-start ss-gap-3 ss-px-4 ss-py-3">
        <component
          :is="typeConfig[type]?.icon || typeConfig.info.icon"
          class="ss-w-5 ss-h-5 ss-flex-shrink-0 ss-mt-0.5"
          :class="typeConfig[type]?.text || typeConfig.info.text"
        />
        <span class="ss-text-sm ss-text-gray-800 ss-flex-1">{{ message }}</span>
        <button
          class="ss-p-0.5 ss-rounded-full ss-text-gray-400 hover:ss-text-gray-600 hover:ss-bg-black/5 ss-cursor-pointer ss-bg-transparent ss-border-0 ss-transition-colors ss-flex-shrink-0"
          @click="emit('close')"
        >
          <XMarkIcon class="ss-w-4 ss-h-4" />
        </button>
      </div>
    </div>
  </Transition>
</template>

<style scoped>
.toast-enter-active,
.toast-leave-active {
  transition: all 0.3s ease;
}
.toast-enter-from {
  opacity: 0;
  transform: translateX(100%);
}
.toast-leave-to {
  opacity: 0;
  transform: translateY(-20px);
}
</style>
