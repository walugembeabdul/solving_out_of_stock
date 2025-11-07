<template>
  <component :is="myuser?.is_logged_in? DefaultLayout : 'div'" >

  <div class="min-h-screen flex items-center justify-center bg-gray-100 p-4">
    <div class="backdrop-blur-md bg-white/70 border border-gray-200 p-8 rounded-2xl shadow-xl w-full max-w-md ">
    <h2 class="text-3xl font-extrabold text-gray-800 mb-6 text-center">Create Account</h2>

      
      <form @submit.prevent="handleSubmit" class="space-y-5">
        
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
        <!-- Password -->
        <FormInputs name="password" type="password" v-model="form.password" label="Enter your password"/>
<div v-if="errors?.password">
<p class="flex items-center gap-2 bg-red-50 text-red-700 border border-red-300 px-4 py-2 rounded-lg shadow-sm text-sm font-medium animate-fade-in"
v-for="err in errors?.password" :key="err.id">

{{ err }}
</p>
</div>
          <!-- Password confirmation -->
        <FormInputs name="password_confirmation" type="password" v-model="form.password_confirmation" label="confirm your password"/>
        
        <div class="flex flex-col items-center justify-between shadow-lg space-x-2 gap-2">
            <!-- Submit Button -->
        <button
          type="submit"
          class="w-full bg-blue-500 text-white py-2 rounded-lg cursor-pointer
          font-semibold hover:bg-blue-600 transition-colors"
        >
          Sign Up
        </button>
        <!-- cancel -->
         <MyButtons
         color="danger"
         @click="resetform"
         >Cancel</MyButtons>
        </div>
      </form>

   <div class="mt-3 text-gray-400 items-center justify-between font-bold ">
    <p class="text-blue-500">Already have an account?</p>
    <br>
<RouterLink to="/login">Login</RouterLink>
   </div>
   </div>
   </div>
  </component>

</template>

<script setup>
import MyButtons from '@/components/MyButtons.vue'
import { onMounted, ref } from 'vue'
import FormInputs from '@/components/FormInputs.vue'
import { RouterLink, useRouter } from 'vue-router'
import usersTore from '@/stores/user'
import DefaultLayout from './DefaultLayout.vue'
import { toast } from 'vue3-toastify'

const myuser=usersTore()
const router=useRouter()

const form = ref({
  name: '',
  email: '',
  password: '',
  password_confirmation:''
})

const errors = ref([])
onMounted(async()=>{
  await myuser.fetchlogedinUser()
})

async function handleSubmit(){
    try {
        errors.value=[]
        await myuser.registeruser(form.value)
        toast.success('user created successfully')
        form.value={name:'',password:'',email:'',password_confirmation:''}
        if(myuser?.is_logged_in){
          router.push('/admin') ///later change to admin
        }
        else{
          router.push('/login')
        }
    } catch (error) {
        if(error?.errors){
            errors.value=error?.errors 
        }
    }
}

function resetform(){
   form.value={name:'',password:'',email:'',password_confirmation:''}
}

</script>

<style>

</style>
