<script setup>
import StatusBadge from '@/components/StatusBadge.vue'
import OrderStatusSelect from './OrderStatusSelect.vue'
import OrderActions from './OrderActions.vue'

defineProps({
  order: { type: Object, required: true },
})

const emit = defineEmits(['statusChange', 'copy', 'whatsapp'])
</script>

<template>
  <tr class="ss-border-b ss-border-gray-100 hover:ss-bg-gray-50">
    <td class="ss-px-3 ss-py-2.5 ss-text-sm">
      <a
        :href="order.edit_url"
        target="_blank"
        class="ss-text-blue-600 ss-font-medium ss-no-underline hover:ss-underline"
      >#{{ order.order_number }}</a>
    </td>
    <td class="ss-px-3 ss-py-2.5 ss-text-sm">
      <div>{{ order.customer_name }}</div>
      <div class="ss-text-xs ss-text-gray-500">{{ order.customer_phone }}</div>
    </td>
    <td class="ss-px-3 ss-py-2.5 ss-text-sm ss-text-right">
      {{ order.currency_symbol }}{{ order.total }}
    </td>
    <td class="ss-px-3 ss-py-2.5 ss-text-sm ss-text-center">
      {{ order.item_quantity }}
    </td>
    <td class="ss-px-3 ss-py-2.5">
      <OrderStatusSelect
        :status="order.status"
        @change="emit('statusChange', order.id, $event)"
      />
    </td>
    <td class="ss-px-3 ss-py-2.5 ss-text-sm">
      <template v-if="order.courier_name">
        <div>{{ order.courier_name }}</div>
        <div v-if="order.tracking_code" class="ss-text-xs ss-text-gray-500">{{ order.tracking_code }}</div>
      </template>
      <span v-else class="ss-text-gray-400 ss-text-xs">--</span>
    </td>
    <td class="ss-px-3 ss-py-2.5">
      <StatusBadge v-if="order.delivery_status" :status="order.delivery_status" type="courier" />
      <span v-else class="ss-text-gray-400 ss-text-xs">--</span>
    </td>
    <td class="ss-px-3 ss-py-2.5 ss-text-xs ss-text-gray-500">
      {{ order.date_formatted }}
    </td>
    <td class="ss-px-3 ss-py-2.5">
      <OrderActions
        :order="order"
        @copy="emit('copy')"
        @whatsapp="emit('whatsapp')"
      />
    </td>
  </tr>
</template>
