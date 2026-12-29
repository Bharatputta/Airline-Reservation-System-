<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>

<html lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Aviora | Book a Flight</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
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
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                },
            },
        }
    </script>
<style>
        body {
            font-family: "Plus Jakarta Sans", sans-serif;
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
    </style>
</head>
<body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100 min-h-screen">
<!-- Top Navigation Bar -->
<header class="sticky top-0 z-50 bg-white/80 dark:bg-background-dark/80 backdrop-blur-md border-b border-slate-200 dark:border-slate-800">
<div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
<div class="flex items-center gap-12">
<div class="flex items-center gap-3">
    <img src="images/logo.png" 
         alt="Aviora Logo" 
         class="h-10 w-auto object-contain">
</div>
<nav class="hidden md:flex items-center gap-8">
<a class="text-sm font-semibold text-primary border-b-2 border-primary pb-1" href="#">Book</a>
<a class="text-sm font-semibold text-slate-600 dark:text-slate-400 hover:text-primary transition-colors" href="#">Manage</a>
<a class="text-sm font-semibold text-slate-600 dark:text-slate-400 hover:text-primary transition-colors" href="#">Check-in</a>
<a class="text-sm font-semibold text-slate-600 dark:text-slate-400 hover:text-primary transition-colors" href="#">Status</a>
</nav>
</div>
<?php include "header.php"; ?>
</header>
<main>
<!-- Hero Section & Search Widget -->
<section class="relative pt-12 pb-24 px-6 overflow-hidden">
<!-- Background Decorative Elements -->
<div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-[500px] bg-gradient-to-b from-primary/10 to-transparent -z-10"></div>
<div class="max-w-5xl mx-auto">
<div class="text-center mb-10">
<h2 class="text-4xl md:text-5xl font-extrabold text-slate-900 dark:text-white mb-4">Where will you go next?</h2>
<p class="text-lg text-slate-600 dark:text-slate-400">Explore over 200 destinations with Aviora's world-class service.</p>
</div>
<!-- Main Search Card -->
<div class="bg-white dark:bg-slate-900 rounded-xl shadow-xl shadow-slate-200/50 dark:shadow-none border border-slate-100 dark:border-slate-800 p-8 mb-16">
<div class="flex flex-col gap-8">
<!-- Trip Type Tabs -->
<div class="flex gap-1 bg-slate-100 dark:bg-slate-800 p-1 rounded-lg w-fit">

    <button type="button"
        id="roundTripBtn"
        class="trip-btn px-6 py-2 rounded-md text-sm font-semibold bg-white dark:bg-slate-700 text-primary shadow-sm">
        Round Trip
    </button>

    <button type="button"
        id="oneWayBtn"
        class="trip-btn px-6 py-2 rounded-md text-sm font-semibold text-slate-600 dark:text-slate-400">
        One Way
    </button>

</div>

<!-- Input Grid -->
<form method="GET" action="search_results.php">

<input type="hidden" name="trip_type" id="tripType" value="oneway">

<div class="relative grid grid-cols-1 md:grid-cols-2 gap-4">

    <!-- FROM -->
    <div class="relative"> 
        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
            flight_takeoff
        </span>

        <input type="text" id="fromInput" name="from_text"
            class="w-full p-3 pl-10 border rounded-lg"
            placeholder="From city or airport"
            autocomplete="off">

        <input type="hidden" name="from" id="fromHidden">

        <div id="fromDropdown"
            class="absolute left-0 top-full mt-1 bg-white border w-full rounded-lg shadow-lg hidden z-50 max-h-60 overflow-y-auto">
        </div>
    </div>

    <!-- TO -->
    <div class="relative">
        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
            flight_land
        </span>

        <input type="text" id="toInput" name="to_text"
            class="w-full p-3 pl-10 border rounded-lg"
            placeholder="To city or airport"
            autocomplete="off">

        <input type="hidden" name="to" id="toHidden">

        <div id="toDropdown"
            class="absolute left-0 top-full mt-1 bg-white border w-full rounded-lg shadow-lg hidden z-50 max-h-60 overflow-y-auto">
        </div>
    </div>

    <!-- 🔁 SWAP BUTTON (ONLY ADD THIS) -->
    <button type="button"
        onclick="swapCities()"
        class="hidden md:flex items-center justify-center absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 bg-white border rounded-full p-2 shadow-md z-20">

        <span class="material-symbols-outlined text-gray-600">
            swap_horiz
        </span>
    </button>

</div>

<!-- Dates -->
<div class="relative">
<label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2 ml-1">Dates</label>
<div class="relative group">
<span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-primary">calendar_today</span>
<input name="departure_date" type="date" class="w-full pl-12 pr-4 py-4 bg-slate-50 dark:bg-slate-800 border-2 border-transparent rounded-xl focus:border-primary focus:bg-white dark:focus:bg-slate-900 outline-none transition-all text-slate-900 dark:text-white font-medium"/>
</div>
</div>

<div class="relative" id="returnDateField">
    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2 ml-1">
        Return Date
    </label>
    <input name="return_date" type="date"
        class="w-full pl-4 pr-4 py-4 bg-slate-50 dark:bg-slate-800 border-2 border-transparent rounded-xl focus:border-primary outline-none">
</div>
<!-- Passengers/Class -->
<div class="relative">
    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2 ml-1">
        Travelers & Class
    </label>

    <div class="grid grid-cols-2 gap-4">

        <!-- Passengers -->
        <div class="relative group">
            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-primary">
                person
            </span>
            <input name="passengers" type="number" min="1" value="1"
                class="w-full pl-12 pr-4 py-4 bg-slate-50 dark:bg-slate-800 border-2 border-transparent rounded-xl focus:border-primary focus:bg-white dark:focus:bg-slate-900 outline-none transition-all font-medium">
        </div>

        <!-- Cabin Class -->
        <div class="relative group">
            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-primary">
                airline_seat_recline_normal
            </span>

            <select name="cabin_class"
                class="w-full pl-12 pr-4 py-4 bg-slate-50 dark:bg-slate-800 border-2 border-transparent rounded-xl focus:border-primary focus:bg-white dark:focus:bg-slate-900 outline-none transition-all font-medium appearance-none cursor-pointer">
                
                <option value="Economy">Economy</option>
                <option value="Premium Economy">Premium Economy</option>
                <option value="Business">Business</option>
                <option value="First">First Class</option>

            </select>
        </div>

    </div>
</div>
<!-- Footer Action -->
<div class="flex items-center justify-between border-t border-slate-100 dark:border-slate-800 pt-6">
<div class="flex gap-4">
<label class="flex items-center gap-2 cursor-pointer group">
<input class="w-5 h-5 rounded border-slate-300 text-primary focus:ring-primary" type="checkbox"/>
<span class="text-sm font-medium text-slate-600 dark:text-slate-400 group-hover:text-slate-900 transition-colors">Direct flights only</span>
</label>
<label class="flex items-center gap-2 cursor-pointer group">
<input class="w-5 h-5 rounded border-slate-300 text-primary focus:ring-primary" type="checkbox"/>
<span class="text-sm font-medium text-slate-600 dark:text-slate-400 group-hover:text-slate-900 transition-colors">Flexible dates</span>
</label>
</div>
<button type="submit" class="bg-primary hover:bg-primary/90 text-white px-10 py-4 rounded-xl font-bold text-lg flex items-center gap-3 shadow-lg shadow-primary/30 transition-all transform hover:-translate-y-0.5 active:translate-y-0">
<span class="material-symbols-outlined">search</span>
                        Find Flights
                    </button>
</div>
</div>
</div>

</section>
<div class="flex items-end justify-between mb-8">
<div>
<h2 class="text-3xl font-bold text-slate-900 dark:text-white mb-2">Exclusive Travel Deals</h2>
<p class="text-slate-500 dark:text-slate-400">Discover handpicked destinations at unbeatable prices.</p>
</div>
<a class="text-primary font-bold flex items-center gap-1 hover:underline" href="#">
                    View all offers
                    <span class="material-symbols-outlined text-sm">arrow_forward</span>
</a>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-8">
<!-- Offer 1: London -->
<div class="group relative overflow-hidden rounded-2xl bg-slate-100 aspect-[4/5] shadow-lg">
<div class="absolute inset-0 bg-cover bg-center transition-transform duration-700 group-hover:scale-110" data-alt="The Big Ben and London Bridge at sunset" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuD1K-GJOvz3tdNT6O9gQenFquWpEvXQNplfy_FCXBDQlgTGErTYNhsr_U3mwrm0RdzX9IJztCK8AGWvP6yS64PFksrvqBvYcAvOaL3Na36ZGvjA02YlHtJM7Gduz3kroZlpNQ9m-hVXiMg_zyCuxrIDAo1iUS1yeoN0nnCQw4U7PukewmWE6fAoz9MGqH1Yck6EU9sl9KcLuLdj3fmcOvzC-rUt_7LgV4NY3Mij7LagFr6nOxi8VP4ALN8NMcHQ1krYMR_TrHnItXeL');"></div>
<div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/20 to-transparent"></div>
<div class="absolute top-4 left-4">
<span class="bg-accent-orange text-white px-3 py-1 rounded-full text-xs font-black uppercase tracking-widest">Sale</span>
</div>
<div class="absolute bottom-6 left-6 right-6 text-white">
<p class="text-sm font-medium opacity-80 mb-1">Experience the Classics</p>
<h3 class="text-2xl font-bold mb-4">London, UK</h3>
<div class="flex items-center justify-between">
<p class="text-sm">Starting from <span class="text-2xl font-black block">₹50000</span></p>
<button class="bg-white text-slate-900 p-3 rounded-full hover:bg-primary hover:text-white transition-all shadow-lg">
<span class="material-symbols-outlined block">arrow_forward</span>
</button>
</div>
</div>
</div>
<!-- Offer 2: Dubai -->
<div class="group relative overflow-hidden rounded-2xl bg-slate-100 aspect-[4/5] shadow-lg">
<div class="absolute inset-0 bg-cover bg-center transition-transform duration-700 group-hover:scale-110" data-alt="Modern skyline of Dubai featuring Burj Khalifa" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuDDAondmpsklcm74qcXPvEO-cjpPiYYhPF6Neuz3ibP4HH2F11kxvdrIZAA5L4dGMZxuILHtlGp7QhrXTe4SqMjofPcDj8cpLiHtGD_Y4Lhew1hGPl_RFopTnUOBEdmwsf5mEyS4BddnXh2cfARdzoO5wOhjR-iMr84MXZeiBb5QYXXAgD9de-qqsGy8vJ-vTqv8ZGsiuYTRjZ7XGcPsRJpTFdzjGL3YkzwXK52eEJ-wjYQRjweONb-iA5XugrYkoppcABkgwglnEmQ');"></div>
<div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/20 to-transparent"></div>
<div class="absolute top-4 left-4">
<span class="bg-primary text-white px-3 py-1 rounded-full text-xs font-black uppercase tracking-widest">Featured</span>
</div>
<div class="absolute bottom-6 left-6 right-6 text-white">
<p class="text-sm font-medium opacity-80 mb-1">Luxury Awaits</p>
<h3 class="text-2xl font-bold mb-4">Dubai, UAE</h3>
<div class="flex items-center justify-between">
<p class="text-sm">Starting from <span class="text-2xl font-black block">₹30000</span></p>
<button class="bg-white text-slate-900 p-3 rounded-full hover:bg-primary hover:text-white transition-all shadow-lg">
<span class="material-symbols-outlined block">arrow_forward</span>
</button>
</div>
</div>
</div>
<!-- Offer 3: Sydney -->
<div class="group relative overflow-hidden rounded-2xl bg-slate-100 aspect-[4/5] shadow-lg">
<div class="absolute inset-0 bg-cover bg-center transition-transform duration-700 group-hover:scale-110" data-alt="Sydney Opera House at night with harbor lights" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuBUcq0RUz0AkHR73WIAh22o8GihtRtCG0oisYUe5nA7gz8E78W5ZKjvKf_H3BZqmihCi6nql3cETtwclsEVRZ5PJ8hQv5uHehVsDvTsbga0tQd5GnBTY9L7LRZ26Sx4XT1y-o2Smk5Kwui6WcrDY5g8ogRpMZThm_3uAVNHIYJah3Vango1E-tuind_11uNlczeHtljidsS9CnZq4sYsyc9tbkPW3-DreMZQt2iupDjOCBAuBZB8Os31b-z2B_ZN3m4NeONlcl2pb00');"></div>
<div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/20 to-transparent"></div>
<div class="absolute top-4 left-4">
<span class="bg-accent-orange text-white px-3 py-1 rounded-full text-xs font-black uppercase tracking-widest">Limited Time</span>
</div>
<div class="absolute bottom-6 left-6 right-6 text-white">
<p class="text-sm font-medium opacity-80 mb-1">Summer Down Under</p>
<h3 class="text-2xl font-bold mb-4">Sydney, AU</h3>
<div class="flex items-center justify-between">
<p class="text-sm">Starting from <span class="text-2xl font-black block">₹60000</span></p>
<button class="bg-white text-slate-900 p-3 rounded-full hover:bg-primary hover:text-white transition-all shadow-lg">
<span class="material-symbols-outlined block">arrow_forward</span>
</button>
</div>
</div>
</div>
</div>
</section>
</main>
<footer class="mt-20 border-t border-slate-200 dark:border-slate-800 bg-white dark:bg-background-dark py-12">
<div class="max-w-7xl mx-auto px-6">
<div class="flex flex-col md:flex-row justify-between items-center gap-8">
<div class="flex flex-col items-center md:items-start gap-4">
<div class="flex items-center gap-2">
<div class="bg-primary/20 p-1.5 rounded-lg text-primary">
<span class="material-symbols-outlined block">flight_takeoff</span>
</div>
<img src="images/logo.png" class="h-8 w-auto">
</div>
<p class="text-sm text-slate-500 dark:text-slate-400">© 2026 Aviora . All rights reserved.</p>
</div>
<div class="flex flex-wrap justify-center gap-8">
<a class="text-sm font-medium text-slate-600 dark:text-slate-400 hover:text-primary" href="#">Customer Support</a>
<a class="text-sm font-medium text-slate-600 dark:text-slate-400 hover:text-primary" href="#">Travel Requirements</a>
<a class="text-sm font-medium text-slate-600 dark:text-slate-400 hover:text-primary" href="#">Baggage Policy</a>
<a class="text-sm font-medium text-slate-600 dark:text-slate-400 hover:text-primary" href="#">Terms of Service</a>
</div>
<div class="flex gap-4">
<div class="w-10 h-10 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-500 hover:bg-primary hover:text-white transition-colors cursor-pointer">
<span class="material-symbols-outlined">public</span>
</div>
<div class="w-10 h-10 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-500 hover:bg-primary hover:text-white transition-colors cursor-pointer">
<span class="material-symbols-outlined">language</span>
</div>
</div>
</div>
</div>
</footer>
<script>
function setupAutocomplete(inputId, dropdownId, hiddenId) {
    const input = document.getElementById(inputId);
    const dropdown = document.getElementById(dropdownId);
    const hidden = document.getElementById(hiddenId);

    input.addEventListener("keyup", function() {
        let query = input.value;

        if (query.length < 2) {
            dropdown.classList.add("hidden");
            return;
        }

        fetch("search_airports.php?query=" + query)
            .then(response => response.text())
            .then(data => {
                dropdown.innerHTML = data;
                dropdown.classList.remove("hidden");
            });
    });

    dropdown.addEventListener("click", function(e) {
        let item = e.target.closest(".airport-item");
        if (item) {
            input.value = item.innerText;
            hidden.value = item.dataset.iata;
            dropdown.classList.add("hidden");
        }
    });
}

function swapCities() {
    let fromInput = document.getElementById("fromInput");
    let toInput = document.getElementById("toInput");

    let fromHidden = document.getElementById("fromHidden");
    let toHidden = document.getElementById("toHidden");

    let temp = fromInput.value;
    fromInput.value = toInput.value;
    toInput.value = temp;

    let temp2 = fromHidden.value;
    fromHidden.value = toHidden.value;
    toHidden.value = temp2;
}

setupAutocomplete("fromInput", "fromDropdown", "fromHidden");
setupAutocomplete("toInput", "toDropdown", "toHidden");

const roundBtn = document.getElementById("roundTripBtn");
const oneBtn = document.getElementById("oneWayBtn");
const returnField = document.getElementById("returnDateField");
const tripInput = document.getElementById("tripType");

roundBtn.addEventListener("click", () => {
    roundBtn.classList.add("bg-white","dark:bg-slate-700","text-primary","shadow-sm");
    oneBtn.classList.remove("bg-white","dark:bg-slate-700","text-primary","shadow-sm");
    oneBtn.classList.add("text-slate-600","dark:text-slate-400");

    returnField.style.display = "block";
    tripInput.value = "round";
});

oneBtn.addEventListener("click", () => {
    oneBtn.classList.add("bg-white","dark:bg-slate-700","text-primary","shadow-sm");
    roundBtn.classList.remove("bg-white","dark:bg-slate-700","text-primary","shadow-sm");
    roundBtn.classList.add("text-slate-600","dark:text-slate-400");

    returnField.style.display = "none";
    tripInput.value = "oneway";
});
</script>

</body></html>