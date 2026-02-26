# Sistem Peminjaman Alat Motor

Aplikasi berbasis web untuk mengelola peminjaman alat motor dengan 3 level pengguna: Admin, Petugas, dan Peminjam.

## Fitur

### Authentication & Authorization
- Login/Logout system
- 3 level pengguna dengan role-based access control
- Registration untuk peminjam baru

### Admin Features
- Dashboard dengan statistik lengkap
- CRUD Users (kelola semua pengguna)
- CRUD Kategori (kelola kategori alat)
- CRUD Alat Motor (kelola inventaris)
- CRUD Peminjaman (kelola semua transaksi)
- Activity Logs (monitor aktivitas sistem)
- Laporan dan pencetakan PDF
- Approval peminjaman dan monitoring pengembalian

### Petugas Features
- Dashboard informatif
- CRUD Alat Motor (tanpa hapus)
- CRUD Peminjaman (tanpa hapus)
- Approval/reject peminjaman
- Process pengembalian dengan perhitungan denda
- Laporan dan pencetakan PDF

### Peminjam Features
- Dashboard personal
- Browse daftar alat yang tersedia
- Ajukan peminjaman
- Monitor status peminjaman
- Kembalikan alat
- View riwayat peminjaman

## Teknologi

- **Backend**: Laravel 12
- **Frontend**: Blade Templates, Tailwind CSS
- **Database**: MySQL/SQLite
- **PDF Generation**: DomPDF
- **Authentication**: Laravel Breeze

## Installation

1. Clone repository
```bash
git clone <repository-url>
cd pinjam_motor_ukk
```

2. Install dependencies
```bash
composer install
npm install
```

3. Setup environment
```bash
cp .env.example .env
php artisan key:generate
```

4. Configure database di `.env`

5. Run migration dan seeder
```bash
php artisan migrate
php artisan db:seed
```

6. Build assets
```bash
npm run build
```

7. Start server
```bash
php artisan serve
```

## Default Accounts

### Admin
- Email: admin@example.com
- Password: password

### Petugas
- Email: petugas@example.com
- Password: password

### Peminjam
- Email: peminjam@example.com
- Password: password

## Struktur Database

### Users
- id, name, email, password, role, phone, address

### Kategoris
- id, name, description, code

### Alat Motors
- id, name, code, kategori_id, description, stock, available, daily_rate, late_fee_per_day, image, status

### Peminjamen
- id, code, user_id, alat_motor_id, tanggal_pinjam, tanggal_kembali, tanggal_pengembalian, status, total_cost, late_fee, total_payment, notes, approved_by, approved_at

### Activity Logs
- id, user_id, action, module, description, ip_address, user_agent

## Fitur Unggulan

### Perhitungan Otomatis
- Biaya sewa harian
- Denda keterlambatan
- Update stok otomatis

### Logging System
- Track semua aktivitas pengguna
- IP address dan user agent logging
- Filterable activity logs

### Reporting
- Export PDF untuk semua data
- Filter berdasarkan tanggal
- Laporan peminjaman, alat, user, dan aktivitas

### UI/UX Modern
- Responsive design dengan Tailwind CSS
- Real-time cost calculation
- Interactive dashboard
- Smooth animations dan transitions

## Security Features

- Password hashing
- Role-based middleware
- CSRF protection
- Input validation
- SQL injection prevention

## Best Practices

- Clean code architecture
- Proper error handling
- Efficient database queries
- No unnecessary loops
- Optimized page loading
- Scalable code structure
