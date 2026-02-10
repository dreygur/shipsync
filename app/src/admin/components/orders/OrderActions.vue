<script setup>
import { ClipboardIcon, ChatBubbleOvalLeftIcon, PencilSquareIcon } from '@heroicons/vue/24/outline'

const props = defineProps({
  order: { type: Object, required: true },
})

const emit = defineEmits(['copy', 'whatsapp'])

function copyDetails() {
  const lines = [
    `Order #${props.order.order_number}`,
    `Customer: ${props.order.customer_name}`,
    `Phone: ${props.order.customer_phone}`,
    `Total: ${props.order.currency_symbol}${props.order.total}`,
    `Items: ${props.order.item_quantity}`,
  ]
  if (props.order.tracking_code) {
    lines.push(`Tracking: ${props.order.tracking_code}`)
  }
  if (props.order.courier_name) {
    lines.push(`Courier: ${props.order.courier_name}`)
  }
  navigator.clipboard.writeText(lines.join('\n')).then(() => {
    emit('copy')
  })
}

function openWhatsApp() {
  const text = encodeURIComponent(
    `Order #${props.order.order_number}\n` +
    `Total: ${props.order.currency_symbol}${props.order.total}\n` +
    (props.order.tracking_code ? `Tracking: ${props.order.tracking_code}\n` : '')
  )
  window.open(`https://wa.me/${props.order.customer_phone}?text=${text}`, '_blank')
  emit('whatsapp')
}

function editOrder() {
  window.open(props.order.edit_url, '_blank')
}
</script>

<template>
  <div class="ss-flex ss-items-center ss-gap-0.5">
    <button
      class="ss-btn-ghost ss-p-1.5 ss-rounded-full hover:ss-text-gray-700"
      data-tooltip="Copy details"
      @click="copyDetails"
    >
      <ClipboardIcon class="ss-w-4 ss-h-4" />
    </button>
    <button
      class="ss-btn-ghost ss-p-1.5 ss-rounded-full hover:ss-text-success-600 hover:ss-bg-success-50"
      data-tooltip="WhatsApp"
      @click="openWhatsApp"
    >
      <ChatBubbleOvalLeftIcon class="ss-w-4 ss-h-4" />
    </button>
    <button
      class="ss-btn-ghost ss-p-1.5 ss-rounded-full hover:ss-text-brand-600 hover:ss-bg-brand-50"
      data-tooltip="Edit order"
      @click="editOrder"
    >
      <PencilSquareIcon class="ss-w-4 ss-h-4" />
    </button>
  </div>
</template>
