// validasi.js - Hitung otomatis dan validasi form transaksi

function rupiah(angka) {
    return angka.toLocaleString("id-ID");
}

function hitung() {
    var total = 0;
    var baris = document.querySelectorAll(".baris-item");

    for (var i = 0; i < baris.length; i++) {
        var pilihan = baris[i].querySelector("select");
        var harga = Number(pilihan.options[pilihan.selectedIndex].getAttribute("data-harga")) || 0;
        var jumlah = Number(baris[i].querySelector("input").value) || 0;
        var subtotal = harga * jumlah;

        baris[i].querySelector(".harga").textContent = rupiah(harga);
        baris[i].querySelector(".sub").textContent = rupiah(subtotal);

        total = total + subtotal;
    }

    document.getElementById("total").textContent = rupiah(total);
}

function tambahBaris() {
    var tabel = document.getElementById("tabel-item");
    var baru = tabel.querySelector(".baris-item").cloneNode(true);

    baru.querySelector("select").selectedIndex = 0;
    baru.querySelector("input").value = 1;

    tabel.tBodies[0].appendChild(baru);
    hitung();
}

function hapusBaris(tombol) {
    var baris = document.querySelectorAll(".baris-item");

    if (baris.length <= 1) {
        alert("Minimal harus ada satu item.");
        return;
    }

    tombol.closest("tr").remove();
    hitung();
}

function validasiTransaksi(form) {
    var pesan = [];

    if (form.nama_pelanggan.value.trim() === "") {
        pesan.push("Nama pelanggan wajib diisi.");
    }

    var baris = document.querySelectorAll(".baris-item");
    var terpakai = {};

    for (var i = 0; i < baris.length; i++) {
        var jadwal = baris[i].querySelector("select").value;
        var jumlah = Number(baris[i].querySelector("input").value);
        var no = "Item " + (i + 1) + ": ";

        if (jadwal === "") {
            pesan.push(no + "jadwal wajib dipilih.");
        } else if (terpakai[jadwal]) {
            pesan.push(no + "jadwal sudah dipilih di item lain.");
        } else {
            terpakai[jadwal] = true;
        }

        if (!(jumlah >= 1 && jumlah <= 10)) {
            pesan.push(no + "jumlah tiket harus 1 sampai 10.");
        }
    }

    if (pesan.length > 0) {
        alert(pesan.join("\n"));
        return false;
    }
    return true;
}