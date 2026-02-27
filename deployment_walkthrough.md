# 📘 Walkthrough: Panduan Deployment Website Persona 3 Reload

Catatan ini berisi ringkasan perintah dan konsep yang telah kita gunakan untuk meng-onlinekan website dari Laptop ke Ubuntu Server dan Hosting Cloud.

---

## 1. SSH (Secure Shell) 🔑
**Fungsi:** Menghubungkan terminal Laptop Bos langsung ke dalam sistem Ubuntu secara jarak jauh.

*   **Perintah Utama:**
    ```powershell
    ssh sija@192.168.0.104
    ```
*   **Penjelasan:** 
    *   `sija`: Nama user di Ubuntu.
    *   `192.168.0.104`: Alamat IP lokal Ubuntu Bos.
    *   Setelah mengetik ini, Bos akan diminta password Ubuntu.

---

## 2. SCP (Secure Copy Protocol) 📦
**Fungsi:** Mengirim file atau folder dari Laptop Windows ke Ubuntu Server.

*   **Mengirim File:**
    ```powershell
    scp "C:\jalur\file\index.php" sija@192.168.0.104:~
    ```
*   **Mengirim Folder (Rekursif):**
    ```powershell
    scp -r "C:\jalur\folder\assets" sija@192.168.0.104:~
    ```
*   **Penjelasan:** Tanda `~` (Tilde) di akhir perintah berarti file akan dikirim ke folder **Home** user di Ubuntu.

---

## 3. Ubuntu Web Server (Apache) 🏛️
Setelah file sampai di Ubuntu, kita harus memindahkannya ke folder sakti Apache agar bisa diakses lewat browser.

*   **Pindah ke folder Web:**
    ```bash
    sudo cp -r ~/persona3 /var/www/html/
    ```
*   **Atur Izin Akses (Permissions):**
    ```bash
    sudo chown -r www-data:www-data /var/www/html/persona3
    ```
*   **Penjelasan:** `www-data` adalah user standar Linux agar browser bisa membaca file website Bos tanpa terhalang keamanan (Permission Denied).

---

## 4. Ngrok (Fixed Online URL) 🚀
**Fungsi:** Membuat "Terowongan" (Tunnel) dari IP Lokal Ubuntu Bos ke internet dengan **Alamat Tetap (Static)**.

*   **Aktivasi Akun:**
    ```bash
    ngrok config add-authtoken [KODE_AUTH_BOS]
    ```
*   **Menjalankan Tunnel:**
    ```bash
    ngrok http --url=[DOMAIN_BOS].ngrok-free.dev 80
    ```
*   **Memasang sebagai Service (Online Terus):**
    Supaya Bos tidak perlu ngetik di terminal terus, kita buat file `.service` di `/etc/systemd/system/`.

---

## 5. Cloudflare Tunnel 🧱☁️
**Fungsi:** Mirip Ngrok, tapi lebih profesional jika Bos sudah punya domain sendiri (seperti `.my.id`).

*   **Perintah Cepat (Quick Tunnel):**
    ```bash
    cloudflared tunnel --url http://localhost:80
    ```
*   **Penjelasan:** Ini akan memberikan link acak dari Cloudflare. Sangat kuat untuk menembus firewall sekolah yang ketat sekalipun.

---

## 6. InfinityFree (Cloud Hosting 24 Jam) 🌍
**Fungsi:** Menaruh website di server internet yang nyala 24 jam nonstop meskipun komputer/laptop Bos mati.

*   **Alur Utama:**
    1.  **Upload File:** Gunakan File Manager (masuk ke folder `htdocs/persona3`).
    2.  **Database:** Import file `.sql` via **phpMyAdmin**.
    3.  **Koneksi:** Edit file `config/db.php` dengan data Host, DB Name, User, dan Password dari menu **MySQL Databases** di InfinityFree.

---

## 💡 Ringkasan Penting
1.  **Localhost**: Komputer itu sendiri.
2.  **Port 80**: Pintu khusus untuk trafik website (HTTP).
3.  **SQL Import**: Menanamkan data (Karakter, Map, Boss) ke server online.
4.  **Static Domain**: Alamat yang tidak akan berubah meski koneksi internet putus-nyambung.

---

**Selamat Belajar Bos!** Sekarang Bos sudah resmi menguasai dasar-dasar *Server Administration* dan *Web Deployment*. 🏆👤🏁✨👏👤🎬👑🏁
