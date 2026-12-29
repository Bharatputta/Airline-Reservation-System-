<?php
session_start();

include 'db.php'; // add your DB connection

$user_id = $_SESSION['user_id'];

// Fetch user bookings
$stmt = $conn->prepare("
    SELECT b.booking_id, b.flight_id, b.booking_date, b.total_amount, b.passenger_name,
           f.airline, f.flight_no, f.from_city, f.to_city, f.flight_date, f.departure_time, f.arrival_time
    FROM bookings b
    JOIN flights f ON b.flight_id = f.id
    WHERE b.user_id = ?
    ORDER BY b.booking_date DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$bookings = $stmt->get_result();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Aviora - My Trips</title>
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
<a href="my-trips.php" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-primary/10 text-primary font-bold transition-all">
<span class="material-symbols-outlined">luggage</span>
<span class="text-sm">My Trips</span>
</a>
<a href="check-in.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 transition-all group">
<span class="material-symbols-outlined group-hover:text-primary">how_to_reg</span>
<span class="text-sm font-semibold">Check-in</span>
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
<h2 class="text-xl font-bold text-slate-800 dark:text-white">My Trips</h2>
<p class="text-xs text-slate-500 font-medium">Manage and view your upcoming journeys</p>
</div>
<div class="flex items-center gap-6">
<div class="flex items-center gap-3 border-r border-slate-200 dark:border-slate-800 pr-6">
<button class="p-2.5 text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-full relative transition-all">
<span class="material-symbols-outlined">notifications</span>
</button>
</div>
<?php include "header.php"; ?>
</header>
<div class="flex-1 p-8 flex flex-col items-center justify-start w-full">
<?php if($bookings->num_rows > 0): ?>
    <div class="space-y-4 w-full max-w-4xl">
        <?php while($row = $bookings->fetch_assoc()): ?>
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow p-6 flex flex-col md:flex-row justify-between items-start md:items-center">
                <div>
                    <p class="text-sm text-gray-500">Booking ID: <span class="font-bold text-primary"><?php echo $row['booking_id']; ?></span></p>
                    <p class="text-lg font-bold"><?php echo $row['airline'] . " " . $row['flight_no']; ?></p>
                    <p class="text-sm"><?php echo $row['from_city'] . " → " . $row['to_city']; ?></p>
                    <p class="text-sm text-gray-500">
                        Date: <?php echo date("d M Y", strtotime($row['flight_date'])); ?> |
                        Time: <?php echo date("H:i", strtotime($row['departure_time'])) . " - " . date("H:i", strtotime($row['arrival_time'])); ?>
                    </p>
                    <p class="text-sm">Passenger: <?php echo htmlspecialchars($row['passenger_name']); ?></p>
                </div>
                <div class="mt-4 md:mt-0 flex flex-col md:items-end gap-2">
                    <p class="font-bold text-lg">₹<?php echo number_format($row['total_amount']); ?></p>
                    <a href="ticket.php?booking_id=<?php echo $row['booking_id']; ?>" class="bg-primary text-white px-4 py-2 rounded-lg text-sm flex items-center gap-1">
                        <span class="material-symbols-outlined text-base">download</span> Download E-Ticket
                    </a>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
<?php else: ?>
    <div class="max-w-md w-full text-center space-y-6">
        <div class="relative inline-block">
            <div class="size-24 bg-slate-100 dark:bg-slate-800 rounded-3xl flex items-center justify-center mb-2 mx-auto">
                <span class="material-symbols-outlined text-5xl text-slate-300 dark:text-slate-600">travel_explore</span>
            </div>
            <div class="absolute -bottom-1 -right-1 bg-accent-orange text-white size-8 rounded-full border-4 border-white dark:border-slate-900 flex items-center justify-center">
                <span class="material-symbols-outlined text-lg font-bold">search</span>
            </div>
        </div>
        <h3 class="text-2xl font-bold text-slate-800 dark:text-white mb-2">No trips found</h3>
        <p class="text-slate-500 dark:text-slate-400 text-base leading-relaxed">
            Your itinerary is currently looking a bit empty. Ready to start planning your next great adventure?
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center pt-2">
            <a href="search.php" class="bg-primary hover:bg-primary/90 text-white px-8 py-4 rounded-xl font-bold text-sm shadow-xl transition-all flex items-center justify-center gap-2">
                Book a Flight
            </a>
            <button class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 px-8 py-4 rounded-xl font-bold text-sm hover:bg-slate-50 dark:hover:bg-slate-700 transition-all">
                View Offers
            </button>
        </div>
    </div>
<?php endif; ?>
</div>
<div class="p-8 opacity-20 pointer-events-none">
<div class="flex justify-between items-center border-t border-slate-200 dark:border-slate-800 pt-8">
<div class="flex gap-4">
<div class="h-2 w-16 bg-slate-200 dark:bg-slate-700 rounded-full"></div>
<div class="h-2 w-24 bg-slate-200 dark:bg-slate-700 rounded-full"></div>
<div class="h-2 w-12 bg-slate-200 dark:bg-slate-700 rounded-full"></div>
</div>
<span class="material-symbols-outlined text-4xl text-slate-200 dark:text-slate-700">flight</span>
</div>
</div>
</main>
</div>

</body></html>