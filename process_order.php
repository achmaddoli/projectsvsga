<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $postal_code = $_POST['postal-code'];
    $quantity = $_POST['quantity'];
    $menu = $_POST['menu'];

    // Buat koneksi ke database
    $conn = new mysqli('localhost', 'root', '', 'warung_es_teh');

    // Periksa koneksi
    if ($conn->connect_error) {
        die("Koneksi gagal: " . $conn->connect_error);
    }

    // Simpan data pesanan
    $stmt = $conn->prepare("INSERT INTO orders (name, phone, postal_code, quantity, menu) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssis", $name, $phone, $postal_code, $quantity, $menu);

    if ($stmt->execute()) {
        echo "Pesanan berhasil disimpan! <a href='orders.php'>
        Lihat Daftar Pesanan</a>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
