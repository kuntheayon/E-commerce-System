export interface Category {
  id: number
  name: string
  slug: string
}

export interface Product {
  id: number
  name: string
  slug: string
  price: number
  stock: number
  category_id: number
  image: string | null
  description?: string
  category?: Category
  primary_image?: { image_url: string } | null
  images?: Array<{ image_url: string }> | null
}

export interface Review {
  id: number
  rating: number
  comment?: string
  user?: { id: number; name: string }
}

export interface CartItem {
  id: number
  quantity: number
  price: number
  product: Product
}

export interface Order {
  id: number
  total_amount: number
  status: string
  created_at: string
  items?: Array<{
    id: number
    quantity: number
    price: number
    product?: Product
  }>
}

export interface User {
  id: number
  name: string
  email: string
  role: string
}
