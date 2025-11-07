<template>
  <DefaultLayout>
    <div class="p-6 bg-gray-50 min-h-screen">
      <!-- ===== Page Header ===== -->
      <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">
        <h1 class="text-3xl font-bold text-gray-800 flex items-center gap-2">
          <i class="pi pi-box text-teal-600"></i>
          All Products
        </h1>

        <!-- Search Input -->
        <div class="relative w-full md:w-72">
          <i class="pi pi-search absolute left-3 top-3 text-gray-400"></i>
          <input
            v-model="search"
            @input="searchProducts"
            type="text"
            placeholder="Search for products..."
            class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none shadow-sm"
          />
        </div>
      </div>

      <!-- ===== Product Grid ===== -->
      <div
        v-if="!loading && myproduct?.products?.length"
        class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4"
      >
        <div
          v-for="product in myproduct?.products"
          :key="product.id"
          class="group bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg hover:-translate-y-1 transition-all duration-300"
        >
          <!-- Product Image -->
          <div class="relative w-full h-52 overflow-hidden">
            <img
              :src="product?.image_url"
              alt="Product image"
              class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
            />
            <span
              class="absolute top-3 right-3 bg-teal-600 text-white text-xs px-3 py-1 rounded-full shadow-sm"
            >
              {{ product?.slug }}
            </span>
          </div>

          <!-- Product Info -->
          <div class="p-4">
            <h3 class="font-semibold text-gray-800 truncate text-lg">
              {{ product.name }}
            </h3>
            <p class="text-sm text-gray-500 mb-3">By {{ product?.user?.name }}
              <br><br>

              {{ product?.pharmacy?.name }}
            </p>

            <div class="flex items-center justify-between mb-4">
              <div>
                <p class="text-xl font-bold text-teal-600">
                  ${{ product.discounted_price || product.price }}
                </p>
                <p
                  v-if="product.discount > 0"
                  class="text-xs text-gray-400 line-through"
                >
                  ${{ product.price }}
                </p>
              </div>
              <RouterLink
                :to="{ name: 'single_product', params: { id: product.id } }"
                class="bg-blue-600 text-white px-3 py-1.5 rounded-lg text-sm hover:bg-blue-700 transition flex items-center gap-1 shadow-sm"
              >
                <i class="pi pi-eye text-sm"></i> View
              </RouterLink>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center justify-between border-t pt-3" v-if="myuser.is_admin || myuser.is_pharmacist">
              <RouterLink :to="{name:'edit_products',params:{id:product?.id}}" class="flex items-center gap-1 text-blue-600 hover:text-blue-800 transition">
                <i class="pi pi-pencil text-sm"></i>
                <span class="text-sm font-medium">Edit</span>
              </RouterLink>
              <button
                @click="confirmDelete(product.id)"
                class="flex items-center gap-1 text-red-600 hover:text-red-800 transition"
              >
                <i class="pi pi-trash text-sm"></i>
                <span class="text-sm font-medium">Delete</span>
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- ===== Empty State ===== -->
      <div
        v-else-if="!loading && !myproduct?.products.length"
        class="text-center text-gray-500 mt-20"
      >
        <i class="pi pi-box text-5xl mb-2 text-gray-400"></i>
        <p class="text-lg">No products found.</p>
      </div>

      <!-- ===== Loading State ===== -->
      <div v-else class="flex flex-col items-center justify-center mt-20 text-gray-500 animate-pulse">
        <i class="pi pi-spin pi-spinner text-5xl mb-3 text-teal-600"></i>
        <p>Loading products...</p>
      </div>
    </div>
  </DefaultLayout>
</template>

<script setup>
import usemyproducts from '@/stores/products';
import { onMounted, ref } from 'vue';
import { toast } from 'vue3-toastify';
import DefaultLayout from '@/pages/DefaultLayout.vue';
import { debounce } from 'lodash-es';
import { RouterLink } from 'vue-router';
import usersTore from '@/stores/user';

const loading = ref(false);
const myproduct = usemyproducts();
const myuser=usersTore()
const search = ref('');

// Fetch products
onMounted(async () => {
  try {
    loading.value = true;
    await myproduct.fetchProducts();
  } catch (error) {
    toast.error('Failed to retrieve products');
  } finally {
    loading.value = false;
  }
});

// Debounced search
const searchProducts = debounce(async () => {
  if (search.value.trim() === '') {
    await myproduct.fetchProducts();
  } else {
    await myproduct.searchproducts(search.value);
  }
}, 400);

// Edit and Delete actions
const editProduct = (id) => {
  // Redirect to edit route or open modal
  toast.info(`Editing product ID: ${id}`);
};

const confirmDelete = async (id) => {
  if (confirm('Are you sure you want to delete this product?')) {
    try {
      await myproduct.deleteProduct(id);
      toast.success('Product deleted successfully');
    } catch (error) {
      toast.error('Failed to delete product');
    }
  }
};
</script>
