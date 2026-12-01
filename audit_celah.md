# Latihan 5: Audit Keamanan

| No | Celah | Ancaman | Perbaikan |
|----|-------|---------|-----------|
| 1 | Username dan password ditulis langsung di kode (plaintext) | Siapa pun yang membaca kode tahu passwordnya | Simpan password dengan password_hash(), cek dengan password_verify() |
| 2 | Tidak ada session_regenerate_id() setelah login | Session fixation: penyerang memaksa korban memakai Session ID yang sudah ia ketahui | Panggil session_regenerate_id(true) setelah login |
| 3 | Role disimpan di cookie | Cookie bisa diubah user, misalnya role diganti jadi admin | Simpan role di $_SESSION |
| 4 | Cookie tanpa HttpOnly dan Secure, berlaku 1 tahun | Cookie bisa dicuri lewat XSS atau disadap, dan bila dicuri berlaku sangat lama | Pakai HttpOnly dan Secure, batasi masa berlaku |
| 5 | $_GET['nama'] langsung di-echo | XSS: penyerang bisa menyisipkan script lewat URL | htmlspecialchars() |
| 6 | $_POST dipakai tanpa isset | Muncul error "Undefined index" kalau form belum dikirim | Cek dengan isset() atau ?? |
