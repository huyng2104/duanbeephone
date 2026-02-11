import { reactive } from "vue";

export const cartState = reactive({
  items: [],
});

export const addToCart = (product, quantity = 1) => {
  const existing = cartState.items.find((item) => item.id === product.id);
  if (existing) {
    existing.quantity += quantity;
    return;
  }
  cartState.items.push({ ...product, quantity });
};

export const removeFromCart = (productId) => {
  const index = cartState.items.findIndex((item) => item.id === productId);
  if (index >= 0) {
    cartState.items.splice(index, 1);
  }
};

export const clearCart = () => {
  cartState.items.splice(0, cartState.items.length);
};
