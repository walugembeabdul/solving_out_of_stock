<template>
    <div>
  <div class="relative form-control">
     <label 
          for="name"
          class="absolute left-0 -top-3.5 text-gray-500 
          text-lg transition-all peer-placeholder-shown:top-2 
          peer-placeholder-shown:text-gray-400 peer-placeholder-shown:text-base 
          peer-focus:-top-3.5 peer-focus:text-gray-500 peer-focus:text-sm">
           {{label}}
          </label>
          <input
            v-model="modalvalue"
            :type="type"
        
           :name="name"
            class="peer w-full border-b-2 border-gray-300 focus:border-blue-500 outline-none py-2 p-2"
          />
         
        </div>
    </div>
</template>

<script setup>

defineProps({
    name:{
        type:String,
        required:true
    },
    type:{
        type:String,
        default:'text'

    },
    label:{
        type:String,
        required:true
    }
})
const modalvalue=defineModel({
    required:true
})
</script>

<style lang="scss" scoped>

</style>