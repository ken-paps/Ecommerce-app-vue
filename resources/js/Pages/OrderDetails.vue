<template>
  <Head title="Order Details" />

  <AuthenticatedLayout>
    <div class="bg-white">
      <div class="mx-auto max-w-3xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
        <div>
          <h1 class="mt-2 text-4xl font-bold tracking-tight sm:text-5xl">Thank you for your order!</h1>
          <dl class="mt-12 grid flex-1 grid-cols-2 gap-6 text-sm sm:col-span-4 sm:grid-cols-4 lg:col-span-2">
            <div>
              <dt class="font-semibold text-gray-900">Order number</dt>
              <dd class="mt-1 font-semibold text-indigo-600">#{{ order.id }}</dd>
            </div>
            <div>
              <dt class="font-semibold text-gray-900">Order date</dt>
              <dd class="mt-1 font-semibold text-indigo-600">{{ orderDate[0].created_at }}</dd>
            </div>
            <div>
              <dt class="font-semibold text-gray-900">Payment status</dt>
              <dd class="mt-1 font-semibold text-indigo-600">{{ order.status }}</dd>
            </div>
            <div>
              <dt class="font-semibold text-gray-900">Shipping status</dt>
              <dd class="mt-1 font-semibold text-indigo-600">shipped</dd>
            </div>
          </dl>
        </div>

        <div class="mt-10 border-t border-slate-200">
          <h2 class="sr-only">Your order</h2>

          <h3 class="sr-only">Items</h3>

          <ul role="list" class="divide-y divide-slate-200 border-b border-slate-200">
            <li v-for="item in orderItems" :key="item.id" class="py-4 sm:py-6">
              <div class="flex items-center sm:items-stretch">
                <div class="relative h-20 w-20 flex-shrink-0 overflow-hidden rounded-lg border border-slate-200 bg-slate-200 sm:h-40 sm:w-40">
                  <img :alt="item.product.name" :src="`/${item.product.images[0]}`" />
                </div>
                <div class="ml-6 flex flex-col flex-1 justify-between text-sm">
                  <div>
                    <div class="font-semibold text-slate-900 sm:flex sm:justify-between">
                      <h4>{{ item.product.name }}</h4>
                      <p class="mt-2 sm:mt-0">${{ item.product.price }}</p>
                    </div>
                    <div class="text-sm mt-6 text-slate-700 sm:flex">
                      Quantity &nbsp
                      <p class="mt-2 sm:mt-0">{{ item.quantity }}</p>
                    </div>
                  </div>
                  <div class="hidden mt-2 sm:flex">
                    <div class="flex items-center space-x-4 divide-x divide-slate-200 text-sm font-semibold">
                      <div class="flex flex-1 justify-center">
                        <Link :href="`/products/${item.product.id}`" class="text-indigo-500 hover:text-indigo-600 whitespace-nowrap"> View product </Link>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="mt-6 sm:hidden">
                <div class="mt-6 flex items-center space-x-4 divide-x divide-slate-200 border-t border-slate-200 pt-4 text-sm font-semibold">
                  <div class="flex flex-1 justify-center">
                    <Link :href="`/products/${item.product.id}`" class="text-indigo-500 hover:text-indigo-600 whitespace-nowrap"> View product </Link>
                  </div>
                </div>
              </div>
            </li>
          </ul>

          <div class="sm:ml-40 sm:pl-6">
            <h3 class="sr-only">Your information</h3>

            <h4 class="sr-only">Addresses</h4>
            <dl class="grid grid-cols-2 gap-x-6 py-10 text-sm">
              <div>
                <dt class="font-semibold text-slate-900">Shipping address</dt>
                <dd class="mt-2 text-slate-700">
                  <address class="not-italic">
                    Customer name:<br />

                    Address:<br />

                    City:<br />

                    State:<br />

                    Zip code:<br />

                    Telephone:<br />
                  </address>
                </dd>
              </div>
              <div>
                <dt class="font-semibold text-slate-900">Customer details</dt>
                <dd class="mt-2 text-slate-700">
                  <address class="not-italic">
                    {{ user.customer.name }}<br />

                    {{ user.address }}<br />

                    {{ user.city }}<br />

                    {{ user.state }}<br />

                    {{ user.zip_code }}<br />

                    {{ user.phone }}<br />
                  </address>
                </dd>
              </div>
            </dl>

            <h3 class="sr-only">Summary</h3>

            <dl class="space-y-6 border-t border-slate-200 pt-10 text-sm">
              <div class="flex justify-between">
                <dt class="font-semibold text-slate-900">Subtotal</dt>
                <dd class="text-slate-700">${{ order.total_price }}</dd>
              </div>
              <div class="flex justify-between">
                <dt class="font-semibold text-slate-900">Shipping</dt>
                <dd class="text-slate-700">${{ order.shipping_price }}</dd>
              </div>
              <div class="flex justify-between">
                <dt class="font-semibold text-slate-900">Total</dt>
                <dd class="text-slate-900">${{ payment.amount }}</dd>
              </div>
            </dl>
          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link } from '@inertiajs/vue3'

defineProps({ order: Object, orderDate: Array, orderItems: Array, user: Object, payment: Object })
</script>
