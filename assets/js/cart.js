let cart = JSON.parse(localStorage.getItem('zouln_cart')) || [];

function addToCart(item) {
    cart.push(item);
    localStorage.setItem('zouln_cart', JSON.stringify(cart));
    window.location.href = 'cart.php';
}

function removeFromCart(index) {
    cart.splice(index, 1);
    localStorage.setItem('zouln_cart', JSON.stringify(cart));
    renderCart();
}

function renderCart() {
    const container = document.getElementById('cartItemsContainer');
    const summaryBox = document.getElementById('cartSummary');
    const totalText = document.getElementById('cartTotalPrice');

    if (!container) return;

    container.innerHTML = '';
    let currentTotal = 0;

    if (cart.length === 0) {
        container.innerHTML = '<p class="empty-cart-msg">Your shopping bag is empty.</p>';
        if (summaryBox) summaryBox.style.display = 'none';
        return;
    }

    if (summaryBox) summaryBox.style.display = 'block';

    cart.forEach((item, index) => {
        const itemPrice = Number(item.price) || 0;
        const itemQty = Number(item.qty) || 1;
        const itemTotal = itemPrice * itemQty;
        currentTotal += itemTotal;

        container.innerHTML += `
            <div class="cart-item" style="display: flex; gap: 2rem; padding-bottom: 2rem; border-bottom: 1px solid #eee; margin-bottom: 2rem;">
                <img src="${item.image}" style="width: 120px; aspect-ratio: 3/4; object-fit: cover;" alt="${item.title}">
                <div style="flex-grow: 1; display: flex; flex-direction: column; justify-content: center; gap: 0.5rem;">
                    <h3 style="font-family: 'Playfair Display', serif; font-size: 1.2rem; font-weight: 400;">${item.title}</h3>
                    <p style="font-size: 0.85rem; color: #666;">Size: ${item.size}</p>
                    <p style="font-size: 0.85rem; color: #666;">Qty: ${itemQty}</p>
                </div>
                <div style="display: flex; flex-direction: column; justify-content: center; align-items: flex-end; gap: 1rem; font-weight: 500;">
                    <p>$${itemTotal.toLocaleString()} USD</p>
                    <a href="#" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.1em; color: #999; text-decoration: underline;" onclick="event.preventDefault(); removeFromCart(${index})">Remove</a>
                </div>
            </div>`;
    });

    if (totalText) {
        totalText.textContent = '$' + currentTotal.toLocaleString() + ' USD';
    }
}

document.addEventListener('DOMContentLoaded', renderCart);