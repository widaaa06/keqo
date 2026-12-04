# Perbaikan KEQO Admin (sesuai SRS)

## Cara pasang
1. Salin isi folder ini ke root project (`C:\xampp\htdocs\keqo-admin`), timpa file yang sama.
2. Jalankan `hapus-file-lama.bat` dari root project (menghapus halaman di luar SRS).
3. Jalankan:
       php artisan migrate        # hanya menambah tabel activity_logs
       php artisan db:seed        # membuat akun admin (data lama tidak dihapus)
       php artisan storage:link   # bila belum pernah
       php artisan test           # opsional
4. Buka http://localhost:8000/login  ->  admin@keqo.id / admin123

## Yang diubah
- Login admin sungguhan (sebelumnya langsung masuk tanpa cek), logout via POST, khusus akun role Administrator.
- Menu disesuaikan SRS: Ringkasan, Pengguna (hanya lihat), Template (tambah/ubah/hapus), Aktivitas sistem.
- Tabel `templates` dan `users` tidak diubah; semua data lama tetap tampil.

## Yang dihapus (tidak ada di SRS)
Register, Sign in with Google, RBAC/Manage Roles, Invite Member & hapus pengguna, MFA, API Keys, SSO,
Workflow Analytics, Generate Audit Report, System Settings, halaman create/edit template (diganti dialog).
