<template>
  <aside class="w-64 bg-teal-700 text-white flex flex-col fixed left-0 top-16 bottom-0 overflow-y-auto">
    <div class="p-4 border-b border-white/20">
      <h2 class="text-lg font-semibold">Menu</h2>
    </div>

    <nav class="flex-1 p-3">
      <ul class="space-y-1">
        <template v-for="item in filteredMenu" :key="item.title">
          <li v-if="item.children">
            <details class="group [&_summary::-webkit-details-marker]:hidden">
              <summary class="block px-3 py-2 rounded hover:bg-teal-800 transition">
                <MyButtons :size="item.size" :color="item.color">{{ item.title }}</MyButtons>
                <span class="shrink-0 transition-transform duration-300 group-open:rotate-180" :class="item.icon"></span>
              </summary>
              <ul class="mt-2 space-y-1 px-4">
                <li v-for="child in item.children" :key="child.title">
                  <RouterLink
                    v-if="!child.hidden"
                    :to="child.to"
                    class="block px-3 py-2 rounded hover:bg-teal-800 transition"
                  >
                    <span v-if="child.icon" :class="child.icon + ' me-2'"></span>
                    {{ child.title }}
                  </RouterLink>
                </li>
              </ul>
            </details>
          </li>
        </template>

        <!-- Unauthenticated User -->
        <li v-if="!myuser.is_admin && !myuser.is_pharmacist && !myuser.is_customer">
          <p class="px-3 py-2">
            Please <RouterLink to="/login" class="underline">Login</RouterLink>
          </p>
        </li>
      </ul>
    </nav>

    <div class="border-t border-white/20 p-4">
      <UserProfile />
    </div>
  </aside>
</template>

<script setup>
import { computed } from 'vue';
import UserProfile from '@/components/UserProfile.vue';
import MyButtons from './MyButtons.vue';
import usersTore from '@/stores/user';
import { RouterLink } from 'vue-router';

const myuser = usersTore();

// Define menu items for each role
const menuItems = [
  {
    roles: ['admin'],
    title: 'Users',
    size: 'md',
    color: 'primary',
    icon: 'pi pi-users',
    children: [
      { title: 'View All Users', to: '/all_users', icon: 'pi pi-user' },
      { title: 'Add User', to: '/register', icon: 'pi pi-user-plus' },
    ]
  },
  {
    roles: ['admin', 'pharmacist'],
    title: 'Pharmacies',
    size: 'md',
    color: 'primary',
    icon: 'pi pi-building',
    children: [
      { title: 'View All Pharmacies', to: '/all_pharmacy', icon: 'pi pi-users' },
      { title: 'Add Pharmacy', to: '/create_pharmacy', icon: 'pi pi-plus', hidden: myuser?.is_pharmacist === false },
      { title: 'View Your Pharmacy', to: '/pharmacyByUser', icon: 'pi pi-user' }
    ]
  },
  {
    roles: ['admin', 'pharmacist'],
    title: 'Categories',
    size: 'md',
    color: 'primary',
    icon: 'pi pi-tags',
    children: [
      { title: 'Create Category', to: '/add_category', icon: 'pi pi-plus' },
      { title: 'View Category', to: '/view_categories', icon: 'pi pi-eye' },
    ]
  },
  {
    roles: ['admin', 'pharmacist', 'customer'],
    title: 'Products',
    size: 'md',
    color: 'primary',
    icon: 'pi pi-box',
    children: [
      { title: 'Add Products', to: '/create_product', icon: 'pi pi-plus', hidden: myuser?.is_customer },
      { title: 'View Products', to: '/all_products', icon: 'pi pi-eye' }
    ]
  }
];

// Filter menu by role
const filteredMenu = computed(() =>
  menuItems.filter(item => item.roles.some(role => myuser[`is_${role}`]))
);
</script>
