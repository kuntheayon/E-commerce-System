<template>
  <div class="register-page">
    <div class="card">
      <h1>Create Account</h1>
      <p class="subtitle">Join us and start shopping</p>
      <form @submit.prevent="handleRegister" class="form">
        <div class="form-group">
          <label for="name">Full Name</label>
          <input v-model="name" type="text" id="name" placeholder="John Doe" required />
        </div>
        <div class="form-group">
          <label for="email">Email</label>
          <input v-model="email" type="email" id="email" placeholder="you@example.com" required />
        </div>
        <div class="form-group">
          <label for="password">Password</label>
          <input v-model="password" type="password" id="password" placeholder="Min 8 characters" required />
        </div>
        <div class="form-group">
          <label for="password_confirmation">Confirm Password</label>
          <input v-model="password_confirmation" type="password" id="password_confirmation" placeholder="Re-enter password" required />
        </div>
        <div v-if="message" :class="['message', success ? 'message-success' : 'message-error']">
          {{ message }}
        </div>
        <button type="submit" class="btn-primary" :disabled="loading">{{ loading ? 'Creating...' : 'Create Account' }}</button>
      </form>
      <p class="footer-text">
        Already have an account? <router-link to="/login" class="link">Sign in</router-link>
      </p>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { useAuthStore } from '@/stores/auth'

const authStore = useAuthStore()
const name = ref('')
const email = ref('')
const password = ref('')
const password_confirmation = ref('')
const message = ref('')
const success = ref(false)
const loading = ref(false)

async function handleRegister() {
  loading.value = true
  message.value = ''
  const result = await authStore.register(name.value, email.value, password.value)
  loading.value = false
  message.value = result.message
  success.value = result.success
  if (result.success) {
    window.location.href = '/'
  }
}
</script>

<style scoped>
.register-page {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #f8fafc;
  padding: 2rem;
}
.card {
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 0.75rem;
  padding: 2.5rem;
  width: 100%;
  max-width: 420px;
  box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}
h1 {
  font-size: 1.75rem;
  font-weight: 700;
  color: #1e293b;
  margin-bottom: 0.25rem;
}
.subtitle {
  color: #64748b;
  margin-bottom: 2rem;
  font-size: 0.95rem;
}
.form {
  display: flex;
  flex-direction: column;
  gap: 1.25rem;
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
.footer-text {
  text-align: center;
  margin-top: 1.5rem;
  font-size: 0.875rem;
  color: #64748b;
}
.link {
  color: #4f46e5;
  font-weight: 600;
  text-decoration: none;
}
.link:hover {
  text-decoration: underline;
}
</style>
