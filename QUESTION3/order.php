<?php
session_start();
include 'db.php';

$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name  = $conn->real_escape_string(trim($_POST['full_name']));
    $email      = $conn->real_escape_string(trim($_POST['email']));
    $phone      = $conn->real_escape_string(trim($_POST['phone']));
    $menu_item  = $conn->real_escape_string(trim($_POST['menu_item']));
    $address    = $conn->real_escape_string(trim($_POST['address']));
    $order_date = $conn->real_escape_string($_POST['order_date']);

    if (!empty($full_name) && !empty($email) && !empty($phone) && !empty($menu_item) && !empty($address) && !empty($order_date)) {
        
        $sql = "INSERT INTO orders (full_name, email, phone, menu_item, address, order_date) 
                VALUES ('$full_name', '$email', '$phone', '$menu_item', '$address', '$order_date')";
        
        if ($conn->query($sql) === TRUE) {
            $success = true;
        } else {
            $error = "Failed to place order. Please try again.";
        }
    } else {
        $error = "Please fill all required fields.";
    }
}
?>

<?php include 'header.php'; ?>

<div class="max-w-2xl mx-auto px-6 py-20">
    <h1 class="text-5xl font-bold text-center text-white mb-12">Order Food Online</h1>
  
    <?php if ($success): ?>
        <div class="bg-emerald-500/10 border border-emerald-500 text-emerald-400 p-6 rounded-3xl text-center mb-8">
            ✅ Order placed successfully!<br>
            Our team will deliver shortly. Thank you!
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="bg-red-500/10 border border-red-500 text-red-400 p-6 rounded-3xl text-center mb-8">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>
  
    <form method="POST" class="space-y-8 bg-slate-900 p-10 rounded-3xl border border-slate-700">
        
        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium mb-2 text-slate-300">Full Name</label>
                <input type="text" name="full_name" required 
                       class="w-full bg-slate-800 border border-slate-700 rounded-2xl px-6 py-4 focus:border-emerald-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium mb-2 text-slate-300">Email</label>
                <input type="email" name="email" required 
                       class="w-full bg-slate-800 border border-slate-700 rounded-2xl px-6 py-4 focus:border-emerald-500 outline-none">
            </div>
        </div>
       
        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium mb-2 text-slate-300">Phone Number</label>
                <input type="tel" name="phone" required 
                       class="w-full bg-slate-800 border border-slate-700 rounded-2xl px-6 py-4 focus:border-emerald-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium mb-2 text-slate-300">Select Menu Item</label>
                <select name="menu_item" required
                        class="w-full bg-slate-800 border border-slate-700 rounded-2xl px-6 py-4 focus:border-emerald-500 outline-none">
                    <option value="">Choose an item...</option>
                    
                    <!-- Traditional Rwandan Dishes -->
                    <option value="Ugali (Ubugari) - 8,000 RWF">Ugali (Ubugari) - 8,000 RWF</option>
                    <option value="Ibishyimbo (Beans) with Rice - 12,000 RWF">Ibishyimbo (Beans) with Rice - 12,000 RWF</option>
                    <option value="Isombe (Cassava Leaves) - 10,000 RWF">Isombe (Cassava Leaves) - 10,000 RWF</option>
                    <option value="Matoke - 13,000 RWF">Matoke - 13,000 RWF</option>
                    <option value="Goat Brochettes - 18,000 RWF">Goat Brochettes - 18,000 RWF</option>
                    <option value="Grilled Tilapia - 22,000 RWF">Grilled Tilapia - 22,000 RWF</option>
                    <option value="Akabenzi (Fried Pork) - 15,000 RWF">Akabenzi (Fried Pork) - 15,000 RWF</option>
                    <option value="Ibirayi (Potatoes) with Meat - 14,000 RWF">Ibirayi (Potatoes) with Meat - 14,000 RWF</option>
                    <option value="Umutsima (Cassava Bread) - 7,000 RWF">Umutsima (Cassava Bread) - 7,000 RWF</option>
                    
                    <!-- Fresh Fruits -->
                    <option value="Fresh Fruit Platter (Mango, Pineapple, Passion) - 9,000 RWF">Fresh Fruit Platter - 9,000 RWF</option>
                </select>
            </div>
        </div>
      
        <div>
            <label class="block text-sm font-medium mb-2 text-slate-300">Delivery Address</label>
            <input type="text" name="address" required 
                   class="w-full bg-slate-800 border border-slate-700 rounded-2xl px-6 py-4 focus:border-emerald-500 outline-none"
                   placeholder="KG 123 Ave, Kacyiru, Kigali">
        </div>
      
        <div>
            <label class="block text-sm font-medium mb-2 text-slate-300">Preferred Delivery Date</label>
            <input type="date" name="order_date" required 
                   class="w-full bg-slate-800 border border-slate-700 rounded-2xl px-6 py-4 focus:border-emerald-500 outline-none">
        </div>
      
        <button type="submit"
                class="w-full py-6 bg-emerald-500 hover:bg-emerald-600 text-slate-900 font-bold text-xl rounded-3xl transition-all">
            PLACE ORDER NOW
        </button>
    </form>
</div>

<?php include 'footer.php'; ?>