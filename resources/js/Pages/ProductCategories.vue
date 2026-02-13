<template>
  <Head title="Products" />

  <AuthenticatedLayout v-if="$page.props.auth.user">
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">Products</h2>
    </template>

    <!-- Mobile filter dialog -->
    <main class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="flex items-baseline justify-between border-b border-gray-200 pb-6 pt-12">
        <!-- search bar -->
        <SearchBar v-on:search="handleSearch" />

        <!-- Dropdown filter -->
        <div>
          <div class="hidden lg:flex lg:items-center">
            <div class="space-x-6">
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
                      <MenuItem v-for="(item, index) in perPageItems" :key="index" v-slot="{ active }">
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
                        <option :class="[option.current ? 'font-medium text-gray-900' : 'text-gray-500 cursor-default', active ? 'bg-gray-100 outline-none' : '', 'block px-4 py-2 text-sm']" :value="option.value" v-on:click="dropdown">
                          {{ option.name }}
                        </option>
                      </MenuItem>
                    </div>
                  </MenuItems>
                </transition>
              </Menu>
            </div>
          </div>

          <button type="button" class="-m-2 ml-4 p-2 text-gray-400 hover:text-gray-500 sm:ml-6 lg:hidden" v-on:click="mobileFiltersOpen = true">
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
                                <input :id="`${brand.slug}`" :value="brand.id" :checked="selected[brand.id]" v-on:change="brandSort" v-model="selected[brand.name]" type="checkbox" class="col-start-1 row-start-1 appearance-none rounded border border-gray-300 bg-white checked:border-indigo-600 checked:bg-indigo-600 indeterminate:border-indigo-600 indeterminate:bg-indigo-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 disabled:border-gray-300 disabled:bg-gray-100 disabled:checked:bg-gray-100 forced-colors:appearance-auto" />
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
                      <DisclosurePanel class="pt-8">
                        <div class="flex flex-col">
                          <div class="relative mb-3">
                            <input id="fromSlider" type="range" v-model="minPriceRange" min="0" max="1000" step="1" v-on:input="minRange" />
                            <input id="toSlider" type="range" v-model="maxPriceRange" min="0" max="1000" step="1" v-on:input="maxRange" />
                          </div>
                        </div>
                        <div class="flex justify-between mt-6">
                          <span class="text-gray-700">${{ minPriceRange }}</span>
                          <span class="text-gray-700">${{ maxPriceRange }}</span>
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
                          <div v-for="(item, index) in perPageItems" :key="index" class="flex gap-3">
                            <div class="flex h-5 shrink-0 items-center">
                              <div class="group grid size-4 grid-cols-1">
                                <input :id="`${item.value}`" :value="item.value" v-model="dropdownFilter" v-on:click="filteredPages" type="radio" />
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
                                <input :id="`${item.value}`" :value="item.value" v-model="dropdownFilter" v-on:click="dropdown" type="radio" />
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

      <section aria-labelledby="products-heading" class="pb-10 pt-6">
        <h2 id="products-heading" class="sr-only">Products</h2>

        <div class="grid grid-cols-1 gap-x-8 gap-y-10 lg:grid-cols-4">
          <form class="hidden -mt-6 lg:block">
            <!-- Brands filter -->
            <Disclosure as="div" class="border-b border-gray-200 py-6" v-slot="{ open }">
              <h3 class="-my-3 flow-root">
                <DisclosureButton class="flex w-full items-center justify-between py-3 text-sm text-gray-400 hover:text-gray-500">
                  <span class="font-medium text-gray-900">Brand</span>
                  <span class="ml-6 flex items-center">
                    <PlusIcon v-if="!open" class="size-5" aria-hidden="true" />
                    <MinusIcon v-else class="size-5" aria-hidden="true" />
                  </span>
                </DisclosureButton>
              </h3>
              <DisclosurePanel class="pt-6">
                <div class="space-y-4">
                  <div v-for="(brand, index) in brands" :key="index" class="flex gap-3">
                    <div class="flex h-5 shrink-0 items-center">
                      <div class="group grid size-4 grid-cols-1">
                        <input :id="`${brand.slug}`" :value="brand.id" :checked="selected[brand.id]" v-on:change="brandSort" v-model="selected[brand.name]" type="checkbox" class="col-start-1 row-start-1 appearance-none rounded border border-gray-300 bg-white checked:border-indigo-600 checked:bg-indigo-600 indeterminate:border-indigo-600 indeterminate:bg-indigo-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 disabled:border-gray-300 disabled:bg-gray-100 disabled:checked:bg-gray-100 forced-colors:appearance-auto" />
                        <svg class="pointer-events-none col-start-1 row-start-1 size-3.5 self-center justify-self-center stroke-white group-has-[:disabled]:stroke-gray-950/25" viewBox="0 0 14 14" fill="none">
                          <path class="opacity-0 group-has-[:checked]:opacity-100" d="M3 8L6 11L11 3.5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                          <path class="opacity-0 group-has-[:indeterminate]:opacity-100" d="M3 7H11" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                      </div>
                    </div>
                    <label :for="`${brand.slug}`" class="text-sm text-gray-600">{{ brand.name }}</label>
                  </div>
                </div>
              </DisclosurePanel>
            </Disclosure>

            <!-- Price filter -->
            <Disclosure as="div" class="border-b border-gray-200 py-6" v-slot="{ open }">
              <h3 class="-my-3 flow-root">
                <DisclosureButton class="flex w-full items-center justify-between mb-2 py-3 text-sm text-gray-400 hover:text-gray-500">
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
                    <input id="fromSlider" type="range" v-model="minPriceRange" min="0" max="1000" step="1" v-on:input="minRange" />
                    <input id="toSlider" type="range" v-model="maxPriceRange" min="0" max="1000" step="1" v-on:input="maxRange" />
                  </div>
                </div>
                <div class="flex justify-between mt-6">
                  <span class="text-gray-700">${{ minPriceRange }}</span>
                  <span class="text-gray-700">${{ maxPriceRange }}</span>
                </div>
              </DisclosurePanel>
            </Disclosure>
          </form>
          <!-- Product grid -->
          <div class="lg:col-span-3">
            <!-- Your content -->
            <div v-if="filteredProducts.length === 0" class="h-80">
              <img src="/images/no-product-1.png" alt="Product not found" class="bg-white h-full w-full object-contain lg:h-full lg:w-full" />
            </div>
            <div class="mt-1 grid grid-cols-1 gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-3 xl:gap-x-8">
              <ProductsGrid v-for="(product, index) in filteredItems" :key="index" :product="product" />
            </div>
          </div>
        </div>
      </section>
      <div class="flex items-center justify-center border-t border-gray-200 px-4 py-8 sm:px-6">
        <VueAwesomePaginate v-if="searchFilter || brandFilter.length || minPriceRange || maxPriceRange" :total-items="filteredProducts.length" :items-per-page="itemsPerPage" v-model="filteredCurrentPage" prev-button-content="Prev" next-button-content="Next" />

        <VueAwesomePaginate v-else :total-items="products.length" :items-per-page="itemsPerPage" v-model="currentPage" prev-button-content="Prev" next-button-content="Next" />
      </div>
    </main>
  </AuthenticatedLayout>

  <GuestLayout v-else>
    <div class="bg-white">
      <!-- Mobile filter dialog -->
      <main class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex items-baseline justify-between border-b border-gray-200 pb-6 pt-12">
          <h1 class="text-4xl font-bold tracking-tight text-gray-900">Products</h1>
          <!-- search bar -->
          <SearchBar v-on:search="handleSearch" />

          <!-- Dropdown filter -->
          <div>
            <div class="hidden lg:flex lg:items-center">
              <div class="space-x-6">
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
                        <MenuItem v-for="(item, index) in perPageItems" :key="index" v-slot="{ active }">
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
                          <option :class="[option.current ? 'font-medium text-gray-900' : 'text-gray-500 cursor-default', active ? 'bg-gray-100 outline-none' : '', 'block px-4 py-2 text-sm']" :value="option.value" v-on:click="dropdown">
                            {{ option.name }}
                          </option>
                        </MenuItem>
                      </div>
                    </MenuItems>
                  </transition>
                </Menu>
              </div>
            </div>
            <button type="button" class="-m-2 ml-4 p-2 text-gray-400 hover:text-gray-500 sm:ml-6 lg:hidden" v-on:click="mobileFiltersOpen = true">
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
                                  <input :id="`${brand.slug}`" :value="brand.id" :checked="selected[brand.id]" v-on:change="brandSort" v-model="selected[brand.name]" type="checkbox" class="col-start-1 row-start-1 appearance-none rounded border border-gray-300 bg-white checked:border-indigo-600 checked:bg-indigo-600 indeterminate:border-indigo-600 indeterminate:bg-indigo-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 disabled:border-gray-300 disabled:bg-gray-100 disabled:checked:bg-gray-100 forced-colors:appearance-auto" />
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
                        <DisclosurePanel class="pt-8">
                          <div class="flex flex-col">
                            <div class="relative mb-3">
                              <input id="fromSlider" type="range" v-model="minPriceRange" min="0" max="1000" step="1" v-on:input="minRange" />
                              <input id="toSlider" type="range" v-model="maxPriceRange" min="0" max="1000" step="1" v-on:input="maxRange" />
                            </div>
                          </div>
                          <div class="flex justify-between mt-6">
                            <span class="text-gray-700">${{ minPriceRange }}</span>
                            <span class="text-gray-700">${{ maxPriceRange }}</span>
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
                            <div v-for="(item, index) in perPageItems" :key="index" class="flex gap-3">
                              <div class="flex h-5 shrink-0 items-center">
                                <div class="group grid size-4 grid-cols-1">
                                  <input :id="`${item.value}`" :value="item.value" v-model="dropdownFilter" v-on:click="filteredPages" type="radio" />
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
                                  <input :id="`${item.value}`" :value="item.value" v-model="dropdownFilter" v-on:click="dropdown" type="radio" />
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

        <section aria-labelledby="products-heading" class="pb-10 pt-6">
          <h2 id="products-heading" class="sr-only">Products</h2>

          <div class="grid grid-cols-1 gap-x-8 gap-y-10 lg:grid-cols-4">
            <!-- Filters -->
            <form class="hidden -mt-6 lg:block">
              <!-- Brands filter -->
              <Disclosure as="div" class="border-b border-gray-200 py-6" v-slot="{ open }">
                <h3 class="-my-3 flow-root">
                  <DisclosureButton class="flex w-full items-center justify-between bg-white py-3 text-sm text-gray-400 hover:text-gray-500">
                    <span class="font-medium text-gray-900">Brand</span>
                    <span class="ml-6 flex items-center">
                      <PlusIcon v-if="!open" class="size-5" aria-hidden="true" />
                      <MinusIcon v-else class="size-5" aria-hidden="true" />
                    </span>
                  </DisclosureButton>
                </h3>
                <DisclosurePanel class="pt-6">
                  <div class="space-y-4">
                    <div v-for="(brand, index) in brands" :key="index" class="flex gap-3">
                      <div class="flex h-5 shrink-0 items-center">
                        <div class="group grid size-4 grid-cols-1">
                          <input :id="`${brand.slug}`" :value="brand.id" :checked="selected[brand.id]" v-on:change="brandSort" v-model="selected[brand.name]" type="checkbox" class="col-start-1 row-start-1 appearance-none rounded border border-gray-300 bg-white checked:border-indigo-600 checked:bg-indigo-600 indeterminate:border-indigo-600 indeterminate:bg-indigo-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 disabled:border-gray-300 disabled:bg-gray-100 disabled:checked:bg-gray-100 forced-colors:appearance-auto" />
                          <svg class="pointer-events-none col-start-1 row-start-1 size-3.5 self-center justify-self-center stroke-white group-has-[:disabled]:stroke-gray-950/25" viewBox="0 0 14 14" fill="none">
                            <path class="opacity-0 group-has-[:checked]:opacity-100" d="M3 8L6 11L11 3.5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            <path class="opacity-0 group-has-[:indeterminate]:opacity-100" d="M3 7H11" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                          </svg>
                        </div>
                      </div>
                      <label :for="`${brand.slug}`" class="text-sm text-gray-600">{{ brand.name }}</label>
                    </div>
                  </div>
                </DisclosurePanel>
              </Disclosure>

              <!-- Price filter -->
              <Disclosure as="div" class="border-b border-gray-200 py-6" v-slot="{ open }">
                <h3 class="-my-3 flow-root">
                  <DisclosureButton class="flex w-full items-center justify-between bg-white py-3 text-sm text-gray-400 hover:text-gray-500">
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
                      <input id="fromSlider" type="range" v-model="minPriceRange" min="0" max="1000" step="1" v-on:input="minRange" />
                      <input id="toSlider" type="range" v-model="maxPriceRange" min="0" max="1000" step="1" v-on:input="maxRange" />
                    </div>
                  </div>
                  <div class="flex justify-between mt-6">
                    <span class="text-gray-700">${{ minPriceRange }}</span>
                    <span class="text-gray-700">${{ maxPriceRange }}</span>
                  </div>
                </DisclosurePanel>
              </Disclosure>
            </form>

            <!-- Product grid -->
            <div class="lg:col-span-3">
              <!-- Your content -->
              <div v-if="filteredProducts.length === 0" class="h-80">
                <img src="/images/no-product-1.png" alt="Product not found" class="h-full w-full object-contain lg:h-full lg:w-full" />
              </div>
              <div class="mt-1 grid grid-cols-1 gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-3 xl:gap-x-8">
                <ProductsGrid v-for="(product, index) in filteredItems" :key="index" :product="product" />
              </div>
            </div>
          </div>
        </section>

        <div class="flex items-center justify-center border-t border-gray-200 bg-white px-4 py-8 sm:px-6">
          <VueAwesomePaginate v-if="searchFilter || brandFilter.length || minPriceRange || maxPriceRange" :total-items="filteredProducts.length" :items-per-page="itemsPerPage" v-model="filteredCurrentPage" prev-button-content="Prev" next-button-content="Next" />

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
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import SearchBar from './FilterSections/SearchBar.vue'
import { VueAwesomePaginate } from 'vue-awesome-paginate'
import { Dialog, DialogPanel, Disclosure, DisclosureButton, DisclosurePanel, Menu, MenuButton, MenuItem, MenuItems, TransitionChild, TransitionRoot } from '@headlessui/vue'
import { ChevronDownIcon, MinusIcon, PlusIcon, XMarkIcon } from '@heroicons/vue/24/outline'
import { FunnelIcon } from '@heroicons/vue/20/solid'

const sortOptions = [
  { name: 'Price: Low to High', value: 'low', current: false },
  { name: 'Price: High to Low', value: 'high', current: false },
]

const perPageItems = [
  { name: '3', value: 3 },
  { name: '6', value: 6 },
  { name: '9', value: 9 },
]

const props = defineProps({ products: Array, brands: Array })

const minPriceRange = ref(0)
const maxPriceRange = ref(1000)

const currentPage = ref(1)
const filteredCurrentPage = ref(1)
const itemsPerPage = ref(3)
const filteredProducts = ref([])
const selected = ref({})

const filteredPages = (e) => {
  itemsPerPage.value = parseInt(e.target.value)
}

// price filter
const minRange = () => {
  let max = parseInt(maxPriceRange.value)
  let min = parseInt(minPriceRange.value)

  if (min > max) {
    minPriceRange.value = max - 150
  }
}

const maxRange = () => {
  let max = parseInt(maxPriceRange.value)
  let min = parseInt(minPriceRange.value)

  if (max < min) {
    maxPriceRange.value = min + 150
  }
}

// serach filter
const searchFilter = ref('')

const handleSearch = (search) => {
  searchFilter.value = search
}

// dropdown filter
const dropdownFilter = ref('')

const dropdown = (filter) => {
  dropdownFilter.value = filter.target.value
}

// Brands filters
const brandFilter = ref([])

const brandSort = (e) => {
  if (brandFilter.value.includes(e.target.value)) {
    brandFilter.value.splice(brandFilter.value.indexOf(e.target.value), 1)
  } else {
    brandFilter.value.push(e.target.value)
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

  if (brandFilter.value.length) {
    const pages = Math.ceil(filteredProducts.value.length / itemsPerPage.value)
    const parseID = brandFilter.value.map((str) => {
      return parseInt(str)
    })
    products = products.filter((item) => parseID.includes(item.brand_id))

    if (pages === 0) {
      return
    }

    if (filteredProducts.value.slice(filteredStart, filteredEnd).length === 0) {
      filteredCurrentPage.value = filteredProducts.value.slice(filteredStart, filteredEnd).length - pages * -1
    }

    return filteredProducts.value.slice(filteredStart, filteredEnd)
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

  if (brandFilter.value.length) {
    const parseID = brandFilter.value.map((str) => {
      return parseInt(str)
    })
    products = products.filter((item) => parseID.includes(item.brand_id))
  }

  if (minPriceRange.value) {
    minPriceRange.value = parseInt(minPriceRange.value)
    products = products.filter((item) => item.price > minPriceRange.value)
  }

  if (maxPriceRange.value) {
    maxPriceRange.value = parseInt(maxPriceRange.value)
    products = products.filter((item) => item.price < maxPriceRange.value)
  }

  filteredProducts.value = products
})

const mobileFiltersOpen = ref(false)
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

input[type='range']::-webkit-slider-thumb {
  -webkit-appearance: none;
  pointer-events: all;
  width: 24px;
  height: 24px;
  border: 2px solid #4f46e5;
  background-color: white;
  border-radius: 50%;
  box-shadow: 0 0 0 1px #c6c6c6;
  cursor: pointer;
}

input[type='range'] {
  -webkit-appearance: none;
  appearance: none;
  height: 2px;
  width: 100%;
  position: absolute;
  background-color: #c6c6c6;
  pointer-events: none;
}

#fromSlider {
  height: 0;
  z-index: 1;
}
</style>
