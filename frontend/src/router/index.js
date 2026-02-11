import { createRouter, createWebHistory } from "vue-router";
import Home from "../pages/Home.vue";
import Products from "../pages/Products.vue";
import ProductDetail from "../pages/ProductDetail.vue";
import Cart from "../pages/Cart.vue";
import Checkout from "../pages/Checkout.vue";
import About from "../pages/About.vue";
import Contact from "../pages/Contact.vue";
import Blog from "../pages/Blog.vue";
import BlogDetail from "../pages/BlogDetail.vue";
import Login from "../pages/Login.vue";
import Account from "../pages/Account.vue";
import Wishlist from "../pages/Wishlist.vue";
import OrderSuccess from "../pages/OrderSuccess.vue";
import OrderTracking from "../pages/OrderTracking.vue";
import OrderHistory from "../pages/OrderHistory.vue";
import Wallet from "../pages/Wallet.vue";
import BeePoints from "../pages/BeePoints.vue";
import NotificationCenter from "../pages/NotificationCenter.vue";

const routes = [
  { path: "/", name: "home", component: Home },
  { path: "/products", name: "products", component: Products },
  { path: "/products/:id", name: "product-detail", component: ProductDetail },
  { path: "/cart", name: "cart", component: Cart },
  { path: "/checkout", name: "checkout", component: Checkout },
  { path: "/about", name: "about", component: About },
  { path: "/blog", name: "blog", component: Blog },
  { path: "/blog-detail", name: "blog-detail", component: BlogDetail },
  { path: "/contact", name: "contact", component: Contact },
  { path: "/login", name: "login", component: Login },
  { path: "/account", name: "account", component: Account },
  { path: "/wishlist", name: "wishlist", component: Wishlist },
  { path: "/order-success", name: "order-success", component: OrderSuccess },
  {
    path: "/order-tracking",
    name: "order-tracking",
    component: OrderTracking,
  },
  {
    path: "/order-history",
    name: "order-history",
    component: OrderHistory,
  },
  {
    path: "/bee-pay",
    name: "bee-pay",
    component: Wallet,
  },
  {
    path: "/bee-points",
    name: "bee-points",
    component: BeePoints,
  },
  {
    path: "/notification-center",
    name: "notification-center",
    component: NotificationCenter,
  },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
  scrollBehavior() {
    return { top: 0 };
  },
});

export default router;
