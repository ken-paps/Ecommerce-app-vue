<template>
  <div v-if="$page.props.auth.user" class="relative">
    <div class="aspect-h-1 aspect-w-1 lg:aspect-none w-full h-[80%] overflow-hidden rounded-md border-2 border-gray-300 hover:opacity-75 lg:h-80">
      <Link :href="`/products/${product.id}`">
        <img :src="`/${product.images[0]}`" :alt="product.name" class="h-full w-full bg-white object-contain lg:h-full lg:w-full" />
      </Link>
    </div>
    <div class="mt-4 flex justify-between">
      <div>
        <h3 class="mb-2 text-sm text-gray-700">
          {{ product.name }}
        </h3>
        <p class="text-sm font-medium text-gray-900">${{ product.price }}</p>
      </div>
      <div>
        <button class="border border-indigo-700 hover:bg-indigo-100 rounded-full py-2 px-2" v-on:click="addToCart(product)">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5 text-indigo-700">
            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
          </svg>
        </button>
      </div>
    </div>
  </div>

  <div v-else class="relative">
    <div class="aspect-h-1 aspect-w-1 lg:aspect-none w-full h-[80%] overflow-hidden rounded-md border-2 border-gray-300 hover:opacity-75 lg:h-80">
      <Link :href="`/products/${product.id}`">
        <img :src="`/${product.images[0]}`" :alt="product.name" class="h-full w-full object-contain lg:h-full lg:w-full" />
      </Link>
    </div>
    <div class="mt-4 flex justify-between">
      <div>
        <h3 class="mb-2 text-sm text-gray-700">
          {{ product.name }}
        </h3>
        <p class="text-sm font-medium text-gray-900">${{ product.price }}</p>
      </div>
      <div>
        <button class="border border-indigo-700 hover:bg-indigo-100 rounded-full py-2 px-2" v-on:click="addToCart(product)">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5 text-indigo-700">
            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
          </svg>
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3'
import { ref } from 'vue'
import { toast } from 'vue3-toastify'

defineProps({ product: Object })

const quantity = ref(1)

const addToCart = (product) => {
  toast.success(`${product.name} has been added successfully`, {
    autoClose: 2000,
    toastStyle: {
      backgroundColor: '#dcfce7',
      color: '#15803d',
    },
  })

  router.post(route('cart.store'), { product, quantity: quantity.value }, { preserveScroll: true })
}
</script>
