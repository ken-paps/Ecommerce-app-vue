<template>
  <div class="min-h-screen bg-gray-100">
    <Navbar />

    <!-- Page Heading -->
    <header class="bg-white shadow" v-if="$slots.header">
      <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        <slot name="header" />
      </div>
    </header>

    <!-- Page Content -->
    <main>
      <div class="shadow-sm">
        <div class="w-full text-gray-900"></div>
        <slot />
      </div>
    </main>
    <Footer />
  </div>
</template>

<script setup>
import Footer from '@/Components/Footer.vue'
import Navbar from '@/Components/Navbar.vue'
</script>
