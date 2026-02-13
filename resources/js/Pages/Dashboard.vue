<template>
  <Head title="Dashboard" />

  <AuthenticatedLayout>
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">Dashboard</h2>
    </template>

    <main class="bg-white">
      <!-- Banner -->
      <div x-data="{ current: 0 }" class="relative overflow-auto">
        <ul x-ref="slider" class="flex flex-1 scroll-smooth scroll-no-bar snap-mandatory snap-x overflow-x-auto overflow-y-hidden">
          <li x-intersect.threshold.90="$nextTick(() => current = 0)" class="snap-center shrink-0 w-full">
            <div class="relative bg-slate-900">
              <div aria-hidden="true" class="absolute inset-0">
                <img class="h-full w-full object-cover object-center" src="/images/banners/tv-banner.jpg" width="1920" height="1080" />
              </div>
              <div class="relative px-6 py-32 bg-slate-900 bg-opacity-50 sm:px-12 sm:py-40 lg:px-16">
                <div class="relative mx-auto flex max-w-3xl flex-col items-center text-center">
                  <h2 class="text-3xl font-bold tracking-tight text-white sm:text-4xl">Introducing brand new OLED TVs</h2>
                  <p class="mt-3 text-xl text-white line-clamp-2">Discover all the masterpieces, selected by NextGn</p>
                  <Link :href="route('products')" class="mt-8 block w-full rounded-md border border-transparent bg-white px-8 py-3 text-base font-medium text-slate-900 hover:bg-slate-100 sm:w-auto"> Shop Latest Products </Link>
                </div>
              </div>
            </div>
          </li>
          <li x-intersect.threshold.90="$nextTick(() => current = 1)" class="snap-center shrink-0 w-full">
            <div class="relative bg-slate-900">
              <div aria-hidden="true" class="absolute inset-0">
                <img class="h-full w-full object-cover object-center" src="/images/banners/speakers-banner.jpg" width="1920" height="1080" />
              </div>
              <div class="relative px-6 py-32 bg-slate-900 bg-opacity-50 sm:px-12 sm:py-40 lg:px-16">
                <div class="relative mx-auto flex max-w-3xl flex-col items-center text-center">
                  <h2 class="text-3xl font-bold tracking-tight text-white sm:text-4xl">New JBL Portable Speakers</h2>
                  <p class="mt-3 text-xl text-white line-clamp-2">Discover the brand new speakers, by JBL</p>
                  <Link :href="route('products')" class="mt-8 block w-full rounded-md border border-transparent bg-white px-8 py-3 text-base font-medium text-slate-900 hover:bg-slate-100 sm:w-auto"> Shop Latest Products </Link>
                </div>
              </div>
            </div>
          </li>
        </ul>
        <div class="absolute bottom-10 inset-x-0 flex justify-center space-x-3">
          <button v-on:click="prev" x-on:click="$refs.slider.scrollTo({ left: $refs.slider.offsetWidth * 0, behavior: 'smooth' })">
            <span class="sr-only"> Slide 1 </span>
            <span class="block h-2 w-2 rounded-full ring-2 ring-white ring-opacity-50 hover:ring-opacity-100" :class="{ 'bg-white ring-opacity-100': current === 0 }"></span>
          </button>
          <button v-on:click="next" x-on:click="$refs.slider.scrollTo({ left: $refs.slider.offsetWidth * 1, behavior: 'smooth' })">
            <span class="sr-only"> Slide 2 </span>
            <span class="block h-2 w-2 rounded-full ring-2 ring-white ring-opacity-50 hover:ring-opacity-100" :class="{ 'bg-white ring-opacity-100': current === 1 }"></span>
          </button>
        </div>
      </div>

      <!-- Mini images -->
      <div class="bg-slate-100">
        <h2 class="sr-only">Our perks</h2>
        <div class="mx-auto max-w-7xl divide-y divide-slate-200 lg:flex lg:divide-x lg:divide-y-0 lg:py-8">
          <div class="py-8 lg:w-1/3 lg:flex-none lg:py-0">
            <div class="mx-auto flex max-w-xs items-center px-4 lg:max-w-none lg:px-8">
              <img src="/images/services/service_1.webp" alt="10-year all-inclusive warranty" class="mr-4 h-12 w-12 flex-shrink-0" />
              <div class="flex flex-auto flex-col-reverse">
                <h3 class="font-medium text-slate-900">10-year all-inclusive warranty</h3>
                <p class="text-sm text-slate-500">We’ll replace it with a new one</p>
              </div>
            </div>
          </div>
          <div class="py-8 lg:w-1/3 lg:flex-none lg:py-0">
            <div class="mx-auto flex max-w-xs items-center px-4 lg:max-w-none lg:px-8">
              <img src="/images/services/service_2.webp" alt="Free shipping on returns" class="mr-4 h-12 w-12 flex-shrink-0" />
              <div class="flex flex-auto flex-col-reverse">
                <h3 class="font-medium text-slate-900">Free shipping on returns</h3>
                <p class="text-sm text-slate-500">Send it back for free</p>
              </div>
            </div>
          </div>
          <div class="py-8 lg:w-1/3 lg:flex-none lg:py-0">
            <div class="mx-auto flex max-w-xs items-center px-4 lg:max-w-none lg:px-8">
              <img src="/images/services/service_3.webp" alt="Free, contactless delivery" class="mr-4 h-12 w-12 flex-shrink-0" />
              <div class="flex flex-auto flex-col-reverse">
                <h3 class="font-medium text-slate-900">Free, contactless delivery</h3>
                <p class="text-sm text-slate-500">The shipping is on us</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Collections -->
      <section class="bg-white px-4 pt-24 space-y-5 sm:px-6 sm:pt-32 xl:mx-auto xl:max-w-7xl lg:px-8">
        <div class="sm:flex sm:items-center sm:justify-between">
          <h2 class="text-2xl font-bold tracking-tight text-slate-900">Our categories</h2>
          <Link :href="route('categories')" class="hidden text-sm font-semibold text-indigo-700 hover:text-indigo-600 sm:block">
            Browse all categories
            <span aria-hidden="true"> &rarr;</span>
          </Link>
        </div>

        <div class="mt-5 flow-root">
          <div class="-my-2">
            <div class="relative box-content h-64 overflow-x-auto py-2 xl:overflow-visible">
              <div class="min-w-screen-xl absolute flex space-x-8 px-4 sm:px-6 lg:px-8 xl:relative xl:grid xl:grid-cols-5 xl:gap-8 xl:space-x-0 xl:px-0">
                <Link :href="`/categories/${category.id}`" v-for="category in categories.slice(0, 5)" :key="category.id" class="group relative flex h-64 w-56 flex-col overflow-hidden rounded-lg p-6 xl:w-auto">
                  <span aria-hidden="true" class="absolute inset-0">
                    <img :src="`/${category.image}`" :alt="category.name" class="h-full w-full object-cover object-center transition duration-500 group-hover:scale-125" />
                  </span>
                  <span aria-hidden="true" class="absolute inset-x-0 bottom-0 h-2/3 bg-gradient-to-t from-slate-800 opacity-50"></span>
                  <span class="relative mt-auto text-center text-xl font-bold text-white"> {{ category.name }} </span>
                </Link>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Blog news -->
      <section class="bg-white px-4 pt-24 space-y-5 sm:px-6 sm:pt-32 xl:mx-auto xl:max-w-7xl lg:px-8 pb-24 sm:pb-32">
        <div class="sm:flex sm:items-center sm:justify-between">
          <h2 class="text-2xl font-bold tracking-tight text-slate-900">Latest news</h2>
          <Link :href="route('blogs')" class="hidden text-sm font-semibold text-indigo-700 hover:text-indigo-600 sm:block">
            Read all news
            <span aria-hidden="true"> &rarr;</span>
          </Link>
        </div>

        <div class="mx-auto mt-5 grid max-w-2xl grid-cols-1 gap-x-8 gap-y-20 md:mx-0 md:max-w-none lg:grid-cols-3">
          <article v-for="blog in blogs.slice(0, 3)" :key="blog.id" class="relative group overflow-hidden transition transform ease-in hover:-translate-y-1">
            <img :alt="blog.title" class="aspect-[16/9] w-full border object-contain rounded-lg sm:aspect-[2/1] lg:aspect-[3/2]" :src="`/${blog.images[0]}`" width="2400" height="1260" />

            <div class="bg-white pt-4 sm:pt-6">
              <time datetime="2023-05-28" class="text-xs text-slate-500"> {{ blog_date[0].created_at }} </time>
              <Link :href="`/blogs/${blog.id}`">
                <h3 class="mt-3 text-lg font-semibold leading-6 text-slate-900 line-clamp-2">
                  <span class="absolute inset-0"></span>
                  {{ blog.title }}
                </h3>
              </Link>
              <div class="mt-5 prose prose-sm prose-slate line-clamp-3">
                <p>{{ blog.content }}</p>
              </div>
              <p class="mt-5 flex items-center text-sm font-medium">
                <span> Read more </span>
                <svg class="mt-0.5 ml-2 -mr-1 stroke-indigo-900 stroke-2" fill="none" width="10" height="10" viewBox="0 0 10 10" aria-hidden="true">
                  <path class="opacity-0 transition group-hover:opacity-100" d="M0 5h7"></path>
                  <path class="transition group-hover:translate-x-[3px]" d="M1 1l4 4-4 4"></path>
                </svg>
              </p>
            </div>
          </article>
        </div>
      </section>
    </main>
  </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link } from '@inertiajs/vue3'
import { ref } from 'vue'

defineProps({ products: Object, blogs: Array, blog_date: Array, categories: Array })

const current = ref(0)

const prev = () => {
  current.value = 0
}

const next = () => {
  current.value = 1
}
</script>
