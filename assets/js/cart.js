let cart = JSON.parse(localStorage.getItem('zouln_cart')) || []; 

function addToCart() {
    const size = document.getElementById('productSize').value;
    const qty = parseInt(document.getElementById('productQty').value);
    
    cart.push({
        title: 'Silk Blouse',
        price: 850,
        size: size,
        qty: qty,
        image: 'https://images.unsplash.com/photo-1550639525-c97d455acf70?q=80&w=400&auto=format&fit=crop'
    });
    
    localStorage.setItem('zouln_cart', JSON.stringify(cart));
    window.location.href = 'cart.html';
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
        summaryBox.style.display = 'none';
        return;
    }

    summaryBox.style.display = 'block';
    cart.forEach((item, index) => {
        currentTotal += (item.price * item.qty);
        container.innerHTML += `
            <div class="cart-item" style="display: flex; gap: 2rem; padding-bottom: 2rem; border-bottom: 1px solid #eee; margin-bottom: 2rem;">
                <img src="${item.image}" style="width: 120px; aspect-ratio: 3/4; object-fit: cover;">
                <div style="flex-grow: 1; display: flex; flex-direction: column; justify-content: center; gap: 0.5rem;">
                    <h3 style="font-family: 'Playfair Display', serif; font-size: 1.2rem; font-weight: 400;">${item.title}</h3>
                    <p style="font-size: 0.85rem; color: #666;">Size: ${item.size} (IT)</p>
                    <p style="font-size: 0.85rem; color: #666;">Qty: ${item.qty}</p>
                </div>
                <div style="display: flex; flex-direction: column; justify-content: center; align-items: flex-end; gap: 1rem; font-weight: 500;">
                    <p>$${(item.price * item.qty).toFixed(2)} USD</p>
                    <a href="#" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.1em; color: #999; text-decoration: underline;" onclick="event.preventDefault(); removeFromCart(${index})">Remove</a>
                </div>
            </div>`;
    });
    totalText.textContent = '$' + currentTotal.toFixed(2) + ' USD';
}

document.addEventListener('DOMContentLoaded', renderCart);