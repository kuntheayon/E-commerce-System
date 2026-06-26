<template>
  <div class="admin-products">
    <div class="page-header">
      <h1>Manage Products</h1>
      <button @click="openCreateModal" class="btn-primary">+ Add Product</button>
    </div>

    <div v-if="loading" class="loading-state">Loading products...</div>
    <div v-else-if="error" class="error-state">
      <p>{{ error }}</p>
      <button @click="loadProducts" class="btn-retry">Retry</button>
    </div>
    <div v-else class="products-table-wrapper">
      <table class="products-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Name</th>
            <th>Category</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="product in products" :key="product.id">
            <td>{{ product.id }}</td>
            <td>
              <img v-if="product.image_url" :src="product.image_url" :alt="product.name" class="thumb-img" @error="onImgError($event)" />
              <span v-else class="no-image">No img</span>
            </td>
            <td>{{ product.name }}</td>
            <td>{{ product.category?.name || '-' }}</td>
            <td>${{ product.price }}</td>
            <td>{{ product.stock }}</td>
            <td>
              <span :class="['badge', product.is_active ? 'badge-active' : 'badge-inactive']">
                {{ product.is_active ? 'Active' : 'Inactive' }}
              </span>
            </td>
            <td class="actions">
              <button @click="openEditModal(product)" class="btn-edit">Edit</button>
              <button @click="deleteProduct(product)" class="btn-delete">Delete</button>
            </td>
          </tr>
        </tbody>
      </table>
      <div v-if="products.length === 0" class="empty-state">No products found.</div>
    </div>

    <!-- Create/Edit Modal -->
    <div v-if="showModal" class="modal-overlay" @click.self="closeModal">
      <div class="modal">
        <h2>{{ editingProduct ? 'Edit Product' : 'Add Product' }}</h2>
        <form @submit.prevent="saveProduct" class="modal-form">
          <div class="form-group">
            <label>Name</label>
            <input v-model="form.name" type="text" required />
          </div>
          <div class="form-group">
            <label>Price</label>
            <input v-model.number="form.price" type="number" step="0.01" min="0" required />
          </div>
          <div class="form-group">
            <label>Stock</label>
            <input v-model.number="form.stock" type="number" min="0" required />
          </div>
          <div class="form-group">
            <label>Category ID</label>
            <input v-model.number="form.category_id" type="number" required />
          </div>
          <div class="form-group">
            <label>Description</label>
            <textarea v-model="form.description" rows="3"></textarea>
          </div>
          <div class="form-group">
            <label>Image (URL or path like image.png)</label>
            <input v-model="form.image" type="text" placeholder="https://... or image.png" />
          </div>
          <div class="form-group checkbox">
            <label>
              <input v-model="form.is_active" type="checkbox" />
              Active
            </label>
          </div>
          <div v-if="formMessage" :class="['message', formSuccess ? 'message-success' : 'message-error']">
            {{ formMessage }}
          </div>
          <div class="modal-actions">
            <button type="button" @click="closeModal" class="btn-cancel">Cancel</button>
            <button type="submit" class="btn-primary" :disabled="saving">
              {{ saving ? 'Saving...' : 'Save' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { api } from '@/services/api'

const products = ref<any[]>([])
const loading = ref(true)
const error = ref('')
const showModal = ref(false)
const editingProduct = ref<any>(null)
const saving = ref(false)
const formMessage = ref('')
const formSuccess = ref(false)

const form = ref({
  name: '',
  description: '',
  price: 0,
  stock: 0,
  category_id: 1,
  image: '',
  is_active: true,
})

onMounted(() => {
  loadProducts()
})

async function loadProducts() {
  loading.value = true
  error.value = ''
  try {
    const response = await api.get('/admin/products')
    products.value = response.data
  } catch (e: any) {
    error.value = e.response?.data?.message || 'Failed to load products'
  } finally {
    loading.value = false
  }
}

function openCreateModal() {
  editingProduct.value = null
  form.value = {
    name: '',
    description: '',
    price: 0,
    stock: 0,
    category_id: 1,
    image: '',
    is_active: true,
  }
  formMessage.value = ''
  showModal.value = true
}

function openEditModal(product: any) {
  editingProduct.value = product
  form.value = {
    name: product.name || '',
    description: product.description || '',
    price: product.price || 0,
    stock: product.stock || 0,
    category_id: product.category_id || 1,
    image: product.image || '',
    is_active: product.is_active ?? true,
  }
  formMessage.value = ''
  showModal.value = true
}

function closeModal() {
  showModal.value = false
  editingProduct.value = null
}

function onFileChange(e: Event) {
  const target = e.target as HTMLInputElement
  imageFile.value = target.files?.[0] || null
}

async function saveProduct() {
  saving.value = true
  formMessage.value = ''
  try {
    if (editingProduct.value) {
      const response = await api.put(`/admin/products/${editingProduct.value.id}`, form.value)
      const idx = products.value.findIndex((p: any) => p.id === editingProduct.value.id)
      if (idx >= 0) products.value[idx] = response.data
      formMessage.value = 'Product updated successfully'
      formSuccess.value = true
    } else {
      const response = await api.post('/admin/products', form.value)
      products.value.unshift(response.data)
      formMessage.value = 'Product created successfully'
      formSuccess.value = true
    }
    setTimeout(closeModal, 800)
  } catch (e: any) {
    formMessage.value = e.response?.data?.message || 'Failed to save product'
    formSuccess.value = false
  } finally {
    saving.value = false
  }
}

async function deleteProduct(product: any) {
  if (!confirm(`Delete "${product.name}"?`)) return
  try {
    await api.delete(`/admin/products/${product.id}`)
    products.value = products.value.filter((p: any) => p.id !== product.id)
  } catch (e: any) {
    alert(e.response?.data?.message || 'Failed to delete product')
  }
}

function onImgError(e: Event) {
  const img = e.target as HTMLImageElement
  img.style.display = 'none'
}
</script>

<style scoped>
.admin-products {
  max-width: 1200px;
  margin: 0 auto;
  padding: 2rem;
}
.page-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 1.5rem;
}
.page-header h1 {
  font-size: 1.5rem;
  font-weight: 700;
  color: #1e293b;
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
.products-table-wrapper {
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 0.75rem;
  overflow: hidden;
  box-shadow: 0 1px 2px rgba(0,0,0,0.05);
}
.products-table {
  width: 100%;
  border-collapse: collapse;
}
.products-table th {
  background: #f8fafc;
  padding: 0.875rem 1rem;
  text-align: left;
  font-size: 0.75rem;
  font-weight: 600;
  text-transform: uppercase;
  color: #64748b;
  border-bottom: 1px solid #e2e8f0;
}
.products-table td {
  padding: 0.875rem 1rem;
  border-bottom: 1px solid #f1f5f9;
  font-size: 0.9rem;
  color: #374151;
}
.products-table tr:last-child td {
  border-bottom: none;
}
.thumb-img {
  width: 48px;
  height: 48px;
  object-fit: cover;
  border-radius: 0.375rem;
  border: 1px solid #e2e8f0;
}
.no-image {
  color: #94a3b8;
  font-size: 0.75rem;
  background: #f1f5f9;
  padding: 0.25rem 0.5rem;
  border-radius: 0.25rem;
}
.badge {
  padding: 0.25rem 0.75rem;
  border-radius: 9999px;
  font-size: 0.75rem;
  font-weight: 600;
}
.badge-active {
  background: #f0fdf4;
  color: #166534;
}
.badge-inactive {
  background: #fef2f2;
  color: #991b1b;
}
.actions {
  display: flex;
  gap: 0.5rem;
}
.btn-edit {
  padding: 0.375rem 0.75rem;
  background: #ffffff;
  color: #374151;
  border: 1px solid #d1d5db;
  border-radius: 0.375rem;
  font-size: 0.8rem;
  cursor: pointer;
  transition: all 0.15s;
}
.btn-edit:hover {
  border-color: #4f46e5;
  color: #4f46e5;
}
.btn-delete {
  padding: 0.375rem 0.75rem;
  background: #ffffff;
  color: #dc2626;
  border: 1px solid #fecaca;
  border-radius: 0.375rem;
  font-size: 0.8rem;
  cursor: pointer;
  transition: all 0.15s;
}
.btn-delete:hover {
  background: #fef2f2;
  border-color: #dc2626;
}

/* Modal */
.modal-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.5);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 200;
  padding: 1rem;
}
.modal {
  background: #ffffff;
  border-radius: 0.75rem;
  padding: 2rem;
  width: 100%;
  max-width: 500px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}
.modal h2 {
  font-size: 1.25rem;
  font-weight: 700;
  color: #1e293b;
  margin-bottom: 1.5rem;
}
.modal-form {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}
.form-group {
  display: flex;
  flex-direction: column;
  gap: 0.375rem;
}
.form-group label {
  font-weight: 600;
  font-size: 0.875rem;
  color: #374151;
}
.form-group input, .form-group textarea {
  padding: 0.625rem 0.875rem;
  border: 1px solid #d1d5db;
  border-radius: 0.375rem;
  font-size: 0.95rem;
  transition: border-color 0.15s, box-shadow 0.15s;
}
.form-group input:focus, .form-group textarea:focus {
  outline: none;
  border-color: #4f46e5;
  box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
}
.form-group.checkbox {
  flex-direction: row;
  align-items: center;
  gap: 0.5rem;
}
.form-group.checkbox label {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  cursor: pointer;
}
.message {
  padding: 0.75rem 1rem;
  border-radius: 0.375rem;
  font-size: 0.875rem;
  font-weight: 500;
}
.message-success {
  background: #f0fdf4;
  color: #166534;
  border: 1px solid #bbf7d0;
}
.message-error {
  background: #fef2f2;
  color: #991b1b;
  border: 1px solid #fecaca;
}
.modal-actions {
  display: flex;
  gap: 0.75rem;
  justify-content: flex-end;
  margin-top: 0.5rem;
}
.btn-primary {
  padding: 0.625rem 1.25rem;
  background: #4f46e5;
  color: #fff;
  border: none;
  border-radius: 0.375rem;
  font-size: 0.9rem;
  font-weight: 600;
  cursor: pointer;
  transition: background 0.15s;
}
.btn-primary:hover {
  background: #4338ca;
}
.btn-primary:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}
.btn-cancel {
  padding: 0.625rem 1.25rem;
  background: #ffffff;
  color: #374151;
  border: 1px solid #d1d5db;
  border-radius: 0.375rem;
  font-size: 0.9rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.15s;
}
.btn-cancel:hover {
  border-color: #4f46e5;
  color: #4f46e5;
}
</style>
