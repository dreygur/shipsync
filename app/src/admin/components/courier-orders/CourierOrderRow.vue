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
  <tr class="ss-border-b ss-border-gray-100 hover:ss-bg-gray-50">
    <td class="ss-px-3 ss-py-2.5 ss-text-sm ss-font-medium">#{{ order.order_number }}</td>
    <td class="ss-px-3 ss-py-2.5 ss-text-sm">
      {{ courierNames[order.courier_service] || order.courier_service }}
    </td>
    <td class="ss-px-3 ss-py-2.5 ss-text-sm ss-font-mono ss-text-xs">
      {{ order.consignment_id || '--' }}
    </td>
    <td class="ss-px-3 ss-py-2.5 ss-text-sm ss-font-mono ss-text-xs">
      {{ order.tracking_code || '--' }}
    </td>
    <td class="ss-px-3 ss-py-2.5 ss-text-sm">
      <div>{{ order.customer_name }}</div>
      <div class="ss-text-xs ss-text-gray-500">{{ order.customer_phone }}</div>
    </td>
    <td class="ss-px-3 ss-py-2.5 ss-text-sm ss-text-right">
      &#2547;{{ order.cod_amount }}
    </td>
    <td class="ss-px-3 ss-py-2.5 ss-text-sm ss-text-right">
      {{ order.delivery_charge !== null ? `&#2547;${order.delivery_charge}` : '--' }}
    </td>
    <td class="ss-px-3 ss-py-2.5">
      <StatusBadge :status="order.delivery_status" type="courier" />
    </td>
    <td class="ss-px-3 ss-py-2.5 ss-text-xs ss-text-gray-500">
      {{ order.created_at }}
    </td>
  </tr>
</template>
