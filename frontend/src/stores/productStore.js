export const productState = {
  products: [],
  featured: [],
};

export const setProducts = (products = []) => {
  productState.products = products;
};

export const setFeaturedProducts = (products = []) => {
  productState.featured = products;
};
