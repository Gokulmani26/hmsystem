HMSYSTEM Complete Install (Laravel 9)

Steps:
1. Stop any running php artisan serve (Ctrl+C)
2. Copy files from this package into your Laravel project root (merge folders). Do NOT overwrite vendor or composer files.
3. In project root run:
   composer dump-autoload
   php artisan migrate
   php artisan db:seed
   php artisan optimize:clear
4. If migrations fail or you want a clean slate run:
   php artisan migrate:fresh --seed
5. Ensure Kernel middleware alias exists (see docs/KERNEL_SNIPPET.txt)
6. Register a user via /register then update its role in DB (users.role = 'admin') for full access.
7. Start server: php artisan serve

Test:
- /dashboard
- /patients
- /doctors
- /appointments
- /pharmacy
- /lab
- /rooms
- /export/patients
