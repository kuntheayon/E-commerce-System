<template>
  <div class="product-card">
    <div class="product-image">
      <img 
        v-if="hasValidImage" 
        :src="productImage" 
        :alt="product.name"
        @error="handleImageError"
        loading="lazy"
      />
      <div v-else class="image-placeholder">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
          <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
          <circle cx="8.5" cy="8.5" r="1.5"></circle>
          <polyline points="21 15 16 10 5 21"></polyline>
        </svg>
        <span>No Image</span>
      </div>
    </div>
    <div class="product-info">
      <h3>{{ product.name }}</h3>
      <p class="price">${{ product.price }}</p>
      <router-link :to="`/products/${product.id}`" class="view-btn">View Details</router-link>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue'

const props = defineProps<{
  product: {
    id: number
    name: string
    price: number
    image?: string | null
    image_url?: string | null
    images?: Array<{ image_url: string }> | null
    primary_image?: { image_url: string } | null
  }
}>()

const imageError = ref(false)

const productImage = computed(() => {
  if (imageError.value) return ''
  if (props.product.image_url) return props.product.image_url
  if (props.product.primary_image?.image_url) return props.product.primary_image.image_url
  if (props.product.images && props.product.images.length > 0 && props.product.images[0]?.image_url) {
    return props.product.images[0].image_url
  }
  return ''
})

const hasValidImage = computed(() => {
  return !!productImage.value && !imageError.value
})

function handleImageError() {
  imageError.value = true
}
</script>

<style scoped>
.product-card { 
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 0.75rem;
  overflow: hidden;
  display: flex;
  flex-direction: column;
  transition: box-shadow 0.2s, transform 0.2s;
}
.product-card:hover {
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
  transform: translateY(-2px);
}
.product-image { 
  width: 100%; 
  height: 200px; 
  background: #f8fafc;
  display: flex;
  align-items: center;
  justify-content: center;
}
.product-image img { 
  width: 100%; 
  height: 100%; 
  object-fit: cover; 
}
.image-placeholder { 
  display: flex; 
  flex-direction: column;
  align-items: center; 
  justify-content: center; 
  gap: 0.5rem;
  color: #94a3b8; 
}
.product-info { 
  padding: 1rem; 
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}
.product-info h3 { 
  margin: 0; 
  font-size: 1rem;
  font-weight: 600;
  color: #1e293b;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}
.price { 
  font-weight: 700;
  color: #4f46e5;
  font-size: 1.25rem;
  margin: 0;
}
.view-btn {
  display: inline-block;
  padding: 0.5rem 1rem;
  background: #4f46e5;
  color: #fff;
  text-decoration: none;
  border-radius: 0.375rem;
  font-size: 0.875rem;
  font-weight: 600;
  text-align: center;
  transition: background 0.15s;
  margin-top: 0.25rem;
}
.view-btn:hover {
  background: #4338ca;
}
</style>
