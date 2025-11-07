<template>
  <component :is="myuser?.is_logged_in ? DefaultLayout : 'div'">
  <div>
 <!-- Hero Section -->
        <section class="bg-white shadow-sm">
          <Herosection />
        </section>
  </div>
  </component>
</template>

<script setup>
import usersTore from '@/stores/user';
import { onMounted } from 'vue';
import DefaultLayout from '@/pages/DefaultLayout.vue';
import Herosection from '@/components/Herosection.vue'

const myuser=usersTore()
onMounted(async ()=>{
  await myuser.fetchUsers()
})
</script>

<style lang="scss" scoped>

</style>