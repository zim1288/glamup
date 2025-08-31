// Simple cart using localStorage
const cart = JSON.parse(localStorage.getItem('cart') || '[]');

function renderCart() {
  const list = document.getElementById('cart-list');
  if (!list) return;
  list.innerHTML = '';
  cart.forEach((item, index) => {
    const li = document.createElement('li');
    li.textContent = item;
    list.appendChild(li);
  });
}

window.addToCart = function (name) {
  cart.push(name);
  localStorage.setItem('cart', JSON.stringify(cart));
  renderCart();
  alert(name + ' added to cart');
};

document.addEventListener('DOMContentLoaded', renderCart);
