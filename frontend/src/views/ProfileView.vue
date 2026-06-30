<template>
  <div class="profile-page">
    <div class="profile-card">
      <div class="profile-header">
        <h1 class="page-title">My Profile</h1>
        <p class="page-subtitle">Manage your account settings</p>
      </div>

      <div v-if="loading" class="loading-wrapper">
        <div class="skeleton-avatar"></div>
        <div class="skeleton-body">
          <div class="skeleton-line skeleton-line-lg"></div>
          <div class="skeleton-line skeleton-line-md"></div>
        </div>
      </div>
      <div v-else-if="error" class="error-state">
        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="12" cy="12" r="10"></circle>
          <line x1="12" y1="8" x2="12" y2="12"></line>
          <line x1="12" y1="16" x2="12.01" y2="16"></line>
        </svg>
        <p>{{ error }}</p>
        <button @click="loadProfile" class="btn btn-secondary btn-sm">Retry</button>
      </div>
      <div v-else>
        <form @submit.prevent="updateProfile" class="profile-form">
          <div class="avatar-section">
            <div class="avatar-image-wrap">
              <img v-if="avatarPreview" :src="avatarPreview" alt="Avatar" class="avatar-img" />
              <div v-else class="avatar-placeholder">
                <span>{{ user?.name?.[0] || '?' }}</span>
              </div>
            </div>
            <div class="avatar-actions">
              <label for="avatar-input" class="btn btn-secondary btn-sm">Change Photo</label>
              <input type="file" id="avatar-input" @change="handleAvatarSelect" accept="image/*" hidden />
            </div>
          </div>

          <div class="form-grid">
            <div class="form-col">
              <label class="form-label">Full Name</label>
              <input v-model="form.name" type="text" class="form-input" required />
            </div>
            <div class="form-col">
              <label class="form-label">Email</label>
              <input v-model="form.email" type="email" class="form-input" required />
            </div>
          </div>

          <div class="alert" v-if="profileMessage" :class="profileSuccess ? 'alert-success' : 'alert-error'">
            <svg v-if="profileSuccess" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
              <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
            <svg v-else width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="12" r="10"></circle>
              <line x1="12" y1="8" x2="12" y2="12"></line>
              <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
            <span>{{ profileMessage }}</span>
          </div>

          <button type="submit" :disabled="updating" class="btn btn-primary">
            <span v-if="updating" class="spinner-sm"></span>
            {{ updating ? 'Saving...' : 'Save Changes' }}
          </button>
        </form>

        <hr class="section-divider" />

        <div class="password-section">
          <h2 class="section-title">Change Password</h2>
          <form @submit.prevent="changePassword" class="password-form">
            <div class="form-col-full">
              <label class="form-label">Current Password</label>
              <input v-model="passwordForm.current_password" type="password" class="form-input" />
            </div>
            <div class="form-grid">
              <div class="form-col">
                <label class="form-label">New Password</label>
                <input v-model="passwordForm.password" type="password" class="form-input" />
              </div>
              <div class="form-col">
                <label class="form-label">Confirm New Password</label>
                <input v-model="passwordForm.password_confirmation" type="password" class="form-input" />
              </div>
            </div>

            <div class="alert" v-if="passwordMessage" :class="passwordSuccess ? 'alert-success' : 'alert-error'">
              <svg v-if="passwordSuccess" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22 4 12 14.01 9 11.01"></polyline>
              </svg>
              <svg v-else width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
              </svg>
              <span>{{ passwordMessage }}</span>
            </div>

            <button type="button" @click="changePassword" :disabled="changing" class="btn btn-secondary">
              <span v-if="changing" class="spinner-sm"></span>
              {{ changing ? 'Updating...' : 'Update Password' }}
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { api } from '@/services/api'

const user = ref<any>(null)
const loading = ref(true)
const error = ref('')
const updating = ref(false)
const changing = ref(false)
const profileMessage = ref('')
const profileSuccess = ref(false)
const passwordMessage = ref('')
const passwordSuccess = ref(false)
const selectedAvatar = ref<File | null>(null)
const avatarPreview = ref<string | null>(null)

const form = ref({ name: '', email: '' })
const passwordForm = ref({ current_password: '', password: '', password_confirmation: '' })

function loadProfile() {
  loading.value = true
  error.value = ''
  api.get('/profile').then((response: any) => {
    user.value = response.data
    form.value.name = response.data.name
    form.value.email = response.data.email
    avatarPreview.value = response.data.avatar_url || null
  }).catch((e: any) => {
    error.value = e.response?.data?.message || 'Failed to load profile'
  }).finally(() => {
    loading.value = false
  })
}

onMounted(() => {
  loadProfile()
})

function handleAvatarSelect(event: Event) {
  const input = event.target as HTMLInputElement
  if (input.files && input.files[0]) {
    selectedAvatar.value = input.files[0]
    const reader = new FileReader()
    reader.onload = (e) => {
      avatarPreview.value = e.target?.result as string
    }
    reader.readAsDataURL(input.files[0])
  }
}

async function updateProfile() {
  updating.value = true
  profileMessage.value = ''
  try {
    const formData = new FormData()
    formData.append('name', form.value.name)
    formData.append('email', form.value.email)
    if (selectedAvatar.value) {
      formData.append('avatar', selectedAvatar.value)
    }
    const response = await api.post('/profile', formData)
    user.value = response.data
    profileMessage.value = 'Profile updated successfully'
    profileSuccess.value = true
  } catch (e: any) {
    profileMessage.value = e.response?.data?.message || 'Failed to update profile'
    profileSuccess.value = false
  } finally {
    updating.value = false
  }
}

async function changePassword() {
  changing.value = true
  passwordMessage.value = ''
  try {
    await api.put('/profile/password', passwordForm.value)
    passwordMessage.value = 'Password changed successfully'
    passwordSuccess.value = true
    passwordForm.value = { current_password: '', password: '', password_confirmation: '' }
  } catch (e: any) {
    passwordMessage.value = e.response?.data?.message || 'Failed to change password'
    passwordSuccess.value = false
  } finally {
    changing.value = false
  }
}
</script>

<style scoped>
.profile-page {
  max-width: 720px;
  margin: 0 auto;
  padding: 2rem 1.5rem;
}

.profile-card {
  background: var(--color-surface);
  border: 1px solid var(--color-border);
  border-radius: var(--radius-xl);
  padding: 2rem;
}

.profile-header {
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
  align-items: center;
  gap: 1.5rem;
  padding: 2rem;
}

.skeleton-avatar {
  width: 96px;
  height: 96px;
  border-radius: 50%;
  background: linear-gradient(90deg, var(--color-border) 25%, var(--color-bg) 50%, var(--color-border) 75%);
  background-size: 200% 100%;
  animation: shimmer 1.5s infinite;
}

.skeleton-body {
  display: flex;
  flex-direction: column;
  gap: 1rem;
  width: 100%;
}

.skeleton-line {
  height: 14px;
  border-radius: 7px;
  background: linear-gradient(90deg, var(--color-border) 25%, var(--color-bg) 50%, var(--color-border) 75%);
  background-size: 200% 100%;
  animation: shimmer 1.5s infinite;
}

.skeleton-line-sm { width: 50%; }
.skeleton-line-md { width: 75%; }
.skeleton-line-lg { width: 60%; height: 18px; }

@keyframes shimmer {
  0% { background-position: 200% 0; }
  100% { background-position: -200% 0; }
}

.error-state {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 1rem;
  padding: 2rem;
  color: var(--color-error);
  text-align: center;
  background: var(--color-error-light);
  border-radius: var(--radius-xl);
}

.error-state p {
  font-weight: 500;
}

.avatar-section {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 1rem;
  margin-bottom: 2rem;
}

.avatar-image-wrap {
  width: 96px;
  height: 96px;
  border-radius: 50%;
  overflow: hidden;
  background: var(--color-bg);
  border: 3px solid var(--color-surface);
  box-shadow: var(--shadow-md);
}

.avatar-img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.avatar-placeholder {
  width: 100%;
  height: 100%;
  background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-primary-dark) 100%);
  color: #fff;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 2rem;
  font-weight: 700;
}

.profile-form {
  display: flex;
  flex-direction: column;
  gap: 1.25rem;
}

.form-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1rem;
}

.form-col {
  display: flex;
  flex-direction: column;
  gap: 0.375rem;
}

.form-col-full {
  display: flex;
  flex-direction: column;
  gap: 0.375rem;
  margin-top: 0.375rem;
}

.form-label {
  font-size: 0.8rem;
  font-weight: 600;
  color: var(--color-text-secondary);
  letter-spacing: 0.01em;
}

.form-input {
  padding: 0.625rem 0.875rem;
  border: 1px solid var(--color-border);
  border-radius: var(--radius);
  font-size: 0.9rem;
  color: var(--color-text);
  background: var(--color-surface);
  transition: border-color var(--transition), box-shadow var(--transition);
}

.form-input:focus {
  outline: none;
  border-color: var(--color-primary);
  box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.12);
}

.alert {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  padding: 0.875rem 1rem;
  border-radius: var(--radius);
  font-size: 0.875rem;
  font-weight: 500;
}

.alert-success {
  background: var(--color-success-light);
  color: #065f46;
  border: 1px solid #a7f3d0;
}

.alert-error {
  background: var(--color-error-light);
  color: #991b1b;
  border: 1px solid #fecaca;
}

.section-divider {
  border: none;
  border-top: 1px solid var(--color-border);
  margin: 2.5rem 0;
}

.password-section {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.section-title {
  font-size: 1.25rem;
  font-weight: 700;
  letter-spacing: -0.015em;
}

.password-form {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.spinner-sm {
  width: 16px;
  height: 16px;
  border: 2px solid rgba(255, 255, 255, 0.3);
  border-top-color: #fff;
  border-radius: 50%;
  animation: spin 0.8s linear infinite;
  display: inline-block;
  margin-right: 0.5rem;
}

@keyframes spin {
  to { transform: rotate(360deg); }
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
  padding: 0.625rem 1.25rem;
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
