<?php
// Start session safely
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'header.php';
?>

<!-- Welcome / Introduction Section -->
<section class="py-24 bg-gradient-to-br from-slate-950 via-slate-900 to-slate-950 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            
            <!-- Left Content -->
            <div>
                <!-- Modern Logo -->
                <div class="flex items-center gap-3 mb-8">
                    <div class="w-10 h-10 bg-emerald-500 rounded-2xl flex items-center justify-center text-white text-2xl font-bold shadow-inner">
                        H
                    </div>
                    <div>
                        <span class="text-3xl font-bold tracking-tighter text-white">Horizon</span>
                        <span class="text-3xl font-light tracking-widest text-emerald-400">LODGE</span>
                    </div>
                </div>

                <h2 class="text-5xl md:text-6xl font-bold leading-tight mb-6 text-white">
                    Welcome to<br>
                    <span class="text-emerald-400">Horizon Lodge Kigali</span>
                </h2>
                
                <p class="text-slate-400 text-lg leading-relaxed mb-10">
                    Nestled in the beautiful hills of Kigali, Horizon Lodge offers world-class hospitality 
                    with breathtaking city views. Our modern facilities, award-winning dining, and warm 
                    Rwandan hospitality make every stay truly unforgettable.
                </p>

                <div class="flex flex-wrap gap-4">
                    <a href="about.php"
                       class="px-8 py-4 border border-slate-400 hover:bg-slate-800 text-white rounded-3xl font-medium transition-all">
                        Learn Our Story
                    </a>
                    <a href="order.php"
                       class="px-8 py-4 bg-emerald-500 hover:bg-emerald-600 text-white rounded-3xl font-semibold flex items-center gap-2 transition-all">
                        Book Food Service Now
                        <i class="fa-solid fa-utensils"></i>
                    </a>
                </div>
            </div>

            <!-- Right Image -->
            <div class="rounded-3xl overflow-hidden shadow-2xl border border-slate-700">
                <img src="images/vista-hotel.jpg"
                     alt="Horizon Lodge Kigali - Stunning View"
                     class="w-full h-auto object-cover">
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="py-20 bg-slate-900">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-white">Why Guests Love Horizon Lodge</h2>
            <p class="text-slate-400 mt-4 max-w-md mx-auto">
                Experience luxury, comfort, and exceptional service in the heart of Rwanda.
            </p>
        </div>
        
        <div class="grid md:grid-cols-3 gap-8">
            <div class="bg-slate-800/70 p-8 rounded-3xl hover:bg-slate-800 transition-all text-center">
                <div class="w-16 h-16 mx-auto mb-6 bg-emerald-500/10 rounded-2xl flex items-center justify-center">
                    <i class="fa-solid fa-utensils text-5xl text-emerald-400"></i>
                </div>
                <h3 class="text-2xl font-semibold mb-3 text-white">Signature Dining</h3>
                <p class="text-slate-400">
                    Enjoy fresh local ingredients and international cuisine at our restaurants.
                </p>
            </div>
            
            <div class="bg-slate-800/70 p-8 rounded-3xl hover:bg-slate-800 transition-all text-center">
                <div class="w-16 h-16 mx-auto mb-6 bg-emerald-500/10 rounded-2xl flex items-center justify-center">
                    <i class="fa-solid fa-bed text-5xl text-emerald-400"></i>
                </div>
                <h3 class="text-2xl font-semibold mb-3 text-white">Luxury Accommodation</h3>
                <p class="text-slate-400">
                    Elegantly designed rooms and suites with stunning views of Kigali.
                </p>
            </div>
            
            <div class="bg-slate-800/70 p-8 rounded-3xl hover:bg-slate-800 transition-all text-center">
                <div class="w-16 h-16 mx-auto mb-6 bg-emerald-500/10 rounded-2xl flex items-center justify-center">
                    <i class="fa-solid fa-spa text-5xl text-emerald-400"></i>
                </div>
                <h3 class="text-2xl font-semibold mb-3 text-white">Premium Services</h3>
                <p class="text-slate-400">
                    24/7 room service, spa, pool, and personalized guest experiences.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-20 bg-gradient-to-r from-emerald-600 to-teal-600 text-white">
    <div class="max-w-4xl mx-auto text-center px-6">
        <h2 class="text-4xl font-bold mb-6">Ready to Experience True Luxury?</h2>
        <p class="text-xl mb-10 opacity-90">
            Order delicious meals directly to your room with just a few clicks.
        </p>
        <a href="order.php"
           class="inline-block px-12 py-6 bg-white hover:bg-slate-100 text-slate-900 font-bold text-xl rounded-3xl shadow-xl transition-all">
            ORDER FOOD SERVICE NOW
        </a>
    </div>
</section>

<?php
include 'footer.php';
?>