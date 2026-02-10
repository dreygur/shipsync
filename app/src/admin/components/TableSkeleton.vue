<script setup>
defineProps({
  columns: { type: Number, default: 6 },
  rows: { type: Number, default: 5 },
})

const widths = ['ss-w-16', 'ss-w-24', 'ss-w-32', 'ss-w-20', 'ss-w-28', 'ss-w-16']

function getWidth(colIndex) {
  return widths[colIndex % widths.length]
}
</script>

<template>
  <div class="ss-animate-fadeIn">
    <!-- Header skeleton -->
    <div class="ss-flex ss-gap-4 ss-px-4 ss-py-3 ss-border-b ss-border-gray-200 ss-bg-gray-50/60">
      <div
        v-for="col in columns"
        :key="`h-${col}`"
        class="ss-skeleton ss-h-3 ss-flex-1"
        :class="getWidth(col - 1)"
        :style="{ maxWidth: '120px' }"
      ></div>
    </div>
    <!-- Row skeletons -->
    <div
      v-for="row in rows"
      :key="`r-${row}`"
      class="ss-flex ss-gap-4 ss-items-center ss-px-4 ss-py-3.5 ss-border-b ss-border-gray-50"
    >
      <div
        v-for="col in columns"
        :key="`r-${row}-c-${col}`"
        class="ss-skeleton ss-h-3 ss-flex-1"
        :class="getWidth(col - 1)"
        :style="{ maxWidth: col === 1 ? '60px' : '140px' }"
      ></div>
    </div>
  </div>
</template>
