<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$booking = null;

// ✅ DB Connection
$conn = mysqli_connect("127.0.0.1", "root", "", "airline_reservation", 3307);

if (!$conn) {
    die("DB Error: " . mysqli_connect_error());
}

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $ref = $_POST['booking_reference'];
    $name = $_POST['last_name'];

    $stmt = $conn->prepare("
    SELECT b.*, f.flight_no 
    FROM bookings b
    JOIN flights f ON b.flight_id = f.id
    WHERE b.booking_id = ?
    AND LOWER(b.passenger_name) LIKE CONCAT('%', LOWER(?), '%')
");

    $stmt->bind_param("ss", $ref, $name);
    $stmt->execute();

    $result = $stmt->get_result();

    if($result->num_rows > 0){
        $booking = $result->fetch_assoc();
    }
}
$user_id = $_SESSION['user_id'];

$user_id = (int)$_SESSION['user_id'];

$flights = $conn->query("
    SELECT b.*, f.flight_no 
    FROM bookings b
    JOIN flights f ON b.flight_id = f.id
    WHERE b.user_id = $user_id
    ORDER BY b.booking_date DESC
");
?>

<!DOCTYPE html>
<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Aviora - Check-in</title>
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
<a href="check-in.php" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-primary/10 text-primary font-bold transition-all">
<span class="material-symbols-outlined">how_to_reg</span>
<span class="text-sm">Check-in</span>
</a>
<a href="rewards.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 transition-all group">
<span class="material-symbols-outlined group-hover:text-primary">card_giftcard</span>
<span class="text-sm font-semibold">Rewards</span>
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
<h2 class="text-xl font-bold text-slate-800 dark:text-white">Online Check-in</h2>
<p class="text-xs text-slate-500 font-medium">Find your booking to check-in and get your boarding pass</p>
</div>
<div class="flex items-center gap-6">
<div class="flex items-center gap-3 border-r border-slate-200 dark:border-slate-800 pr-6">
<button class="p-2.5 text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-full relative transition-all">
<span class="material-symbols-outlined">notifications</span>
</button>
</div>
<?php include "header.php"; ?>
</header>
<div class="p-8 flex-1 flex flex-col max-w-5xl mx-auto w-full space-y-8">
<div class="bg-white dark:bg-slate-900 rounded-2xl p-8 border border-slate-200 dark:border-slate-800 shadow-sm">
<form method="POST" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-end">
    <!-- Booking Reference -->
    <div class="space-y-2">
        <label class="text-[11px] font-bold text-slate-400 uppercase tracking-wider ml-1">
            Booking Reference
        </label>
        <div class="relative">
            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-xl">
                confirmation_number
            </span>
            <input 
                name="booking_reference"
                class="w-full bg-slate-50 dark:bg-slate-800 border-none rounded-xl py-3.5 pl-12 pr-4 text-sm focus:ring-2 focus:ring-primary/20 transition-all" 
                placeholder="e.g. AX7Y9L" 
                type="text"
                required
            />
        </div>
    </div>

    <!-- Last Name -->
    <div class="space-y-2">
        <label class="text-[11px] font-bold text-slate-400 uppercase tracking-wider ml-1">
            Last Name
        </label>
        <div class="relative">
            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-xl">
                person
            </span>
            <input 
                name="last_name"
                class="w-full bg-slate-50 dark:bg-slate-800 border-none rounded-xl py-3.5 pl-12 pr-4 text-sm focus:ring-2 focus:ring-primary/20 transition-all" 
                placeholder="Enter traveler's last name" 
                type="text"
                required
            />
        </div>
    </div>

    <!-- Submit Button -->
    <div>
        <button 
            type="submit"
            class="w-full bg-primary hover:bg-primary/90 text-white py-3.5 rounded-xl font-bold text-sm shadow-lg shadow-primary/20 transition-all flex items-center justify-center gap-2">
            <span class="material-symbols-outlined text-lg">search</span>
            Retrieve Booking
        </button>
    </div>
</form>
<?php if($flights && $flights->num_rows > 0): ?>
    <div class="mt-6">
        <h3 class="font-bold mb-3">Your Flights ✈️</h3>

        <?php while($row = $flights->fetch_assoc()){ ?>
            <div class="p-4 bg-blue-100 rounded-xl mb-3">
                <p><strong><?php echo $row['from_city']; ?> → <?php echo $row['to_city']; ?></strong></p>
                <p>Flight: <?php echo $row['flight_no']; ?></p>
                <p>Date: <?php echo date("d M Y", strtotime($row['booking_date'])); ?></p>
            </div>
        <?php } ?>
    </div>
<?php endif; ?>

<?php if($booking): ?>
    <div class="mt-6 p-4 bg-green-100 rounded-xl">
        <h3 class="font-bold text-green-700">Booking Found ✅</h3>

        <p>Reference: <?php echo $booking['booking_id']; ?></p>
        <p>Name: <?php echo $booking['passenger_name']; ?></p>
        <p>Flight: <?php echo $booking['from_city']; ?> → <?php echo $booking['to_city']; ?></p>
        <p>Flight No: <?php echo $booking['flight_no']; ?></p>
        <p>Date: <?php echo date("d M Y", strtotime($booking['booking_date'])); ?></p>

        <!-- ✅ CHECK-IN BUTTON -->
        <form method="POST" action="boarding_pass.php">
            <input type="hidden" name="booking_id" value="<?php echo $booking['booking_id']; ?>">

            <button class="mt-3 bg-green-600 text-white px-6 py-2 rounded-xl font-bold">
                Check-in ✅
            </button>
        </form>
    </div>

<?php elseif($_SERVER["REQUEST_METHOD"] == "POST"): ?>
    <div class="mt-6 p-4 bg-red-100 rounded-xl">
        ❌ No booking found
    </div>
<?php endif; ?>
</div>
</div>
<?php if(!$booking): ?>
<div class="flex-1 flex flex-col items-center justify-center py-12 px-8 text-center bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-sm relative overflow-hidden">
<div class="absolute inset-0 opacity-[0.03] dark:opacity-[0.05] pointer-events-none">
<svg class="w-full h-full" preserveAspectRatio="none" viewBox="0 0 100 100">
<defs>
<pattern height="10" id="grid" patternUnits="userSpaceOnUse" width="10">
<path d="M 10 0 L 0 0 0 10" fill="none" stroke="currentColor" stroke-width="0.5"></path>
</pattern>
</defs>
<rect fill="url(#grid)" height="100%" width="100%"></rect>
</svg>
</div>
<?php endif; ?>
<div class="relative z-10 flex flex-col items-center">
<div class="size-24 rounded-full bg-slate-50 dark:bg-slate-800 flex items-center justify-center mb-6 ring-8 ring-slate-50/50 dark:ring-slate-800/50">
<span class="material-symbols-outlined text-5xl text-slate-300">event_busy</span>
</div>
<h3 class="text-2xl font-bold text-slate-800 dark:text-white mb-3">No flights available for check-in</h3>
<p class="text-slate-500 max-w-md text-sm leading-relaxed mb-8">
                            We couldn't find any upcoming flights eligible for online check-in at this moment for your account.
                        </p>
<div class="max-w-md w-full bg-primary/5 border border-primary/10 rounded-2xl p-6 text-left flex gap-4">
<div class="size-10 shrink-0 rounded-full bg-primary/10 flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-xl">info</span>
</div>
<div class="space-y-1">
<p class="text-sm font-bold text-slate-800 dark:text-slate-200">When does check-in open?</p>
<p class="text-xs text-slate-500 leading-relaxed">
                                    Online check-in typically opens <span class="font-bold text-primary">24 hours</span> before your scheduled flight departure and closes 1 hour before takeoff.
                                </p>
</div>
</div>
<div class="mt-10 flex gap-4">
<button class="px-6 py-3 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl font-bold text-sm hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors shadow-sm">
                                Manage My Trips
                            </button>
<button class="px-6 py-3 bg-slate-900 dark:bg-white dark:text-slate-900 text-white rounded-xl font-bold text-sm hover:opacity-90 transition-opacity shadow-lg">
                                Book a New Flight
                            </button>
</div>
</div>
</div>
<div class="flex items-center justify-center gap-8 py-4 border-t border-slate-200 dark:border-slate-800">
<div class="flex items-center gap-2 text-slate-400">
<span class="material-symbols-outlined text-lg">timer</span>
<span class="text-xs font-semibold">24h Check-in</span>
</div>
<div class="flex items-center gap-2 text-slate-400">
<span class="material-symbols-outlined text-lg">qr_code_2</span>
<span class="text-xs font-semibold">Digital Boarding Pass</span>
</div>
<div class="flex items-center gap-2 text-slate-400">
<span class="material-symbols-outlined text-lg">airline_seat_recline_extra</span>
<span class="text-xs font-semibold">Seat Selection</span>
</div>
</div>
</div>
</main>
</div>

</body></html>