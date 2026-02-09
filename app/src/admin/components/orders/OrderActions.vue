<script setup>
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
  <div class="ss-flex ss-gap-1">
    <button
      class="ss-px-2 ss-py-1 ss-text-xs ss-bg-gray-100 ss-border ss-border-gray-300 ss-rounded ss-cursor-pointer hover:ss-bg-gray-200"
      title="Copy details"
      @click="copyDetails"
    >Copy</button>
    <button
      class="ss-px-2 ss-py-1 ss-text-xs ss-bg-green-50 ss-border ss-border-green-300 ss-rounded ss-cursor-pointer hover:ss-bg-green-100 ss-text-green-700"
      title="Send via WhatsApp"
      @click="openWhatsApp"
    >WhatsApp</button>
    <button
      class="ss-px-2 ss-py-1 ss-text-xs ss-bg-blue-50 ss-border ss-border-blue-300 ss-rounded ss-cursor-pointer hover:ss-bg-blue-100 ss-text-blue-700"
      title="Edit order"
      @click="editOrder"
    >Edit</button>
  </div>
</template>
