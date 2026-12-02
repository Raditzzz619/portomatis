# Checklist Black-Box Testing Portomatis

Dokumen ini berisi skenario uji manual dari sudut pandang pengguna. Jalankan pada lingkungan staging/lokal dengan data uji, bukan data pengguna produksi.

## Cara mencatat hasil

- Isi **Aktual / bukti** dengan hasil yang terlihat, pesan error, atau tautan screenshot.
- Tandai **Status**: `Lulus`, `Gagal`, atau `Blocked`.
- Gunakan akun pengguna biasa dan akun admin yang disediakan khusus untuk pengujian.
- Untuk pengujian yang mengubah atau menghapus data, gunakan akun/data uji yang dapat dibuat ulang.
- Pastikan jaringan dan layanan email (jika diperlukan lingkungan uji) tersedia sebelum memulai.

## Data uji yang disarankan

| Data | Contoh |
|---|---|
| Pengguna baru | Nama `Ayu QA`, email unik `ayu.qa+<nomor>@example.test`, kata sandi minimal 8 karakter |
| Pengguna yang sudah terdaftar | Akun uji lain untuk skenario duplikasi dan isolasi data |
| Data portofolio | Nama, profesi, email portofolio, domisili, bio, pendidikan, pengalaman, keahlian, dan proyek |
| URL valid | `https://example.test/` |
| URL tidak valid | `javascript:alert(1)` atau URL tanpa skema |
| Foto valid | JPG/PNG/WebP di bawah 2 MB |
| Foto tidak valid | File teks atau gambar di atas 2 MB |

## A. Beranda dan akses

| ID | Skenario | Langkah uji | Hasil yang diharapkan | Status | Aktual / bukti |
|---|---|---|---|---|---|
| BB-001 | Membuka beranda | Buka `/` sebagai tamu. | Halaman Portomatis tampil tanpa error; judul, deskripsi, langkah penggunaan, dan tombol mulai terlihat. | ☐ | |
| BB-002 | Tombol mulai dari beranda | Klik setiap tombol mulai/buat portofolio sebagai tamu, pengguna biasa, dan admin. | Tamu diarahkan ke login/registrasi sesuai alur; pengguna biasa maupun admin yang sudah login masuk ke builder dan draft baru dimulai tanpa 403. | ☐ | |
| BB-003 | Navigasi header | Gunakan logo, tautan akun, dan tombol navigasi pada desktop dan ponsel. | Tautan menuju halaman yang tepat dan kontrol tidak terpotong/tertutup. | ☐ | |
| BB-004 | Halaman tidak ditemukan | Buka URL acak yang tidak terdaftar. | Halaman 404 yang wajar tampil; tidak ada data internal atau stack trace. | ☐ | |
| BB-005 | Bahasa dan akses dasar | Periksa label, fokus keyboard, tautan skip-to-content, dan pesan status pada beranda/login. | Konten berbahasa Indonesia, fokus terlihat, elemen interaktif bisa dicapai dengan keyboard, dan label dapat dipahami. | ☐ | |

## B. Registrasi, login, dan sesi

| ID | Skenario | Langkah uji | Hasil yang diharapkan | Status | Aktual / bukti |
|---|---|---|---|---|---|
| BB-010 | Membuka form registrasi | Buka `/register`. | Form menampilkan nama, email, kata sandi, konfirmasi, persetujuan penyimpanan data, dan tautan ke login. | ☐ | |
| BB-011 | Registrasi valid | Isi data valid, centang persetujuan, lalu kirim. | Akun dibuat, kata sandi tidak disimpan sebagai teks biasa, pengguna masuk, dan diarahkan ke builder. | ☐ | |
| BB-012 | Registrasi tanpa persetujuan | Kirim form tanpa mencentang persetujuan. | Akun tidak dibuat; pesan validasi persetujuan tampil. | ☐ | |
| BB-013 | Validasi registrasi | Coba nama/email kosong, format email salah, kata sandi kurang dari 8 karakter, konfirmasi berbeda, dan nama/email melewati batas. | Form menolak data yang tidak valid, menunjukkan pesan yang relevan, dan tidak membuat akun. | ☐ | |
| BB-014 | Email duplikat dan normalisasi | Daftarkan email yang sama dengan variasi huruf besar/kecil atau spasi di tepi. | Email duplikat ditolak; email disimpan dalam bentuk ternormalisasi; tidak muncul akun kedua. | ☐ | |
| BB-015 | Percobaan mengirim role admin saat daftar | Tambahkan parameter `role=admin` pada request registrasi. | Akun tetap dibuat sebagai pengguna biasa; tidak memperoleh akses admin. | ☐ | |
| BB-016 | Toggle tampil/sembunyi kata sandi | Pada form login/registrasi, gunakan tombol ikon kata sandi. | Tombol memperlihatkan/menyembunyikan karakter dan status aksesibelnya berubah sesuai kondisi. | ☐ | |
| BB-017 | Login valid | Masuk memakai akun pengguna uji. | Sesi berhasil dibuat dan pengguna diarahkan ke builder; draft milik akun dipulihkan bila tersedia. | ☐ | |
| BB-018 | Login tidak valid | Masukkan email yang tidak terdaftar atau kata sandi salah. | Login ditolak dengan pesan yang tidak membocorkan apakah email terdaftar; sesi tidak berubah menjadi akun lain. | ☐ | |
| BB-019 | Email login dengan spasi/huruf besar | Login memakai email dengan spasi di tepi dan kapitalisasi berbeda. | Login berhasil untuk kredensial yang benar. | ☐ | |
| BB-020 | Pembatasan percobaan login/registrasi | Kirim percobaan berulang hingga melewati batas yang berlaku. | Request dibatasi sementara dan aplikasi memberi respons yang sesuai; aplikasi tetap pulih setelah periode pembatasan. | ☐ | |
| BB-021 | Keluar dan masuk kembali | Logout, lalu login kembali dengan akun yang sama. | Sesi lama berakhir; pengguna diarahkan ke login; draft tersimpan tetap dapat dilanjutkan setelah login kembali. | ☐ | |
| BB-022 | Halaman login/registrasi saat sudah login | Saat login, akses `/login` dan `/register`. | Pengguna diarahkan ke halaman awal sesuai peran; tidak dapat membuat sesi tamu baru di atas sesi aktif. | ☐ | |

## C. Hak akses dan privasi

| ID | Skenario | Langkah uji | Hasil yang diharapkan | Status | Aktual / bukti |
|---|---|---|---|---|---|
| BB-030 | Tamu membuka halaman privat | Sebagai tamu, buka `/builder`, `/builder/download`, `/builder/pdf`, dan `/admin`. | Halaman builder/admin dan ekspor privat meminta login; tidak menampilkan draft atau data privat. | ☐ | |
| BB-031 | Pengguna biasa membuka halaman admin | Login sebagai pengguna biasa, lalu buka `/admin` dan `/portfolio`. | Akses ditolak; konten admin tidak tampil. | ☐ | |
| BB-032 | Admin membuka builder sendiri | Login sebagai admin, lalu buka `/builder` atau tautan Portofolio saya. | Builder dapat dibuka untuk membuat dan melanjutkan portofolio milik admin; login tetap mengarahkan admin ke dashboard admin. | ☐ | |
| BB-033 | Isolasi draft antar akun | Simpan draft pada akun A, logout, login sebagai akun B, dan buka builder. | Akun B tidak melihat draft, foto, atau data portofolio akun A. | ☐ | |
| BB-034 | Mencegah akses draft milik orang lain | Sebagai akun A, ubah ID pada URL resume ke ID draft akun B; ulangi untuk admin terhadap draft pengguna dan pengguna terhadap draft admin. | Builder hanya dapat membuka draft milik akun sendiri; respons tidak membocorkan isi draft akun lain. | ☐ | |
| BB-035 | Logout membatalkan sesi | Setelah logout, gunakan tombol Back atau buka kembali URL builder yang pernah dibuka. | Konten privat tidak dapat digunakan kembali dari sesi yang sudah berakhir. | ☐ | |

## D. Builder portofolio

| ID | Skenario | Langkah uji | Hasil yang diharapkan | Status | Aktual / bukti |
|---|---|---|---|---|---|
| BB-040 | Memulai builder | Login sebagai pengguna, lalu buka `/builder`. | Builder membuka langkah pilih template dengan navigasi langkah yang jelas. | ☐ | |
| BB-041 | Navigasi carousel/keyboard | Gunakan tombol sebelumnya/berikutnya, swipe di ponsel, dan keyboard. | Panel aktif dan indikator langkah/progres berubah benar; tombol batas awal/akhir bekerja wajar; tidak ada panel yang menutupi kontrol. | ☐ | |
| BB-042 | Daftar template | Periksa semua pilihan template dan pilih satu per satu. | Semua template tersedia; pilihan diterapkan ke hasil; data yang sudah diisi tidak hilang saat template diganti. | ☐ | |
| BB-043 | Validasi nama dan profesi | Kosongkan nama atau profesi pada langkah info pribadi, lalu simpan. | Data ditolak dengan pesan pada field terkait; data draft valid sebelumnya tidak tertimpa. | ☐ | |
| BB-044 | Validasi field pribadi opsional | Isi email tidak valid, URL website/LinkedIn tanpa skema aman, atau nilai melebihi batas; lalu simpan. | Data tidak valid ditolak; pesan validasi terlihat; data valid lain tetap terjaga. | ☐ | |
| BB-045 | Isi profil lengkap | Isi nama, profesi, bio, email, telepon, website, LinkedIn, dan domisili; simpan. | Data tersimpan dan tampil kembali di form, pratinjau, dan hasil ekspor yang relevan. | ☐ | |
| BB-046 | Domisili opsional | Pilih provinsi lalu kabupaten/kota; ubah provinsi; kosongkan domisili; refresh form. | Daftar kabupaten/kota mengikuti provinsi; pilihan tersimpan dipulihkan; domisili dapat dikosongkan tanpa menghambat penyimpanan. | ☐ | |
| BB-047 | GPS untuk saran domisili | Izinkan, tolak, atau matikan izin lokasi browser, lalu coba fitur GPS. | Pengguna mendapat status yang jelas; lokasi hanya menjadi saran yang perlu dikonfirmasi; penolakan izin tidak menghalangi pengisian manual. | ☐ | |
| BB-048 | Foto profil valid | Unggah JPG, PNG, lalu WebP berukuran di bawah batas; simpan dan buka kembali draft. | Foto terpratinjau, tersimpan, dan muncul pada hasil; foto tetap ada saat form disimpan ulang tanpa unggahan baru. | ☐ | |
| BB-049 | Foto profil tidak valid / hapus foto | Coba unggah file non-gambar dan gambar di atas 2 MB; lalu gunakan Hapus foto untuk foto valid. | Upload tidak valid ditolak dengan pesan; foto lama tidak rusak; aksi hapus menghilangkan foto dari hasil. | ☐ | |
| BB-050 | Pendidikan dan pengalaman opsional | Simpan tanpa baris atau tambah beberapa baris pendidikan/pengalaman. | Data yang diisi tampil pada hasil; baris kosong diabaikan. | ☐ | |
| BB-051 | Baris pendidikan/pengalaman tidak lengkap | Isi sebagian detail pada baris tetapi kosongkan nama institusi/perusahaan yang diwajibkan untuk baris terisi. | Penyimpanan ditolak dengan pesan pada baris terkait; baris kosong boleh dihapus atau dibiarkan tanpa konten. | ☐ | |
| BB-052 | Batas jumlah baris berulang | Coba masukkan lebih dari batas 20 pendidikan, pengalaman, atau proyek. | Data di atas batas ditolak dan data yang sudah valid tetap aman. | ☐ | |
| BB-053 | Keahlian | Masukkan keahlian dipisahkan koma, termasuk spasi dan duplikasi. | Keahlian dipisah, spasi tepi dibuang, nilai duplikat tidak berulang, dan hasil tersimpan benar. | ☐ | |
| BB-054 | Proyek | Tambahkan proyek dengan judul, deskripsi, dan URL; tambahkan proyek lain tanpa URL. | Proyek tampil dengan urutan dan detail sesuai input; tautan hanya tampil bila diisi. | ☐ | |
| BB-055 | Validasi proyek | Coba proyek berisi deskripsi/URL tanpa judul, URL tidak aman, atau field terlalu panjang. | Data ditolak dengan pesan terkait; proyek valid sebelumnya tetap tersimpan. | ☐ | |
| BB-056 | Simpan dan pulihkan draft | Simpan beberapa langkah, refresh, logout lalu login lagi, kemudian buka daftar portofolio tersimpan dan resume. | Draft tetap tersimpan pada akun yang sama dan dapat dilanjutkan dengan data yang sama. | ☐ | |
| BB-057 | Mulai portofolio baru | Dari builder/pratinjau, pilih Buat portofolio baru. | Draft aktif baru dimulai dengan template default; draft sebelumnya tetap ada di daftar dan tidak berubah. | ☐ | |
| BB-058 | Mencegah pratinjau tanpa nama | Buka `/builder/preview` sebelum mengisi nama dan profesi. | Pengguna diarahkan untuk mengisi info pribadi, dengan pemberitahuan yang jelas. | ☐ | |
| BB-059 | Penanganan error saat simpan | Simulasikan validasi gagal; perhatikan isi form, pesan error, dan status penyimpanan. | Nilai sebelumnya tidak hilang; field bermasalah ditandai; tidak muncul pesan sukses palsu. | ☐ | |

## E. Pratinjau, analisis, dan hasil portofolio

| ID | Skenario | Langkah uji | Hasil yang diharapkan | Status | Aktual / bukti |
|---|---|---|---|---|---|
| BB-060 | Pratinjau website | Isi draft dengan profil, proyek, pengalaman, pendidikan, dan keahlian; buka pratinjau website. | Semua bagian sesuai input, navigasi anchor berfungsi, dan template terpilih terlihat. | ☐ | |
| BB-061 | Beralih format pratinjau | Gunakan tab Website dan PDF pada pratinjau. | Tab aktif dan panel sesuai pilihan; PDF dimuat atau tersedia melalui tautan fallback. | ☐ | |
| BB-062 | Analisis dan skor | Tambahkan/hapus data relevan lalu buka pratinjau. | Skor, kriteria, saran, kompetensi, dan rekomendasi tampil berdasarkan data terbaru; konten kosong menunjukkan status belum cukup data. | ☐ | |
| BB-063 | Edit dari pratinjau | Gunakan tautan edit data/ganti template, ubah isi, lalu kembali ke pratinjau. | Perubahan tersimpan dan tampil; data bagian lain tidak hilang. | ☐ | |
| BB-064 | Unduh HTML | Klik Unduh HTML. | Browser mengunduh file `.html`; file dapat dibuka mandiri dan memuat data/template yang terakhir disimpan. | ☐ | |
| BB-065 | Pratinjau PDF A4 | Buka pratinjau PDF. | PDF dapat dibuka inline, berformat A4, menampilkan data lengkap, serta tautan yang relevan dapat digunakan pada pembaca PDF yang mendukungnya. | ☐ | |
| BB-066 | Unduh PDF | Klik Unduh PDF. | File PDF valid terunduh dengan nama yang sesuai; bukan halaman HTML/error yang sekadar berlabel PDF. | ☐ | |
| BB-067 | PDF berisi banyak konten | Buat draft panjang dengan banyak proyek/deskripsi, lalu ekspor PDF. | Semua konten tetap terbaca dan mengalir ke beberapa halaman tanpa terpotong atau hilang. | ☐ | |
| BB-068 | Ekspor tanpa data pribadi wajib | Sebelum mengisi nama, coba akses langsung unduh HTML dan PDF. | Ekspor ditolak dengan pesan/status yang jelas; tidak menghasilkan file portofolio kosong atau error server. | ☐ | |
| BB-069 | Karakter khusus dan konten berbahaya | Isi nama/deskripsi dengan karakter seperti `<script>` atau tanda kutip, lalu lihat pratinjau dan ekspor. | Teks tampil sebagai teks ter-escape; tidak mengeksekusi script atau menyisipkan elemen HTML. | ☐ | |
| BB-070 | Publikasi eksplisit | Simpan draft tetapi jangan publikasikan; coba tautan draft bila ada. | Draft tidak dapat diakses publik sebelum tindakan publikasi. | ☐ | |
| BB-071 | Publikasikan dan buka tautan publik | Klik Publikasikan portofolio, salin tautan, buka di jendela privat/tanpa login. | Tautan publik UUID dapat dibuka tanpa login dan menampilkan snapshot yang dipublikasikan. | ☐ | |
| BB-072 | Salin tautan publik | Gunakan tombol Salin tautan, lalu tempel di tempat lain. | URL yang tersalin sama dengan tautan publik; status berhasil/gagal terlihat. | ☐ | |
| BB-073 | Publikasikan ulang setelah edit | Edit draft setelah publikasi, buka tautan publik sebelum dan sesudah publikasi ulang. | Perubahan draft tidak langsung mengubah snapshot publik; snapshot berubah setelah dipublikasikan ulang. | ☐ | |
| BB-074 | Token publik tidak valid | Buka `/p/<token>` dengan UUID yang tidak terdaftar dan dengan format token bukan UUID. | Halaman tidak ditemukan; tidak ada isi portofolio lain yang ditampilkan. | ☐ | |
| BB-075 | Tautan publik pada crawler | Periksa respons halaman publik dan metadata browser. | Halaman publik memberi instruksi noindex/nofollow; konten dapat dibaca tanpa mengungkap data yang tidak dimasukkan pengguna. | ☐ | |

## F. Panel admin

| ID | Skenario | Langkah uji | Hasil yang diharapkan | Status | Aktual / bukti |
|---|---|---|---|---|---|
| BB-080 | Login admin | Login memakai kredensial admin dari pengelola lingkungan uji. | Admin diarahkan ke dashboard admin; navigasi menyediakan akses ke dashboard dan Portofolio saya. | ☐ | |
| BB-081 | Ringkasan dashboard | Buka `/admin` setelah terdapat aktivitas uji. | Jumlah akun, portofolio, yang mencapai pratinjau, pengguna aktif, grafik, dan aktivitas terbaru tampil tanpa error. | ☐ | |
| BB-082 | Statistik aktivitas unik | Buat beberapa aktivitas untuk satu pengguna dan aktivitas untuk admin; periksa ringkasan, pengguna aktif, dan grafik harian. | Setiap akun, termasuk admin, dihitung sekali per periode; aktivitas admin ikut tercatat; zona waktu/periode tampak konsisten. | ☐ | |
| BB-083 | Cari berdasarkan data akun | Cari nama dan email akun pengguna. | Hasil cocok ditampilkan; pencarian kosong menampilkan empty state; reset menghapus filter. | ☐ | |
| BB-084 | Cari berdasarkan data portofolio | Cari nama dan email yang hanya terdapat di isi portofolio. | Akun pemilik portofolio ditemukan dan hasil lain yang tidak cocok tidak ditampilkan. | ☐ | |
| BB-085 | Karakter khusus pencarian | Cari `%`, `_`, kutip, atau teks yang menyerupai sintaks query. | Input diperlakukan sebagai teks biasa; tidak menampilkan semua pengguna tanpa kecocokan atau error server. | ☐ | |
| BB-086 | Pagination pengguna | Buat lebih dari 12 akun uji, lalu buka halaman berikut/sebelumnya. | Navigasi halaman bekerja, hasil tidak terduplikasi/hilang, dan query pencarian tetap terjaga saat berpindah halaman. | ☐ | |
| BB-087 | Detail pengguna | Buka detail salah satu pengguna. | Data akun login terpisah dari email/data portofolio; portofolio, analisis, dan aktivitas sesuai pemilik; kata sandi tidak ditampilkan. | ☐ | |
| BB-088 | Detail akun admin dan ID tidak ditemukan | Sebagai admin, buka detail ID admin lalu ID yang tidak ada. | Detail admin menampilkan peran, data akun, portofolio, dan aktivitasnya; ID tidak ada memberi 404 yang wajar. | ☐ | |
| BB-089 | Output admin dengan HTML pada data pengguna | Isi data portofolio dengan teks HTML aman lalu periksa dashboard dan detail admin. | Konten ditampilkan sebagai teks, bukan dieksekusi sebagai HTML/script. | ☐ | |

## G. Fitur portofolio admin dan pemeriksaan lintas perangkat

| ID | Skenario | Langkah uji | Hasil yang diharapkan | Status | Aktual / bukti |
|---|---|---|---|---|---|
| BB-090 | Daftar portofolio admin | Sebagai admin, buka `/portfolio`. | Daftar portofolio tampil; jika kosong, halaman tetap dapat digunakan tanpa error. | ☐ | |
| BB-091 | Membuat portofolio dari area admin | Buka `/portfolio/create`. | Pengguna diarahkan ke alur builder, bukan form CRUD yang tidak digunakan. | ☐ | |
| BB-092 | Detail/edit/hapus item portofolio | Gunakan detail, edit, dan hapus pada item data uji di `/portfolio`. | Detail/edit menampilkan item yang benar; perubahan tersimpan; hapus hanya menghapus item yang dipilih dan memberi feedback. | ☐ | |
| BB-093 | Responsif desktop dan ponsel | Ulangi alur beranda, autentikasi, builder, pratinjau, serta admin pada lebar desktop dan ponsel. | Tidak ada konten/kontrol penting terpotong; tabel dapat digulir; form dan navigasi tetap dapat digunakan. | ☐ | |
| BB-094 | Browser dan refresh | Ulangi alur utama di browser yang didukung; refresh pada halaman builder/pratinjau. | Tampilan dan fungsi utama konsisten; refresh tidak menghilangkan draft tersimpan atau merusak sesi. | ☐ | |
| BB-095 | Perlindungan cache data privat | Buka halaman builder/admin, logout, lalu periksa kembali dengan tombol Back atau cache browser. | Data sensitif tidak tetap tersedia sebagai halaman privat yang dapat dipakai setelah logout. | ☐ | |
| BB-096 | Alur lengkap portofolio admin | Sebagai admin, mulai dari tombol beranda, isi semua langkah, pratinjau, unduh HTML/PDF, publikasikan, logout/login, lalu lanjutkan draft dan periksa dashboard. | Seluruh alur dapat digunakan; draft tetap tersimpan pada akun admin; akun dan portofolionya muncul di ringkasan, daftar, pencarian, serta detail dashboard; login/logout dan aktivitas builder tercatat pada riwayat. | ☐ | |

## Ringkasan eksekusi

| Metrik | Catatan |
|---|---|
| Lingkungan / URL | |
| Build / commit | |
| Browser dan versi | |
| Tanggal dan tester | |
| Total lulus / gagal / blocked | |
| Defect yang dibuat (ID/tautan) | |
