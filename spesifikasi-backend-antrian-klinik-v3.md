# Spesifikasi Teknis Back-End: Sistem Antrian Pasien Klinik (v3)

Dokumen ini berisi rancangan arsitektur *back-end*, skema basis data, dan spesifikasi REST API untuk sistem antrian klinik yang terintegrasi dengan *Landing Page* publik (untuk pendaftaran mandiri oleh pasien atau **pendamping pasien**) serta *Dashboard Petugas* (untuk operasional manajemen antrian dan status buka/tutup praktik klinik).

---

## 1. Peran Pengguna & Hak Akses (Role & Access Control)

1. **Publik (Pasien / Pendamping Pasien):**
   * Tidak memerlukan *login* (akses terbuka melalui *Landing Page* atau layar pendaftaran mandiri).
   * Dapat melihat informasi profil klinik, profil dokter, serta status praktik klinik secara *real-time*.
   * Melakukan pendaftaran antrian secara manual (baik diisi langsung oleh pasien maupun oleh **pendamping pasien** seperti keluarga/wali), memilih tanggal kunjungan, dan mengetikkan catatan/keluhan manual.
2. **Petugas Antrian (`staff`):**
   * Wajib *login* menggunakan kredensial (`username` & `password` dengan token JWT).
   * Membuka dan menutup sesi praktik klinik.
   * Mengelola pemanggilan antrian (Panggil Berikutnya, Panggil Ulang, Lewati, Panggil Ulang Terlewat, Prioritas, Selesai) tanpa membatasi atau mengganti loket/poli (fokus satu alur layanan klinik).
   * Melihat daftar antrian, menyaring berdasarkan tanggal kunjungan, melihat catatan yang diinput pasien/pendamping pasien, serta memperbarui konten profil klinik dan profil dokter.

---

## 2. Skema Basis Data (Database Schema)

Struktur tabel berikut dirancang untuk basis data relasional (MySQL / PostgreSQL).

### A. Tabel `clinic_profile` (Informasi Tentang Klinik)
Menyimpan data profil klinik yang ditampilkan pada *Landing Page*.

| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | `INT` (PK, Auto Increment) | ID unik profil klinik (cukup 1 baris aktif). |
| `name` | `VARCHAR(150)` | Nama resmi klinik. |
| `tagline` | `VARCHAR(255)` | Slogan singkat klinik. |
| `about_description` | `TEXT` | Deskripsi lengkap tentang sejarah, visi, dan layanan klinik. |
| `address` | `TEXT` | Alamat lengkap lokasi klinik. |
| `phone` | `VARCHAR(30)` | Nomor telepon / WhatsApp resmi klinik. |
| `email` | `VARCHAR(100)` | Alamat email klinik. |
| `operational_hours` | `TEXT` | Informasi jadwal operasional reguler (misal: Senin–Sabtu, 08.00–20.00). |
| `updated_at` | `TIMESTAMP` | Waktu terakhir informasi diperbarui. |

### B. Tabel `doctors` (Informasi Tentang Dokter)
Menyimpan profil dokter yang berpraktik di klinik untuk ditampilkan di *Landing Page*.

| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | `INT` (PK, Auto Increment) | ID unik dokter. |
| `full_name` | `VARCHAR(150)` | Nama lengkap beserta gelar dokter. |
| `specialization` | `VARCHAR(100)` | Bidang keahlian (misal: Dokter Umum, Dokter Gigi). |
| `str_sip_number` | `VARCHAR(100)` | Nomor Surat Tanda Registrasi / Surat Izin Praktik. |
| `bio` | `TEXT` | Profil singkat, latar belakang pendidikan, dan pengalaman dokter. |
| `photo_url` | `VARCHAR(255)` | URL / path foto profil dokter. |
| `schedule_info` | `VARCHAR(255)` | Ringkasan hari/jam praktik dokter tersebut. |
| `is_active` | `BOOLEAN` | Status aktif ditampilkan di *Landing Page* (`true`/`false`). |
| `created_at` | `TIMESTAMP` | Waktu data dibuat. |

### C. Tabel `practice_sessions` (Status Praktik Klinik Buka / Tutup)
Mengontrol status operasional harian klinik secara global. Jika status tutup, formulir pendaftaran publik otomatis dikunci.

| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | `INT` (PK, Auto Increment) | ID sesi praktik. |
| `session_date` | `DATE` (Unique) | Tanggal sesi praktik (`YYYY-MM-DD`). |
| `is_open` | `BOOLEAN` | `true` = Praktik Dibuka, `false` = Praktik Ditutup. |
| `opened_at` | `TIMESTAMP` (Nullable) | Waktu petugas membuka praktik. |
| `closed_at` | `TIMESTAMP` (Nullable) | Waktu petugas menutup praktik. |
| `closed_reason` | `VARCHAR(255)` (Nullable) | Catatan alasan tutup (misal: "Kuota hari ini penuh", "Klinik tutup"). |
| `updated_by` | `INT` (FK -> `users.id`) | ID petugas terakhir yang mengubah status praktik. |

### D. Tabel `queues` (Data Antrian Pasien)
Menyimpan seluruh data pendaftaran antrian dari *Landing Page* dan status pelayanannya.

| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | `BIGINT` (PK, Auto Increment) | ID unik transaksi antrian. |
| `visit_date` | `DATE` | **Tanggal kunjungan** yang dipilih saat mendaftar (`YYYY-MM-DD`). |
| `queue_number` | `INT` | Nomor urut antrian pada `visit_date` tersebut (reset ke `1` per tanggal). |
| `queue_code` | `VARCHAR(15)` | Kode tampil antrian (misal: `A-001`, `P-001`). |
| `patient_name` | `VARCHAR(150)` | Nama lengkap pasien yang akan diperiksa. |
| `patient_phone` | `VARCHAR(25)` | Nomor HP/WhatsApp pasien atau pendamping pasien. |
| `companion_name` | `VARCHAR(150)` (Nullable) | Nama pendamping pasien (opsional, diisi jika didaftarkan oleh pendamping). |
| `patient_nik` | `VARCHAR(20)` (Nullable) | Nomor Induk Kependudukan (opsional). |
| `category` | `ENUM('UMUM', 'BPJS', 'PRIORITAS')` | Kategori layanan / prioritas pasien (lansia, ibu hamil, darurat). |
| `notes` | `TEXT` (Nullable) | **Catatan manual** yang diketik bebas oleh pasien atau pendamping pasien saat mendaftar (misal: keluhan awal, kebutuhan kursi roda, keterangan pendamping). |
| `status` | `ENUM('WAITING', 'CALLED', 'SERVING', 'SKIPPED', 'COMPLETED', 'CANCELLED')` | Status alur pasien saat ini. |
| `is_priority` | `BOOLEAN` | Penanda khusus jika pasien didahulukan (`default: false`). |
| `recall_count` | `INT` | Jumlah berapa kali nomor ini dipanggil ulang (`default: 0`). |
| `registered_at` | `TIMESTAMP` | Waktu pendaftaran dikirimkan. |
| `called_at` | `TIMESTAMP` (Nullable) | Waktu pertama kali dipanggil petugas. |
| `completed_at` | `TIMESTAMP` (Nullable) | Waktu selesai dilayani. |
| `handled_by` | `INT` (FK -> `users.id`, Nullable) | Petugas yang memanggil/menangani antrian. |

### E. Tabel `users` (Akun Petugas Antrian)
Menyimpan kredensial petugas klinik.

| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | `INT` (PK, Auto Increment) | ID unik petugas. |
| `name` | `VARCHAR(100)` | Nama petugas. |
| `username` | `VARCHAR(50)` (Unique) | Username untuk login. |
| `password_hash` | `VARCHAR(255)` | Password terenkripsi (bcrypt/argon2). |
| `is_active` | `BOOLEAN` | Status keaktifan akun petugas. |
| `created_at` | `TIMESTAMP` | Waktu akun dibuat. |

---

## 3. Spesifikasi REST API

### A. Endpoint Publik (Landing Page — Pasien & Pendamping Pasien)

#### 1. Mengambil Data Halaman Utama (Profil Klinik, Dokter, & Status Praktik)
* **Method & URL:** `GET /api/public/landing-info`
* **Deskripsi:** Mengambil seluruh informasi tentang klinik, daftar dokter aktif, status buka/tutup praktik saat ini, serta ringkasan antrian berjalan.
* **Response `200 OK`:**
```json
{
  "clinic": {
    "name": "Klinik Pratama Sehat Sentosa",
    "tagline": "Pelayanan Kesehatan Cepat, Ramah, dan Terpercaya",
    "about_description": "Melayani pemeriksaan kesehatan umum dengan tenaga medis berpengalaman...",
    "address": "Jl. Merdeka No. 45",
    "phone": "081234567890",
    "operational_hours": "Senin - Sabtu: 08.00 - 20.00 WIB"
  },
  "doctors": [
    {
      "id": 1,
      "full_name": "dr. Ahmad Fauzi",
      "specialization": "Dokter Umum",
      "str_sip_number": "SIP. 440/123/2024",
      "bio": "Lulusan Fakultas Kedokteran dengan pengalaman lebih dari 8 tahun.",
      "photo_url": "/uploads/doctors/dr-ahmad.jpg",
      "schedule_info": "Senin - Jumat (08.00 - 15.00)"
    }
  ],
  "practice_status": {
    "is_open": true,
    "session_date": "2026-12-03",
    "closed_reason": null
  },
  "queue_summary": {
    "current_serving_code": "A-004",
    "total_waiting_today": 6
  }
}
```

#### 2. Form Pendaftaran Antrian Mandiri (Oleh Pasien atau Pendamping Pasien)
* **Method & URL:** `POST /api/public/queues/register`
* **Deskripsi:** Mendaftarkan pasien ke dalam antrian dengan memilih tanggal kunjungan dan mengetikkan catatan manual. Pendaftaran dilakukan langsung melalui antarmuka publik oleh pasien atau **pendamping pasien** (bukan melalui input manual petugas).
* **Aturan Bisnis:**
  * Jika status praktik pada tanggal berjalan ditutup (`is_open == false`) dan pendaftaran ditutup untuk hari tersebut, kembalikan `403 Forbidden`.
  * `visit_date` tidak boleh tanggal yang sudah lewat (`visit_date < TODAY`).
  * `notes` bersifat teks bebas (ketik manual) dengan sanitasi karakter berbahaya (anti-XSS) dan batas maksimal 1.000 karakter.
  * Nomor urut (`queue_number`) otomatis menghitung `MAX(queue_number) + 1` khusus untuk `visit_date` yang dipilih.
* **Request Body:**
```json
{
  "visit_date": "2026-12-03",
  "patient_name": "Budi Santoso",
  "patient_phone": "081298765432",
  "companion_name": "Siti Aminah (Istri)",
  "category": "UMUM",
  "notes": "Pasien mengeluh demam sejak kemarin malam dan membutuhkan bantuan kursi roda saat masuk ruangan."
}
```
* **Response `201 Created`:**
```json
{
  "message": "Pendaftaran antrian berhasil",
  "data": {
    "id": 105,
    "visit_date": "2026-12-03",
    "queue_code": "A-011",
    "patient_name": "Budi Santoso",
    "companion_name": "Siti Aminah (Istri)",
    "category": "UMUM",
    "notes": "Pasien mengeluh demam sejak kemarin malam dan membutuhkan bantuan kursi roda saat masuk ruangan.",
    "status": "WAITING",
    "waiting_ahead": 6,
    "registered_at": "2026-12-03T08:30:00Z"
  }
}
```
* **Response `403 Forbidden` (Jika Praktik Tutup):**
```json
{
  "error": "PRACTICE_CLOSED",
  "message": "Maaf, pendaftaran antrian sedang ditutup karena praktik klinik belum dibuka atau sudah selesai."
}
```

---

### B. Endpoint Autentikasi Petugas

#### 1. Login Petugas
* **Method & URL:** `POST /api/auth/login`
* **Request Body:** `{ "username": "petugas1", "password": "******" }`
* **Response `200 OK`:** `{ "token": "eyJhbGciOiJIUzI1Ni...", "user": { "id": 1, "name": "Rina" } }`

---

### C. Endpoint Operasional Petugas (Wajib Header `Authorization: Bearer <token>`)

#### 1. Buka / Tutup Praktik Klinik
* **Method & URL:** `POST /api/staff/practice/toggle`
* **Deskripsi:** Mengubah status praktik klinik menjadi **Dibuka** atau **Ditutup**.
* **Request Body:**
```json
{
  "is_open": false,
  "closed_reason": "Pendaftaran ditutup, kuota pemeriksaan hari ini sudah penuh."
}
```
* **Response `200 OK`:**
```json
{
  "message": "Status praktik klinik berhasil diperbarui menjadi TUTUP.",
  "practice_status": {
    "session_date": "2026-12-03",
    "is_open": false,
    "closed_reason": "Pendaftaran ditutup, kuota pemeriksaan hari ini sudah penuh."
  }
}
```

#### 2. Daftar Antrian & Statistik Harian (Berdasarkan Tanggal Kunjungan)
* **Method & URL:** `GET /api/staff/queues?date=2026-12-03&status=WAITING&search=Budi`
* **Deskripsi:** Menampilkan daftar antrian berdasarkan tanggal kunjungan (`date`, default tanggal hari ini), status antrian, serta kolom pencarian nama pasien, pendamping, kode antrian, atau isi catatan.
* **Response `200 OK`:**
```json
{
  "date": "2026-12-03",
  "summary": {
    "total_registered": 25,
    "waiting": 10,
    "completed": 13,
    "skipped": 2
  },
  "current_active": {
    "id": 98,
    "visit_date": "2026-12-03",
    "queue_code": "A-004",
    "patient_name": "Siti Rahma",
    "companion_name": null,
    "category": "UMUM",
    "notes": "Kontrol tekanan darah rutin",
    "status": "CALLED",
    "called_at": "2026-12-03T08:40:00Z"
  },
  "queues": [
    {
      "id": 99,
      "visit_date": "2026-12-03",
      "queue_code": "P-005",
      "patient_name": "Hendra Wijaya",
      "companion_name": "Andi Wijaya (Anak)",
      "patient_phone": "08123456789",
      "category": "PRIORITAS",
      "notes": "Pasien lansia, pendengaran sedikit berkurang",
      "is_priority": true,
      "status": "WAITING",
      "registered_at": "2026-12-03T08:15:00Z"
    }
  ]
}
```

#### 3. Kontrol Panggilan Antrian (Core Queue Controls)
* **Panggil Berikutnya (Next):** `POST /api/staff/queues/next`
  * Otomatis menyelesaikan (`COMPLETED`) pasien yang sedang aktif sebelumnya (jika ada), lalu mengambil pasien `WAITING` pada tanggal hari ini dengan urutan: `is_priority DESC, queue_number ASC`.
  * Mengubah status menjadi `CALLED`, mencatat `called_at`, dan memicu event suara/notifikasi.
* **Panggil Ulang (Recall):** `POST /api/staff/queues/:id/recall`
  * Menambah nilai `recall_count + 1` dan memicu ulang pengumuman panggilan untuk antrian tersebut.
* **Lewati Pasien (Skip):** `POST /api/staff/queues/:id/skip`
  * Mengubah status pasien dari `CALLED` atau `WAITING` menjadi `SKIPPED` tanpa menghapus nomor antriannya.
* **Panggil Ulang Pasien Terlewat (Re-queue / Call Skipped):** `POST /api/staff/queues/:id/call-skipped`
  * Mengubah status pasien dari `SKIPPED` menjadi `CALLED` (langsung dipanggil) atau `WAITING` (diselipkan kembali ke daftar tunggu).
* **Tandai Prioritas / Darurat:** `PATCH /api/staff/queues/:id/priority`
  * Mengubah `is_priority` menjadi `true` agar pasien langsung naik ke urutan teratas daftar tunggu.
* **Selesai Dilayani (Finish):** `POST /api/staff/queues/:id/complete`
  * Mengubah status pasien aktif menjadi `COMPLETED` dan mencatat `completed_at`.
* **Reset Nomor Harian Manual (Opsional/Darurat):** `POST /api/staff/queues/reset-today`
  * Membatalkan/mengarsipkan antrian aktif pada tanggal berjalan dengan konfirmasi password petugas.

#### 4. Manajemen Profil Klinik & Dokter (Untuk Konten Landing Page)
* **Update Profil Klinik:** `PUT /api/staff/clinic-profile`
* **Tambah Data Dokter:** `POST /api/staff/doctors`
* **Edit Data Dokter:** `PUT /api/staff/doctors/:id`
* **Hapus / Nonaktifkan Dokter:** `DELETE /api/staff/doctors/:id`

---

## 4. Arsitektur Real-Time & Mekanisme Teknis Penting

1. **Sinkronisasi Real-Time (WebSocket / Server-Sent Events):**
   * Gunakan **Socket.IO** atau **SSE** untuk memancarkan *event* secara instan ke *Dashboard Petugas* dan *Landing Page*:
     * `practice:status_changed`: Mengunci atau membuka form pendaftaran di *Landing Page* seketika saat petugas menekan tombol buka/tutup praktik.
     * `queue:new_registered`: Memunculkan data pasien baru (termasuk `visit_date`, `companion_name`, dan `notes`) di daftar tunggu petugas begitu pasien atau pendamping pasien mengirim formulir.
     * `queue:called`: Memicu suara pemanggilan (*Text-to-Speech* / audio) dan memperbarui nomor antrian berjalan.
     * `queue:updated`: Memperbarui jumlah sisa antrian dan status daftar tunggu secara langsung.
2. **Keamanan & Validasi Data:**
   * **Sanitasi Input Teks Bebas:** Kolom `notes`, `patient_name`, dan `companion_name` wajib disanitasi di sisi *back-end* untuk mencegah injeksi skrip berbahaya (XSS) maupun SQL Injection (menggunakan *Prepared Statements* / ORM).
   * **Rate Limiting pada Pendaftaran Publik:** Batasi maksimal 3 kali pendaftaran per IP/nomor HP dalam rentang 10 menit pada endpoint `POST /api/public/queues/register` untuk mencegah *spam* antrian palsu tanpa mengganggu pendamping pasien yang mendaftarkan anggota keluarga.
   * **Concurrency Lock saat Nomor Antrian Dibuat:** Gunakan *Database Transaction* (`SELECT ... FOR UPDATE`) saat menghitung `queue_number` berdasarkan `visit_date` agar tidak terjadi nomor antrian ganda jika dua pendamping pasien menekan tombol daftar di detik yang sama.
3. **Otomatisasi Pergantian Hari (Cron Job):**
   * Setiap pukul `00:00`, sistem otomatis memastikan entri baru pada tabel `practice_sessions` siap untuk tanggal baru dan nomor antrian kembali dimulai dari `001` pada setiap `visit_date`.
