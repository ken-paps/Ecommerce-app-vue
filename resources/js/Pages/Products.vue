<template>
  <Head title="Products" />

  <AuthenticatedLayout v-if="$page.props.auth.user">
    <template v-if="$page.props.auth.user" #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">Products</h2>
    </template>

    <!-- Mobile filter dialog -->
    <main class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="flex items-baseline justify-between border-b border-gray-200 pb-6 pt-12">
        <!-- search bar -->
        <SearchBar v-on:search="handleSearch" />

        <!-- Dropdown filter -->
        <DropdownSort v-on:filter="dropdown" v-on:brandsArray="brandSort" v-on:filteredPages="pages" v-on:categoriesArray="categorySort" v-model:minPriceRange="minPriceRange" v-model:maxPriceRange="maxPriceRange" :brands="brands" :categories="categories" />
      </div>

      <section aria-labelledby="products-heading" class="pb-10 pt-6">
        <h2 id="products-heading" class="sr-only">Products</h2>

        <div class="grid grid-cols-1 gap-x-8 gap-y-10 lg:grid-cols-4">
          <!-- Filters -->
          <form class="hidden -mt-6 lg:block">
            <Filters v-on:brandsArray="brandSort" v-on:categoriesArray="categorySort" v-model:minPriceRange="minPriceRange" v-model:maxPriceRange="maxPriceRange" :brands="brands" :categories="categories" />
          </form>

          <!-- Product grid -->
          <div class="lg:col-span-3">
            <!-- Your content -->
            <div v-if="filteredProducts.length === 0" class="rounded-md border bg-white border-gray-300 h-80">
              <img src="images/no-product-1.png" alt="Product not found" class="h-full w-full object-contain lg:h-full lg:w-full" />
            </div>
            <div class="mt-1 grid grid-cols-1 gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-3 xl:gap-x-8">
              <ProductsGrid v-for="product in filteredItems" :key="product.id" :product="product" />
            </div>
          </div>
        </div>
      </section>
      <div class="flex items-center justify-center border-t border-gray-200 px-4 py-8 sm:px-6">
        <VueAwesomePaginate v-if="searchFilter || brandFilter.length || categoryFilter.length || minPriceRange || maxPriceRange" :total-items="filteredProducts.length" :items-per-page="itemsPerPage" v-model="filteredCurrentPage" prev-button-content="Prev" next-button-content="Next" />

        <VueAwesomePaginate v-else :total-items="products.length" :items-per-page="itemsPerPage" v-model="currentPage" prev-button-content="Prev" next-button-content="Next" />
      </div>
    </main>
  </AuthenticatedLayout>

  <GuestLayout v-else>
    <div class="bg-white">
      <!-- Mobile filter dialog -->
      <main class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex items-baseline justify-between border-b border-gray-200 pb-6 pt-16">
          <h1 class="text-3xl font-bold tracking-tight text-slate-900">Products</h1>

          <!-- search bar -->
          <SearchBar v-on:search="handleSearch" />

          <!-- Dropdown filter -->
          <DropdownSort v-on:filter="dropdown" v-on:brandsArray="brandSort" v-on:filteredPages="pages" v-on:categoriesArray="categorySort" v-model:minPriceRange="minPriceRange" v-model:maxPriceRange="maxPriceRange" :brands="brands" :categories="categories" />
        </div>

        <section aria-labelledby="products-heading" class="pb-10 pt-6">
          <h2 id="products-heading" class="sr-only">Products</h2>

          <div class="grid grid-cols-1 gap-x-8 gap-y-10 lg:grid-cols-4">
            <!-- Filters -->
            <form class="hidden -mt-6 lg:block">
              <Filters v-on:brandsArray="brandSort" v-on:categoriesArray="categorySort" v-model:minPriceRange="minPriceRange" v-model:maxPriceRange="maxPriceRange" :brands="brands" :categories="categories" />
            </form>

            <!-- Product grid -->
            <div class="lg:col-span-3">
              <!-- Your content -->
              <div v-if="filteredProducts.length === 0" class="rounded-md border-2 border-gray-300 h-80">
                <img src="images/no-product-1.png" alt="Product not found" class="h-full w-full object-contain lg:h-full lg:w-full" />
              </div>
              <div class="mt-1 grid grid-cols-1 gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-3 xl:gap-x-8">
                <ProductsGrid v-for="product in filteredItems" :key="product.id" :product="product" />
              </div>
            </div>
          </div>
        </section>

        <div class="flex items-center justify-center border-t border-gray-200 bg-white px-4 py-8 sm:px-6">
          <VueAwesomePaginate v-if="searchFilter || brandFilter.length || categoryFilter.length || minPriceRange || maxPriceRange" :total-items="filteredProducts.length" :items-per-page="itemsPerPage" v-model="filteredCurrentPage" prev-button-content="Prev" next-button-content="Next" />

          <VueAwesomePaginate v-else :total-items="products.length" :items-per-page="itemsPerPage" v-model="currentPage" prev-button-content="Prev" next-button-content="Next" />
        </div>
      </main>
    </div>
  </GuestLayout>
</template>

<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue'
import { computed, ref, watchEffect } from 'vue'
import { Head } from '@inertiajs/vue3'
import ProductsGrid from './ProductsGrid.vue'
import Filters from './FilterSections/Filters.vue'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import SearchBar from './FilterSections/SearchBar.vue'
import DropdownSort from './FilterSections/DropdownSort.vue'
import { VueAwesomePaginate } from 'vue-awesome-paginate'

const props = defineProps({ products: Object, brands: Array, categories: Array })

const currentPage = ref(1)
const filteredCurrentPage = ref(1)
const itemsPerPage = ref(3)
const filteredProducts = ref([])

const pages = (page) => {
  itemsPerPage.value = page
}

// price filter
const minPriceRange = ref(0)
const maxPriceRange = ref(100000)

// serach filter
const searchFilter = ref('')

const handleSearch = (search) => {
  searchFilter.value = search
}

// dropdown filter
const dropdownFilter = ref('')

const dropdown = (filter) => {
  dropdownFilter.value = filter
}

// Brands and Categories filters
const categoryFilter = ref([])
const brandFilter = ref([])

const categorySort = (categoriesArray) => {
  if (categoryFilter.value.includes(categoriesArray[0])) {
    categoryFilter.value.splice(categoryFilter.value.indexOf(categoriesArray[0]), 1)
  } else {
    categoryFilter.value.push(categoriesArray[0])
  }
}

const brandSort = (brandsArray) => {
  if (brandFilter.value.includes(brandsArray[0])) {
    brandFilter.value.splice(brandFilter.value.indexOf(brandsArray[0]), 1)
  } else {
    brandFilter.value.push(brandsArray[0])
  }
}

// computed sets of data
const filteredItems = computed(() => {
  let products = props.products

  const start = (currentPage.value - 1) * itemsPerPage.value
  const end = start + itemsPerPage.value

  const filteredStart = (filteredCurrentPage.value - 1) * itemsPerPage.value
  const filteredEnd = filteredStart + itemsPerPage.value

  if (dropdownFilter.value === 'low') {
    products = products.sort((a, b) => {
      let fa = a.price,
        fb = b.price

      if (fa < fb) {
        return -1
      } else if (fa > fb) {
        return 1
      } else {
        return 0
      }
    })
  }

  if (dropdownFilter.value === 'high') {
    products = products.sort((a, b) => {
      let fa = a.price,
        fb = b.price

      if (fa > fb) {
        return -1
      } else if (fa < fb) {
        return 1
      } else {
        return 0
      }
    })
  }

  if (minPriceRange.value) {
    const pages = Math.ceil(filteredProducts.value.length / itemsPerPage.value)

    if (pages === 0) {
      return
    }

    if (filteredProducts.value.slice(filteredStart, filteredEnd).length === 0) {
      filteredCurrentPage.value = filteredProducts.value.slice(filteredStart, filteredEnd).length - pages * -1
    }

    products = products.filter((item) => item.price > minPriceRange.value)

    return filteredProducts.value.slice(filteredStart, filteredEnd)
  }

  if (maxPriceRange.value) {
    const pages = Math.ceil(filteredProducts.value.length / itemsPerPage.value)

    if (pages === 0) {
      return
    }

    if (filteredProducts.value.slice(filteredStart, filteredEnd).length === 0) {
      filteredCurrentPage.value = filteredProducts.value.slice(filteredStart, filteredEnd).length - pages * -1
    }

    products = products.filter((item) => item.price < maxPriceRange.value)

    return filteredProducts.value.slice(filteredStart, filteredEnd)
  }

  if (categoryFilter.value.length) {
    const pages = Math.ceil(filteredProducts.value.length / itemsPerPage.value)
    const parseID = categoryFilter.value.map((str) => {
      return parseInt(str)
    })
    products = products.filter((item) => parseID.includes(item.category.id))

    if (pages === 0) {
      return
    }

    if (filteredProducts.value.slice(filteredStart, filteredEnd).length === 0) {
      filteredCurrentPage.value = filteredProducts.value.slice(filteredStart, filteredEnd).length - pages * -1
    }

    return filteredProducts.value.slice(filteredStart, filteredEnd)
  }

  if (brandFilter.value.length) {
    const pages = Math.ceil(filteredProducts.value.length / itemsPerPage.value)
    const parseID = brandFilter.value.map((str) => {
      return parseInt(str)
    })
    products = products.filter((item) => parseID.includes(item.brand.id))

    if (pages === 0) {
      return
    }

    if (filteredProducts.value.slice(filteredStart, filteredEnd).length === 0) {
      filteredCurrentPage.value = filteredProducts.value.slice(filteredStart, filteredEnd).length - pages * -1
    }

    return filteredProducts.value.slice(filteredStart, filteredEnd)
  }

  if (searchFilter.value) {
    const pages = Math.ceil(filteredProducts.value.length / itemsPerPage.value)

    if (pages === 0) {
      return
    }

    if (filteredProducts.value.slice(filteredStart, filteredEnd).length === 0) {
      filteredCurrentPage.value = filteredProducts.value.slice(filteredStart, filteredEnd).length - pages * -1
    }
    products = products.filter((item) => item.name.toLowerCase().includes(searchFilter.value.toLowerCase()))

    return filteredProducts.value.slice(filteredStart, filteredEnd)
  } else if (!searchFilter.value) {
    filteredCurrentPage.value = 1
  }

  products = products.slice(start, end)

  return products
})

watchEffect(() => {
  let products = props.products

  if (searchFilter.value) {
    products = products.filter((item) => item.name.toLowerCase().includes(searchFilter.value.toLowerCase()))
  }

  if (minPriceRange.value) {
    products = products.filter((item) => item.price > minPriceRange.value)
  }

  if (maxPriceRange.value) {
    products = products.filter((item) => item.price < maxPriceRange.value)
  }

  if (categoryFilter.value.length) {
    const parseID = categoryFilter.value.map((str) => {
      return parseInt(str)
    })
    products = products.filter((item) => parseID.includes(item.category.id))
  }

  if (brandFilter.value.length) {
    const parseID = brandFilter.value.map((str) => {
      return parseInt(str)
    })
    products = products.filter((item) => parseID.includes(item.brand.id))
  }

  filteredProducts.value = products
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
