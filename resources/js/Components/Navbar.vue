<template>
  <!-- Blue banner -->
  <div class="bg-indigo-700">
    <div class="mx-auto flex h-10 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
      <p class="text-sm font-medium text-white">Welcome to our store!</p>
      <div class="hidden lg:flex items-center justify-end space-x-6">
        <a href="javascript:void(0)" class="text-sm font-medium text-white hover:text-gray-100"> Our locations </a>
        <span class="h-6 w-px bg-indigo-500" aria-hidden="true"></span>
        <Link :href="route('contact.index')" class="text-sm font-medium text-white hover:text-gray-100"> Contact us </Link>
      </div>
    </div>
  </div>

  <!-- Mobile nav -->
  <div class="border-b bg-white border-slate-200">
    <nav class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="flex h-16 items-center justify-between">
        <div class="flex flex-1 lg:hidden">
          <button @click="showingNavigationDropdown = !showingNavigationDropdown" class="inline-flex items-center justify-center rounded-md p-2 text-gray-400 transition duration-150 ease-in-out hover:bg-gray-100 hover:text-gray-500 focus:bg-gray-100 focus:text-gray-500 focus:outline-none">
            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
              <path :class="{ hidden: showingNavigationDropdown, 'inline-flex': !showingNavigationDropdown }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
              <path :class="{ hidden: !showingNavigationDropdown, 'inline-flex': showingNavigationDropdown }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        <!-- Logo -->
        <div class="sm:flex shrink-0 items-center">
          <Link v-if="$page.props.auth.user" :href="route('dashboard')">
            <ApplicationLogo class="block h-14 w-auto mt-2" />
          </Link>
          <Link v-else :href="route('home')">
            <ApplicationLogo class="block h-14 w-auto mt-2" />
          </Link>
        </div>

        <!-- Links -->
        <div class="flex h-16 justify-between">
          <div class="flex">
            <div class="hidden space-x-6 sm:-my-px sm:ms-10 sm:flex">
              <NavLink :href="route('products')" :active="route().current('products')"> Shop </NavLink>
              <NavLink :href="route('blogs')" :active="route().current('blogs')"> Blog </NavLink>
              <NavLink :href="route('contact.index')" :active="route().current('contact.index')"> Contact </NavLink>
            </div>
          </div>
        </div>

        <div class="flex flex-1 items-center justify-end lg:ml-auto">
          <!-- Auth Links -->
          <div class="hidden sm:ms-6 sm:flex sm:items-center">
            <div class="ml-auto flex items-center">
              <!-- Dropdown settings -->
              <div v-if="$page.props.auth.user" class="hidden lg:flex lg:flex-1 lg:items-center lg:justify-end lg:space-x-6">
                <Dropdown align="right" width="48">
                  <template #trigger>
                    <span class="inline-flex rounded-md">
                      <button type="button" class="inline-flex items-center rounded-md border border-transparent bg-white px-3 py-2 text-sm font-medium leading-4 text-gray-500 transition duration-150 ease-in-out hover:text-gray-700 focus:outline-none">
                        {{ $page.props.auth.user.name }}

                        <svg class="-me-0.5 ms-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                          <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                      </button>
                    </span>
                  </template>

                  <template #content>
                    <DropdownLink :href="route('profile.edit')"> Profile </DropdownLink>
                    <DropdownLink :href="route('orders')"> Orders </DropdownLink>
                    <DropdownLink :href="route('logout')" method="post" as="button" class="border-t"> Log Out </DropdownLink>
                  </template>
                </Dropdown>
              </div>

              <div v-else class="hidden lg:flex lg:flex-1 lg:items-center lg:justify-end lg:space-x-6">
                <Link :href="route('login')" class="text-sm font-medium text-gray-700 hover:text-gray-800">Sign in</Link>
                <span class="h-6 w-px bg-gray-200" aria-hidden="true" />
                <Link :href="route('register')" class="text-sm font-medium text-gray-700 hover:text-gray-800">Create account</Link>
              </div>
            </div>
          </div>

          <!-- Search -->
          <SearchModal />

          <!-- Cart -->
          <div class="ml-4 flow-root lg:ml-6">
            <Link :href="route('cart')" class="flex items-center gap-1 mr-3 font-medium text-gray-500 text-sm hover:text-gray-600">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
              </svg>
              <span v-if="$page.props.cart.data.count > 0" class="text-indigo-500 hover:text-indigo-600">
                <span class="inline-flex items-center -ml-1 rounded-full bg-red-100 px-2.5 py-1 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/10">
                  {{ $page.props.cart.data.count }}
                </span>
              </span>
            </Link>
          </div>
        </div>
      </div>

      <!-- Responsive Navigation Menu -->
      <div :class="{ block: showingNavigationDropdown, hidden: !showingNavigationDropdown }" class="lg:hidden mb-4 border-b">
        <div class="space-y-1 pb-3 pt-2 sm:hidden">
          <ResponsiveNavLink :href="route('products')" :active="route().current('products')"> Shop </ResponsiveNavLink>
          <ResponsiveNavLink :href="route('blogs')" :active="route().current('blogs')"> Blog </ResponsiveNavLink>
          <ResponsiveNavLink :href="route('contact.index')" :active="route().current('contact.index')"> Contact </ResponsiveNavLink>
        </div>

        <!-- Authentication links -->
        <div class="border-t border-gray-200 pb-1 pt-4">
          <!-- Dropdown settings -->
          <div v-if="$page.props.auth.user">
            <div class="px-4">
              <div class="text-base font-medium text-gray-800">
                {{ $page.props.auth.user.name }}
              </div>
              <div class="text-sm font-medium text-gray-500">
                {{ $page.props.auth.user.email }}
              </div>
            </div>

            <div class="mt-3 space-y-1">
              <ResponsiveNavLink :href="route('profile.edit')"> Profile </ResponsiveNavLink>
              <ResponsiveNavLink :href="route('orders')"> Orders </ResponsiveNavLink>
              <ResponsiveNavLink :href="route('logout')" method="post" as="button"> Log Out </ResponsiveNavLink>
            </div>
          </div>

          <div v-else class="space-y-1">
            <ResponsiveNavLink :href="route('login')"> Sign in </ResponsiveNavLink>
            <ResponsiveNavLink :href="route('register')"> Create account </ResponsiveNavLink>
          </div>
        </div>
      </div>
    </nav>
  </div>
</template>

<script setup>
import { ref } from 'vue'

import ApplicationLogo from '@/Components/ApplicationLogo.vue'
import Dropdown from '@/Components/Dropdown.vue'
import DropdownLink from '@/Components/DropdownLink.vue'
import NavLink from '@/Components/NavLink.vue'
import ResponsiveNavLink from '@/Components/ResponsiveNavLink.vue'
import { Link } from '@inertiajs/vue3'
import SearchModal from '@/Pages/SearchModal.vue'

const showingNavigationDropdown = ref(false)
</script>
