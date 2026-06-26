<template>
  <div class="orders-page">
    <h1>My Orders</h1>
    <div v-if="loading" class="loading-state">Loading orders...</div>
    <div v-else-if="error" class="error-state">{{ error }}</div>
    <div v-else-if="orders.length === 0" class="empty-state">No orders found.</div>
    <div v-else class="orders-list">
      <div v-for="order in orders" :key="order.id" class="order-card">
        <div class="order-header">
          <div>
            <span class="order-id">Order #{{ order.id }}</span>
            <span class="order-date">{{ order.created_at }}</span>
          </div>
          <span class="status" :class="'status-' + order.status">{{ order.status }}</span>
        </div>
        <div class="order-items">
          <div v-for="item in order.items" :key="item.id" class="order-item">
            <span class="item-name">{{ item.product?.name || 'Product' }}</span>
            <span class="item-qty">x{{ item.quantity }}</span>
            <span class="item-price">${{ item.price }}</span>
          </div>
        </div>
        <div class="order-total">Total: ${{ order.total_amount }}</div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { api } from '@/services/api'

const orders = ref<any[]>([])
const loading = ref(true)
const error = ref('')

onMounted(async () => {
  try {
    const response = await api.get('/orders')
    orders.value = response.data
  } catch (e: any) {
    error.value = e.response?.data?.message || 'Failed to load orders'
  } finally {
    loading.value = false
  }
})
</script>

<style scoped>
.orders-page { max-width: 800px; margin: 0 auto; padding: 2rem; }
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
.orders-list { display: flex; flex-direction: column; gap: 1rem; }
.order-card {
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 0.75rem;
  padding: 1.25rem;
  box-shadow: 0 1px 2px rgba(0,0,0,0.05);
}
.order-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  margin-bottom: 1rem;
}
.order-id {
  font-weight: 700;
  color: #1e293b;
  font-size: 1rem;
}
.order-date {
  display: block;
  font-size: 0.8rem;
  color: #94a3b8;
  margin-top: 0.25rem;
}
.status {
  padding: 0.25rem 0.75rem;
  border-radius: 9999px;
  font-size: 0.75rem;
  font-weight: 600;
  text-transform: capitalize;
}
.status-pending { background: #fef3c7; color: #92400e; }
.status-processing { background: #dbeafe; color: #1e40af; }
.status-completed { background: #d1fae5; color: #065f46; }
.status-cancelled { background: #fee2e2; color: #991b1b; }
.order-items { border-top: 1px solid #f1f5f9; padding-top: 0.75rem; }
.order-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 0.5rem 0;
  gap: 1rem;
}
.item-name { flex: 1; font-size: 0.9rem; color: #374151; }
.item-qty { color: #64748b; font-size: 0.875rem; }
.item-price { font-weight: 600; color: #1e293b; }
.order-total {
  text-align: right;
  font-weight: 700;
  color: #1e293b;
  font-size: 1rem;
  margin-top: 0.75rem;
  padding-top: 0.75rem;
  border-top: 1px solid #f1f5f9;
}
</style>
