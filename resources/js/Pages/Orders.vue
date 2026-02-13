<template>
  <Head title="Orders" />

  <AuthenticatedLayout>
    <main class="bg-white pb-24 sm:pb-32 lg:pb-32 space-y-8">
      <div class="py-16 sm:py-24">
        <div class="mx-auto max-w-7xl -mb-8 lg:-mb-16 sm:-mb-16 sm:px-2 lg:px-8">
          <div class="mx-auto max-w-2xl px-4 lg:max-w-4xl lg:px-0">
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Order history</h1>
            <p class="mt-2 text-sm text-slate-500">Check the status of recent orders, manage returns, and discover similar products.</p>
          </div>
        </div>
      </div>

      <h2 class="sr-only">Recent orders</h2>
      <div class="mx-auto max-w-7xl sm:px-2 lg:px-8" x-data="{ showModal: false}">
        <div class="mx-auto max-w-2xl space-y-8 sm:px-4 lg:max-w-4xl lg:px-0">
          <div v-for="order in orders" :key="order.id" class="border-t border-b border-slate-200 bg-white shadow-sm sm:rounded-lg sm:border">
            <h2 class="sr-only">
              Order placed on
              <time>{{ order.created_at }}</time>
            </h2>

            <div class="flex items-center border-b border-slate-200 bg-gray-100 p-4 sm:grid sm:grid-cols-4 sm:gap-x-6 sm:p-6">
              <dl class="grid flex-1 grid-cols-2 gap-x-6 text-sm sm:col-span-3 sm:grid-cols-3 lg:col-span-2">
                <div>
                  <dt class="font-semibold text-slate-900">Order number</dt>
                  <dd class="mt-1 text-slate-500">#{{ order.id }}</dd>
                </div>
                <div class="hidden sm:block">
                  <dt class="font-semibold text-slate-900">Date placed</dt>
                  <dd class="mt-1 text-slate-500">
                    <time>{{ order.created_at }}</time>
                  </dd>
                </div>
                <div>
                  <dt class="font-semibold text-slate-900">Total amount</dt>
                  <dd class="mt-1 font-semibold text-slate-900">${{ order.total_price }}</dd>
                </div>
              </dl>

              <div class="relative flex justify-end lg:hidden">
                <div class="relative" x-data="{ open: false }" x-on:click.outside="open = false" x-on:close.stop="open = false">
                  <div x-on:click="open = !open">
                    <button type="button" class="-m-2 flex items-center p-2 text-slate-400 hover:text-slate-500" id="menu-0-button" aria-expanded="false" aria-haspopup="true">
                      <span class="sr-only">Options for order {{ order.id }}</span>
                      <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.75a.75.75 0 110-1.5.75.75 0 010 1.5zM12 12.75a.75.75 0 110-1.5.75.75 0 010 1.5zM12 18.75a.75.75 0 110-1.5.75.75 0 010 1.5z" />
                      </svg>
                    </button>
                  </div>

                  <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95" class="absolute z-50 my-2 w-48 rounded-md shadow-lg origin-top-right right-0 top-full" style="display: none" x-on:click="open = false">
                    <div class="rounded-md ring-1 ring-slate-900/10 py-1 bg-white">
                      <Link class="block px-4 py-2 text-sm leading-5 text-slate-700 hover:bg-slate-100 focus:outline-none focus:bg-slate-100" :href="`/orders/${order.id}`"> View </Link>
                    </div>
                  </div>
                </div>
              </div>

              <div class="hidden lg:col-span-2 lg:flex lg:items-center lg:justify-end lg:space-x-4">
                <Link :href="`/orders/${order.id}`" class="text-indigo-500 bg-white text-sm font-semibold border border-gray-300 rounded-md py-2 px-4 hover:bg-indigo-400 hover:text-white">
                  <span>View Order</span>
                  <span class="sr-only">{{ order.id }}</span>
                </Link>
              </div>
            </div>

            <!-- Products -->
            <h3 class="sr-only">Items</h3>
            <ul v-for="orderItem in orderItems" :key="orderItem.id" role="list" class="divide-y divide-slate-200">
              <li v-if="orderItem.order.id === order.id" class="p-4 sm:p-6">
                <div class="flex items-center sm:items-stretch">
                  <div class="h-20 w-20 flex-shrink-0 overflow-hidden rounded-lg border border-slate-200 bg-slate-200 sm:h-40 sm:w-40">
                    <img :src="`/${orderItem.product.images[0]}`" :alt="orderItem.product.name" class="h-full w-full bg-white object-contain" /> 
                  </div>
                  <div class="ml-6 flex flex-col flex-1 justify-between text-sm">
                    <div>
                      <div class="font-semibold text-slate-900 sm:flex sm:justify-between">
                        <h4>{{ orderItem.product.name }}</h4>
                        <p class="mt-2 sm:mt-0">${{ orderItem.product.price }}</p>
                      </div>
                      <div class="prose prose-sm ml-1 space-y-6 text-base text-slate-700">
                        <p class="hidden text-slate-500 sm:mt-2 sm:block" v-html="orderItem.product.excerpt"></p>
                      </div>
                    </div>
                    <div class="hidden mt-2 sm:flex">
                      <div class="flex items-center space-x-4 divide-x divide-slate-200 text-sm font-semibold">
                        <div class="flex flex-1 justify-center">
                          <Link :href="`/products/${orderItem.product.id}`" class="text-indigo-500 hover:text-indigo-600 whitespace-nowrap"> View product </Link>
                        </div>
                        <div v-if="reviews.some((review) => review.product_id === orderItem.product.id)" class="flex flex-1 justify-center pl-4">
                          <button v-on:click="editReview(orderItem.product.id)" x-on:click="showModal=!showModal" class="text-indigo-500 hover:text-indigo-600 whitespace-nowrap">Edit your review</button>
                        </div>
                        <div v-else class="flex flex-1 justify-center pl-4">
                          <button v-on:click="writeReviewID(orderItem.product.id)" x-on:click="showModal=!showModal" class="text-indigo-500 hover:text-indigo-600 whitespace-nowrap">Write a review</button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="mt-6 sm:hidden">
                  <div class="mt-6 flex items-center space-x-4 divide-x divide-slate-200 border-t border-slate-200 pt-4 text-sm font-semibold">
                    <div class="flex flex-1 justify-center">
                      <Link :href="`/products/${orderItem.product.id}`" class="text-indigo-500 hover:text-indigo-600 whitespace-nowrap"> View product </Link>
                    </div>
                    <div v-if="reviews.some((review) => review.product_id === orderItem.product.id)" class="flex flex-1 justify-center pl-4">
                      <button v-on:click="editReview(orderItem.product.id)" x-on:click="showModal=!showModal" class="text-indigo-500 hover:text-indigo-600 whitespace-nowrap">Edit your review</button>
                    </div>
                    <div v-else class="flex flex-1 justify-center pl-4">
                      <button v-on:click="writeReviewID(orderItem.product.id)" x-on:click="showModal=!showModal" class="text-indigo-500 hover:text-indigo-600 whitespace-nowrap">Write a review</button>
                    </div>
                  </div>
                </div>
              </li>
            </ul>
          </div>
        </div>

        <!-- Review modal form -->
        <form>
          <div x-cloak x-show="showModal" class="relative z-50" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div x-show="showModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-slate-900/50 backdrop-blur"></div>

            <div class="fixed inset-0 z-50 overflow-y-auto">
              <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div x-show="showModal" x-trap.noreturn.noscroll="showModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-on:keydown.escape.window="showModal = false" class="relative transform overflow-hidden rounded-lg bg-white p-4 text-left shadow-xl transition-all w-full sm:my-8 sm:max-w-lg sm:px-6">
                  <div class="flex gap-20 items-center">
                    <h3 class="font-display font-semibold text-lg text-slate-900 leading-6" id="modal-title">Write a review</h3>
                  </div>
                  <div class="mt-4">
                    <div class="text-sm text-slate-500">
                      <div class="space-y-6">
                        <div>
                          <label class="block font-semibold text-sm text-slate-700" for="review.rating"> Rating </label>
                          <select class="rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 block w-full mt-1 sm:text-sm" v-model="form.rating" id="rating">
                            <option value="">Select a rating</option>
                            <option :value="1">1</option>
                            <option :value="2">2</option>
                            <option :value="3">3</option>
                            <option :value="4">4</option>
                            <option :value="5">5</option>
                          </select>
                          <p v-if="errors.rating" class="text-sm mt-2 text-red-600">{{ errors.rating }}</p>
                        </div>
                        <div>
                          <label class="block font-semibold text-sm text-slate-700" for="review.title"> Review title </label>
                          <input class="appearance-none border border-slate-300 rounded-md shadow-sm checked:bg-indigo-500 checked:text-indigo-500 disabled:bg-slate-100 disabled:opacity-50 disabled:cursor-not-allowed focus:border-indigo-500 focus:ring-indigo-500 block w-full mt-1 sm:text-sm" v-model="form.title" id="title" type="text" />
                          <p v-if="errors.title" class="text-sm mt-2 text-red-600">{{ errors.title }}</p>
                        </div>
                        <div>
                          <label class="block font-semibold text-sm text-slate-700" for="review.content"> Share your thoughts </label>
                          <textarea class="appearance-none border border-slate-300 rounded-md shadow-sm disabled:bg-slate-100 disabled:opacity-50 disabled:cursor-not-allowed focus:border-indigo-500 focus:ring-indigo-500 block w-full mt-1 sm:text-sm" v-model="form.body" id="comment"> </textarea>
                          <p v-if="errors.body" class="text-sm mt-2 text-red-600">{{ errors.body }}</p>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="mt-5 sm:mt-4 sm:flex gap-2 sm:flex-row-reverse">
                    <button v-if="reviews.length > 0 && reviews.some((review) => review.product_id === productID)" v-on:click.prevent="updateReview" :class="{ 'opacity-25': form.processing }" :disabled="form.processing" class="bg-indigo-500 hover:bg-indigo-700 text-white text-sm rounded-md py-2 px-4 w-full sm:ml-3 sm:w-auto">Update</button>

                    <button v-else v-on:click.prevent="saveReview" :class="{ 'opacity-25': form.processing }" :disabled="form.processing" class="bg-indigo-500 hover:bg-indigo-700 text-white text-sm rounded-md py-2 px-4 w-full sm:ml-3 sm:w-auto">Save</button>

                    <button x-on:click="showModal = false" v-on:click="cancelReview" type="button" class="mt-3 text-indigo-500 hover:text-indigo-700 text-sm font-semibold w-full sm:mt-0 sm:w-auto">Cancel</button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </form>
      </div>
    </main>
  </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3'
import { ref } from 'vue'

const props = defineProps({ orders: Array, orderItems: Array, errors: Object, reviews: Array })

const productID = ref(0)

const form = useForm({ rating: '', title: '', body: '' })

const writeReviewID = (id) => {
  productID.value = id
}

const saveReview = () => {
  router.visit(route('review.post'), {
    method: 'post',
    data: {
      customer_id: usePage().props.auth.user.id,
      product_id: productID.value,

      rating: form.rating,
      title: form.title,
      body: form.body,
    },
    preserveScroll: true,
    preserveState: (page) => Object.keys(page.props.errors).length > 0,
  })
}

const editReview = (id) => {
  productID.value = id

  props.reviews.some((review) => {
    if (review.product_id === id) {
      let edit = useForm({ rating: review.rate_number, title: review.title, body: review.body })
      form.rating = edit.rating
      form.title = edit.title
      form.body = edit.body
    }
  })
}

const updateReview = () => {
  router.visit(route('review.update'), {
    method: 'put',
    data: {
      customer_id: usePage().props.auth.user.id,
      product_id: productID.value,

      rating: form.rating,
      title: form.title,
      body: form.body,
    },
    preserveScroll: true,
    preserveState: (page) => Object.keys(page.props.errors).length > 0,
  })
}

const cancelReview = () => {
  form.reset()
  props.errors.rating = ''
  props.errors.title = ''
  props.errors.body = ''
}
</script>
