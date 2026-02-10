<script setup>
import StatusBadge from '@/components/StatusBadge.vue'
import OrderStatusSelect from './OrderStatusSelect.vue'
import OrderActions from './OrderActions.vue'

defineProps({
  order: { type: Object, required: true },
  variant: { type: String, default: 'table' },
})

const emit = defineEmits(['statusChange', 'copy', 'whatsapp'])
</script>

<template>
  <!-- Desktop table row -->
  <tr v-if="variant === 'table'">
    <td>
      <a
        :href="order.edit_url"
        target="_blank"
        class="ss-text-brand-600 ss-font-semibold ss-no-underline hover:ss-text-brand-700 hover:ss-underline"
      >#{{ order.order_number }}</a>
    </td>
    <td>
      <div class="ss-font-medium ss-text-gray-900">{{ order.customer_name }}</div>
      <div class="ss-text-xs ss-text-gray-500 ss-mt-0.5">{{ order.customer_phone }}</div>
    </td>
    <td class="ss-text-right ss-font-medium ss-text-gray-900">
      {{ order.currency_symbol }}{{ order.total }}
    </td>
    <td class="ss-text-center">
      {{ order.item_quantity }}
    </td>
    <td>
      <OrderStatusSelect
        :status="order.status"
        @change="emit('statusChange', order.id, $event)"
      />
    </td>
    <td>
      <template v-if="order.courier_name">
        <div class="ss-text-sm ss-text-gray-900">{{ order.courier_name }}</div>
        <div v-if="order.tracking_code" class="ss-text-xs ss-text-gray-500 ss-font-mono ss-mt-0.5">{{ order.tracking_code }}</div>
      </template>
      <span v-else class="ss-text-gray-300 ss-text-xs">--</span>
    </td>
    <td>
      <StatusBadge v-if="order.delivery_status" :status="order.delivery_status" type="courier" />
      <span v-else class="ss-text-gray-300 ss-text-xs">--</span>
    </td>
    <td class="ss-text-xs ss-text-gray-500">
      {{ order.date_formatted }}
    </td>
    <td>
      <OrderActions
        :order="order"
        @copy="emit('copy')"
        @whatsapp="emit('whatsapp')"
      />
    </td>
  </tr>

  <!-- Mobile card -->
  <div v-else class="ss-card ss-p-4">
    <div class="ss-flex ss-items-start ss-justify-between ss-gap-2 ss-mb-3">
      <div>
        <a
          :href="order.edit_url"
          target="_blank"
          class="ss-text-brand-600 ss-font-semibold ss-no-underline hover:ss-underline ss-text-base"
        >#{{ order.order_number }}</a>
        <div class="ss-text-sm ss-text-gray-900 ss-mt-1">{{ order.customer_name }}</div>
        <div class="ss-text-xs ss-text-gray-500">{{ order.customer_phone }}</div>
      </div>
      <OrderActions
        :order="order"
        @copy="emit('copy')"
        @whatsapp="emit('whatsapp')"
      />
    </div>

    <div class="ss-flex ss-flex-wrap ss-items-center ss-gap-x-4 ss-gap-y-2 ss-mb-3">
      <span class="ss-font-semibold ss-text-gray-900">{{ order.currency_symbol }}{{ order.total }}</span>
      <span class="ss-text-sm ss-text-gray-500">{{ order.item_quantity }} items</span>
      <template v-if="order.courier_name">
        <span class="ss-text-sm ss-text-gray-700">{{ order.courier_name }}</span>
      </template>
    </div>

    <div v-if="order.tracking_code" class="ss-mb-3">
      <code class="ss-text-xs ss-font-mono ss-bg-gray-100 ss-px-1.5 ss-py-0.5 ss-rounded ss-text-gray-700">{{ order.tracking_code }}</code>
    </div>

    <div class="ss-flex ss-items-center ss-justify-between ss-gap-2 ss-pt-3 ss-border-t ss-border-gray-100">
      <div class="ss-flex ss-items-center ss-gap-2">
        <OrderStatusSelect
          :status="order.status"
          @change="emit('statusChange', order.id, $event)"
        />
        <StatusBadge v-if="order.delivery_status" :status="order.delivery_status" type="courier" />
      </div>
      <span class="ss-text-xs ss-text-gray-400">{{ order.date_formatted }}</span>
    </div>
  </div>
</template>
