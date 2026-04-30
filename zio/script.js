document.addEventListener("DOMContentLoaded", function () {
    const form = document.querySelector(".galaxy-form");
    if (form) {
        form.addEventListener("submit", function (event) {
            event.preventDefault();
            const nama = document.getElementById("nama").value.trim();
            const email = document.getElementById("email").value.trim();
            const tanggal = document.getElementById("tgl").value;
            // Validasi nama
            if (nama.length < 3) {
                alert("Nama minimal 3 huruf");
                return;
            }
            // Validasi email
            if (!email.includes("@")) {
                alert("Email tidak valid");
                return;
            }
            // Validasi tanggal
            if (tanggal === "") {
                alert("Tanggal lahir harus diisi");
                return;
            }
            // Konfirmasi sebelum kirim
            const yakin = confirm("Apakah Anda yakin ingin mengirimkan pesan?");

            if (!yakin) {
                alert("Pengiriman pesan dibatalkan");
                return;
            }
            // Jika semua valid
            alert("Pesan berhasil dikirim 🚀");

            form.reset();
        });

    }
});
