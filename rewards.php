<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$conn = mysqli_connect("127.0.0.1","root","","airline_reservation",3307);

$user_id = $_SESSION['user_id'];

$result = $conn->query("
    SELECT SUM(f.distance) AS total_miles
    FROM bookings b
    JOIN flights f ON b.flight_id = f.id
    WHERE b.user_id = '$user_id'
");

$row = $result->fetch_assoc();
$miles = $row['total_miles'] ? $row['total_miles'] : 0;
// ✅ Auto tier system
if ($miles >= 20000) {
    $tier = "Platinum 💎";
} elseif ($miles >= 10000) {
    $tier = "Gold 🥇";
} elseif ($miles >= 5000) {
    $tier = "Silver 🥈";
} else {
    $tier = "Basic";
}
?>
<!DOCTYPE html>
<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Aviora Rewards - Blank State</title>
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
<div class="p-8">
  <div class="flex items-center gap-3">
    <img src="images/logo.png" alt="Aviora Logo" class="h-14 w-auto">
  </div>
</div>
<nav class="flex-1 px-4 space-y-1.5">
<a href="dashboard.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 transition-all group">
<span class="material-symbols-outlined group-hover:text-primary">home</span>
<span class="text-sm font-semibold">Home</span>
</a>
<a href="my-trips.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 transition-all group">
<span class="material-symbols-outlined group-hover:text-primary">luggage</span>
<span class="text-sm font-semibold">My Trips</span>
</a>
<a href="check-in.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 transition-all group">
<span class="material-symbols-outlined group-hover:text-primary">how_to_reg</span>
<span class="text-sm font-semibold">Check-in</span>
</a>
<a href="rewards.php" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-primary/10 text-primary font-bold transition-all">
<span class="material-symbols-outlined">card_giftcard</span>
<span class="text-sm">Rewards</span>
</a>
<a href="profile.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 transition-all group">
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
<h2 class="text-xl font-bold text-slate-800 dark:text-white">Aviora Rewards</h2>
<p class="text-xs text-slate-500 font-medium">Elevate your travel experience</p>
</div>
<div class="flex items-center gap-6">
<div class="flex items-center gap-3 border-r border-slate-200 dark:border-slate-800 pr-6">
<button class="p-2.5 text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-full relative transition-all">
<span class="material-symbols-outlined">notifications</span>
</button>
</div>
<?php include "header.php"; ?>
</header>
<div class="p-8 space-y-8">
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
<div class="lg:col-span-2">
<div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-8 flex flex-col md:flex-row items-center gap-8 shadow-sm">
<div class="size-48 rounded-full border-[12px] border-slate-100 dark:border-slate-800 flex flex-col items-center justify-center text-center relative">
<span class="text-4xl font-black text-slate-800 dark:text-white">
    <?php echo $miles; ?>
</span>
<span class="text-[10px] uppercase font-bold text-slate-400 tracking-widest">Available Miles</span>
<div class="absolute -bottom-2 bg-primary text-white text-[10px] font-bold px-3 py-1 rounded-full shadow-lg">Level 1</div>
</div>
<div class="flex-1 space-y-4">
<div>
<h3 class="text-2xl font-bold text-slate-800 dark:text-white">Join Aviora Rewards</h3>
<p class="text-slate-500 mt-1">Start earning miles on every flight, hotel booking, and car rental. Unlock world-class benefits as you fly.</p>
</div>
<div class="flex flex-wrap gap-4 pt-2">
<button class="bg-primary hover:bg-primary/90 text-white px-8 py-3 rounded-xl font-bold text-sm shadow-lg shadow-primary/20 transition-all flex items-center gap-2">
                                        Join Program
                                    </button>
<button class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 px-8 py-3 rounded-xl font-bold text-sm hover:bg-slate-50 transition-colors">
                                        Learn More
                                    </button>
</div>
</div>
</div>
</div>
<div class="lg:col-span-1">
<div class="bg-slate-900 rounded-2xl p-8 text-white relative overflow-hidden shadow-2xl h-full flex flex-col">
<div class="absolute top-0 right-0 p-4 opacity-10">
<span class="material-symbols-outlined text-9xl">workspace_premium</span>
</div>
<div class="relative z-10 flex flex-col h-full">
<div class="mb-8">
<p class="text-slate-400 text-xs font-bold uppercase tracking-widest mb-1">Current Status</p>
<p class="text-3xl font-bold">
    <?php echo $tier; ?> 
    <?php if($tier == "Gold") echo "🥇"; ?>
    <?php if($tier == "Platinum") echo "💎"; ?>
</p></div>
<div class="space-y-4 mb-8">
<div class="flex justify-between items-end">
<p class="text-[10px] font-bold text-slate-400 uppercase">Tier Progress</p>
<p class="text-[10px] font-bold text-slate-400">5,000 mi to Silver</p>
</div>
<div class="h-2 w-full bg-slate-800 rounded-full overflow-hidden">
<?php 
$progress = min(($miles / 5000) * 100, 100);
?>
<div class="h-full bg-slate-700 rounded-full" style="width: <?php echo $progress; ?>%"></div>
</div>
</div>
<div class="mt-auto p-4 rounded-xl bg-white/5 border border-white/10">
<p class="text-xs text-slate-300 italic">"The world is waiting for you. Start your journey today."</p>
</div>
</div>
</div>
</div>
</div>
<div class="space-y-6">
<div class="flex items-center justify-between">
<div>
<h3 class="text-xl font-bold text-slate-800 dark:text-white">How to Earn Miles</h3>
<p class="text-sm text-slate-500">Simple ways to grow your balance</p>
</div>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
<div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 overflow-hidden flex flex-col transition-all hover:shadow-lg group">
<div class="h-48 overflow-hidden relative">
<img alt="High-end commercial airplane in flight" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCP_PBWxhy7XgYLbH2s6GhmNryGxq-jtHxGPnTK2QcBfFpFsC887xUAE8UalC5aQmGC0ykpkYC4v_27u-EK1Lj2AtsVjD85VXwqlvQM_4VODxBTIUPW5lXCvakMlRIgwGNftPZ3Pkut3xNtjKjMuz7ulgeulr4MAzozV4U7uS3VjoBhjkhEqLbimAYlWWmwQ0PGv-EUeH3_RuWHCkQDR29JddSXRw4_Ayd-0oKh1jm0OIpLHXxsya1qUQq1KJsX3AtLId7NTVws0EIR"/>
<div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 to-transparent"></div>
<div class="absolute bottom-4 left-6 flex items-center gap-2">
<div class="size-8 rounded-lg bg-primary/90 backdrop-blur-sm flex items-center justify-center text-white">
<span class="material-symbols-outlined text-lg">flight</span>
</div>
<span class="text-white font-bold text-sm">Earn on Flights</span>
</div>
</div>
<div class="p-6">
<h4 class="font-bold text-slate-800 dark:text-white mb-2">Book Your Next Journey</h4>
<p class="text-sm text-slate-500 leading-relaxed">Earn up to 5 miles for every dollar spent on Aviora and partner airlines worldwide.</p>
</div>
</div>
<div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 overflow-hidden flex flex-col transition-all hover:shadow-lg group">
<div class="h-48 overflow-hidden relative">
<img alt="Luxury hotel room with view" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBA9YZ-G1cqp3p_dgHzw1MRVf-C5RunkbQS51h8Tbd8dK9xuZzC1bOg6AZ47NWAxk8vvg2dx-8y2jf-EJ-zTmfYniWYJCMWjUOS7KRnPN90CK9QhtF4ReNwsWuxZZ3VzVd43cdy_qZxvhTrVe0JUhVbPifoPHepZ_QsivB_Y__jd2UDsYDc9GtGPyZVEkPzXF9_aj3F5ZwH_FuxziiibvqYJB5FXKgDAwSny8o2f9DvxduvukQM4nqzvXK06sXUO8-0_t10h1NWIGfP"/>
<div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 to-transparent"></div>
<div class="absolute bottom-4 left-6 flex items-center gap-2">
<div class="size-8 rounded-lg bg-primary/90 backdrop-blur-sm flex items-center justify-center text-white">
<span class="material-symbols-outlined text-lg">hotel</span>
</div>
<span class="text-white font-bold text-sm">Hotel Stays</span>
</div>
</div>
<div class="p-6">
<h4 class="font-bold text-slate-800 dark:text-white mb-2">Luxury Accommodations</h4>
<p class="text-sm text-slate-500 leading-relaxed">Relax in style at over 100,000 properties and earn 3x miles on every booking.</p>
</div>
</div>
<div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 overflow-hidden flex flex-col transition-all hover:shadow-lg group">
<div class="h-48 overflow-hidden relative">
<img alt="Premium metal travel credit card" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCxUjz_zUaQjNlb2haUqMlLTDUGrQJVFpmPlm8q4RuPvAq7_bvu6-Ioydv-HYC9WMh1PO-knHibgoJlDpO33DmAkv0C1pV939hj9NGNc9WQMW2gixJ2hYez_DTaT5-EJB4XeDaWWOQ1bVnAfMojNkCVdSbfi1gPCT8z7cwJ39xV74Xlzlfqe7W7U-0YQtWJR6V-wuTsAnTIPiTcGpkBFK41I_M_hTvsMMm0lh4rKLqt-vmc1xZqdbxWJoWFYeYKQ318bx37o22y8JaF"/>
<div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 to-transparent"></div>
<div class="absolute bottom-4 left-6 flex items-center gap-2">
<div class="size-8 rounded-lg bg-primary/90 backdrop-blur-sm flex items-center justify-center text-white">
<span class="material-symbols-outlined text-lg">credit_card</span>
</div>
<span class="text-white font-bold text-sm">Card Benefits</span>
</div>
</div>
<div class="p-6">
<h4 class="font-bold text-slate-800 dark:text-white mb-2">Everyday Spending</h4>
<p class="text-sm text-slate-500 leading-relaxed">Use your Aviora Rewards card for daily purchases and watch your miles grow rapidly.</p>
</div>
</div>
</div>
</div>
<div class="bg-primary/5 dark:bg-primary/10 border border-primary/20 rounded-2xl p-10 flex flex-col items-center text-center max-w-4xl mx-auto">
<div class="size-20 bg-primary/20 rounded-full flex items-center justify-center mb-6">
<span class="material-symbols-outlined text-4xl text-primary">card_giftcard</span>
</div>
<h3 class="text-2xl font-bold text-slate-800 dark:text-white mb-2">Your rewards journey begins here</h3>
<p class="text-slate-500 mb-8 max-w-lg">Create your account to start earning points that never expire. Redeem for flights, upgrades, and exclusive experiences.</p>
<button class="bg-primary hover:bg-primary/90 text-white px-12 py-4 rounded-xl font-bold shadow-xl shadow-primary/20 transition-all">
                        Join Program Now
                    </button>
</div>
</div>
</main>
</div>
</body></html>