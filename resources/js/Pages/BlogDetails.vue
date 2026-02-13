<template>
  <Head title="Blog Details" />

  <GuestLayout>
    <div class="bg-white py-16 px-6 sm:py-24 sm:px-8">
      <div class="mx-auto max-w-3xl text-base leading-7 text-gray-700">
        <Link :href="route('blogs')" class="text-indigo-500">
          <svg class="w-5 h-5 -ml-1 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
            <path fill-rule="evenodd" d="M18 10a.75.75 0 01-.75.75H4.66l2.1 1.95a.75.75 0 11-1.02 1.1l-3.5-3.25a.75.75 0 010-1.1l3.5-3.25a.75.75 0 111.02 1.1l-2.1 1.95h12.59A.75.75 0 0118 10z" clip-rule="evenodd" />
          </svg>
          Back to blogs
        </Link>
        <h1 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">{{ blog.title }}</h1>
        <div class="mt-5 flex items-center gap-x-4 text-xs">
          <time datetime="2023-05-28" class="text-slate-500"> {{ blog_date[0].created_at }} </time>
        </div>
        <div class="mt-6 relative w-full">
          <img :src="`/${blog.images[0]}`" :alt="blog.title" class="border aspect-[16/9] w-full rounded-2xl object-contain" />
        </div>
        <div class="mt-6 prose prose-slate max-w-none">
          {{ blog.content }}
        </div>
      </div>
    </div>
  </GuestLayout>
</template>

<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue'
import { Head, Link } from '@inertiajs/vue3'

defineProps({ blog: Object, blog_date: Array, products: Array })
</script>
