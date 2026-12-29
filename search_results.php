<?php
include "db.php";

$_SESSION['passengers'] = $_GET['passengers'] ?? 1;
$from = $_GET['from'] ?? '';
$to = $_GET['to'] ?? '';
$sort = $_GET['sort'] ?? 'price_low';
$page = isset($_GET['page']) && is_numeric($_GET['page']) 
        ? (int)$_GET['page'] 
        : 1;

$stops = $_GET['stops'] ?? [];
$maxPrice = $_GET['max_price'] ?? '';
$departureTime = $_GET['departure_time'] ?? '';
$airlines = $_GET['airlines'] ?? []; 
$adults = $_GET['adults'] ?? 1;
$children = $_GET['children'] ?? 0;
$cabin = $_GET['cabin_class'] ?? 'Economy';
$passengers = $_GET['passengers'] ?? 1;
$depart_date = $_GET['departure_date'] ?? '';
$return_date = $_GET['return_date'] ?? '';       
$trip_type = $_GET['trip_type'] ?? 'oneway';
$selected_return = $_GET['selected_return'] ?? '';

if ($page < 1) $page = 1;

$limit = 5;
$offset = ($page - 1) * $limit;

/* ===============================
   STATS QUERY (Cheapest / Fastest)
================================= */

$stats = $conn->prepare("
SELECT 
MIN(price) as cheapest,
MIN(
    TIMESTAMPDIFF(
        MINUTE,
        CONCAT(flight_date, ' ', departure_time),
        CONCAT(
            DATE_ADD(flight_date, INTERVAL (arrival_time < departure_time) DAY),
            ' ',
            arrival_time
        )
    )
) as fastest
FROM flights
WHERE available_seats > 0
AND from_city = ?
AND to_city = ?
AND flight_date = ?
");

$stats->bind_param("sss", $from, $to, $depart_date);
$stats->execute();
$statResult = $stats->get_result()->fetch_assoc();

$returnFlights = null;

if(!empty($return_date)){
    $returnStmt = $conn->prepare("
        SELECT *,
        TIMESTAMPDIFF(
            MINUTE,
            CONCAT(flight_date, ' ', departure_time),
            CONCAT(
                DATE_ADD(flight_date, INTERVAL (arrival_time < departure_time) DAY),
                ' ',
                arrival_time
            )
        ) AS duration
        FROM flights
        WHERE available_seats > 0
        AND from_city = ?
        AND to_city = ?
        AND flight_date = ?
        ORDER BY price ASC
    ");

    $returnStmt->bind_param("sss", $to, $from, $return_date);
    $returnStmt->execute();
    $returnFlights = $returnStmt->get_result();
}

/* Sorting logic */
switch($sort){

    case 'price_high':
        $order = "price DESC";
        break;

    case 'duration':
        $order = "TIMESTAMPDIFF(
            MINUTE,
            CONCAT(flight_date, ' ', departure_time),
            CONCAT(
                DATE_ADD(flight_date, INTERVAL (arrival_time < departure_time) DAY),
                ' ',
                arrival_time
            )
        ) ASC";
        break;

    case 'best':
        $order = "(price * 0.7 + 
        TIMESTAMPDIFF(
            MINUTE,
            CONCAT(flight_date, ' ', departure_time),
            CONCAT(
                DATE_ADD(flight_date, INTERVAL (arrival_time < departure_time) DAY),
                ' ',
                arrival_time
            )
        ) * 0.3) ASC";
        break;

    default:
        $order = "price ASC";
}

$where = "available_seats > 0 
AND LOWER(from_city) = LOWER(?) 
AND LOWER(to_city) = LOWER(?)"; 
$params = [$from, $to]; 
$types = "ss";

/* Cabin Filter */
$where .= " AND cabin_class = ?";
$params[] = $cabin;
$types .= "s";

/* Date Filter */
if(!empty($depart_date)){
    $where .= " AND flight_date = ?";
    $params[] = $depart_date;
    $types .= "s";
}

/* Stops Filter */
if(!empty($stops)){
    $where .= " AND stops IN (" . implode(',', array_fill(0, count($stops), '?')) . ")";
    foreach($stops as $s){
        $params[] = $s;
        $types .= "i";
    }
}

/* Price Filter */
if(!empty($maxPrice)){
    $where .= " AND price <= ?";
    $params[] = $maxPrice;
    $types .= "i";
}

/* Airlines Filter */
if(!empty($airlines)){
    $where .= " AND airline IN (" . implode(',', array_fill(0, count($airlines), '?')) . ")";
    foreach($airlines as $a){
        $params[] = $a;
        $types .= "s";
    }
}

$sql = "
SELECT *,
TIMESTAMPDIFF(
    MINUTE,
    CONCAT(flight_date, ' ', departure_time),
    CONCAT(
        DATE_ADD(flight_date, INTERVAL (arrival_time < departure_time) DAY),
        ' ',
        arrival_time
    )
) AS duration
 FROM flights
WHERE $where
ORDER BY $order
LIMIT ?, ?
";

$params[] = $offset;
$params[] = $limit;
$types .= "ii";

$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
/* Cabin Price Multiplier */
if($cabin == "Business"){
    $priceMultiplier = 2;
} elseif($cabin == "First"){
    $priceMultiplier = 3;
} else {
    $priceMultiplier = 1;
}
?>
<!DOCTYPE html>
<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Aviora Flight Selection Results</title>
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
              "background-light": "#f6f7f8",
              "background-dark": "#101922",
            },
            fontFamily: {
              "display": ["Plus Jakarta Sans", "sans-serif"]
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
        body {
            font-family: "Plus Jakarta Sans", sans-serif;
        }
    </style>
</head>
<body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100 min-h-screen">
<div class="layout-container flex flex-col min-h-screen">
<header class="sticky top-0 z-50 bg-white dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800 px-6 lg:px-20 py-3 shadow-sm">
<div class="max-w-[1440px] mx-auto flex items-center justify-between">
<div class="flex items-center gap-8">
<div class="flex items-center gap-2">
    <img src="images/logo.png" 
         alt="Aviora Logo" 
         class="h-10 object-contain">
</div>
<nav class="hidden md:flex items-center gap-6">
<a class="text-primary text-sm font-semibold border-b-2 border-primary pb-1" href="#">Flights</a>
<a class="text-slate-600 dark:text-slate-400 text-sm font-medium hover:text-primary transition-colors" href="#">Packages</a>
</nav>
</div>
<div class="flex items-center gap-4">
<button class="hidden lg:flex items-center gap-2 text-slate-600 dark:text-slate-400 text-sm font-medium">
<span class="material-symbols-outlined text-xl">help_outline</span>
                    Support
                </button>
<?php include "header.php"; ?>
</div>
</header>
<div class="bg-white dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800 px-6 lg:px-20 py-4">
<div class="max-w-[1440px] mx-auto flex flex-wrap items-center justify-between gap-4">
<div class="flex flex-col md:flex-row md:items-center gap-4">
<div class="flex items-center gap-3">
<div class="flex flex-col">
<span class="text-xs font-bold text-primary uppercase tracking-wider">Origin</span>
<span class="text-lg font-bold">
    <?php echo htmlspecialchars($from); ?>
</span>
</div>
<span class="material-symbols-outlined text-primary">multiple_stop</span>
<div class="flex flex-col">
<span class="text-xs font-bold text-primary uppercase tracking-wider">Destination</span>
<span class="text-lg font-bold">
    <?php echo htmlspecialchars($to); ?>
</span>
</div>
</div>
<div class="hidden md:block h-10 w-[1px] bg-slate-200 dark:bg-slate-700 mx-2"></div>

<div class="flex items-center gap-4">

    <!-- Travelers -->
    <div class="flex flex-col">
        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">
            Travelers
        </span>
        <span class="text-sm font-semibold">
            <?php echo $adults; ?> Adults
            <?php if($children > 0) echo ", $children Children"; ?>
            , <?php echo $cabin; ?>
        </span>
    </div>

    <!-- Dates -->
    <div class="flex flex-col">
        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">
            Dates
        </span>
        <span class="text-sm font-semibold">
            <?php echo $depart_date; ?>
            <?php if($return_date) echo " - $return_date"; ?>
        </span>
    </div>

</div>
<a href="search.php?from=<?php echo $from; ?>&to=<?php echo $to; ?>"
   class="flex items-center gap-2 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 px-4 py-2 rounded-lg text-sm font-bold transition-all border border-slate-200 dark:border-slate-700">
    <span class="material-symbols-outlined text-sm">edit</span>
    Modify Search
</a></div>
</div>
<main class="flex-1 max-w-[1440px] mx-auto w-full px-6 lg:px-20 py-8">
<div class="grid grid-cols-1 lg:grid-cols-4 gap-8 items-start">
<aside class="lg:col-span-1 space-y-6 lg:sticky lg:top-28">

<form method="GET">
<input type="hidden" name="from" value="<?php echo $from; ?>">
<input type="hidden" name="to" value="<?php echo $to; ?>">

<div class="flex items-center justify-between">
    <h3 class="text-lg font-bold">Filters</h3>
</div>
<button class="text-xs font-bold text-primary uppercase hover:underline">Clear All</button>
<div class="bg-white dark:bg-slate-900 rounded-xl p-5 shadow-sm border border-slate-200 dark:border-slate-800">
<h4 class="text-sm font-bold mb-4 flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-xl">conversion_path</span>
                        Stops
                    </h4>
<div class="space-y-3">
<label class="flex items-center justify-between cursor-pointer group">
<div class="flex items-center gap-3">
<input type="checkbox" name="stops[]" value="0"> 
<span class="text-sm text-slate-700 dark:text-slate-300 group-hover:text-primary transition-colors">Direct</span>
</div>
<span class="text-xs text-slate-400">-</span>
</label>
<label class="flex items-center justify-between cursor-pointer group">
<div class="flex items-center gap-3">
<input type="checkbox" name="stops[]" value="1"> 
<span class="text-sm text-slate-700 dark:text-slate-300 group-hover:text-primary transition-colors">1 Stop</span>
</div>
<span class="text-xs text-slate-400">-</span>
</label>
</div>
</div>
<div class="bg-white dark:bg-slate-900 rounded-xl p-5 shadow-sm border border-slate-200 dark:border-slate-800">

    <h4 class="text-sm font-bold mb-4 flex items-center gap-2">
        <span class="material-symbols-outlined text-primary text-xl">payments</span>
        Price Range
    </h4>

    <!-- Range Slider -->
    <input 
        name="max_price"
        type="range"
        min="2000"
        max="100000"
        step="1000"
        value="<?php echo $_GET['max_price'] ?? 200000; ?>"
        oninput="document.getElementById('priceOutput').innerText = this.value"
        class="w-full h-1.5 bg-slate-200 dark:bg-slate-700 rounded-lg appearance-none cursor-pointer accent-primary mb-2"
    />

    <!-- Min / Max Labels -->
    <div class="flex justify-between text-xs font-bold text-slate-500">
        <span>₹2,000</span>
        <span>₹2,00,000</span>
    </div>

    <!-- Selected Value -->
    <div class="mt-3 text-sm font-semibold text-primary">
        Up to ₹ <span id="priceOutput">
            <?php echo $_GET['max_price'] ?? 200000; ?>
        </span>
    </div>

</div>
<div class="bg-white dark:bg-slate-900 rounded-xl p-5 shadow-sm border border-slate-200 dark:border-slate-800">
<h4 class="text-sm font-bold mb-4 flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-xl">schedule</span>
                        Departure Time
                    </h4>
<div class="grid grid-cols-2 gap-2">
<button class="flex flex-col items-center p-3 rounded-lg border border-slate-200 dark:border-slate-700">
<span class="material-symbols-outlined text-slate-400">light_mode</span>
<span class="text-[10px] font-bold mt-1">Morning</span>
</button>
<button class="flex flex-col items-center p-3 rounded-lg border border-slate-200 dark:border-slate-700">
<span class="material-symbols-outlined text-slate-400">wb_sunny</span>
<span class="text-[10px] font-bold mt-1">Afternoon</span>
</button>
</div>
</div>
<div class="bg-white dark:bg-slate-900 rounded-xl p-5 shadow-sm border border-slate-200 dark:border-slate-800">
<h4 class="text-sm font-bold mb-4 flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-xl">airlines</span>
                        Airlines
                    </h4>
<div class="space-y-3">
<label class="flex items-center gap-3 cursor-pointer group">
<input class="w-4 h-4 rounded text-primary border-slate-300 focus:ring-primary" type="checkbox"/>
<span class="text-sm text-slate-700 dark:text-slate-300">All Airlines</span>
</label>
</div>
<button type="submit" 
class="w-full bg-primary text-white py-2 rounded-lg mt-4">
   Apply Filters
</button>

</form>
</div>
</aside>
<div class="lg:col-span-3 space-y-8">
<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
<a href="?from=<?php echo $from ?>&to=<?php echo $to ?>&departure_date=<?php echo $depart_date ?>&sort=price_low">
<div class="bg-transparent border-2 border-dashed border-slate-300 dark:border-slate-700 p-6 rounded-xl flex flex-col items-center justify-center min-h-[120px]">
<span class="material-symbols-outlined text-xl">savings</span>
    <span>Cheapest</span>
    <div>₹<?php echo number_format($statResult['cheapest'] ?? 0); ?></div>
</div>
</a>
<a href="?from=<?php echo $from ?>&to=<?php echo $to ?>&departure_date=<?php echo $depart_date ?>&sort=duration">
<div class="bg-transparent border-2 border-dashed border-slate-300 dark:border-slate-700 p-6 rounded-xl flex flex-col items-center justify-center min-h-[120px]">
    <span class="material-symbols-outlined text-xl">bolt</span>
    <span>Fastest</span>
    <div><?php echo round(($statResult['fastest'] ?? 0)/60,1); ?>h</div>
</div>
</a>
<a href="?from=<?php echo $from ?>&to=<?php echo $to ?>&departure_date=<?php echo $depart_date ?>&sort=best">
<div class="bg-transparent border-2 border-dashed border-slate-300 dark:border-slate-700 p-6 rounded-xl flex flex-col items-center justify-center min-h-[120px]">
<span class="material-symbols-outlined text-xl">verified</span>
<span>Best Value</span>
</div>
<div>₹<?php echo number_format($bestValue ?? 0); ?></div>
</div>
</a>
<?php if($result->num_rows > 0): ?>
    <h2 class="text-xl font-bold mb-4">
    Departure Flights (<?php echo $from ?> → <?php echo $to ?>)
</h2>

    <?php while($row = $result->fetch_assoc()): ?>
        
        <?php $finalPrice = $row['price']; ?>

        <div class="bg-white dark:bg-slate-900 rounded-2xl p-6 border border-slate-200 dark:border-slate-800 shadow-sm flex justify-between items-center">

            <!-- Airline -->
            <div class="flex items-center gap-4">
                <img src="assests/logos/<?php echo strtolower(str_replace(' ','_',$row['airline'])); ?>.png"
                     class="w-12 h-12 object-contain"
                     onerror="this.onerror=null; this.src='assests/logos/default.png';">
                <div>
                    <p class="font-bold"><?php echo $row['airline']; ?></p>
                    <p class="text-sm text-slate-500"><?php echo $row['flight_no']; ?></p>
                </div>
            </div>

            <!-- Times -->
            <div class="flex items-center gap-12">
                <div>
                    <p class="text-xl font-bold">
                        <?php echo date("H:i", strtotime($row['departure_time'])); ?>
                    </p>
                    <p class="text-xs text-slate-500"><?php echo $row['from_city']; ?></p>
                </div>

                <div class="text-sm text-slate-400 text-center">
                    <?php 
                    $hours = floor($row['duration'] / 60);
                    $minutes = $row['duration'] % 60;
                    echo "{$hours}h {$minutes}m";
                    ?><br>
                    Direct
                </div>

                <div>
                    <p class="text-xl font-bold">
                        <?php echo date("H:i", strtotime($row['arrival_time'])); ?>
                    </p>
                    <p class="text-xs text-slate-500"><?php echo $row['to_city']; ?></p>
                </div>
            </div>

            <!-- Price -->
            <div class="text-right">
                <p class="text-2xl font-bold text-primary">
                    ₹<?php echo number_format($finalPrice); ?>
                </p>
<a href="book_flight.php?
id=<?php echo $row['id']; ?>
&trip_type=<?php echo $_GET['trip_type'] ?? 'oneway'; ?>
&depart_date=<?php echo $depart_date; ?>
&return_date=<?php echo $return_date; ?>
&from=<?php echo urlencode($row['from_city']); ?>
&to=<?php echo urlencode($row['to_city']); ?>
&price=<?php echo $finalPrice; ?>"
class="mt-2 inline-block bg-primary text-white px-9 py-2 rounded-xl text-sm font-bold">
Book
</a>
            </div>

        </div>

    <?php endwhile; ?>

    <?php if(!empty($return_date)): ?>
<h2 class="text-xl font-bold mt-10 mb-4">
    Return Flights (<?php echo $to ?> → <?php echo $from ?>)
</h2>

<?php if($returnFlights && $returnFlights->num_rows > 0): ?>

    <?php while($row = $returnFlights->fetch_assoc()): ?>
        
        <div class="bg-white rounded-2xl p-6 border flex justify-between items-center">

            <div>
                <p class="font-bold"><?php echo $row['airline']; ?></p>
                <p class="text-sm"><?php echo $row['flight_no']; ?></p>
            </div>

            <div>
                <?php echo date("H:i", strtotime($row['departure_time'])); ?>
                →
                <?php echo date("H:i", strtotime($row['arrival_time'])); ?>
            </div>

            <div>
                ₹<?php echo number_format($row['price']); ?>
            </div>
            <a href="?from=<?php echo $from ?>
&to=<?php echo $to ?>
&departure_date=<?php echo $depart_date ?>
&return_date=<?php echo $return_date ?>
&trip_type=<?php echo $_GET['trip_type'] ?? 'round'; ?>
&selected_return=<?php echo $row['id']; ?>"
class="bg-primary text-white px-4 py-2 rounded">
    Select
</a>


        </div>

    <?php endwhile; ?>

<?php else: ?>
    <p>No return flights found</p>
<?php endif; ?>
<?php endif; ?>

<?php else: ?>

    <div class="flex flex-col items-center justify-center py-20 px-6 text-center bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm">
        <h3 class="text-xl font-bold mb-2">No flights found</h3>
        <p class="text-slate-500">Try changing your filters or cities.</p>
    </div>

<?php endif; ?>
<?php
$totalQuery = $conn->prepare("
    SELECT COUNT(*) as total
    FROM flights
    WHERE available_seats > 0
    AND from_city = ?
    AND to_city = ?
    AND flight_date = ?
");

$totalQuery->bind_param("sss", $from, $to, $depart_date);
$totalQuery->execute();
$totalResult = $totalQuery->get_result()->fetch_assoc();

$totalPages = ceil($totalResult['total'] / $limit);
?>

<?php if($totalPages > 1): ?>
<div class="flex justify-center gap-3 pt-6">
    <?php for($i=1; $i <= $totalPages; $i++): ?>
        <a href="?from=<?php echo $from ?>
&to=<?php echo $to ?>
&sort=<?php echo $sort ?>
&page=<?php echo $i ?>
&departure_date=<?php echo $depart_date ?>"
           class="px-4 py-2 rounded-lg border 
           <?php echo ($i==$page) ? 'bg-primary text-white' : 'bg-white dark:bg-slate-900'; ?>">
           <?php echo $i; ?>
        </a>
    <?php endfor; ?>
</div>
<?php endif; ?>
<div class="flex items-center justify-center pt-4 opacity-30 pointer-events-none">
<nav class="flex items-center gap-2">
<button class="w-10 h-10 rounded-lg border border-slate-200 dark:border-slate-800 flex items-center justify-center">
<span class="material-symbols-outlined text-sm">chevron_left</span>
</button>
<button class="w-10 h-10 rounded-lg bg-slate-200 dark:bg-slate-700 text-slate-400 font-bold">1</button>
<button class="w-10 h-10 rounded-lg border border-slate-200 dark:border-slate-800 flex items-center justify-center">
<span class="material-symbols-outlined text-sm">chevron_right</span>
</button>
</nav>
</div>
</div>
</div>
</main>
<footer class="bg-white dark:bg-slate-900 border-t border-slate-200 dark:border-slate-800 mt-12 py-10 px-6 lg:px-20">
<div class="max-w-[1440px] mx-auto grid grid-cols-1 md:grid-cols-4 gap-8">
<div class="space-y-4">
<div class="flex items-center gap-2">
    <img src="images/logo.png" 
         alt="Aviora Logo" 
        class="h-14 w-auto">
</div>
<p class="text-sm text-slate-500 max-w-xs">Premium flight booking experience designed for modern travelers. Exploring the world together.</p>
</div>
<div>
<h4 class="text-sm font-bold mb-4">Company</h4>
<ul class="space-y-2 text-sm text-slate-500">
<li><a class="hover:text-primary transition-colors" href="#">About Us</a></li>
<li><a class="hover:text-primary transition-colors" href="#">Careers</a></li>
<li><a class="hover:text-primary transition-colors" href="#">Press</a></li>
<li><a class="hover:text-primary transition-colors" href="#">Blog</a></li>
</ul>
</div>
<div>
<h4 class="text-sm font-bold mb-4">Support</h4>
<ul class="space-y-2 text-sm text-slate-500">
<li><a class="hover:text-primary transition-colors" href="#">Help Centre</a></li>
<li><a class="hover:text-primary transition-colors" href="#">Safety Information</a></li>
<li><a class="hover:text-primary transition-colors" href="#">Cancellation Options</a></li>
<li><a class="hover:text-primary transition-colors" href="#">Contact Us</a></li>
</ul>
</div>
<div>
<h4 class="text-sm font-bold mb-4">Legal</h4>
<ul class="space-y-2 text-sm text-slate-500">
<li><a class="hover:text-primary transition-colors" href="#">Privacy Policy</a></li>
<li><a class="hover:text-primary transition-colors" href="#">Terms of Service</a></li>
<li><a class="hover:text-primary transition-colors" href="#">Cookie Policy</a></li>
</ul>
</div>
</div>
<div class="max-w-[1440px] mx-auto pt-8 mt-8 border-t border-slate-100 dark:border-slate-800 flex flex-col md:flex-row justify-between items-center gap-4">
<span class="text-xs text-slate-400">© 2026 Aviora Airlines. All rights reserved.</span>
<div class="flex gap-4">
<button class="p-2 rounded-full bg-slate-50 dark:bg-slate-800 text-slate-400 hover:text-primary transition-colors">
<span class="material-symbols-outlined text-sm">share</span>
</button>
<button class="p-2 rounded-full bg-slate-50 dark:bg-slate-800 text-slate-400 hover:text-primary transition-colors">
<span class="material-symbols-outlined text-sm">language</span>
</button>
</div>
</div>
</footer>
</div>

</body></html>