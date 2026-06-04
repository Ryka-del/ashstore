<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();

}
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href='https://cdn.boxicons.com/fonts/basic/boxicons.min.css' rel='stylesheet'>


<div class="ui-sidebar sticky top-0 h-screen w-52 text-[#17211a] flex flex-col items-center py-4 hidden md:flex z-50">

  <!-- Avocart Brand -->
  <div class="flex items-center gap-2 mb-4 reveal px-3">
    <img src="assets/images/avocart.png" alt="Avocart" class="w-9 h-9 object-contain rounded-xl bg-green-50 p-1">
    <span class="font-extrabold text-[#17211a] text-lg tracking-tight">Avocart</span>
  </div>
  <div class="w-full border-t border-[#17211a]/10 mb-3"></div>

  <!-- User Avatar -->
  <div class="flex flex-col items-center reveal mb-2">
    <img src="https://api.dicebear.com/7.x/initials/svg?seed=<?php echo urlencode($_SESSION['fullname']); ?>"
      alt="User Avatar" class="ui-sidebar-avatar w-14 h-14 rounded-full border-2 border-[#17211a]/20 mb-1">
    <h2 class="text-sm font-semibold text-[#17211a]/70"><?php echo htmlspecialchars($_SESSION['fullname']); ?></h2>
  </div>

  <div class="w-full border-t border-[#17211a]/10 mb-2"></div>

  <!-- Navigation -->
  <nav class="flex flex-col space-y-1 w-full px-2 flex-1">
    <a href="home.php" class="ui-nav-link reveal flex flex-col items-center p-3 rounded-xl text-[#17211a]">
      <i class='bx bx-home-alt text-3xl mb-1'></i>
      <span class="text-xs font-semibold">Home</span>
    </a>
    <a href="dashboard2.php" class="ui-nav-link reveal flex flex-col items-center p-3 rounded-xl text-[#17211a]">
      <i class='bx bx-grid-column-left text-3xl mb-1'></i>
      <span class="text-xs font-semibold">Dashboard</span>
    </a>
    <a href="products.php" class="ui-nav-link reveal flex flex-col items-center p-3 rounded-xl text-[#17211a]">
      <i class="bx bx-package text-3xl mb-1"></i>
      <span class="text-xs font-semibold">Products</span>
    </a>
    <a href="transaction.php" class="ui-nav-link reveal flex flex-col items-center p-3 rounded-xl text-[#17211a]">
      <i class="bx bx-list-ul-square mb-1 text-3xl"></i>
      <span class="text-xs font-semibold">Transactions</span>
    </a>
  </nav>

  <!-- Logout -->
  <div class="w-full px-2 mt-2">
    <a href="logout.php"
      class="ui-nav-link reveal flex items-center justify-center gap-2 bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-xl w-full">
      <i class='bx bx-log-out text-xl'></i>
      <span class="text-sm font-semibold">Logout</span>
    </a>
  </div>

</div>
<script src="assets/js/script.js"></script>
