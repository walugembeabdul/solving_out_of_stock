 <template>
   <main>
     <header class="bg-white shadow-md z-10">
      <div class="mx-auto flex h-16 items-center justify-between px-6">
        <div class="flex items-center gap-3">
          <a class="text-teal-600 font-bold text-lg" href="#">MyApp</a>
        </div>

        <nav class="hidden md:flex items-center gap-6 text-sm">
          <RouterLink class="text-gray-500 hover:text-gray-700" to="/">Home</RouterLink>
          <a class="text-gray-500 hover:text-gray-700" href="#">About</a>
          <a class="text-gray-500 hover:text-gray-700" href="#">Services</a>
          <a class="text-gray-500 hover:text-gray-700" href="#">Contact</a>
        </nav>

        <div class="flex items-center gap-3" v-if="myuser?.user?.is_logged_in">
          <button
            class="rounded-md bg-teal-600 px-4 py-2 text-sm text-white font-semibold hover:bg-teal-700"
          >
            Login
          </button>
          <button
            class="hidden sm:block rounded-md bg-gray-100 px-4 py-2 text-sm font-semibold text-teal-600 hover:bg-gray-200"
          >
            Register
          </button>
        </div>
        <div v-else class="flex items-center gap-3">
<MyButtons color="danger" size="md" class="cursor-pointer" @click="logoutmyUser">
Logout
</MyButtons>
        </div>
      </div>
    </header>
   </main>
 </template>
 
 <script setup>
import usersTore from '@/stores/user';
import { onMounted } from 'vue';
import MyButtons from './MyButtons.vue';
import { RouterLink, useRouter } from 'vue-router';


const router=useRouter()
 const myuser=usersTore()
 onMounted(async ()=>{
  await myuser.fetchlogedinUser()

 })
 async function logoutmyUser(){
  await myuser.logoutuser()
  router.push('/login')
 }
 
 </script>
 
 <style lang="scss" scoped>
 
 </style>