<template>
  <div class="min-h-screen flex items-center justify-center bg-gray-100 p-4">
    <div class="backdrop-blur-md bg-white/70 border border-gray-200 p-8 rounded-2xl shadow-xl w-full max-w-md transition-transform hover:scale-[1.01]">
    <h2 class="text-3xl font-extrabold text-gray-800 mb-6 text-center">Login your Account</h2>

      
      <form @submit.prevent="handlelogin" class="space-y-5">
        
        <!-- Email -->
        <FormInputs  name="email" type="email" v-model="form.email" label="Enter a valid email address"/>
<div v-if="errors?.email">
<p class="text-sm text-red-600 font-semibold mt-2 py-2 px-2 border border-rounded-full items-center "
v-for="err in errors?.email" :key="err.id">

{{ err }}
</p>
</div>
        <!-- Password -->
        <FormInputs name="password" type="password" v-model="form.password" label="Enter your password"/>
<div v-if="errors?.password">
<p class="text-sm text-red-600 font-semibold mt-2 py-2 px-2 border border-rounded-full items-center "
v-for="err in errors?.password" :key="err.id">

{{ err }}
</p>
</div>
       
        
        <div class="flex flex-col items-center justify-between shadow-lg space-x-2 gap-2">
            <!-- Submit Button -->
        <button
          type="submit"
          class="w-full bg-blue-500 text-white py-2 rounded-lg cursor-pointer
          font-semibold hover:bg-blue-600 transition-colors"
          :disabled="loading"
        >
          {{ loading? 'Signing Up...' : 'Signup' }}
        </button>
        <!-- cancel -->
         <MyButtons class="w-full"
         color="danger"
         @click="resetform"
         >Cancel</MyButtons>
        </div>
      </form>

   <div class="mt-3 text-gray-400 items-center justify-between font-bold ">
    <p class="text-blue-500">Need an account?</p>
    <br>
<RouterLink to="/register">Register</RouterLink>
   </div>
   </div>
   </div>
</template>

<script setup>
import MyButtons from '@/components/MyButtons.vue'
import { ref } from 'vue'
import FormInputs from '@/components/FormInputs.vue'
import { RouterLink, useRouter } from 'vue-router'
import usersTore from '@/stores/user'

const myuser=usersTore()
const router=useRouter()

const form = ref({

  email: '',
  password: '',

})

const errors = ref([])
const loading=ref(false)
async function handlelogin(){
    try {
        loading.value=true
        errors.value=[]
        await myuser.loginuser(form.value)
        if( myuser?.is_admin){
          router.push('/admin')
        }else if (myuser?.is_pharmacist) {
          router.push('/pharmacist')
        }else{
router.push('/customer')
        } 
           
  
       
        form.value={password:'',email:''}
    } catch (error) {
        if(error?.errors){
            errors.value=error?.errors 
        
        }
        
    }finally{
        loading.value=false
    }
}

function resetform(){
   form.value={password:'',email:''}
}

</script>


