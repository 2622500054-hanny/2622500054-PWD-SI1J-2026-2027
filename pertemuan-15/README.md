# Pertemuan 15 - PWD - 2622500054
- NIM: 2622500054
- Database: db_pwd_2622500054
- Tabel: tbl_kontak_2622500054

## Yang dikerjakan
1. Tambah `aksi` = tambah / update di form, form edit kirim `aksi=update` + `id`
2. Validasi `aksi` dan `id` pakai FILTER_VALIDATE_INT, id salah = "ID data tidak valid."
3. Validasi data pakai `validasiKontak()` dari `fungsi.php` (8 kolom)
4. Cek record ada pakai Prepared Statement WHERE id = ? sebelum UPDATE
5. UPDATE 8 kolom pakai Prepared Statement: nama, email, semester, tanggal, jenis_pesan, minat, prodi, pesan WHERE id = ?
6. Mode edit: tombol jadi "Simpan Perubahan" + link "Batal", setelah sukses balik ke mode tambah + pesan sukses

## Hasil Uji
- ?id=1 : form keisi semua, Jenis Pesan ke-select
- Edit + Simpan Perubahan : muncul "Perubahan berhasil disimpan."
- Data di tabel bawah ikut berubah sesuai editan
- Validasi gagal : muncul list error merah, form tidak ke-reset, data lama tidak berubah
- Tombol Edit (oranye) dan Delete (merah) tampil sejajar di setiap kartu data.
- Styling tombol ditulis di dalam tag <style> pada index.php.