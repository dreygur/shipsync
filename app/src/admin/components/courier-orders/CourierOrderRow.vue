<script setup>
import StatusBadge from '@/components/StatusBadge.vue'

defineProps({
  order: { type: Object, required: true },
  variant: { type: String, default: 'table' },
})

const courierNames = {
  steadfast: 'Steadfast',
  pathao: 'Pathao',
  redx: 'RedX',
}
</script>

<template>
  <!-- Desktop table row -->
  <tr v-if="variant === 'table'">
    <td class="ss-font-semibold ss-text-gray-900">#{{ order.order_number }}</td>
    <td>
      {{ courierNames[order.courier_service] || order.courier_service }}
    </td>
    <td>
      <code v-if="order.consignment_id" class="ss-text-xs ss-font-mono ss-bg-gray-100 ss-px-1.5 ss-py-0.5 ss-rounded ss-text-gray-700">{{ order.consignment_id }}</code>
      <span v-else class="ss-text-gray-300 ss-text-xs">--</span>
    </td>
    <td>
      <code v-if="order.tracking_code" class="ss-text-xs ss-font-mono ss-bg-gray-100 ss-px-1.5 ss-py-0.5 ss-rounded ss-text-gray-700">{{ order.tracking_code }}</code>
      <span v-else class="ss-text-gray-300 ss-text-xs">--</span>
    </td>
    <td>
      <div class="ss-font-medium ss-text-gray-900">{{ order.customer_name }}</div>
      <div class="ss-text-xs ss-text-gray-500 ss-mt-0.5">{{ order.customer_phone }}</div>
    </td>
    <td class="ss-text-right ss-font-medium ss-text-gray-900">
      &#2547;{{ order.cod_amount }}
    </td>
    <td class="ss-text-right">
      {{ order.delivery_charge !== null ? `&#2547;${order.delivery_charge}` : '--' }}
    </td>
    <td>
      <StatusBadge :status="order.delivery_status" type="courier" />
    </td>
    <td class="ss-text-xs ss-text-gray-500">
      {{ order.created_at }}
    </td>
  </tr>

  <!-- Mobile card -->
  <div v-else class="ss-card ss-p-4">
    <div class="ss-flex ss-items-start ss-justify-between ss-gap-2 ss-mb-3">
      <div>
        <span class="ss-font-semibold ss-text-gray-900 ss-text-base">#{{ order.order_number }}</span>
        <div class="ss-text-sm ss-text-gray-900 ss-mt-1">{{ order.customer_name }}</div>
        <div class="ss-text-xs ss-text-gray-500">{{ order.customer_phone }}</div>
      </div>
      <span class="ss-text-sm ss-font-medium ss-text-gray-600 ss-bg-gray-100 ss-px-2 ss-py-0.5 ss-rounded-badge">
        {{ courierNames[order.courier_service] || order.courier_service }}
      </span>
    </div>

    <div class="ss-flex ss-flex-wrap ss-gap-2 ss-mb-3">
      <code v-if="order.consignment_id" class="ss-text-xs ss-font-mono ss-bg-gray-100 ss-px-1.5 ss-py-0.5 ss-rounded ss-text-gray-700">{{ order.consignment_id }}</code>
      <code v-if="order.tracking_code" class="ss-text-xs ss-font-mono ss-bg-gray-100 ss-px-1.5 ss-py-0.5 ss-rounded ss-text-gray-700">{{ order.tracking_code }}</code>
    </div>

    <div class="ss-flex ss-items-center ss-justify-between ss-pt-3 ss-border-t ss-border-gray-100">
      <div class="ss-flex ss-items-center ss-gap-3">
        <span class="ss-font-semibold ss-text-gray-900">&#2547;{{ order.cod_amount }}</span>
        <span v-if="order.delivery_charge !== null" class="ss-text-sm ss-text-gray-500">Charge: &#2547;{{ order.delivery_charge }}</span>
      </div>
      <StatusBadge :status="order.delivery_status" type="courier" />
    </div>

    <div class="ss-text-xs ss-text-gray-400 ss-mt-2">{{ order.created_at }}</div>
  </div>
</template>
