const formatRupiah = (amount) => 'Rp ' + new Intl.NumberFormat('id-ID').format(amount);

document.querySelectorAll('.package-option input').forEach((input) => input.addEventListener('change', () => {
    const option = input.closest('.package-option');
    const total = Number(input.dataset.grossPrice);
    const price = Math.round(total / 1.11);
    const tax = total - price;
    document.getElementById('summary-package').textContent = option.querySelector('.package-name').textContent;
    document.getElementById('summary-price').textContent = formatRupiah(price);
    document.getElementById('summary-tax').textContent = formatRupiah(tax);
    document.getElementById('summary-total').textContent = formatRupiah(total);
}));
