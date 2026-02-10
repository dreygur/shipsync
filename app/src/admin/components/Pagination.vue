<script setup>
import { computed } from 'vue'
import { ChevronLeftIcon, ChevronRightIcon } from '@heroicons/vue/20/solid'

const props = defineProps({
  currentPage: { type: Number, required: true },
  totalPages: { type: Number, required: true },
  perPage: { type: Number, default: 20 },
  totalItems: { type: Number, default: 0 },
})

const emit = defineEmits(['update:currentPage', 'update:perPage'])

const pages = computed(() => {
  const range = []
  const total = props.totalPages
  const current = props.currentPage

  if (total <= 7) {
    for (let i = 1; i <= total; i++) range.push(i)
    return range
  }

  range.push(1)
  if (current > 3) range.push('...')
  for (let i = Math.max(2, current - 1); i <= Math.min(total - 1, current + 1); i++) {
    range.push(i)
  }
  if (current < total - 2) range.push('...')
  range.push(total)
  return range
})

const perPageOptions = [10, 20, 50, 100]
</script>

<template>
  <div v-if="totalPages > 0" class="ss-flex ss-flex-col sm:ss-flex-row ss-items-center ss-justify-between ss-gap-3 ss-mt-4 ss-pt-4 ss-border-t ss-border-gray-100">
    <div class="ss-flex ss-items-center ss-gap-2 ss-text-sm ss-text-gray-600">
      <span>Show</span>
      <select
        :value="perPage"
        class="ss-input ss-w-auto ss-py-1 ss-px-2 ss-text-sm"
        @change="emit('update:perPage', Number($event.target.value))"
      >
        <option v-for="opt in perPageOptions" :key="opt" :value="opt">{{ opt }}</option>
      </select>
      <span>of {{ totalItems }} items</span>
    </div>

    <div class="ss-flex ss-items-center ss-gap-1">
      <button
        class="ss-btn-ghost ss-p-1.5"
        :disabled="currentPage <= 1"
        @click="emit('update:currentPage', currentPage - 1)"
      >
        <ChevronLeftIcon class="ss-w-4 ss-h-4" />
      </button>

      <template v-for="page in pages" :key="page">
        <span v-if="page === '...'" class="ss-px-2 ss-py-1 ss-text-sm ss-text-gray-400">...</span>
        <button
          v-else
          class="ss-min-w-[32px] ss-h-8 ss-text-sm ss-rounded-btn ss-cursor-pointer ss-border-0 ss-transition-colors ss-duration-150"
          :class="page === currentPage
            ? 'ss-bg-brand-500 ss-text-white'
            : 'ss-bg-transparent ss-text-gray-600 hover:ss-bg-gray-100'"
          @click="emit('update:currentPage', page)"
        >{{ page }}</button>
      </template>

      <button
        class="ss-btn-ghost ss-p-1.5"
        :disabled="currentPage >= totalPages"
        @click="emit('update:currentPage', currentPage + 1)"
      >
        <ChevronRightIcon class="ss-w-4 ss-h-4" />
      </button>
    </div>
  </div>
</template>
