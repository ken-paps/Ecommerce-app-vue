<template>
  <div v-if="isSelected">
    <slot />
  </div>
</template>
<script setup>
defineProps({ isSelected: Boolean })
</script>
