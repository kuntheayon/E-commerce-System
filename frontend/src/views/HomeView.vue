<template>
  <div class="home">
    <section class="hero">
      <div class="hero-bg"></div>
      <div class="hero-content">
        <p class="hero-eyebrow">Welcome to</p>
        <h1 class="hero-title">Discover Amazing<br>Products</h1>
        <p class="hero-subtitle">Shop the latest trends with unbeatable prices and fast delivery.</p>
        <div class="hero-search">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="8"></circle>
            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
          </svg>
          <input
            v-model="searchQuery"
            type="text"
            placeholder="Search products..."
            @input="onSearchInput"
          />
        </div>
        <div class="hero-actions">
          <router-link to="/products" class="btn btn-primary btn-lg">
            Browse Products
          </router-link>
          <router-link to="/products" class="btn btn-ghost">
            View Deals
          </router-link>
        </div>
      </div>
      <div class="hero-stats">
        <div class="stat">
          <span class="stat-number">2K+</span>
          <span class="stat-label">Products</span>
        </div>
        <div class="stat">
          <span class="stat-number">10K+</span>
          <span class="stat-label">Customers</span>
        </div>
        <div class="stat">
          <span class="stat-number">99%</span>
          <span class="stat-label">Satisfaction</span>
        </div>
      </div>
    </section>

    <section class="featured-section">
      <div class="section-header">
        <div>
          <h2 class="section-title">Featured Products</h2>
          <p class="section-subtitle">Handpicked products just for you</p>
        </div>
        <router-link to="/products" class="btn btn-ghost btn-sm">
          View All
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="9 18 15 12 9 6"></polyline>
          </svg>
        </router-link>
      </div>
      <ProductList :products="products" :loading="loading" :error="error" />
    </section>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { api } from '@/services/api'
import ProductList from '@/components/product/ProductList.vue'

const router = useRouter()
const products = ref<any[]>([])
const loading = ref(true)
const error = ref('')
const searchQuery = ref('')
let searchTimeout: number

onMounted(async () => {
  try {
    const response = await api.get('/products')
    products.value = response.data.slice(0, 8)
  } catch (e: any) {
    error.value = e.response?.data?.message || 'Failed to load products'
  } finally {
    loading.value = false
  }
})

function onSearchInput() {
  clearTimeout(searchTimeout)
  searchTimeout = window.setTimeout(() => {
    if (searchQuery.value.trim()) {
      router.push({ path: '/products', query: { q: searchQuery.value } })
    }
  }, 500)
}
</script>

<style scoped>
.hero {
  position: relative;
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
  padding: 5rem 1.5rem 4rem;
  margin: 0 -1.5rem;
  background: linear-gradient(135deg, #eef2ff 0%, #e0e7ff 30%, #c7d2fe 100%);
  overflow: hidden;
}

.hero-bg {
  position: absolute;
  inset: 0;
  background-image: radial-gradient(circle at 20% 50%, rgba(79, 70, 229, 0.08) 0%, transparent 50%),
                    radial-gradient(circle at 80% 20%, rgba(99, 102, 241, 0.06) 0%, transparent 40%),
                    radial-gradient(circle at 60% 80%, rgba(139, 92, 246, 0.05) 0%, transparent 40%);
}

.hero-content {
  position: relative;
  max-width: 700px;
  z-index: 1;
}

.hero-eyebrow {
  display: inline-block;
  padding: 0.375rem 0.875rem;
  background: rgba(79, 70, 229, 0.1);
  color: var(--color-primary);
  font-size: 0.75rem;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  border-radius: 9999px;
  margin-bottom: 1rem;
}

.hero-title {
  font-size: clamp(2rem, 5vw, 3.5rem);
  font-weight: 800;
  color: var(--color-text);
  letter-spacing: -0.03em;
  line-height: 1.1;
  margin-bottom: 1rem;
}

.hero-subtitle {
  font-size: 1.125rem;
  color: var(--color-text-secondary);
  max-width: 500px;
  margin: 0 auto 2rem;
  line-height: 1.6;
}

.hero-search {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  max-width: 480px;
  width: 100%;
  margin: 0 auto 1.5rem;
  padding: 0.625rem 1rem;
  background: var(--color-surface);
  border: 1px solid var(--color-border);
  border-radius: 9999px;
  box-shadow: var(--shadow-sm);
  transition: box-shadow var(--transition), border-color var(--transition);
}

.hero-search:focus-within {
  border-color: var(--color-primary);
  box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15), var(--shadow);
}

.hero-search svg {
  color: var(--color-text-muted);
  flex-shrink: 0;
}

.hero-search input {
  flex: 1;
  border: none;
  outline: none;
  background: transparent;
  font-size: 0.95rem;
  color: var(--color-text);
}

.hero-search input::placeholder {
  color: var(--color-text-muted);
}

.hero-actions {
  display: flex;
  gap: 0.75rem;
  justify-content: center;
  flex-wrap: wrap;
}

.hero-stats {
  display: flex;
  gap: 3rem;
  margin-top: 4rem;
  padding-top: 2rem;
  border-top: 1px solid rgba(79, 70, 229, 0.15);
  position: relative;
  z-index: 1;
}

.stat {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 0.25rem;
}

.stat-number {
  font-size: 1.5rem;
  font-weight: 700;
  color: var(--color-primary);
}

.stat-label {
  font-size: 0.8rem;
  color: var(--color-text-muted);
  text-transform: uppercase;
  letter-spacing: 0.05em;
  font-weight: 500;
}

.featured-section {
  max-width: 1280px;
  margin: 0 auto;
  padding: 4rem 1.5rem;
}

.section-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-end;
  margin-bottom: 2rem;
}

.section-title {
  font-size: 1.75rem;
  font-weight: 700;
  letter-spacing: -0.02em;
  margin-bottom: 0.25rem;
}

.section-subtitle {
  font-size: 0.95rem;
  color: var(--color-text-muted);
}

.btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 0.5rem;
  font-weight: 600;
  font-family: inherit;
  transition: all var(--transition);
  border: none;
  cursor: pointer;
  text-decoration: none;
  white-space: nowrap;
}

.btn-lg {
  padding: 0.875rem 2rem;
  font-size: 0.95rem;
  border-radius: var(--radius-xl);
}

.btn-sm {
  padding: 0.5rem 0.875rem;
  font-size: 0.8rem;
  border-radius: var(--radius);
}

.btn-primary {
  background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-primary-dark) 100%);
  color: #fff;
  box-shadow: 0 1px 2px rgba(79, 70, 229, 0.3);
}

.btn-primary:hover {
  box-shadow: 0 8px 20px rgba(79, 70, 229, 0.35);
  transform: translateY(-2px);
  color: #fff;
}

.btn-ghost {
  color: var(--color-text-secondary);
  background: transparent;
}

.btn-ghost:hover {
  background: var(--color-surface);
  color: var(--color-text);
  box-shadow: var(--shadow-sm);
}

@media (max-width: 640px) {
  .hero {
    padding: 3rem 1rem 2.5rem;
  }
  .hero-stats {
    gap: 1.5rem;
    margin-top: 2.5rem;
  }
  .stat-number {
    font-size: 1.25rem;
  }
  .featured-section {
    padding: 2.5rem 1rem;
  }
  .section-header {
    flex-direction: column;
    align-items: flex-start;
    gap: 0.5rem;
  }
}
</style>
