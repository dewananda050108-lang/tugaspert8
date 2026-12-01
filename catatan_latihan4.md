# Catatan Latihan 4

## Dasar: Manipulasi di DevTools
Langkah: login (admin / 123), buka F12 > Application > Cookies, ubah nilai PHPSESSID lalu refresh. Setelah itu hapus cookie PHPSESSID lalu refresh.

Yang diharapkan terjadi (buktikan dan screenshot sendiri):
- Nilai PHPSESSID diubah: server tidak menemukan data login untuk ID itu, sehingga dianggap belum login dan diarahkan ke login.php.
- Cookie dihapus: browser tidak mengirim Session ID, server membuat sesi baru yang kosong, sehingga diarahkan ke login.php.
- Kesimpulan: data login disimpan di server, browser hanya membawa Session ID. Tanpa ID yang benar, user tidak dikenali.

## Menengah: Idle timeout 2 menit
Ada di dashboard.php. Setiap halaman dibuka, waktu aktif ($_SESSION['last']) diperbarui. Kalau selisihnya lebih dari 120 detik, session dihapus dan diarahkan ke login.php?expired=1 dengan pesan "Sesi Anda berakhir".

## Tantangan: Fingerprint User-Agent
Ada di dashboard.php. Hash User-Agent disimpan saat login, lalu dibandingkan setiap request. Kalau beda, user di-logout paksa.

Kelemahan:
1. User-Agent mudah dipalsukan, penyerang bisa menyalin User-Agent korban.
2. User-Agent bisa berubah sendiri (misalnya browser update), sehingga user asli ikut ter-logout.
3. Banyak orang punya User-Agent yang sama, jadi kurang bisa membedakan pengguna.
4. Tidak menggantikan HTTPS, HttpOnly, dan pencegahan XSS.
