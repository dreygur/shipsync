<script setup>
import { onMounted, computed, watch } from 'vue'
import { useCourierOrdersStore } from '@/stores/courierOrders'
import StatsCard from '@/components/StatsCard.vue'
import SearchBar from '@/components/SearchBar.vue'
import StatusTabs from '@/components/StatusTabs.vue'
import Pagination from '@/components/Pagination.vue'
import LoadingSpinner from '@/components/LoadingSpinner.vue'
import CourierOrderRow from '@/components/courier-orders/CourierOrderRow.vue'

const store = useCourierOrdersStore()

const statusTabs = computed(() => [
  { key: 'all', label: 'All', count: store.stats.total },
  { key: 'in_review', label: 'In Review', count: store.stats.in_review },
  { key: 'pending', label: 'Pending', count: store.stats.pending },
  { key: 'hold', label: 'On Hold', count: store.stats.hold },
  { key: 'delivered', label: 'Delivered', count: store.stats.delivered },
  { key: 'cancelled', label: 'Cancelled', count: store.stats.cancelled },
])

const statsCards = computed(() => [
  { label: 'Total', value: store.stats.total, color: '#2271b1' },
  { label: 'In Review', value: store.stats.in_review, color: '#2271b1' },
  { label: 'Pending', value: store.stats.pending, color: '#dba617' },
  { label: 'On Hold', value: store.stats.hold, color: '#d63638' },
  { label: 'Delivered', value: store.stats.delivered, color: '#00a32a' },
  { label: 'Cancelled', value: store.stats.cancelled, color: '#646970' },
])

onMounted(() => {
  store.fetchOrders()
  store.fetchStats()
})

watch(
  () => [store.statusFilter, store.searchQuery, store.currentPage, store.perPage],
  () => store.fetchOrders(),
)
</script>

<template>
  <div>
    <!-- Stats Cards -->
    <div class="ss-flex ss-flex-wrap ss-gap-3 ss-mb-6">
      <StatsCard
        v-for="card in statsCards"
        :key="card.label"
        :label="card.label"
        :value="card.value"
        :color="card.color"
      />
    </div>

    <!-- Filters & Table -->
    <div class="ss-bg-white ss-rounded-lg ss-border ss-border-gray-200 ss-p-4">
      <div class="ss-flex ss-items-start ss-justify-between ss-gap-4 ss-mb-4 ss-flex-wrap">
        <StatusTabs
          :tabs="statusTabs"
          :model-value="store.statusFilter"
          @update:model-value="store.setFilter"
        />
        <div class="ss-w-64 ss-flex-shrink-0">
          <SearchBar
            :model-value="store.searchQuery"
            placeholder="Search courier orders..."
            @update:model-value="store.setSearch"
          />
        </div>
      </div>

      <LoadingSpinner v-if="store.loading" />

      <div v-else-if="store.orders.length" class="ss-overflow-x-auto">
        <table class="ss-w-full ss-text-left">
          <thead>
            <tr class="ss-border-b ss-border-gray-200">
              <th class="ss-px-3 ss-py-2 ss-text-xs ss-font-semibold ss-text-gray-500 ss-uppercase">Order</th>
              <th class="ss-px-3 ss-py-2 ss-text-xs ss-font-semibold ss-text-gray-500 ss-uppercase">Courier</th>
              <th class="ss-px-3 ss-py-2 ss-text-xs ss-font-semibold ss-text-gray-500 ss-uppercase">Consignment</th>
              <th class="ss-px-3 ss-py-2 ss-text-xs ss-font-semibold ss-text-gray-500 ss-uppercase">Tracking</th>
              <th class="ss-px-3 ss-py-2 ss-text-xs ss-font-semibold ss-text-gray-500 ss-uppercase">Customer</th>
              <th class="ss-px-3 ss-py-2 ss-text-xs ss-font-semibold ss-text-gray-500 ss-uppercase ss-text-right">COD</th>
              <th class="ss-px-3 ss-py-2 ss-text-xs ss-font-semibold ss-text-gray-500 ss-uppercase ss-text-right">Charge</th>
              <th class="ss-px-3 ss-py-2 ss-text-xs ss-font-semibold ss-text-gray-500 ss-uppercase">Status</th>
              <th class="ss-px-3 ss-py-2 ss-text-xs ss-font-semibold ss-text-gray-500 ss-uppercase">Date</th>
            </tr>
          </thead>
          <tbody>
            <CourierOrderRow
              v-for="order in store.orders"
              :key="order.order_id"
              :order="order"
            />
          </tbody>
        </table>

        <Pagination
          :current-page="store.currentPage"
          :total-pages="store.totalPages"
          :per-page="store.perPage"
          :total-items="store.totalItems"
          @update:current-page="store.setPage"
          @update:per-page="store.setPerPage"
        />
      </div>

      <div v-else class="ss-text-center ss-py-12 ss-text-gray-500">
        <p class="ss-text-lg ss-mb-2">No courier orders found</p>
        <p class="ss-text-sm">Orders sent to couriers will appear here.</p>
      </div>
    </div>
  </div>
</template>
