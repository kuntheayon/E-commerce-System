<template>
  <router-link :to="productLink" class="product-card">
    <div class="card-image-wrap">
      <img
        v-if="hasValidImage"
        :src="productImage"
        :alt="product.name"
        class="card-image"
        loading="lazy"
        @error="handleImageError"
      />
      <div v-else class="image-placeholder">
        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
          <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
          <circle cx="8.5" cy="8.5" r="1.5"></circle>
          <polyline points="21 15 16 10 5 21"></polyline>
        </svg>
      </div>
      <div class="card-overlay">
        <span class="overlay-text">Quick View</span>
      </div>
    </div>
    <div class="card-body">
      <span class="card-category" v-if="product.category">{{ product.category.name }}</span>
      <h3 class="card-title">{{ product.name }}</h3>
      <div class="card-footer-row">
        <span class="card-price">${{ formatPrice(product.price) }}</span>
        <button class="btn-icon" title="Add to cart" @click.prevent="quickAdd">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="9" cy="21" r="1"></circle>
            <circle cx="20" cy="21" r="1"></circle>
            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
          </svg>
        </button>
      </div>
    </div>
  </router-link>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue'
import { useRouter } from 'vue-router'
import { api } from '@/services/api'

const router = useRouter()
const props = defineProps<{
  product: {
    id: number
    name: string
    price: number
    image?: string | null
    image_url?: string | null
    images?: Array<{ image_url: string }> | null
    primary_image?: { image_url: string } | null
    stock?: number
    category?: { name: string } | null
  }
}>()

const imageError = ref(false)

const productImage = computed(() => {
  if (imageError.value) return ''
  if (props.product.image_url) return props.product.image_url
  if (props.product.primary_image?.image_url) return props.product.primary_image.image_url
  if (props.product.images && props.product.images.length > 0 && props.product.images[0]?.image_url) {
    return props.product.images[0].image_url
  }
  return ''
})

const hasValidImage = computed(() => {
  return !!productImage.value && !imageError.value
})

const productLink = computed(() => `/products/${props.product.id}`)

function handleImageError() {
  imageError.value = true
}

function formatPrice(price: number) {
  return Number(price).toFixed(2)
}

async function quickAdd() {
  try {
    await api.post('/cart', { product_id: props.product.id, quantity: 1, price: props.product.price })
  } catch (e: any) {
    alert(e.response?.data?.message || 'Failed to add to cart')
  }
}
</script>

<style scoped>
.product-card {
  display: flex;
  flex-direction: column;
  background: var(--color-surface);
  border: 1px solid var(--color-border);
  border-radius: var(--radius-xl);
  overflow: hidden;
  transition: box-shadow var(--transition-slow), transform var(--transition-slow), border-color var(--transition-slow);
  text-decoration: none;
  color: inherit;
  position: relative;
}

.product-card:hover {
  box-shadow: var(--shadow-lg);
  transform: translateY(-4px);
  border-color: var(--color-border-hover);
}

.card-image-wrap {
  position: relative;
  aspect-ratio: 1 / 1;
  overflow: hidden;
  background: var(--color-bg);
}

.card-image {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform var(--transition-slow);
}

.product-card:hover .card-image {
  transform: scale(1.08);
}

.image-placeholder {
  width: 100%;
  height: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
  color: var(--color-text-muted);
}

.card-overlay {
  position: absolute;
  inset: 0;
  background: rgba(15, 23, 42, 0.4);
  display: flex;
  align-items: center;
  justify-content: center;
  opacity: 0;
  transition: opacity var(--transition-slow);
}

.product-card:hover .card-overlay {
  opacity: 1;
}

.overlay-text {
  padding: 0.5rem 1.25rem;
  background: var(--color-surface);
  color: var(--color-text);
  font-size: 0.8rem;
  font-weight: 600;
  border-radius: var(--radius);
  box-shadow: var(--shadow-md);
  transform: translateY(8px);
  transition: transform var(--transition-slow);
}

.product-card:hover .overlay-text {
  transform: translateY(0);
}

.card-body {
  padding: 1rem;
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
  flex: 1;
}

.card-category {
  font-size: 0.7rem;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.06em;
  color: var(--color-primary);
}

.card-title {
  font-size: 0.95rem;
  font-weight: 600;
  color: var(--color-text);
  line-height: 1.4;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
  min-height: 2.65em;
}

.card-footer-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-top: auto;
  padding-top: 0.75rem;
  border-top: 1px solid var(--color-border);
}

.card-price {
  font-size: 1.1rem;
  font-weight: 700;
  color: var(--color-primary);
  letter-spacing: -0.02em;
}

.btn-icon {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 36px;
  height: 36px;
  border-radius: 50%;
  background: var(--color-primary-light);
  color: var(--color-primary);
  transition: all var(--transition);
}

.btn-icon:hover {
  background: var(--color-primary);
  color: #fff;
  box-shadow: 0 4px 12px rgba(79, 70, 229, 0.4);
  transform: scale(1.1);
}
</style>
