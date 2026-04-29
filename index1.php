<?php
$produk = [
    ["nama"=>"baju kaos pria","harga"=>150000,"gambar"=>"bajukaospria.jpg"],
    ["nama"=>"sepatu pria","harga"=>250000,"gambar"=>"sepatupria.jpg"],
    ["nama"=>"topi","harga"=>50000,"gambar"=>"topi.jpg"],
    ["nama"=>"jam","harga"=>130000,"gambar"=>"jam.jpg"],
    ["nama"=>"tas","harga"=>170000,"gambar"=>"tas.jpg"]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Red Black official</title>

<style>
body {
    font-family: Arial;
    margin: 0;
    background: #8B0000;
    color: black;
    display: flex;
    flex-direction: column;
    align-items: center;
}
}
}
h1 {
    text-align: center;
    color: white;
    padding: 20px;
    margin: 0;

}

.container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
}

.card {
    background: #eee;
    width: 200px;
    margin: 10px;
    padding: 15px;
    border-radius: 15px;
    text-align: center;
}

.card img {
    width: 100%;
    height: 120px;
    object-fit: cover;
    border-radius: 10px;
}

button {
    padding: 5px 10px;
    border: none;
    border-radius: 5px;
    background: #8B0000;
    color: white;
    cursor: pointer;
}

.keranjang {
    background: #eee;
    width: 70%;
    margin: 30px auto;
    padding: 20px;
    border-radius: 15px;
    text-align:center;
}

input {
    padding: 8px;
    margin-top: 10px;
    width: 200px;
}

/* STRUK disembunyikan */
#struk {
    display: none;
}

/* PRINT ONLY */
@media print {

    @page {
        size: auto;
        margin: 30;
    }

    body * {
        visibility: hidden;
    }

    #struk, #struk * {
        visibility: visible;
    }

    #struk {
        display: block;
        position: absolute;
        left: 0;
        top: 0;
        width: 280px;
        margin: auto;
        font-size: 12px;
        line-height: 1.4;
        font-family: monospace;
        page-break-after: avoid;
    }
}
</style>
</head>

<body>

<h1>Red Black official</h1>

<div class="container">
<?php foreach($produk as $i => $p): ?>
<div class="card">
    <img src="<?= $p['gambar'] ?>">
    <h4><?= $p['nama'] ?></h4>
    <p>Rp <?= number_format($p['harga'],0,',','.') ?></p>

    <button onclick="kurang(<?= $i ?>)">-</button>
    <span id="qty<?= $i ?>">0</span>
    <button onclick="tambah(<?= $i ?>)">+</button>
</div>
<?php endforeach; ?>
</div>

<div class="keranjang">
    <h2>🛒 Keranjang</h2>
    <h3 id="total">Total: Rp 0</h3>

    <input type="number" id="bayar" placeholder="Uang Bayar">

    <br><br>
    <button onclick="checkout()">Checkout & Cetak Struk</button>
</div>

<!-- STRUK -->
<div id="struk">
<pre id="isiStruk"></pre>
</div>

<script>
let produk = <?php echo json_encode($produk); ?>;
let qty = new Array(produk.length).fill(0);

function rupiah(x){
    return x.toLocaleString('id-ID');
}

function tambah(i){
    qty[i]++;
    update();
}

function kurang(i){
    if(qty[i]>0) qty[i]--;
    update();
}

function update(){
    let total = 0;

    for(let i=0;i<produk.length;i++){
        document.getElementById("qty"+i).innerText = qty[i];
        total += qty[i]*produk[i].harga;
    }

    document.getElementById("total").innerText =
        "Total : Rp " + rupiah(total);
}

function checkout(){
    let total = 0;
    let isi = "";

    let no = "TRX" + Date.now();

    let now = new Date();
    let tanggal = now.getDate().toString().padStart(2,'0') + "-" +
                  (now.getMonth()+1).toString().padStart(2,'0') + "-" +
                  now.getFullYear() + " " +
                  now.toLocaleTimeString('id-ID');

    for(let i=0;i<produk.length;i++){
        if(qty[i]>0){
            let sub = qty[i]*produk[i].harga;
            total += sub;

            isi += produk[i].nama + "\n";
            isi += qty[i] + " x " + rupiah(produk[i].harga) + "\n";
            isi += rupiah(sub) + "\n\n";
        }
    }

    let bayar = parseInt(document.getElementById("bayar").value) || 0;
    let kembali = bayar - total;

    let struk =
`TOKO YUSUF
Teluk Dalam - Nias Selatan
=========================
No : ${no}
Kasir : yusuf
Tanggal : ${tanggal}
=========================
${isi}=========================
Total : ${rupiah(total)}
Diskon : 0%
PPN : 0%
Grand : ${rupiah(total)}
Bayar : ${rupiah(bayar)}
Kembali : ${rupiah(kembali)}
=========================
Terima Kasih 🙏`;

    document.getElementById("isiStruk").innerText = struk;

    window.print();
}

// reset setelah print
window.onafterprint = function(){
    location.reload();
}
</script>

</body>
</html>