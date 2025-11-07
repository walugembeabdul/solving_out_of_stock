<template>
    <div 
    ref="content"
    class="content-wrapper text-center pt-5 md:pt-10"
    :class="{ 'animate-in': isvisible }"
  >
    <p v-if="description" class="text-sm text-blue-500 uppercase tracking-wider font-medium">
      {{ description }}
    </p>
    <h2 class="text-2xl md:text-4xl font-semibold text-grey-900">{{ title }}</h2>
  </div>
</template>

<script setup>
const props =defineProps({
    title:{
        type:String,
    },
    description:{
        type:String
    }
})
</script>

<style lang="scss" scoped>

</style>