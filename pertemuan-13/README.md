# Pertemuan 13 - PWD - 2622500054
- NIM: 2622500054
- Database: db_pwd_2622500054
- Tabel: tbl_kontak_2622500054

## Yang dikerjakan
1. Tambah link Edit dengan id di tiap baris tabel
2. Validasi id pakai FILTER_VALIDATE_INT, id salah = "ID data tidak valid."
3. Ambil 1 data pakai Prepared Statement WHERE id = ?
4. Data ketemu = "Data berhasil ditemukan.", data nggak ada = "Data dengan ID tersebut tidak ditemukan."
5. Prefill form dari data yang ketemu, normalisasi jenis_pesan pakai ucfirst(strtolower()) biar Saran/Kritik/Pertanyaan ke-select
6. Mode edit: form dicegah submit, tombol Kirim disembunyikan, UPDATE belum diterapkan (lanjut P14)

## Hasil Uji
- ?id=1 : form keisi semua, Jenis Pesan ke-select
- ?id=abc : ID data tidak valid.
- ?id=999 : Data dengan ID tersebut tidak ditemukan.