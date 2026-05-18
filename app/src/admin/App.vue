<script setup>
import { RouterView, RouterLink, useRoute } from 'vue-router'
import { computed, ref, provide } from 'vue'
import Toast from '@/components/Toast.vue'
import {
  ClipboardDocumentListIcon,
  TruckIcon,
  Cog6ToothIcon,
  AdjustmentsHorizontalIcon,
} from '@heroicons/vue/24/outline'

const route = useRoute()

const navItems = [
  { to: '/orders', label: 'Orders', icon: ClipboardDocumentListIcon },
  { to: '/courier-orders', label: 'Courier Orders', icon: TruckIcon },
  { to: '/courier-settings', label: 'Courier Integration', icon: AdjustmentsHorizontalIcon },
  { to: '/settings', label: 'Settings', icon: Cog6ToothIcon },
]

const currentPath = computed(() => route.path)

// Multi-toast queue
const toasts = ref([])
let _tid = 0

function notify({ message, type = 'success', duration = 4000 }) {
  const id = ++_tid
  toasts.value.push({ id, message, type, duration })
}

function dismissToast(id) {
  const idx = toasts.value.findIndex(t => t.id === id)
  if (idx !== -1) toasts.value.splice(idx, 1)
}

provide('notify', notify)

const version = window.shipsyncAdmin?.version || ''
</script>

<template>
  <div class="shipsync-wrap ss-p-4 sm:ss-p-6">
    <!-- Header -->
    <div class="ss-flex ss-items-center ss-justify-between ss-mb-6 ss-mt-4">
      <div class="ss-flex ss-items-center ss-gap-2.5">
        <svg class="ss-w-7 ss-h-7 ss-text-brand-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
          <path d="M20 7.5L12 3L4 7.5M20 7.5L12 12M20 7.5V16.5L12 21M4 7.5L12 12M4 7.5V16.5L12 21M12 12V21" />
        </svg>
        <h1 class="ss-text-xl ss-font-bold ss-text-brand-700 ss-m-0">ShipSync</h1>
        <span
          v-if="version"
          class="ss-text-xs ss-font-medium ss-text-brand-500 ss-bg-brand-50 ss-px-2 ss-py-0.5 ss-rounded-badge"
        >v{{ version }}</span>
      </div>
    </div>

    <!-- Navigation -->
    <nav class="ss-flex ss-gap-1 ss-mb-6 ss-bg-gray-100 ss-rounded-card ss-p-1 ss-overflow-x-auto ss-scrollbar-none">
      <RouterLink
        v-for="item in navItems"
        :key="item.to"
        :to="item.to"
        class="ss-flex ss-items-center ss-gap-1.5 ss-px-3 sm:ss-px-4 ss-py-2 ss-text-sm ss-font-medium ss-no-underline ss-rounded-btn ss-transition-all ss-duration-150 ss-whitespace-nowrap ss-flex-shrink-0"
        :class="currentPath === item.to
          ? 'ss-bg-white ss-text-brand-600 ss-shadow-card'
          : 'ss-text-gray-600 hover:ss-text-gray-900 hover:ss-bg-white/50'"
      >
        <component :is="item.icon" class="ss-w-4 ss-h-4" />
        <span class="ss-hidden sm:ss-inline">{{ item.label }}</span>
      </RouterLink>
    </nav>

    <!-- Page content -->
    <Transition name="page" mode="out-in">
      <RouterView :key="route.path" />
    </Transition>

    <!-- Toast stack -->
    <div class="ss-fixed ss-top-8 ss-right-8 ss-z-[100001] ss-flex ss-flex-col ss-gap-2 ss-w-80 ss-pointer-events-none">
      <TransitionGroup name="toast" tag="div" class="ss-flex ss-flex-col ss-gap-2">
        <div
          v-for="toast in toasts"
          :key="toast.id"
          class="ss-pointer-events-auto"
        >
          <Toast
            :id="toast.id"
            :message="toast.message"
            :type="toast.type"
            :duration="toast.duration"
            @close="dismissToast"
          />
        </div>
      </TransitionGroup>
    </div>

    <!-- Footer -->
    <div class="ss-mt-8 ss-pt-4 ss-border-t ss-border-gray-200 ss-text-center ss-text-xs ss-text-gray-400">
      Made by <a href="https://slishee.com" target="_blank" rel="noopener noreferrer" class="ss-text-gray-500 hover:ss-text-brand-600 ss-no-underline ss-font-medium ss-transition-colors">Slishee</a>
    </div>
  </div>
</template>

<style>
.toast-move,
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
  transform: translateX(100%);
}
.toast-leave-active {
  position: absolute;
}
</style>
