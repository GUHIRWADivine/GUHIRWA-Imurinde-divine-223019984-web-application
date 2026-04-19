<?php
// Start session safely
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'header.php';
?>

<div class="max-w-7xl mx-auto px-6 py-20">
    <h1 class="text-5xl font-bold text-center section-title mb-12">Our Gallery</h1>
    <p class="text-center text-slate-400 mb-12 text-lg">
        Click on any dish or drink to order instantly
    </p>
  
    <div class="grid grid-cols-2 md:grid-cols-3 gap-8">
       
        <!-- Ugali -->
        <a href="order.php" class="card-hover block rounded-3xl overflow-hidden border border-slate-700 group">
            <div class="relative">
                <img src="images/ugali.jpg"
                     alt="Ugali"
                     class="w-full h-64 object-cover group-hover:scale-105">
            </div>
            <div class="p-5 bg-slate-900 text-center font-medium text-lg">
                Ugali (Ubugari)
            </div>
        </a>

        <!-- Ibishyimbo -->
        <a href="order.php" class="card-hover block rounded-3xl overflow-hidden border border-slate-700 group">
            <div class="relative">
                <img src="images/ibishyimbo.jpg"
                     alt="Ibishyimbo"
                     class="w-full h-64 object-cover group-hover:scale-105">
            </div>
            <div class="p-5 bg-slate-900 text-center font-medium text-lg">
                Ibishyimbo (Beans)
            </div>
        </a>

        <!-- Isombe -->
        <a href="order.php" class="card-hover block rounded-3xl overflow-hidden border border-slate-700 group">
            <div class="relative">
                <img src="images/isombe.jpg"
                     alt="Isombe"
                     class="w-full h-64 object-cover group-hover:scale-105">
            </div>
            <div class="p-5 bg-slate-900 text-center font-medium text-lg">
                Isombe
            </div>
        </a>

        <!-- Matoke -->
        <a href="order.php" class="card-hover block rounded-3xl overflow-hidden border border-slate-700 group">
            <div class="relative">
                <img src="images/matoke.jpg"
                     alt="Matoke"
                     class="w-full h-64 object-cover group-hover:scale-105">
            </div>
            <div class="p-5 bg-slate-900 text-center font-medium text-lg">
                Matoke Stew
            </div>
        </a>

        <!-- Goat Brochettes -->
        <a href="order.php" class="card-hover block rounded-3xl overflow-hidden border border-slate-700 group">
            <div class="relative">
                <img src="images/brochettes.jpg"
                     alt="Goat Brochettes"
                     class="w-full h-64 object-cover group-hover:scale-105">
                <div class="absolute top-4 right-4 bg-black/70 text-white text-xs px-3 py-1 rounded-full">
                    Popular
                </div>
            </div>
            <div class="p-5 bg-slate-900 text-center font-medium text-lg">
                Goat Brochettes
            </div>
        </a>

        <!-- Grilled Tilapia -->
        <a href="order.php" class="card-hover block rounded-3xl overflow-hidden border border-slate-700 group">
            <div class="relative">
                <img src="images/grilledtilapia.jpg"
                     alt="Grilled Tilapia"
                     class="w-full h-64 object-cover group-hover:scale-105">
            </div>
            <div class="p-5 bg-slate-900 text-center font-medium text-lg">
                Grilled Tilapia
            </div>
        </a>

        <!-- Akabenzi -->
        <a href="order.php" class="card-hover block rounded-3xl overflow-hidden border border-slate-700 group">
            <div class="relative">
                <img src="images/akabenzi.jpg"
                     alt="Akabenzi"
                     class="w-full h-64 object-cover group-hover:scale-105">
            </div>
            <div class="p-5 bg-slate-900 text-center font-medium text-lg">
                Akabenzi (Fried Pork)
            </div>
        </a>

        <!-- Ibirayi -->
        <a href="order.php" class="card-hover block rounded-3xl overflow-hidden border border-slate-700 group">
            <div class="relative">
                <img src="images/ibirayi.jpg"
                     alt="Ibirayi"
                     class="w-full h-64 object-cover group-hover:scale-105">
            </div>
            <div class="p-5 bg-slate-900 text-center font-medium text-lg">
                Ibirayi (Potatoes)
            </div>
        </a>

        <!-- Umutsima -->
        <a href="order.php" class="card-hover block rounded-3xl overflow-hidden border border-slate-700 group">
            <div class="relative">
                <img src="images/umutsima.jpg"
                     alt="Umutsima"
                     class="w-full h-64 object-cover group-hover:scale-105">
            </div>
            <div class="p-5 bg-slate-900 text-center font-medium text-lg">
                Umutsima (Cassava Bread)
            </div>
        </a>

        <!-- Fresh Fruit Platter -->
        <a href="order.php" class="card-hover block rounded-3xl overflow-hidden border border-slate-700 group">
            <div class="relative">
                <img src="images/fruit-platter.jpg"
                     alt="Fruit Platter"
                     class="w-full h-64 object-cover group-hover:scale-105">
            </div>
            <div class="p-5 bg-slate-900 text-center font-medium text-lg">
                Fresh Fruit Platter
            </div>
        </a>

    </div>
</div>

<?php
include 'footer.php';
?>