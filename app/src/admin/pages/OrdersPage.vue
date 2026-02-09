<script setup>
import { onMounted, ref, computed, watch, inject } from 'vue'
import { useOrdersStore } from '@/stores/orders'
import StatsCard from '@/components/StatsCard.vue'
import SearchBar from '@/components/SearchBar.vue'
import StatusTabs from '@/components/StatusTabs.vue'
import Pagination from '@/components/Pagination.vue'
import LoadingSpinner from '@/components/LoadingSpinner.vue'
import OrderRow from '@/components/orders/OrderRow.vue'
import CourierSelectModal from '@/components/orders/CourierSelectModal.vue'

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
  { label: 'Total', value: store.stats.total, color: '#2271b1' },
  { label: 'Pending', value: store.stats.pending, color: '#dba617' },
  { label: 'Processing', value: store.stats.processing, color: '#2271b1' },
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
            placeholder="Search orders..."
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
              <th class="ss-px-3 ss-py-2 ss-text-xs ss-font-semibold ss-text-gray-500 ss-uppercase">Customer</th>
              <th class="ss-px-3 ss-py-2 ss-text-xs ss-font-semibold ss-text-gray-500 ss-uppercase ss-text-right">Total</th>
              <th class="ss-px-3 ss-py-2 ss-text-xs ss-font-semibold ss-text-gray-500 ss-uppercase ss-text-center">Qty</th>
              <th class="ss-px-3 ss-py-2 ss-text-xs ss-font-semibold ss-text-gray-500 ss-uppercase">Status</th>
              <th class="ss-px-3 ss-py-2 ss-text-xs ss-font-semibold ss-text-gray-500 ss-uppercase">Courier</th>
              <th class="ss-px-3 ss-py-2 ss-text-xs ss-font-semibold ss-text-gray-500 ss-uppercase">Delivery</th>
              <th class="ss-px-3 ss-py-2 ss-text-xs ss-font-semibold ss-text-gray-500 ss-uppercase">Date</th>
              <th class="ss-px-3 ss-py-2 ss-text-xs ss-font-semibold ss-text-gray-500 ss-uppercase">Actions</th>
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
        <p class="ss-text-lg ss-mb-2">No orders found</p>
        <p class="ss-text-sm">Try adjusting your filters or search query.</p>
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
