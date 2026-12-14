# Flowchart & Alur Sistem SipakarAyam

**Sistem Pakar Diagnosa Penyakit Pada Ayam (Metode Certainty Factor)**  
Kelompok 2 — Fakultas Teknik, Universitas Suryakancana

---

## Daftar File Gambar Flowchart (Siap Pakai untuk Laporan / PPT)

1. **[flowchart-sistem-sipakarayam.png](flowchart-sistem-sipakarayam.png)** — Flowchart alur utama sistem (Pengguna/Peternak & Admin Pakar) beserta koneksi database MySQL (`spkayam`).
2. **[flowchart-diagnosa-cf.png](flowchart-diagnosa-cf.png)** — Flowchart detail algoritma diagnosa metode **Certainty Factor (CF)** sesuai implementasi pada `modul/diagnosa/diagnosa.php`.

---

## 1. Diagram Alur Utama Sistem (Mermaid — Dapat Diedit)

```mermaid
flowchart TD
    START([MULAI]) --> HOME[Halaman Beranda<br/>index.php<br/>Statistik, Banner Carousel & Tombol Diagnosa]
    HOME --> DEC_LOGIN{Login sebagai<br/>Admin Pakar?}

    %% Alur Pengguna / Peternak
    DEC_LOGIN -->|Tidak| MENU_USER{Pilih Menu Pengguna}
    MENU_USER --> DIAG_IN[/Menu Diagnosa:<br/>Pilih Gejala & Kondisi/]
    DIAG_IN --> DIAG_PROC[Proses Perhitungan<br/>Certainty Factor]
    DIAG_PROC --> DIAG_OUT[/Hasil Diagnosa:<br/>Penyakit, % CF, Detail, Saran & Cetak/]

    MENU_USER --> RIWAYAT[Menu Riwayat:<br/>Tabel Konsultasi & Grafik Donut]
    RIWAYAT --> RIWAYAT_DET[/Detail Riwayat:<br/>Lihat & Cetak Ulang/]

    MENU_USER --> KET[Menu Keterangan:<br/>Galeri Penyakit Ayam]
    KET --> KET_MODAL[/Modal Detail & Saran Penyakit/]

    MENU_USER --> TENTANG[Menu Tentang:<br/>Tim Kelompok 2 & Universitas Suryakancana]

    %% Alur Admin Pakar
    DEC_LOGIN -->|Ya| LOGIN_IN[/Form Login Pakar:<br/>Input Username & Password MD5/]
    LOGIN_IN --> VALID{Validasi Login<br/>Valid?}
    VALID -->|Tidak| LOGIN_FAIL[Login Gagal / Ulangi]
    LOGIN_FAIL --> LOGIN_IN
    VALID -->|Ya| DASH_ADMIN[Dashboard Admin Pakar<br/>Session Aktif]

    DASH_ADMIN --> CRUD_ADMIN[Kelola Admin]
    DASH_ADMIN --> CRUD_PKT[Kelola Penyakit]
    DASH_ADMIN --> CRUD_GJL[Kelola Gejala]
    DASH_ADMIN --> CRUD_BP[Basis Pengetahuan<br/>Aturan & MB/MD]
    DASH_ADMIN --> CRUD_POST[Post Keterangan & Foto]
    DASH_ADMIN --> CRUD_PASS[Ubah Password]

    CRUD_ADMIN --> LOGOUT[Logout<br/>Hapus Session]
    CRUD_PKT --> LOGOUT
    CRUD_GJL --> LOGOUT
    CRUD_BP --> LOGOUT
    CRUD_POST --> LOGOUT
    CRUD_PASS --> LOGOUT

    %% Database
    DB[(Database MySQL: spkayam<br/>gejala, kondisi, penyakit, admin,<br/>basis_pengetahuan, hasil, post)]
    DIAG_PROC -.-> DB
    RIWAYAT_DET -.-> DB
    KET_MODAL -.-> DB
    CRUD_BP -.-> DB

    %% Akhir
    DIAG_OUT --> FINISH([SELESAI])
    TENTANG --> FINISH
    LOGOUT --> FINISH
```

---

## 2. Diagram Proses Diagnosa Metode Certainty Factor (Mermaid — Dapat Diedit)

```mermaid
flowchart TD
    S([MULAI]) --> LOAD[Tampilkan Daftar Gejala G001-G043<br/>& Opsi Tingkat Keyakinan]
    DB1[(Tabel gejala & kondisi)] -.-> LOAD
    LOAD --> INPUT[/Pengguna Memilih Gejala<br/>& Tingkat Keyakinan, lalu Proses/]
    INPUT --> FETCH[Ambil Data Penyakit & Basis Pengetahuan<br/>Cocokkan Kode Gejala - Nilai MB & MD]
    DB2[(Tabel penyakit &<br/>basis_pengetahuan)] -.-> FETCH
    FETCH --> CALC[Hitung CF Tiap Gejala Cocok:<br/>CF = MB - MD x Bobot_User]
    CALC --> COMB[Kombinasi CF Tiap Penyakit:<br/>CF >= 0: CF_lama + CF x 1 - CF_lama<br/>CF < 0: CF_lama + CF x 1 + CF_lama]
    COMB --> LOOP{Masih ada penyakit<br/>belum dihitung?}
    LOOP -->|Ya| FETCH
    LOOP -->|Tidak| SORT[Urutkan CF Tertinggi arsort<br/>& Simpan Hasil ke Database]
    SORT -.-> DB3[(Tabel hasil)]
    SORT --> OUT[/Tampilkan Hasil Diagnosa:<br/>Penyakit Utama + % CF, Foto,<br/>Detail, Saran & Kemungkinan Lain/]
    OUT --> PRINT_Q{Cetak Hasil?}
    PRINT_Q -->|Ya| PRINT[Cetak Laporan Diagnosa<br/>window.print]
    PRINT --> E([SELESAI])
    PRINT_Q -->|Tidak| E
```

---

## 3. Ringkasan Tabel Database (`spkayam`)

| Tabel | Fungsi |
|---|---|
| `admin` | Menyimpan akun & kredensial Admin Pakar |
| `penyakit` | Daftar 13 penyakit ayam beserta detail, saran, dan gambar |
| `gejala` | Daftar 43 gejala klinis penyakit ayam |
| `kondisi` | Daftar pilihan tingkat keyakinan pengguna beserta bobotnya (`-1.0` s/d `1.0`) |
| `basis_pengetahuan` | Relasi aturan Penyakit–Gejala beserta nilai pakar `MB` & `MD` |
| `hasil` | Riwayat hasil konsultasi diagnosa pengguna |
| `post` | Artikel/galeri keterangan detail & saran penanganan penyakit ayam |
