// Cart functionality
document.addEventListener('DOMContentLoaded', function() {
    // Update cart count
    updateCartCount();
    
    // Add to cart buttons
    const addToCartButtons = document.querySelectorAll('.btn-add-cart');
    addToCartButtons.forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.getAttribute('data-id');
            const quantity = document.getElementById('quantity') ? 
                           document.getElementById('quantity').value : 1;
            
            addToCart(productId, quantity);
        });
    });
    
    // Checkout button
    const checkoutButton = document.querySelector('.btn-checkout');
    if (checkoutButton) {
        checkoutButton.addEventListener('click', function() {
            alert('Checkout functionality will be implemented. For now, please contact us to complete your order.');
        });
    }
});

function addToCart(productId, quantity = 1) {
    // Create form and submit
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = 'cart.php';
    
    const productInput = document.createElement('input');
    productInput.type = 'hidden';
    productInput.name = 'product_id';
    productInput.value = productId;
    
    const quantityInput = document.createElement('input');
    quantityInput.type = 'hidden';
    quantityInput.name = 'quantity';
    quantityInput.value = quantity;
    
    const actionInput = document.createElement('input');
    actionInput.type = 'hidden';
    actionInput.name = 'add_to_cart';
    actionInput.value = '1';
    
    form.appendChild(productInput);
    form.appendChild(quantityInput);
    form.appendChild(actionInput);
    
    document.body.appendChild(form);
    form.submit();
}

function updateCartCount() {
    // This would typically fetch from session/cookie
    // For now, we'll set it to 0 if cart is empty
    const cartCount = document.querySelector('.cart-count');
    if (cartCount) {
        // In a real implementation, you'd fetch this from the server
        // For now, we'll keep it at 0 or update via PHP session
    }
}

