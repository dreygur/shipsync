<script setup>
import { watch } from 'vue'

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

const typeStyles = {
  success: 'ss-bg-green-50 ss-border-green-400 ss-text-green-800',
  error: 'ss-bg-red-50 ss-border-red-400 ss-text-red-800',
  info: 'ss-bg-blue-50 ss-border-blue-400 ss-text-blue-800',
}
</script>

<template>
  <Transition name="toast">
    <div
      v-if="visible"
      class="ss-fixed ss-top-8 ss-right-8 ss-z-[100001] ss-max-w-sm ss-w-full ss-px-4 ss-py-3 ss-rounded ss-border ss-shadow-lg ss-text-sm"
      :class="typeStyles[type] || typeStyles.info"
    >
      <div class="ss-flex ss-items-center ss-justify-between">
        <span>{{ message }}</span>
        <button
          class="ss-ml-3 ss-text-current ss-opacity-60 hover:ss-opacity-100 ss-cursor-pointer ss-bg-transparent ss-border-0 ss-text-lg ss-leading-none"
          @click="emit('close')"
        >&times;</button>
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
