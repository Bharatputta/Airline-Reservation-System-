<?php
session_start();

$conn = mysqli_connect("127.0.0.1","root","","airline_reservation",3307);
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
    
}
$user_id = $_SESSION['user_id'];

include("includes_rewards.php");

$miles = getUserMiles($conn, $user_id);
$tier  = getUserTier($miles);

// 🔹 Get latest booking (for upcoming trip)
$upcoming_query = "SELECT b.*, f.flight_no 
FROM bookings b
JOIN flights f ON b.flight_id = f.id
WHERE b.user_id='$user_id'
ORDER BY b.booking_date DESC LIMIT 1";

$upcoming_result = mysqli_query($conn, $upcoming_query);
$upcoming = mysqli_fetch_assoc($upcoming_result);

// 🔹 Get recent bookings
$history_query = "SELECT b.*, f.flight_no 
FROM bookings b
JOIN flights f ON b.flight_id = f.id
WHERE b.user_id='$user_id'
ORDER BY b.booking_date DESC LIMIT 5";

$history_result = mysqli_query($conn, $history_query);

$destinations_query = "
SELECT DISTINCT from_city, to_city 
FROM flights 
ORDER BY RAND() 
LIMIT 4
";

$destinations_result = mysqli_query($conn, $destinations_query);

?>
<!DOCTYPE html>
<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Aviora Customer Dashboard - Empty State</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#137fec",
                        "accent-orange": "#f97316",
                        "background-light": "#f8fafc",
                        "background-dark": "#0f172a",
                    },
                    fontFamily: {
                        "display": ["Plus Jakarta Sans", "sans-serif"]
                    },
                    borderRadius: {
                        "DEFAULT": "0.5rem",
                        "lg": "0.75rem",
                        "xl": "1rem",
                        "2xl": "1.5rem",
                        "full": "9999px"
                    },
                },
            },
        }
    </script>
<style type="text/tailwindcss">
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #e2e8f0;
            border-radius: 10px;
        }
    </style>
</head>
<body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100 antialiased font-display">
<div class="flex min-h-screen">
<aside class="w-64 bg-white dark:bg-slate-900 border-r border-slate-200 dark:border-slate-800 flex flex-col fixed h-full z-50">
<div class="p-8 flex justify-center">
  <img src="images/logo.png" alt="Aviora Logo" class="h-14 w-auto">
</div>
<nav class="flex-1 px-4 space-y-1.5">

<a class="flex items-center gap-3 px-4 py-3 rounded-xl bg-primary/10 text-primary font-bold transition-all" 
   href="/airline_api/dashboard.php">
<span class="material-symbols-outlined">home</span>
<span class="text-sm">Home</span>
</a>

<a class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 transition-all group" 
   href="/airline_api/my-trips.php">
<span class="material-symbols-outlined group-hover:text-primary">luggage</span>
<span class="text-sm font-semibold">My Trips</span>
</a>

<a class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 transition-all group" 
   href="/airline_api/check-in.php">
<span class="material-symbols-outlined group-hover:text-primary">how_to_reg</span>
<span class="text-sm font-semibold">Check-in</span>
</a>

<a class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 transition-all group" 
   href="/airline_api/rewards.php">
<span class="material-symbols-outlined group-hover:text-primary">card_giftcard</span>
<span class="text-sm font-semibold">Rewards</span>
</a>

<a class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 transition-all group" 
   href="/airline_api/profile.php">
<span class="material-symbols-outlined group-hover:text-primary">person</span>
<span class="text-sm font-semibold">Profile</span>
</a>

</nav>

<div class="p-4 mt-auto">
<div class="bg-slate-50 dark:bg-slate-800/50 p-4 rounded-2xl border border-slate-100 dark:border-slate-800">
<p class="text-[10px] uppercase font-bold text-slate-400 mb-2 tracking-wider">Support</p>
<button class="flex items-center gap-2 text-xs font-bold text-slate-600 dark:text-slate-300 hover:text-primary transition-colors">
<span class="material-symbols-outlined text-lg">headset_mic</span>
                    24/7 Customer care
                </button>
</div>
</div>
</aside>
<main class="ml-64 flex-1 flex flex-col min-w-0">
<header class="h-20 bg-white/80 dark:bg-slate-900/80 backdrop-blur-md border-b border-slate-200 dark:border-slate-800 flex items-center justify-between px-8 sticky top-0 z-40">
<div class="flex flex-col">
<h2 class="text-xl font-bold text-slate-800 dark:text-white">Hello! 👋</h2>
<p class="text-xs text-slate-500 font-medium">Ready to plan your first journey?</p>
</div>
<div class="flex items-center gap-6">

    <button onclick="window.location.href='search.php'"
class="bg-primary text-white px-6 py-2 rounded-full font-semibold text-sm shadow hover:bg-primary/90 transition-all">

<span class="material-symbols-outlined text-sm">add</span>
Book a Flight
</button>

<div class="flex items-center gap-3 border-r border-slate-200 dark:border-slate-800 pr-6">
<button class="p-2.5 text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-full relative transition-all">
<span class="material-symbols-outlined">notifications</span>
</button>
</div>
<?php include "header.php"; ?>
</header>
<div class="p-8 space-y-8">
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
<div class="lg:col-span-2 group">
<h3 class="text-sm font-bold text-slate-400 uppercase tracking-widest mb-4">Your Next Adventure</h3>
<div class="relative bg-white dark:bg-slate-900 rounded-2xl overflow-hidden border-2 border-dashed border-slate-200 dark:border-slate-800 min-h-[300px] flex flex-col items-center justify-center p-8 text-center">
<div class="size-16 rounded-full bg-slate-50 dark:bg-slate-800 flex items-center justify-center mb-4">
<span class="material-symbols-outlined text-3xl text-slate-300">event_busy</span>
</div>
<?php if($upcoming){ ?>
<div class="relative bg-gradient-to-r from-cyan-500 to-blue-600 rounded-2xl overflow-hidden p-6 text-white shadow-lg">

    <h2 class="text-2xl font-bold mb-2">
        <?php echo $upcoming['from_city']; ?> → <?php echo $upcoming['to_city']; ?>
    </h2>

    <p class="text-sm opacity-80 mb-4">
        <?php echo date("d M Y", strtotime($upcoming['booking_date'])); ?>
    </p>

    <div class="flex justify-between text-sm mt-4 bg-white/10 p-4 rounded-xl">
        <div>
            <p class="text-xs opacity-70">Flight</p>
            <p class="font-bold"><?php echo $upcoming['flight_no']; ?></p>
        </div>
        <div>
            <p class="text-xs opacity-70">Passenger</p>
            <p class="font-bold"><?php echo $upcoming['passenger_name']; ?></p>
        </div>
        <div>
            <p class="text-xs opacity-70">Status</p>
            <p class="font-bold"><?php echo ucfirst($upcoming['status']); ?></p>
        </div>
    </div>
</div>
<?php } else { ?>
<p class="text-slate-500">No upcoming trips</p>
<?php } ?>

</div>
</div>
<div class="lg:col-span-1">
<h3 class="text-sm font-bold text-slate-400 uppercase tracking-widest mb-4">Aviora Rewards</h3>
<div class="bg-slate-900 rounded-2xl p-8 text-white relative overflow-hidden shadow-2xl shadow-primary/20">
<div class="absolute top-0 right-0 p-4 opacity-10">
<span class="material-symbols-outlined text-9xl">card_membership</span>
</div>
<div class="relative z-10 flex flex-col h-full">
<div class="mb-8">
<p class="text-slate-400 text-xs font-bold uppercase tracking-widest mb-1">Total Miles Earned</p>
<div class="flex items-baseline gap-2">
<span class="text-4xl font-bold"><?php echo number_format($miles); ?></span>
<span class="text-primary font-bold text-sm">mi</span>
</div>
</div>
<div class="space-y-4 mb-8">
<div class="flex justify-between items-end">
<div>
<p class="text-[10px] font-bold text-slate-400 uppercase mb-1">Current Tier</p>
<p class="text-slate-400 font-bold text-lg"><?php echo $tier; ?></p>
</div>
<p class="text-[10px] font-bold text-slate-400"><?php
if ($miles < 5000) {
    echo (5000 - $miles) . " mi to Silver";
} elseif ($miles < 10000) {
    echo (10000 - $miles) . " mi to Gold";
} elseif ($miles < 20000) {
    echo (20000 - $miles) . " mi to Platinum";
} else {
    echo "Top Tier Achieved";
}
?></p>
</div>
<div class="h-2 w-full bg-slate-800 rounded-full overflow-hidden">
<?php
if ($miles < 5000) {
    $progress = ($miles / 5000) * 100;
} elseif ($miles < 10000) {
    $progress = (($miles - 5000) / 5000) * 100;
} elseif ($miles < 20000) {
    $progress = (($miles - 10000) / 10000) * 100;
} else {
    $progress = 100;
}
?>
<div class="h-full bg-slate-700 rounded-full" style="width: <?php echo $progress; ?>%"></div>
</div>
</div>
<button class="mt-auto w-full py-3 bg-white/10 hover:bg-white/20 backdrop-blur-md rounded-xl text-xs font-bold uppercase tracking-widest transition-all border border-white/10">
                                View Program Details
                            </button>
</div>
</div>
</div>
</div>
<div class="space-y-6">
<div class="flex items-center justify-between">
<div>
<h3 class="text-xl font-bold text-slate-800 dark:text-white">Explore New Destinations</h3>
<p class="text-sm text-slate-500">Popular routes to get you started</p>
</div>
<button class="text-primary text-sm font-bold hover:underline flex items-center gap-1">
                        View all offers
                        <span class="material-symbols-outlined text-sm">arrow_forward</span>
</button>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">

<?php if(mysqli_num_rows($destinations_result) > 0){ 
    while($dest = mysqli_fetch_assoc($destinations_result)){ 

        // Simple image mapping
        $images = [
    "blr" => "images/bangalore.jpg",
    "del" => "images/delhi.jpg",
    "bom" => "images/mumbai.jpg",
    "goi" => "images/goa.jpg",
    "vns" => "images/varanasi.jpg",
    "ixc" => "images/chandigarh.jpg",
    "hyd" => "images/hyderabad.jpg",
    "raj" => "images/rajasthan.jpg",
    "cjb" => "images/coimbatore.jpg",
    "sxr" => "images/srinagar.jpg",
];

$city = strtolower(trim($dest['to_city']));
$image = isset($images[$city]) ? $images[$city] : "images/default.jpg";
?>

    <div class="bg-white dark:bg-slate-900 rounded-2xl overflow-hidden border p-4 hover:shadow-lg transition">

        <!-- REAL IMAGE -->
        <img src="/airline_api/<?php echo $image; ?>" 
        class="h-40 w-full object-cover rounded-xl mb-4">

        <!-- Content -->
        <div class="space-y-1">
            <p class="font-bold text-lg">
                <?php echo $dest['from_city']; ?> → <?php echo $dest['to_city']; ?>
            </p>
            <p class="text-sm text-slate-500">Starting from ₹4999</p>
        </div>

        <!-- Button -->
        <button id="bookFlightBtn" onclick="window.location.href='search.php'" onclick="window.location.href='search.php?from=<?php echo $dest['from_city']; ?>&to=<?php echo $dest['to_city']; ?>'"
            class="mt-3 w-full bg-primary text-white py-2 rounded-xl text-sm font-bold">
            Book Now
        </button>

    </div>

<?php } } else { ?>
    <p>No destinations found</p>
<?php } ?>

</div>
<div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
<div class="xl:col-span-2 space-y-4">
<div class="flex items-center justify-between">
<h3 class="text-lg font-bold">Recent Booking History</h3>
</div>
<div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 overflow-hidden shadow-sm">
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead class="bg-slate-50 dark:bg-slate-800/50 border-b border-slate-200 dark:border-slate-800">
<tr>
<th class="px-6 py-4 text-[10px] font-bold uppercase tracking-wider text-slate-500">Destination</th>
<th class="px-6 py-4 text-[10px] font-bold uppercase tracking-wider text-slate-500">Flight No.</th>
<th class="px-6 py-4 text-[10px] font-bold uppercase tracking-wider text-slate-500 text-center">Class</th>
<th class="px-6 py-4 text-[10px] font-bold uppercase tracking-wider text-slate-500">Status</th>
<th class="px-6 py-4 text-[10px] font-bold uppercase tracking-wider text-slate-500 text-right">Date</th>
</tr>
</thead>
<tbody>
<tr>
<p class="text-slate-500 font-medium"><?php if(mysqli_num_rows($history_result) > 0){ 
while($row = mysqli_fetch_assoc($history_result)){ ?>
<tr>
<td class="px-6 py-4">
    <?php echo $row['from_city']." → ".$row['to_city']; ?>
</td>
<td class="px-6 py-4">
    <?php echo $row['flight_no']; ?>
</td>
<td class="px-6 py-4 text-center">
    Economy
</td>
<td class="px-6 py-4 text-green-500 font-bold">
    <?php echo ucfirst($row['status']); ?>
</td>
<td class="px-6 py-4 text-right">
    <?php echo date("M d, Y", strtotime($row['booking_date'])); ?>
</td>
</tr>
<?php } } else { ?>
<tr>
<td colspan="5" class="text-center py-6">No bookings found</td>
</tr>
<?php } ?>
</p>
</div>
</td>
</tr>
</tbody>
</table>
</div>
</div>
</div>
<div class="xl:col-span-1">
<div class="bg-slate-100 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-800 rounded-2xl p-6 text-slate-600 dark:text-slate-400 relative overflow-hidden group">
<div class="relative z-10">
<h3 class="text-xl font-bold mb-2 text-slate-800 dark:text-white">Start Your Journey</h3>
<p class="text-sm mb-6 leading-relaxed">Book your first flight today and unlock exclusive benefits with our rewards program.</p>
<button class="w-full py-3 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl font-bold text-sm hover:bg-slate-50 transition-colors">
                                Learn More
                            </button>
</div>
<div class="absolute -bottom-6 -right-6 opacity-5 transform group-hover:rotate-12 transition-transform duration-500">
<span class="material-symbols-outlined text-[120px]">flight_takeoff</span>
</div>
</div>
</div>
</div>
</div>
</main>
</div>
<script>
document.getElementById("bookFlightBtn").addEventListener("click", function() {
    window.location.href = "search.php";
});
</script>
</body>
</html>