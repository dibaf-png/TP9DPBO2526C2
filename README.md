# Janji
Saya Farah Diba Nur Malinda dengan NIM 2502083 mengerjakan Tugas Praktikum 9 dalam mata kuliah Desain dan Pemrograman Berorientasi Objek untuk keberkahanNya maka saya tidak melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin

---

# Fitur Utama 
Pada aplikasi ini terdapat beberapa fitur, yaitu:
- **Manajemen Data Kandidat (`Kandidat`):**
  - Menampilkan daftar pelamar aktif lengkap dengan informasi `Nama Kandidat`, `Posisi Dilamar`, `Domisili`, `Skor Tes (0–100)`, dan `Pengalaman Kerja (Tahun)` (*Read*).
  - Menambahkan data pelamar baru melalui halaman form terdedikasi (*Create*).
  - Memperbarui profil dan hasil evaluasi kandidat yang sudah terdaftar (*Update*).
  - Menghapus data kandidat beserta seluruh riwayat pengecekan latar belakangnya secara otomatis (*Delete*).
- **Manajemen Audit Background Check (`Background Check`):**
  - Menampilkan log verifikasi latar belakang kandidat beserta nama dan posisi pelamar hasil relasi `INNER JOIN` (*Read*).
  - Mencatat hasil audit baru (`Riwayat Kerja`, `Ijazah Pendidikan`, `SKCK`, atau `Referensi Atasan`) dengan pemilihan kandidat melalui dropdown dinamis (*Create*).
  - Mengubah instansi rujukan, tanggal pengecekan, maupun status verifikasi (`Terverifikasi`, `Dalam Proses`, `Bermasalah`) (*Update*).
  - Menghapus catatan pemeriksaan latar belakang (*Delete*).
- **Keamanan Query, Validasi & Arsitektur:**
  - Menggunakan **PDO Prepared Statements** (`PDO::prepare` & `execute`) pada seluruh query SQL untuk mencegah serangan *SQL Injection*.
  - Menggunakan `htmlspecialchars()` pada layer Presenter dan View untuk mencegah celah *Cross-Site Scripting (XSS)*.
  - Menerapkan pola **Post-Redirect-Get (PRG)** pada setiap aksi `POST` agar data tidak terkirim ganda saat halaman di-refresh.

---

# Struktur Direktori Program

```text
Project/
├── models/                                  # Layer Model (Koneksi PDO, Entity & Query SQL)
│   ├── DB.php                              
│   ├── Kandidat.php                         
│   ├── BackgroundCheck.php                  
│   ├── KontrakModel.php                     
│   ├── KontrakModelBgCheck.php              
│   ├── TabelKandidat.php                    
│   └── TabelBackgroundCheck.php             
├── presenters/                              # Layer Presenter (Logika Bisnis & Penghubung antara M-V)
│   ├── KontrakPresenter.php                 
│   ├── KontrakPresenterBgCheck.php         
│   ├── PresenterKandidat.php                
│   └── PresenterBgCheck.php                 
├── views/                                   # Layer View (Passive View / Renderer Template)
│   ├── KontrakView.php                      
│   ├── ViewKandidat.php                     
│   └── ViewBgCheck.php                      
├── template/                                # File Template Antarmuka HTML5 & CSS3
│   ├── skin.html                            
│   ├── form.html                            
│   ├── skin_bgcheck.html                   
│   └── form_bgcheck.html                    
└─ index.php                                # Front Controller / Entry Point & Routing Modul/Screen
```
---

# Struktur Arsitektur MVP
Aplikasi ini menerapkan pola **Model-View-Presenter (MVP)** berbasis kontrak (*Interface*) sehingga setiap layer saling terpisah (*decoupled*) dan mudah diuji:

1. **Model (`models/`):**
   - Menangani akses langsung ke database MySQL (`db_mvp_`) melalui class wrapper **`DB`** berbasis **PDO**.
   - Membungkus baris data menjadi objek terstruktur melalui class Entity (**`Kandidat`** dan **`BackgroundCheck`**).
   - Mengimplementasikan interface **`KontrakModel`** dan **`KontrakModelBgCheck`** untuk menjalankan query `SELECT`, `INNER JOIN`, `INSERT`, `UPDATE`, dan `DELETE`.
2. **View (`views/` & `template/`):**
   - Bersifat **Passive View** (tidak mengetahui keberadaan Model maupun database).
   - File HTML di folder `template/` hanya berisi struktur tata letak dan placeholder token seperti `{{TABLE_ROWS}}`, `{{TOTAL_DATA}}`, dan `{{FORM_TITLE}}`.
   - Class **`ViewKandidat`** dan **`ViewBgCheck`** (yang mengimplementasikan **`KontrakView`**) bertugas memuat file HTML dan mengganti seluruh token dengan data bersih yang dikirim Presenter.
3. **Presenter (`presenters/`):**
   - Bertindak sebagai pusat kendali antara **Model** dan **View** melalui kontrak **`KontrakPresenter`** dan **`KontrakPresenterBgCheck`**.
   - Mengambil data mentah dari Model, mengonversinya menjadi objek Entity, menyusun baris HTML (`<tr>`), lencana status (*badge*), serta opsi `<option>` dropdown kandidat, lalu menyerahkannya ke View untuk dirender.
4. **Front Controller / Router (`index.php`):**
   - Satu-satunya pintu masuk akses aplikasi. Membaca parameter `?modul=` (`kandidat` atau `bgcheck`), mengecek metode HTTP (`POST` vs `GET`), serta membaca parameter `?screen=` (`list`, `add`, `edit`) untuk memanggil method Presenter yang sesuai.

---

# Relasi Database

<img width="773" height="223" alt="relasi_mvp" src="https://github.com/user-attachments/assets/4529f52d-0545-4e3c-89c1-75a961d97249" />

**`Kandidat` dan `background_check` (1 : N):** Satu Kandidat dapat memiliki banyak catatan audit verifikasi latar belakang (misalnya verifikasi Ijazah, SKCK, dan Riwayat Kerja sekaligus), sedangkan setiap catatan Background Check merujuk pada tepat satu Kandidat saja.

---

# Alur Program
### 1. Saat Membuka Halaman (Melihat Data)
1. Ketika pengguna mengakses aplikasi di browser dan memilih menu modul di sidebar (**Data Kandidat** atau **Background Check**).
2. `index.php` akan meneruskan permintaan tersebut ke **Presenter** yang sesuai.
3. **Presenter** akan meminta daftar catatan dari **Model** (untuk Background Check sekaligus menggabungkan nama dan posisi kandidat melalui `INNER JOIN`), menyusunnya menjadi baris-baris tabel HTML, lalu mengirimkannya ke **View** untuk ditampilkan ke layar.

### 2. Saat Menambah Data Baru
1. Ketika pengguna menekan tombol **+ Tambah Kandidat** atau **+ Tambah Verifikasi** (`?screen=add`).
2. Sistem menampilkan halaman formulir kosong (khusus modul Background Check, dropdown **Pilih Kandidat** otomatis terisi daftar pelamar yang terdaftar di database).
3. Pengguna mengisi seluruh kolom formulir dan menekan tombol **Simpan**.
4. Data dikirim via `POST` ke `index.php`, diteruskan ke **Presenter** dan **Model** untuk disimpan menggunakan *Prepared Statement*, lalu halaman dialihkan kembali ke daftar utama.

### 3. Saat Mengubah Data (Edit)
Proses pembaruan data berjalan dalam dua tahap:
- **Tahap Pertama (Memuat Data Lama):**
  1. Ketika pengguna menekan tombol **Edit** pada salah satu baris tabel (`?screen=edit&id=...`).
  2. **Presenter** akan mengambil satu record spesifik berdasarkan `id` dari **Model**, lalu mengirimkannya ke **View** untuk mengisi nilai awal (*prefill*) pada seluruh kolom input dan opsi `<select>`.
- **Tahap Kedua (Menyimpan Perubahan):**
  1. Ketika pengguna memperbarui isian formulir dan menekan tombol **Simpan**.
  2. **Presenter** akan memanggil fungsi `ubah` pada **Model** untuk menjalankan query `UPDATE` berdasarkan `id`, lalu mengarahkan pengguna kembali ke halaman tabel daftar data.

### 4. Saat Menghapus Data
1. Ketika pengguna menekan tombol **Hapus** pada baris data yang dipilih.
2. Browser menampilkan dialog konfirmasi penghapusan untuk mencegah kesalahan klik.
3. Setelah dikonfirmasi, form tersembunyi mengirimkan permintaan `POST` (`action=hapus`) ke `index.php`, lalu **Presenter** dan **Model** menghapus record dari database dan memperbarui daftar tampilan.

---

# Dokumentasi
1. `Kandidat`

   <img width="800" height="450" alt="Kandidat" src="https://github.com/user-attachments/assets/4b6bd8cd-a024-42a8-9b43-c659d30f2fdb" />

2. `Background Check`

   <img width="800" height="450" alt="BackgroundCheck" src="https://github.com/user-attachments/assets/3f9102c9-f8c6-402d-966f-2f5d73af43b8" />
