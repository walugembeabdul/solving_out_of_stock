<template>
    <DefaultLayout>
  <div class="min-h-screen flex items-center justify-center bg-gray-100 p-4">
    <div class="backdrop-blur-md bg-white/70 border border-gray-200 p-8 rounded-2xl shadow-xl w-full max-w-md ">
    <h2 class="text-3xl font-extrabold text-gray-800 mb-6 text-center">Update Product Category</h2>

      
      <form @submit.prevent="updateCategory" class="space-y-5">
        
        <!-- Name -->
      <FormInputs name='name' type="text" v-model="form.name" label="What is the new category name?🤷‍♀️"   />
<div v-if="errors?.name">
<p class="flex items-center gap-2 bg-red-50 text-red-700 border border-red-300 px-4 py-2 rounded-lg shadow-sm text-sm font-medium animate-fade-in"
v-for="err in errors?.name" :key="err.id">

{{ err }}
</p>
</div>
        <!-- description -->
         <label 
          for="description"
          class=" text-gray-500  form-label
          text-lg transition-all peer-placeholder-shown:top-2 
          peer-placeholder-shown:text-gray-400 peer-placeholder-shown:text-base 
          peer-focus:-top-3.5 peer-focus:text-gray-500 peer-focus:text-sm">
       Enter category description
          </label>
         <textarea name="description" id="description"  
         v-model="form.description"
         class="form-control peer w-full border-b-2 border-gray-300 focus:border-blue-500 outline-none py-2 p-2"></textarea>
       
<div v-if="errors?.description">
<p class="flex items-center gap-2 bg-red-50 text-red-700 border border-red-300 px-4 py-2 rounded-lg shadow-sm text-sm font-medium animate-fade-in"
v-for="err in errors?.description" :key="err.id">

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
      Update Category
        </button>
        <!-- cancel -->
         <MyButtons
         color="danger"
         @click="resetform"
         >Cancel</MyButtons>
        </div>
      </form>

   <!-- <div class="mt-3 text-gray-400 items-center justify-between font-bold ">
    <p class="text-blue-500">Already have an account?</p>
    <br>
<RouterLink to="/login">Login</RouterLink>
   </div> -->
   </div>
   </div>

</DefaultLayout>
</template>

<script setup>
import MyButtons from '@/components/MyButtons.vue'
import { onMounted, ref } from 'vue'
import FormInputs from '@/components/FormInputs.vue'
import { RouterLink, useRoute, useRouter } from 'vue-router'
import usersTore from '@/stores/user'
import DefaultLayout from '../DefaultLayout.vue'
import { toast } from 'vue3-toastify'
import usemyCategory from '@/stores/Categories'
import EditPharmacy from '@/components/pharmacy/EditPharmacy.vue'

const myuser=usersTore()
const router=useRouter()
const mycategory=usemyCategory()

const form = ref({
  name: '',
  description:''
})
const route=useRoute()
const id=route.params.id
const errors = ref([])
onMounted(async()=>{
  await myuser.fetchlogedinUser()
  await mycategory.fetchCategoryByid(id)
  form.value.name=mycategory.category?.name
  form.value.description=mycategory.category?.description
})

async function updateCategory(){
    try {
        errors.value=[]
        await mycategory.Editcategory(id,form.value)
        toast.success('category update successfully')
        form.value={name:'',description:''}
        if(myuser?.is_admin){
          router.push('/admin') ///later change to admin
        }
        else if (myuser?.is_pharmacist){
            router.push('/pharmacist')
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
   form.value={name:'',description:''}
}

</script>

<style>

</style>
