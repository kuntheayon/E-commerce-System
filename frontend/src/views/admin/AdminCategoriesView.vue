<template>
  <div class="admin-categories">
    <!-- Page Header -->
    <div class="page-header">
      <div>
        <h1 class="page-title">Categories</h1>
        <p class="page-subtitle">Manage product categories</p>
      </div>
      <button @click="openCreateModal" class="btn-primary">
        <span class="btn-icon">+</span> Add Category
      </button>
    </div>

    <!-- Loading State -->
    <div v-if="loading" class="loading-state">Loading categories...</div>

    <!-- Error State -->
    <div v-else-if="error" class="error-state">
      <p>{{ error }}</p>
      <button @click="loadCategories" class="btn-retry">Retry</button>
    </div>

    <!-- Categories Table -->
    <div v-else class="table-wrapper">
      <table class="admin-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Slug</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="category in categories" :key="category.id">
            <td>#{{ category.id }}</td>
            <td>{{ category.name }}</td>
            <td>{{ category.slug }}</td>
            <td>
              <span :class="['badge', category.is_active ? 'badge-active' : 'badge-inactive']">
                {{ category.is_active ? 'Active' : 'Inactive' }}
              </span>
            </td>
            <td class="actions">
              <button @click="openEditModal(category)" class="btn-edit">Edit</button>
              <button @click="deleteCategory(category)" class="btn-delete">Delete</button>
            </td>
          </tr>
        </tbody>
      </table>
      <div v-if="categories.length === 0" class="empty-state">No categories found.</div>
    </div>

    <!-- Create/Edit Modal -->
    <div v-if="showModal" class="modal-overlay" @click.self="closeModal">
      <div class="modal">
        <h2>{{ editingCategory ? 'Edit Category' : 'Add Category' }}</h2>
        <form @submit.prevent="saveCategory" class="modal-form">
          <!-- Category Name -->
          <div class="form-group">
            <label for="name">Category Name</label>
            <input id="name" v-model="form.name" type="text" placeholder="Enter category name" required />
          </div>

          <!-- Slug -->
          <div class="form-group">
            <label for="slug">Slug <span class="form-hint">(optional, auto-generated)</span></label>
            <input id="slug" v-model="form.slug" type="text" placeholder="category-slug" />
          </div>

          <!-- Description -->
          <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" v-model="form.description" rows="3" placeholder="Category description..."></textarea>
          </div>

          <!-- Active Status -->
          <div class="form-group checkbox">
            <label>
              <input v-model="form.is_active" type="checkbox" />
              <span class="checkbox-label">Active</span>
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
              {{ saving ? 'Saving...' : 'Save Category' }}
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
interface Category {
  id: number
  name: string
  slug: string
  description?: string
  is_active: boolean
}

// State
const categories = ref<Category[]>([])
const loading = ref(true)
const error = ref('')
const showModal = ref(false)
const editingCategory = ref<Category | null>(null)
const saving = ref(false)
const formMessage = ref('')
const formSuccess = ref(false)

const form = ref({
  name: '',
  slug: '',
  description: '',
  is_active: true,
})

// Lifecycle
onMounted(() => {
  loadCategories()
})

// Load categories from API
async function loadCategories() {
   loading.value = true
   error.value = ''
   try {
     const response = await api.get('/admin/categories')
     categories.value = response.data
   } catch (e: any) {
     console.error('API Error:', e.response?.data || e.message)
     error.value = e.response?.data?.message || e.response?.data?.error || 'Failed to load categories'
   } finally {
     loading.value = false
   }
 }

// Open modal for creating new category
function openCreateModal() {
  editingCategory.value = null
  form.value = { name: '', slug: '', description: '', is_active: true }
  formMessage.value = ''
  showModal.value = true
}

// Open modal for editing existing category
function openEditModal(category: Category) {
  editingCategory.value = category
  form.value = {
    name: category.name,
    slug: category.slug || '',
    description: category.description || '',
    is_active: category.is_active,
  }
  formMessage.value = ''
  showModal.value = true
}

// Close modal
function closeModal() {
  showModal.value = false
  editingCategory.value = null
}

// Save category (create or update)
async function saveCategory() {
   saving.value = true
   formMessage.value = ''
   try {
     const payload: Record<string, any> = {
       name: form.value.name,
       slug: form.value.slug || undefined,
       description: form.value.description,
       is_active: form.value.is_active ? 1 : 0
     }
     
     if (editingCategory.value) {
       const response = await api.put(`/admin/categories/${editingCategory.value.id}`, payload)
       const idx = categories.value.findIndex((c: Category) => c.id === editingCategory.value!.id)
       if (idx >= 0) categories.value[idx] = response.data
       formMessage.value = 'Category updated successfully'
       formSuccess.value = true
     } else {
       const response = await api.post('/admin/categories', { name: payload.name, description: payload.description, is_active: payload.is_active })
       categories.value.unshift(response.data)
       formMessage.value = 'Category created successfully'
       formSuccess.value = true
     }
     setTimeout(closeModal, 800)
   } catch (e: any) {
     formMessage.value = e.response?.data?.message || 'Failed to save category'
     formSuccess.value = false
   } finally {
     saving.value = false
   }
 }

// Delete category with confirmation
async function deleteCategory(category: Category) {
  if (!confirm(`Delete "${category.name}"? All products in this category will be affected.`)) return
  try {
    await api.delete(`/admin/categories/${category.id}`)
    categories.value = categories.value.filter((c: Category) => c.id !== category.id)
  } catch (e: any) {
    alert(e.response?.data?.message || 'Failed to delete category')
  }
}
</script>

<style scoped>
/* ===== Page Header ===== */
.admin-categories {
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

/* ===== Form Styles ===== */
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