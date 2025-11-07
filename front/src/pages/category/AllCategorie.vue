<template>
  <DefaultLayout>
  <div class="p-6 bg-white shadow-sm rounded-xl border border-gray-200">
    <!-- ===== Header Section ===== -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
      <h2 class="text-xl font-semibold text-gray-800">Category Management</h2>

      <!-- Search -->
      <div class="relative w-full sm:w-64  ">
        <input
          v-model="search"
          @input="searchMy_categories"
          type="text"
          placeholder="Search categories..."
          class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
        />
        <i class="pi pi-search absolute left-3 top-2.5 text-gray-400"></i>
      </div>
      <!-- Register new User -->
       <RouterLink to="/register">
        <MyButtons color="primary" size="md">
          Add New Category
        </MyButtons>
        </RouterLink>
    </div>

    <!-- ===== Users Table ===== -->
    <div class="overflow-x-auto rounded-lg border border-gray-100">
      <table class="min-w-full text-sm text-left text-gray-700">
        <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
          <tr>
            <th class="px-6 py-3">#</th>
            <th class="px-6 py-3">Name</th>
            <th class="px-6 py-3">Description</th>
            <th class="px-6 py-3">Pharmacy</th>
            <th class="px-6 py-3">Created_By</th>
            <th class="px-6 py-3 text-right">Actions</th>
          </tr>
        </thead>
        <tbody v-if="mycategory?.categories?.length">
       
          <tr
            v-for="(category, index) in mycategory?.categories"
            :key="category?.id"
            class="border-b hover:bg-gray-50 transition"
          >   
           
             <td class="px-6 py-3">{{ index + 1 }}</td>
        <RouterLink to=""> <td class="px-6 py-3 font-medium text-gray-900">{{ category?.name }}</td></RouterLink>
            <td class="px-6 py-3 text-gray-600">{{ category?.description }}</td>
            <td class="px-6 py-3 capitalize">
              
                {{ category?.products?.pharmacy?.name }}
              
            </td>
            <td class="px-6 py-3">
              
                {{ category?.user?.name }}
              
            </td>
            <td class="px-6 py-3 text-right space-x-2">
              <RouterLink :to="{name:'edit_category',params:{id:category?.id}}">
              <button
                
                class="px-3 py-1.5 text-xs rounded-md bg-blue-500 text-white hover:bg-blue-600 transition"
              >
              <span class="pi pi-pencil me-2"></span>
                Edit
              </button>
              </RouterLink>
              <button
                @click="deleteUser(category?.id)"
                class="px-3 py-1.5 text-xs rounded-md bg-red-500 text-white hover:bg-red-600 transition"
              >
                Delete
              </button>
            </td>
          
          </tr>
          
          <tr v-if="mycategory?.categories?.length === 0">
            <td colspan="6" class="px-6 py-4 text-center text-gray-500">
              No categories found.
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
  </DefaultLayout>
</template>

<script setup>
import usersTore from '@/stores/user';
import { debounce } from 'lodash-es';
import { onMounted, ref } from 'vue';
import { RouterLink } from 'vue-router';
import MyButtons from '@/components/MyButtons.vue';
import { toast } from 'vue3-toastify';
import DefaultLayout from '@/pages/DefaultLayout.vue';
import usemyCategory from '@/stores/Categories';

const search=ref('')
const myuser=usersTore()
const mycategory=usemyCategory()
onMounted(async()=>{
  await mycategory.getCategories()
})


const searchMy_categories=debounce(async()=>{
  if(search.value.trim()===''){
    await mycategory.getCategories()
  }else{
    await mycategory.searchcategory(search.value)
  }
},400)

///deleting users

async function deleteUser(id) {
  if(confirm('Are you sure,you want to delete this category')){
    await mycategory.deleeteCategory(id)
    toast.success('category removed')
  }
}
</script>


<style scoped>
/* Optional: improve hover look */
table th,
table td {
  white-space: nowrap;
}
</style>
