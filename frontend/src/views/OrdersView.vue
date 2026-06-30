<template>
  <div class="orders-page">
    <div class="page-header">
      <div>
        <h1 class="page-title">My Orders</h1>
        <p class="page-subtitle">Track and manage your purchases</p>
      </div>
    </div>

    <div v-if="loading" class="loading-wrapper">
      <div v-for="n in 3" :key="n" class="order-skeleton">
        <div class="skeleton-line skeleton-line-md skeleton-line-lg" style="width: 40%"></div>
        <div class="skeleton-line skeleton-line-sm" style="width: 60%"></div>
      </div>
    </div>
    <div v-else-if="error" class="error-state">
      <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="12" cy="12" r="10"></circle>
        <line x1="15" y1="9" x2="9" y2="15"></line>
        <line x1="9" y1="9" x2="15" y2="15"></line>
      </svg>
      <p>{{ error }}</p>
      <button @click="loadOrders" class="btn btn-secondary btn-sm">Retry</button>
    </div>
    <div v-else-if="orders.length === 0" class="empty-state-lg">
      <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
        <line x1="3" y1="6" x2="21" y2="6"></line>
        <path d="M16 10a4 4 0 0 1-8 0"></path>
      </svg>
      <h3>No orders yet</h3>
      <p>Start shopping to see your orders here.</p>
      <router-link to="/products" class="btn btn-primary">Browse Products</router-link>
    </div>
    <div v-else class="orders-stack">
      <div v-for="order in orders" :key="order.id" class="order-card">
        <div class="order-header" @click="toggleOrder(order.id)">
          <div class="order-main">
            <div class="order-id">Order #{{ order.id }}</div>
            <div class="order-date">{{ formatDate(order.created_at) }}</div>
          </div>
          <div class="order-right">
            <span class="status" :class="'status-' + order.status">{{ order.status }}</span>
            <span class="order-toggle">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" :style="{ transform: expandedOrders[order.id] ? 'rotate(180deg)' : 'rotate(0)', transition: 'transform 0.2s' }">
                <polyline points="6 9 12 15 18 9"></polyline>
              </svg>
            </span>
          </div>
        </div>
        <div v-show="expandedOrders[order.id]" class="order-items-wrap">
          <div class="order-items">
            <div v-for="item in order.items" :key="item.id" class="order-item-row">
              <span class="item-name">{{ item.product?.name || 'Product' }}</span>
              <span class="item-qty">x{{ item.quantity }}</span>
              <span class="item-price">${{ formatPrice(item.price) }}</span>
            </div>
          </div>
          <div class="order-total-row">
            <span>Total</span>
            <span class="order-total-amount">${{ formatPrice(order.total_amount) }}</span>
          </div>
        </div>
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
const expandedOrders = ref<Record<number, boolean>>({})

onMounted(loadOrders)

async function loadOrders() {
  loading.value = true
  error.value = ''
  try {
    const response = await api.get('/orders')
    orders.value = response.data
  } catch (e: any) {
    error.value = e.response?.data?.message || 'Failed to load orders'
  } finally {
    loading.value = false
  }
}

function toggleOrder(id: number) {
  expandedOrders.value[id] = !expandedOrders.value[id]
}

function formatPrice(price: number) {
  return Number(price).toFixed(2)
}

function formatDate(dateStr: string) {
  if (!dateStr) return ''
  return new Date(dateStr).toLocaleDateString('en-US', {
    month: 'short',
    day: 'numeric',
    year: 'numeric'
  })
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

.loading-wrapper {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.order-skeleton {
  padding: 1.5rem;
  background: var(--color-surface);
  border: 1px solid var(--color-border);
  border-radius: var(--radius-xl);
  display: flex;
  flex-direction: column;
  gap: 1rem;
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
}

.orders-stack {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.order-card {
  background: var(--color-surface);
  border: 1px solid var(--color-border);
  border-radius: var(--radius-xl);
  overflow: hidden;
  transition: border-color var(--transition);
}

.order-card:hover {
  border-color: var(--color-border-hover);
}

.order-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1.25rem 1.5rem;
  cursor: pointer;
  transition: background var(--transition);
}

.order-header:hover {
  background: var(--color-surface-hover);
}

.order-main {
  display: flex;
  flex-direction: column;
  gap: 0.25rem;
}

.order-id {
  font-weight: 700;
  font-size: 1rem;
  color: var(--color-text);
}

.order-date {
  font-size: 0.8rem;
  color: var(--color-text-muted);
}

.order-right {
  display: flex;
  align-items: center;
  gap: 1rem;
}

.status {
  padding: 0.3rem 0.75rem;
  border-radius: 9999px;
  font-size: 0.75rem;
  font-weight: 600;
  text-transform: capitalize;
}

.status-pending { background: var(--color-warning-light); color: #92400e; }
.status-processing { background: var(--color-info-light); color: #1e40af; }
.status-completed { background: var(--color-success-light); color: #065f46; }
.status-cancelled { background: var(--color-error-light); color: #991b1b; }

.order-toggle {
  color: var(--color-text-muted);
}

.order-items-wrap {
  padding: 0 1.5rem 1.5rem;
  border-top: 1px solid var(--color-border);
}

.order-items {
  padding-top: 0.75rem;
}

.order-item-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 0.625rem 0;
  gap: 1rem;
  border-bottom: 1px dashed var(--color-border);
}

.order-item-row:last-child {
  border-bottom: none;
}

.item-name {
  flex: 1;
  font-size: 0.9rem;
  color: var(--color-text-secondary);
  font-weight: 500;
}

.item-qty {
  color: var(--color-text-muted);
  font-size: 0.85rem;
  min-width: 40px;
  text-align: center;
}

.item-price {
  font-weight: 600;
  color: var(--color-text);
  font-size: 0.9rem;
  min-width: 80px;
  text-align: right;
}

.order-total-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding-top: 0.75rem;
  margin-top: 0.5rem;
  border-top: 2px solid var(--color-border);
  font-size: 0.95rem;
  font-weight: 600;
  color: var(--color-text-secondary);
}

.order-total-amount {
  font-weight: 800;
  font-size: 1.15rem;
  color: var(--color-text);
  letter-spacing: -0.01em;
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
  padding: 0.5rem 1.25rem;
  background: var(--color-surface);
  color: var(--color-text);
  border: 1px solid var(--color-border);
  border-radius: var(--radius);
}

.btn-secondary:hover {
  border-color: var(--color-primary);
  color: var(--color-primary);
  background: var(--color-primary-light);
}
</style>
