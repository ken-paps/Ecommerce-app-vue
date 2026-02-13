<template>
  <Head title="Blogs" />

  <GuestLayout>
    <div class="bg-white py-16 px-6 sm:py-24 sm:px-8">
      <div class="mx-auto max-w-3xl">
        <h1 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Latest news</h1>
        <p class="mt-2 text-lg leading-8 text-slate-600">Stay up to date with our latest news and blog posts.</p>
        <div class="mt-10 space-y-16">
          <article v-for="blog in filteredItems" :key="blog.id" class="flex flex-col items-start justify-between">
            <div class="relative w-full">
              <img :src="`/${blog.images[0]}`" :alt="blog.title" class="border aspect-[16/9] w-full rounded-2xl object-contain" />
            </div>
            <div class="mt-8 flex items-center gap-x-4 text-xs">
              <time datetime="2023-05-28" class="text-slate-500"> {{ blog_date[0].created_at }} </time>
            </div>
            <div class="group relative">
              <h3 class="mt-3 text-lg font-semibold leading-6 text-slate-900 group-hover:underline">
                <Link :href="`/blogs/${blog.id}`">
                  <span class="absolute inset-0"></span>
                  {{ blog.title }}
                </Link>
              </h3>
              <div class="mt-5 max-w-none prose prose-slate line-clamp-2">
                <p>{{ blog.content }}</p>
              </div>
            </div>
          </article>

          <!-- Pagination -->
          <div class="flex items-center justify-center bg-white px-4 sm:px-6">
            <VueAwesomePaginate :total-items="blogs.length" :items-per-page="itemsPerPage" v-model="currentPage" prev-button-content="Prev" next-button-content="Next" />
          </div>
        </div>
      </div>
    </div>
  </GuestLayout>
</template>

<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue'
import { Head, Link } from '@inertiajs/vue3'
import { computed, ref } from 'vue'
import { VueAwesomePaginate } from 'vue-awesome-paginate'

const props = defineProps({ blogs: Array, blog_date: Array, products: Array })

const currentPage = ref(1)
const itemsPerPage = ref(5)

const filteredItems = computed(() => {
  let blogs = props.blogs

  const start = (currentPage.value - 1) * itemsPerPage.value
  const end = start + itemsPerPage.value

  blogs = blogs.slice(start, end)

  return blogs
})
</script>

<style>
.paginate-buttons {
  background-color: white;
  padding-left: 0.75rem /* 12px */;
  padding-right: 0.75rem /* 12px */;
  padding-top: 0.25rem /* 4px */;
  padding-bottom: 0.25rem /* 4px */;
  border-width: 1px;
  --tw-text-opacity: 1;
  border-color: rgb(209 213 219 / var(--tw-text-opacity)) /* #d1d5db */;
  border-radius: 0.25rem /* 4px */;
  color: blue;
  --tw-space-x-reverse: 0;
  margin-right: calc(0.5rem /* 8px */ * var(--tw-space-x-reverse));
  margin-left: calc(0.5rem /* 8px */ * calc(1 - var(--tw-space-x-reverse)));
}

.paginate-buttons:hover {
  --tw-bg-opacity: 1;
  background-color: rgb(229 231 235 / var(--tw-bg-opacity)) /* #e5e7eb */;
}

.active-page {
  --tw-bg-opacity: 1;
  background-color: rgb(99 102 241 / var(--tw-bg-opacity)) /* #6366f1 */;
  --tw-text-opacity: 1;
  color: rgb(255 255 255 / var(--tw-text-opacity)) /* #ffffff */;
}

.active-page:hover {
  --tw-bg-opacity: 1;
  background-color: rgb(79 70 229 / var(--tw-bg-opacity)) /* #4f46e5 */;
  --tw-text-opacity: 1;
  color: rgb(255 255 255 / var(--tw-text-opacity)) /* #ffffff */;
}
</style>
