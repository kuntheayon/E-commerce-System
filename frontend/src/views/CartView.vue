<template>
  <div class="cart-page">
    <h1>Shopping Cart</h1>
    <div v-if="loading" class="loading-state">Loading cart...</div>
    <div v-else-if="error" class="error-state">{{ error }}</div>
    <div v-else-if="!cartItems.length" class="empty-state">
      <p>Your cart is empty.</p>
      <router-link to="/products" class="btn-primary">Browse Products</router-link>
    </div>
    <div v-else class="cart-content">
      <div class="cart-items">
        <div v-for="item in cartItems" :key="item.id" class="cart-item">
          <div class="item-info">
            <span class="item-name">{{ item.product?.name || 'Product' }}</span>
            <span class="item-price">${{ item.price }} each</span>
          </div>
          <div class="item-quantity">
            <span class="qty-label">Qty: {{ item.quantity }}</span>
          </div>
          <div class="item-subtotal">
            ${{ item.price * item.quantity }}
          </div>
        </div>
      </div>
      <div class="cart-footer">
        <router-link to="/checkout" class="btn-primary btn-checkout">Proceed to Checkout</router-link>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { api } from '@/services/api'

const cartItems = ref<any[]>([])
const loading = ref(true)
const error = ref('')

onMounted(async () => {
  try {
    const response = await api.get('/cart')
    cartItems.value = response.data
  } catch (e: any) {
    error.value = e.response?.data?.message || 'Failed to load cart'
  } finally {
    loading.value = false
  }
})
</script>

<style scoped>
.cart-page {
  max-width: 800px;
  margin: 0 auto;
  padding: 2rem;
}
h1 {
  font-size: 1.5rem;
  font-weight: 700;
  color: #1e293b;
  margin-bottom: 1.5rem;
}
.loading-state, .empty-state {
  text-align: center;
  padding: 3rem;
  color: #64748b;
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 0.75rem;
}
.error-state {
  text-align: center;
  padding: 2rem;
  color: #dc2626;
  background: #fef2f2;
  border: 1px solid #fecaca;
  border-radius: 0.75rem;
}
.cart-content {
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 0.75rem;
  overflow: hidden;
}
.cart-items {
  padding: 0;
}
.cart-item {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 1rem 1.5rem;
  border-bottom: 1px solid #e2e8f0;
  gap: 1rem;
}
.cart-item:last-child {
  border-bottom: none;
}
.item-info {
  display: flex;
  flex-direction: column;
  gap: 0.25rem;
  flex: 1;
}
.item-name {
  font-weight: 600;
  color: #1e293b;
  font-size: 0.95rem;
}
.item-price {
  font-size: 0.8rem;
  color: #94a3b8;
}
.item-quantity {
  color: #64748b;
  font-size: 0.875rem;
  min-width: 60px;
  text-align: center;
}
.qty-label {
  background: #f1f5f9;
  padding: 0.25rem 0.75rem;
  border-radius: 9999px;
  font-size: 0.8rem;
  font-weight: 500;
}
.item-subtotal {
  font-weight: 700;
  color: #1e293b;
  font-size: 1rem;
  min-width: 80px;
  text-align: right;
}
.cart-footer {
  padding: 1rem 1.5rem;
  background: #f8fafc;
  border-top: 1px solid #e2e8f0;
  display: flex;
  justify-content: flex-end;
}
.btn-checkout {
  display: inline-flex;
  align-items: center;
  justify-content: center;
}
</style>
