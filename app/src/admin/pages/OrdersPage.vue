<script setup>
import { onMounted, ref, computed, watch, inject } from 'vue'
import { useOrdersStore } from '@/stores/orders'
import StatsCard from '@/components/StatsCard.vue'
import SearchBar from '@/components/SearchBar.vue'
import StatusTabs from '@/components/StatusTabs.vue'
import Pagination from '@/components/Pagination.vue'
import TableSkeleton from '@/components/TableSkeleton.vue'
import OrderRow from '@/components/orders/OrderRow.vue'
import CourierSelectModal from '@/components/orders/CourierSelectModal.vue'
import {
  InboxIcon,
  ClipboardDocumentListIcon,
  ClockIcon,
  ArrowPathIcon,
  CheckCircleIcon,
  XCircleIcon,
} from '@heroicons/vue/24/outline'

const store = useOrdersStore()
const notify = inject('notify')

const courierModal = ref({
  visible: false,
  orderId: null,
  couriers: [],
})

const statusTabs = computed(() => [
  { key: 'all', label: 'All', count: store.stats.total },
  { key: 'pending', label: 'Pending', count: store.stats.pending },
  { key: 'processing', label: 'Processing', count: store.stats.processing },
  { key: 'completed', label: 'Delivered', count: store.stats.delivered },
  { key: 'cancelled', label: 'Cancelled', count: store.stats.cancelled },
])

const statsCards = computed(() => [
  { label: 'Total', value: store.stats.total, icon: ClipboardDocumentListIcon, iconBgClass: 'ss-bg-brand-100 ss-text-brand-600' },
  { label: 'Pending', value: store.stats.pending, icon: ClockIcon, iconBgClass: 'ss-bg-warning-100 ss-text-warning-600' },
  { label: 'Processing', value: store.stats.processing, icon: ArrowPathIcon, iconBgClass: 'ss-bg-brand-100 ss-text-brand-600' },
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

async function handleStatusChange(orderId, newStatus) {
  try {
    const result = await store.updateOrderStatus(orderId, newStatus)
    if (result.courier_action === 'select_required') {
      courierModal.value = {
        visible: true,
        orderId: result.order_id,
        couriers: result.couriers,
      }
    } else {
      notify({ message: result.message || 'Status updated', type: 'success' })
      store.fetchOrders()
      store.fetchStats()
    }
  } catch (error) {
    notify({ message: error.message || 'Failed to update status', type: 'error' })
  }
}

async function handleCourierSelect(courierId) {
  const orderId = courierModal.value.orderId
  courierModal.value.visible = false
  try {
    const result = await store.shipOrder(orderId, courierId)
    notify({ message: result.message || 'Order sent to courier', type: 'success' })
    store.fetchOrders()
    store.fetchStats()
  } catch (error) {
    notify({ message: error.message || 'Failed to send to courier', type: 'error' })
  }
}

function onCopy() {
  notify({ message: 'Order details copied to clipboard', type: 'success' })
}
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
            placeholder="Search orders..."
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
                <th>Customer</th>
                <th class="ss-text-right">Total</th>
                <th class="ss-text-center">Qty</th>
                <th>Status</th>
                <th>Courier</th>
                <th>Delivery</th>
                <th>Date</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <OrderRow
                v-for="order in store.orders"
                :key="order.id"
                :order="order"
                @status-change="handleStatusChange"
                @copy="onCopy"
              />
            </tbody>
          </table>
        </div>

        <!-- Mobile cards -->
        <div class="lg:ss-hidden ss-space-y-3">
          <OrderRow
            v-for="order in store.orders"
            :key="'card-' + order.id"
            :order="order"
            variant="card"
            @status-change="handleStatusChange"
            @copy="onCopy"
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
        <InboxIcon class="ss-w-12 ss-h-12 ss-text-gray-300 ss-mx-auto ss-mb-3" />
        <p class="ss-text-lg ss-font-medium ss-text-gray-600 ss-mb-1">No orders found</p>
        <p class="ss-text-sm ss-text-gray-400">Try adjusting your filters or search query.</p>
      </div>
    </div>

    <CourierSelectModal
      :visible="courierModal.visible"
      :couriers="courierModal.couriers"
      :order-id="courierModal.orderId"
      @select="handleCourierSelect"
      @close="courierModal.visible = false"
    />
  </div>
</template>
