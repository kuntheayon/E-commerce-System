<template>
  <div class="admin-products">
    <!-- Page Header -->
    <div class="page-header">
      <div>
        <h1 class="page-title">Manage Products</h1>
        <p class="page-subtitle">View and manage your product inventory</p>
      </div>
      <button @click="openCreateModal" class="btn-primary">
        <span class="btn-icon">+</span> Add Product
      </button>
    </div>

    <!-- Loading State -->
    <div v-if="loading" class="loading-state">
      <div class="loading-spinner"></div>
      <p>Loading products...</p>
    </div>

    <!-- Error State -->
    <div v-else-if="error" class="error-state">
      <p>{{ error }}</p>
      <button @click="loadProducts" class="btn-retry">Retry</button>
    </div>

    <!-- Product Table -->
    <div v-else class="table-wrapper">
      <table class="admin-table">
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
              <img 
                v-if="product.image_url && !imageLoadErrors.has(product.id)" 
                :src="product.image_url" 
                :alt="product.name" 
                class="thumb-img" 
                @error="onImgError($event, product.id)"
              />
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
          <!-- Product Name -->
          <div class="form-group">
            <label for="name">Product Name</label>
            <input id="name" v-model="form.name" type="text" placeholder="Enter product name" required />
          </div>

          <!-- Slug (auto-generated) -->
          <div class="form-group">
            <label for="slug">Slug <span class="form-hint">(optional, auto-generated from name)</span></label>
            <input id="slug" v-model="form.slug" type="text" placeholder="product-slug" />
          </div>

          <!-- Price & Stock -->
          <div class="form-row">
            <div class="form-group">
              <label for="price">Price ($)</label>
              <input id="price" v-model.number="form.price" type="number" step="0.01" min="0" placeholder="0.00" required />
            </div>
            <div class="form-group">
              <label for="stock">Stock Quantity</label>
              <input id="stock" v-model.number="form.stock" type="number" min="0" placeholder="0" required />
            </div>
          </div>

          <!-- Category -->
          <div class="form-group">
            <label for="category">Category <span class="required">*</span></label>
            <select id="category" v-model="form.category_id" required :disabled="categories.length === 0">
              <option :value="null" disabled>Select a category</option>
              <option v-for="category in categories" :key="category.id" :value="category.id">
                {{ category.name }}
              </option>
            </select>
          </div>

          <!-- Description -->
          <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" v-model="form.description" rows="3" placeholder="Product description..."></textarea>
          </div>

          <!-- Image Upload -->
          <div class="form-group">
            <label>Product Image</label>
            <div class="upload-area">
              <input type="file" @change="handleImageSelect" accept="image/*" id="image-input" />
              <label for="image-input" class="upload-label">
                <span v-if="!imagePreview" class="upload-placeholder">
                  <span class="upload-icon">📷</span>
                  <span>Choose an image</span>
                </span>
                <img v-if="imagePreview" :src="imagePreview" alt="Preview" class="image-preview" />
              </label>
              <button v-if="imagePreview" @click="clearImage" type="button" class="btn-clear-img">×</button>
            </div>
            <small class="help-text">Supported: JPG, PNG, GIF (max 2MB)</small>
          </div>

          <!-- Active Status -->
          <div class="form-group checkbox">
            <label>
              <input v-model="form.is_active" type="checkbox" />
              <span class="checkbox-label">Active (visible in store)</span>
            </label>
          </div>

          <!-- Form Message -->
          <div v-if="formMessage" :class="['message', formSuccess ? 'message-success' : 'message-error']">
            {{ formMessage }}
          </div>

          <!-- Modal Actions -->
          <div class="modal-actions">
            <button type="button" @click="closeModal" class="btn-cancel">Cancel</button>
            <button type="submit" class="btn-primary" :disabled="saving">
              {{ saving ? 'Saving...' : 'Save Product' }}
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

// Types
interface Product {
  id: number
  name: string
  slug: string
  description: string
  price: number
  stock: number
  category_id: number | null
  image: string
  image_url?: string | null
  is_active: boolean
  created_at: string
  updated_at: string
  category?: { id: number; name: string }
}

interface Category {
  id: number
  name: string
}

// State
const products = ref<Product[]>([])
const categories = ref<Category[]>([])
const loading = ref(true)
const error = ref('')
const showModal = ref(false)
const editingProduct = ref<Product | null>(null)
const saving = ref(false)
const formMessage = ref('')
const formSuccess = ref(false)
const selectedImage = ref<File | null>(null)
const imagePreview = ref<string | null>(null)
const imageLoadErrors = ref<Map<number, boolean>>(new Map())

const form = ref({
   name: '',
   slug: '',
   description: '',
   price: 0,
   stock: 0,
   category_id: null as number | null,
   image: '',
   is_active: true,
})

// Lifecycle
onMounted(() => {
   Promise.all([loadProducts(), loadCategories()])
 })

// Load products from API
async function loadProducts() {
   loading.value = true
   error.value = ''
   imageLoadErrors.value = new Map()
   try {
     const response = await api.get('/admin/products')
     products.value = response.data
   } catch (e: any) {
     console.error('API Error:', e.response?.data || e.message)
     error.value = e.response?.data?.message || e.response?.data?.error || 'Failed to load products'
   } finally {
     loading.value = false
   }
 }

// Load categories for dropdown
async function loadCategories() {
  try {
    const response = await api.get('/admin/categories')
    categories.value = response.data
  } catch (e: any) {
    console.error('Failed to load categories', e)
  }
}

// Open modal for creating new product
function openCreateModal() {
   editingProduct.value = null
   form.value = {
     name: '',
     slug: '',
     description: '',
     price: 0,
     stock: 0,
     category_id: null,
     image: '',
     is_active: true,
   }
  selectedImage.value = null
  imagePreview.value = null
  formMessage.value = ''
  loadCategories().finally(() => {
    showModal.value = true
  })
}

// Open modal for editing existing product
function openEditModal(product: Product) {
   editingProduct.value = product
   form.value = {
     name: product.name || '',
     slug: product.slug || '',
     description: product.description || '',
     price: product.price || 0,
     stock: product.stock || 0,
     category_id: product.category_id || null,
     image: product.image || '',
     is_active: product.is_active ?? true,
   }
  selectedImage.value = null
  imagePreview.value = product.image_url || null
  formMessage.value = ''
  loadCategories().finally(() => {
    showModal.value = true
  })
}

// Close modal and reset state
function closeModal() {
  showModal.value = false
  editingProduct.value = null
  selectedImage.value = null
  imagePreview.value = null
}

// Handle file selection for image upload
function handleImageSelect(event: Event) {
  const input = event.target as HTMLInputElement
  if (input.files && input.files[0]) {
    selectedImage.value = input.files[0]
    const reader = new FileReader()
    reader.onload = (e) => {
      imagePreview.value = e.target?.result as string
    }
    reader.readAsDataURL(input.files[0])
  }
}

// Clear selected image
function clearImage() {
  selectedImage.value = null
  imagePreview.value = null
  const input = document.getElementById('image-input') as HTMLInputElement
  if (input) input.value = ''
}

// Save product (create or update)
async function saveProduct() {
   saving.value = true
   formMessage.value = ''
   try {
     const formData = new FormData()
     formData.append('name', form.value.name)
     if (form.value.slug) formData.append('slug', form.value.slug)
     formData.append('description', form.value.description)
     formData.append('price', String(form.value.price))
     formData.append('stock', String(form.value.stock))
     formData.append('is_active', form.value.is_active ? '1' : '0')
     if (form.value.category_id) {
       formData.append('category_id', String(form.value.category_id))
     }
     
     if (selectedImage.value) {
       formData.append('image', selectedImage.value)
     }

     if (editingProduct.value) {
       const response = await api.put(`/admin/products/${editingProduct.value.id}`, formData)
       const idx = products.value.findIndex((p: Product) => p.id === editingProduct.value!.id)
       if (idx >= 0) products.value[idx] = response.data
       formMessage.value = 'Product updated successfully'
       formSuccess.value = true
     } else {
       const response = await api.post('/admin/products', formData)
       products.value.unshift(response.data)
       formMessage.value = 'Product created successfully'
       formSuccess.value = true
     }
     setTimeout(closeModal, 800)
   } catch (e: any) {
     const errorMsg = e.response?.data?.message || 
       (e.response?.data?.errors ? Object.values(e.response.data.errors).flat().join(' ') : 'Failed to save product')
     formMessage.value = errorMsg
     formSuccess.value = false
   } finally {
     saving.value = false
   }
 }

// Delete product with confirmation
async function deleteProduct(product: Product) {
  if (!confirm(`Delete "${product.name}"? This action cannot be undone.`)) return
  try {
    await api.delete(`/admin/products/${product.id}`)
    products.value = products.value.filter((p: Product) => p.id !== product.id)
  } catch (e: any) {
    alert(e.response?.data?.message || 'Failed to delete product')
  }
}

// Handle image load error
function onImgError(_e: Event, productId: number) {
  imageLoadErrors.value.set(productId, true)
}
</script>

<style scoped>
/* ===== Page Header ===== */
.admin-products {
  max-width: 1200px;
}

.page-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 2rem;
}

.page-title {
  font-size: 1.75rem;
  font-weight: 700;
  color: #1e293b;
  margin: 0;
}

.page-subtitle {
  color: #64748b;
  font-size: 0.95rem;
  margin: 0.25rem 0 0;
}

.btn-icon {
  font-size: 1.1rem;
}

/* ===== Table Styles ===== */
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

/* ===== Form Layout ===== */
.form-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1rem;
}

.form-hint {
  color: #94a3b8;
  font-size: 0.75rem;
  font-weight: normal;
}

.checkbox-label {
  margin-left: 0.5rem;
  color: #374151;
}
</style>