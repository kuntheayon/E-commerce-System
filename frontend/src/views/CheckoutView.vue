<template>
  <div class="checkout-page">
    <h1>Checkout</h1>
    <div v-if="cartItems.length === 0" class="empty-state">
      <p>Your cart is empty.</p>
      <router-link to="/products" class="btn-primary">Browse Products</router-link>
    </div>
    <div v-else class="checkout-content">
      <div class="order-summary">
        <h2>Order Summary</h2>
        <div v-for="item in cartItems" :key="item.id" class="cart-item">
          <span class="item-name">{{ item.product?.name || 'Product' }}</span>
          <span class="item-qty">x{{ item.quantity }}</span>
          <span class="item-subtotal">${{ (item.price * item.quantity).toFixed(2) }}</span>
        </div>
        <div class="divider-line"></div>
        <div class="total-row">
          <span>Total</span>
          <span>${{ total.toFixed(2) }}</span>
        </div>
      </div>
      <button @click="placeOrder" :disabled="placing" class="btn-primary btn-place">
        {{ placing ? 'Placing Order...' : 'Place Order' }}
      </button>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { api } from '@/services/api'

const cartItems = ref<any[]>([])
const placing = ref(false)

const total = computed(() => cartItems.value.reduce((sum: number, item: any) => sum + (item.price * item.quantity), 0))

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
    await api.post('/checkout', {})
    alert('Order placed successfully!')
    cartItems.value = []
  } catch (e: any) {
    alert(e.response?.data?.message || 'Checkout failed')
  } finally {
    placing.value = false
  }
}
</script>

<style scoped>
.checkout-page {
  max-width: 600px;
  margin: 0 auto;
  padding: 2rem;
}
h1 {
  font-size: 1.5rem;
  font-weight: 700;
  color: #1e293b;
  margin-bottom: 1.5rem;
}
.empty-state {
  text-align: center;
  padding: 3rem;
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 0.75rem;
  color: #64748b;
}
.empty-state p {
  margin-bottom: 1rem;
}
.checkout-content {
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 0.75rem;
  overflow: hidden;
}
.order-summary {
  padding: 1.5rem;
}
.order-summary h2 {
  font-size: 1.125rem;
  font-weight: 600;
  color: #1e293b;
  margin-bottom: 1rem;
}
.cart-item {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0.75rem 0;
  border-bottom: 1px solid #f1f5f9;
  gap: 1rem;
}
.cart-item:last-child {
  border-bottom: none;
}
.item-name {
  flex: 1;
  font-size: 0.9rem;
  color: #374151;
}
.item-qty {
  color: #64748b;
  font-size: 0.875rem;
  min-width: 40px;
  text-align: center;
}
.item-subtotal {
  font-weight: 600;
  color: #1e293b;
  font-size: 0.95rem;
  min-width: 80px;
  text-align: right;
}
.divider-line {
  border: none;
  border-top: 1px solid #e2e8f0;
  margin: 1rem 0;
}
.total-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  font-size: 1.25rem;
  font-weight: 700;
  color: #1e293b;
}
.btn-place {
  width: 100%;
  padding: 0.875rem;
  border-radius: 0;
  border-top: 1px solid #e2e8f0;
}
</style>
