<template>
  <div class="flex items-center lg:space-x-10 space-x-5">
    <div>
      <div class="hidden lg:flex lg:items-center">
        <div class="flex space-x-6">
          <!-- Itmes per page -->
          <Menu as="div" class="relative inline-block text-left">
            <div>
              <MenuButton class="group inline-flex justify-center text-sm font-medium text-gray-700 hover:text-gray-900">
                Items per page
                <ChevronDownIcon class="-mr-1 ml-1 size-5 shrink-0 text-gray-400 group-hover:text-gray-500" aria-hidden="true" />
              </MenuButton>
            </div>

            <transition enter-active-class="transition ease-out duration-100" enter-from-class="transform opacity-0 scale-95" enter-to-class="transform opacity-100 scale-100" leave-active-class="transition ease-in duration-75" leave-from-class="transform opacity-100 scale-100" leave-to-class="transform opacity-0 scale-95">
              <MenuItems class="absolute right-0 z-10 mt-2 w-40 origin-top-right rounded-md bg-white shadow-2xl ring-1 ring-black/5 focus:outline-none">
                <div class="py-1">
                  <MenuItem v-for="(item, index) in itemsPerPage" :key="index" v-slot="{ active }">
                    <option :class="[item.current ? 'font-medium text-gray-900' : 'text-gray-500 cursor-default', active ? 'bg-gray-100 outline-none' : '', 'block px-4 py-2 text-sm']" :value="item.value" v-on:click="filteredPages">
                      {{ item.name }}
                    </option>
                  </MenuItem>
                </div>
              </MenuItems>
            </transition>
          </Menu>

          <!-- Sort -->
          <Menu as="div" class="relative inline-block text-left">
            <div>
              <MenuButton class="group inline-flex justify-center text-sm font-medium text-gray-700 hover:text-gray-900">
                Sort
                <ChevronDownIcon class="-mr-1 ml-1 size-5 shrink-0 text-gray-400 group-hover:text-gray-500" aria-hidden="true" />
              </MenuButton>
            </div>

            <transition enter-active-class="transition ease-out duration-100" enter-from-class="transform opacity-0 scale-95" enter-to-class="transform opacity-100 scale-100" leave-active-class="transition ease-in duration-75" leave-from-class="transform opacity-100 scale-100" leave-to-class="transform opacity-0 scale-95">
              <MenuItems class="absolute right-0 z-10 mt-2 w-40 origin-top-right rounded-md bg-white shadow-2xl ring-1 ring-black/5 focus:outline-none">
                <div class="py-1">
                  <MenuItem v-for="(option, index) in sortOptions" :key="index" v-slot="{ active }">
                    <option :class="[option.current ? 'font-medium text-gray-900' : 'text-gray-500 cursor-default', active ? 'bg-gray-100 outline-none' : '', 'block px-4 py-2 text-sm']" :value="option.value" v-on:click="filter">
                      {{ option.name }}
                    </option>
                  </MenuItem>
                </div>
              </MenuItems>
            </transition>
          </Menu>
        </div>
      </div>

      <button v-if="!products" type="button" class="-m-2 ml-4 p-2 text-gray-400 hover:text-gray-500 sm:ml-6 lg:hidden" v-on:click="mobileFiltersOpen = true">
        <span class="sr-only">Filters</span>
        <FunnelIcon class="size-5" aria-hidden="true" />
      </button>
    </div>
    <!-- Mobile filter dialog -->
    <TransitionRoot as="template" :show="mobileFiltersOpen">
      <Dialog class="relative z-40 lg:hidden" @close="mobileFiltersOpen = false">
        <TransitionChild as="template" enter="transition-opacity ease-linear duration-300" enter-from="opacity-0" enter-to="opacity-100" leave="transition-opacity ease-linear duration-300" leave-from="opacity-100" leave-to="opacity-0">
          <div class="fixed inset-0 bg-black/25" />
        </TransitionChild>

        <div class="fixed inset-0 z-40 flex">
          <TransitionChild as="template" enter="transition ease-in-out duration-300 transform" enter-from="translate-x-full" enter-to="translate-x-0" leave="transition ease-in-out duration-300 transform" leave-from="translate-x-0" leave-to="translate-x-full">
            <DialogPanel class="relative ml-auto flex size-full max-w-xs flex-col overflow-y-auto bg-white py-4 pb-12 shadow-xl">
              <div class="flex items-center justify-between px-4">
                <h2 class="text-lg font-medium text-gray-900">Filters</h2>
                <button type="button" class="-mr-2 flex size-10 items-center justify-center rounded-md bg-white p-2 text-gray-400" v-on:click="mobileFiltersOpen = false">
                  <span class="sr-only">Close menu</span>
                  <XMarkIcon class="size-6" aria-hidden="true" />
                </button>
              </div>

              <!-- Mobile Filters -->
              <form class="mt-1 border-t border-gray-200">
                <!-- Categories filter -->
                <Disclosure as="div" class="border-t border-gray-200 px-4 py-6" v-slot="{ open }">
                  <h3 class="-mx-2 -my-3 flow-root">
                    <DisclosureButton class="flex w-full items-center justify-between bg-white px-2 py-3 text-gray-400 hover:text-gray-500">
                      <span class="font-medium text-gray-900">Category</span>
                      <span class="ml-6 flex items-center">
                        <PlusIcon v-if="!open" class="size-5" aria-hidden="true" />
                        <MinusIcon v-else class="size-5" aria-hidden="true" />
                      </span>
                    </DisclosureButton>
                  </h3>
                  <DisclosurePanel class="pt-6">
                    <div class="space-y-6">
                      <div v-for="(category, index) in categories" :key="index" class="flex gap-3">
                        <div class="flex h-5 shrink-0 items-center">
                          <div class="group grid size-4 grid-cols-1">
                            <input :id="`${category.slug}`" :value="category.id" :checked="selected[category.id]" v-on:change="categoriesArray" v-model="selected[category.name]" type="checkbox" class="col-start-1 row-start-1 appearance-none rounded border border-gray-300 bg-white checked:border-indigo-600 checked:bg-indigo-600 indeterminate:border-indigo-600 indeterminate:bg-indigo-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 disabled:border-gray-300 disabled:bg-gray-100 disabled:checked:bg-gray-100 forced-colors:appearance-auto" />
                            <svg class="pointer-events-none col-start-1 row-start-1 size-3.5 self-center justify-self-center stroke-white group-has-[:disabled]:stroke-gray-950/25" viewBox="0 0 14 14" fill="none">
                              <path class="opacity-0 group-has-[:checked]:opacity-100" d="M3 8L6 11L11 3.5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                              <path class="opacity-0 group-has-[:indeterminate]:opacity-100" d="M3 7H11" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                          </div>
                        </div>
                        <label :for="`${category.slug}`" class="min-w-0 flex-1 text-gray-500">{{ category.name }}</label>
                      </div>
                    </div>
                  </DisclosurePanel>
                </Disclosure>

                <!-- Brands filter -->
                <Disclosure as="div" class="border-t border-gray-200 px-4 py-6" v-slot="{ open }">
                  <h3 class="-mx-2 -my-3 flow-root">
                    <DisclosureButton class="flex w-full items-center justify-between bg-white px-2 py-3 text-gray-400 hover:text-gray-500">
                      <span class="font-medium text-gray-900">Brand</span>
                      <span class="ml-6 flex items-center">
                        <PlusIcon v-if="!open" class="size-5" aria-hidden="true" />
                        <MinusIcon v-else class="size-5" aria-hidden="true" />
                      </span>
                    </DisclosureButton>
                  </h3>
                  <DisclosurePanel class="pt-6">
                    <div class="space-y-6">
                      <div v-for="(brand, index) in brands" :key="index" class="flex gap-3">
                        <div class="flex h-5 shrink-0 items-center">
                          <div class="group grid size-4 grid-cols-1">
                            <input :id="`${brand.slug}`" :value="brand.id" :checked="selected[brand.id]" v-on:change="brandsArray" v-model="selected[brand.name]" type="checkbox" class="col-start-1 row-start-1 appearance-none rounded border border-gray-300 bg-white checked:border-indigo-600 checked:bg-indigo-600 indeterminate:border-indigo-600 indeterminate:bg-indigo-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 disabled:border-gray-300 disabled:bg-gray-100 disabled:checked:bg-gray-100 forced-colors:appearance-auto" />
                            <svg class="pointer-events-none col-start-1 row-start-1 size-3.5 self-center justify-self-center stroke-white group-has-[:disabled]:stroke-gray-950/25" viewBox="0 0 14 14" fill="none">
                              <path class="opacity-0 group-has-[:checked]:opacity-100" d="M3 8L6 11L11 3.5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                              <path class="opacity-0 group-has-[:indeterminate]:opacity-100" d="M3 7H11" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                          </div>
                        </div>
                        <label :for="`${brand.slug}`" class="min-w-0 flex-1 text-gray-500">{{ brand.name }}</label>
                      </div>
                    </div>
                  </DisclosurePanel>
                </Disclosure>

                <!-- Price filter -->
                <Disclosure as="div" class="border-t border-gray-200 px-4 py-6" v-slot="{ open }">
                  <h3 class="-mx-2 -my-3 flow-root">
                    <DisclosureButton class="flex w-full items-center justify-between bg-white px-2 py-3 text-gray-400 hover:text-gray-500">
                      <span class="font-medium text-gray-900">Price</span>
                      <span class="ml-6 flex items-center">
                        <PlusIcon v-if="!open" class="size-5" aria-hidden="true" />
                        <MinusIcon v-else class="size-5" aria-hidden="true" />
                      </span>
                    </DisclosureButton>
                  </h3>
                  <DisclosurePanel class="pt-6">
                    <div class="flex flex-col">
                      <div class="relative mb-3">
                        <input id="fromSlider" type="range" min="0" max="1000" step="1" v-model="minimum" v-on:input="minRange" />
                        <input id="toSlider" type="range" min="0" max="1000" step="1" v-model="maximum" v-on:input="maxRange" />
                      </div>
                    </div>
                    <div class="flex justify-between mt-6">
                      <span class="text-gray-700">${{ minimum }}</span>
                      <span class="text-gray-700">${{ maximum }}</span>
                    </div>
                  </DisclosurePanel>
                </Disclosure>

                <!-- Items per page filter -->
                <Disclosure as="div" class="border-t border-gray-200 px-4 py-6" v-slot="{ open }">
                  <h3 class="-mx-2 -my-3 flow-root">
                    <DisclosureButton class="flex w-full items-center justify-between bg-white px-2 py-3 text-gray-400 hover:text-gray-500">
                      <span class="font-medium text-gray-900">Items per page</span>
                      <span class="ml-6 flex items-center">
                        <PlusIcon v-if="!open" class="size-5" aria-hidden="true" />
                        <MinusIcon v-else class="size-5" aria-hidden="true" />
                      </span>
                    </DisclosureButton>
                  </h3>
                  <DisclosurePanel class="pt-6">
                    <div class="space-y-6">
                      <div v-for="(item, index) in itemsPerPage" :key="index" class="flex gap-3">
                        <div class="flex h-5 shrink-0 items-center">
                          <div class="group grid size-4 grid-cols-1">
                            <input :id="`${item.value}`" :value="item.value" v-model="pick" v-on:click="filteredPages" type="radio" />
                          </div>
                        </div>
                        <label :for="`${item.value}`" class="min-w-0 flex-1 text-gray-500">{{ item.name }}</label>
                      </div>
                    </div>
                  </DisclosurePanel>
                </Disclosure>

                <!-- Sort filter -->
                <Disclosure as="div" class="border-t border-gray-200 px-4 py-6" v-slot="{ open }">
                  <h3 class="-mx-2 -my-3 flow-root">
                    <DisclosureButton class="flex w-full items-center justify-between bg-white px-2 py-3 text-gray-400 hover:text-gray-500">
                      <span class="font-medium text-gray-900">Sort</span>
                      <span class="ml-6 flex items-center">
                        <PlusIcon v-if="!open" class="size-5" aria-hidden="true" />
                        <MinusIcon v-else class="size-5" aria-hidden="true" />
                      </span>
                    </DisclosureButton>
                  </h3>
                  <DisclosurePanel class="pt-6">
                    <div class="space-y-6">
                      <div v-for="(item, index) in sortOptions" :key="index" class="flex gap-3">
                        <div class="flex h-5 shrink-0 items-center">
                          <div class="group grid size-4 grid-cols-1">
                            <input :id="`${item.value}`" :value="item.value" v-model="pick" v-on:click="filter" type="radio" />
                          </div>
                        </div>
                        <label :for="`${item.value}`" class="min-w-0 flex-1 text-gray-500">{{ item.name }}</label>
                      </div>
                    </div>
                  </DisclosurePanel>
                </Disclosure>
              </form>
            </DialogPanel>
          </TransitionChild>
        </div>
      </Dialog>
    </TransitionRoot>
  </div>
</template>

<script setup>
import { Menu, MenuButton, MenuItem, MenuItems, Dialog, DialogPanel, Disclosure, DisclosureButton, DisclosurePanel, TransitionChild, TransitionRoot } from '@headlessui/vue'
import { MinusIcon, PlusIcon, XMarkIcon } from '@heroicons/vue/24/outline'
import { ChevronDownIcon, FunnelIcon } from '@heroicons/vue/20/solid'
import { ref } from 'vue'

const sortOptions = [
  { name: 'Price: Low to High', value: 'low', current: false },
  { name: 'Price: High to Low', value: 'high', current: false },
]

const itemsPerPage = [
  { name: '3', value: 3 },
  { name: '6', value: 6 },
  { name: '9', value: 9 },
]

const props = defineProps({ products: Array, brands: Array, categories: Array, minPriceRange: Number, maxPriceRange: Number })

const minimum = ref(0)
const maximum = ref(1000)

const emit = defineEmits(['filter', 'filteredPages', 'categoriesArray', 'brandsArray', 'update:minPriceRange', 'update:maxPriceRange'])

const pick = ref('')

const selected = ref({})

const minRange = (e) => {
  minimum.value = parseInt(e.target.value)

  if (minimum.value >= maximum.value) {
    minimum.value = maximum.value - 150
  }

  emit('update:minPriceRange', minimum.value)
}

const maxRange = (e) => {
  maximum.value = parseInt(e.target.value)

  if (maximum.value <= minimum.value) {
    maximum.value = minimum.value + 150
  }

  emit('update:maxPriceRange', maximum.value)
}

const filter = (e) => {
  emit('filter', e.target.value)
}

const filteredPages = (e) => {
  emit('filteredPages', parseInt(e.target.value))
}

const categoriesArray = (e) => {
  emit('categoriesArray', [e.target.value, e.target.checked])
}

const brandsArray = (e) => {
  emit('brandsArray', [e.target.value, e.target.checked])
}

const mobileFiltersOpen = ref(false)
</script>
