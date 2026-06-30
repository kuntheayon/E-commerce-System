<template>
  <div class="product-detail">
    <div v-if="loading" class="loading-wrapper">
      <div class="spinner"></div>
      <p>Loading product...</p>
    </div>
    <div v-else-if="error" class="error-block">
      <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="12" cy="12" r="10"></circle>
        <line x1="12" y1="8" x2="12" y2="12"></line>
        <line x1="12" y1="16" x2="12.01" y2="16"></line>
      </svg>
      <p>{{ error }}</p>
      <router-link to="/products" class="btn btn-primary">Browse Products</router-link>
    </div>
    <div v-else class="detail-layout">
      <div class="detail-gallery">
        <div class="main-image-wrap">
          <img
            v-if="activeImage"
            :src="activeImage"
            :alt="product.name"
            class="main-image"
            @error="handleImageError"
          />
          <div v-else class="image-placeholder-lg">
            <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
              <circle cx="8.5" cy="8.5" r="1.5"></circle>
              <polyline points="21 15 16 10 5 21"></polyline>
            </svg>
            <span>No Image Available</span>
          </div>
          <button v-if="isInWishlist" @click="toggleWishlist" class="wishlist-badge" title="Remove from wishlist">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2">
              <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
            </svg>
          </button>
        </div>
        <div v-if="images.length > 1" class="thumbnail-strip">
          <button
            v-for="(img, idx) in images"
            :key="idx"
            :class="['thumb', { active: activeImage === img }]"
            @click="activeImage = img"
          >
            <img :src="img" :alt="`${product.name} ${idx + 1}`" @error="handleThumbError(idx)" />
          </button>
        </div>
      </div>

      <div class="detail-info">
        <div class="info-header">
          <h1 class="detail-title">{{ product.name }}</h1>
          <span class="detail-category" v-if="product.category">{{ product.category.name }}</span>
        </div>
        <p class="detail-price">${{ formatPrice(product.price) }}</p>
        <div class="stock-badge" :class="product.stock > 0 ? 'in-stock' : 'out-of-stock'">
          <span class="stock-dot"></span>
          {{ product.stock > 0 ? `In Stock (${product.stock} available)` : 'Out of Stock' }}
        </div>
        <p class="detail-description">{{ product.description }}</p>
        <div class="detail-actions">
          <button
            @click="addToCart"
            :disabled="product.stock <= 0 || addingToCart"
            class="btn btn-primary btn-lg btn-add"
          >
            <span v-if="addingToCart" class="spinner-sm"></span>
            {{ addingToCart ? 'Adding...' : product.stock > 0 ? 'Add to Cart' : 'Out of Stock' }}
          </button>
          <button @click="toggleWishlist" :class="['btn', 'btn-wishlist-toggle', { active: isInWishlist }]">
            <svg width="18" height="18" viewBox="0 0 24 24" :fill="isInWishlist ? 'currentColor' : 'none'" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
            </svg>
            {{ isInWishlist ? 'Saved to Wishlist' : 'Add to Wishlist' }}
          </button>
        </div>
        <div class="detail-meta">
          <div class="meta-item"><span class="meta-label">SKU</span><span class="meta-value">#{{ product.id }}</span></div>
          <div class="meta-item"><span class="meta-label">Category</span><span class="meta-value">{{ product.category?.name || 'N/A' }}</span></div>
        </div>
      </div>
    </div>

    <section v-if="!loading && reviews.length > 0" class="reviews-section">
      <h2 class="section-title">Customer Reviews</h2>
      <div class="reviews-grid">
        <div v-for="review in reviews" :key="review.id" class="review-card">
          <div class="review-header">
            <div class="reviewer-avatar">{{ review.user?.name?.[0] || '?' }}</div>
            <div>
              <strong class="reviewer-name">{{ review.user?.name || 'Anonymous' }}</strong>
              <div class="review-rating">{{ '★'.repeat(review.rating) }}{{ '☆'.repeat(5 - review.rating) }}</div>
            </div>
          </div>
          <p v-if="review.comment" class="review-text">{{ review.comment }}</p>
        </div>
      </div>
    </section>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import { api } from '@/services/api'
import { useAuthStore } from '@/stores/auth'

const route = useRoute()
const authStore = useAuthStore()
const product = ref<any>({})
const reviews = ref<any[]>([])
const wishlist = ref<any[]>([])
const loading = ref(true)
const error = ref('')
const addingToCart = ref(false)
const thumbErrors = ref<boolean[]>([])

const activeImage = ref('')
const isInWishlist = computed(() => wishlist.value.some((w: any) => w.id === product.value.id))

const images = computed(() => {
  const imgs: string[] = []
  if (product.value.image_url) imgs.push(product.value.image_url)
  if (product.value.primary_image?.image_url && product.value.primary_image.image_url !== product.value.image_url) {
    imgs.push(product.value.primary_image.image_url)
  }
  if (product.value.images) {
    product.value.images.forEach((img: any) => {
      if (img.image_url && !imgs.includes(img.image_url)) imgs.push(img.image_url)
    })
  }
  return imgs
})

onMounted(async () => {
  try {
    const [productRes, reviewsRes] = await Promise.all([
      api.get(`/products/${route.params.id}`),
      api.get(`/products/${route.params.id}/reviews`),
    ])
    product.value = productRes.data
    reviews.value = reviewsRes.data
    if (images.value.length > 0) activeImage.value = images.value[0]
    thumbErrors.value = new Array(images.value.length).fill(false)
    if (authStore.isAuthenticated) {
      const wRes = await api.get('/wishlist')
      wishlist.value = wRes.data
    }
  } catch (e: any) {
    error.value = e.response?.data?.message || 'Failed to load product'
  } finally {
    loading.value = false
  }
})

async function addToCart() {
  addingToCart.value = true
  try {
    await api.post('/cart', { product_id: product.value.id, quantity: 1, price: product.value.price })
  } catch (e: any) {
    alert(e.response?.data?.message || 'Failed to add to cart')
  } finally {
    addingToCart.value = false
  }
}

async function toggleWishlist() {
  try {
    if (isInWishlist.value) {
      await api.delete(`/wishlist/${product.value.id}`)
      wishlist.value = wishlist.value.filter((w: any) => w.id !== product.value.id)
    } else {
      await api.post('/wishlist', { product_id: product.value.id })
      wishlist.value = [...wishlist.value, product.value]
    }
  } catch (e: any) {
    alert(e.response?.data?.message || 'Failed to update wishlist')
  }
}

function handleImageError() {
  const validImgs = images.value.filter((img, idx) => !thumbErrors.value[idx])
  activeImage.value = validImgs[0] || ''
}

function handleThumbError(idx: number) {
  thumbErrors.value[idx] = true
}

function formatPrice(price: number) {
  return Number(price).toFixed(2)
}
</script>

<style scoped>
.product-detail {
  max-width: 1280px;
  margin: 0 auto;
  padding: 2rem 1.5rem;
}

.loading-wrapper {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 1rem;
  padding: 6rem;
  color: var(--color-text-muted);
}

.spinner {
  width: 36px;
  height: 36px;
  border: 3px solid var(--color-border);
  border-top-color: var(--color-primary);
  border-radius: 50%;
  animation: spin 0.8s linear infinite;
}

@keyframes spin {
  to { transform: rotate(360deg); }
}

.error-block {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 1rem;
  padding: 4rem;
  color: var(--color-error);
  text-align: center;
}

.detail-layout {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 3rem;
  align-items: start;
}

.detail-gallery {
  position: sticky;
  top: 80px;
}

.main-image-wrap {
  position: relative;
  border-radius: var(--radius-xl);
  overflow: hidden;
  background: var(--color-bg);
  border: 1px solid var(--color-border);
}

.main-image {
  width: 100%;
  aspect-ratio: 1;
  object-fit: cover;
  transition: opacity 0.2s;
}

.image-placeholder-lg {
  width: 100%;
  aspect-ratio: 1;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 0.75rem;
  color: var(--color-text-muted);
  background: var(--color-bg);
}

.wishlist-badge {
  position: absolute;
  top: 1rem;
  right: 1rem;
  width: 40px;
  height: 40px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: rgba(255, 255, 255, 0.95);
  backdrop-filter: blur(8px);
  border: 1px solid var(--color-border);
  border-radius: 50%;
  color: var(--color-error);
  box-shadow: var(--shadow-md);
  transition: transform var(--transition);
}

.wishlist-badge:hover {
  transform: scale(1.1);
}

.thumbnail-strip {
  display: flex;
  gap: 0.75rem;
  margin-top: 0.75rem;
}

.thumb {
  width: 72px;
  height: 72px;
  padding: 3px;
  border: 2px solid var(--color-border);
  border-radius: var(--radius);
  background: var(--color-surface);
  cursor: pointer;
  overflow: hidden;
  transition: border-color var(--transition);
}

.thumb.active, .thumb:hover {
  border-color: var(--color-primary);
}

.thumb img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  border-radius: 4px;
}

.detail-info {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.info-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  gap: 1rem;
}

.detail-title {
  font-size: 1.75rem;
  font-weight: 700;
  letter-spacing: -0.025em;
  line-height: 1.25;
}

.detail-category {
  flex-shrink: 0;
  padding: 0.35rem 0.75rem;
  background: var(--color-primary-light);
  color: var(--color-primary);
  font-size: 0.75rem;
  font-weight: 600;
  border-radius: 9999px;
  letter-spacing: 0.02em;
}

.detail-price {
  font-size: 2rem;
  font-weight: 800;
  color: var(--color-primary);
  letter-spacing: -0.03em;
}

.stock-badge {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.375rem 0.75rem;
  border-radius: 9999px;
  font-size: 0.8rem;
  font-weight: 600;
}

.stock-badge.in-stock {
  background: var(--color-success-light);
  color: #065f46;
}

.stock-badge.out-of-stock {
  background: var(--color-error-light);
  color: #991b1b;
}

.stock-dot {
  width: 8px;
  height: 8px;
  border-radius: 50%;
}

.stock-badge.in-stock .stock-dot {
  background: var(--color-success);
}

.stock-badge.out-of-stock .stock-dot {
  background: var(--color-error);
}

.detail-description {
  color: var(--color-text-secondary);
  line-height: 1.7;
  font-size: 0.95rem;
}

.detail-actions {
  display: flex;
  gap: 0.75rem;
  margin-top: 1.5rem;
}

.btn-lg {
  padding: 0.875rem 2rem;
  font-size: 0.95rem;
  border-radius: var(--radius-xl);
}

.btn-add {
  flex: 1;
}

.btn-wishlist-toggle {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.875rem 1.5rem;
  border: 1px solid var(--color-border);
  border-radius: var(--radius-xl);
  background: var(--color-surface);
  color: var(--color-text-secondary);
  font-weight: 600;
  font-size: 0.875rem;
  transition: all var(--transition);
}

.btn-wishlist-toggle:hover {
  border-color: var(--color-error);
  color: var(--color-error);
  background: var(--color-error-light);
}

.btn-wishlist-toggle.active {
  border-color: var(--color-error);
  color: var(--color-error);
  background: var(--color-error-light);
}

.spinner-sm {
  width: 16px;
  height: 16px;
  border: 2px solid rgba(255, 255, 255, 0.3);
  border-top-color: #fff;
  border-radius: 50%;
  animation: spin 0.8s linear infinite;
  display: inline-block;
}

.detail-meta {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 0.75rem;
  padding-top: 1.5rem;
  border-top: 1px solid var(--color-border);
}

.meta-item {
  display: flex;
  flex-direction: column;
  gap: 0.25rem;
}

.meta-label {
  font-size: 0.75rem;
  font-weight: 500;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  color: var(--color-text-muted);
}

.meta-value {
  font-size: 0.875rem;
  font-weight: 500;
  color: var(--color-text);
}

.reviews-section {
  margin-top: 4rem;
  padding-top: 3rem;
  border-top: 1px solid var(--color-border);
}

.section-title {
  font-size: 1.5rem;
  font-weight: 700;
  margin-bottom: 1.5rem;
  letter-spacing: -0.02em;
}

.reviews-grid {
  display: grid;
  gap: 1rem;
}

.review-card {
  padding: 1.25rem;
  background: var(--color-surface);
  border: 1px solid var(--color-border);
  border-radius: var(--radius-lg);
}

.review-header {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  margin-bottom: 0.75rem;
}

.reviewer-avatar {
  width: 40px;
  height: 40px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: var(--color-primary-light);
  color: var(--color-primary);
  font-weight: 600;
  font-size: 0.9rem;
  border-radius: 50%;
}

.reviewer-name {
  display: block;
  font-size: 0.9rem;
  font-weight: 600;
  margin-bottom: 0.125rem;
}

.review-rating {
  color: var(--color-warning);
  font-size: 0.8rem;
  letter-spacing: 0.05em;
}

.review-text {
  color: var(--color-text-secondary);
  font-size: 0.9rem;
  line-height: 1.6;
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

.btn-primary:disabled {
  opacity: 0.5;
  cursor: not-allowed;
  transform: none;
  box-shadow: none;
}

.btn-ghost {
  color: var(--color-text-secondary);
  background: transparent;
  padding: 0.75rem 1.5rem;
  border-radius: var(--radius-xl);
}

.btn-ghost:hover {
  background: var(--color-surface);
  color: var(--color-text);
  box-shadow: var(--shadow-sm);
}

@media (max-width: 900px) {
  .detail-layout {
    grid-template-columns: 1fr;
    gap: 2rem;
  }
  .detail-gallery {
    position: static;
  }
}
</style>
