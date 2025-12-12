<footer class="bg-dark text-light pt-5">
    <div class="container">
        <div class="row g-4">
            <!-- Company Info -->
            <div class="col-lg-4 col-md-6">
                <div class="footer-brand mb-3">
                    <h4 class="text-primary"><i class="fas fa-shopping-bag me-2"></i>BShop</h4>
                </div>
                <p class="mb-3">Your trusted online shopping destination. We offer the best products at competitive prices with excellent customer service.</p>
                <div class="social-links">
                    <a href="#" class="text-light me-3"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="text-light me-3"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="text-light me-3"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="text-light"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6">
                <h5 class="mb-3">Quick Links</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="{{ url('/') }}" class="text-light text-decoration-none">Home</a></li>
                    <li class="mb-2"><a href="{{ route('shop.index') }}" class="text-light text-decoration-none">Shop</a></li>
                    <li class="mb-2"><a href="#" class="text-light text-decoration-none">About Us</a></li>
                    <li class="mb-2"><a href="#" class="text-light text-decoration-none">Contact</a></li>
                    <li class="mb-2"><a href="#" class="text-light text-decoration-none">FAQ</a></li>
                </ul>
            </div>

            <!-- Customer Service -->
            <div class="col-lg-2 col-md-6">
                <h5 class="mb-3">Customer Service</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="#" class="text-light text-decoration-none">Shipping Info</a></li>
                    <li class="mb-2"><a href="#" class="text-light text-decoration-none">Returns</a></li>
                    <li class="mb-2"><a href="#" class="text-light text-decoration-none">Size Guide</a></li>
                    <li class="mb-2"><a href="#" class="text-light text-decoration-none">Privacy Policy</a></li>
                    <li class="mb-2"><a href="#" class="text-light text-decoration-none">Terms & Conditions</a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div class="col-lg-4 col-md-6">
                <h5 class="mb-3">Contact Us</h5>
                <div class="contact-info">
                    <p class="mb-2"><i class="fas fa-map-marker-alt me-2"></i>No-22, Pyay Road, 9 Mile, Yangon</p>
                    <p class="mb-2"><i class="fas fa-phone me-2"></i>09 43115965, 01-664363, 660769</p>
                    <p class="mb-2"><i class="fas fa-envelope me-2"></i>info@bshop.com</p>
                </div>
                
                <!-- Newsletter -->
                <div class="newsletter mt-4">
                    <h6 class="mb-2">Newsletter</h6>
                    <form class="d-flex">
                        <input type="email" class="form-control form-control-sm me-2" placeholder="Your email">
                        <button class="btn btn-primary btn-sm" type="submit">Subscribe</button>
                    </form>
                </div>
            </div>
        </div>

        <hr class="my-4">

        <!-- Bottom Footer -->
        <div class="row align-items-center">
            <div class="col-md-6">
                <p class="mb-0">&copy; 2025 BShop. All rights reserved.</p>
            </div>
            <div class="col-md-6 text-md-end">
                <div class="payment-methods">
                    <span class="me-2 text-light">Payment Methods :</span>
                    <!-- Payment Method Images - Fixed Paths -->
                    <img src="{{ asset('/usercss/assets/images/payments/visa.png') }}" alt="Visa" class="payment-icon me-2 mb-2" style="height: 24px; width: 40px;" onerror="this.style.display='none'">
                    <img src="{{ asset('/usercss/assets/images/payments/mastercard.png') }}" alt="Mastercard" class="payment-icon me-2 mb-2" style="height: 24px; width: 40px;" onerror="this.style.display='none'">
                    <img src="{{ asset('/usercss/assets/images/payments/paypal.png') }}" alt="PayPal" class="payment-icon me-2 mb-2" style="height: 24px; width: 40px;" onerror="this.style.display='none'">
                    <img src="{{ asset('/usercss/assets/images/payments/apple-pay.png') }}" alt="Apple Pay" class="payment-icon me-2 mb-2" style="height: 24px; width: 40px;" onerror="this.style.display='none'">
                    <img src="{{ asset('/usercss/assets/images/payments/kpay1.png') }}" alt="KPay" class="payment-icon me-2 mb-2" style="height: 24px; width: 40px;" onerror="this.style.display='none'">
                    <img src="{{ asset('/usercss/assets/images/payments/wavepay.png') }}" alt="WavePay" class="payment-icon me-2 mb-2" style="height: 24px; width: 40px;" onerror="this.style.display='none'">
                    <img src="{{ asset('/usercss/assets/images/payments/UCB.png') }}" alt="UCB" class="payment-icon me-2 mb-2" style="height: 24px; width: 40px; " onerror="this.style.display='none'">
                    
                    <!-- Fallback: If images don't exist, show text -->
                    <span class="payment-fallback" style="display: none;">
                        <small class="text-light">Visa, Mastercard, PayPal, Apple Pay, KPay, WavePay</small>
                    </span>
                </div>
            </div>
        </div>
    </div>
</footer>

<style>
.payment-methods {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
}

.payment-icon {
    transition: all 0.3s ease;
    border-radius: 4px;
    padding: 2px;
    background: rgba(255,255,255,0.9);
}

.payment-icon:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
}

/* Fallback styling */
.payment-fallback {
    font-size: 0.875rem;
}

/* Responsive design */
@media (max-width: 768px) {
    .payment-methods {
        justify-content: center;
        margin-top: 1rem;
    }
    
    .payment-icon {
        height: 20px !important;
    }
    
    .text-md-end {
        text-align: center !important;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Check if payment images are loaded, if not show fallback text
    const paymentIcons = document.querySelectorAll('.payment-icon');
    let loadedCount = 0;
    
    paymentIcons.forEach(icon => {
        if (icon.complete && icon.naturalHeight !== 0) {
            loadedCount++;
        } else {
            icon.addEventListener('load', () => {
                loadedCount++;
                checkAllImagesLoaded();
            });
            icon.addEventListener('error', () => {
                checkAllImagesLoaded();
            });
        }
    });
    
    function checkAllImagesLoaded() {
        // If no images loaded after 2 seconds, show fallback
        setTimeout(() => {
            const visibleIcons = document.querySelectorAll('.payment-icon[style*="display: none"]');
            if (visibleIcons.length === paymentIcons.length || loadedCount === 0) {
                document.querySelector('.payment-fallback').style.display = 'inline';
            }
        }, 2000);
    }
    
    // Initial check
    checkAllImagesLoaded();
});
</script>