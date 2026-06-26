<template>
  <div class="profile-page">
    <div class="card">
      <h1>My Profile</h1>
      <div v-if="loading" class="loading-state">Loading profile...</div>
      <div v-else-if="error" class="error-state">
        <p>{{ error }}</p>
        <button @click="loadProfile" class="btn-retry">Retry</button>
      </div>
      <form v-else @submit.prevent="updateProfile" class="profile-form">
        <div class="form-group">
          <label>Name</label>
          <input v-model="form.name" type="text" required />
        </div>
        <div class="form-group">
          <label>Email</label>
          <input v-model="form.email" type="email" required />
        </div>
        <button type="submit" class="btn-primary" :disabled="updating">{{ updating ? 'Saving...' : 'Update Profile' }}</button>
        <p v-if="profileMessage" :class="profileSuccess ? 'message-success' : 'message-error'">
          {{ profileMessage }}
        </p>
      </form>
      <hr class="divider" />
      <h2>Change Password</h2>
      <form @submit.prevent="changePassword" class="password-form">
        <div class="form-group">
          <label>Current Password</label>
          <input v-model="passwordForm.current_password" type="password" />
        </div>
        <div class="form-group">
          <label>New Password</label>
          <input v-model="passwordForm.password" type="password" />
        </div>
        <div class="form-group">
          <label>Confirm New Password</label>
          <input v-model="passwordForm.password_confirmation" type="password" />
        </div>
        <button type="button" @click="changePassword" class="btn-secondary" :disabled="changing">
          {{ changing ? 'Updating...' : 'Change Password' }}
        </button>
        <p v-if="passwordMessage" :class="passwordSuccess ? 'message-success' : 'message-error'">
          {{ passwordMessage }}
        </p>
      </form>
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

const form = ref({ name: '', email: '' })
const passwordForm = ref({ current_password: '', password: '', password_confirmation: '' })

function loadProfile() {
  loading.value = true
  error.value = ''
  api.get('/profile').then((response: any) => {
    user.value = response.data
    form.value.name = response.data.name
    form.value.email = response.data.email
  }).catch((e: any) => {
    error.value = e.response?.data?.message || 'Failed to load profile'
  }).finally(() => {
    loading.value = false
  })
}

onMounted(() => {
  loadProfile()
})

async function updateProfile() {
  updating.value = true
  profileMessage.value = ''
  try {
    const response = await api.put('/profile', form.value)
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
  max-width: 650px;
  margin: 0 auto;
  padding: 2rem;
}
.card {
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 0.75rem;
  padding: 2rem;
  box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}
h1 {
  font-size: 1.5rem;
  font-weight: 700;
  color: #1e293b;
  margin-bottom: 1.5rem;
}
h2 {
  font-size: 1.125rem;
  font-weight: 600;
  color: #1e293b;
  margin-bottom: 1rem;
}
.loading-state {
  text-align: center;
  padding: 3rem;
  color: #64748b;
}
.error-state {
  text-align: center;
  padding: 2rem;
}
.error-state p {
  color: #dc2626;
  margin-bottom: 1rem;
}
.profile-form {
  display: flex;
  flex-direction: column;
  gap: 1.25rem;
}
.password-form {
  display: flex;
  flex-direction: column;
  gap: 1rem;
  margin-top: 0.5rem;
}
.form-group {
  display: flex;
  flex-direction: column;
  gap: 0.375rem;
}
label {
  font-weight: 600;
  font-size: 0.875rem;
  color: #374151;
}
input {
  padding: 0.625rem 0.875rem;
  border: 1px solid #d1d5db;
  border-radius: 0.375rem;
  font-size: 0.95rem;
  transition: border-color 0.15s, box-shadow 0.15s;
}
input:focus {
  outline: none;
  border-color: #4f46e5;
  box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
}
.btn-primary {
  padding: 0.75rem;
  background: #4f46e5;
  color: #fff;
  border: none;
  border-radius: 0.375rem;
  font-size: 0.95rem;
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
.btn-secondary {
  padding: 0.625rem 1.25rem;
  background: #ffffff;
  color: #374151;
  border: 1px solid #d1d5db;
  border-radius: 0.375rem;
  font-size: 0.875rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.15s;
}
.btn-secondary:hover {
  border-color: #4f46e5;
  color: #4f46e5;
}
.btn-secondary:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}
.btn-retry {
  padding: 0.5rem 1rem;
  background: #4f46e5;
  color: #fff;
  border: none;
  border-radius: 0.375rem;
  cursor: pointer;
  font-size: 0.875rem;
}
.divider {
  border: none;
  border-top: 1px solid #e2e8f0;
  margin: 2rem 0;
}
.message-success {
  color: #166534;
  font-weight: 500;
  font-size: 0.875rem;
}
.message-error {
  color: #dc2626;
  font-weight: 500;
  font-size: 0.875rem;
}
</style>
