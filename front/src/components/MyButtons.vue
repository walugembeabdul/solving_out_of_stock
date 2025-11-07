<template>
  <button
    :class="[
      baseClasses,
      sizeClasses[size],
      colorClasses[color],
      { 'opacity-50 cursor-not-allowed': disabled }
    ]"
    :disabled="disabled"
    @click="$emit('click')"
  >
    <slot />
    <span v-if="icon" class="ml-2">
      <component :is="icon" />
    </span>
  </button>
</template>

<script setup>
const props = defineProps({
  color: { type: String, default: 'primary' }, // primary, secondary, danger
  size: { type: String, default: 'md' },       // sm, md, lg
  disabled: { type: Boolean, default: false },
  icon: { type: [Object, Function], default: null }
})

const baseClasses = 'inline-flex items-center justify-center font-semibold rounded-lg transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2'

const sizeClasses = {
  sm: 'px-3 py-1 text-sm',
  md: 'px-5 py-2 text-base',
  lg: 'px-6 py-3 text-lg'
}

const colorClasses = {
  primary: 'bg-blue-500 text-white hover:bg-blue-600 focus:ring-blue-400',
  secondary: 'bg-gray-200 text-gray-800 hover:bg-gray-300 focus:ring-gray-400',
  danger: 'bg-red-500 text-white hover:bg-red-600 focus:ring-red-400'
}
</script>
