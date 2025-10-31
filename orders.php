<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Warung Es Teh - Daftar Pesanan</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <header>
        <img src="images/logo.png" alt="Logo Warung Es Teh">
        <h1>Warung Es Teh - Daftar Pesanan</h1>
    </header>
    <main>
        <?php
            // Membuat koneksi ke database
            $conn = new mysqli('localhost', 'root', '', 'warung_es_teh');
            
            // Memeriksa koneksi
            if ($conn->connect_error) {
                die("Koneksi gagal: " . $conn->connect_error);
            }

            // Mengambil data dari tabel orders
            $sql = "SELECT name, phone, postal_code, quantity, menu FROM orders";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                // Memulai tabel HTML
                echo "<table border='1' cellspacing='0' cellpadding='10'>";
                echo "<tr>
                        <th>Nama</th>
                        <th>Nomor HP</th>
                        <th>Kode Pos</th>
                        <th>Jumlah Pesanan</th>
                        <th>Menu Minuman</th>
                      </tr>";

                // Mengambil setiap baris data dan menampilkan dalam tabel
                while($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>".$row["name"]."</td>
                            <td>".$row["phone"]."</td>
                            <td>".$row["postal_code"]."</td>
                            <td>".$row["quantity"]."</td>
                            <td>".$row["menu"]."</td>
                          </tr>";
                }
                echo "</table>";
            } else {
                echo "Tidak ada pesanan.";
            }

            // Menutup koneksi database
            $conn->close();
        ?>
        <br>
        <a href="index.php">
            <button type="button" style="padding: 2px 5px; font-size: 17px; width: 80px;">Tambah</button>
        </a>
    </main>
</body>
</html>
