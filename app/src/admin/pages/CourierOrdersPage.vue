<script setup>
import { onMounted, computed, watch } from 'vue'
import { useCourierOrdersStore } from '@/stores/courierOrders'
import StatsCard from '@/components/StatsCard.vue'
import SearchBar from '@/components/SearchBar.vue'
import StatusTabs from '@/components/StatusTabs.vue'
import Pagination from '@/components/Pagination.vue'
import TableSkeleton from '@/components/TableSkeleton.vue'
import CourierOrderRow from '@/components/courier-orders/CourierOrderRow.vue'
import {
  TruckIcon,
  ClipboardDocumentListIcon,
  MagnifyingGlassCircleIcon,
  ClockIcon,
  ExclamationTriangleIcon,
  CheckCircleIcon,
  XCircleIcon,
} from '@heroicons/vue/24/outline'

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
  { label: 'Total', value: store.stats.total, icon: ClipboardDocumentListIcon, iconBgClass: 'ss-bg-brand-100 ss-text-brand-600' },
  { label: 'In Review', value: store.stats.in_review, icon: MagnifyingGlassCircleIcon, iconBgClass: 'ss-bg-brand-100 ss-text-brand-600' },
  { label: 'Pending', value: store.stats.pending, icon: ClockIcon, iconBgClass: 'ss-bg-warning-100 ss-text-warning-600' },
  { label: 'On Hold', value: store.stats.hold, icon: ExclamationTriangleIcon, iconBgClass: 'ss-bg-danger-100 ss-text-danger-600' },
  { label: 'Delivered', value: store.stats.delivered, icon: CheckCircleIcon, iconBgClass: 'ss-bg-success-100 ss-text-success-600' },
  { label: 'Cancelled', value: store.stats.cancelled, icon: XCircleIcon, iconBgClass: 'ss-bg-gray-100 ss-text-gray-500' },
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
    <div class="ss-flex ss-flex-wrap ss-gap-3 ss-mb-6 ss-stagger">
      <StatsCard
        v-for="card in statsCards"
        :key="card.label"
        :label="card.label"
        :value="card.value"
        :icon="card.icon"
        :icon-bg-class="card.iconBgClass"
      />
    </div>

    <!-- Filters & Table -->
    <div class="ss-card ss-p-4 lg:ss-p-5">
      <div class="ss-flex ss-flex-col sm:ss-flex-row sm:ss-items-start ss-justify-between ss-gap-3 ss-mb-4">
        <StatusTabs
          :tabs="statusTabs"
          :model-value="store.statusFilter"
          @update:model-value="store.setFilter"
        />
        <div class="ss-w-full sm:ss-w-64 ss-flex-shrink-0">
          <SearchBar
            :model-value="store.searchQuery"
            placeholder="Search courier orders..."
            @update:model-value="store.setSearch"
          />
        </div>
      </div>

      <TableSkeleton v-if="store.loading" :columns="9" :rows="5" />

      <template v-else-if="store.orders.length">
        <!-- Desktop table -->
        <div class="ss-hidden lg:ss-block ss-overflow-x-auto ss--mx-5">
          <table class="ss-table">
            <thead>
              <tr>
                <th>Order</th>
                <th>Courier</th>
                <th>Consignment</th>
                <th>Tracking</th>
                <th>Customer</th>
                <th class="ss-text-right">COD</th>
                <th class="ss-text-right">Charge</th>
                <th>Status</th>
                <th>Date</th>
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
        </div>

        <!-- Mobile cards -->
        <div class="lg:ss-hidden ss-space-y-3">
          <CourierOrderRow
            v-for="order in store.orders"
            :key="'card-' + order.order_id"
            :order="order"
            variant="card"
          />
        </div>

        <div class="ss-px-0 lg:ss-px-5">
          <Pagination
            :current-page="store.currentPage"
            :total-pages="store.totalPages"
            :per-page="store.perPage"
            :total-items="store.totalItems"
            @update:current-page="store.setPage"
            @update:per-page="store.setPerPage"
          />
        </div>
      </template>

      <div v-else class="ss-text-center ss-py-16">
        <TruckIcon class="ss-w-12 ss-h-12 ss-text-gray-300 ss-mx-auto ss-mb-3" />
        <p class="ss-text-lg ss-font-medium ss-text-gray-600 ss-mb-1">No courier orders found</p>
        <p class="ss-text-sm ss-text-gray-400">Orders sent to couriers will appear here.</p>
      </div>
    </div>
  </div>
</template>
