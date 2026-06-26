<template>
  <div class="home">
    <div class="hero">
      <h1>Welcome to Online Shop</h1>
      <p class="subtitle">Discover amazing products at great prices</p>
    </div>
    <ProductList :products="products" :loading="loading" :error="error" />
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { api } from '@/services/api'
import ProductList from '@/components/product/ProductList.vue'

const products = ref<any[]>([])
const loading = ref(true)
const error = ref('')

onMounted(async () => {
  try {
    const response = await api.get('/products')
    products.value = response.data
  } catch (e: any) {
    error.value = e.response?.data?.message || 'Failed to load products'
  } finally {
    loading.value = false
  }
})
</script>

<style scoped>
.home {
  text-align: center;
}
.hero {
  padding: 2rem 0 1rem;
}
h1 {
  font-size: 2.5rem;
  font-weight: 800;
  color: #1e293b;
  margin-bottom: 0.5rem;
}
.subtitle {
  color: #64748b;
  font-size: 1.125rem;
  margin-bottom: 2rem;
}
</style>
