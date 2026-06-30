<template>
  <div class="products-page">
    <div class="filter-bar">
      <div class="filter-primary">
        <h1 class="page-title">Products</h1>
        <p class="page-subtitle">{{ products.length || 'Loading' }} products found</p>
      </div>
      <div class="filter-actions">
        <div class="search-input-wrap">
          <svg class="search-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="8"></circle>
            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
          </svg>
          <input v-model="search" :placeholder="searchPlaceholder" @input="debouncedSearch" class="search-input" />
          <button v-if="search" @click="clearSearch" class="search-clear">✕</button>
        </div>
        <select v-model="selectedCategory" @change="loadProducts" class="filter-select">
          <option value="">All Categories</option>
          <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
        </select>
        <select v-model="sortBy" @change="loadProducts" class="filter-select">
          <option value="">Sort By</option>
          <option value="price_asc">Price: Low to High</option>
          <option value="price_desc">Price: High to Low</option>
          <option value="newest">Newest First</option>
          <option value="name_asc">Name: A-Z</option>
        </select>
      </div>
    </div>
    <ProductList :products="products" :loading="loading" :error="error" />
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { api } from '@/services/api'
import ProductList from '@/components/product/ProductList.vue'

const products = ref<any[]>([])
const categories = ref<any[]>([])
const loading = ref(true)
const error = ref('')
const search = ref('')
const selectedCategory = ref('')
const sortBy = ref('')
let searchTimeout: number

const searchPlaceholder = computed(() => (loading.value ? 'Loading...' : 'Search products...'))

onMounted(async () => {
   try {
     const [catRes, prodRes] = await Promise.all([
       api.get('/categories'),
       api.get('/products'),
     ])
     categories.value = catRes.data
     products.value = prodRes.data
   } catch (e: any) {
     console.error('API Error:', e.response?.data || e.message)
     error.value = e.response?.data?.message || e.message || 'Failed to load'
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

function clearSearch() {
  search.value = ''
  loadProducts()
}

async function loadProducts() {
  loading.value = true
  error.value = ''
  try {
    const params: any = {}
    if (search.value) params.q = search.value
    if (selectedCategory.value) params.category_id = selectedCategory.value
    if (sortBy.value) params.sort = sortBy.value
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
.products-page {
  max-width: 1280px;
  margin: 0 auto;
  padding: 2rem 1.5rem;
}

.page-title {
  font-size: 1.75rem;
  font-weight: 700;
  letter-spacing: -0.02em;
  margin-bottom: 0.25rem;
}

.page-subtitle {
  font-size: 0.875rem;
  color: var(--color-text-muted);
}

.filter-bar {
  display: flex;
  flex-direction: column;
  gap: 1.25rem;
  margin-bottom: 2.5rem;
  padding-bottom: 1.5rem;
  border-bottom: 1px solid var(--color-border);
}

.filter-primary {
  display: flex;
  align-items: baseline;
  gap: 1rem;
}

.filter-actions {
  display: flex;
  gap: 0.75rem;
  flex-wrap: wrap;
}

.search-input-wrap {
  position: relative;
  flex: 1;
  min-width: 220px;
}

.search-icon {
  position: absolute;
  left: 0.875rem;
  top: 50%;
  transform: translateY(-50%);
  color: var(--color-text-muted);
  pointer-events: none;
}

.search-input {
  width: 100%;
  padding: 0.625rem 2.5rem 0.625rem 2.75rem;
  border: 1px solid var(--color-border);
  border-radius: var(--radius-lg);
  background: var(--color-surface);
  font-size: 0.9rem;
  color: var(--color-text);
  transition: border-color var(--transition), box-shadow var(--transition);
}

.search-input:focus {
  outline: none;
  border-color: var(--color-primary);
  box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.12);
}

.search-input::placeholder {
  color: var(--color-text-muted);
}

.search-clear {
  position: absolute;
  right: 0.625rem;
  top: 50%;
  transform: translateY(-50%);
  width: 22px;
  height: 22px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 0.7rem;
  color: var(--color-text-muted);
  background: var(--color-bg);
  border-radius: 50%;
  transition: color var(--transition);
}

.search-clear:hover {
  color: var(--color-text-secondary);
}

.filter-select {
  padding: 0.625rem 2.25rem 0.625rem 0.875rem;
  border: 1px solid var(--color-border);
  border-radius: var(--radius-lg);
  background: var(--color-surface);
  font-size: 0.9rem;
  color: var(--color-text);
  appearance: none;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%2394a3b8' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
  background-repeat: no-repeat;
  background-position: right 0.625rem center;
  cursor: pointer;
  transition: border-color var(--transition), box-shadow var(--transition);
  min-width: 160px;
}

.filter-select:focus {
  outline: none;
  border-color: var(--color-primary);
  box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.12);
}

@media (max-width: 640px) {
  .filter-actions {
    flex-direction: column;
  }
  .filter-select {
    width: 100%;
  }
}
</style>
