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

// Notification system
const toast = ref({ visible: false, message: '', type: 'success' })

function notify({ message, type = 'success' }) {
  toast.value = { visible: true, message, type }
}

provide('notify', notify)

const version = window.shipsyncAdmin?.version || ''
</script>

<template>
  <div class="shipsync-wrap">
    <!-- Header -->
    <div class="ss-flex ss-items-center ss-justify-between ss-mb-6">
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
    <nav class="ss-flex ss-gap-1 ss-mb-6 ss-bg-gray-100 ss-rounded-card ss-p-1">
      <RouterLink
        v-for="item in navItems"
        :key="item.to"
        :to="item.to"
        class="ss-flex ss-items-center ss-gap-1.5 ss-px-4 ss-py-2 ss-text-sm ss-font-medium ss-no-underline ss-rounded-btn ss-transition-all ss-duration-150"
        :class="currentPath === item.to
          ? 'ss-bg-white ss-text-brand-600 ss-shadow-card'
          : 'ss-text-gray-600 hover:ss-text-gray-900 hover:ss-bg-white/50'"
      >
        <component :is="item.icon" class="ss-w-4 ss-h-4" />
        {{ item.label }}
      </RouterLink>
    </nav>

    <!-- Page content with transition -->
    <Transition name="page" mode="out-in">
      <RouterView :key="route.path" />
    </Transition>

    <Toast
      :visible="toast.visible"
      :message="toast.message"
      :type="toast.type"
      @close="toast.visible = false"
    />
  </div>
</template>
