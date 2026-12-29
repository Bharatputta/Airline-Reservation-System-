<?php
session_start();

        $conn = mysqli_connect("127.0.0.1", "root", "", "airline_reservation", 3307);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if(!isset($_SESSION['booking_id'])){
    header("Location: payment.php");
    exit();
}

$booking_id = $_SESSION['booking_id'];

// ✅ FETCH BOOKING
$stmt = $conn->prepare("
SELECT b.*, f.departure_time, f.arrival_time, f.cabin_class, f.distance
FROM bookings b
JOIN flights f ON b.flight_id = f.id
WHERE b.booking_id = ?
");

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param("s", $booking_id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if(!$data){
    die("No booking found!");
}

$seat_stmt = $conn->prepare("
SELECT seat_number FROM passenger_seats WHERE booking_id = ?
");
$seat_stmt->bind_param("s", $booking_id);
$seat_stmt->execute();
$seat_result = $seat_stmt->get_result();

$seats = [];
while($row = $seat_result->fetch_assoc()){
    $seats[] = $row['seat_number'];
}

$seat = !empty($seats) ? implode(", ", $seats) : "Not Selected";

// ✅ AFTER FETCH
$departure_time = $data['departure_time'];
$arrival_time   = $data['arrival_time'];
$cabin_class    = $data['cabin_class'];
$distance       = $data['distance'];

$start = strtotime($departure_time);
$end   = strtotime($arrival_time);
$duration = ($end - $start) / 60;
if($duration < 0) $duration += 1440;

$hours = floor($duration / 60);
$minutes = $duration % 60;

$duration = "{$hours}h {$minutes}m";
// ✅ FETCH PAYMENT
$payment_stmt = $conn->prepare("SELECT * FROM payments WHERE booking_id = ?");
$payment_stmt->bind_param("s", $booking_id);
$payment_stmt->execute();
$payment_result = $payment_stmt->get_result();
$payment = $payment_result->fetch_assoc();

// DATA
$passenger_name = $data['passenger_name'];
$from_city = $data['from_city'];
$to_city = $data['to_city'];
$total_amount = $data['total_amount'];
?>
<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;family=Manrope:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            colors: {
              "primary-fixed-dim": "#b9c3ff",
              "surface-tint": "#0745ed",
              "surface-container-low": "#f8f9fb",
              "on-tertiary-fixed-variant": "#334155",
              "on-primary-fixed-variant": "#0034bf",
              "surface-variant": "#f8fafc",
              "tertiary-fixed-dim": "#e2e8f0",
              "on-primary-fixed": "#001356",
              "on-surface-variant": "#475569",
              "tertiary-fixed": "#f1f5f9",
              "inverse-on-surface": "#f1f5f9",
              "on-secondary-fixed-variant": "#334155",
              "primary-container": "#0745ed1a",
              "outline-variant": "#e2e8f0",
              "on-surface": "#0f1523",
              "surface-container": "#f1f3f7",
              "inverse-primary": "#b9c3ff",
              "tertiary-container": "#334155",
              "tertiary": "#0f172a",
              "surface-dim": "#f5f6f8",
              "on-error-container": "#4c0519",
              "secondary": "#475569",
              "secondary-container": "#f1f5f9",
              "on-tertiary": "#ffffff",
              "error": "#e11d48",
              "outline": "#cbd5e1",
              "surface-bright": "#ffffff",
              "on-tertiary-container": "#f8fafc",
              "secondary-fixed": "#e2e8f0",
              "on-error": "#ffffff",
              "on-primary": "#ffffff",
              "surface": "#ffffff",
              "on-tertiary-fixed": "#0f172a",
              "secondary-fixed-dim": "#cbd5e1",
              "primary-fixed": "#dde1ff",
              "on-background": "#0f1523",
              "surface-container-high": "#e8ebf0",
              "on-secondary": "#ffffff",
              "on-primary-container": "#0745ed",
              "surface-container-lowest": "#ffffff",
              "surface-container-highest": "#dfe3e9",
              "primary": "#0745ed",
              "on-secondary-container": "#1e293b",
              "error-container": "#fff1f2",
              "background": "#f5f6f8",
              "inverse-surface": "#1e293b",
              "on-secondary-fixed": "#0f172a"
            },
            fontFamily: {
              "headline": ["Plus Jakarta Sans"],
              "body": ["Manrope"],
              "label": ["Manrope"]
            },
            borderRadius: {"DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px"},
          },
        },
      }
    </script>
<style>
      .material-symbols-outlined {
        font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
      }
      .editorial-gap { gap: 2.5rem; }
      .aura-glow { box-shadow: 0 10px 15px -3px rgba(7, 69, 237, 0.2); }
.circle {
  stroke: #0745ed;
  stroke-width: 3;
  stroke-dasharray: 157;
  stroke-dashoffset: 157;
  animation: drawCircle 0.6s ease-out forwards;
}

.check {
  stroke: #0745ed;
  stroke-width: 3;
  stroke-linecap: round;
  stroke-linejoin: round;
  stroke-dasharray: 48;
  stroke-dashoffset: 48;
  animation: drawCheck 0.4s ease-out 0.6s forwards;
}

@keyframes drawCircle {
  to { stroke-dashoffset: 0; }
}

@keyframes drawCheck {
  to { stroke-dashoffset: 0; }
}
</style>
</head>
<body class="bg-background font-body text-on-surface flex flex-col min-h-screen">
<!-- TopNavBar -->
<header class="fixed top-0 w-full z-50 bg-white/80 dark:bg-slate-900/80 backdrop-blur-md border-b border-slate-200/50 dark:border-slate-800/50 shadow-sm">
<nav class="flex justify-between items-center w-full px-6 py-4 max-w-8xl mx-auto">
<div class="flex items-center gap-2">
<img src="images/logo.png" alt="Aviora Logo" class="h-10">
</div>
<div class="hidden md:flex gap-6 items-center">
<a class="text-slate-600 dark:text-slate-400 hover:text-[#0745ed] transition-colors font-headline font-bold tracking-tight" href="#">Flights</a>
<a class="text-slate-600 dark:text-slate-400 hover:text-[#0745ed] transition-colors font-headline font-bold tracking-tight" href="#">Discover</a>
<a class="text-slate-600 dark:text-slate-400 hover:text-[#0745ed] transition-colors font-headline font-bold tracking-tight" href="#">Check-in</a>
<a class="text-[#0745ed] dark:text-[#3d72ff] border-b-2 border-[#0745ed] pb-1 font-headline font-bold tracking-tight" href="#">My Trips</a>
</div>
<div class="flex items-center gap-4">
<button class="p-2 rounded-full hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-all duration-200 text-slate-600">
<span class="material-symbols-outlined" data-icon="notifications">notifications</span>
</button>
<?php include "header.php"; ?>
</div>
</nav>
</header>
<main class="flex-grow pt-32 pb-20 px-6">
<div class="max-w-4xl mx-auto">
<!-- Success Hero Section -->
<div class="text-center mb-12">
<div class="flex justify-center mb-6">
    <svg class="w-20 h-20" viewBox="0 0 52 52">
        <circle class="circle" cx="26" cy="26" r="25" fill="none"/>
        <path class="check" fill="none" d="M14 27l7 7 16-16"/>
    </svg>
</div>
<h1 class="font-headline text-4xl font-black text-on-surface tracking-tighter mb-2">Booking Successful</h1>
<p class="text-secondary font-medium uppercase tracking-widest text-xs">Reservation Confirmed • Electronic Ticket Issued</p>
<div class="mt-6 inline-block bg-surface-container-high px-6 py-3 rounded-xl border border-outline-variant">
<span class="text-secondary text-xs font-bold uppercase tracking-wider block mb-1">Booking Reference ID</span>
<span class="font-headline text-xl font-bold text-on-surface">
<?php echo $booking_id; ?>
</span>
</div>
</div>
<!-- Bento Grid Content -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
<!-- Main Flight Card -->
<div class="md:col-span-2 bg-surface rounded-xl shadow-sm border border-outline-variant overflow-hidden">
<div class="p-8">
<div class="flex justify-between items-start mb-10">
<div>
<h2 class="font-headline text-2xl font-bold text-on-surface">Flight Summary</h2>
<p class="text-secondary text-sm">Economy Class • Aviora Premier Fleet</p>
</div>
<span class="bg-primary text-white text-[10px] font-bold uppercase tracking-widest px-3 py-1 rounded-full">Confirmed</span>
</div>
<div class="flex items-center justify-between mb-12 relative">

<!-- Departure -->
<div class="flex-1 text-left">
    <span class="text-xs font-bold text-secondary uppercase">
        <?php echo $from_city; ?>
    </span>
    <p class="text-xl font-bold">
        <?php echo strtoupper(substr($from_city,0,3)); ?>
    </p>
</div>

<!-- Flight Path -->
<div class="flex-1 flex flex-col items-center px-4">
    <div class="w-full h-[2px] bg-surface-container-highest relative">
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 bg-white px-2">
            <span class="material-symbols-outlined text-primary">flight_takeoff</span>
        </div>
    </div>
    <span class="text-[10px] font-bold text-secondary uppercase tracking-widest mt-4">
        <?php echo $duration; ?>
    </span>
</div>

<!-- Arrival -->
<div class="flex-1 text-right">
    <span class="text-xs font-bold text-secondary uppercase">
        <?php echo $to_city; ?>
    </span>
    <p class="text-xl font-bold">
        <?php echo strtoupper(substr($to_city,0,3)); ?>
    </p>
</div>

</div>
<div class="grid grid-cols-3 gap-8 pt-8 border-t border-outline-variant">

  <!-- Passenger -->
  <div>
    <span class="text-[10px] text-secondary">Passenger</span>
    <p class="font-bold"><?php echo $passenger_name; ?></p>
  </div>

  <!-- Seat -->
  <div class="text-center">
    <span class="text-[10px] text-secondary">Seat</span>
    <p class="font-bold"><?php echo $seat; ?></p>
  </div>

  <!-- Class -->
  <div class="text-right">
    <span class="text-[10px] font-bold text-secondary uppercase tracking-widest block mb-1">Class</span>
    <p class="font-headline font-bold text-on-surface">
        <?php echo $cabin_class; ?> Class
    </p>
  </div>

</div>
</div>
</div>
<!-- Side Action Card -->
<div class="flex flex-col gap-6">
<div class="bg-surface rounded-xl shadow-sm border border-outline-variant p-6 flex flex-col justify-between">
<div>
<span class="text-[10px] font-bold text-secondary uppercase tracking-widest block mb-4">Quick Actions</span>
<div class="space-y-3">
<a href="ticket.php?booking_id=<?php echo $booking_id; ?>"
class="w-full bg-primary text-on-primary font-headline font-bold py-4 rounded-xl aura-glow flex items-center justify-center gap-2 hover:opacity-90 transition-all active:scale-95 text-center">
    <span class="material-symbols-outlined text-xl">download</span>
    Download Ticket
</a>
</div>
</div>
<a href="dashboard.php" class="mt-8 text-center text-primary font-headline text-sm font-bold hover:underline">
    Go to Dashboard
</a>
</div>
<div class="bg-surface-variant rounded-xl border border-outline-variant p-6 relative overflow-hidden">
<div class="relative z-10">
<span class="text-[10px] font-bold text-secondary uppercase tracking-widest block mb-2">Upgrade Option</span>
<h3 class="font-headline font-bold text-on-surface text-lg leading-tight mb-4">Elevate to Business Class</h3>
<button class="text-primary font-headline font-bold text-xs uppercase tracking-widest flex items-center gap-1 group">
                                Learn More 
                                <span class="material-symbols-outlined text-sm group-hover:translate-x-1 transition-transform">arrow_forward</span>
</button>
</div>
<div class="absolute -bottom-6 -right-6 opacity-10 rotate-12">
<span class="material-symbols-outlined text-8xl" data-icon="workspace_premium">workspace_premium</span>
</div>
</div>
</div>
</div>
<!-- Destinations Teaser (Bento Extension) -->
<div class="mt-12 grid grid-cols-1 md:grid-cols-4 gap-6">
<div class="md:col-span-4">
<h3 class="font-headline text-lg font-bold text-on-surface mb-6">Complete Your Trip</h3>
</div>
<div class="group cursor-pointer relative h-48 rounded-xl overflow-hidden shadow-sm">
<img class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" data-alt="high-end luxury hotel room with panoramic city view at night and warm ambient lighting" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCoK8FqqNeeqCmdo6KrMpyRLeu40F-gqp47IDytnmtg2Fa14n_aTNY7EKKijGtlYKoQTyNseTdX-edgPRq5Gl8Qfq9D7nJck6uzIWUJ3x6rBrYqMwN3wP9qDEibeCG-8HQ0mOJhzNVZwMjIZhZGJyUyoDE4xh0Q2s54jiMci0nL_2VextQSLH78To7_iPniNeSLcY8xTFNri4D4wmMA2kFf-TP9LdmKRB_tq0GfutHeOsfEGqHJUs3CDZuV85Cp7uDVqhVvvTuS9MKM"/>
<div class="absolute inset-0 bg-gradient-to-t from-on-surface/80 to-transparent"></div>
<div class="absolute bottom-4 left-4">
<p class="text-white font-headline font-bold text-sm">Luxury Hotels</p>
<p class="text-white/70 text-[10px] uppercase font-bold tracking-widest">Exclusive Rates</p>
</div>
</div>
<div class="group cursor-pointer relative h-48 rounded-xl overflow-hidden shadow-sm">
<img class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" data-alt="sleek modern car driving through a scenic coastal road with blue ocean in the background" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCR4zLxOzhdRyqfHnkxRLjp_IRRL_fAxhrSO3RPNstuRNT6UbPkwdv58o_1_npj8pi_OcL0U21EO2o3Mr67rf7SdiL83h8AG4mZNpscYEvXGikOKYjAFH6cGQfCl8PvJNdoOZct4I9HaGznO1eQiDIFhhhCqgbtHp1UaSDZc20Y6gK8VodMlR94bRn6Gvl5jHLG9yVx5rhwjqxmoc_fBUF9ZGT-htPbtU5BcHiWrki5Xe01Ab-XLfhI6lzFsbiQtFA_avon2mC_DUoy"/>
<div class="absolute inset-0 bg-gradient-to-t from-on-surface/80 to-transparent"></div>
<div class="absolute bottom-4 left-4">
<p class="text-white font-headline font-bold text-sm">Car Rentals</p>
<p class="text-white/70 text-[10px] uppercase font-bold tracking-widest">Premium Fleet</p>
</div>
</div>
<div class="group cursor-pointer relative h-48 rounded-xl overflow-hidden shadow-sm">
<img class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" data-alt="aerial view of tropical island resort with overwater bungalows and turquoise water" src="https://lh3.googleusercontent.com/aida-public/AB6AXuA9GWuFTU_DqIj2UveVQ0vjJ30FjqH-ceskN2g_vEdNNRrqo_9aiAQY75o4Py-pOMD7qZDR3in341kOTZIOec5gHBDvB2sl2QO9FWff6zAG8-OyrlD6HycVFLIw86vggh0N1xd9UoXAepE14p-hjNWGaMn6nOMtz3CdLkaqYIVqelRFIGSgsjwoYQDhq8MZGP9oE2QV2JrL4Mw_xgQT91GMc-JkuAC4jfXpIutigd8xlLyFGjPTRS9B24Zyy_jB1R_XaweuLKBZ05B4"/>
<div class="absolute inset-0 bg-gradient-to-t from-on-surface/80 to-transparent"></div>
<div class="absolute bottom-4 left-4">
<p class="text-white font-headline font-bold text-sm">Excursions</p>
<p class="text-white/70 text-[10px] uppercase font-bold tracking-widest">Local Guide</p>
</div>
</div>
<div class="group cursor-pointer relative h-48 rounded-xl overflow-hidden shadow-sm border border-outline-variant bg-surface-container flex flex-col items-center justify-center text-center p-6">
<span class="material-symbols-outlined text-primary mb-2" data-icon="support_agent">support_agent</span>
<p class="font-headline font-bold text-on-surface text-sm">Need Help?</p>
<p class="text-on-surface-variant text-[10px] uppercase font-bold tracking-widest">24/7 Concierge</p>
</div>
</div>
</div>
</main>
<!-- Footer -->
<footer class="w-full mt-auto bg-[#f5f6f8] dark:bg-slate-950 border-t border-slate-200 dark:border-slate-800">
<div class="flex flex-col md:flex-row justify-between items-center w-full px-8 py-12 max-w-8xl mx-auto gap-6">
<div class="flex flex-col gap-2">
<span class="text-lg font-bold text-slate-900 dark:text-slate-100 font-headline">Aviora</span>
<p class="font-['Manrope'] text-sm text-slate-500 dark:text-slate-400">© 2024 Aviora Airlines. Precision in Every Journey.</p>
</div>
<div class="flex flex-wrap justify-center gap-6">
<a class="font-['Manrope'] text-sm text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-slate-100 transition-colors" href="#">Privacy Policy</a>
<a class="font-['Manrope'] text-sm text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-slate-100 transition-colors" href="#">Terms of Service</a>
<a class="font-['Manrope'] text-sm text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-slate-100 transition-colors" href="#">Help Center</a>
<a class="font-['Manrope'] text-sm text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-slate-100 transition-colors" href="#">Contact Us</a>
<a class="font-['Manrope'] text-sm text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-slate-100 transition-colors" href="#">Sustainability</a>
</div>
</div>
</footer>
</body></html>