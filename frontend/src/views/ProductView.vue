<template>
  <div class="products-page">
    <h1>Products</h1>
    <div class="filters">
      <input v-model="search" placeholder="Search products..." @input="debouncedSearch" />
      <select v-model="selectedCategory" @change="loadProducts">
        <option value="">All Categories</option>
        <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
      </select>
    </div>
    <ProductList :products="products" :loading="loading" :error="error" />
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { api } from '@/services/api'
import ProductList from '@/components/product/ProductList.vue'

const products = ref<any[]>([])
const categories = ref<any[]>([])
const loading = ref(true)
const error = ref('')
const search = ref('')
const selectedCategory = ref('')
let searchTimeout: number

onMounted(async () => {
  try {
    const [catRes, prodRes] = await Promise.all([
      api.get('/categories'),
      api.get('/products'),
    ])
    categories.value = catRes.data
    products.value = prodRes.data
  } catch (e: any) {
    error.value = e.response?.data?.message || 'Failed to load'
  } finally {
    loading.value = false
  }
})

function debouncedSearch() {
  clearTimeout(searchTimeout)
  searchTimeout = window.setTimeout(() => {
    loadProducts()
  }, 300)
}

async function loadProducts() {
  loading.value = true
  error.value = ''
  try {
    const params: any = {}
    if (search.value) params.q = search.value
    if (selectedCategory.value) params.category_id = selectedCategory.value
    const response = await api.get('/products', { params })
    products.value = response.data
  } catch (e: any) {
    error.value = e.response?.data?.message || 'Failed to load products'
  } finally {
    loading.value = false
  }
}
</script>

<style scoped>
.products-page { max-width: 1200px; margin: 0 auto; padding: 2rem; }
h1 {
  font-size: 1.5rem;
  font-weight: 700;
  color: #1e293b;
  margin-bottom: 1.5rem;
}
.filters {
  display: flex;
  gap: 1rem;
  margin-bottom: 2rem;
}
.filters input, .filters select {
  padding: 0.5rem 0.875rem;
  border: 1px solid #d1d5db;
  border-radius: 0.375rem;
  font-size: 0.9rem;
  background: #ffffff;
  transition: border-color 0.15s, box-shadow 0.15s;
}
.filters input:focus, .filters select:focus {
  outline: none;
  border-color: #4f46e5;
  box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
}
.filters input { flex: 1; }
</style>
