<?php
include 'koneksi.php';

// Menerima data JSON dari JavaScript
$data = json_decode(file_get_contents("php://input"), true);

if ($data) {
    $nama   = mysqli_real_escape_string($conn, $data['nama']);
    $alamat = mysqli_real_escape_string($conn, $data['alamat']);
    $kurir  = mysqli_real_escape_string($conn, $data['kurir']);
    $ongkir = intval($data['ongkir']);
    $metode = mysqli_real_escape_string($conn, $data['metode']);
    $tenor  = intval($data['tenor']);
    $sub    = intval($data['subtotal']);
    $disc   = intval($data['diskon']);
    $total  = intval($data['total']);
    $items  = $data['items'];

    // 1. Simpan ke tabel pesanan
    $query_pesanan = "INSERT INTO pesanan (nama_penerima, alamat_pengiriman, opsi_pengiriman, ongkos_kirim, metode_pembayaran, tenor_paylater, subtotal, diskon, total_bayar) 
                      VALUES ('$nama', '$alamat', '$kurir', $ongkir, '$metode', $tenor, $sub, $disc, $total)";
    
    if (mysqli_query($conn, $query_pesanan)) {
        $id_pesanan_baru = mysqli_insert_id($conn);

        // 2. Simpan setiap produk ke detail_pesanan
        foreach ($items as $item) {
            $id_prod = intval($item['id']);
            $qty     = intval($item['qty']);
            $harga   = intval($item['price']);
            $sub_item = $qty * $harga;

            mysqli_query($conn, "INSERT INTO detail_pesanan (id_pesanan, id_produk, jumlah, harga_satuan, subtotal_item) 
                                 VALUES ($id_pesanan_baru, $id_prod, $qty, $harga, $sub_item)");
        }

        echo json_encode(["status" => "success", "message" => "Pesanan berhasil disimpan!"]);
    } else {
        echo json_encode(["status" => "error", "message" => mysqli_error($conn)]);
    }
}
?>