<template>
  <div class="flex lg:ml-6" x-data="{ searchOpen: false}">
    <button x-on:click="searchOpen=!searchOpen" class="p-1 text-slate-400 hover:text-slate-500">
      <span class="sr-only">Search</span>
      <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
      </svg>
    </button>
    <!-- Search area -->
    <div x-cloak x-show="searchOpen" x-trap.noreturn="searchOpen" x-on:open-search.window="searchOpen = true" x-on:keydown.escape="searchOpen = false" class="relative z-[60]" role="dialog" aria-modal="true">
      <div x-show="searchOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-slate-900/50 backdrop-blur"></div>
      <div class="fixed inset-0 z-10 overflow-y-auto p-4 sm:p-6 md:p-20">
        <div x-show="searchOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" x-on:click.away="searchOpen = false" class="mx-auto max-w-xl transform divide-y divide-slate-100 overflow-hidden rounded-xl bg-white shadow-2xl ring-1 ring-black ring-opacity-5 transition-all">
          <div class="relative">
            <svg class="pointer-events-none absolute left-4 top-3.5 h-5 w-5 text-slate-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
            </svg>
            <label for="search" class="sr-only"> Search </label>
            <input v-on:input="search" type="search" id="search" class="h-12 w-full border-0 bg-transparent pl-11 pr-4 text-slate-900 placeholder:text-slate-400 focus:ring-0 sm:text-sm" placeholder="Type to search..." autocomplete="off" />
          </div>

          <!-- Search results -->
          <div v-if="searchFilter">
            <ul v-if="filteredProducts.length === 0" class="max-h-96 scroll-py-3 overflow-y-auto p-3" >
              <li class="relative group flex items-center cursor-default select-none rounded-xl p-3 -mb-3">
                <div class="flex h-10 w-10 flex-none items-center justify-center rounded-lg bg-slate-200">
                  <img src="/images/no-product-1.png" alt="Product not found" class="rounded-md h-full w-full bg-white object-contain border border-gray-100" />
                </div>
                <div class="ml-4 flex-auto">
                  <span class="text-sm font-medium text-slate-700 group-hover:text-slate-900">
                    <span class="absolute inset-0"></span>
                    Product match cannot be found!
                  </span>
                </div>
              </li>
            </ul>
            <ul class="max-h-96 scroll-py-3 overflow-y-auto p-3" id="options" role="listbox">
              <li v-for="(product, index) in filteredProducts" :key="index" class="relative group flex items-center cursor-default select-none rounded-xl p-3 hover:bg-slate-100">
                <div class="flex h-10 w-10 flex-none items-center justify-center rounded-lg bg-slate-200">
                  <img :src="`/${product.images[0]}`" :alt="product.name" class="rounded-md h-full w-full bg-white object-contain border border-gray-100" />
                </div>
                <div class="ml-4 flex-auto">
                  <Link :href="`/products/${product.id}`" class="text-sm font-medium text-slate-700 group-hover:text-slate-900">
                    <span class="absolute inset-0"></span>
                    {{ product.name }}
                  </Link>
                  <p class="text-sm text-slate-500 group-hover:text-slate-700">${{ product.price }}</p>
                </div>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { Link, usePage } from '@inertiajs/vue3'
import { computed, ref } from 'vue'

const searchFilter = ref('')

const search = (e) => {
  searchFilter.value = e.target.value
}

const filteredProducts = computed(() => {
  let products = usePage().props.products

  if (searchFilter.value) {
    return products?.filter((item) => item.name.toLowerCase().includes(searchFilter.value.toLowerCase()))
  }
})
</script>
