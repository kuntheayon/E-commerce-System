<template>
  <div class="product-detail">
    <div v-if="loading" class="loading-state">Loading product...</div>
    <div v-else-if="error" class="error-state">
      <p>{{ error }}</p>
      <router-link to="/products" class="btn-primary">Back to Products</router-link>
    </div>
    <div v-else class="detail-grid">
      <div class="image-section">
        <img v-if="product.image_url" :src="product.image_url" :alt="product.name" @error="handleImageError" />
        <div v-else class="image-placeholder">
          <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
            <circle cx="8.5" cy="8.5" r="1.5"></circle>
            <polyline points="21 15 16 10 5 21"></polyline>
          </svg>
          <span>No Image</span>
        </div>
      </div>
      <div class="info-section">
        <h1>{{ product.name }}</h1>
        <p class="price">${{ product.price }}</p>
        <p class="stock" :class="{ 'in-stock': product.stock > 0, 'out-of-stock': product.stock <= 0 }">
          {{ product.stock > 0 ? 'In Stock (' + product.stock + ' available)' : 'Out of Stock' }}
        </p>
        <p class="category">{{ product.category?.name }}</p>
        <p class="description">{{ product.description }}</p>
        <button @click="addToCart" :disabled="product.stock <= 0" class="btn-primary btn-add-cart">
          {{ product.stock > 0 ? 'Add to Cart' : 'Out of Stock' }}
        </button>
        <button @click="toggleWishlist" :class="['btn-wishlist', { 'in-wishlist': isInWishlist }]">
          {{ isInWishlist ? '♥ Remove from Wishlist' : '♡ Add to Wishlist' }}
        </button>
        <router-link to="/products" class="btn-back">← Back to Products</router-link>
      </div>
    </div>
    <div class="reviews-section" v-if="!loading">
      <h2>Reviews</h2>
      <div v-if="reviews.length === 0" class="no-reviews">No reviews yet.</div>
      <div v-for="review in reviews" :key="review.id" class="review">
        <div class="review-header">
          <strong>{{ review.user?.name }}</strong>
          <span class="rating">★ {{ review.rating }}/5</span>
        </div>
        <p v-if="review.comment">{{ review.comment }}</p>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, computed } from 'vue'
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

const isInWishlist = computed(() => wishlist.value.some((w: any) => w.id === product.value.id))

onMounted(async () => {
  try {
    const [productRes, reviewsRes] = await Promise.all([
      api.get(`/products/${route.params.id}`),
      api.get(`/products/${route.params.id}/reviews`),
    ])
    product.value = productRes.data
    reviews.value = reviewsRes.data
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
  try {
    await api.post('/cart', { product_id: product.value.id, quantity: 1, price: product.value.price })
    alert('Added to cart!')
  } catch (e: any) {
    alert(e.response?.data?.message || 'Failed to add to cart')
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
  product.value.image = ''
}
</script>

<style scoped>
.product-detail { max-width: 1000px; margin: 0 auto; padding: 2rem; }
.loading-state {
  text-align: center;
  padding: 4rem;
  color: #64748b;
}
.error-state {
  text-align: center;
  padding: 3rem;
  color: #dc2626;
}
.error-state p {
  margin-bottom: 1rem;
}
.detail-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; }
.image-section img {
  width: 100%;
  border-radius: 0.75rem;
  border: 1px solid #e2e8f0;
  box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}
.image-placeholder {
  width: 100%;
  height: 300px;
  background: #f8fafc;
  border-radius: 0.75rem;
  border: 1px solid #e2e8f0;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 0.75rem;
  color: #94a3b8;
}
.info-section h1 {
  font-size: 1.75rem;
  font-weight: 700;
  color: #1e293b;
  margin-bottom: 0.5rem;
}
.price {
  font-size: 1.5rem;
  font-weight: 700;
  color: #4f46e5;
  margin-bottom: 0.5rem;
}
.stock {
  font-size: 0.875rem;
  font-weight: 500;
  margin-bottom: 0.5rem;
}
.in-stock { color: #166534; }
.out-of-stock { color: #dc2626; }
.category {
  color: #64748b;
  font-size: 0.875rem;
  margin-bottom: 1rem;
}
.description {
  color: #475569;
  line-height: 1.6;
  margin-bottom: 1.5rem;
}
.btn-primary {
  display: block;
  width: 100%;
  padding: 0.75rem;
  background: #4f46e5;
  color: #fff;
  border: none;
  border-radius: 0.375rem;
  font-size: 0.95rem;
  font-weight: 600;
  cursor: pointer;
  transition: background 0.15s;
  text-align: center;
  margin-bottom: 0.75rem;
}
.btn-primary:hover {
  background: #4338ca;
}
.btn-primary:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}
.btn-wishlist {
  display: block;
  width: 100%;
  padding: 0.625rem;
  background: #ffffff;
  color: #64748b;
  border: 1px solid #d1d5db;
  border-radius: 0.375rem;
  font-size: 0.875rem;
  cursor: pointer;
  transition: all 0.15s;
  margin-bottom: 0.75rem;
}
.btn-wishlist:hover {
  border-color: #4f46e5;
  color: #4f46e5;
}
.btn-wishlist.in-wishlist {
  background: #fef2f2;
  border-color: #fecaca;
  color: #dc2626;
}
.btn-back {
  display: inline-block;
  color: #4f46e5;
  font-weight: 500;
  font-size: 0.875rem;
  text-decoration: none;
}
.btn-back:hover {
  text-decoration: underline;
}
.reviews-section {
  margin-top: 3rem;
  border-top: 1px solid #e2e8f0;
  padding-top: 2rem;
}
.reviews-section h2 {
  font-size: 1.25rem;
  font-weight: 700;
  color: #1e293b;
  margin-bottom: 1rem;
}
.no-reviews {
  text-align: center;
  padding: 2rem;
  color: #94a3b8;
}
.review {
  border-bottom: 1px solid #f1f5f9;
  padding: 1rem 0;
}
.review-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 0.5rem;
}
.review-header strong {
  color: #1e293b;
  font-weight: 600;
}
.rating {
  color: #f59e0b;
  font-weight: 600;
  font-size: 0.875rem;
}
.review p {
  color: #475569;
  font-size: 0.9rem;
  line-height: 1.5;
}
</style>
