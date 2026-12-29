<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}

$user_name = $_SESSION['user_name'] ?? 'Guest';
$user_photo = $_SESSION['user_photo'] ?? 'profile1.jpg';
?>

<div class="flex items-center gap-3 relative" id="avatarContainer">

    <!-- Name -->
    <div class="text-right hidden sm:block">
        <p class="text-sm font-bold">
            <?php echo htmlspecialchars($user_name); ?>
        </p>
        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">
            Standard Member
        </p>
    </div>

    <!-- Avatar -->
    <img src="uploads/<?php echo $user_photo; ?>"
         id="avatarBtn"
         class="w-10 h-10 rounded-full cursor-pointer border">

    <!-- Dropdown -->
    <div id="avatarDropdown"
         class="hidden absolute right-0 top-12 bg-white shadow-lg rounded-lg w-40 z-50">

        <a href="profile.php" class="block px-4 py-2 hover:bg-gray-100">
            Profile
        </a>

        <a href="logout.php" class="block px-4 py-2 text-red-500 hover:bg-gray-100">
            Logout
        </a>
    </div>

</div>

<script>
const avatarBtn = document.getElementById("avatarBtn");
const dropdown = document.getElementById("avatarDropdown");

// Toggle dropdown
avatarBtn.addEventListener("click", function(e){
    e.stopPropagation();
    dropdown.classList.toggle("hidden");
});

// Close when clicking outside
document.addEventListener("click", function(e){
    if (!document.getElementById("avatarContainer").contains(e.target)) {
        dropdown.classList.add("hidden");
    }
});
</script>