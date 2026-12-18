# Wisata Workspace Overview

Wisata Workspace mengelola destinasi, pengunjung, dan rating melalui UI operator.

## Tempat

Tempat dapat dicari menggunakan OpenStreetMap/Nominatim atas permintaan operator. Record menyimpan:

- Nama dan kategori.
- Kota.
- Harga bila diketahui.
- OSM type dan OSM ID.
- Latitude/longitude.
- URL sumber OSM.

Harga tidak disamakan dengan nol bila belum diketahui.

## Pengunjung dan rating

Record baru diberi provenance `operator`. Record lama yang tidak memiliki provenance ditandai `legacy` dan disaring dari workspace.

## Batas

Nominatim adalah sumber geolocation publik dengan usage policy. Pencarian tidak dilakukan saat page load, hanya saat operator submit pencarian. Cache dan rate limit diterapkan di server. Wisata juga menampilkan Network overview sendiri yang memanggil Pilot `/api/pilots` dan GSG `/api/network/overview` server-side.
