# Frontend / Backend split

This repository now contains two parts:

- `frontend/` — a standalone Vue 3 + Vite app.
- The Laravel app (backend) — serves API endpoints.

Quick start (run in two terminals):

```bash
# Backend (Laravel)
php artisan serve --port=8000

# Frontend (Vue)
cd frontend
npm install
npm run dev
```

The Vue app calls the backend API at `http://localhost:8000/api` by default. Adjust `frontend/.env` if needed.

Database / migrations:

- A `products` migration and a `Product` model + API controller were added.
- To create the table and start using the API, run:

```bash
php artisan migrate
```

API endpoints (example):

- `GET /api/products` — list products
- `POST /api/products` — create product (JSON body: `name`, `price`, optional `description`)
- `GET /api/products/{id}` — get product
- `PUT/PATCH /api/products/{id}` — update product
- `DELETE /api/products/{id}` — delete product
