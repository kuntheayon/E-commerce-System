import { createRouter, createWebHistory } from "vue-router";

import HomeView from "../views/HomeView.vue";
import LoginView from "../views/LoginView.vue";
import RegisterView from "../views/RegisterView.vue";
import ProductView from "../views/ProductView.vue";
import ProductDetailView from "../views/ProductDetailView.vue";
import CartView from "../views/CartView.vue";
import CheckoutView from "../views/CheckoutView.vue";
import WishlistView from "../views/WishlistView.vue";
import OrdersView from "../views/OrdersView.vue";
import ProfileView from "../views/ProfileView.vue";
import AdminProductsView from "../views/AdminProductsView.vue";
import AdminPanel from "../views/admin/AdminPanel.vue";
import DashboardView from "../views/admin/DashboardView.vue";
import CustomersView from "../views/admin/CustomersView.vue";
import AnalyticsView from "../views/admin/AnalyticsView.vue";
import AdminCategoriesView from "../views/admin/AdminCategoriesView.vue";
import AdminOrdersView from "../views/admin/AdminOrdersView.vue";
import NotFoundView from "../views/NotFoundView.vue";
import { useAuthStore } from "@/stores/auth";

const router = createRouter({
  history: createWebHistory(),
  routes: [
    { path: "/", component: HomeView },
    { path: "/products", component: ProductView },
    { path: "/products/:id", component: ProductDetailView },
    { path: "/login", component: LoginView },
    { path: "/register", component: RegisterView },
    { path: "/cart", component: CartView },
    { path: "/checkout", component: CheckoutView },
    { path: "/wishlist", component: WishlistView },
    { path: "/orders", component: OrdersView },
    { path: "/profile", component: ProfileView },
    {
      path: "/admin",
      component: AdminPanel,
      meta: { requiresAdmin: true },
      children: [
        { path: "", name: "admin-dashboard", component: DashboardView },
        { path: "products", component: AdminProductsView },
        { path: "categories", component: AdminCategoriesView },
        { path: "customers", component: CustomersView },
        { path: "orders", component: AdminOrdersView },
        { path: "analytics", component: AnalyticsView },
      ]
    },
    { path: "/:pathMatch(.*)*", component: NotFoundView },
  ],
});

router.beforeEach((to, _from, next) => {
  const authStore = useAuthStore()
  if (to.meta.requiresAdmin) {
    if (!authStore.isAuthenticated) {
      return next("/")
    }
    if (authStore.user && !authStore.isAdmin) {
      return next("/")
    }
  }
  next()
});

export default router;
