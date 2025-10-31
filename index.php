<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Warung Es Teh - Pemesanan</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <header>
        <img src="images/logo.png" alt="Logo Warung Es Teh">
        <h1>Warung Es Teh - Pemesanan</h1>
    </header>
    <main>
        <form id="order-form" action="process_order.php" method="POST">
            <label for="name">Nama:</label>
            <input type="text" id="name" name="name" required><br>

            <label for="phone">Nomor HP:</label>
            <input type="text" id="phone" name="phone" required><br>

            <label for="postal-code">Kode Pos:</label>
            <input type="text" id="postal-code" name="postal-code" required><br>

            <label for="quantity">Jumlah Pesanan:</label>
            <input type="number" id="quantity" name="quantity" min="1" required><br>

            <label for="menu">Menu Minuman:</label>
            <select id="menu" name="menu" required>
                <option value="3000">Es Teh Manis - Rp3000</option>
                <option value="2000">Es Teh Tawar - Rp2000</option>
                <option value="5000">Es Lemon Tea - Rp5000</option>
                <option value="4000">Es Teh Jumbo - Rp4000</option>
                <option value="10000">Es Kelapa Muda - Rp10000</option>
            </select><br>

            <button type="button" onclick="calculateTotal()">Hitung</button>
            <button type="submit">Pesan</button>

            <div id="total-display"></div>
        </form>
    </main>
    <script src="js/script.js"></script>
</body>
</html>
