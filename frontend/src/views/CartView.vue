<template>
  <div class="cart-page">
    <div class="page-header">
      <h1 class="page-title">Shopping Cart</h1>
      <p class="page-subtitle" v-if="cartItems.length">Review your items before checkout</p>
    </div>

    <div v-if="loading" class="loading-wrapper">
      <div v-for="n in 3" :key="n" class="cart-item-skeleton">
        <div class="skeleton-image-sm"></div>
        <div class="skeleton-body-sm">
          <div class="skeleton-line skeleton-line-md"></div>
          <div class="skeleton-line skeleton-line-sm"></div>
        </div>
        <div class="skeleton-line skeleton-line-sm" style="width: 20%"></div>
      </div>
    </div>
    <div v-else-if="error" class="error-state">
      <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="12" cy="12" r="10"></circle>
        <line x1="15" y1="9" x2="9" y2="15"></line>
        <line x1="9" y1="9" x2="15" y2="15"></line>
      </svg>
      <p>{{ error }}</p>
      <button @click="loadCart" class="btn btn-secondary btn-sm">Try Again</button>
    </div>
    <div v-else-if="cartItems.length === 0" class="empty-state-lg">
      <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="9" cy="21" r="1"></circle>
        <circle cx="20" cy="21" r="1"></circle>
        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
      </svg>
      <h3>Your cart is empty</h3>
      <p>Looks like you haven't added anything to your cart yet.</p>
      <router-link to="/products" class="btn btn-primary">Start Shopping</router-link>
    </div>
    <div v-else class="cart-layout">
      <div class="cart-items">
        <div v-for="item in cartItems" :key="item.id" class="cart-item">
          <div class="item-image-wrap">
            <template v-if="getItemImage(item)">
              <img
                :src="getItemImage(item)!"
                :alt="item.product?.name"
                class="item-image"
                @error="handleItemImageError(item.id)"
              />
            </template>
            <div v-else class="item-image-placeholder">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                <circle cx="8.5" cy="8.5" r="1.5"></circle>
                <polyline points="21 15 16 10 5 21"></polyline>
              </svg>
            </div>
          </div>
          <div class="item-details">
            <h3 class="item-name">{{ item.product?.name || 'Product' }}</h3>
            <p class="item-price-unit">${{ formatPrice(item.price) }} each</p>
          </div>
          <div class="item-quantity-control">
            <button @click="updateQuantity(item.id, item.quantity - 1)" :disabled="item.quantity <= 1" class="qty-btn">−</button>
            <span class="qty-value">{{ item.quantity }}</span>
            <button @click="updateQuantity(item.id, item.quantity + 1)" :disabled="item.quantity >= (item.product?.stock || 99)" class="qty-btn">+</button>
          </div>
          <div class="item-subtotal">${{ formatPrice(item.price * item.quantity) }}</div>
          <button @click="removeItem(item.id)" class="remove-btn" title="Remove item">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <polyline points="3 6 5 6 21 6"></polyline>
              <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
            </svg>
          </button>
        </div>
      </div>
      <div class="cart-summary">
        <h3 class="summary-title">Order Summary</h3>
        <div class="summary-row">
          <span>Subtotal ({{ itemCount }} items)</span>
          <span class="summary-amount">${{ formatPrice(subtotal) }}</span>
        </div>
        <div class="summary-row summary-total">
          <span>Total</span>
          <span>${{ formatPrice(subtotal) }}</span>
        </div>
        <router-link to="/checkout" class="btn btn-primary btn-checkout">Proceed to Checkout</router-link>
        <router-link to="/products" class="btn btn-ghost btn-continue">Continue Shopping</router-link>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { api } from '@/services/api'

const cartItems = ref<any[]>([])
const loading = ref(true)
const error = ref('')

const itemErrors = ref<Set<number>>(new Set())

onMounted(loadCart)

async function loadCart() {
  loading.value = true
  error.value = ''
  try {
    const response = await api.get('/cart')
    cartItems.value = response.data
  } catch (e: any) {
    error.value = e.response?.data?.message || 'Failed to load cart'
  } finally {
    loading.value = false
  }
}

function getItemImage(item: any): string | null {
  if (item.product?.image_url) return item.product.image_url
  if (item.product?.primary_image?.image_url) return item.product.primary_image.image_url
  if (item.product?.images && item.product.images.length > 0) return item.product.images[0]?.image_url
  return null
}

function handleItemImageError(id: number) {
  itemErrors.value.add(id)
}

async function updateQuantity(id: number, quantity: number) {
  if (quantity < 1) return
  try {
    await api.put(`/cart/${id}`, { quantity })
    const item = cartItems.value.find((i: any) => i.id === id)
    if (item) item.quantity = quantity
  } catch {
    // silent
  }
}

async function removeItem(id: number) {
  if (!confirm('Remove this item from your cart?')) return
  try {
    await api.delete(`/cart/${id}`)
    cartItems.value = cartItems.value.filter((i: any) => i.id !== id)
  } catch {
    // silent
  }
}

const subtotal = computed(() => cartItems.value.reduce((sum: number, item: any) => sum + item.price * item.quantity, 0))
const itemCount = computed(() => cartItems.value.reduce((sum: number, item: any) => sum + item.quantity, 0))

function formatPrice(price: number) {
  return Number(price).toFixed(2)
}
</script>

<style scoped>
.cart-page {
  max-width: 1280px;
  margin: 0 auto;
  padding: 2rem 1.5rem;
}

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

.loading-wrapper {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.cart-item-skeleton {
  display: flex;
  align-items: center;
  gap: 1rem;
  padding: 1.25rem;
  background: var(--color-surface);
  border: 1px solid var(--color-border);
  border-radius: var(--radius-xl);
}

.skeleton-image-sm {
  width: 72px;
  height: 72px;
  border-radius: var(--radius);
  background: linear-gradient(90deg, var(--color-border) 25%, var(--color-bg) 50%, var(--color-border) 75%);
  background-size: 200% 100%;
  animation: shimmer 1.5s infinite;
}

.skeleton-body-sm {
  flex: 1;
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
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
  max-width: 300px;
}

.cart-layout {
  display: grid;
  grid-template-columns: 1fr 380px;
  gap: 2rem;
  align-items: start;
}

.cart-items {
  background: var(--color-surface);
  border: 1px solid var(--color-border);
  border-radius: var(--radius-xl);
  overflow: hidden;
}

.cart-item {
  display: flex;
  align-items: center;
  gap: 1rem;
  padding: 1.25rem 1.5rem;
  border-bottom: 1px solid var(--color-border);
  transition: background var(--transition);
}

.cart-item:last-child {
  border-bottom: none;
}

.cart-item:hover {
  background: var(--color-surface-hover);
}

.item-image-wrap {
  width: 64px;
  height: 64px;
  border-radius: var(--radius);
  overflow: hidden;
  background: var(--color-bg);
  flex-shrink: 0;
}

.item-image {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.item-image-placeholder {
  width: 100%;
  height: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
  color: var(--color-text-muted);
}

.item-details {
  flex: 1;
  min-width: 0;
}

.item-name {
  font-size: 0.95rem;
  font-weight: 600;
  color: var(--color-text);
  margin-bottom: 0.25rem;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.item-price-unit {
  font-size: 0.8rem;
  color: var(--color-text-muted);
}

.item-quantity-control {
  display: flex;
  align-items: center;
  gap: 0;
  border: 1px solid var(--color-border);
  border-radius: var(--radius);
  overflow: hidden;
  background: var(--color-surface);
}

.qty-btn {
  width: 32px;
  height: 32px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: transparent;
  color: var(--color-text-secondary);
  font-size: 1rem;
  font-weight: 500;
  transition: all var(--transition);
}

.qty-btn:hover:not(:disabled) {
  background: var(--color-primary-light);
  color: var(--color-primary);
}

.qty-btn:disabled {
  color: var(--color-text-muted);
  cursor: not-allowed;
}

.qty-value {
  width: 36px;
  text-align: center;
  font-weight: 600;
  font-size: 0.9rem;
  color: var(--color-text);
  border-left: 1px solid var(--color-border);
  border-right: 1px solid var(--color-border);
  padding: 0.375rem 0;
}

.item-subtotal {
  min-width: 90px;
  text-align: right;
  font-weight: 700;
  font-size: 1rem;
  color: var(--color-text);
}

.remove-btn {
  width: 36px;
  height: 36px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 50%;
  color: var(--color-text-muted);
  transition: all var(--transition);
  flex-shrink: 0;
}

.remove-btn:hover {
  color: var(--color-error);
  background: var(--color-error-light);
}

.cart-summary {
  position: sticky;
  top: 80px;
  background: var(--color-surface);
  border: 1px solid var(--color-border);
  border-radius: var(--radius-xl);
  padding: 1.5rem;
}

.summary-title {
  font-size: 1.125rem;
  font-weight: 700;
  margin-bottom: 1.25rem;
}

.summary-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 0.75rem 0;
  border-bottom: 1px solid var(--color-border);
  font-size: 0.9rem;
  color: var(--color-text-secondary);
}

.summary-amount {
  font-weight: 600;
  color: var(--color-text);
}

.summary-total {
  border-bottom: none;
  margin-top: 0.5rem;
  padding-top: 1rem;
  border-top: 2px solid var(--color-border);
  font-size: 1.1rem;
  font-weight: 700;
  color: var(--color-text);
}

.btn-checkout {
  width: 100%;
  padding: 0.875rem;
  border-radius: var(--radius-xl);
  margin-top: 1.5rem;
  font-size: 0.95rem;
}

.btn-continue {
  width: 100%;
  padding: 0.75rem;
  border-radius: var(--radius-xl);
  margin-top: 0.75rem;
  font-size: 0.85rem;
}

@media (max-width: 900px) {
  .cart-layout {
    grid-template-columns: 1fr;
  }
  .cart-summary {
    position: static;
  }
}
</style>
