<template>
  <Head title="Home" />

  <GuestLayout>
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

      <!-- Xiaomi Smart phones products -->
      <!-- <section class="bg-white px-4 pt-24 space-y-5 sm:px-6 sm:pt-32 xl:mx-auto xl:max-w-7xl lg:px-8">
        <div class="sm:flex sm:items-center sm:justify-between">
          <h2 class="text-2xl font-bold tracking-tight text-slate-900">Xiaomi Smartphones</h2>
          <a href="/collections/smartphones" class="hidden text-sm font-semibold text-indigo-700 hover:text-indigo-600 sm:block">
            View all smartphones
            <span aria-hidden="true"> &rarr;</span>
          </a>
        </div>
        <img src="/images/xiaomi/xiaomi.webp" alt="Xiaomi Smartphones" class="w-full h-auto object-cover object-center rounded-lg" />

        <div class="mt-5 relative">
          <div class="-mx-px grid grid-cols-1 sm:mx-0 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            <div class="group relative rounded-lg p-4 ring-1 ring-slate-200 sm:p-6 hover:ring-1 hover:ring-indigo-300 hover:shadow-lg hover:shadow-indigo-300/50 transition">
              <div class="aspect-h-1 aspect-w-1 overflow-hidden rounded-lg group-hover:opacity-75">
                <img alt="Xiaomi 11 Lite" class="h-full w-full object-cover object-center" src="/images/xiaomi/xiaomi-11-lite-bublegum-blue.jpg" width="600" height="600" />
              </div>
              <div class="pb-4 pt-10 text-center">
                <h3 class="text-sm font-medium text-slate-900 line-clamp-2">
                  <a href="https://cartify.novabolt.dev/products/xiaomi-11-lite">
                    <span aria-hidden="true" class="absolute inset-0"></span>
                    Xiaomi 11 Lite
                  </a>
                </h3>
                <div class="mt-3 flex flex-col items-center">
                  <p class="sr-only">1 out of 5 stars</p>
                  <div class="flex items-center">
                    <svg class="h-5 w-5 flex-shrink-0 text-indigo-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                      <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" />
                    </svg>
                    <svg class="h-5 w-5 flex-shrink-0 text-indigo-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                      <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" />
                    </svg>
                    <svg class="h-5 w-5 flex-shrink-0 text-indigo-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                      <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" />
                    </svg>
                    <svg class="h-5 w-5 flex-shrink-0 text-indigo-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                      <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" />
                    </svg>
                    <svg class="h-5 w-5 flex-shrink-0 text-slate-300" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                      <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" />
                    </svg>
                  </div>
                  <p class="mt-1 text-sm text-slate-500">2 reviews</p>
                </div>
                <p class="mt-4 text-base font-medium text-slate-900">$399.00</p>
              </div>
            </div>
            <div class="group relative rounded-lg p-4 ring-1 ring-slate-200 sm:p-6 hover:ring-1 hover:ring-indigo-300 hover:shadow-lg hover:shadow-indigo-300/50 transition">
              <div class="aspect-h-1 aspect-w-1 overflow-hidden rounded-lg group-hover:opacity-75">
                <img alt="Xiaomi 11T" class="h-full w-full object-cover object-center" src="/images/xiaomi/xiaomi-11t-celestial-blue.jpg" width="600" height="600" />
              </div>
              <div class="pb-4 pt-10 text-center">
                <h3 class="text-sm font-medium text-slate-900 line-clamp-2">
                  <a href="https://cartify.novabolt.dev/products/xiaomi-11t">
                    <span aria-hidden="true" class="absolute inset-0"></span>
                    Xiaomi 11T
                  </a>
                </h3>
                <div class="mt-3 flex flex-col items-center">
                  <p class="sr-only">1 out of 5 stars</p>
                  <div class="flex items-center">
                    <svg class="h-5 w-5 flex-shrink-0 text-indigo-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                      <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" />
                    </svg>
                    <svg class="h-5 w-5 flex-shrink-0 text-indigo-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                      <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" />
                    </svg>
                    <svg class="h-5 w-5 flex-shrink-0 text-indigo-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                      <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" />
                    </svg>
                    <svg class="h-5 w-5 flex-shrink-0 text-indigo-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                      <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" />
                    </svg>
                    <svg class="h-5 w-5 flex-shrink-0 text-slate-300" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                      <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" />
                    </svg>
                  </div>
                  <p class="mt-1 text-sm text-slate-500">4 reviews</p>
                </div>
                <p class="mt-4 text-base font-medium text-slate-900">$459.00</p>
              </div>
            </div>
            <div class="group relative rounded-lg p-4 ring-1 ring-slate-200 sm:p-6 hover:ring-1 hover:ring-indigo-300 hover:shadow-lg hover:shadow-indigo-300/50 transition">
              <div class="aspect-h-1 aspect-w-1 overflow-hidden rounded-lg group-hover:opacity-75">
                <img alt="Xiaomi 11T Pro" class="h-full w-full object-cover object-center" src="/images/xiaomi/xiaomi-11t-pro-celestial-blue.jpg" width="600" height="600" />
              </div>
              <div class="pb-4 pt-10 text-center">
                <h3 class="text-sm font-medium text-slate-900 line-clamp-2">
                  <a href="https://cartify.novabolt.dev/products/xiaomi-11t-pro">
                    <span aria-hidden="true" class="absolute inset-0"></span>
                    Xiaomi 11T Pro
                  </a>
                </h3>
                <div class="mt-3 flex flex-col items-center">
                  <p class="sr-only">1 out of 5 stars</p>
                  <div class="flex items-center">
                    <svg class="h-5 w-5 flex-shrink-0 text-indigo-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                      <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" />
                    </svg>
                    <svg class="h-5 w-5 flex-shrink-0 text-indigo-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                      <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" />
                    </svg>
                    <svg class="h-5 w-5 flex-shrink-0 text-indigo-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                      <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" />
                    </svg>
                    <svg class="h-5 w-5 flex-shrink-0 text-indigo-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                      <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" />
                    </svg>
                    <svg class="h-5 w-5 flex-shrink-0 text-slate-300" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                      <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" />
                    </svg>
                  </div>
                  <p class="mt-1 text-sm text-slate-500">11 reviews</p>
                </div>
                <p class="mt-4 text-base font-medium text-slate-900">$549.00</p>
              </div>
            </div>
            <div class="group relative rounded-lg p-4 ring-1 ring-slate-200 sm:p-6 hover:ring-1 hover:ring-indigo-300 hover:shadow-lg hover:shadow-indigo-300/50 transition">
              <div class="aspect-h-1 aspect-w-1 overflow-hidden rounded-lg group-hover:opacity-75">
                <img alt="Xiaomi 12 Lite" class="h-full w-full object-cover object-center" src="/images/xiaomi/xiaomi-12-lite-black.jpg" width="600" height="600" />
              </div>
              <div class="pb-4 pt-10 text-center">
                <h3 class="text-sm font-medium text-slate-900 line-clamp-2">
                  <a href="https://cartify.novabolt.dev/products/xiaomi-12-lite">
                    <span aria-hidden="true" class="absolute inset-0"></span>
                    Xiaomi 12 Lite
                  </a>
                </h3>
                <div class="mt-3 flex flex-col items-center">
                  <p class="sr-only">1 out of 5 stars</p>
                  <div class="flex items-center">
                    <svg class="h-5 w-5 flex-shrink-0 text-indigo-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                      <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" />
                    </svg>
                    <svg class="h-5 w-5 flex-shrink-0 text-indigo-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                      <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" />
                    </svg>
                    <svg class="h-5 w-5 flex-shrink-0 text-indigo-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                      <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" />
                    </svg>
                    <svg class="h-5 w-5 flex-shrink-0 text-indigo-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                      <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" />
                    </svg>
                    <svg class="h-5 w-5 flex-shrink-0 text-slate-300" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                      <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" />
                    </svg>
                  </div>
                  <p class="mt-1 text-sm text-slate-500">4 reviews</p>
                </div>
                <p class="mt-4 text-base font-medium text-slate-900">$399.00</p>
              </div>
            </div>
          </div>
        </div>
      </section> -->

      <!-- OLED Tv products -->
      <!-- <section class="bg-white px-4 pt-24 space-y-5 sm:px-6 sm:pt-32 xl:mx-auto xl:max-w-7xl lg:px-8">
        <div class="sm:flex sm:items-center sm:justify-between">
          <h2 class="text-2xl font-bold tracking-tight text-slate-900">OLED TVs</h2>
          <a href="/collections/all-tvs" class="hidden text-sm font-semibold text-indigo-700 hover:text-indigo-600 sm:block">
            Shop all TVs
            <span aria-hidden="true"> &rarr;</span>
          </a>
        </div>
        <img src="/images/oled/oled.jpg" alt="OLED TVs" class="w-full h-auto object-cover object-center rounded-lg" />

        <div class="mt-5 relative">
          <div class="-mx-px grid grid-cols-1 sm:mx-0 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            <div class="group relative rounded-lg p-4 ring-1 ring-slate-200 sm:p-6 hover:ring-1 hover:ring-indigo-300 hover:shadow-lg hover:shadow-indigo-300/50 transition">
              <div class="aspect-h-1 aspect-w-1 overflow-hidden rounded-lg group-hover:opacity-75">
                <img alt="Sony XBR-65A8F 65-Inch 4K Ultra HD Smart BRAVIA OLED TV" class="h-full w-full object-cover object-center" src="/images/oled/sony-xbr65a8f-65-inch-4k-ultra-hd-smart-bravia-oled-tv.jpg" width="600" height="600" />
              </div>
              <div class="pb-4 pt-10 text-center">
                <h3 class="text-sm font-medium text-slate-900 line-clamp-2">
                  <a href="https://cartify.novabolt.dev/products/sony-xbr65a8f-65-inch-4k-ultra-hd-smart-bravia-oled-tv">
                    <span aria-hidden="true" class="absolute inset-0"></span>
                    Sony XBR-65A8F 65-Inch 4K Ultra HD Smart BRAVIA OLED TV
                  </a>
                </h3>
                <div class="mt-3 flex flex-col items-center">
                  <p class="sr-only">1 out of 5 stars</p>
                  <div class="flex items-center">
                    <svg class="h-5 w-5 flex-shrink-0 text-indigo-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                      <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" />
                    </svg>
                    <svg class="h-5 w-5 flex-shrink-0 text-indigo-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                      <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" />
                    </svg>
                    <svg class="h-5 w-5 flex-shrink-0 text-indigo-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                      <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" />
                    </svg>
                    <svg class="h-5 w-5 flex-shrink-0 text-indigo-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                      <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" />
                    </svg>
                    <svg class="h-5 w-5 flex-shrink-0 text-slate-300" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                      <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" />
                    </svg>
                  </div>
                  <p class="mt-1 text-sm text-slate-500">10 reviews</p>
                </div>
                <p class="mt-4 text-base font-medium text-slate-900">$3,498.00</p>
              </div>
            </div>
            <div class="group relative rounded-lg p-4 ring-1 ring-slate-200 sm:p-6 hover:ring-1 hover:ring-indigo-300 hover:shadow-lg hover:shadow-indigo-300/50 transition">
              <div class="aspect-h-1 aspect-w-1 overflow-hidden rounded-lg group-hover:opacity-75">
                <img alt="Sony XBR-77A1E 77-Inch 4K Ultra HD Smart BRAVIA OLED TV" class="h-full w-full object-cover object-center" src="/images/oled/sony-xbr77a1e-77-inch-4k-ultra-hd-smart-bravia-oled-tv.jpg" width="600" height="600" />
              </div>
              <div class="pb-4 pt-10 text-center">
                <h3 class="text-sm font-medium text-slate-900 line-clamp-2">
                  <a href="https://cartify.novabolt.dev/products/sony-xbr77a1e-77-inch-4k-ultra-hd-smart-bravia-oled-tv">
                    <span aria-hidden="true" class="absolute inset-0"></span>
                    Sony XBR-77A1E 77-Inch 4K Ultra HD Smart BRAVIA OLED TV
                  </a>
                </h3>
                <div class="mt-3 flex flex-col items-center">
                  <p class="sr-only">1 out of 5 stars</p>
                  <div class="flex items-center">
                    <svg class="h-5 w-5 flex-shrink-0 text-indigo-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                      <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" />
                    </svg>
                    <svg class="h-5 w-5 flex-shrink-0 text-indigo-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                      <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" />
                    </svg>
                    <svg class="h-5 w-5 flex-shrink-0 text-indigo-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                      <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" />
                    </svg>
                    <svg class="h-5 w-5 flex-shrink-0 text-indigo-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                      <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" />
                    </svg>
                    <svg class="h-5 w-5 flex-shrink-0 text-slate-300" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                      <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" />
                    </svg>
                  </div>
                  <p class="mt-1 text-sm text-slate-500">3 reviews</p>
                </div>
                <p class="mt-4 text-base font-medium text-slate-900">$7,998.00</p>
              </div>
            </div>
            <div class="group relative rounded-lg p-4 ring-1 ring-slate-200 sm:p-6 hover:ring-1 hover:ring-indigo-300 hover:shadow-lg hover:shadow-indigo-300/50 transition">
              <div class="aspect-h-1 aspect-w-1 overflow-hidden rounded-lg group-hover:opacity-75">
                <img alt="Samsung QN55Q8C Curved 55-Inch 4K Ultra HD Smart QLED TV" class="h-full w-full object-cover object-center" src="/images/oled/samsung-qn55q8c-curved-55-inch-4k-ultra-hd-smart-qled-tv.jpg" width="600" height="600" />
              </div>
              <div class="pb-4 pt-10 text-center">
                <h3 class="text-sm font-medium text-slate-900 line-clamp-2">
                  <a href="https://cartify.novabolt.dev/products/samsung-qn55q8c-curved-55-inch-4k-ultra-hd-smart-qled-tv">
                    <span aria-hidden="true" class="absolute inset-0"></span>
                    Samsung QN55Q8C Curved 55-Inch 4K Ultra HD Smart QLED TV
                  </a>
                </h3>
                <div class="mt-3 flex flex-col items-center">
                  <p class="sr-only">1 out of 5 stars</p>
                  <div class="flex items-center">
                    <svg class="h-5 w-5 flex-shrink-0 text-indigo-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                      <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" />
                    </svg>
                    <svg class="h-5 w-5 flex-shrink-0 text-indigo-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                      <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" />
                    </svg>
                    <svg class="h-5 w-5 flex-shrink-0 text-indigo-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                      <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" />
                    </svg>
                    <svg class="h-5 w-5 flex-shrink-0 text-indigo-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                      <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" />
                    </svg>
                    <svg class="h-5 w-5 flex-shrink-0 text-slate-300" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                      <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" />
                    </svg>
                  </div>
                  <p class="mt-1 text-sm text-slate-500">4 reviews</p>
                </div>
                <p class="mt-4 text-base font-medium text-slate-900">$2,997.99</p>
              </div>
            </div>
            <div class="group relative rounded-lg p-4 ring-1 ring-slate-200 sm:p-6 hover:ring-1 hover:ring-indigo-300 hover:shadow-lg hover:shadow-indigo-300/50 transition">
              <div class="aspect-h-1 aspect-w-1 overflow-hidden rounded-lg group-hover:opacity-75">
                <img alt="Samsung QN65Q9 65-Inch 4K Ultra HD Smart QLED TV" class="h-full w-full object-cover object-center" src="/images/oled/samsung-qn65q9-65-inch-4k-ultra-hd-smart-qled-tv.jpg" width="600" height="600" />
              </div>
              <div class="pb-4 pt-10 text-center">
                <h3 class="text-sm font-medium text-slate-900 line-clamp-2">
                  <a href="https://cartify.novabolt.dev/products/samsung-qn65q9-65-inch-4k-ultra-hd-smart-qled-tv">
                    <span aria-hidden="true" class="absolute inset-0"></span>
                    Samsung QN65Q9 65-Inch 4K Ultra HD Smart QLED TV
                  </a>
                </h3>
                <div class="mt-3 flex flex-col items-center">
                  <p class="sr-only">1 out of 5 stars</p>
                  <div class="flex items-center">
                    <svg class="h-5 w-5 flex-shrink-0 text-indigo-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                      <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" />
                    </svg>
                    <svg class="h-5 w-5 flex-shrink-0 text-indigo-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                      <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" />
                    </svg>
                    <svg class="h-5 w-5 flex-shrink-0 text-indigo-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                      <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" />
                    </svg>
                    <svg class="h-5 w-5 flex-shrink-0 text-indigo-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                      <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" />
                    </svg>
                    <svg class="h-5 w-5 flex-shrink-0 text-slate-300" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                      <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" />
                    </svg>
                  </div>
                  <p class="mt-1 text-sm text-slate-500">10 reviews</p>
                </div>
                <p class="mt-4 text-base font-medium text-slate-900">$5,997.99</p>
              </div>
            </div>
          </div>
        </div>
      </section> -->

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
  </GuestLayout>
</template>

<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue'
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
