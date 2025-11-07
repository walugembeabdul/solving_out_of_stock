<template>
  <DefaultLayout>
  <div class="p-6 max-w-7xl mx-auto">
    <!-- Search and Filter -->
     <SectionHeadings title="All Registered Pharmacies" class="space-y-5 mb-10"/>
    <div class="flex flex-col md:flex-row justify-between mb-6 gap-4">
      <input
      v-model="search"
       @input="searchPharmacy"
        type="text"
        placeholder="Search pharmacy or product..."
        class="w-full md:w-1/3 p-2 border rounded shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
      />
      <select v-model="location" class="p-2 border rounded" >
        <option value="">All Locations</option>
        <option value="entebbe">All entebbe</option>
        <option v-for="loc in pharmacies?.location" :key="loc" 
        @input="selectlocation"
        :value="loc">{{ loc }}</option>
      </select>
    </div>

    <!-- Pharmacy Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6" v-if="mypharmacy?.pharmacies?.length">
      <div v-for="pharmacy in mypharmacy?.pharmacies" :key="pharmacy.id" class="border rounded-lg p-4 hover:shadow-lg transition">
        <div class="flex items-center gap-4 mb-4">
          <img :src="pharmacy?.logo_url" alt="logo" class="w-16 h-16 object-cover rounded-full"/>
          <div>
            <router-link :to="{name:'single_pharmacy',params:{id:pharmacy?.id}}">
            <h2 class="text-xl font-bold">{{ pharmacy.name }}</h2></router-link>
            <p class="text-gray-500 text-sm">{{ pharmacy.location }}</p>
            <p class="text-gray-500 text-sm">{{ pharmacy.user?.name }}</p>
            <p class="text-yellow-500 text-sm">⭐ {{ pharmacy.status }}</p>
          </div>
        </div>
       <div class="mt-8 flex gap-3 justify-between">
         <button
          @click="selectedPharmacy = pharmacy"
          class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition "
        >
          View Products
        </button>
        <button
          @click="deletePharmacy(pharmacy?.id)"
          class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600 transition"
        >
          <i class="bi bi-trash"></i> Delete
        </button>
          <RouterLink
         :to="{name:'update_pharmacy',params:{id: pharmacy?.id}}"
          class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition"
        >
          <i class="bi bi-pencil"></i> Edit
        </RouterLink>
       </div>
      </div>
    </div>

    <!-- Selected Pharmacy Products -->
    <div v-if="selectedPharmacy" class="mt-12">
      <h2 class="text-2xl font-bold mb-6">Products at {{ selectedPharmacy.name }}</h2>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div v-for="product in selectedPharmacy.products" :key="product.id" class="border rounded-lg p-2 hover:shadow-lg transition">
          <img :src="product.image" alt="product" class="w-full h-40 object-cover rounded mb-2"/>
          <p class="font-semibold text-gray-800">{{ product.name }}</p>
          <p class="text-blue-600 font-bold">${{ product.price }}</p>
          <p v-if="!product.inStock" class="text-red-500 text-sm">Out of Stock</p>
          <button
            class="bg-green-500 text-white px-4 py-1 mt-2 rounded hover:bg-green-600 transition w-full"
          >
            Add to Cart
          </button>
        </div>
      </div>
    </div>
  </div>
  </DefaultLayout>
</template>

<script setup>
import usePharmacyStore from "@/stores/pharmacies";
import { debounce } from "lodash-es";
import { ref, computed, onMounted } from "vue";
import SectionHeadings from "../SectionHeadings.vue";
import DefaultLayout from "@/pages/DefaultLayout.vue";
import { toast } from "vue3-toastify";

const search = ref("");
const location = ref("");
const selectedPharmacy = ref(null);
const pharmacies=ref('')
const mypharmacy=usePharmacyStore()
onMounted(async ()=>{
  await mypharmacy.fetchPharmacies()
  pharmacies.value=mypharmacy.pharmacies
})

const searchPharmacy=debounce(async()=>{
  if(search.value.trim()===''){
    await mypharmacy.fetchPharmacies()
  }else{
    await mypharmacy.searchForpharmacy(search.value)
  }
},400)
async function deletePharmacy(id){
  try {
    await mypharmacy.deleteMyPharmacy(id)
    toast.success('pharmacy deleted')
  } catch (error) {
    console.error(error)
    toast.error('failed to delete the pharmacy from the listing')
  }
}
// const selectlocation=computed(() => {
//    return pharmacies.value.filter(ph => 
//     (!location.value || ph.location === location.value))})

// const filteredPharmacies = computed(() => {
//   return pharmacies.value.filter(ph => 
//     (!selectedLocation.value || ph.location === selectedLocation.value) &&
//     (ph.name.toLowerCase().includes(search.value.toLowerCase()) || 
//      ph.products.some(p => p.name.toLowerCase().includes(search.value.toLowerCase())))
//   );
// });
</script>
