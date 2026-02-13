<template>
  <Head title="Product Details" />

  <GuestLayout>
    <main class="mx-auto max-w-2xl bg-white py-16 sm:py-24 sm:px-6 lg:max-w-7xl lg:px-8">
      <div class="relative lg:grid lg:grid-cols-2 lg:items-start lg:gap-x-8">
        <!-- Image gallery -->
        <div x-data="{ showNavigator: false }" class="lg:sticky top-10 flex flex-col-reverse">
          <!-- Image selector -->
          <div class="mx-auto mt-[1.4rem] w-full sm:block">
            <div class="flex lg:gap-6 md:gap-6 gap-2 justify-center snap-mandatory snap-x">
              <button v-for="image in images" :key="image.id" v-on:click="activeImage = image" class="relative flex flex-shrink-0 items-center justify-center snap-center w-20 h-20 rounded-md" :class="{ 'border-2 border-indigo-500': activeImage === image, 'border border-slate-200 hover:border-indigo-300': activeImage !== image }">
                <img :src="`/${image}`" :alt="product.name" class="w-16 h-16 object-contain rounded-md" />
              </button>
            </div>
          </div>

          <!-- Image preview -->
          <div x-on:mouseenter="showNavigator = true" x-on:mouseleave="showNavigator = false" class="relative group">
            <div x-ref="previews" class="flex flex-1 overflow-x-auto scroll-smooth scroll-no-bar snap-mandatory snap-x sm:border sm:border-slate-200 sm:rounded-lg">
              <div class="snap-center flex-shrink-0 w-full h-full object-contain object-center">
                <img loading="lazy" :src="`/${activeImage}`" :alt="product.name" class="ml-[22%] aspect-square w-[60%] object-contain object-center" />
              </div>
            </div>

            <!-- Navigation buttons -->
            <button v-on:click="prev" x-cloak x-show="showNavigator" x-transition:enter="transition ease-in-out duration-300 transform" x-transition:enter-start="opacity-0 -translate-x-full" x-transition:enter-end="opacity-100 translate-x-0" x-transition:leave="transition ease-in-out duration-300 transform" x-transition:leave-start="opacity-100 translate-x-0" x-transition:leave-end="opacity-0 -translate-x-full" class="absolute top-1/2 left-10 items-center rounded-full border border-transparent bg-slate-400 p-2 text-white shadow-sm hover:enabled:bg-slate-500 focus:outline-none disabled:opacity-25">
              <span class="sr-only">Previous</span>
              <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M12.79 5.23a.75.75 0 01-.02 1.06L8.832 10l3.938 3.71a.75.75 0 11-1.04 1.08l-4.5-4.25a.75.75 0 010-1.08l4.5-4.25a.75.75 0 011.06.02z" clip-rule="evenodd" />
              </svg>
            </button>
            <button v-on:click="next" x-show="showNavigator" x-transition:enter="transition ease-in-out duration-300 transform" x-transition:enter-start="opacity-0 translate-x-full" x-transition:enter-end="opacity-100 translate-x-0" x-transition:leave="transition ease-in-out duration-300 transform" x-transition:leave-start="opacity-100 translate-x-0" x-transition:leave-end="opacity-0 translate-x-full" class="absolute top-1/2 right-10 inline-flex items-center rounded-full border border-transparent bg-slate-400 p-2 text-white shadow-sm hover:bg-slate-500 focus:outline-none">
              <span class="sr-only">Next</span>
              <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd" />
              </svg>
            </button>
          </div>
        </div>

        <!-- Product info -->
        <div class="mt-10 px-4 sm:mt-16 sm:px-0 lg:mt-0">
          <!-- Title -->
          <h1 class="text-3xl font-bold tracking-tight text-slate-900">{{ product.name }}</h1>

          <!-- Price -->
          <div class="mt-3">
            <h2 class="sr-only">Product information</h2>
            <p class="text-3xl tracking-tight text-slate-900">${{ product.price }}</p>
          </div>

          <!-- Reviews -->
          <div x-data class="mt-3">
            <h3 class="sr-only">Reviews</h3>
            <div class="flex items-center">
              <span v-if="reviews.length > 1 || reviews.length === 0" class="ml-3 text-sm font-medium cursor-default text-indigo-600 hover:text-indigo-500">{{ reviews.length }} reviews</span>
              <span v-else class="ml-3 text-sm font-medium cursor-default text-indigo-600 hover:text-indigo-500">{{ reviews.length }} review</span>
            </div>
          </div>

          <!-- Excerpt -->
          <div class="mt-6">
            <h3 class="sr-only">Excerpt</h3>
            <div class="prose prose-sm ml-1 space-y-6 text-base text-slate-700">
              <span v-html="product.excerpt"></span>
            </div>
          </div>

          <!-- Adding to cart -->
          <div class="flex text-gray-500 mt-8 space-x-4 items-center">
            <button v-on:click="increase()" class="bg-indigo-500 hover:bg-indigo-600 rounded-full p-2">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4 text-white">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
              </svg>
            </button>

            <input id="qty" v-model="quantity" :min="1" class="h-8 w-11 rounded-md border-indigo-300 text-gray-800" disabled />

            <button v-on:click="decrease()" class="bg-indigo-500 hover:bg-indigo-600 rounded-full p-2">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4 text-white">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14" />
              </svg>
            </button>
            <button v-on:click="addToCart(product)" class="flex w-full items-center justify-center rounded-md border border-transparent bg-indigo-600 px-8 py-3 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none">Add to cart</button>
          </div>

          <!-- Specifications -->
          <section aria-labelledby="specifications-heading" class="mt-12">
            <h2 id="specifications-heading" class="sr-only">Product specifications</h2>

            <div class="divide-y divide-slate-200 border-t">
              <div v-for="specs in specifications" :key="specs.id" x-data="{ expanded: false }">
                <h3>
                  <Disclosure x-on:click="expanded = !expanded" as="div" class="py-6" v-slot="{ open }">
                    <h3 class="-my-3 flow-root">
                      <DisclosureButton class="flex w-full items-center justify-between bg-white py-3 text-sm text-gray-400 hover:text-gray-500">
                        <span class="text-gray-600" :class="{ 'text-indigo-500 text-sm font-medium': open }"> {{ specs.name }} </span>
                        <span class="ml-6 flex items-center">
                          <PlusIcon v-if="!open" class="size-5" aria-hidden="true" />
                          <MinusIcon v-else class="size-5" aria-hidden="true" />
                        </span>
                      </DisclosureButton>
                    </h3>
                  </Disclosure>
                </h3>
                <div x-cloak x-collapse x-show="expanded">
                  <div class="prose prose-sm pb-3 -mt-5">
                    <span v-html="specs.description"></span>
                  </div>
                </div>
              </div>
            </div>
          </section>
        </div>
      </div>

      <!-- Product description -->
      <div class="px-4 mt-10 sm:px-0 lg:max-w-none">
        <div>
          <TabNav :tabs="tabs" :selected="selected" v-on:selected="setSelected" />
          <!-- Product  description -->
          <Tab :isSelected="selected === tabs[0]">
            <div class="pt-6">
              <div class="prose prose-sm prose-slate text-sm max-w-none text-slate-700 space-y-4">
                <div v-html="product.description"></div>
              </div>
            </div>
          </Tab>

          <!-- Customer rerviews -->
          <Tab :isSelected="selected === tabs[1]">
            <div class="-mb-10">
              <div v-if="reviews.length > 0">
                <div v-for="(review, index) in reviews" :key="review.id" class="flex space-x-4 text-sm text-slate-500 border-b">
                  <div class="flex-none py-10">
                    <img src="" :alt="review.user.name" class="h-10 w-10 rounded-full bg-slate-100" />
                  </div>
                  <div class="flex-1 py-10">
                    <h3 class="font-medium text-slate-900">{{ review.user.name }}</h3>
                    <p>{{ review_date[index].created_at }}</p>
                    <div class="mt-4">
                      <div class="flex items-center">
                        <svg v-for="rate in review.rate_number" :key="rate.id" class="h-5 w-5 flex-shrink-0 text-orange-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                          <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" />
                        </svg>
                      </div>
                    </div>
                    <p class="text-indigo-700">{{ review.rate_number }} out of 5 stars</p>
                    <h3 class="mt-4 font-medium text-slate-900">{{ review.title }}</h3>
                    <div class="prose prose-sm prose-slate mt-1 max-w-none">{{ review.body }}</div>
                  </div>
                </div>
              </div>
              <div v-else>
                <p class="mt-6 text-gray-700 text-sm">There are currently no reviews for this product at the moment.</p>
              </div>
            </div>
          </Tab>
        </div>
      </div>
    </main>
  </GuestLayout>
</template>

<script setup>
import Tab from '@/Components/Tab.vue'
import TabNav from '@/Components/TabNav.vue'
import GuestLayout from '@/Layouts/GuestLayout.vue'
import { Disclosure, DisclosureButton } from '@headlessui/vue'
import { MinusIcon, PlusIcon } from '@heroicons/vue/24/outline'
import { Head, router, usePage } from '@inertiajs/vue3'
import { ref } from 'vue'
import { toast } from 'vue3-toastify'

const data = defineProps({ product: Object, reviews: Array, review_date: Array, specifications: Array, details: Array })

const tabs = ref(['Product Description', 'Customer Reviews'])

const selected = ref(tabs.value[0])

const setSelected = (tab) => {
  selected.value = tab
}

const quantity = ref(1)

const imagesArray = ref([data.product.images])

const images = imagesArray.value[0]

const activeImage = ref(images[0])

const increase = () => {
  if (quantity.value > 9) {
    return
  }
  quantity.value++
}

const decrease = () => {
  if (quantity.value < 2) {
    return
  }
  quantity.value--
}

const prev = () => {
  let index = images.indexOf(activeImage.value)
  if (index === 0) {
    index = images.length
  }
  activeImage.value = images[index - 1]
}

const next = () => {
  let index = images.indexOf(activeImage.value)
  if (index === images.length - 1) {
    index = -1
  }
  activeImage.value = images[index + 1]
}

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
