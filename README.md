# Sistem Pendukung Keputusan (SPK) Pemilihan Jurusan

<p align="center">
    <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="280" alt="Laravel Logo">
</p>

<p align="center">
    <b>Sistem rekomendasi jurusan berbasis nilai akademik dan minat siswa menggunakan Laravel 12</b>
</p>

---

## 📌 Tentang Proyek

Sistem Pendukung Keputusan (SPK) Pemilihan Jurusan merupakan aplikasi berbasis web yang dirancang untuk membantu calon siswa menentukan jurusan yang paling sesuai berdasarkan:

- Nilai akademik
- Minat siswa
- Hasil kuesioner
- Pembobotan kriteria

Sistem ini menggabungkan penilaian akademik dan preferensi minat untuk menghasilkan rekomendasi jurusan yang lebih objektif dan terstruktur.

---

# ✨ Fitur Utama

## 🔐 Authentication

- Login
- Register
- Logout
- Middleware Authentication
- Session Management

Menggunakan Laravel Breeze sebagai authentication starter kit.

---

## 👨‍🎓 Manajemen Siswa

- Tambah data siswa
- Edit data siswa
- Hapus data siswa
- Detail profil siswa
- Input nilai akademik

Data akademik meliputi:

- Matematika
- Bahasa Inggris
- IPA

---

## 📝 Kuesioner Minat

Sistem menyediakan pertanyaan berbasis kategori minat:

- IT
- Mesin
- Desain
- Sosial

Menggunakan skala Likert 1–5:

| Nilai | Keterangan          |
| ----- | ------------------- |
| 1     | Sangat Tidak Setuju |
| 2     | Tidak Setuju        |
| 3     | Netral              |
| 4     | Setuju              |
| 5     | Sangat Setuju       |

---

## ⚖️ Pembobotan Kriteria

Admin dapat menentukan bobot penilaian untuk setiap jurusan, seperti:

- Bobot nilai Matematika
- Bobot nilai Bahasa Inggris
- Bobot nilai IPA
- Bobot minat siswa

Sistem akan menghitung hasil rekomendasi berdasarkan bobot tersebut.

---

## 📊 Dashboard Admin

Fitur dashboard meliputi:

- Statistik data
- Kelola jurusan
- Kelola pertanyaan
- Kelola siswa
- Lihat hasil rekomendasi
- Monitoring data SPK

---

# 🛠️ Tech Stack

| Category       | Technology          |
| -------------- | ------------------- |
| Framework      | Laravel 12.x        |
| Language       | PHP 8.2+            |
| Frontend       | Blade, Tailwind CSS |
| Build Tool     | Vite                |
| Database       | MySQL  |
| Authentication | Laravel Breeze      |
| ORM            | Eloquent ORM        |

---

# 🗂️ Struktur Database

Berikut tabel utama yang digunakan:

| Table       | Description                   |
| ----------- | ----------------------------- |
| `users`     | Data akun pengguna            |
| `students`  | Data siswa dan nilai akademik |
| `majors`    | Data jurusan                  |
| `questions` | Pertanyaan kuesioner          |
| `answers`   | Jawaban siswa                 |
| `weights`   | Bobot penilaian jurusan       |

---

# 📁 Struktur Folder

```bash
app/
├── Http/
│   ├── Controllers/
│   └── Middleware/
├── Models/
resources/
├── views/
routes/
database/
├── migrations/
└── seeders/
```

---

# ⚙️ Instalasi

## 1. Clone Repository

```bash
git clone <repository-url>
cd spk-jurusan-laravel
```

---

## 2. Install Dependency

```bash
composer install
npm install
```

---

## 3. Copy Environment File

```bash
cp .env.example .env
```

---

## 4. Generate Application Key

```bash
php artisan key:generate
```

---

## 5. Konfigurasi Database

Edit file `.env`

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=spk_jurusan
DB_USERNAME=mysql
DB_PASSWORD=
```

Atau menggunakan MySQL:

```env
DB_CONNECTION=mysql
```

---

## 6. Jalankan Migration & Seeder

```bash
php artisan migrate --seed
```

---

## 7. Jalankan Development Server

Terminal 1:

```bash
php artisan serve
```

Terminal 2:

```bash
npm run dev
```

---

# ⚡ Setup Cepat

Project ini mendukung automatic setup menggunakan script Composer:

```bash
composer run setup
```

Script tersebut akan menjalankan:

- Install dependency
- Generate app key
- Migration database
- Seeder database
- Build asset

---

# 🔑 Akun Default

Sesuaikan dengan isi `DatabaseSeeder.php`

Contoh:

```txt
Email    : admin@gmail.com
Password : password
```

---

# 🛣️ Route Utama

| Route        | Description       |
| ------------ | ----------------- |
| `/`          | Landing page      |
| `/login`     | Halaman login     |
| `/register`  | Halaman register  |
| `/dashboard` | Dashboard utama   |
| `/students`  | Manajemen siswa   |
| `/majors`    | Manajemen jurusan |

---

# 📸 Preview Sistem

Tambahkan screenshot project di folder:

```bash
/public/screenshots
```

Lalu tampilkan di README:

```md
## Dashboard

![Dashboard](public/screenshots/dashboard.png)
```

---

# 🔒 Security

Beberapa implementasi keamanan:

- CSRF Protection
- Authentication Middleware
- Password Hashing
- Session Validation
- Route Protection

---

# 📈 Pengembangan Selanjutnya

Beberapa fitur yang dapat dikembangkan:

- Export PDF hasil rekomendasi
- Grafik statistik
- Sistem ranking jurusan
- Multi-role authentication
- API integration
- Machine Learning recommendation

---

# 🤝 Contribution

Contribution sangat terbuka.

Langkah contribution:

```bash
Fork repository
Create new branch
Commit changes
Push branch
Create pull request
```


# 👨‍💻 Developer

Developed with Laravel by:

**Tiswan**
Teknik Informatika

GitHub:

```txt
https://github.com/tiswan14
```

---

# ⭐ Notes

Project ini dibuat untuk:

- Pembelajaran Laravel
- Implementasi Sistem Pendukung Keputusan (SPK)

---
