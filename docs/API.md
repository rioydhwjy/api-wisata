# Wisata API

## Health

```http
GET /health
```

Tidak memerlukan API key.

## Protected resources

```http
X-API-Key: <API_KEY>
```

- `/api/places`
- `/api/users`
- `/api/ratings`

Endpoint mendukung collection/detail/create/update/delete sesuai resource controller.

## Provenance

Record tempat dari OSM menyimpan OSM ID/source URL. User dan rating baru dibuat dengan `data_origin=operator`; record lama `legacy` tidak ditampilkan sebagai data workspace.
