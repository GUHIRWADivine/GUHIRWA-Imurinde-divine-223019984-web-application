<?php
// Start session safely
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'header.php';
?>

<div class="max-w-7xl mx-auto px-6 py-20">
    <h1 class="text-5xl font-bold text-center text-white mb-4">Our Menu</h1>
    <p class="text-center text-slate-400 mb-12 text-lg">Authentic Rwandan Flavors & Fresh Local Ingredients</p>
  
    <div class="bg-slate-900 rounded-3xl overflow-hidden border border-slate-700">
        <table class="w-full">
            <thead class="bg-slate-800">
                <tr>
                    <th class="px-8 py-6 text-left text-emerald-400 font-medium">Category</th>
                    <th class="px-8 py-6 text-left text-emerald-400 font-medium">Item</th>
                    <th class="px-8 py-6 text-left text-emerald-400 font-medium">Description</th>
                    <th class="px-8 py-6 text-right text-emerald-400 font-medium">Price (RWF)</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-700">
                <!-- Traditional Rwandan -->
                <tr class="hover:bg-slate-800/50">
                    <td class="px-8 py-6 font-medium text-slate-300">TRADITIONAL</td>
                    <td class="px-8 py-6 font-semibold">Ugali (Ubugari)</td>
                    <td class="px-8 py-6 text-slate-400">Staple made from maize flour, perfect with sauces</td>
                    <td class="px-8 py-6 text-right font-bold text-emerald-400">8,000</td>
                </tr>
                <tr class="hover:bg-slate-800/50">
                    <td class="px-8 py-6 font-medium text-slate-300">TRADITIONAL</td>
                    <td class="px-8 py-6 font-semibold">Ibishyimbo (Beans)</td>
                    <td class="px-8 py-6 text-slate-400">Very common with rice or ugali</td>
                    <td class="px-8 py-6 text-right font-bold text-emerald-400">12,000</td>
                </tr>
                <tr class="hover:bg-slate-800/50">
                    <td class="px-8 py-6 font-medium text-slate-300">TRADITIONAL</td>
                    <td class="px-8 py-6 font-semibold">Isombe</td>
                    <td class="px-8 py-6 text-slate-400">Cassava leaves cooked with peanut sauce</td>
                    <td class="px-8 py-6 text-right font-bold text-emerald-400">10,000</td>
                </tr>
                <tr class="hover:bg-slate-800/50">
                    <td class="px-8 py-6 font-medium text-slate-300">TRADITIONAL</td>
                    <td class="px-8 py-6 font-semibold">Matoke</td>
                    <td class="px-8 py-6 text-slate-400">Cooked green bananas in rich sauce</td>
                    <td class="px-8 py-6 text-right font-bold text-emerald-400">13,000</td>
                </tr>
                <tr class="hover:bg-slate-800/50">
                    <td class="px-8 py-6 font-medium text-slate-300">GRILLED</td>
                    <td class="px-8 py-6 font-semibold">Goat Brochettes</td>
                    <td class="px-8 py-6 text-slate-400">Grilled meat skewers with onions and peppers (very popular)</td>
                    <td class="px-8 py-6 text-right font-bold text-emerald-400">18,000</td>
                </tr>
                <tr class="hover:bg-slate-800/50">
                    <td class="px-8 py-6 font-medium text-slate-300">SEAFOOD</td>
                    <td class="px-8 py-6 font-semibold">Grilled Tilapia</td>
                    <td class="px-8 py-6 text-slate-400">Whole fresh Lake Kivu tilapia, often shared</td>
                    <td class="px-8 py-6 text-right font-bold text-emerald-400">22,000</td>
                </tr>
                <tr class="hover:bg-slate-800/50">
                    <td class="px-8 py-6 font-medium text-slate-300">MEAT</td>
                    <td class="px-8 py-6 font-semibold">Akabenzi (Fried Pork)</td>
                    <td class="px-8 py-6 text-slate-400">Crispy fried pork dish</td>
                    <td class="px-8 py-6 text-right font-bold text-emerald-400">15,000</td>
                </tr>
                <tr class="hover:bg-slate-800/50">
                    <td class="px-8 py-6 font-medium text-slate-300">SIDE</td>
                    <td class="px-8 py-6 font-semibold">Ibirayi (Potatoes)</td>
                    <td class="px-8 py-6 text-slate-400">Potatoes served with meat or beans</td>
                    <td class="px-8 py-6 text-right font-bold text-emerald-400">9,000</td>
                </tr>
                <tr class="hover:bg-slate-800/50">
                    <td class="px-8 py-6 font-medium text-slate-300">BREAD</td>
                    <td class="px-8 py-6 font-semibold">Umutsima (Cassava Bread)</td>
                    <td class="px-8 py-6 text-slate-400">Traditional cassava bread</td>
                    <td class="px-8 py-6 text-right font-bold text-emerald-400">7,000</td>
                </tr>
                <tr class="hover:bg-slate-800/50">
                    <td class="px-8 py-6 font-medium text-slate-300">DESSERT</td>
                    <td class="px-8 py-6 font-semibold">Fresh Fruit Platter</td>
                    <td class="px-8 py-6 text-slate-400">Mango, pineapple, passion fruit - fresh local fruits</td>
                    <td class="px-8 py-6 text-right font-bold text-emerald-400">9,000</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>