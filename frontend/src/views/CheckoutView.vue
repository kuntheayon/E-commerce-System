<template>
  <div class="checkout-page">
    <div class="page-header">
      <div>
        <h1 class="page-title">Checkout</h1>
        <p class="page-subtitle">Complete your order details</p>
      </div>
    </div>

    <div v-if="cartItems.length === 0" class="empty-state-lg">
      <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="9" cy="21" r="1"></circle>
        <circle cx="20" cy="21" r="1"></circle>
        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
      </svg>
      <h3>Your cart is empty</h3>
      <p>Add some items to your cart before checking out.</p>
      <router-link to="/products" class="btn btn-primary">Browse Products</router-link>
    </div>

    <div v-else class="checkout-layout">
      <div class="checkout-form-card">
        <form @submit.prevent="placeOrder" class="checkout-form">
          <h3 class="form-section-title">Shipping Information</h3>
          <div class="form-grid">
            <div class="form-col">
              <label class="form-label">Full Name</label>
              <input v-model="form.name" type="text" class="form-input" required />
            </div>
            <div class="form-col">
              <label class="form-label">Email</label>
              <input v-model="form.email" type="email" class="form-input" required />
            </div>
          </div>
          <div class="form-grid">
            <div class="form-col">
              <label class="form-label">Address</label>
              <input v-model="form.address" type="text" class="form-input" required />
            </div>
            <div class="form-col">
              <label class="form-label">City</label>
              <input v-model="form.city" type="text" class="form-input" required />
            </div>
          </div>
          <div class="form-grid">
            <div class="form-col">
              <label class="form-label">Phone</label>
              <input v-model="form.phone" type="tel" class="form-input" />
            </div>
            <div class="form-col">
              <label class="form-label">Notes (optional)</label>
              <textarea v-model="form.notes" class="form-input textarea" rows="2"></textarea>
            </div>
          </div>

          <button type="submit" :disabled="placing" class="btn btn-primary btn-place">
            <span v-if="placing" class="spinner-sm"></span>
            {{ placing ? 'Placing Order...' : 'Place Order' }}
          </button>
        </form>
      </div>

      <div class="order-summary-card">
        <h3 class="summary-title">Order Summary</h3>
        <div class="summary-items">
          <div v-for="item in cartItems" :key="item.id" class="summary-item">
            <div class="summary-item-info">
              <span class="summary-item-name">{{ item.product?.name || 'Product' }}</span>
              <span class="summary-item-qty">x{{ item.quantity }}</span>
            </div>
            <span class="summary-item-subtotal">${{ formatPrice(item.price * item.quantity) }}</span>
          </div>
        </div>
        <div class="summary-divider"></div>
        <div class="summary-total-row">
          <span>Total</span>
          <span class="summary-total-amount">${{ formatPrice(total) }}</span>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { api } from '@/services/api'

const cartItems = ref<any[]>([])
const placing = ref(false)
const form = ref({ name: '', email: '', address: '', city: '', phone: '', notes: '' })

const total = computed(() => cartItems.value.reduce((sum: number, item: any) => sum + item.price * item.quantity, 0))

onMounted(async () => {
  try {
    const response = await api.get('/cart')
    cartItems.value = response.data
  } catch (e) {
    cartItems.value = []
  }
})

async function placeOrder() {
  placing.value = true
  try {
    await api.post('/checkout', form.value)
    alert('Order placed successfully!')
    cartItems.value = []
  } catch (e: any) {
    alert(e.response?.data?.message || 'Checkout failed')
  } finally {
    placing.value = false
  }
}

function formatPrice(price: number) {
  return Number(price).toFixed(2)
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

.empty-state-lg {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 0.75rem;
  padding: 4rem 2rem;
  color: var(--color-text-muted);
  text-align: center;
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

.checkout-layout {
  display: grid;
  grid-template-columns: 1fr 380px;
  gap: 2rem;
  align-items: start;
}

.checkout-form-card {
  background: var(--color-surface);
  border: 1px solid var(--color-border);
  border-radius: var(--radius-xl);
  padding: 2rem;
}

.checkout-form {
  display: flex;
  flex-direction: column;
  gap: 1.5rem;
}

.form-section-title {
  font-size: 1rem;
  font-weight: 700;
  margin-bottom: 0.5rem;
  padding-bottom: 0.75rem;
  border-bottom: 1px solid var(--color-border);
}

.form-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1rem;
}

.form-col {
  display: flex;
  flex-direction: column;
  gap: 0.375rem;
}

.form-label {
  font-size: 0.8rem;
  font-weight: 600;
  color: var(--color-text-secondary);
  letter-spacing: 0.01em;
}

.form-input {
  padding: 0.625rem 0.875rem;
  border: 1px solid var(--color-border);
  border-radius: var(--radius);
  font-size: 0.9rem;
  color: var(--color-text);
  background: var(--color-surface);
  transition: border-color var(--transition), box-shadow var(--transition);
  resize: vertical;
}

.form-input:focus {
  outline: none;
  border-color: var(--color-primary);
  box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.12);
}

.textarea {
  min-height: 60px;
}

.form-grid .form-col:first-child {
  margin-top: 0.375rem;
}

.btn-place {
  padding: 0.875rem;
  border-radius: var(--radius-xl);
  font-size: 0.95rem;
  margin-top: 0.5rem;
}

.order-summary-card {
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

.summary-items {
  display: flex;
  flex-direction: column;
  gap: 0.75rem;
}

.summary-item {
  display: flex;
  flex-direction: column;
  gap: 0.25rem;
}

.summary-item-info {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.summary-item-name {
  font-size: 0.9rem;
  font-weight: 500;
  color: var(--color-text);
  flex: 1;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
  margin-right: 0.5rem;
}

.summary-item-qty {
  font-size: 0.8rem;
  color: var(--color-text-muted);
  min-width: 30px;
  text-align: center;
}

.summary-item-subtotal {
  font-size: 0.875rem;
  font-weight: 600;
  color: var(--color-text-secondary);
  text-align: right;
}

.summary-divider {
  border: none;
  border-top: 1px solid var(--color-border);
  margin: 1rem 0;
}

.summary-total-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  font-size: 1.1rem;
  font-weight: 700;
  color: var(--color-text);
}

.summary-total-amount {
  font-weight: 800;
  font-size: 1.25rem;
  color: var(--color-primary);
}

.spinner-sm {
  width: 16px;
  height: 16px;
  border: 2px solid rgba(255, 255, 255, 0.3);
  border-top-color: #fff;
  border-radius: 50%;
  animation: spin 0.8s linear infinite;
  display: inline-block;
  margin-right: 0.5rem;
}

@keyframes spin {
  to { transform: rotate(360deg); }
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
  .checkout-layout {
    grid-template-columns: 1fr;
  }
  .order-summary-card {
    position: static;
  }
  .form-grid {
    grid-template-columns: 1fr;
  }
}
</style>
