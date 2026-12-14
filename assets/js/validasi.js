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