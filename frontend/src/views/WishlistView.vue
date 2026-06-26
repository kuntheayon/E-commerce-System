<template>
  <div class="wishlist-page">
    <h1>My Wishlist</h1>
    <div v-if="loading" class="loading-state">Loading wishlist...</div>
    <div v-else-if="error" class="error-state">{{ error }}</div>
    <div v-else-if="items.length === 0" class="empty-state">Your wishlist is empty.</div>
    <div v-else class="grid">
      <ProductCard v-for="product in items" :key="product.id" :product="product" />
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { api } from '@/services/api'
import ProductCard from '@/components/product/ProductCard.vue'

const items = ref<any[]>([])
const loading = ref(true)
const error = ref('')

onMounted(async () => {
  try {
    const response = await api.get('/wishlist')
    items.value = response.data
  } catch (e: any) {
    error.value = e.response?.data?.message || 'Failed to load wishlist'
  } finally {
    loading.value = false
  }
})
</script>

<style scoped>
.wishlist-page {
  max-width: 1200px;
  margin: 0 auto;
  padding: 2rem;
}
h1 {
  font-size: 1.5rem;
  font-weight: 700;
  color: #1e293b;
  margin-bottom: 1.5rem;
}
.loading-state, .empty-state {
  text-align: center;
  padding: 3rem;
  color: #64748b;
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 0.75rem;
}
.error-state {
  text-align: center;
  padding: 2rem;
  color: #dc2626;
  background: #fef2f2;
  border: 1px solid #fecaca;
  border-radius: 0.75rem;
}
.grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 1.5rem; }
</style>
