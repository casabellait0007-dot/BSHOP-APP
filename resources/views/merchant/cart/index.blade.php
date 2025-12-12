@extends('home.main')

@section('title', 'Shopping Cart - BShop')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">Shopping Cart</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            @if($cart->items->count() > 0)
                <div class="card">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Cart Items ({{ $cart->total_items }})</h5>
                    </div>
                    <div class="card-body p-0">
                        @foreach($cart->items as $item)
                            <div class="cart-item border-bottom p-3">
                                <div class="row align-items-center">
                                    <div class="col-md-2">
                                        @if($item->product->images->count() > 0)
                                            <img src="{{ asset('storage/' . $item->product->images->first()->image_url) }}" 
                                                 alt="{{ $item->product->name }}" 
                                                 class="img-fluid rounded">
                                        @else
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                                                 style="width: 80px; height: 80px;">
                                                <i class="fas fa-image text-muted"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="col-md-4">
                                        <h6 class="mb-1">{{ $item->product->name }}</h6>
                                        <p class="text-muted small mb-0">Code: {{ $item->product->product_code }}</p>
                                        <p class="text-success mb-0">${{ number_format($item->price, 2) }} each</p>
                                        @if($item->attributes)
                                            @foreach($item->attributes as $key => $value)
                                                <small class="text-muted">{{ $key }}: {{ $value }}</small><br>
                                            @endforeach
                                        @endif
                                    </div>
                                    <div class="col-md-2">
                                        <div class="quantity-selector">
                                            <button class="btn btn-outline-secondary btn-sm quantity-btn" 
                                                    data-product-id="{{ $item->product->id }}" 
                                                    data-action="decrease">-</button>
                                            <span class="mx-2 quantity-display" id="quantity-{{ $item->product->id }}">
                                                {{ $item->quantity }}
                                            </span>
                                            <button class="btn btn-outline-secondary btn-sm quantity-btn" 
                                                    data-product-id="{{ $item->product->id }}" 
                                                    data-action="increase">+</button>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="text-end">
                                            <h6 class="subtotal mb-1" id="subtotal-{{ $item->product->id }}">
                                                ${{ number_format($item->subtotal, 2) }}
                                            </h6>
                                            <!-- Percentage Change Badge -->
                                            <div id="percentage-{{ $item->product->id }}" class="percentage-badge" style="display: none;">
                                                <span class="badge"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="text-end">
                                            <button class="btn btn-outline-danger btn-sm remove-item" 
                                                    data-product-id="{{ $item->product->id }}">
                                                <i class="fas fa-trash"></i>    
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="card text-center py-5">
                    <div class="card-body">
                        <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                        <h4>Your cart is empty</h4>
                        <p class="text-muted">Start shopping to add items to your cart</p>
                        <a href="{{ route('shop.index') }}" class="btn btn-primary">Continue Shopping</a>
                    </div>
                </div>
            @endif
        </div>

        @if($cart->items->count() > 0)
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Order Summary</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <span>Subtotal:</span>
                        <span id="cart-total">${{ number_format($cart->total, 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span>Shipping:</span>
                        <span>Calculated at checkout</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span>Tax:</span>
                        <span>Calculated at checkout</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-4">
                        <strong>Total:</strong>
                        <strong id="cart-grand-total">${{ number_format($cart->total, 2) }}</strong>
                    </div>
                    
                    <!-- Cart Total Percentage Change -->
                    <div id="cart-percentage-change" class="alert mb-3" style="display: none;">
                        <small class="d-flex justify-content-between">
                            <span>Cart total change:</span>
                            <strong id="cart-percentage-text"></strong>
                        </small>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <a href="#" class="btn btn-primary btn-lg">Proceed to Checkout</a>
                        <a href="{{ route('shop.index') }}" class="btn btn-outline-secondary">Continue Shopping</a>
                        <button class="btn btn-outline-danger" id="clear-cart-btn">Clear Cart</button>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@push('styles')
<style>
.quantity-selector {
    display: flex;
    align-items: center;
    justify-content: center;
}

.quantity-btn {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
}

.quantity-display {
    font-weight: bold;
    min-width: 30px;
    text-align: center;
}

.percentage-badge .badge {
    font-size: 0.7em;
    padding: 0.25em 0.5em;
}

.percentage-badge .badge.bg-success {
    background-color: #28a745 !important;
}

.percentage-badge .badge.bg-danger {
    background-color: #dc3545 !important;
}

.percentage-badge .badge.bg-info {
    background-color: #17a2b8 !important;
}

.cart-item {
    transition: all 0.3s ease;
}

.cart-item.updated {
    background-color: rgba(40, 167, 69, 0.1);
}

.cart-item.removed {
    background-color: rgba(220, 53, 69, 0.1);
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    let oldCartTotal = {{ $cart->total }};

    // Quantity update
    document.querySelectorAll('.quantity-btn').forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.getAttribute('data-product-id');
            const action = this.getAttribute('data-action');
            const quantityDisplay = document.getElementById(`quantity-${productId}`);
            let currentQuantity = parseInt(quantityDisplay.textContent);

            if (action === 'increase') {
                currentQuantity++;
            } else if (action === 'decrease' && currentQuantity > 1) {
                currentQuantity--;
            }

            updateCartItem(productId, currentQuantity);
        });
    });

    // Remove item
    document.querySelectorAll('.remove-item').forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.getAttribute('data-product-id');
            removeCartItem(productId);
        });
    });

    // Clear cart
    document.getElementById('clear-cart-btn')?.addEventListener('click', function() {
        if (confirm('Are you sure you want to clear your cart?')) {
            clearCart();
        }
    });

    function updateCartItem(productId, quantity) {
        const cartItem = document.querySelector(`[data-product-id="${productId}"]`).closest('.cart-item');
        
        fetch(`/cart/update/${productId}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ quantity: quantity })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update quantity display
                document.getElementById(`quantity-${productId}`).textContent = quantity;
                
                // Update subtotal
                document.getElementById(`subtotal-${productId}`).textContent = 
                    `$${data.item_subtotal.toFixed(2)}`;
                
                // Show percentage change for item
                showItemPercentageChange(productId, data.percentage_change);
                
                // Update cart totals
                updateCartTotals(data.cart.total, oldCartTotal);
                oldCartTotal = data.cart.total;
                
                // Visual feedback
                cartItem.classList.add('updated');
                setTimeout(() => cartItem.classList.remove('updated'), 1000);
                
                updateCartHeader(data.cart.total_items);
            } else {
                alert(data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error updating cart');
        });
    }

    function showItemPercentageChange(productId, percentage) {
        const percentageBadge = document.getElementById(`percentage-${productId}`);
        const badgeElement = percentageBadge.querySelector('.badge');
        
        if (percentage === 0) {
            percentageBadge.style.display = 'none';
            return;
        }
        
        let badgeClass = 'bg-info';
        let symbol = '';
        
        if (percentage > 0) {
            badgeClass = 'bg-success';
            symbol = '+';
        } else if (percentage < 0) {
            badgeClass = 'bg-danger';
        }
        
        badgeElement.className = `badge ${badgeClass}`;
        badgeElement.textContent = `${symbol}${percentage}%`;
        percentageBadge.style.display = 'block';
        
        // Hide after 3 seconds
        setTimeout(() => {
            percentageBadge.style.display = 'none';
        }, 3000);
    }

    function updateCartTotals(newTotal, oldTotal) {
        // Update cart total displays
        document.getElementById('cart-total').textContent = `$${newTotal.toFixed(2)}`;
        document.getElementById('cart-grand-total').textContent = `$${newTotal.toFixed(2)}`;
        
        // Calculate and show cart total percentage change
        if (oldTotal > 0) {
            const percentageChange = ((newTotal - oldTotal) / oldTotal) * 100;
            showCartPercentageChange(percentageChange);
        }
    }

    function showCartPercentageChange(percentage) {
        const cartPercentageElement = document.getElementById('cart-percentage-change');
        const cartPercentageText = document.getElementById('cart-percentage-text');
        
        if (percentage === 0) {
            cartPercentageElement.style.display = 'none';
            return;
        }
        
        let alertClass = 'alert-info';
        let symbol = '';
        
        if (percentage > 0) {
            alertClass = 'alert-success';
            symbol = '+';
        } else if (percentage < 0) {
            alertClass = 'alert-danger';
        }
        
        cartPercentageElement.className = `alert ${alertClass}`;
        cartPercentageText.textContent = `${symbol}${percentage.toFixed(2)}%`;
        cartPercentageElement.style.display = 'block';
        
        // Hide after 5 seconds
        setTimeout(() => {
            cartPercentageElement.style.display = 'none';
        }, 5000);
    }

    function removeCartItem(productId) {
        if (confirm('Are you sure you want to remove this item from your cart?')) {
            const cartItem = document.querySelector(`[data-product-id="${productId}"]`).closest('.cart-item');
            
            fetch(`/cart/remove/${productId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Visual feedback before removal
                    cartItem.classList.add('removed');
                    
                    setTimeout(() => {
                        cartItem.remove();
                        
                        // Update cart totals
                        updateCartTotals(data.cart.total, oldCartTotal);
                        oldCartTotal = data.cart.total;
                        
                        updateCartHeader(data.cart.total_items);

                        if (data.cart.total_items === 0) {
                            location.reload();
                        }
                    }, 500);
                    
                } else {
                    alert(data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error removing item from cart');
            });
        }
    }

    function clearCart() {
        fetch('/cart/clear', {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert(data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error clearing cart');
        });
    }

    function updateCartHeader(totalItems) {
        // Update cart icon in header
        const cartBadge = document.querySelector('.cart-badge');
        if (cartBadge) {
            cartBadge.textContent = totalItems;
            cartBadge.style.display = totalItems > 0 ? 'inline-block' : 'none';
        }
    }
});
</script>
@endpush