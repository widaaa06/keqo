@echo off
REM Jalankan dari folder root project (C:\xampp\htdocs\keqo-admin) SETELAH menyalin file perbaikan.
REM Menghapus halaman/controller di luar SRS. Data di database TIDAK disentuh.
del /q resources\views\welcome.blade.php
del /q resources\views\auth\register.blade.php
del /q resources\views\admin\templates\create.blade.php
del /q resources\views\admin\templates\edit.blade.php
rmdir /s /q resources\views\admin\workflows
del /q app\Http\Controllers\Admin\WorkflowAnalyticsController.php
del /q storage\framework\views\*.php
echo Selesai.
