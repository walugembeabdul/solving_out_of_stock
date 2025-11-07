<template>
  <component :is="myuser?.is_logged_in? DefaultLayout : 'div'" >

  <div class="min-h-screen flex items-center justify-center bg-gray-100 p-4">
    
    <div class="backdrop-blur-md bg-white/70 border border-gray-200 p-8 rounded-2xl shadow-xl w-full max-w-md ">
         <!-- ===== Back button ===== -->
    <div class="mb-6">
      <button
        @click="$router.back()"
        class="flex items-center gap-2 text-gray-600 hover:text-teal-600 font-medium"
      >
        <i class="bi bi-arrow-left"></i> Back to Users
      </button>
    </div>
    <h2 class="text-3xl font-extrabold text-gray-800 mb-6 text-center">update user Account</h2>

      
      <form @submit.prevent="handleupdate" class="space-y-5">
        
        <!-- Name -->
      <FormInputs name='name' type="text" v-model="form.name" label="What is your full names?🤷‍♀️"   />
<div v-if="errors?.name">
<p class="flex items-center gap-2 bg-red-50 text-red-700 border border-red-300 px-4 py-2 rounded-lg shadow-sm text-sm font-medium animate-fade-in"
v-for="err in errors?.name" :key="err.id">

{{ err }}
</p>
</div>
        <!-- Email -->
        <FormInputs  name="email" type="email" v-model="form.email" label="Enter a valid email address"/>
<div v-if="errors?.email">
<p class="flex items-center gap-2 bg-red-50 text-red-700 border border-red-300 px-4 py-2 rounded-lg shadow-sm text-sm font-medium animate-fade-in"
v-for="err in errors?.email" :key="err.id">

{{ err }}
</p>
</div>
        <!-- role -->
       <select name="role" id="role" v-model="form.role" class="form-control space-y-4 p-2 border border-gray-400 rounded-full shadow-lg w-full">
        <option disabled value="" class="form-control mb-2 p-2">Assign user role</option>
        <option value="admin" class="form-control mb-2 uppercase">Admin</option>
        <option value="pharmacist" class="form-control mb-2 uppercase">pharmacist</option>
        <option value="cashier" class="form-control mb-2 uppercase">cashier</option>
        <option value="delivery" class="form-control mb-2 uppercase">delivery</option>
        <option value="inventory" class="form-control mb-2 uppercase">invetory</option>
        <option value="customer" class="form-control mb-2 uppercase">customer</option>
       </select>
<div v-if="errors?.role">
<p class="flex items-center gap-2 bg-red-50 text-red-700 border border-red-300 px-4 py-2 rounded-lg shadow-sm text-sm font-medium animate-fade-in"
v-for="err in errors?.role" :key="err.id">

{{ err }}
</p>
</div>
        
        <div class="flex flex-col items-center justify-between shadow-lg space-x-2 gap-2">
            <!-- Submit Button -->
        <button
          type="submit"
          class="w-full bg-blue-500 text-white py-2 rounded-lg cursor-pointer
          font-semibold hover:bg-blue-600 transition-colors"
        >
          Edit User
        </button>
        <!-- cancel -->
         <MyButtons
         color="danger"
         @click="resetform"
         >Cancel</MyButtons>
        </div>
      </form>
   </div>
   </div>
  </component>

</template>

<script setup>
import MyButtons from '@/components/MyButtons.vue'
import { onMounted, ref } from 'vue'
import FormInputs from '@/components/FormInputs.vue'
import { RouterLink, useRoute, useRouter } from 'vue-router'
import usersTore from '@/stores/user'
import DefaultLayout from './DefaultLayout.vue'

const myuser=usersTore()
const router=useRouter()
const route=useRoute()
const form = ref({
  name: '',
  email: '',
  role:''
})

const errors = ref([])
const id=route.params.id //retrieving info from the id of user to be updated
onMounted(async()=>{
    
  await myuser.fetchuserByid(id)
//   populating the form
  form.value.name=myuser.user?.name
  form.value.email=myuser.user?.email
  form.value.role=myuser.user?.role
})

async function handleupdate(){
    try {
        errors.value=[]
        await myuser.updatemyuser(id,form.value)
        form.value={name:'',role:'',email:''}
       
          router.push('/admin') ///later change to admin
       
        
      
    } catch (error) {
        if(error?.errors){
            errors.value=error?.errors 
        }
    }
}

function resetform(){
   form.value={name:'',role:'',email:''}
}

</script>

<style>

</style>
