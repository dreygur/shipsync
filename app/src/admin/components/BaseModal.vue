<script setup>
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
          class="ss-fixed ss-inset-0 ss-bg-black ss-bg-opacity-50"
          @click="emit('close')"
        ></div>
        <div class="ss-relative ss-bg-white ss-rounded-lg ss-shadow-xl ss-max-w-lg ss-w-full ss-mx-4 ss-z-10">
          <div class="ss-flex ss-items-center ss-justify-between ss-px-6 ss-py-4 ss-border-b ss-border-gray-200">
            <h3 class="ss-text-lg ss-font-semibold ss-text-gray-900">{{ title }}</h3>
            <button
              class="ss-text-gray-400 hover:ss-text-gray-600 ss-cursor-pointer ss-bg-transparent ss-border-0 ss-text-xl ss-leading-none"
              @click="emit('close')"
            >&times;</button>
          </div>
          <div class="ss-px-6 ss-py-4">
            <slot />
          </div>
        </div>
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
</style>
