function calculateTotal() {
    const quantity = document.getElementById('quantity').value;
    const price = document.getElementById('menu').value;
    const total = quantity * price;
    document.getElementById('total-display').innerText = "Total Tagihan: Rp" + total;
}
