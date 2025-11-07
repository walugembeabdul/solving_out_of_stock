<template>
    <DefaultLayout>
  <div class="min-h-screen flex items-center justify-center bg-gray-100 p-4">
    <div class="backdrop-blur-md bg-white/70 border border-gray-200 p-8 rounded-2xl shadow-xl w-full max-w-md ">
    <h2 class="text-3xl font-extrabold text-gray-800 mb-6 text-center">Edit The  Product </h2>

      
      <form @submit.prevent="updateProduct" class="space-y-5">
        
        <!-- Name -->
      <FormInputs name='name' type="text" v-model="form.name" label="Enter new product name"   />
<div v-if="errors?.name">
<p class="flex items-center gap-2 bg-red-50 text-red-700 border border-red-300 px-4 py-2 rounded-lg shadow-sm text-sm font-medium animate-fade-in"
v-for="err in errors?.name" :key="err.id">

{{ err }}
</p>
</div>
<!-- price -->
<FormInputs name='price' type="number" v-model="form.price" label="New product price"   />
<div v-if="errors?.price">
<p class="flex items-center gap-2 bg-red-50 text-red-700 border border-red-300 px-4 py-2 rounded-lg shadow-sm text-sm font-medium animate-fade-in"
v-for="err in errors?.price" :key="err.id">

{{ err }}
</p>
</div>
<!-- quantity -->
 <FormInputs name='quantity' type="number" v-model="form.quantity" label="enter new product quantity"   />
<div v-if="errors?.quantity">
<p class="flex items-center gap-2 bg-red-50 text-red-700 border border-red-300 px-4 py-2 rounded-lg shadow-sm text-sm font-medium animate-fade-in"
v-for="err in errors?.quantity" :key="err.id">

{{ err }}
</p>
</div>
 <FormInputs name='expiry_date' type="date" v-model="form.expiry_date" label="Enter new product expiry date"   />
<div v-if="errors?.expiry_date">
<p class="flex items-center gap-2 bg-red-50 text-red-700 border border-red-300 px-4 py-2 rounded-lg shadow-sm text-sm font-medium animate-fade-in"
v-for="err in errors?.expiry_date" :key="err.id">

{{ err }}
</p>
</div>
        <!-- product image -->
         <label 
          for="image"
          class=" text-gray-500  form-label
          text-lg transition-all peer-placeholder-shown:top-2 
          peer-placeholder-shown:text-gray-400 peer-placeholder-shown:text-base 
          peer-focus:-top-3.5 peer-focus:text-gray-500 peer-focus:text-sm">
       upload  New product image
          </label>
          <input type="file" name="image" @change="uploadImage" 
           class="form-control peer w-full border-b-2 border-gray-300 focus:border-blue-500 outline-none py-2 p-2">
       
<!-- preview_image uploaded -->
 <img :src="preview" alt="uploadedimage" class="object-cover rounded-full w-auto h-auto">

<div v-if="errors?.image">
<p class="flex items-center gap-2 bg-red-50 text-red-700 border border-red-300 px-4 py-2 rounded-lg shadow-sm text-sm font-medium animate-fade-in"

v-for="err in errors?.image" :key="err.id">

{{ err }}
</p>
</div>
<div class="flex flex-col space-y-4 gap-2 space-x-3 shadow-lg rounded">
    <select name="pharmacy_id" id="pharmacy_id" v-if="mypharmacy?.pharmacies.length"
    v-model="form.pharmacy_id"
    class="form-control p-2">
<option disabled value="">Select the pharmacy</option>
<option v-for="pharmacy in mypharmacy?.pharmacies" :key="pharmacy?.id" :value="pharmacy.id">{{ pharmacy.name }}</option>

    </select>
    <div v-if="errors?.pharmacy_id">
<p class="flex items-center gap-2 bg-red-50 text-red-700 border border-red-300 px-4 py-2 rounded-lg shadow-sm text-sm font-medium animate-fade-in"

v-for="err in errors?.pharmacy_id" :key="err.id">

{{ err }}
</p>
</div>

    <select name="category_id" id="category_id" 
    class="form-control p-2"
    v-model="form.category_id">

        <option disabled value="">Select category id</option>
        <option  v-for="category in mycategory.categories" :key="category?.id" :value="category?.id">{{ category.name }}</option>
    </select>
    <div v-if="errors?.category_id">
<p class="flex items-center gap-2 bg-red-50 text-red-700 border border-red-300 px-4 py-2 rounded-lg shadow-sm text-sm font-medium animate-fade-in"

v-for="err in errors?.category_id" :key="err.id">

{{ err }}
</p>
</div>

<select name="status" id="status" class="form-control p-2"
v-model="form.status">

    <option disabled value="">select the status</option>
    <option value="available">In Stock</option>
    <option value="out_of_stock">Out Of stock</option>

</select>
</div>
        <div class="flex flex-col items-center justify-between shadow-lg space-x-2 gap-2">
            <!-- Submit Button -->
        <button
          type="submit"
          class="w-full bg-violet-500 text-white py-2 rounded-lg cursor-pointer
          font-semibold hover:bg-blue-600 transition-colors"
          :disabled="loading"
        >
        <span class="pi pi-spin pi-spinner" style="font-size: 2rem" v-if="loading"></span>
       {{loading? 'Update product.......' : 'Update product'}}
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
import DefaultLayout from '@/pages/DefaultLayout.vue'
import { toast } from 'vue3-toastify'
import usemyCategory from '@/stores/Categories'
import usePharmacyStore from '@/stores/pharmacies'


import usemyproducts from '@/stores/products'

const myuser=usersTore()
const router=useRouter()
const mycategory=usemyCategory()
const mypharmacy=usePharmacyStore()
const myproduct=usemyproducts()
const route=useRoute()
const id =route.params.id
const form = ref({
  name: '',
  image:'',
  quantity:'',
  price:'',
  pharmacy_id:'',
  category_id:'',
  expiry_date:'',
  status:''
})

const loading=ref(false)
const preview=ref('')
const errors = ref([])
onMounted(async()=>{
  await myuser.fetchlogedinUser()
  await mypharmacy.fetchPharmacies()
  await mycategory.getCategories()
  //populating the form fields 
  await myproduct.fetchproductById(id)
  const product=myproduct.product
  if(product){
    form.value.name=product.name
    form.value.price=product.price
    form.value.quantity=product.quantity
    form.value.expiry_date=product.expiry_date
    form.value.pharmacy_id=product.pharmacy_id
    form.value.category_id=product.category_id
    form.value.status=product.status
    preview.value=product?.image_url || product?.image
  }
  
})
//handle uploading images
// function uploadImage(e){
//     const file=e.target.files[0]
//     preview.value=URL.createObjectURL(file)
//     form.value.image=file

//}
///handling updating a  product
async function updateProduct(){
    try {
        loading.value=true
        errors.value=[]
        // const formdata=new FormData()
        // formdata.append('name',form.value.name)
        // formdata.append('price',form.value.price)
        // formdata.append('quantity',form.value.quantity)
        // formdata.append('expiry_date',form.value.expiry_date)
        // formdata.append('pharmacy_id',form.value.pharmacy_id)
        // formdata.append('category_id',form.value.category_id)
        // if(form.value.image)formdata.append('image',form.value.image)
        await myproduct.updateProduct(id,form.value)
    await myproduct.fetchproductById(id)
        toast.success('product updated successfully')
        form.value={name:'',image:'',price:'',quantity:'',category_id:'',pharmacy_id:'',expiry_date:'',status:''}
        // if(myuser?.is_admin){
        // //  router.push('/all_products') ///later change to admin
        // }
        // else if (myuser?.is_pharmacist){
        //     router.push('/pharmacist')
        // }
        // else{
        //     router.push('/login')
        // }
    } catch (error) {
        if(error?.errors){
            errors.value=error?.errors 
            toast.error('failed to update product info')
           
        } 
    }finally{loading.value=false}
}

function resetform(){
   form.value={name:'',image:'',price:'',quantity:'',category_id:'',pharmacy_id:'',expiry_date:''}
}

</script>

<style>

</style>

