# LokalChain Frontend

React 19 + Vite 8 untuk antarmuka LokalChain.

## Menjalankan lokal

```bash
cp .env.example .env
npm install
npm run dev
```

Isi `VITE_API_BASE` di `.env` dengan URL API Laravel, misalnya `http://127.0.0.1:8000/api`.

## Build produksi

```bash
npm run build
```

Di Vercel, proyek `lokalchain-api` memakai Root Directory `frontend` dan environment `VITE_API_BASE=https://lokalchain-backend.vercel.app/api`.
