# KitaPrint Express

Platform layanan pemesanan cetak dokumen online berbasis web yang menghubungkan **Pelanggan (Customer)**, **Gerai Percetakan (Mitra)**, dan **Kurir Pengantar** dalam satu ekosistem operasional yang cepat, terukur, dan transparan.

Dikembangkan oleh **Team Wintech** untuk ajang **Milad IT Fest 19 — Hackathon Web Innovation**.

---

## 👥 Tim Pengembang (Team Wintech)
* **Nur Afni** (Ketua Tim)
* **Ferly Salsabila Siregar**
* **Lili Mahdania**
* **Nadya Cahya Eriani**

---

## 💡 Latar Belakang & Solusi
Proses pencetakan dokumen (tugas kuliah, berkas administrasi, maupun kebutuhan mendadak) sering terkendala antrean panjang di gerai, ketidakpastian estimasi biaya, serta repotnya mengambil hasil cetakan secara langsung.

**KitaPrint Express** hadir dengan solusi terintegrasi:
* **Pemesanan & Kalkulasi Otomatis:** Pelanggan mengunggah dokumen, memilih spesifikasi cetak (jumlah halaman, salinan, warna, jenis jilid), serta opsi pengambilan (**Ambil di Toko** atau **Antar Kurir**) dengan rincian biaya transparan.
* **Pembayaran QRIS Gerai:** Pembayaran total tagihan (biaya cetak, jilid, dan ongkir bila menggunakan kurir) dilakukan langsung melalui **QRIS gerai** tujuan sehingga alur transaksi ringkas dan dana ongkir masuk ke kas gerai.
* **Manajemen Produksi Gerai:** Mitra gerai memantau pesanan terbayar, memproses pencetakan, dan memperbarui status hingga siap diambil atau siap diantar kurir.
* **Dashboard & Pelacakan Kurir:** Kurir dapat mengklaim tugas pengantaran yang tersedia secara eksklusif, menjemput cetakan di gerai, serta memperbarui status pengiriman (*Sedang Dikirim*, *Terkirim*, atau *Gagal Kirim*) secara *real-time*.

---

## ✨ Fitur Utama Berdasarkan Peran

### 1. Pelanggan (Customer)
* Eksplorasi gerai percetakan aktif beserta promo yang sedang berlangsung.
* Unggah dokumen dan pengaturan cetak (warna/hitam putih, jumlah halaman, rangkap, jilid).
* Pemilihan metode pengiriman (**Ambil di Toko** atau **Antar Kurir** beserta alamat tujuan).
* Pembayaran langsung menggunakan **QRIS Gerai** dan pemantauan status pesanan.

### 2. Mitra Gerai (Toko Percetakan)
* Penerimaan pesanan masuk yang telah terbayar melalui QRIS gerai.
* Pembaruan status proses cetak (*Diproses* → *Siap Diambil* / *Siap Dikirim*).
* Pengelolaan informasi operasional gerai dan promo.

### 3. Kurir Pengantar
* **Ringkasan Metrik Harian:** Memantau jumlah tugas tersedia, kiriman aktif, dan riwayat selesai.
* **Tugas Tersedia (*Available Orders*):** Melihat pesanan berstatus siap kirim yang membutuhkan kurir dan mengklaim tugas agar terkunci dari kurir lain.
* **Kiriman Aktif (*My Deliveries*):** Melihat detail gerai penjemputan, alamat pelanggan, catatan pengiriman, dan memperbarui status (*Sedang Dikirim* → *Terkirim* / *Gagal Kirim*).
* **Riwayat Pengantaran:** Rekap arsip pengiriman yang telah diselesaikan.

---

## 🛠️ Teknologi yang Digunakan
* **Framework Backend & Web:** Laravel (PHP 8.2+)
* **Database:** MySQL (Laragon)
* **Frontend & Styling:** Blade Template, Tailwind CSS
* **Version Control:** Git & GitHub

---

## 🚀 Cara Menjalankan Proyek di Lokal

1. **Clone repository:**
   ```bash
   git clone [https://github.com/afninur3470/miladitfest19-Team-Wintech.git](https://github.com/afninur3470/miladitfest19-Team-Wintech.git)
   cd miladitfest19-Team-Wintech
