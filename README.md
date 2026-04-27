# Nama : Adine Vivia
# NIM  : 242410101083
# Kelas: PWEB A

* Web yang saya buat adalah aplikasi web tentang katalog digital yang menyajikan daftar kue basah atau jajanan pasar dari toko #Dapur Kue Basah Vi'sYum.

## Login
<img width="1920" height="1080" alt="Screenshot (850)" src="https://github.com/user-attachments/assets/a47ff399-8b57-4d0b-9d74-db4d47df59f8" />
* Ini adalah screenshoot halaman login dari Vi'sYum. Dimana kode program untuk halaman ini ada di file login.blade.php dan menggunakan 'name="username"' untuk menangkap nama pengguna

## Dashboard
<img width="1920" height="1080" alt="image" src="https://github.com/user-attachments/assets/d134dc6b-5493-4339-963d-9b3dea678e0e" />
* ini adalah screenshoot halaman dashboard atau beranda. Dimana kode programnya ada di file jajan-card.blade.php. Didalam file ini salah satunya ada '<x-jajan-card/>' untuk memanggil komponen ui. sesuai dari ketentuan UTS ada x-component. Selain itu ada button yg dapat mengarahkan ke halaman daftar kue atau profil

## Daftar Kue
<img width="1920" height="1080" alt="image" src="https://github.com/user-attachments/assets/75628d5d-c13e-4aff-8622-7ecdf3f23f06" />
* Ini adalah halaman daftar kue, dimana ditunjukkan daftar-daftar produk yang ada di website. Kode program yang berhubungan dengan halaman ini ada di PageController.php. Ada $daftarKue untuk menyimpan daftar atau data produk di web

## Profil
<img width="1920" height="1080" alt="image" src="https://github.com/user-attachments/assets/723e6a7b-3717-4f2b-b81b-69daeb3cefba" />
* Ini adalah tampilan halaman profil yang kode programnya ada di profile.blade.app. Salah satu fungsi 'request('username')' dapat memastikan identitas pengguna tetap terhubung antar halaman
