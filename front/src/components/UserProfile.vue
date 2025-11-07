<template>
  <div v-if="myuser?.user" class="bg-teal-800/60 rounded-xl p-4 text-white">
    <p class="space-y-4 gap-3 mb-4 text-yellow-500">Logged In User details</p>
    <!-- Profile Header -->
    <div class="flex items-center gap-3 border-b border-teal-600/40 pb-3">
      
      <img
        class="w-12 h-12 rounded-full ring-2 ring-white/30 object-cover"
        src="https://images.unsplash.com/photo-1510706019500-d23a509eecd4?q=80&w=320&h=320&fit=facearea&facepad=3&ixlib=rb-4.0.3"
        alt="User avatar"
      />
      <div>
        <h1 class="text-base font-semibold">{{ myuser.user.name }}</h1>
        <p class="text-xs text-teal-200 capitalize">{{ myuser.user.role }}</p>
      </div>
    </div>

    <!-- Contact Info -->
    <ul class="mt-4 space-y-2 text-sm">
      <li class="flex items-center gap-2">
        <div class="bg-white/10 p-2 rounded-full">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4h16v16H4z" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m22 7-10 7L2 7" />
          </svg>
        </div>
        <span class="truncate">{{ myuser.user.email }}</span>
      </li>

      <li class="flex items-center gap-2">
        <div class="bg-white/10 p-2 rounded-full">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
            <path
              d="M14.19 10.16 22.75 0h-2.03L13.29 8.82 7.35 0H.5l8.98 13.34L.5 24h2.03l7.85-9.32L16.65 24h6.85l-9.31-13.84z"
            />
          </svg>
        </div>
        <a href="#" class="truncate hover:text-teal-300 transition">www.mypharmacy.com</a>
      </li>
    </ul>
  </div>
</template>

<script setup>
import usersTore from "@/stores/user";
import { onMounted } from "vue";

const myuser = usersTore();

onMounted(async () => {
  await myuser.fetchlogedinUser();
});
</script>
