<template>
  <component :is="myuser?.is_logged_in? DefaultLayout : 'div'" >

  <div class="min-h-screen flex items-center justify-center bg-gray-100 p-4">
    
    <div class="backdrop-blur-md bg-white/70 border border-gray-200 p-8 rounded-2xl shadow-xl w-full max-w-md ">
         <!-- ===== Back button ===== -->
    <div class="mb-6" v-if="myuser?.is_admin">
      <button
        @click="$router.back()"
        class="flex items-center gap-2 text-gray-600 hover:text-teal-600 font-medium"
      >
        <i class="bi bi-arrow-left"></i> Back 
      </button>
     
    </div>
    <div class="mb-6" v-else-if="myuser?.is_pharmacist">
 <button
        @click="$router.back()"
        class="flex items-center gap-2 text-gray-600 hover:text-teal-600 font-medium"
      >
        <i class="bi bi-arrow-left"></i> Back 
      </button>
    </div>
    <h2 class="text-3xl font-extrabold text-gray-800 mb-6 text-center">Update a pharmacy</h2>

      
      <form @submit.prevent="update_pharmacy" class="space-y-5">
        
        <!-- Name -->
      <FormInputs name='name' type="text" v-model="form.name" label="What is your pharmacy's full names?🤷‍♀️"   />
<div v-if="errors?.name">
<p class="flex items-center gap-2 bg-red-50 text-red-700 border border-red-300 px-4 py-2 rounded-lg shadow-sm text-sm font-medium animate-fade-in"
v-for="err in errors?.name" :key="err.id">

{{ err }}
</p>
</div>
        <!-- location -->
        <FormInputs  name="location" type="text" v-model="form.location" label="Enter pharmacy location"/>
<div v-if="errors?.location">
<p class="flex items-center gap-2 bg-red-50 text-red-700 border border-red-300 px-4 py-2 rounded-lg shadow-sm text-sm font-medium animate-fade-in"
v-for="err in errors?.location" :key="err.id">

{{ err }}
</p>
</div>
        <!-- logo -->
       <input type="file" name="logo" id="logo" class=" form-control space-y-4 mb-2 rounded-full px-2 py-2 p-4 shadow-sm border border-gray-400"
       @input="upload_logo"
       >
       <img :src="preview" alt="company logo" class="object-cover h-auto w-auto">
<div v-if="errors?.logo">
<p class="flex items-center gap-2 bg-red-50 text-red-700 border border-red-300 px-4 py-2 rounded-lg shadow-sm text-sm font-medium animate-fade-in"
v-for="err in errors?.logo" :key="err.id">

{{ err }}
</p>
</div>
<select name="status" id="status" v-model="form.status" class="font-medium form-control">
    <option value="">Update Status</option>
    <option value="not_verified">Unverified</option>
    <option value="verified">Veriefed</option>

</select>
<div v-if="errors?.status">
<p class="flex items-center gap-2 bg-red-50 text-red-700 border border-red-300 px-4 py-2 rounded-lg shadow-sm text-sm font-medium animate-fade-in"
v-for="err in errors?.status" :key="err.id">

{{ err }}
</p>
</div>
        
        <div class="flex flex-col items-center justify-between shadow-lg space-x-2 gap-2">
            <!-- Submit Button -->
        <button
          type="submit"
          :disabled="loading"
          class="w-full bg-blue-500 text-white py-2 rounded-lg cursor-pointer
          font-semibold hover:bg-blue-600 transition-colors"
        >
        {{ loading? 'Update New pharmacy...🦮' : '  Update New pharmacy' }}
        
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
import DefaultLayout from '@/pages/DefaultLayout.vue'
import usePharmacyStore from '@/stores/pharmacies'
import { toast } from 'vue3-toastify'

const myuser=usersTore()
const router=useRouter()
const route=useRoute()
const mypharmacy=usePharmacyStore()
const form = ref({
  name: '',
  logo: '',
  location:'',
  status:''
})
const loading=ref(false)
const preview=ref('')
const errors = ref([])
const id=route.params.id
function upload_logo(e){
const file=e.target.files[0]
preview.value=URL.createObjectURL(file)
form.value.logo=file
}
////populating my form with pharmacy details after the component is mounted
onMounted(async ()=>{
  try {
    loading.value=true
  await mypharmacy.fetchPharmacyById(id)
  const pharmacy=mypharmacy?.pharmacy
  if(pharmacy){
form.value.name=pharmacy?.name
  form.value.location=pharmacy?.location
  form.value.status=pharmacy?.status
 preview.value=pharmacy?.logo_url || pharmacy?.logo
  }
  } catch (error) {
    console.error(error)
  }finally{loading.value=false}
  

})
async function update_pharmacy(){
    try {
      loading.value=true
        errors.value=[]
        const formdata=new FormData()
        formdata.append('name',form.value.name)
        formdata.append('location',form.value.location)
        formdata.append('status',form.value.status)
        if(form.value.logo) formdata.append('logo',form.value.logo)
        await mypharmacy.UpdateMypharmacy(id,formdata)
        form.value={name:'',location:'',logo:'',status:''}
       if(myuser?.is_admin){
         router.push('/admin') ///later change to admin
       }else{
         router.push('/pharmacist') ///later change to admin
       }
        
       
        toast.success('new pharmacy created')
      
    } catch (error) {
        if(error?.errors){
            errors.value=error?.errors 
        }
    }finally{loading.value=false}
}

function resetform(){
   form.value={name:'',location:'',logo:'',status:''}
}

</script>

<style>

</style>
