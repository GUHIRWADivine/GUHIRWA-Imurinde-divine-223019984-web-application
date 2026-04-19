<footer class="bg-slate-900 border-t border-slate-800 py-12 mt-20">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid md:grid-cols-4 gap-8">
            
            <!-- Logo & Description -->
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-9 h-9 bg-emerald-500 rounded-2xl flex items-center justify-center text-white font-bold text-3xl shadow-inner">
                        H
                    </div>
                    <div class="leading-none">
                        <span class="text-2xl font-bold tracking-tighter text-white">HORIZON</span>
                        <span class="text-emerald-400 text-sm font-medium tracking-widest block -mt-1">LODGE KIGALI</span>
                    </div>
                </div>
                <p class="text-slate-400 text-sm leading-relaxed">
                    Nestled in the hills of Kigali, Horizon Lodge offers unparalleled luxury, 
                    warm Rwandan hospitality, and breathtaking city views.
                </p>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="font-semibold mb-4 text-white">QUICK LINKS</h4>
                <ul class="space-y-2 text-sm text-slate-400">
                    <li><a href="index.php" class="hover:text-emerald-400 transition-colors">Home</a></li>
                    <li><a href="about.php" class="hover:text-emerald-400 transition-colors">About Us</a></li>
                    <li><a href="menu.php" class="hover:text-emerald-400 transition-colors">Menu</a></li>
                    <li><a href="gallery.php" class="hover:text-emerald-400 transition-colors">Gallery</a></li>
                    <li><a href="order.php" class="hover:text-emerald-400 transition-colors">Order Food</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div>
                <h4 class="font-semibold mb-4 text-white">CONTACT US</h4>
                <p class="text-slate-400 text-sm leading-relaxed">
                    KG 123 Ave, Kigali Hills<br>
                    Kigali, Rwanda<br><br>
                    <span class="font-medium">+250 788 123 456</span><br>
                    <span class="font-medium">info@horizonlodge.rw</span>
                </p>
            </div>

            <!-- Follow Us -->
            <div>
                <h4 class="font-semibold mb-4 text-white">FOLLOW US</h4>
                <div class="flex gap-5 text-3xl text-slate-400">
                    <a href="#" class="hover:text-emerald-400 transition-colors"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" class="hover:text-emerald-400 transition-colors"><i class="fa-brands fa-facebook"></i></a>
                    <a href="#" class="hover:text-emerald-400 transition-colors"><i class="fa-brands fa-x-twitter"></i></a>
                    <a href="#" class="hover:text-emerald-400 transition-colors"><i class="fa-brands fa-linkedin"></i></a>
                </div>
                
                <div class="mt-8">
                    <p class="text-xs text-slate-500">© 2026 Horizon Lodge Kigali</p>
                    <p class="text-xs text-slate-500">All Rights Reserved</p>
                </div>
            </div>
        </div>

        <!-- Bottom Bar -->
        <div class="text-center text-xs text-slate-500 mt-16 pt-8 border-t border-slate-800">
            © <?php echo date("Y"); ?> Horizon Lodge Kigali • 
            
        </div>
    </div>
</footer>

<script>
    // Mobile menu toggle (consistent with header)
    function toggleMobileMenu() {
        const menu = document.getElementById('mobileMenu');
        const icon = document.getElementById('hamburger-icon');
        
        if (menu && icon) {
            menu.classList.toggle('hidden');
            if (menu.classList.contains('hidden')) {
                icon.classList = 'fa-solid fa-bars';
            } else {
                icon.classList = 'fa-solid fa-xmark';
            }
        }
    }

    // Success message
    console.log('%c✅ Horizon Lodge Kigali website loaded successfully!', 
                'color:#10b981; font-size:13px; font-weight:bold');
</script>

</body>
</html>