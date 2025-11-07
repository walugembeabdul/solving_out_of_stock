<template>
  <DefaultLayout>
  <div class="p-6 bg-gray-50 min-h-screen">
    <!-- ===== Back button ===== -->
    <div class="mb-6">
      <button
        @click="$router.back()"
        class="flex items-center gap-2 text-gray-600 hover:text-teal-600 font-medium"
      >
        <i class="bi bi-arrow-left"></i> Back to Users
      </button>
    </div>

    <!-- ===== User Card ===== -->
    <div
      class="bg-white shadow-md rounded-2xl max-w-3xl mx-auto p-8 border border-gray-100"
      v-if="user"
    >
      <div class="flex flex-col md:flex-row items-center md:items-start gap-6">
        <!-- Avatar -->
        <img
          :src="user?.image || 'https://ui-avatars.com/api/?name=' + user?.name"
          alt="User avatar"
          class="w-32 h-32 rounded-full object-cover border-4 border-teal-500 shadow-sm"
        />

        <!-- Info -->
        <div class="flex-1">
          <h2 class="text-2xl font-semibold text-gray-800">{{ user?.name }}</h2>
          <p class="text-gray-500">{{ user?.email }}</p>

          <div class="mt-4 flex flex-wrap gap-2">
            <span
              class="px-3 py-1 rounded-full text-sm font-medium"
              :class="user.role === 'admin'
                ? 'bg-purple-100 text-purple-700'
                : 'bg-teal-100 text-teal-700'"
            >
              {{ user?.role }}
            </span>

            <span
              class="px-3 py-1 rounded-full text-sm font-medium"
              :class="user?.status === 'active'
                ? 'bg-green-100 text-green-700'
                : 'bg-red-100 text-red-700'"
            >
              {{ user?.status }}
            </span>
          </div>
        </div>
      </div>

      <!-- ===== User Info Section ===== -->
      <div class="mt-8 border-t pt-6 grid md:grid-cols-2 gap-6 text-gray-700">
        <div>
          <h3 class="text-sm text-gray-500 uppercase mb-1">Phone</h3>
          <p class="font-medium">{{ user?.phone || '—' }}</p>
        </div>

        <div>
          <h3 class="text-sm text-gray-500 uppercase mb-1">Joined</h3>
          <p class="font-medium">{{ formatDate(user?.created_at) }}</p>
        </div>

        <div>
          <h3 class="text-sm text-gray-500 uppercase mb-1">Address</h3>
          <p class="font-medium">{{ user?.address || 'No address provided' }}</p>
        </div>

        <div>
          <h3 class="text-sm text-gray-500 uppercase mb-1">Last Updated</h3>
          <p class="font-medium">{{ formatDate(user?.updated_at) }}</p>
        </div>
      </div>

      <!-- ===== Actions ===== -->
      <div class="mt-8 flex gap-3 justify-end">
        <button
          @click="editUser"
          class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition"
        >
          <i class="bi bi-pencil"></i> Edit
        </button>
        <button
          @click="deleteUser"
          class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition"
        >
          <i class="bi bi-trash"></i> Delete
        </button>
      </div>
    </div>

    <div v-else class="text-center text-gray-500 mt-20">
      <i class="bi bi-person-x text-4xl mb-2"></i>
      <p>Loading user details...</p>
    </div>
  </div>
  </DefaultLayout>
</template>

<script setup>
import usersTore from '@/stores/user'
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import DefaultLayout from '@/pages/DefaultLayout.vue'
const myuser=usersTore()
const route = useRoute()
const router = useRouter()
const user = ref(null)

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
    await myuser.fetchuserByid(id)
    user.value = myuser.user
  } catch (err) {
    console.error(err)
  }
})

const editUser = () => {
  router.push({ name: 'EditUser', params: { id: user.value.id } })
}

const deleteUser = async () => {
  if (confirm('Are you sure you want to delete this user?')) {
    await axiosClient.delete(`/users/${user.value.id}`)
    alert('User deleted successfully!')
    router.push({ name: 'UserList' })
  }
}
</script>

<style scoped>
/* Subtle shadow hover effect */
</style>
