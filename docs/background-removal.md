# Penghapus latar foto profil

Penghapusan latar berjalan di browser pada halaman upload profil admin, profil user, dan data anggota Mabigus/LPK. Aset Transformers.js disajikan oleh aplikasi melalui Vite. Browser mengunduh model MODNet dari Hugging Face saat pertama kali dibutuhkan, memproses JPG/PNG secara lokal, lalu menyerahkan PNG transparan ke alur upload Filament yang sudah ada. Foto pengguna tidak dikirim ke layanan pemrosesan pihak ketiga.

## Persyaratan hosting my.id

- Hosting hanya perlu menjalankan aplikasi Laravel dan file aset hasil build Vite. Python, `proc_open`, binary AI, dan VPS tidak diperlukan.
- Browser pengguna perlu akses internet ke Hugging Face untuk mengunduh model pada pemakaian pertama. File model selanjutnya dapat menggunakan cache browser.
- Build aset di lokal/CI lalu deploy folder `public/build` bersama `public/build/manifest.json` ke hosting. Jalankan `npm run build` setiap kali aset JS berubah.
- Pastikan halaman admin dan user dapat mengunduh file model dari `huggingface.co` (termasuk host CDN file yang dirujuk Hugging Face), dengan CORS aktif. Jika ada CSP khusus pada hosting, izinkan sumber tersebut untuk koneksi.
- Tidak ada secret/API key atau konfigurasi server tambahan.

Kalau model gagal dimuat atau perangkat tidak bisa memproses gambar, halaman menampilkan pemberitahuan dan upload tetap berjalan dengan foto asli agar pengguna tidak kehilangan data.
