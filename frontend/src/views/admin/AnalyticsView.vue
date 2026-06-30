<template>
  <div class="analytics">
    <div class="page-header">
      <div>
        <h1 class="page-title">Analytics</h1>
        <p class="page-subtitle">Track your store performance metrics</p>
      </div>
    </div>

    <div v-if="loading" class="loading-state">
      <div class="loading-spinner"></div>
      <p>Loading analytics data...</p>
    </div>
    <div v-else-if="error" class="error-state">
      <p>{{ error }}</p>
      <button @click="loadAnalytics" class="btn-retry">
        <span class="retry-icon">🔄</span> Retry
      </button>
    </div>
    <div v-else class="chart-grid">
      <div class="chart-card primary">
        <div class="chart-header">
          <h3>Sales Overview</h3>
          <span class="chart-badge">Total</span>
        </div>
        <div class="chart-content">
          <div class="chart-value">${{ formatCurrency(stats.totalSales) }}</div>
          <div class="chart-label">Revenue Generated</div>
          <div class="chart-bar">
            <div class="bar-fill" :style="{ width: salesProgress + '%' }"></div>
          </div>
        </div>
      </div>

      <div class="chart-card">
        <div class="chart-header">
          <h3>Orders</h3>
          <span class="chart-badge">All Time</span>
        </div>
        <div class="chart-content">
          <div class="chart-value">{{ stats.ordersCount }}</div>
          <div class="chart-label">Total Orders</div>
        </div>
      </div>

      <div class="chart-card">
        <div class="chart-header">
          <h3>Products</h3>
          <span class="chart-badge">Active</span>
        </div>
        <div class="chart-content">
          <div class="chart-value">{{ stats.productsCount }}</div>
          <div class="chart-label">Inventory Items</div>
        </div>
      </div>

      <div class="chart-card full-width">
        <div class="chart-header">
          <h3>Customer Growth</h3>
          <span class="chart-badge">Registered</span>
        </div>
        <div class="chart-content">
          <div class="multi-stats">
            <div class="big-stat">
              <div class="big-value">{{ stats.usersCount }}</div>
              <div class="big-label">Total Customers</div>
            </div>
            <div class="mini-stats">
              <div class="mini-stat">
                <div class="mini-value">{{ stats.ordersCount }}</div>
                <div class="mini-label">Orders</div>
              </div>
              <div class="mini-stat">
                <div class="mini-value">{{ formatCurrency(stats.totalSales) }}</div>
                <div class="mini-label">Sales</div>
              </div>
              <div class="mini-stat">
                <div class="mini-value">{{ stats.productsCount }}</div>
                <div class="mini-label">Products</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, computed } from 'vue'
import { api } from '@/services/api'

const stats = ref({
  productsCount: 0,
  ordersCount: 0,
  usersCount: 0,
  totalSales: 0
})
const loading = ref(true)
const error = ref('')

const salesProgress = computed(() => {
  const max = 100000
  return Math.min((stats.value.totalSales / max) * 100, 100)
})

function formatCurrency(value: number) {
  return value?.toFixed(2) || '0.00'
}

async function loadAnalytics() {
  loading.value = true
  error.value = ''
  try {
    const response = await api.get('/admin/dashboard')
    stats.value = response.data
  } catch (e: any) {
    error.value = e.response?.data?.message || 'Failed to load analytics data'
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  loadAnalytics()
})
</script>

<style scoped>
.analytics {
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

.loading-state, .error-state {
  text-align: center;
  padding: 3rem;
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 12px;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
}

.loading-state {
  color: #64748b;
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

.chart-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 1.5rem;
}

.chart-card {
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 12px;
  padding: 1.5rem;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
  transition: all 0.2s ease;
}

.chart-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
}

.chart-card.primary {
  background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
  color: #ffffff;
}

.chart-card.primary .chart-header h3,
.chart-card.primary .chart-value,
.chart-card.primary .chart-label,
.chart-card.primary .chart-badge {
  color: #ffffff;
}

.chart-card.full-width {
  grid-column: 1 / -1;
}

.chart-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 1rem;
}

.chart-header h3 {
  font-size: 1.1rem;
  font-weight: 600;
  color: #1e293b;
  margin: 0;
}

.chart-badge {
  font-size: 0.75rem;
  font-weight: 600;
  color: #64748b;
  background: #f1f5f9;
  padding: 0.25rem 0.75rem;
  border-radius: 9999px;
}

.chart-card.primary .chart-badge {
  background: rgba(255, 255, 255, 0.2);
  color: #ffffff;
}

.chart-content {
  padding-top: 0.5rem;
}

.chart-value {
  font-size: 2.25rem;
  font-weight: 700;
  color: #0f172a;
  margin: 0 0 0.25rem 0;
  letter-spacing: -0.025em;
}

.chart-label {
  font-size: 0.9rem;
  color: #64748b;
  margin: 0;
}

.chart-bar {
  width: 100%;
  height: 6px;
  background: rgba(0, 0, 0, 0.1);
  border-radius: 3px;
  margin-top: 1rem;
  overflow: hidden;
}

.chart-card.primary .chart-bar {
  background: rgba(255, 255, 255, 0.2);
}

.bar-fill {
  height: 100%;
  background: #ffffff;
  border-radius: 3px;
  transition: width 0.5s ease;
}

.multi-stats {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 2rem;
}

.big-stat {
  text-align: center;
}

.big-value {
  font-size: 3rem;
  font-weight: 800;
  color: #0f172a;
  letter-spacing: -0.025em;
}

.big-label {
  font-size: 1rem;
  color: #64748b;
  margin-top: 0.5rem;
}

.mini-stats {
  display: flex;
  gap: 2rem;
}

.mini-stat {
  text-align: center;
  padding: 1rem;
  background: #f8fafc;
  border-radius: 8px;
  min-width: 80px;
}

.mini-value {
  font-size: 1.25rem;
  font-weight: 700;
  color: #0f172a;
  display: block;
}

.mini-label {
  font-size: 0.75rem;
  color: #64748b;
  margin-top: 0.25rem;
}
</style>