<?php
session_start();
include 'db.php';

if (!isset($_GET['id'])) {
    die("No flight selected");
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM flights WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Flight not found");
}

$flight = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Aviora - Seat Selection</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,typography,container-queries"></script>
<link href="https://fonts.googleapis.com" rel="preconnect"/>
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<style type="text/tailwindcss">
        :root {
            --primary-color: #2563eb;
            --primary-hover: #1d4ed8;
        }
        body { font-family: 'Inter', sans-serif; }
        .seat-map-container {
            mask-image: linear-gradient(to right, transparent, black 50px, black calc(100% - 50px), transparent);
        }
        .plane-nose {
            border-radius: 50% 10% 10% 50% / 50% 10% 10% 50%;
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
    </style>
<script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        primary: "#2563eb",
                        "background-light": "#F8FAFC",
                        "background-dark": "#0F172A",
                    },
                    fontFamily: {
                        display: ["Inter", "sans-serif"],
                    },
                    borderRadius: {
                        DEFAULT: "0.5rem",
                    },
                },
            },
        };
    </script>
</head>
<body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100 min-h-screen">
<header class="bg-white dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700 sticky top-0 z-50">
<div class="max-w-7xl mx-auto px-4 h-16 flex items-center justify-between">
<div class="flex items-center gap-2">
<div class="bg-primary text-white p-1 rounded font-black text-xl tracking-tighter italic">AVIORA</div>
</div>
<div class="hidden md:flex items-center gap-4 text-sm font-medium">
<div class="flex items-center text-primary">
<span class="material-symbols-outlined text-base mr-1">check_circle</span>
                Flight Selection
            </div>
<div class="h-px w-8 bg-slate-200 dark:bg-slate-700"></div>
<div class="flex items-center text-primary">
<span class="material-symbols-outlined text-base mr-1">check_circle</span>
                Review
            </div>
<div class="h-px w-8 bg-slate-200 dark:bg-slate-700"></div>
<div class="flex items-center text-primary">
<div class="w-5 h-5 rounded-full border-2 border-primary flex items-center justify-center text-[10px] mr-1">3</div>
                Add-ons
            </div>
<div class="h-px w-8 bg-slate-200 dark:bg-slate-700"></div>
<div class="flex items-center text-slate-400 dark:text-slate-500">
<div class="w-5 h-5 rounded-full border-2 border-slate-300 dark:border-slate-600 flex items-center justify-center text-[10px] mr-1">4</div>
                Payment
            </div>
</div>
<?php include "header.php"; ?>
</header>
<main class="max-w-7xl mx-auto px-4 py-6 grid grid-cols-1 lg:grid-cols-12 gap-6">
<aside class="lg:col-span-3 space-y-6">
<section class="bg-white dark:bg-slate-800 p-5 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700">
<div class="flex justify-between items-center mb-4">
<h2 class="font-bold text-lg">Your Flight</h2>
<span class="text-xs font-medium text-slate-400">---</span>
</div>
<div class="mb-3">
<span class="bg-slate-100 dark:bg-slate-700 text-slate-600 text-[10px] font-bold px-2 py-0.5 rounded uppercase">
    <?php echo date("D, d M Y", strtotime($flight['flight_date'])); ?>
</span>
</div>
<div class="flex items-center justify-between">
<div>
<div class="font-bold text-xl text-slate-900 dark:text-white">
    <?php echo date("h:i A", strtotime($flight['departure_time'])); ?>
</div>
<div class="text-xs text-slate-500">
    <?php echo $flight['from_city']; ?>
</div>
<div class="text-xs text-slate-400">---</div>
</div>
<div class="flex flex-col items-center px-4 flex-1">
<?php
$dep = new DateTime($flight['flight_date'] . ' ' . $flight['departure_time']);
$arr = new DateTime($flight['flight_date'] . ' ' . $flight['arrival_time']);

if ($arr < $dep) {
    $arr->modify('+1 day');
}

$interval = $dep->diff($arr);
?>
<div class="text-[10px] text-slate-500 mb-1">
    <?php echo $interval->h . "h " . $interval->i . "m"; ?>
</div>
<div class="relative w-full border-t border-dashed border-slate-200 flex items-center justify-center">
<span class="material-symbols-outlined absolute -top-2 text-slate-200 transform rotate-90 text-sm">flight</span>
</div>
<div class="text-[10px] text-slate-300 mt-1 uppercase">---</div>
</div>
<div class="text-right">
<div class="font-bold text-xl text-slate-900 dark:text-white">
    <?php echo date("h:i A", strtotime($flight['arrival_time'])); ?>
</div>
<div class="text-xs text-slate-500">
    <?php echo $flight['to_city']; ?>
</div>
<div class="text-xs text-slate-400">---</div>
</div>
</div>
</section>
<section class="bg-white dark:bg-slate-800 p-5 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700">
<h2 class="font-bold mb-3">Travellers</h2>
<div class="flex items-start gap-2 text-sm text-slate-400">
<span class="material-symbols-outlined text-base">person</span>
<span>---</span>
</div>
</section>
<section class="bg-white dark:bg-slate-800 p-5 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700">
<div class="flex justify-between items-center mb-4">
<h2 class="font-bold">Fare Summary</h2>
<span class="text-xs text-slate-400">0 Traveller</span>
</div>
<div class="space-y-3 text-sm">
<div class="flex justify-between">
<span class="text-slate-500">Fare Type</span>
<span class="text-slate-400 font-medium">---</span>
</div>
<div class="flex justify-between">
<span class="text-slate-500">Base Fare</span>
<span class="font-medium text-slate-900 dark:text-white">
    ₹<?php echo number_format($flight['price']); ?>
</span>
</div>
<div class="flex justify-between items-center">
<span class="text-slate-500 flex items-center gap-1">
                        Add-ons <span class="material-symbols-outlined text-xs">expand_more</span>
</span>
<span class="font-medium text-slate-900 dark:text-white">
    ₹0
</span>
</div>
<div class="flex justify-between">
<span class="text-slate-500">Taxes &amp; Fees</span>
<span class="font-medium text-slate-400">₹0</span>
</div>
<div class="pt-4 border-t border-slate-100 dark:border-slate-700 flex justify-between items-center">
<span class="font-bold text-base">Total Amount</span>
<span class="font-medium text-slate-900 dark:text-white">
    ₹<?php echo number_format($flight['price']); ?>
</span>
</div>
</div>
</section>
</aside>
<div class="lg:col-span-9">
<div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
<div class="flex border-b border-slate-200 dark:border-slate-700 px-6">
<button class="px-6 py-4 text-sm font-bold border-b-2 border-primary text-primary">Seat</button>
<button class="px-6 py-4 text-sm font-medium text-slate-500 hover:text-primary transition-colors">Meal</button>
<button class="px-6 py-4 text-sm font-medium text-slate-500 hover:text-primary transition-colors flex items-center gap-2">
                    Insurance
                    <span class="bg-blue-600 text-white text-[8px] font-bold px-1.5 py-0.5 rounded uppercase leading-none">New</span>
</button>
<div class="flex-1 flex justify-end items-center">
<button class="text-primary text-sm font-bold flex items-center gap-1">
                        Skip to Payment <span class="material-symbols-outlined text-base">chevron_right</span>
</button>
</div>
</div>
<div class="p-6">
<div class="flex flex-wrap gap-6 mb-8 text-xs font-medium text-slate-500">
<div class="flex items-center gap-2">
<div class="w-4 h-4 rounded-sm border border-slate-300 bg-white dark:bg-slate-700"></div>
<span>Available</span>
</div>
<div class="flex items-center gap-2">
<div class="w-4 h-4 rounded-sm border border-blue-200 bg-blue-50 dark:bg-blue-900/30"></div>
<span>Preferred</span>
</div>
<div class="flex items-center gap-2">
<div class="w-4 h-4 rounded-sm border border-blue-400 bg-blue-100 dark:bg-blue-800/50"></div>
<span>Extra Legroom</span>
</div>
</div>
<div class="relative bg-slate-50 dark:bg-slate-900/50 rounded-2xl p-8 overflow-hidden min-h-[440px]">
<button class="absolute left-4 top-1/2 -translate-y-1/2 z-10 w-10 h-10 rounded-full bg-white dark:bg-slate-800 shadow-md flex items-center justify-center text-slate-400 hover:text-primary transition-colors">
<span class="material-symbols-outlined">chevron_left</span>
</button>
<button class="absolute right-4 top-1/2 -translate-y-1/2 z-10 w-10 h-10 rounded-full bg-white dark:bg-slate-800 shadow-md flex items-center justify-center text-slate-400 hover:text-primary transition-colors">
<span class="material-symbols-outlined">chevron_right</span>
</button>
<div class="flex items-center justify-center h-full">
<div class="relative flex items-center">
<div class="w-32 h-[320px] bg-slate-100 dark:bg-slate-800 border-2 border-slate-200 dark:border-slate-700 plane-nose relative flex items-center justify-center">
<div class="text-slate-300 dark:text-slate-600 font-bold uppercase text-2xl rotate-270 -ml-8">FRONT</div>
<div class="absolute left-4 top-1/4 w-4 h-12 bg-slate-200 dark:bg-slate-700 rounded-full"></div>
<div class="absolute left-4 bottom-1/4 w-4 h-12 bg-slate-200 dark:bg-slate-700 rounded-full"></div>
</div>
<div class="flex gap-4 ml-8">
<div class="flex flex-col gap-4">
<div class="h-6 flex items-center justify-center text-xs font-bold text-slate-400">4</div>
<div class="space-y-2">
<div class="w-8 h-10 bg-blue-100 dark:bg-blue-900/40 border border-blue-200 dark:border-blue-800 rounded flex items-center justify-center text-[10px] font-bold text-blue-400">XL</div>
<div class="w-8 h-10 bg-blue-100 dark:bg-blue-900/40 border border-blue-200 dark:border-blue-800 rounded flex items-center justify-center text-[10px] font-bold text-blue-400">XL</div>
<div class="w-8 h-10 bg-blue-100 dark:bg-blue-900/40 border border-blue-200 dark:border-blue-800 rounded flex items-center justify-center text-[10px] font-bold text-blue-400">XL</div>
<div class="h-8"></div>
<div class="w-8 h-10 bg-blue-100 dark:bg-blue-900/40 border border-blue-200 dark:border-blue-800 rounded flex items-center justify-center text-[10px] font-bold text-blue-400">XL</div>
<div class="w-8 h-10 bg-blue-100 dark:bg-blue-900/40 border border-blue-200 dark:border-blue-800 rounded flex items-center justify-center text-[10px] font-bold text-blue-400">XL</div>
<div class="w-8 h-10 bg-blue-100 dark:bg-blue-900/40 border border-blue-200 dark:border-blue-800 rounded flex items-center justify-center text-[10px] font-bold text-blue-400">XL</div>
</div>
</div>
<div class="flex flex-col gap-4">
<div class="h-6 flex items-center justify-center text-xs font-bold text-slate-400">5</div>
<div class="space-y-2">
<div class="w-8 h-10 border border-slate-300 bg-white dark:bg-slate-800 rounded-sm"></div>
<div class="w-8 h-10 border border-slate-300 bg-white dark:bg-slate-800 rounded-sm"></div>
<div class="w-8 h-10 border border-slate-300 bg-white dark:bg-slate-800 rounded-sm"></div>
<div class="h-8"></div>
<div class="w-8 h-10 border border-slate-300 bg-white dark:bg-slate-800 rounded-sm"></div>
<div class="w-8 h-10 border border-slate-300 bg-white dark:bg-slate-800 rounded-sm"></div>
<div class="w-8 h-10 border border-slate-300 bg-white dark:bg-slate-800 rounded-sm"></div>
</div>
</div>
<div class="flex flex-col gap-4">
<div class="h-6 flex items-center justify-center text-xs font-bold text-slate-400">6</div>
<div class="space-y-2">
<div class="w-8 h-10 border border-blue-200 bg-blue-50 dark:bg-blue-900/20 rounded-sm"></div>
<div class="w-8 h-10 border border-blue-200 bg-blue-50 dark:bg-blue-900/20 rounded-sm"></div>
<div class="w-8 h-10 border border-blue-200 bg-blue-50 dark:bg-blue-900/20 rounded-sm"></div>
<div class="h-8"></div>
<div class="w-8 h-10 border border-blue-200 bg-blue-50 dark:bg-blue-900/20 rounded-sm"></div>
<div class="w-8 h-10 border border-blue-200 bg-blue-50 dark:bg-blue-900/20 rounded-sm"></div>
<div class="w-8 h-10 border border-blue-200 bg-blue-50 dark:bg-blue-900/20 rounded-sm"></div>
</div>
</div>
<div class="flex flex-col gap-4">
<div class="h-6 flex items-center justify-center text-xs font-bold text-slate-400">7</div>
<div class="space-y-2">
<div class="w-8 h-10 border border-blue-200 bg-blue-50 dark:bg-blue-900/20 rounded-sm"></div>
<div class="w-8 h-10 border border-blue-200 bg-blue-50 dark:bg-blue-900/20 rounded-sm"></div>
<div class="w-8 h-10 border border-blue-200 bg-blue-50 dark:bg-blue-900/20 rounded-sm"></div>
<div class="h-8"></div>
<div class="w-8 h-10 border border-blue-200 bg-blue-50 dark:bg-blue-900/20 rounded-sm"></div>
<div class="w-8 h-10 border border-blue-200 bg-blue-50 dark:bg-blue-900/20 rounded-sm"></div>
<div class="w-8 h-10 border border-blue-200 bg-blue-50 dark:bg-blue-900/20 rounded-sm"></div>
</div>
</div>
<div class="flex flex-col gap-4 ml-4">
<div class="h-6"></div>
<div class="space-y-2 text-xs font-bold text-slate-400 flex flex-col items-center">
<div class="h-10 flex items-center">A</div>
<div class="h-10 flex items-center">B</div>
<div class="h-10 flex items-center">C</div>
<div class="h-8 flex items-center"></div>
<div class="h-10 flex items-center">D</div>
<div class="h-10 flex items-center">E</div>
<div class="h-10 flex items-center">F</div>
</div>
</div>
</div>
</div>
</div>
</div>
<div class="mt-8 flex flex-wrap gap-4 items-center min-h-[44px]">
<span class="text-sm text-slate-400 italic">Please select a seat from the map above</span>
</div>
</div>
<div class="px-6 py-6 border-t border-slate-100 dark:border-slate-700 flex justify-between items-center bg-slate-50/50 dark:bg-slate-900/20">
<div class="flex items-baseline gap-2">
<span class="text-2xl font-extrabold text-primary">
    ₹<?php echo number_format($flight['price']); ?>
</span>
<span class="text-sm text-slate-300 line-through">₹0</span>
</div>
<button class="bg-primary hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-xl shadow-lg shadow-blue-500/20 flex items-center gap-2 transition-all active:scale-95">
                    Meal Selection
                    <span class="material-symbols-outlined text-xl">chevron_right</span>
</button>
</div>
</div>
</div>
</main>
<div class="fixed bottom-6 right-6">
<button class="w-12 h-12 rounded-full bg-white dark:bg-slate-800 shadow-xl border border-slate-200 dark:border-slate-700 flex items-center justify-center text-slate-600 dark:text-blue-400 transition-colors" onclick="document.documentElement.classList.toggle('dark')">
<span class="material-symbols-outlined">dark_mode</span>
</button>
</div>

</body></html>