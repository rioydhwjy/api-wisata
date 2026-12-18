# Wisata Workspace

Wisata Workspace adalah aplikasi fullstack untuk tempat wisata bersumber OpenStreetMap, pengunjung, dan rating.

## Jalankan

```bash
cp .env.example .env
php spark migrate --all
php spark serve --host 127.0.0.1 --port 8082
```

Login operator: http://localhost:8082/login

## Fitur

- Pencarian user-triggered melalui OpenStreetMap/Nominatim.
- Penyimpanan OSM ID, koordinat, kota, dan URL sumber.
- CRUD pengunjung dan rating.
- Record legacy tidak ditampilkan sebagai data operator.
- API key tidak ditampilkan di UI.
- Network overview yang membaca GSG dan Pilot Registry server-side.

## Dokumentasi

- [Overview](docs/OVERVIEW.md)
- [API compatibility](docs/API.md)
- [Neon/Railway](docs/DEPLOYMENT.md)
- [Arsitektur workspace](../docs/ARCHITECTURE.md)
