# ⚽ FM26 Manager Application

Aplikasi web berbasis PHP yang dikembangkan sebagai tugas praktikum mata kuliah Pemrograman Web Dasar. Proyek ini menyimulasikan sistem pendaftaran manajer klub sepak bola yang mengusung tema **Football Manager 2026 (FM26)**[cite: 18, 21]. 

Aplikasi ini mendemonstrasikan pemahaman dasar mengenai integrasi HTML, modifikasi tampilan menggunakan CSS dan Bootstrap 5, serta pemrosesan logika *backend* sederhana menggunakan PHP.

---

## ✨ Fitur Utama

*   **Beranda Interaktif:** Halaman utama (*Landing Page*) dilengkapi dengan *Hero Section*, daftar fitur permainan, statistik database, serta penunjuk waktu server dinamis yang disetel ke zona waktu `Asia/Jakarta`[cite: 21].
*   **Formulir Pendaftaran (Application Form):** Formulir lengkap bagi pengguna untuk mendaftar sebagai manajer[cite: 18].
    *   Validasi umur minimal 17 tahun[cite: 18].
    *   Pemilihan lisensi kepelatihan dan pilihan taktik/gaya bermain (*Attacking, Possession, Counter*) menggunakan elemen *radio* dan *checkbox*[cite: 18].
    *   Pemilihan klub tujuan yang telah dikelompokkan secara rapi berdasarkan liga (Premier League, Serie A, La Liga) menggunakan tag `<optgroup>`[cite: 18].
*   **Pemrosesan Data Cerdas (Result Page):** Data yang dikirim dari formulir diproses menggunakan metode `POST` dengan logika PHP[cite: 20]:
    *   Kategorisasi *Manager Level* otomatis berdasarkan rentang umur (misal: usia 17-25 menjadi "Young Manager")[cite: 20].
    *   Mendeteksi liga secara otomatis dari pilihan klub[cite: 20].
    *   Menampilkan logo klub secara dinamis sesuai dengan klub yang dipilih[cite: 20].
*   **Profil Pengembang:** Halaman statis yang dikemas menyerupai kartu profil manajer di dalam *game*, menampilkan informasi akademis (*Nama, NIM, Kelas*) dan klub favorit[cite: 17].

---

## 🛠️ Teknologi & *Styling*

*   **Backend:** PHP Murni (*Native*) untuk menangani variabel, *array*, dan struktur kontrol kondisional[cite: 19, 20].
*   **Frontend Framework:** Bootstrap 5.3 digunakan untuk mempercepat pembuatan tata letak (*grid*), komponen *card*, dan elemen formulir[cite: 17, 18, 21].
*   **Custom CSS (UI/UX):** 
    *   Palet warna gelap (*dark mode*) dengan gradien warna ungu keemasan dan aksen hijau cerah (`#00e676`)[cite: 16].
    *   Penerapan efek *Glassmorphism* (`backdrop-filter: blur`) pada *navbar* dan kartu[cite: 16].
    *   Animasi transisi halus saat elemen di-*hover* (membesar/skala naik dan perubahan bayangan)[cite: 16].
    *   Animasi `fadeUp` khusus untuk memunculkan kartu profil secara perlahan[cite: 16].

---

## 📂 Struktur File

```text
📁 Proyek-FM26/
├── 📄 index.php      # Halaman beranda utama dan navigasi[cite: 21].
├── 📄 form.php       # Antarmuka formulir pendaftaran manajer[cite: 18].
├── 📄 landing.php    # Pemrosesan logika PHP dan hasil pendaftaran[cite: 20].
├── 📄 profil.php     # Halaman profil pengembang[cite: 17].
├── 📁 css/
│   └── 📄 style.css  # Kustomisasi tata letak dan efek visual[cite: 16].
└── 📁 assets/        # Folder untuk menyimpan gambar latar, logo klub, dan foto profil.
