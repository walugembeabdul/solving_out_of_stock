<template>
  <DefaultLayout>
  <div class="p-6 bg-gray-50 min-h-screen">
    <!-- ===== Back button ===== -->
    <div class="mb-6">
      <button
        @click="$router.back()"
        class="flex items-center gap-2 text-gray-600 hover:text-teal-600 font-medium"
      >
        <i class="bi bi-arrow-left"></i> Back 
      </button>
    </div>

    <!-- ===== pharmacy Card ===== -->
    <div
      class="bg-white shadow-md rounded-2xl max-w-3xl mx-auto p-8 border border-gray-100"
      v-if="mypharmacy?.pharmacy"
    >
      <div class="flex flex-col md:flex-row items-center md:items-start gap-6">
        <!-- Avatar -->
        <img
          :src="mypharmacy?.pharmacy?.logo_url || 'https://ui-avatars.com/api/?name=' + mypharmacy?.pharmacy?.name"
          alt="User avatar"
          class="w-32 h-32 rounded-full object-cover border-4 border-teal-500 shadow-sm"
        />

        <!-- Info -->
        <div class="flex-1">
          <h2 class="text-2xl font-semibold text-gray-800">{{ mypharmacy?.pharmacy?.name }}</h2>
          <p class="text-gray-500">{{ mypharmacy?.pharmacy?.location }}</p>

          <div class="mt-4 flex flex-wrap gap-2">
            <span
              class="px-3 py-1 rounded-full text-sm font-medium"
              :class="mypharmacy?.pharmacy?.user?.role === 'admin'
                ? 'bg-purple-100 text-purple-700'
                : 'bg-teal-100 text-teal-700'"
            >
              {{mypharmacy?. pharmacy?.user?.email }}
            </span>

            <span
              class="px-3 py-1 rounded-full text-sm font-medium uppercase"
              :class="mypharmacy?.pharmacy?.status === 'verified'
                ? 'bg-green-100 text-green-700'
                : 'bg-red-100 text-green-700'"
            >
              {{ mypharmacy?.pharmacy?.status }}
            </span>
          </div>
        </div>
      </div>

      <!-- ===== pharmacy Info Section ===== -->
      <div class="mt-8 border-t pt-6 grid md:grid-cols-2 gap-6 text-gray-700">
        <div>
          <h3 class="text-sm text-gray-500 uppercase mb-1">Location</h3>
          <p class="font-medium">{{ mypharmacy?.pharmacy?.location || '—' }}</p>
        </div>

        <div>
          <h3 class="text-sm text-gray-500 uppercase mb-1">Joined</h3>
          <p class="font-medium">{{ formatDate(mypharmacy?.pharmacy?.created_at) }}</p>
        </div>

        <div>
          <h3 class="text-sm text-gray-500 uppercase mb-1">Pharmacy Email</h3>
          <p class="font-medium">{{mypharmacy?.pharmacy?.user?.email|| 'No address provided' }}</p>
        </div>

        <div>
          <h3 class="text-sm text-gray-500 uppercase mb-1">Last Updated</h3>
          <p class="font-medium">{{ formatDate(mypharmacy?.pharmacy?.updated_at) }}</p>
        </div>
      </div>

      <!-- ===== Actions ===== -->
      <div class="mt-8 flex gap-3 justify-end">
        <RouterLink
         :to="{name:'update_pharmacy',params:{id: mypharmacy?.pharmacy?.id}}"
          class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition"
        >
          <i class="bi bi-pencil"></i> Edit
        </RouterLink>
        <button
          @click="deletePharmacy(mypharmacy?.pharmacy?.id)"
          class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition"
        >
          <i class="bi bi-trash"></i> Delete
        </button>
      </div>
    </div>

    <div v-else class="text-center text-gray-500 mt-20">
      <i class="bi bi-person-x text-4xl mb-2"></i>
      <p>Loading pharmacy details...</p>
    </div>
  </div>
  </DefaultLayout>
</template>

<script setup>
import usersTore from '@/stores/user'
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import DefaultLayout from '@/pages/DefaultLayout.vue'
import usePharmacyStore from '@/stores/pharmacies'
import { toast } from 'vue3-toastify'
const mypharmacy=usePharmacyStore()
const route = useRoute()
const router = useRouter()
const pharmacy = ref(null)

const formatDate = (date) => {
  if (!date) return '—'
  return new Date(date).toLocaleDateString('en-GB', {
    day: '2-digit',
    month: 'short',
    year: 'numeric',
  })
}

onMounted(async () => {
  try {
    const id=route.params.id
    await mypharmacy.fetchPharmacyById(id)
   // pharmacy.value = mypharmacy?.pharmacy
  } catch (err) {
    console.error(err)
  }
})

async function deletePharmacy(id){
  try {
    await mypharmacy.deleteMyPharmacy(id)
    toast.success('pharmacy deleted')
  } catch (error) {
    console.error(error)
    toast.error('failed to delete the pharmacy from the listing')
  }
}

</script>

<style scoped>
/* Subtle shadow hover effect */
</style>
