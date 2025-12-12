<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add to cart functionality
    document.querySelectorAll('.add-to-cart').forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.getAttribute('data-product-id');
            const productName = this.getAttribute('data-product-name');
            
            addToCart(productId, 1);
        });
    });

    function addToCart(productId, quantity = 1) {
        fetch(`/cart/add/${productId}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                quantity: quantity,
                attributes: {} // You can add attribute selection here
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Show success message
                showToast('Success', 'Product added to cart!', 'success');
                
                // Update cart badge
                updateCartBadge(data.cart_total_items);
            } else {
                showToast('Error', data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('Error', 'Error adding product to cart', 'error');
        });
    }

    function updateCartBadge(totalItems) {
        let cartBadge = document.querySelector('.cart-badge');
        if (!cartBadge) {
            // Create cart badge if it doesn't exist
            const cartLink = document.querySelector('a[href*="cart"]');
            if (cartLink) {
                cartBadge = document.createElement('span');
                cartBadge.className = 'cart-badge badge bg-danger';
                cartBadge.style.cssText = 'font-size: 0.7em; position: absolute; top: -5px; right: -5px;';
                cartLink.style.position = 'relative';
                cartLink.appendChild(cartBadge);
            }
        }
        
        if (cartBadge) {
            cartBadge.textContent = totalItems;
            cartBadge.style.display = totalItems > 0 ? 'inline-block' : 'none';
        }
    }

    function showToast(title, message, type = 'info') {
        // Implement toast notification or use alert for simplicity
        alert(`${title}: ${message}`);
    }

    // Initialize cart badge on page load
    fetch('/cart/summary')
        .then(response => response.json())
        .then(data => {
            updateCartBadge(data.total_items);
        })
        .catch(error => console.error('Error loading cart summary:', error));
});
</script>