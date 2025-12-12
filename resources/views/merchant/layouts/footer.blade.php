<footer class="bg-white py-5 border-top">
    <div class="container">
        <div class="row">
            <!-- Customer Service -->
            <div class="col-md-3 mb-4">
                <div class="footer-section">
                    <h5>Customer Service</h5>
                    <a href="#">How To Buy</a>
                    <a href="#">How To Sell</a>
                    <a href="#">Return Refund</a>
                    <a href="#">Payment Method</a>
                    <a href="#">Contact Us</a>
                </div>
            </div>
            
            <!-- Info -->
            <div class="col-md-3 mb-4">
                <div class="footer-section">
                    <h5>Info</h5>
                    <a href="#">About Us</a>
                    <a href="#">Careers</a>
                    <a href="#">Privacy Policy</a>
                    <a href="#">Blog</a>
                    <a href="#">Flash Deal</a>
                    <a href="#">Seller Centre</a>
                </div>
            </div>
            
            <!-- Payment & Follow Us -->
            <div class="col-md-3 mb-4">
                <div class="footer-section">
                    <h5>Payment</h5>
                    <div class="d-flex flex-wrap">
                        <div class="payment-icon">
                            <img src="{{ asset('/usercss/assets/images/payments/visa.png') }}" alt="Visa" class="payment-icon me-2 mb-2" style="height: 24px; width: 40px;" onerror="this.style.display='none'">
                        </div>
                        <div class="payment-icon">
                            {{-- <img src="{{ asset('/usercss/assets/images/payments/paypal.png') }}" alt="PayPal" class="payment-icon me-2 mb-2" style="height: 24px; width: 40px;" onerror="this.style.display='none'"> --}}
                        </div>
                        <div class="payment-icon">
                            {{-- <img src="{{ asset('/usercss/assets/images/payments/wavepay.png') }}" alt="WavePay" class="payment-icon me-2 mb-2" style="height: 24px; width: 40px;" onerror="this.style.display='none'"> --}}
                        </div>
                        <div class="payment-icon">
                            {{-- <img src="{{ asset('/usercss/assets/images/payments/UCB.png') }}" alt="UCB" class="payment-icon me-2 mb-2" style="height: 24px; width: 40px; " onerror="this.style.display='none'"> --}}
                        </div>
                    </div>
                </div>
                
                <div class="footer-section mt-4">
                    <h5>Follow Us</h5>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
            </div>
            
            <!-- App Download with QR Code -->
            <div class="col-md-3 mb-4">
                <div class="footer-section app-download-footer">
                    <h5>App Download</h5>
                    <div class="qr-code mb-3">
                        <!-- QR Code Image -->
                    </div>
                    <p class="text-muted">Scan to download our mobile app</p>
                    <div class="mt-3">
                        <button class="btn btn-outline-dark me-1 mb-1">
                            <i class="fab fa-apple me-1"></i> App Store
                        </button>
                        <button class="btn btn-outline-dark mb-1">
                            <i class="fab fa-google-play me-1"></i> Google Play
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-4 pt-3 border-top">
            <div class="col-12 text-center">
                <p class="text-muted mb-0">©2025 Copyright. All Rights Reserved.</p>
            </div>
        </div>
    </div>
</footer>