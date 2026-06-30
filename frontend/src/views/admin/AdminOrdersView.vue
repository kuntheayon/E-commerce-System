<template>
  <div class="admin-orders">
    <h1 class="page-title">Orders</h1>

    <div v-if="loading" class="loading-state">Loading orders...</div>
    <div v-else-if="error" class="error-state">
      <p>{{ error }}</p>
      <button @click="loadOrders" class="btn-retry">Retry</button>
    </div>
    <div v-else class="table-wrapper">
      <table class="orders-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Customer</th>
            <th>Total</th>
            <th>Status</th>
            <th>Date</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="order in orders" :key="order.id">
            <td>#{{ order.id }}</td>
            <td>{{ order.user?.name || 'N/A' }}</td>
            <td>${{ formatCurrency(order.total_amount) }}</td>
            <td>
              <span :class="['badge', getStatusClass(order.status)]">
                {{ order.status }}
              </span>
            </td>
            <td>{{ formatDate(order.created_at) }}</td>
          </tr>
        </tbody>
      </table>
      <div v-if="orders.length === 0" class="empty-state">No orders found.</div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { api } from '@/services/api'

interface Order {
  id: number
  user_id: number
  user?: { name: string }
  total_amount: number
  status: string
  created_at: string
}

const orders = ref<Order[]>([])
const loading = ref(true)
const error = ref('')

function formatCurrency(value: number) {
  return value?.toFixed(2) || '0.00'
}

function formatDate(dateString: string) {
  return new Date(dateString).toLocaleDateString()
}

function getStatusClass(status: string) {
  const classes: Record<string, string> = {
    pending: 'badge-pending',
    processing: 'badge-processing',
    completed: 'badge-completed',
    cancelled: 'badge-cancelled'
  }
  return classes[status] || 'badge-default'
}

async function loadOrders() {
  loading.value = true
  error.value = ''
  try {
    const response = await api.get('/admin/orders')
    orders.value = response.data
  } catch (e: any) {
    error.value = e.response?.data?.message || 'Failed to load orders'
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  loadOrders()
})
</script>

<style scoped>
.admin-orders {
  max-width: 1200px;
}

.page-title {
  font-size: 1.75rem;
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

.btn-retry {
  margin-top: 0.75rem;
  padding: 0.5rem 1rem;
  background: #4f46e5;
  color: #fff;
  border: none;
  border-radius: 0.375rem;
  cursor: pointer;
}

.table-wrapper {
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 0.75rem;
  overflow: hidden;
  box-shadow: 0 1px 2px rgba(0,0,0,0.05);
}

.orders-table {
  width: 100%;
  border-collapse: collapse;
}

.orders-table th {
  background: #f8fafc;
  padding: 0.875rem 1rem;
  text-align: left;
  font-size: 0.75rem;
  font-weight: 600;
  text-transform: uppercase;
  color: #64748b;
  border-bottom: 1px solid #e2e8f0;
}

.orders-table td {
  padding: 0.875rem 1rem;
  border-bottom: 1px solid #f1f5f9;
  font-size: 0.9rem;
  color: #374151;
}

.orders-table tr:last-child td {
  border-bottom: none;
}

.badge {
  padding: 0.25rem 0.75rem;
  border-radius: 9999px;
  font-size: 0.75rem;
  font-weight: 600;
  text-transform: capitalize;
}

.badge-pending {
  background: #fef3c7;
  color: #92400e;
}

.badge-processing {
  background: #dbeafe;
  color: #1e40af;
}

.badge-completed {
  background: #d1fae5;
  color: #065f46;
}

.badge-cancelled {
  background: #fee2e2;
  color: #991b1b;
}

.badge-default {
  background: #f1f5f9;
  color: #475569;
}
</style>