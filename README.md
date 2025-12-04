Penjelasan Aplikasi Manajemen Gudang (PHP MVVM)

Aplikasi ini dirancang menggunakan arsitektur MVVM (Model-View-ViewModel) murni dalam PHP Native untuk memisahkan logika bisnis, data, dan presentasi.

1. Fitur Utama (CRUD Lengkap)

Program ini menyediakan fungsi dasar manajemen data (CRUD) untuk empat entitas utama yang saling berhubungan:

Entitas

Tipe Data

Fungsi CRUD

Relasi

Kategori

Master

Create, Read, Update, Delete (CRUD)

None (Primer)

Supplier

Master

Create, Read, Update, Delete (CRUD)

None (Primer)

Produk

Transaksional

Create, Read, Update, Delete (CRUD)

FK ke Kategori & Supplier

Transaksi

Log

Create, Read, Update, Delete (CRUD)

FK ke Produk

2. Struktur Tabel

Program ini memenuhi ketentuan minimal 4 tabel dan 2 relasi Primary Key - Foreign Key (PK-FK).

Tabel

Atribut (Kolom)

PK/FK

Keterangan

categories

id, name, description

id (PK)

Kategori Produk (misal: Elektronik, Furniture)

suppliers

id, company_name, contact_email

id (PK)

Data Pemasok

products

id, name, price, stock, category_id, supplier_id

id (PK), category_id (FK), supplier_id (FK)

Item utama dalam gudang. Memiliki 2 relasi.

transactions

id, product_id, quantity, transaction_date

id (PK), product_id (FK)

Log keluar/masuk barang (hanya log keluar di implementasi ini).

Relasi Kunci:

products.category_id merujuk ke categories.id.

products.supplier_id merujuk ke suppliers.id.

transactions.product_id merujuk ke products.id.

3. Desain Arsitektur (MVVM)

Arsitektur MVVM memisahkan tanggung jawab kode secara ketat: 

A. Model (models/)

Bertanggung jawab penuh atas data dan interaksi database (CRUD).

Kelas BaseModel menyediakan fungsi CRUD dasar (getAll, getById, delete).

Kelas spesifik (ProductModel, CategoryModel, dll.) menangani logika SQL yang unik, seperti getAllWithRelations() untuk melakukan JOIN dan menampilkan data relasi.

Tidak memiliki pengetahuan tentang View atau bagaimana data akan ditampilkan.

B. ViewModel (viewmodels/)

Jembatan antara Model dan View. Ini adalah logika bisnis.

Kelas BaseViewModel menyediakan fungsi utilitas seperti view() (untuk memuat View) dan redirect().

Kelas spesifik (ProductViewModel, CategoryViewModel, dll.) bertugas:

Menerima input pengguna (dari $_POST atau $_GET).

Memanggil Model untuk memanipulasi data (store, delete).

Mengambil data yang diperlukan, termasuk data dropdown (relasi), dan memprosesnya.

Memilih View mana yang harus ditampilkan (index(), create(), edit()) dan mengirimkan data hasil olahan ke View.

C. View (views/)

Bertanggung jawab atas presentasi HTML kepada pengguna.

Hanya menampilkan data yang diterima dari ViewModel (melalui fungsi extract($data)).

Tidak ada logika bisnis atau interaksi database. Semua form submit diarahkan ke Action dalam ViewModel (misalnya index.php?page=products&action=store).

4. Alur Program (Routing dan Dispatching)

Alur eksekusi aplikasi berpusat pada file index.php (sebagai Front Controller).

A. Routing

Input URL: Pengguna mengakses URL seperti index.php?page=products&action=edit&id=5.

Ambil Parameter: index.php mengambil parameter:

$page = products (Menentukan ViewModel yang digunakan).

$action = edit (Menentukan metode yang dipanggil di ViewModel).

$id = 5 (Parameter untuk metode).

Controller Switch: Kode switch ($page) menentukan ViewModel mana yang akan dimuat (ProductViewModel) dan membuat instansinya ($vm = new ProductViewModel();).

B. Dispatching

Kode if/elseif di bagian bawah index.php memanggil metode yang sesuai dalam instance ViewModel ($vm).

Berdasarkan contoh URL di atas, yang akan dieksekusi adalah $vm->edit($id);.

Di dalam ViewModel: Metode edit($id) memanggil ProductModel untuk mengambil data produk dengan ID 5, lalu memuat views/products/form.php, mengirimkan data produk tersebut.

C. Data Binding di View

View (views/products/form.php) menerima variabel data (misalnya $data).

Data Binding Sederhana PHP terjadi: <input type="text" name="name" value="<?= $data['name'] ?? '' ?>" required>

Nilai lama diisi secara otomatis untuk fungsi Edit, memastikan View selalu menampilkan data yang relevan yang disiapkan oleh ViewModel.
