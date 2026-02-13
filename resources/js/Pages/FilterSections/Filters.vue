<template>
  <!-- Categories filter -->
  <Disclosure as="div" class="border-b border-gray-200 py-6" v-slot="{ open }">
    <h3 class="-my-3 flow-root">
      <DisclosureButton v-if="$page.props.auth.user" class="flex w-full items-center justify-between bg-gray-100 py-3 text-sm text-gray-400 hover:text-gray-500">
        <span class="font-medium text-gray-900">Category</span>
        <span class="ml-6 flex items-center">
          <PlusIcon v-if="!open" class="size-5" aria-hidden="true" />
          <MinusIcon v-else class="size-5" aria-hidden="true" />
        </span>
      </DisclosureButton>
      <DisclosureButton v-else class="flex w-full items-center justify-between bg-white py-3 text-sm text-gray-400 hover:text-gray-500">
        <span class="font-medium text-gray-900">Category</span>
        <span class="ml-6 flex items-center">
          <PlusIcon v-if="!open" class="size-5" aria-hidden="true" />
          <MinusIcon v-else class="size-5" aria-hidden="true" />
        </span>
      </DisclosureButton>
    </h3>
    <DisclosurePanel class="pt-6">
      <div class="space-y-4">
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
          <label :for="`${category.slug}`" class="text-sm text-gray-600">{{ category.name }}</label>
        </div>
      </div>
    </DisclosurePanel>
  </Disclosure>

  <!-- Brands filter -->
  <Disclosure as="div" class="border-b border-gray-200 py-6" v-slot="{ open }">
    <h3 class="-my-3 flow-root">
      <DisclosureButton v-if="$page.props.auth.user" class="flex w-full items-center justify-between bg-gray-100 py-3 text-sm text-gray-400 hover:text-gray-500">
        <span class="font-medium text-gray-900">Brand</span>
        <span class="ml-6 flex items-center">
          <PlusIcon v-if="!open" class="size-5" aria-hidden="true" />
          <MinusIcon v-else class="size-5" aria-hidden="true" />
        </span>
      </DisclosureButton>
      <DisclosureButton v-else class="flex w-full items-center justify-between bg-white py-3 text-sm text-gray-400 hover:text-gray-500">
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
              <input :id="`${brand.slug}`" :value="brand.id" :checked="selected[brand.id]" v-on:change="brandsArray" v-model="selected[brand.name]" type="checkbox" class="col-start-1 row-start-1 appearance-none rounded border border-gray-300 bg-white checked:border-indigo-600 checked:bg-indigo-600 indeterminate:border-indigo-600 indeterminate:bg-indigo-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 disabled:border-gray-300 disabled:bg-gray-100 disabled:checked:bg-gray-100 forced-colors:appearance-auto" />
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
      <DisclosureButton v-if="$page.props.auth.user" class="flex w-full items-center justify-between bg-gray-100 py-3 text-sm text-gray-400 hover:text-gray-500">
        <span class="font-medium text-gray-900">Price</span>
        <span class="ml-6 flex items-center">
          <PlusIcon v-if="!open" class="size-5" aria-hidden="true" />
          <MinusIcon v-else class="size-5" aria-hidden="true" />
        </span>
      </DisclosureButton>
      <DisclosureButton v-else class="flex w-full items-center justify-between bg-white py-3 text-sm text-gray-400 hover:text-gray-500">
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
</template>

<script setup>
import { Disclosure, DisclosureButton, DisclosurePanel } from '@headlessui/vue'
import { MinusIcon, PlusIcon } from '@heroicons/vue/24/outline'
import { ref } from 'vue'

const props = defineProps({ brands: Array, categories: Array, minPriceRange: Number, maxPriceRange: Number })

const minimum = ref(0)
const maximum = ref(1000)

const selected = ref({})

const emit = defineEmits(['brandsArray', 'categoriesArray', 'update:minPriceRange', 'update:maxPriceRange'])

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

const brandsArray = (e) => {
  emit('brandsArray', [e.target.value, e.target.checked])
}

const categoriesArray = (e) => {
  emit('categoriesArray', [e.target.value, e.target.checked])
}
</script>

<style>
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
