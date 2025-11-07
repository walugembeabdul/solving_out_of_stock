<template>
     
    <DefaultLayout>
         <SectionHeadings title="Customer Page" class="mb-8"/>
 <div class=" gap-6">
   
          <div class="bg-white shadow rounded-lg p-4">
            <Allpharmacies/>
            
          </div>
          
        </div>
    </DefaultLayout>
   
</template>

<script setup>
import SectionHeadings from '@/components/SectionHeadings.vue';
import DefaultLayout from '../DefaultLayout.vue';
import AllUsers from '@/components/AllUsers.vue';
import Allpharmacies from '@/components/pharmacy/Allpharmacies.vue';

</script>

<style lang="scss" scoped>

</style>