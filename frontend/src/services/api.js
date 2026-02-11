import axios from "axios";

export const apiBaseUrl =
  import.meta.env.VITE_API_BASE_URL || "http://127.0.0.1:8000/api";

export const getAssetUrl = (path) => {
  if (!path) {
    return "https://placehold.co/600x400";
  }
  if (path.startsWith("http://") || path.startsWith("https://")) {
    return path;
  }
  const base = apiBaseUrl.replace(/\/api$/, "");
  const normalized = path.startsWith("/") ? path.slice(1) : path;
  return `${base}/storage/${normalized}`;
};

const api = axios.create({
  baseURL: apiBaseUrl,
  headers: {
    "Content-Type": "application/json",
  },
});

api.interceptors.request.use((config) => {
  const token = localStorage.getItem("auth_token");
  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }
  return config;
});

export default api;
