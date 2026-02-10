<script setup>
import StatusBadge from '@/components/StatusBadge.vue'

defineProps({
  order: { type: Object, required: true },
})

const courierNames = {
  steadfast: 'Steadfast',
  pathao: 'Pathao',
  redx: 'RedX',
}
</script>

<template>
  <tr>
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
</template>
