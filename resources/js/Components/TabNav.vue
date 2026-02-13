<template>
  <div class="border-b border-slate-200">
    <ul class="-mb-px flex space-x-8">
      <li v-for="(tab, index) in tabs" :key="index">
        <button class="py-6 text-sm text-gray-600 hover:text-gray-700 font-medium" v-on:click="setTab(tab)" :class="{ active: tab === selected }">
          {{ tab }}
        </button>
      </li>
    </ul>
  </div>
</template>

<script setup>
defineProps({ tabs: Array, selected: String, active: Boolean })

const emit = defineEmits(['selected'])

const setTab = (tab) => {
  emit('selected', tab)
}
</script>

<style>
.active {
  color: #6366f1;
  border-bottom-width: 1px;
  border-color: #818cf8;
}
.active:hover {
  color: #4f46e5;
}
</style>
