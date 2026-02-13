<template>
  <Head title="Cart Items" />

  <AuthenticatedLayout v-if="$page.props.auth.user">
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">Cart Items</h2>
    </template>

    <div class="flex h-full mt-1 lg:px-24 flex-col bg-gray-100 shadow-md mb-10">
      <!-- Cart items list -->
      <div v-if="cart.length > 0">
        <div v-for="(product, index) in $page.props.cart.data.products" :key="index" class="flex-1 px-4 sm:px-6 border-b-2">
          <div class="mt-8">
            <div class="flow-root">
              <ul role="list" class="divide-y divide-gray-200">
                <li class="flex py-6">
                  <div class="h-24 w-24 flex-shrink-0 overflow-hidden rounded-md border border-gray-200">
                    <img :src="product.images[0]" :alt="product.name" class="h-full w-full bg-white object-contain object-center" />
                  </div>

                  <div class="ml-4 flex flex-1 flex-col">
                    <div>
                      <div class="flex justify-between text-base font-medium text-gray-700">
                        <h3>
                          <span>{{ product.name }}</span>
                        </h3>
                        <p class="ml-4">${{ product.price }}</p>
                      </div>
                      <!-- <p class="mt-1 text-sm text-gray-500">color</p> -->
                    </div>
                    <div class="flex flex-1 items-end justify-between text-sm">
                      <div class="flex text-gray-500 space-x-4 items-center">
                        <button v-on:click="update(product, cart[itemId(product.id)].quantity + 1)" class="bg-indigo-400 hover:bg-indigo-500 rounded-full p-2">
                          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4 text-white">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                          </svg>
                        </button>

                        <input id="qty" v-model="cart[itemId(product.id)].quantity" class="h-8 w-11 rounded-md border-indigo-300 text-gray-800" disabled />

                        <button v-on:click="update(product, cart[itemId(product.id)].quantity - 1)" class="bg-indigo-400 hover:bg-indigo-500 rounded-full p-2">
                          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4 text-white">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14" />
                          </svg>
                        </button>
                      </div>

                      <div class="flex">
                        <button v-on:click="remove(product)" type="button" class="font-medium text-indigo-600 hover:text-indigo-500">
                          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 text-red-400 hover:text-red-500">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                          </svg>
                        </button>
                      </div>
                    </div>
                  </div>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
      <div v-else class="mx-auto max-w-2xl px-4 sm:px-6 sm:py-12 lg:px-0">
        <div class="mx-auto text-center">
          <svg class="mx-auto h-24 w-24 text-slate-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
          </svg>
          <h3 class="mt-2 text-lg font-medium text-slate-900">Your shopping cart is currently empty</h3>

          <p class="mt-1 text-sm text-slate-500">Before proceed to checkout you must add some products to your shopping cart.</p>
        </div>
      </div>

      <!-- Sub total section -->
      <div v-if="cart.length > 0" class="px-4 py-6 sm:px-6">
        <div class="flex justify-between text-base font-medium text-gray-700">
          <p>Subtotal</p>
          <p v-if="$page.props.cart.data.total">${{ $page.props.cart.data.total.toFixed(2) }}</p>
        </div>
        <div class="mt-6">
          <Link :href="route('confirm')" as="button" class="w-full rounded-md border border-transparent bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm hover:bg-indigo-700">Checkout</Link>
        </div>
        <div class="mt-6 flex justify-center text-center text-sm text-gray-500">
          <p>
            or
            <Link :href="route('products')" class="font-medium text-indigo-600 hover:text-indigo-500"> Continue Shopping </Link>
          </p>
        </div>
      </div>
      <div v-else class="px-4 py-7 sm:px-6 mt-6 flex justify-center text-center text-sm text-gray-500">
        <Link :href="route('products')" class="w-full rounded-md border border-transparent bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm hover:bg-indigo-700"> Continue Shopping </Link>
      </div>
    </div>
  </AuthenticatedLayout>

  <GuestLayout  v-else>
    <div class="flex h-full flex-col bg-white shadow-xl">
      <!-- Shopping cart section -->
      <div class="flex-1 overflow-y-auto px-4 py-6 sm:px-6">
        <div v-if="cart.length > 0">
          <div v-for="(product, index) in $page.props.cart.data.products" :key="index" class="mt-8 border-b-2">
            <div class="flow-root">
              <ul role="list" class="divide-y divide-gray-200">
                <li class="flex py-6">
                  <div class="h-24 w-24 flex-shrink-0 overflow-hidden rounded-md border border-gray-200">
                    <img :src="product.images[0]" :alt="product.name" class="h-full w-full bg-white object-contain object-center" />
                  </div>

                  <div class="ml-4 flex flex-1 flex-col">
                    <div>
                      <div class="flex justify-between text-base font-medium text-gray-700">
                        <h3>
                          <span>{{ product.name }}</span>
                        </h3>
                        <p class="ml-4">${{ product.price }}</p>
                      </div>
                      <!-- <p class="mt-1 text-sm text-gray-500">color</p> -->
                    </div>
                    <div class="flex flex-1 items-end justify-between text-sm">
                      <div class="flex text-gray-500 space-x-4 items-center">
                        <button v-on:click="update(product, cart[itemId(product.id)].quantity + 1)" class="bg-indigo-400 hover:bg-indigo-500 rounded-full p-2">
                          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4 text-white">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                          </svg>
                        </button>

                        <input id="qty" v-model="cart[itemId(product.id)].quantity" class="h-8 w-11 rounded-md border-indigo-300 text-gray-800" disabled />

                        <button v-on:click="update(product, cart[itemId(product.id)].quantity - 1)" class="bg-indigo-400 hover:bg-indigo-500 rounded-full p-2">
                          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4 text-white">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14" />
                          </svg>
                        </button>
                      </div>

                      <div class="flex">
                        <button v-on:click="remove(product)" class="font-medium text-indigo-600 hover:text-indigo-500">
                          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 text-red-400 hover:text-red-500">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                          </svg>
                        </button>
                      </div>
                    </div>
                  </div>
                </li>
              </ul>
            </div>
          </div>
        </div>
        <div v-else class="mx-auto max-w-2xl px-4 sm:px-6 sm:py-12 lg:px-0">
          <div class="mx-auto text-center">
            <svg class="mx-auto h-24 w-24 text-slate-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
            </svg>
            <h3 class="mt-2 text-lg font-medium text-slate-900">Your shopping cart is currently empty</h3>

            <p class="mt-1 text-sm text-slate-500">Before proceed to checkout you must add some products to your shopping cart.</p>
          </div>
        </div>
      </div>

      <!-- Sub total section -->
      <div v-if="cart.length > 0" class="border-t border-gray-200 px-4 py-6 sm:px-6">
        <div class="flex justify-between text-base font-medium text-gray-700">
          <p>Subtotal</p>
          <p v-if="$page.props.cart.data.total">${{ $page.props.cart.data.total.toFixed(2) }}</p>
        </div>
        <div class="mt-6">
          <button v-on:click="checkout" class="w-full rounded-md border border-transparent bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm hover:bg-indigo-700">Checkout</button>
        </div>
        <div class="mt-6 flex justify-center text-center text-sm text-gray-500">
          <p>
            or
            <Link :href="route('products')" class="font-medium text-indigo-600 hover:text-indigo-500"> Continue Shopping </Link>
          </p>
        </div>
      </div>
      <div v-else class="border-t border-gray-200 px-4 py-6 sm:px-6 mt-6 flex justify-center text-center text-sm text-gray-500">
        <Link :href="route('products')" class="w-full rounded-md border border-transparent bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm hover:bg-indigo-700"> Continue Shopping </Link>
      </div>
    </div>
  </GuestLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import GuestLayout from '@/Layouts/GuestLayout.vue'
import { Head, Link, router, usePage } from '@inertiajs/vue3'
import { computed } from 'vue'
import { toast } from 'vue3-toastify'

const cart = computed(() => usePage().props.cart.data.items)

const itemId = (id) => cart.value.findIndex((item) => item.product_id === id)

const update = (product, quantity) => {
  if (quantity > 0) {
    toast.info('Your cart has been updated', {
      autoClose: 2000,
      toastStyle: {
        backgroundColor: '#dbeafe',
        color: '#1d4ed8',
      },
    })

    router.put(route('cart.update'), { product, quantity }, { preserveScroll: true })
  }
}

const remove = (product) => router.delete(route('cart.delete', product), { preserveScroll: true })

const checkout = () => {
  if (usePage().props.cart.data.items.length > 0) {
    router.visit(route('checkout.store'), { method: 'post' })
  } else {
    return
  }
}
</script>
