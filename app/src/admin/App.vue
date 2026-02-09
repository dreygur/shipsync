<script setup>
import { RouterView, RouterLink, useRoute } from 'vue-router'
import { computed, ref, provide } from 'vue'
import Toast from '@/components/Toast.vue'

const route = useRoute()

const navItems = [
  { to: '/orders', label: 'Orders' },
  { to: '/courier-orders', label: 'Courier Orders' },
  { to: '/courier-settings', label: 'Courier Integration' },
  { to: '/settings', label: 'Settings' },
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
    <div class="ss-flex ss-items-center ss-justify-between ss-mb-4">
      <h1 class="ss-text-2xl ss-font-bold">ShipSync</h1>
      <span v-if="version" class="ss-text-xs ss-text-gray-400">v{{ version }}</span>
    </div>
    <nav class="ss-flex ss-gap-2 ss-mb-6 ss-border-b ss-border-gray-200 ss-pb-0">
      <RouterLink
        v-for="item in navItems"
        :key="item.to"
        :to="item.to"
        class="ss-px-4 ss-py-2 ss-text-sm ss-font-medium ss-no-underline ss-border-b-2 ss--mb-px"
        :class="currentPath === item.to
          ? 'ss-border-blue-500 ss-text-blue-600'
          : 'ss-border-transparent ss-text-gray-600 hover:ss-text-gray-900 hover:ss-border-gray-300'"
      >
        {{ item.label }}
      </RouterLink>
    </nav>
    <RouterView />

    <Toast
      :visible="toast.visible"
      :message="toast.message"
      :type="toast.type"
      @close="toast.visible = false"
    />
  </div>
</template>
