<template>
  <div class="wishlist-page">
    <div class="page-header">
      <div>
        <h1 class="page-title">My Wishlist</h1>
        <p class="page-subtitle">{{ items.length }} saved items</p>
      </div>
    </div>

    <div v-if="loading" class="list-grid">
      <div v-for="n in 8" :key="n" class="skeleton-card">
        <div class="skeleton-image"></div>
        <div class="skeleton-body">
          <div class="skeleton-line skeleton-line-sm"></div>
          <div class="skeleton-line skeleton-line-md"></div>
          <div class="skeleton-line skeleton-line-lg"></div>
        </div>
      </div>
    </div>
    <div v-else-if="error" class="error-state">
      <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="12" cy="12" r="10"></circle>
        <line x1="15" y1="9" x2="9" y2="15"></line>
        <line x1="9" y1="9" x2="15" y2="15"></line>
      </svg>
      <p>{{ error }}</p>
      <button @click="loadWishlist" class="btn btn-secondary btn-sm">Try Again</button>
    </div>
    <div v-else-if="items.length === 0" class="empty-state-lg">
      <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
      </svg>
      <h3>Your wishlist is empty</h3>
      <p>Save items you love by clicking the heart icon on any product.</p>
      <router-link to="/products" class="btn btn-primary">Discover Products</router-link>
    </div>
    <div v-else class="list-grid">
      <div v-for="product in items" :key="product.id" class="wishlist-card">
        <ProductCard :product="product" />
        <button @click="removeFromWishlist(product.id)" class="remove-btn" title="Remove from wishlist">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="3 6 5 6 21 6"></polyline>
            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
            <line x1="10" y1="11" x2="10" y2="17"></line>
            <line x1="14" y1="11" x2="14" y2="17"></line>
          </svg>
        </button>
      </div>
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

async function loadWishlist() {
  loading.value = true
  error.value = ''
  try {
    const response = await api.get('/wishlist')
    items.value = response.data
  } catch (e: any) {
    error.value = e.response?.data?.message || 'Failed to load wishlist'
  } finally {
    loading.value = false
  }
}

async function removeFromWishlist(id: number) {
  try {
    await api.delete(`/wishlist/${id}`)
    items.value = items.value.filter((p: any) => p.id !== id)
  } catch (e: any) {
    alert(e.response?.data?.message || 'Failed to remove')
  }
}
</script>

<style scoped>
.page-header {
  margin-bottom: 2rem;
}

.page-title {
  font-size: 1.75rem;
  font-weight: 700;
  letter-spacing: -0.025em;
  margin-bottom: 0.25rem;
}

.page-subtitle {
  font-size: 0.95rem;
  color: var(--color-text-muted);
}

.list-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
  gap: 1.5rem;
}

.error-state, .empty-state-lg {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 0.75rem;
  padding: 4rem 2rem;
  color: var(--color-text-muted);
  text-align: center;
}

.error-state {
  background: var(--color-error-light);
  border-radius: var(--radius-xl);
}

.error-state p {
  color: var(--color-error);
  font-weight: 500;
}

.empty-state-lg {
  background: var(--color-surface);
  border: 1px solid var(--color-border);
  border-radius: var(--radius-xl);
}

.empty-state-lg h3 {
  font-size: 1.25rem;
  font-weight: 700;
  color: var(--color-text);
}

.empty-state-lg p {
  font-size: 0.9rem;
  margin-bottom: 1rem;
  max-width: 300px;
}

.wishlist-card {
  position: relative;
}

.remove-btn {
  position: absolute;
  top: 0.5rem;
  right: 0.5rem;
  z-index: 10;
  width: 32px;
  height: 32px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: rgba(255, 255, 255, 0.95);
  backdrop-filter: blur(8px);
  border: 1px solid var(--color-border);
  border-radius: 50%;
  color: var(--color-text-muted);
  box-shadow: var(--shadow-sm);
  transition: all var(--transition);
}

.remove-btn:hover {
  color: var(--color-error);
  border-color: var(--color-error);
  background: var(--color-error-light);
  box-shadow: var(--shadow);
  transform: scale(1.1);
}

.btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-weight: 600;
  font-family: inherit;
  transition: all var(--transition);
  border: none;
  cursor: pointer;
  text-decoration: none;
  white-space: nowrap;
}

.btn-sm {
  padding: 0.5rem 1rem;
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

.btn-secondary {
  background: var(--color-surface);
  color: var(--color-text);
  border: 1px solid var(--color-border);
}

.btn-secondary:hover {
  border-color: var(--color-primary);
  color: var(--color-primary);
  background: var(--color-primary-light);
}
</style>
