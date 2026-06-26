<template>
  <div class="product-list">
    <div v-if="loading">Loading...</div>
    <div v-else-if="error" class="error">{{ error }}</div>
    <div v-else class="grid">
      <ProductCard v-for="product in products" :key="product.id" :product="product" />
    </div>
  </div>
</template>

<script setup lang="ts">
import ProductCard from './ProductCard.vue'

const props = defineProps<{
  products: any[]
  loading?: boolean
  error?: string
}>()

</script>

<style scoped>
.grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 1.5rem; }
.error { color: #dc2626; text-align: center; padding: 2rem; }
</style>
