<?php
include "db.php";

// GET booking_id safely
$booking_id = $_GET['booking_id'] ?? '';

if (empty($booking_id)) {
    die("Invalid access!");
}

// FETCH booking + flight details
$stmt = $conn->prepare("
SELECT b.*, f.*
FROM bookings b
JOIN flights f ON b.flight_id = f.id
WHERE b.booking_id = ?
");

if (!$stmt) {
    die("Query error: " . $conn->error);
}

$stmt->bind_param("s", $booking_id);
$stmt->execute();

$result = $stmt->get_result();
$data = $result->fetch_assoc();
// FETCH seat + meal from passenger_seats
$seat_stmt = $conn->prepare("
SELECT seat_number, meal, passenger_name
FROM passenger_seats
WHERE booking_id = ?
");

$seat_stmt->bind_param("s", $booking_id);
$seat_stmt->execute();
$seat_result = $seat_stmt->get_result();
$seats = [];
$passenger_name = $data['passenger_name']; // default

while($row = $seat_result->fetch_assoc()){
    if(!empty($row['seat_number'])){
        $seats[] = $row['seat_number'];
    }
    

    // override if exists
    if(!empty($row['passenger_name'])){
        $passenger_name = $row['passenger_name'];
    }
}
// FETCH meals from passenger_meals table
$meal_stmt = $conn->prepare("
SELECT meal_name 
FROM passenger_meals 
WHERE booking_id = ?
");

$meal_stmt->bind_param("s", $booking_id);
$meal_stmt->execute();

$meal_result = $meal_stmt->get_result();

$meals = [];

while($row = $meal_result->fetch_assoc()){
    $meals[] = $row['meal_name'];
}

// Convert to string
$seat = !empty($seats) ? implode(", ", $seats) : "Not Selected";
$meal = !empty($meals) ? implode(", ", $meals) : "Not Selected";



if (!$data) {
    die("Ticket not found!");
}

// VARIABLES
$pnr = strtoupper(substr(md5($booking_id), 0, 6));
$ticket_no = $booking_id;

// TIME CALCULATION
$start = strtotime($data['departure_time']);
$end   = strtotime($data['arrival_time']);

$duration = $end - $start;
if ($duration < 0) $duration += 86400;

$hours = floor($duration / 3600);
$minutes = floor(($duration % 3600) / 60);
$total_amount = $data['total_amount']; // from bookings
$base_fare = $data['price'];           // from flights
$taxes = $total_amount - $base_fare;

// safety
if ($taxes < 0) $taxes = 0;
?>
<!DOCTYPE html>

<html lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Aviora Digital Ticket - 250328349902</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<style data-purpose="typography">
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
    body {
      font-family: 'Inter', sans-serif;
      color: #1a1a1a;
      background-color: #f3f4f6;
    }
    .ticket-container {
      width: 794px; /* Standard A4 width equivalent for digital view */
      margin: 2rem auto;
      background: #ffffff;
      padding: 2.5rem;
      box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    .text-xxs {
      font-size: 0.65rem;
    }
    .text-gray-custom {
      color: #666666;
    }
  </style>
<style data-purpose="layout-utilities">
    .dashed-border-b {
      border-bottom: 1px dashed #e5e7eb;
    }
    .solid-border-b {
      border-bottom: 1px solid #000;
    }
    .table-cell-padding {
      padding: 12px 16px;
    }
  </style>
</head>
<body>
<!-- BEGIN: TicketContainer -->
<main class="ticket-container" id="printable-ticket">
<!-- BEGIN: Header -->
<header class="flex justify-between items-end mb-4">
<div data-purpose="logo-and-id">
<h1 class="text-4xl font-bold tracking-tighter" style="font-family: sans-serif;">ticket</h1>
<p class="mt-2 text-sm font-medium">Trip ID : <span class="font-bold"><?php echo $ticket_no; ?></span></p>
</div>
<div class="flex items-center gap-2">
<img src="images/logo.png" alt="Aviora Logo" class="h-10">
</div>
</header>
<!-- END: Header -->
<!-- BEGIN: RouteHeader -->
<section class="solid-border-b pb-1 mb-6 flex justify-between items-baseline">
<h2 class="text-xl font-bold"><?php echo $data['from_city']; ?> to <?php echo $data['to_city']; ?></h2>
<span class="text-sm font-semibold"><?php echo date("D, d M Y", strtotime($data['flight_date'])); ?></span>
</section>
<!-- END: RouteHeader -->
<!-- BEGIN: FlightDetails -->
<section class="grid grid-cols-12 gap-4 mb-6" data-purpose="flight-info-grid">
<!-- Airline & Fare Info -->
<div class="col-span-3">
<p class="font-bold text-sm"><?php echo $data['airline']; ?></p>
<p class="text-xs text-gray-custom"><?php echo $data['flight_no']; ?></p>
<p class="text-xs text-gray-custom mt-2">Fare type: <span class="text-black font-medium">ECO VALUE</span></p>
</div>
<!-- Departure Info -->
<div class="col-span-4 text-right pr-4 border-r border-gray-200">
<p class="text-lg font-bold">
    <?php echo $data['from_city']; ?> 
    <?php echo date("H:i", strtotime($data['departure_time'])); ?>
</p>
<p class="text-xs font-semibold"><?php echo date("D, d M Y", strtotime($data['flight_date'])); ?></p>
<p class="text-xxs text-gray-custom leading-tight mt-1"><?php echo $data['from_city']; ?> Terminal <?php echo $data['departure_terminal']; ?></p>
</div>
<!-- Duration & Class -->
<div class="col-span-1 flex flex-col items-center justify-center">
<div class="text-gray-400">
<svg fill="currentColor" height="16" viewbox="0 0 16 16" width="16" xmlns="http://www.w3.org/2000/svg"><path d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71V3.5z"></path><path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0z"></path></svg>
</div>
<p class="text-xxs font-bold whitespace-nowrap"><?php echo $hours . "h " . $minutes . "m"; ?></p>
<p class="text-xxs text-gray-custom"><?php echo $data['cabin_class']; ?></p>
</div>
<!-- Arrival Info -->
<div class="col-span-4 pl-4 border-l border-gray-200">
<p class="text-lg font-bold"><?php echo date("H:i", strtotime($data['arrival_time'])); ?> <?php echo $data['to_city']; ?></p>
<p class="text-xs font-semibold">
<?php echo date("D, d M Y", strtotime($data['flight_date'])); ?>
</p>
<p class="text-xxs text-gray-custom leading-tight mt-1"><?php echo $data['to_city']; ?> Terminal <?php echo $data['arrival_terminal']; ?></p>
</div>
</section>
<!-- END: FlightDetails -->
<!-- BEGIN: SpecificBookingInfo -->
<section class="space-y-1 mb-8">
<p class="text-xs text-gray-custom">Baggage (per Adult/Child) - <span class="text-black font-bold">Check-in: 25kg, Cabin: 7kg</span></p>
<p class="text-xs text-gray-custom">
Meals booked - 
<span class="text-black font-bold"><?php echo $meal; ?></span>
</p>

<p class="text-xs text-gray-custom">
Seats - 
<span class="text-black font-bold"><?php echo $seat; ?></span>
</p>
<p class="text-xs font-medium mt-4">Your selected seat and meal options have been successfully confirmed.</p>
</section>
<!-- END: SpecificBookingInfo -->
<!-- BEGIN: TravelersTable -->
<section class="mb-6">
<table class="w-full border-collapse border border-gray-300 text-xs">
<thead>
<tr class="bg-gray-50 border-b border-gray-300 font-bold uppercase tracking-wider">
<th class="text-left table-cell-padding border-r border-gray-300 w-1/2">TRAVELLERS</th>
<th class="text-center table-cell-padding border-r border-gray-300">AIRLINE PNR</th>
<th class="text-center table-cell-padding">TICKET NO.</th>
</tr>
</thead>
<tbody>
<tr>
<td class="table-cell-padding border-r border-gray-300">
<div class="flex items-center justify-between">
<div class="flex items-center gap-2">
<svg fill="currentColor" height="14" viewbox="0 0 16 16" width="14" xmlns="http://www.w3.org/2000/svg"><path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H3zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"></path></svg>
<span class="font-bold"><?php echo $passenger_name; ?></span>
</div>
<!-- Barcode Placeholder -->
<div class="h-6 flex items-center">
<div class="w-20 h-5 bg-[url('https://placehold.co/100x30/000000/FFFFFF?text=||||||||||||||')] bg-repeat-x bg-contain"></div>
</div>
</div>
</td>
<td class="text-center font-bold table-cell-padding border-r border-gray-300"><?php echo $pnr; ?></td>
<td class="text-center font-bold table-cell-padding"><?php echo $ticket_no; ?></td>
</tr>
</tbody>
</table>
</section>
<!-- END: TravelersTable -->
<!-- BEGIN: TipsAndPolicy -->
<section class="text-[10px] leading-relaxed border-t border-gray-100 pt-2 mb-8">
<p class="font-bold mb-2">TIP: <span class="font-normal italic">Cross-pack with a travel companion. That way, if the airline loses your luggage, you'll still have half the clothes you need for the week.</span></p>
<div data-purpose="trip-policy-list">
<p class="font-bold uppercase mb-1">ABOUT THIS TRIP</p>
<ul class="list-disc ml-4 space-y-0.5 text-gray- custom">
<li>Note: Except for medical devices, electronic devices which are larger than a cell phone/smart phone cannot be carried in the cabin of the aircraft.</li>
<li>Note: Only cell phones of dimension Length: 16cm x Width: 9.3cm x Depth: 1.5cm are allowed in the cabin baggage. Please carry all other electronic equipment inside check-in baggage.</li>
<li>Use your Trip ID for all communication with Aviora about this booking</li>
<li>Please reach the airport 4 hours before the departure time. Check-in counters at the airport close 2 hours before departure</li>
<li>Your carry-on baggage shouldn't weigh more than 7kgs</li>
<li>Carry photo identification, you will need it as proof of identity while checking-in</li>
<li>If cancellation or amendment is done, Aviora will charge Rs. 700/- per passenger per flight.</li>
<li>Kindly ensure that you have the relevant visa, immigration clearance and travel with a passport, with a validity of at least 6 months.</li>
<li>For hassle free processing, cancel/amend your tickets with Aviora instead of doing so directly with Airline</li>
</ul>
</div>
</section>
<!-- END: TipsAndPolicy -->
<!-- BEGIN: FareBreakup -->
<section class="mb-10 w-64 ml-0">
<h3 class="font-bold text-xs uppercase mb-3 border-b border-gray-200 pb-1">FARE BREAKUP</h3>
<div class="text-xs space-y-1">
<div class="flex justify-between">
    <span class="text-gray-custom">Base Fare:</span>
    <span><span class="text-[9px] mr-1">Rs.</span><?php echo number_format($base_fare); ?></span>
</div>

<div class="flex justify-between">
    <span class="text-gray-custom">Taxes and Fees:</span>
    <span><span class="text-[9px] mr-1">Rs.</span><?php echo number_format($taxes); ?></span>
</div>

<div class="flex justify-between font-bold border-t border-gray-100 pt-1 mt-1">
    <span>Total Fare:</span>
    <span><span class="text-[9px] mr-1">Rs.</span><?php echo number_format($total_amount); ?></span>
</div>
</div>
</section>
<button onclick="window.print()" class="bg-black text-white px-4 py-2 rounded">
Download Ticket
</button>
<!-- END: FareBreakup -->
<!-- BEGIN: Footer -->
<footer class="mt-auto">
<div class="border border-gray-300 p-3 rounded flex items-center mb-6">
<div class="bg-gray-100 p-2 rounded-full mr-4">
<svg fill="currentColor" height="18" viewbox="0 0 16 16" width="18" xmlns="http://www.w3.org/2000/svg"><path d="M8 1a5 5 0 0 0-5 5v1h1a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V6a6 6 0 1 1 12 0v5a2 2 0 0 1-2 2h-1a.5.5 0 0 1 0-1h1a1 1 0 0 0 1-1V6a5 5 0 0 0-5-5z"></path></svg>
</div>
<div>
<p class="font-bold text-sm">Manage bookings online</p>
<p class="text-xs">Visit <span class="text-blue-600 font-medium">aviora.com/support</span></p>
</div>
</div>
<div class="flex justify-center items-center gap-12 text-xs font-bold text-gray-800">
<div class="flex items-center gap-2">
<svg fill="currentColor" height="14" viewbox="0 0 16 16" width="14" xmlns="http://www.w3.org/2000/svg"><path d="M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.568 17.568 0 0 0 4.168 6.608 17.569 17.569 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-.58-.122l-2.19.547a1.745 1.745 0 0 1-1.657-.459L5.482 8.062a1.745 1.745 0 0 1-.46-1.657l.548-2.19a.678.678 0 0 0-.122-.58L3.654 1.328z"></path></svg>
<span>Air India helpline 1860 233 1407</span>
</div>
<div class="flex items-center gap-2">
<div class="w-4 h-4 rounded-full border-2 border-current flex items-center justify-center">
<div class="w-1.5 h-1.5 bg-current rounded-full"></div>
</div>
<span>Need Help? Call +91 9595 333 333</span>
</div>
</div>
</footer>
<!-- END: Footer -->
</main>
<!-- END: TicketContainer -->
</body></html>