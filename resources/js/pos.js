const cart = [];

function formatRupiah(value) {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(value);
}

function renderCart() {
    const cartBody = document.getElementById('cartBody');
    const cartTotal = document.getElementById('cartTotal');
    const cartInputs = document.getElementById('cartInputs');

    cartInputs.innerHTML = '';

    if (!cart.length) {
        cartBody.innerHTML = '<tr><td class="px-4 py-6 text-slate-500" colspan="5">Keranjang kosong</td></tr>';
        cartTotal.textContent = 'Rp 0';
        return;
    }

    let total = 0;
    cartBody.innerHTML = '';

    cart.forEach((item, index) => {
        const subtotal = item.quantity * item.price;
        total += subtotal;

        const row = document.createElement('tr');
        row.innerHTML = `
            <td class="px-4 py-3">${item.name}</td>
            <td class="px-4 py-3">
                <input type="number" min="1" value="${item.quantity}" class="w-20 rounded-md border border-slate-300 bg-white px-2 py-1 text-sm" data-index="${index}" />
            </td>
            <td class="px-4 py-3">${item.original_price ? `<div class="text-sm text-rose-600">${formatRupiah(item.price)}</div><div class="text-xs text-slate-400" style="text-decoration:line-through">${formatRupiah(item.original_price)}</div>` : formatRupiah(item.price)}</td>
            <td class="px-4 py-3">${formatRupiah(subtotal)}</td>
            <td class="px-4 py-3">
                <button type="button" class="remove-item rounded-md bg-red-500 px-3 py-1 text-white hover:bg-red-600" data-index="${index}">Hapus</button>
            </td>
        `;
        cartBody.appendChild(row);

        cartInputs.innerHTML += `
            <input type="hidden" name="items[${index}][product_id]" value="${item.id}">
            <input type="hidden" name="items[${index}][quantity]" value="${item.quantity}" data-hidden-index="${index}">
        `;
    });

    cartTotal.textContent = formatRupiah(total);
}

function addToCart(product) {
    const existing = cart.find(item => item.id === product.id);

    if (existing) {
        existing.quantity += 1;
    } else {
        cart.push({
            id: product.id,
            name: product.name,
            price: Number(product.price), // sale price
            original_price: product.original_price ? Number(product.original_price) : null,
            quantity: 1,
        });
    }

    renderCart();
}

function removeFromCart(index) {
    cart.splice(index, 1);
    renderCart();
}

function updateQuantity(index, quantity) {
    if (quantity < 1) {
        removeFromCart(index);
        return;
    }
    cart[index].quantity = quantity;
    renderCart();
}

window.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.add-to-cart').forEach((button) => {
        button.addEventListener('click', () => {
            const product = JSON.parse(button.dataset.product);
            addToCart(product);
        });
    });

    document.getElementById('cartBody').addEventListener('click', (event) => {
        const target = event.target;
        if (target.matches('.remove-item')) {
            const index = Number(target.dataset.index);
            removeFromCart(index);
        }
    });

    document.getElementById('cartBody').addEventListener('change', (event) => {
        const target = event.target;
        if (target.matches('input[type="number"]')) {
            const index = Number(target.dataset.index);
            const quantity = Number(target.value);
            updateQuantity(index, quantity);
        }
    });

    const successModal = document.getElementById('successModal');
    if (successModal) {
        const message = successModal.dataset.message;
        const messageElement = document.getElementById('successModalMessage');
        const closeButton = document.getElementById('closeSuccessModal');

        if (message && messageElement) {
            messageElement.textContent = message;
            successModal.classList.remove('hidden');
        }

        closeButton?.addEventListener('click', () => {
            successModal.classList.add('hidden');
        });

        successModal.addEventListener('click', (event) => {
            if (event.target === successModal) {
                successModal.classList.add('hidden');
            }
        });
    }
});
