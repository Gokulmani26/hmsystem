Expanded HMSYSTEM package (roles, pharmacy, lab, inpatient, exports).

INSTALLATION:
1. Copy the files from this package into your Laravel project's root (merge folders).
2. In project root run:
   composer dump-autoload
   php artisan migrate
   php artisan db:seed
3. If you want fresh rebuild: php artisan migrate:fresh --seed
4. Start server: php artisan serve

NOTES:
- Register a user and set its role in the database (users.role = 'admin' for full access).
- Middleware alias 'role' is provided in Kernel.php file included; ensure you merge it.
- Exports generate CSV downloads.
