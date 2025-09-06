
    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Medo Brand</h3>
                    <p>Premium clothing for the modern individual. Quality materials, contemporary design, and timeless style.</p>
                    <div class="social-links">
                        <a href="#" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
                        <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="#" aria-label="Pinterest"><i class="fab fa-pinterest"></i></a>
                    </div>
                </div>

                <div class="footer-section">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="index.html">Home</a></li>
                        <li><a href="products.html">Products</a></li>
                        <li><a href="about.html">About</a></li>
                        <li><a href="contact.html">Contact</a></li>
                        <li><a href="cart.html">Cart</a></li>
                    </ul>
                </div>

                <div class="footer-section">
                    <h4>Customer Service</h4>
                    <ul>
                        <li><a href="#">Shipping Info</a></li>
                        <li><a href="#">Returns</a></li>
                        <li><a href="#">Size Guide</a></li>
                        <li><a href="#">FAQ</a></li>
                    </ul>
                </div>

                <div class="footer-section">
                    <h4>Contact Info</h4>
                    <p>Email: info@medobrand.com</p>
                    <p>Phone: +1 (555) 123-4567</p>
                    <p>Address: 123 Fashion St, Style City, SC 12345</p>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; 2024 Medo Brand. All rights reserved.</p>
            </div>
        </div>

        <script src="{{asset('ecom/jquery-3.7.1.min.js')}}"></script>
        <script>

         const _token = "{{ csrf_token()}}"

        </script>
        <script src="{{asset('ecom/contact.js')}}"></script>
    </footer>
</body>
</html>
