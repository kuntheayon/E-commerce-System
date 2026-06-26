<template>
  <nav class="navbar">
    <div class="nav-content">
      <router-link to="/" class="logo">Online Shop</router-link>
      <div class="nav-links">
        <router-link to="/">Home</router-link>
        <router-link to="/products">Products</router-link>
        <template v-if="authStore.isAuthenticated">
          <template v-if="authStore.isAdmin">
            <router-link to="/admin/products">Admin</router-link>
          </template>
          <router-link to="/wishlist">Wishlist</router-link>
          <router-link to="/cart">Cart</router-link>
          <router-link to="/orders">Orders</router-link>
          <router-link to="/profile">Profile</router-link>
          <router-link to="/checkout">Checkout</router-link>
          <button @click="authStore.logout" class="btn-logout">Logout</button>
        </template>
        <template v-else>
          <router-link to="/login">Login</router-link>
          <router-link to="/register">Register</router-link>
        </template>
      </div>
    </div>
  </nav>
</template>

<script setup lang="ts">
import { useAuthStore } from '@/stores/auth'
const authStore = useAuthStore()
</script>

<style scoped>
.navbar {
  background: #ffffff;
  border-bottom: 1px solid #e2e8f0;
  padding: 1rem 2rem;
  position: sticky;
  top: 0;
  z-index: 100;
  box-shadow: 0 1px 2px rgba(0,0,0,0.05);
}
.nav-content {
  max-width: 1200px;
  margin: 0 auto;
  display: flex;
  justify-content: space-between;
  align-items: center;
}
.logo {
  font-weight: 700;
  font-size: 1.25rem;
  color: #4f46e5;
  letter-spacing: -0.025em;
}
.nav-links {
  display: flex;
  gap: 1.5rem;
  align-items: center;
}
.nav-links a {
  color: #475569;
  font-weight: 500;
  font-size: 0.875rem;
  transition: color 0.15s;
}
.nav-links a:hover {
  color: #4f46e5;
}
.btn-logout {
  background: none;
  border: 1px solid #e2e8f0;
  color: #475569;
  font-size: 0.875rem;
  font-weight: 500;
  padding: 0.375rem 0.75rem;
  border-radius: 0.375rem;
  transition: all 0.15s;
}
.btn-logout:hover {
  border-color: #4f46e5;
  color: #4f46e5;
}
</style>
