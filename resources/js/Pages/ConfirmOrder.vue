<template>
  <Head title="Confirm Order" />

  <AuthenticatedLayout v-if="$page.props.auth.user">
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">Confirm order</h2>
    </template>

    <div class="mx-auto max-w-2xl px-4 pt-16 pb-24 sm:px-6 lg:max-w-7xl lg:px-8">
      <form v-on:submit.prevent="confirmOrder">
        <div class="lg:grid lg:grid-cols-2 lg:gap-x-12 xl:gap-x-16">
          <!-- Shipping address -->
          <div>
            <h2 class="text-lg font-semibold text-slate-900">Shipping information</h2>

            <div class="mt-4 grid grid-cols-1 gap-y-6 sm:grid-cols-2 sm:gap-x-4">
              <div class="sm:col-span-2">
                <label class="block font-semibold text-sm text-slate-700" for="address"> Address </label>
                <div class="mt-1">
                  <input class="appearance-none border border-slate-300 rounded-md shadow-sm checked:bg-indigo-500 checked:text-indigo-500 disabled:bg-slate-100 disabled:opacity-50 disabled:cursor-not-allowed focus:border-indigo-500 focus:ring-indigo-500 block w-full sm:text-sm" type="text" v-model="form.address" id="address" autocomplete="address" />
                </div>
                <p v-if="errors.address" class="text-sm mt-2 text-red-600">{{ errors.address }}</p>
              </div>

              <div>
                <label class="block font-semibold text-sm text-slate-700" for="city"> City </label>
                <div class="mt-1">
                  <input class="appearance-none border border-slate-300 rounded-md shadow-sm checked:bg-indigo-500 checked:text-indigo-500 disabled:bg-slate-100 disabled:opacity-50 disabled:cursor-not-allowed focus:border-indigo-500 focus:ring-indigo-500 block w-full sm:text-sm" type="text" v-model="form.city" id="city" autocomplete="city" />
                </div>
                <p v-if="errors.city" class="text-sm mt-2 text-red-600">{{ errors.city }}</p>
              </div>

              <div>
                <label class="block text-sm font-semibold text-slate-700" for="country"> Country </label>
                <div class="mt-1">
                  <select class="rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 block w-full sm:text-sm" id="country" autocomplete="country" v-on:change="selectCountry" v-model="form.country">
                    <option value="">Please select</option>
                    <option v-for="(country, index) in countries" :key="index" :value="[country.region_id, country.id]">{{ country.name }}</option>
                  </select>
                </div>
                <p v-if="errors.country" class="text-sm mt-2 text-red-600">{{ errors.country }}</p>
              </div>

              <div>
                <label class="block font-semibold text-sm text-slate-700" for="state"> State / Province </label>
                <div class="mt-1">
                  <input class="appearance-none border border-slate-300 rounded-md shadow-sm checked:bg-indigo-500 checked:text-indigo-500 disabled:bg-slate-100 disabled:opacity-50 disabled:cursor-not-allowed focus:border-indigo-500 focus:ring-indigo-500 block w-full sm:text-sm" type="text" v-model="form.state" id="state" />
                </div>
                <p v-if="errors.state" class="text-sm mt-2 text-red-600">{{ errors.state }}</p>
              </div>

              <div>
                <label class="block font-semibold text-sm text-slate-700" for="zip_code"> ZIP / Postal code </label>
                <div class="mt-1">
                  <input class="appearance-none border border-slate-300 rounded-md shadow-sm checked:bg-indigo-500 checked:text-indigo-500 disabled:bg-slate-100 disabled:opacity-50 disabled:cursor-not-allowed focus:border-indigo-500 focus:ring-indigo-500 block w-full sm:text-sm" type="text" v-model="form.zipCode" id="zip_code" />
                </div>
                <p v-if="errors.zipCode" class="text-sm mt-2 text-red-600">{{ errors.zipCode }}</p>
              </div>

              <div class="sm:col-span-2">
                <label class="block font-semibold text-sm text-slate-700" for="phone"> Phone </label>
                <div class="mt-1">
                  <input class="appearance-none border border-slate-300 rounded-md shadow-sm checked:bg-indigo-500 checked:text-indigo-500 disabled:bg-slate-100 disabled:opacity-50 disabled:cursor-not-allowed focus:border-indigo-500 focus:ring-indigo-500 block w-full sm:text-sm" type="text" v-model="form.phone" id="phone" />
                </div>
                <p v-if="errors.phone" class="text-sm mt-2 text-red-600">{{ errors.phone }}</p>
              </div>
            </div>

            <!-- Delivery method -->
            <div class="mt-10 border-t border-slate-200 pt-10">
              <fieldset>
                <legend class="text-lg font-semibold text-slate-900">Delivery method</legend>

                <div class="mt-4 grid grid-cols-1 gap-y-6 sm:grid-cols-2 sm:gap-x-4">
                  <label class="relative flex cursor-pointer rounded-lg border bg-white p-4 shadow-sm focus:outline-none border-slate-300" :class="{ active: tabs[0] === selected }">
                    <span v-on:click="option1(tabs[0])" class="flex flex-1" :value="standard">
                      <span class="flex flex-col">
                        <span class="block text-sm font-semibold text-slate-900"> Standard </span>
                        <span class="mt-1 flex items-center text-sm text-slate-500"> 7-10 business days </span>
                        <span class="mt-6 text-sm font-semibold text-slate-900">${{ standard.toFixed(2) }}</span>
                      </span>
                    </span>
                    <svg aria-hidden="true" class="h-5 w-5 text-indigo-600 hidden" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                      <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                    </svg>
                  </label>
                  <label class="relative flex cursor-pointer rounded-lg border bg-white p-4 shadow-sm focus:outline-none border-slate-300" :class="{ active: tabs[1] === selected }">
                    <span v-on:click="option2(tabs[1])" class="flex flex-1" :value="express">
                      <span class="flex flex-col">
                        <span class="block text-sm font-semibold text-slate-900"> Express </span>
                        <span class="mt-1 flex items-center text-sm text-slate-500"> 3-5 business days </span>
                        <span class="mt-6 text-sm font-semibold text-slate-900">${{ express.toFixed(2) }}</span>
                      </span>
                    </span>
                    <svg aria-hidden="true" class="h-5 w-5 text-indigo-600 hidden" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                      <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                    </svg>
                  </label>
                </div>
              </fieldset>
            </div>
          </div>

          <!-- Order summary -->
          <div class="mt-10 lg:mt-0">
            <div class="sticky top-4">
              <h2 class="text-lg font-semibold text-slate-900">Order summary</h2>

              <div class="mt-4 rounded-lg border border-slate-200 bg-white shadow-sm">
                <h3 class="sr-only">Items in your cart</h3>

                <ul role="list" class="divide-y divide-gray-200 text-sm text-gray-900">
                  <li v-for="(cartItem, index) in cartItems.data.items" :key="index" class="flex items-center space-x-4 px-4 py-6 sm:px-6">
                    <div class="relative flex flex-shrink-0 border border-slate-200 rounded-md">
                      <img :src="`/${cartItems.data.products[index].images[0]}`" :alt="cartItems.data.products[index].name" class="h-20 w-20 rounded-md" />
                      <span class="absolute -top-3 -right-2 whitespace-nowrap rounded-full bg-slate-400 px-2 py-0.5 text-center text-xs font-medium leading-5 text-white ring-1 ring-inset ring-slate-400 tabular-nums">{{ cartItems.data.items[index].quantity }}</span>
                    </div>
                    <div class="ml-6 flex-auto space-y-1">
                      <h4 class="line-clamp-2">
                        <Link :href="`/products/${cartItems.data.products[index].id}`" class="font-semibold text-slate-700 hover:text-slate-800">{{ cartItems.data.products[index].name }}</Link>
                      </h4>
                    </div>
                    <p class="font-semibold flex flex-col text-right space-y-1">${{ cartItems.data.products[index].price }}</p>
                  </li>
                </ul>

                <dl class="space-y-6 border-t border-slate-200 py-6 px-4 sm:px-6">
                  <div class="flex items-center justify-between">
                    <dt class="text-sm">Subtotal</dt>
                    <dd class="text-sm font-semibold text-slate-900">${{ cartItems.data.total.toFixed(2) }}</dd>
                  </div>

                  <div class="flex items-center justify-between">
                    <dt class="text-sm">Shipping</dt>
                    <dd class="text-sm font-semibold text-slate-900">${{ shipping.toFixed(2) }}</dd>
                  </div>
                  <div class="flex items-center justify-between border-t border-slate-200 pt-6">
                    <dt class="text-base font-semibold">Total</dt>
                    <dd class="text-base font-semibold text-slate-900">${{ (cartItems.data.total + shipping).toFixed(2) }}</dd>
                  </div>
                </dl>

                <div class="border-t border-slate-200 py-6 px-4 sm:px-6">
                  <button type="submit" :class="{ 'opacity-25': form.processing }" :disabled="form.processing" class="w-full rounded-md border border-transparent bg-indigo-600 px-6 py-3 text-base font-semibold text-white shadow-sm hover:bg-indigo-700">Confirm order</button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </form>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3'
import { ref, watchEffect } from 'vue'

defineProps({ errors: Object, products: Array, cartItems: Object, countries: Array, active: Boolean })

const standard = ref(0)
const express = ref(0)
const shipping = ref(0)

const tabs = ref(['tab 1', 'tab 2'])

const selected = ref(tabs.value[0])

const selectCountry = (e) => {
  if (e.target.value === '') {
    standard.value = 0
    express.value = 0
  }

  if (parseInt(e.target.value) === 1) {
    standard.value = 40
    express.value = 50
  }

  if (parseInt(e.target.value) === 2) {
    standard.value = 15
    express.value = 25
  }

  if (parseInt(e.target.value) === 3) {
    standard.value = 30
    express.value = 40
  }

  if (parseInt(e.target.value) === 4) {
    standard.value = 25
    express.value = 35
  }

  if (parseInt(e.target.value) === 5) {
    standard.value = 50
    express.value = 60
  }
}

const option1 = () => {
  selected.value = tabs.value[0]
  shipping.value = standard.value
}

const option2 = () => {
  selected.value = tabs.value[1]
  shipping.value = express.value
}

const form = useForm({ address: '', city: '', country: '', state: '', zipCode: '', phone: '' })

const confirmOrder = () => {
  router.visit(route('checkout.store'), {
    method: 'post',
    data: {
      cart: usePage().props.cart.data.items,
      products: usePage().props.cart.data.products,
      total: usePage().props.cart.data.total + shipping.value,

      address: form.address,
      city: form.city,
      country: form.country,
      state: form.state,
      zipCode: form.zipCode,
      phone: form.phone,

      shipping: shipping.value,
    },
    preserveScroll: true,
    preserveState: true,
  })
}

watchEffect(() => {
  if (selected.value === tabs.value[0]) {
    shipping.value = standard.value
  }

  if (selected.value === tabs.value[1]) {
    shipping.value = express.value
  }
})
</script>

<style>
.active {
  border-bottom-width: 1px;
  border-color: #6366f1;
}
</style>
