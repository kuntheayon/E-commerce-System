<template>
  <div class="dashboard">
    <div class="page-header">
      <div>
        <h1 class="page-title">Dashboard</h1>
        <p class="page-subtitle">Overview of your store performance</p>
      </div>
      <div class="date-display">
        <span class="date-icon">📅</span>
        <span>{{ currentDate }}</span>
      </div>
    </div>

    <div v-if="loading" class="loading-state">
      <div class="loading-spinner"></div>
      <p>Loading dashboard data...</p>
    </div>
    <div v-else-if="error" class="error-state">
      <p>{{ error }}</p>
      <button @click="loadDashboard" class="btn-retry">
        <span class="retry-icon">🔄</span> Retry
      </button>
    </div>
    <div v-else class="stats-grid">
      <div class="stat-card">
        <div class="stat-icon-wrapper">
          <span class="stat-icon">📦</span>
        </div>
        <div class="stat-content">
          <h3>Total Products</h3>
          <p class="stat-value">{{ stats.productsCount }}</p>
          <span class="stat-trend">Active inventory</span>
        </div>
      </div>

      <div class="stat-card">
        <div class="stat-icon-wrapper">
          <span class="stat-icon">🛒</span>
        </div>
        <div class="stat-content">
          <h3>Total Orders</h3>
          <p class="stat-value">{{ stats.ordersCount }}</p>
          <span class="stat-trend">All time orders</span>
        </div>
      </div>

      <div class="stat-card">
        <div class="stat-icon-wrapper">
          <span class="stat-icon">👥</span>
        </div>
        <div class="stat-content">
          <h3>Total Customers</h3>
          <p class="stat-value">{{ stats.usersCount }}</p>
          <span class="stat-trend">Registered users</span>
        </div>
      </div>

      <div class="stat-card">
        <div class="stat-icon-wrapper">
          <span class="stat-icon">💰</span>
        </div>
        <div class="stat-content">
          <h3>Total Sales</h3>
          <p class="stat-value">${{ formatCurrency(stats.totalSales) }}</p>
          <span class="stat-trend">Revenue generated</span>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { api } from '@/services/api'

const stats = ref({
  productsCount: 0,
  ordersCount: 0,
  usersCount: 0,
  totalSales: 0
})
const loading = ref(true)
const error = ref('')
const currentDate = new Date().toLocaleDateString('en-US', {
  weekday: 'long',
  year: 'numeric',
  month: 'long',
  day: 'numeric'
})

function formatCurrency(value: number) {
  return value?.toFixed(2) || '0.00'
}

async function loadDashboard() {
  loading.value = true
  error.value = ''
  try {
    const response = await api.get('/admin/dashboard')
    stats.value = response.data
  } catch (e: any) {
    error.value = e.response?.data?.message || 'Failed to load dashboard data'
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  loadDashboard()
})
</script>

<style scoped>
.dashboard {
  max-width: 1200px;
}

.page-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  margin-bottom: 2rem;
  padding-bottom: 1rem;
  border-bottom: 1px solid #e2e8f0;
}

.page-title {
  font-size: 2rem;
  font-weight: 700;
  color: #0f172a;
  margin: 0 0 0.25rem 0;
  letter-spacing: -0.025em;
}

.page-subtitle {
  color: #64748b;
  font-size: 1rem;
  margin: 0;
}

.date-display {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  background: #ffffff;
  padding: 0.5rem 1rem;
  border-radius: 8px;
  font-size: 0.875rem;
  color: #475569;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
}

.loading-state, .error-state {
  text-align: center;
  padding: 3rem;
  color: #64748b;
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 12px;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
}

.error-state {
  color: #dc2626;
  background: #fef2f2;
  border: 1px solid #fecaca;
}

.loading-spinner {
  width: 40px;
  height: 40px;
  border: 3px solid #e2e8f0;
  border-top-color: #4f46e5;
  border-radius: 50%;
  animation: spin 1s linear infinite;
  margin: 0 auto 1rem;
}

@keyframes spin {
  to { transform: rotate(360deg); }
}

.btn-retry {
  margin-top: 1rem;
  padding: 0.625rem 1.25rem;
  background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
  color: #fff;
  border: none;
  border-radius: 8px;
  font-size: 0.9rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s ease;
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
}

.btn-retry:hover {
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
}

.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 1.5rem;
}

.stat-card {
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 12px;
  padding: 1.75rem;
  display: flex;
  align-items: flex-start;
  gap: 1rem;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
  transition: all 0.2s ease;
}

.stat-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
}

.stat-icon-wrapper {
  width: 56px;
  height: 56px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
  border-radius: 10px;
  flex-shrink: 0;
}

.stat-icon {
  font-size: 1.5rem;
}

.stat-content h3 {
  font-size: 0.8rem;
  font-weight: 600;
  color: #94a3b8;
  margin: 0 0 0.5rem 0;
  text-transform: uppercase;
  letter-spacing: 0.05em;
}

.stat-value {
  font-size: 2rem;
  font-weight: 700;
  color: #0f172a;
  margin: 0 0 0.25rem 0;
  letter-spacing: -0.025em;
}

.stat-trend {
  font-size: 0.8rem;
  color: #64748b;
}
</style>