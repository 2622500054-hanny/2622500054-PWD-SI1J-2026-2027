const btnNav = document.getElementById("navToggle");
const menu = document.getElementById("navMenu");
btnNav?.addEventListener("click", () => {
    const buka = menu.classList.toggle("nav-open");
    btnNav.setAttribute("aria-expanded", buka);
    btnNav.setAttribute("aria-label", buka ? "Tutup navigasi" : "Buka navigasi");
});

document.querySelectorAll(".js-contact-form").forEach((form) => {
    const info = form.querySelector("[data-form-feedback]");
    const gagal = (msg) => { if (info) { info.textContent = msg; info.className = "form-feedback-error"; } };
    const resetInfo = () => { if (info) { info.textContent = ""; info.className = "form-feedback"; } };
    form.addEventListener("submit", (e) => {
        e.preventDefault();
        resetInfo();
        const nama = form.nama.value.trim();
        const email = form.email.value.trim();
        const semester = form.semester.value.trim();
        const tanggal = form.tanggal.value;
        const prodi = form.prodi.value;
        const pesan = form.pesan.value.trim();
        if (nama.length < 3 || nama.length > 50) return gagal("Nama lengkap harus diisi 3 sampai 50 karakter.");
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) return gagal("Masukkan alamat email yang valid.");
        if (semester === "" || semester < 1 || semester > 14) return gagal("Semester harus diisi dengan angka 1 sampai 14.");
        if (!tanggal) return gagal("Tanggal kunjungan harus diisi.");
        if (!form.querySelector('[name="jenis_pesan"]:checked')) return gagal("Pilih jenis pesan.");
        if (!form.querySelectorAll('[name="minat[]"]:checked').length) return gagal("Pilih minimal satu topik yang diminati.");
        if (!prodi) return gagal("Pilih program studi.");
        if (!pesan || pesan.length > 300) return gagal("Pesan harus diisi dan maksimal 300 karakter.");
        form.submit();
    });
    form.addEventListener("reset", resetInfo);
    form.addEventListener("input", resetInfo);
});