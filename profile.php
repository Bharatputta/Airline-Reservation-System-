<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$conn = mysqli_connect("127.0.0.1", "root", "", "airline_reservation", 3307);

$user_id = $_SESSION['user_id'];

// Fetch user data
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $passport = $_POST['passport'];

    // ✅ ADD THIS BLOCK HERE
    // Priority: Uploaded file > Selected avatar > Old photo
$photo_name = $user['profile_photo'] ?? '';

// 👉 If avatar selected
if(isset($_POST['avatar']) && !empty($_POST['avatar'])){
    $photo_name = $_POST['avatar'];
}

// 👉 If file uploaded (override avatar)
if(isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] == 0){
    $target_dir = "uploads/";
    
    if(!is_dir($target_dir)){
        mkdir($target_dir);
    }

    $file_name = time() . "_" . basename($_FILES["profile_photo"]["name"]);
    $target_file = $target_dir . $file_name;

    move_uploaded_file($_FILES["profile_photo"]["tmp_name"], $target_file);

    $photo_name = $file_name;
}

    // ✅ UPDATE query (modify this too)
    $stmt = $conn->prepare("
        UPDATE users 
        SET name=?, email=?, phone=?, passport=?, profile_photo=? 
        WHERE id=?
    ");

    $stmt->bind_param("sssssi", $name, $email, $phone, $passport, $photo_name, $user_id);
    $stmt->execute();
    $_SESSION['user_name'] = $name;
    $_SESSION['user_photo'] = $photo_name;

    echo "<script>alert('Profile Updated Successfully ✅'); window.location='profile.php';</script>";
}
?>
<!DOCTYPE html>
<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Aviora Profile - Blank State</title>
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
<a href="rewards.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 transition-all group">
<span class="material-symbols-outlined group-hover:text-primary">card_giftcard</span>
<span class="text-sm font-semibold">Rewards</span>
</a>
<a href="profile.php" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-primary/10 text-primary font-bold transition-all">
<span class="material-symbols-outlined">person</span>
<span class="text-sm">Profile</span>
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
<h2 class="text-xl font-bold text-slate-800 dark:text-white">Profile Settings</h2>
<p class="text-xs text-slate-500 font-medium">Manage your personal information and travel documents</p>
</div>
<div class="flex items-center gap-6">
<div class="flex items-center gap-3 border-r border-slate-200 dark:border-slate-800 pr-6">
<button class="p-2.5 text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-full relative transition-all">
<span class="material-symbols-outlined">notifications</span>
</button>
</div>
<div class="flex items-center gap-3">
<div class="text-right hidden sm:block">
<p class="text-sm font-bold">
<?php 
$name = $_SESSION['user_name'] ?? 'Guest';
$photo = $_SESSION['user_photo'] ?? 'profile1.jpg';
?>

<div class="flex items-center gap-3">
    
    <!-- Avatar -->
    <img src="uploads/<?php echo $photo; ?>" 
         class="w-10 h-10 rounded-full object-cover">

    <!-- Name -->
    <span>
        <?php echo htmlspecialchars($name); ?>
    </span>

</div>
</p>
<p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Standard Member</p>
</div>
</div>
</div>
</header>
<div class="p-8 max-w-4xl mx-auto w-full">
<div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 overflow-hidden shadow-sm">
<div class="p-8 border-b border-slate-100 dark:border-slate-800">

<div class="flex items-center justify-between mb-6">
    <h3 class="text-lg font-bold">Profile Photo</h3>

    <!-- Upload Button -->
    <label class="cursor-pointer border px-4 py-2 rounded-lg text-sm font-semibold hover:bg-slate-100">
        Choose file
        <input type="file" name="profile_photo" class="hidden">
    </label>
</div>

<div class="flex items-center gap-6">

    <!-- BIG PROFILE IMAGE -->
    <div class="relative">
        <?php 
        $photo = !empty($user['profile_photo']) ? $user['profile_photo'] : 'profile1.jpg';
        ?>
        <img id="mainProfile"
             src="uploads/<?php echo $photo; ?>"
             class="w-24 h-24 rounded-full object-cover border-4 border-white shadow">

    </div>
<form method="POST" enctype="multipart/form-data">
<input type="file" name="profile_photo" class="hidden">
    <!-- AVATAR OPTIONS -->
    <div>
        <p class="text-xs font-bold text-slate-400 mb-2">CHOOSE FROM ILLUSTRATIONS</p>

        <div class="flex gap-3 flex-wrap">

        <?php
        $avatars = ['profile1.jpg','profile2.jpg','profile3.jpg','profile4.jpg','profile5.jpg','profile6.jpg','profile7.jpg','profile8.jpg','profile9.jpg','profile10.jpg','profile11.jpg'];

        foreach($avatars as $img){
            $selected = ($user['profile_photo'] == $img) ? 'ring-2 ring-blue-500' : '';
        ?>
            <label class="cursor-pointer">
                <input type="radio" name="avatar" value="<?php echo $img; ?>" class="hidden">

                <img src="uploads/<?php echo $img; ?>" 
                     onclick="selectAvatar(this, '<?php echo $img; ?>')"
                     class="w-12 h-12 rounded-full object-cover <?php echo $selected; ?> hover:scale-105 transition">
            </label>
        <?php } ?>

        </div>
    </div>

</div>
</div>
<div class="p-8 space-y-8">
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<div class="space-y-2">
<label class="text-sm font-bold text-slate-700 dark:text-slate-300">Full Name</label>
<div class="relative">
<span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-xl">person</span>
<input 
    name="name"
    value="<?php echo htmlspecialchars($user['name'] ?? ''); ?>"
    class="w-full pl-12 pr-4 py-3 bg-slate-50 dark:bg-slate-800/50 border-slate-200 dark:border-slate-700 rounded-xl focus:ring-primary focus:border-primary transition-all text-sm" placeholder="Enter your full name"
    type="text"
/></div>
</div>
<div class="space-y-2">
<label class="text-sm font-bold text-slate-700 dark:text-slate-300">Email Address</label>
<div class="relative">
<span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-xl">mail</span>
<input 
    name="email"
    value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>"
    class="w-full pl-12 pr-4 py-3 bg-slate-50 dark:bg-slate-800/50 border-slate-200 dark:border-slate-700 rounded-xl focus:ring-primary focus:border-primary transition-all text-sm" placeholder="email@example.com" 
    type="email"
/></div>
</div>
<div class="space-y-2">
<label class="text-sm font-bold text-slate-700 dark:text-slate-300">Phone Number</label>
<div class="relative">
<span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-xl">call</span>
<input 
    name="phone"
    value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>"
    class="w-full pl-12 pr-4 py-3 bg-slate-50 dark:bg-slate-800/50 border-slate-200 dark:border-slate-700 rounded-xl focus:ring-primary focus:border-primary transition-all text-sm" placeholder="+1 (555) 000-0000" 
    type="text"
/></div>
</div>
<div class="space-y-2">
<label class="text-sm font-bold text-slate-700 dark:text-slate-300">Passport Number</label>
<div class="relative">
<span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-xl">travel</span>
<input 
    name="passport"
    value="<?php echo htmlspecialchars($user['passport'] ?? ''); ?>"
    class="w-full pl-12 pr-4 py-3 bg-slate-50 dark:bg-slate-800/50 border-slate-200 dark:border-slate-700 rounded-xl focus:ring-primary focus:border-primary transition-all text-sm uppercase" placeholder="A00000000"
    type="text"
/></div>
</div>
</div>
<div class="pt-6 border-t border-slate-100 dark:border-slate-800 flex flex-col sm:flex-row gap-4 justify-end">
    <button type="submit" class="px-8 py-3 rounded-xl font-bold text-sm text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all">
        Discard Changes
    </button>
    <button type="submit" class= "px-8 py-3 bg-primary text-white rounded-xl font-bold text-sm shadow-lg shadow-primary/20 hover:bg-primary/90 transition-all">
        Save Profile
    </button>
</div>
</form>
   <button type="button" onclick="logoutWithLoading()" 
   class="px-8 py-3 bg-red-600 hover:bg-red-700 text-white rounded-xl font-bold text-sm shadow-lg transition-all">
    Logout
</button>
<div id="logoutLoader" class="fixed inset-0 bg-black/50 flex items-center justify-center hidden z-50">
    <div class="bg-white p-6 rounded-xl flex flex-col items-center gap-4">
        <div class="animate-spin rounded-full h-10 w-10 border-4 border-blue-500 border-t-transparent"></div>
        <p class="text-sm font-semibold">Logging out...</p>
    </div>
</div>
</div>
</div>
</div>
<div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-8">
<div class="p-6 bg-slate-100 dark:bg-slate-800/50 border border-dashed border-slate-300 dark:border-slate-700 rounded-2xl flex items-center gap-4">
<div class="size-12 rounded-xl bg-white dark:bg-slate-800 flex items-center justify-center text-slate-400">
<span class="material-symbols-outlined">security</span>
</div>
<div>
<h4 class="font-bold text-slate-800 dark:text-white">Security</h4>
<p class="text-xs text-slate-500">Update password and 2FA</p>
</div>
<span class="material-symbols-outlined ml-auto text-slate-300">chevron_right</span>
</div>
<div class="p-6 bg-slate-100 dark:bg-slate-800/50 border border-dashed border-slate-300 dark:border-slate-700 rounded-2xl flex items-center gap-4">
<div class="size-12 rounded-xl bg-white dark:bg-slate-800 flex items-center justify-center text-slate-400">
<span class="material-symbols-outlined">payments</span>
</div>
<div>
<h4 class="font-bold text-slate-800 dark:text-white">Payment Methods</h4>
<p class="text-xs text-slate-500">Manage saved cards</p>
</div>
<span class="material-symbols-outlined ml-auto text-slate-300">chevron_right</span>
</div>
</div>
</div>
</main>
</div>
<script>
function selectAvatar(img, filename){
    // change big preview
    document.getElementById("mainProfile").src = "uploads/" + filename;

    // remove highlight from all
    document.querySelectorAll('input[name="avatar"]').forEach(el => {
        el.nextElementSibling.classList.remove("ring-2","ring-blue-500");
    });

    // highlight selected
    img.classList.add("ring-2","ring-blue-500");

    // check radio
    img.previousElementSibling.checked = true;
}
function logoutWithLoading(){
    document.getElementById("logoutLoader").classList.remove("hidden");

    setTimeout(function(){
        window.location.href = "logout.php";
    }, 2000); // 2 second delay
}
</script>
</body></html>