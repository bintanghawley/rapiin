function toggleJumlah(id) {
    const checkbox = document.getElementById('layanan' + id);
    const jumlah = document.getElementById('jumlah' + id);
    jumlah.disabled = !checkbox.checked;
    hitungTotal();
}

function hitungTotal() {
    let total = 0;
    const checkboxes = document.querySelectorAll('input[type="checkbox"][name="layanan[]"]');
    checkboxes.forEach(checkbox => {
        const id = checkbox.value;
        const harga = parseInt(checkbox.dataset.harga);
        const jumlahInput = document.getElementById('jumlah' + id);
        const jumlah = checkbox.checked ? parseInt(jumlahInput.value) || 0 : 0;
        if (checkbox.checked && jumlah > 0) {
            total += harga * jumlah;
        }
    });

    const formatter = new Intl.NumberFormat('id-ID');
    document.getElementById('total-harga').textContent = `Total: Rp ${formatter.format(total)}`;
}

window.addEventListener('DOMContentLoaded', hitungTotal);