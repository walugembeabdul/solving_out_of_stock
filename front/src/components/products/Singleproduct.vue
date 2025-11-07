<template>
  <DefaultLayout>
    <div class="max-w-6xl mx-auto px-4 py-10" v-if="myproduct?.product">
      
      <!-- Breadcrumb -->
      <div class="text-sm text-gray-500 mb-6">
        <span class="hover:underline cursor-pointer">Home</span> /
        <span class="hover:underline cursor-pointer">Products</span> /
        <span class="text-gray-900 font-semibold">{{ myproduct?.product.name }}</span>
      </div>

      <div class="flex flex-col md:flex-row gap-10 bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <!-- Product Image -->
        <div class="md:w-1/2">
          <div class="overflow-hidden rounded-2xl border border-gray-200">
            <img
              :src="myproduct?.product.image_url"
              alt="Product Image"
              class="w-full h-[450px] object-cover hover:scale-105 transition-transform duration-300"
            />
          </div>
        </div>

        <!-- Product Info -->
        <div class="md:w-1/2 flex flex-col justify-between">
          <div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">
              {{ myproduct?.product.name }}
            </h1>
            <p class="text-gray-500 mb-4">{{ myproduct?.product.slug }}</p>

            <div class="flex items-center gap-4 mb-4">
              <span class="text-3xl font-bold text-blue-600">
                ${{ myproduct?.product.price }}
              </span>
              <span
                v-if="myproduct?.product.oldPrice"
                class="text-gray-400 line-through"
              >
                ${{ myproduct?.product.oldPrice }}
              </span>
            </div>

            <p class="text-gray-700 mb-4 leading-relaxed">
              {{ myproduct?.product.description || 'No description provided.' }}
            </p>

            <div class="text-sm text-gray-600 space-y-1 mb-6">
              <p><span class="font-semibold text-gray-800">Expiry:</span> {{ myproduct?.product?.expiry_date }}</p>
              <p><span class="font-semibold text-gray-800">Category:</span> {{ myproduct?.product?.category?.name }}</p>
              <p><span class="font-semibold text-gray-800">Pharmacy:</span> {{ myproduct?.product?.pharmacy?.name }}</p>
              <p><span class="font-semibold text-gray-800">Location:</span> {{ myproduct?.product?.pharmacy?.location }}</p>
            </div>

            <p
              class="font-semibold mb-6"
              :class="myproduct?.product.status ? 'text-green-600' : 'text-red-500'"
            >
              {{ myproduct?.product.status ? 'In Stock' : 'Out of Stock' }}
            </p>

            <button
              class="bg-blue-600 text-white px-8 py-3 rounded-xl hover:bg-blue-700 active:scale-95 transition-transform shadow-md"
            >
              Add to Cart
            </button>
          </div>
        </div>
      </div>

      <!-- Related Products -->
      <div class="mt-14">
        <SectionHeadings
          title="Related Products"
          description="Explore more items in this category from other pharmacies"
        />
        <div
          class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-6 mt-6"
          v-if="myproduct?.related_products?.length"
        >
          <div
            v-for="prod in myproduct.related_products"
            :key="prod.id"
            class="bg-white border border-gray-100 rounded-2xl p-3 hover:shadow-lg transition"
          >
            <RouterLink :to="{ name: 'single_product', params: { id: prod.id } }">
              <img
                :src="prod.image_url"
                alt="Related Product"
                class="w-full h-44 object-cover rounded-xl mb-3 hover:scale-105 transition-transform duration-300"
              />
            </RouterLink>
            <h3 class="font-semibold text-gray-800 truncate">
              {{ prod.name }}
            </h3>
            <p class="text-sm text-gray-500">{{ prod.pharmacy?.name }}</p>
            <p class="text-blue-600 font-bold mt-2">${{ prod.price }}</p>
          </div>
        </div>

        <div v-else class="text-gray-400 text-center mt-10">
          No related products found.
        </div>
      </div>
    </div>
  </DefaultLayout>
</template>


<script setup>
import { RouterLink } from "vue-router";
import usemyproducts from "@/stores/products";
import SectionHeadings from "../SectionHeadings.vue";
import { onMounted } from "vue";
import { useRoute } from "vue-router";
import DefaultLayout from "@/pages/DefaultLayout.vue";
import { watch } from "vue";
const myproduct=usemyproducts()
const route=useRoute()
const id=route.params.id
// Define fetchProduct function
const fetchProduct = async (id) => {
  await myproduct.fetchproductById(id);
};

onMounted(async()=>{
await myproduct.fetchproductById(id)
})
// Watch route param change (when clicking a related product)
watch(
  () => route.params.id,
  (newId) => {
    if (newId) fetchProduct(newId);
  }
);
</script>
