<script setup>
import { XMarkIcon } from '@heroicons/vue/24/outline'

defineProps({
  visible: { type: Boolean, default: false },
  title: { type: String, default: '' },
})

const emit = defineEmits(['close'])
</script>

<template>
  <Teleport to="body">
    <Transition name="modal">
      <div
        v-if="visible"
        class="ss-fixed ss-inset-0 ss-z-[100000] ss-flex ss-items-center ss-justify-center"
      >
        <div
          class="ss-fixed ss-inset-0 ss-bg-black/40 ss-backdrop-blur-sm"
          @click="emit('close')"
        ></div>
        <Transition name="modal-panel" appear>
          <div class="ss-relative ss-bg-white ss-rounded-card ss-shadow-modal ss-max-w-lg ss-w-full ss-mx-4 ss-z-10">
            <div class="ss-flex ss-items-center ss-justify-between ss-px-6 ss-py-4 ss-border-b ss-border-gray-100">
              <h3 class="ss-text-lg ss-font-semibold ss-text-gray-900 ss-m-0">{{ title }}</h3>
              <button
                class="ss-btn-ghost ss-p-1.5 ss-rounded-full ss--mr-1"
                @click="emit('close')"
              >
                <XMarkIcon class="ss-w-5 ss-h-5" />
              </button>
            </div>
            <div class="ss-px-6 ss-py-4">
              <slot />
            </div>
            <div v-if="$slots.footer" class="ss-px-6 ss-py-4 ss-border-t ss-border-gray-100 ss-bg-gray-50/50 ss-rounded-b-card">
              <slot name="footer" />
            </div>
          </div>
        </Transition>
      </div>
    </Transition>
  </Teleport>
</template>

<style scoped>
.modal-enter-active,
.modal-leave-active {
  transition: opacity 0.2s ease;
}
.modal-enter-from,
.modal-leave-to {
  opacity: 0;
}
.modal-panel-enter-active {
  transition: all 0.25s ease-out;
}
.modal-panel-leave-active {
  transition: all 0.15s ease-in;
}
.modal-panel-enter-from {
  opacity: 0;
  transform: scale(0.95);
}
.modal-panel-leave-to {
  opacity: 0;
  transform: scale(0.95);
}
</style>
