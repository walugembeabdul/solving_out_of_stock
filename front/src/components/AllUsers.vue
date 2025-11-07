<template>
  <DefaultLayout>
  <div class="p-6 bg-white shadow-sm rounded-xl border border-gray-200">
    <!-- ===== Header Section ===== -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
      <h2 class="text-xl font-semibold text-gray-800">User Management</h2>

      <!-- Search -->
      <div class="relative w-full sm:w-64  ">
        <input
          v-model="search"
          @input="searchAllusers"
          type="text"
          placeholder="Search users..."
          class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
        />
        <i class="bi bi-search absolute left-3 top-2.5 text-gray-400"></i>
      </div>
      <!-- Register new User -->
       <RouterLink to="/register">
        <MyButtons color="secondary" size="sm">
          Add New user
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
            <th class="px-6 py-3">Email</th>
            <th class="px-6 py-3">Role</th>
            <th class="px-6 py-3">Status</th>
            <th class="px-6 py-3 text-right">Actions</th>
          </tr>
        </thead>
        <tbody v-if="myuser?.users?.length">
       
          <tr
            v-for="(user, index) in myuser?.users"
            :key="user?.id"
            class="border-b hover:bg-gray-50 transition"
          >   
           
             <td class="px-6 py-3">{{ index + 1 }}</td>
        <RouterLink :to="{name:'single_user',params:{id:user?.id}}"> <td class="px-6 py-3 font-medium text-gray-900">{{ user?.name }}</td></RouterLink>
            <td class="px-6 py-3 text-gray-600">{{ user?.email }}</td>
            <td class="px-6 py-3 capitalize">
              <span
                class="px-2 py-1 rounded-full text-xs font-medium"
                :class="user.role === 'admin'
                  ? 'bg-purple-100 text-purple-700'
                  : 'bg-teal-100 text-teal-700'"
              >
                {{ user?.role }}
              </span>
            </td>
            <td class="px-6 py-3">
              <span
                class="px-2 py-1 rounded-full text-xs font-medium"
                :class="user.status === 'active'
                  ? 'bg-green-100 text-green-700'
                  : 'bg-red-100 text-red-700'"
              >
                {{ user?.status }}
              </span>
            </td>
            <td class="px-6 py-3 text-right space-x-2">
              <RouterLink :to="{name:'update_user',params:{id:user?.id}}">
              <button
                
                class="px-3 py-1.5 text-xs rounded-md bg-blue-500 text-white hover:bg-blue-600 transition"
              >
                Edit
              </button>
              </RouterLink>
              <button
                @click="deleteUser(user?.id)"
                class="px-3 py-1.5 text-xs rounded-md bg-red-500 text-white hover:bg-red-600 transition"
              >
                Delete
              </button>
            </td>
          
          </tr>
          
          <tr v-if="myuser?.users?.length === 0">
            <td colspan="6" class="px-6 py-4 text-center text-gray-500">
              No users found.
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
import MyButtons from './MyButtons.vue';
import { toast } from 'vue3-toastify';
import DefaultLayout from '@/pages/DefaultLayout.vue';

const search=ref('')
const myuser=usersTore()
onMounted(async()=>{
  await myuser.fetchUsers()
})


const searchAllusers=debounce(async()=>{
  if(search.value.trim()===''){
    await myuser.fetchUsers()
  }else{
    await myuser.serchUsers(search.value)
  }
},400)

///deleting users

async function deleteUser(id) {
  if(confirm('Are you sure,you want to delete this user')){
    await myuser.deletemyUser(id)
    toast.success('user removed')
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
