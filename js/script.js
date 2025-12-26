// ===== Validasi Form Kontak =====
const contactForm = document.getElementById("contactForm");
if (contactForm) {
    contactForm.addEventListener("submit", function(e) {
        e.preventDefault();
        alert("Pesan berhasil dikirim!");
        contactForm.reset();
    });
}

// ===== Form Order (Hitung Total & Simpan ke localStorage) =====
const orderForm = document.getElementById("orderForm");
if (orderForm) {
    orderForm.addEventListener("submit", function(e) {
        e.preventDefault();

        let total = 0;
        const selectedItems = [];

        // ambil semua menu yang dicentang
        orderForm.querySelectorAll('input[type="checkbox"]:checked').forEach(item => {
            const price = parseInt(item.dataset.price); // harga dari atribut data-price
            const qtyInput = orderForm.querySelector(`input[name="qty_${item.value.replace(/\s+/g, '_')}"]`);
            const qty = parseInt(qtyInput.value) || 0;

            total += price * qty;
            selectedItems.push({
                name: item.value,
                qty: qty,
                subtotal: price * qty
            });
        });

        // kalau belum milih menu, kasih alert
        if (selectedItems.length === 0) {
            alert("Pilih minimal satu menu dulu ya!");
            return;
        }

        // simpan data ke localStorage (buat dibaca di payment.html)
        localStorage.setItem('orderItems', JSON.stringify(selectedItems));
        localStorage.setItem('orderTotal', total);

        // pindah ke halaman payment
        window.location.href = 'payment.html';
    });
}

// ===== Halaman Payment (Tampilkan Total Bayar) =====
if (window.location.pathname.includes("payment.html")) {
    document.addEventListener("DOMContentLoaded", function() {
        const total = localStorage.getItem('orderTotal');
        const totalElement = document.getElementById('totalBayar');

        if (total && totalElement) {
            totalElement.textContent = "Total Pembayaran: Rp" + parseInt(total).toLocaleString('id-ID');
        }

        const paymentForm = document.getElementById('paymentForm');
        if (paymentForm) {
            paymentForm.addEventListener('submit', function(e) {
                e.preventDefault();
                alert("Terima kasih! Pembayaran berhasil diproses.");
                localStorage.clear();
                window.location.href = 'index.html';
            });
        }
    });
}

function hitungTotal() {
    const harga = parseInt(document.getElementById("item").value);
    const jumlah = parseInt(document.getElementById("quantity").value);

    if (isNaN(harga) || isNaN(jumlah) || harga === 0) {
        document.getElementById("totalBayar").textContent = "Pilih menu dan masukkan jumlah yang valid!";
        return;
    }

    const total = harga * jumlah;
    document.getElementById("totalBayar").textContent = `Total Pembayaran: Rp${total.toLocaleString("id-ID")}`;
}
