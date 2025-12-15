# Assets Images Directory

Direktori ini berisi gambar-gambar yang digunakan dalam aplikasi Sistem Antrian.

## File yang Dibutuhkan:

### 1. logo-rsud.jpg
- **Deskripsi**: Logo resmi RSUD RA. Kartini Jepara
- **Ukuran yang Direkomendasikan**: 120x120px (akan di-resize otomatis)
- **Format**: JPG dengan background yang sesuai
- **Lokasi**: `assets/images/logo-rsud.jpg`

## Cara Penggunaan:

1. **Tambahkan logo resmi** RSUD RA. Kartini Jepara ke direktori ini
2. **Nama file harus**: `logo-rsud.jpg`
3. **Logo akan ditampilkan** di header aplikasi dengan ukuran 60x60px
4. **Fallback icon** akan ditampilkan jika logo tidak ditemukan

## Fallback System:

Jika file `logo-rsud.png` tidak ditemukan atau gagal dimuat, sistem akan otomatis menampilkan icon Font Awesome `fa-hospital-alt` sebagai pengganti.

## Struktur Direktori:

```
assets/
├── images/
│   ├── README.md
│   └── logo-rsud.jpg (tambahkan file ini)
├── css/
├── js/
└── README.md
```

## Catatan:

- Pastikan logo memiliki kualitas yang baik
- Gunakan format JPG dengan background yang sesuai
- Logo akan di-resize otomatis oleh CSS
- Sistem mendukung responsive design untuk berbagai ukuran layar
