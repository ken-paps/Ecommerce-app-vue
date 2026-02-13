<template>
  <Head title="Categories" />

  <AuthenticatedLayout v-if="$page.props.auth.user">
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">Categories</h2>
    </template>
    <main class="mx-auto max-w-7xl sm:px-6 lg:px-8">
      <div class="pt-10 pb-10">
        <div class="lg:grid lg:grid-cols-4 lg:gap-x-6 sm:grid sm:grid-cols-3 sm:gap-x-32">
          <Link :href="`/categories/${category.id}`" v-for="category in filteredItems" :key="category.id" class="group relative flex h-64 w-56 flex-col overflow-hidden rounded-lg p-6 xl:w-auto my-4">
            <span aria-hidden="true" class="absolute inset-0">
              <img :src="`/${category.image}`" :alt="category.name" class="h-full w-full object-cover object-center transition duration-500 group-hover:scale-125" />
            </span>
            <span aria-hidden="true" class="absolute inset-x-0 bottom-0 h-2/3 bg-gradient-to-t from-slate-800 opacity-50"></span>
            <span class="relative mt-auto text-center text-xl font-bold text-white"> {{ category.name }} </span>
          </Link>
        </div>
      </div>

      <!-- Pagination -->
      <div class="flex items-center justify-center pb-4 px-4 sm:px-6">
        <VueAwesomePaginate :total-items="categories.length" :items-per-page="itemsPerPage" v-model="currentPage" prev-button-content="Prev" next-button-content="Next" />
      </div>
    </main>
  </AuthenticatedLayout>

  <GuestLayout v-else>
    <div class="bg-white">
      <main class="mx-auto max-w-2xl px-4 lg:max-w-7xl lg:px-8">
        <div class="border-b border-slate-200 pt-16 pb-10">
          <h1 class="text-4xl font-bold tracking-tight text-slate-900">All collections</h1>
        </div>
        <div class="pt-10 pb-10">
          <div class="lg:grid lg:grid-cols-4 lg:gap-x-6 sm:grid sm:grid-cols-3 sm:gap-x-32">
            <Link :href="`/categories/${category.id}`" v-for="category in filteredItems" :key="category.id" class="group relative flex h-64 w-56 flex-col overflow-hidden rounded-lg p-6 xl:w-auto my-4">
              <span aria-hidden="true" class="absolute inset-0">
                <img :src="`/${category.image}`" :alt="category.name" class="h-full w-full object-cover object-center transition duration-500 group-hover:scale-125" />
              </span>
              <span aria-hidden="true" class="absolute inset-x-0 bottom-0 h-2/3 bg-gradient-to-t from-slate-800 opacity-50"></span>
              <span class="relative mt-auto text-center text-xl font-bold text-white"> {{ category.name }} </span>
            </Link>
          </div>
        </div>

        <!-- Pagination -->
        <div class="flex items-center justify-center bg-white pb-4 px-4 sm:px-6">
          <VueAwesomePaginate :total-items="categories.length" :items-per-page="itemsPerPage" v-model="currentPage" prev-button-content="Prev" next-button-content="Next" />
        </div>
      </main>
    </div>
  </GuestLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import GuestLayout from '@/Layouts/GuestLayout.vue'
import { Head, Link } from '@inertiajs/vue3'
import { computed, ref } from 'vue'
import { VueAwesomePaginate } from 'vue-awesome-paginate'

const props = defineProps({ categories: Object })

const currentPage = ref(1)
const itemsPerPage = ref(8)

const filteredItems = computed(() => {
  let categories = props.categories

  const start = (currentPage.value - 1) * itemsPerPage.value
  const end = start + itemsPerPage.value

  categories = categories.slice(start, end)

  return categories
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
