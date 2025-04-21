<?php include "head.php" ?>
<body>
  <!-- ==== HEADER ==== -->
  <header class="container header">
    <!-- ==== NAVBAR ==== -->
    <nav class="nav">
    <div class="logo">
      <h2>Expense Tracker</h2>
    </div>

    <div class="nav_menu" id="nav_menu">
      <button class="close_btn" id="close_btn" aria-label="Close Menu">
      <i class="ri-close-fill"></i>
      </button>

      <ul class="nav_menu_list">
      <li class="nav_menu_item">
        <a href="includes/about.php" class="nav_menu_link">About</a>
      </li>
      <li class="nav_menu_item">
        <a href="includes/service.php" class="nav_menu_link">Services</a>
      </li>
      <li class="nav_menu_item">
        <a href="includes/contact.php" class="nav_menu_link">Contact</a>
      </li>
      </ul>
    </div>

    <button class="toggle_btn" id="toggle_btn" aria-label="Open Menu">
      <i class="ri-menu-line"></i>
    </button>
    </nav>
  </header>
