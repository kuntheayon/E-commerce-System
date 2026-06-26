import { ref, computed } from 'vue'
import { defineStore } from 'pinia'
import { api } from '@/services/api'

export interface User {
  id: number
  name: string
  email: string
  role: string
}

export const useAuthStore = defineStore('auth', () => {
  const user = ref<User | null>(null)
  const token = ref<string | null>(localStorage.getItem('token'))

  const isAuthenticated = computed(() => !!token.value)
  const isAdmin = computed(() => user.value?.role === 'admin')

  function setAuth(userData: User, authToken: string) {
    user.value = userData
    token.value = authToken
    localStorage.setItem('token', authToken)
  }

  function clearAuth() {
    user.value = null
    token.value = null
    localStorage.removeItem('token')
  }

  async function login(email: string, password: string) {
    try {
      const response = await api.post('/login', { email, password })
      console.log('Login response:', response.data)
      const userData = response.data.user
      const authToken = response.data.token
      setAuth(userData, authToken)
      api.defaults.headers.common.Authorization = `Bearer ${authToken}`
      return { success: true, user: userData }
    } catch (error: any) {
      console.error('Login error:', error.response?.status, error.response?.data)
      return {
        success: false,
        message: error.response?.data?.message || 'Login failed',
      }
    }
  }

  async function register(name: string, email: string, password: string) {
    try {
      const response = await api.post('/register', {
        name,
        email,
        password,
        password_confirmation: password,
      })
      const userData = response.data.user
      const authToken = response.data.token
      setAuth(userData, authToken)
      api.defaults.headers.common.Authorization = `Bearer ${authToken}`
      return { success: true }
    } catch (error: any) {
      return {
        success: false,
        message: error.response?.data?.message || 'Registration failed',
      }
    }
  }

  async function logout() {
    try {
      await api.post('/logout')
    } catch (error) {
      // ignore
    } finally {
      clearAuth()
      delete api.defaults.headers.common.Authorization
    }
  }

  async function fetchProfile() {
    try {
      const response = await api.get('/profile')
      user.value = response.data
      return response.data
    } catch (error) {
      clearAuth()
      return null
    }
  }

  function init() {
    const savedToken = localStorage.getItem('token')
    if (savedToken) {
      token.value = savedToken
      api.defaults.headers.common.Authorization = `Bearer ${savedToken}`
      fetchProfile()
    }
  }

  return {
    user,
    token,
    isAuthenticated,
    isAdmin,
    login,
    register,
    logout,
    fetchProfile,
    init,
    setAuth,
    clearAuth,
  }
})
