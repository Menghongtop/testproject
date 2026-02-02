<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Admin Dashboard</title>

  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  

  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      overflow-x: hidden;
    }

    .sidebar {
      height: 100vh;
      background-color: #343a40;
      color: #fff;
      padding-top: 1rem;
      width: 250px;
      position: fixed;
      transition: all 0.3s ease-in-out;
    }

    .sidebar a {
      color: #adb5bd;
      text-decoration: none;
      display: block;
      padding: 10px 20px;
      transition: background-color 0.2s ease-in-out;
    }

    .sidebar a:hover {
      background-color: #495057;
      color: #fff;
    }

    .sidebar.collapsed {
      margin-left: -250px;
    }

    .main-content {
      margin-left: 250px;
      padding: 20px;
      transition: margin-left 0.3s ease-in-out;
    }

    .main-content.expanded {
      margin-left: 0;
    }

    .toggle-btn {
      position: fixed;
      left: 10px;
      top: 10px;
      z-index: 1001;
    }

    .navbar {
      background-color: #f8f9fa;
      border-bottom: 1px solid #dee2e6;
      padding: 10px 20px;
      transition: margin-left 0.3s ease-in-out;
    }

    .fade-in {
      opacity: 0;
      transform: translateY(10px);
      animation: fadeIn 0.6s ease-out forwards;
    }

    @keyframes fadeIn {
      to {
        opacity: 1;
        transform: none;
      }
    }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar" id="sidebar">
    <h4 class="text-center">Admin</h4>
    <a href="/Dash"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="/user"><i class="bi bi-people"></i> Users</a>
    <a href="/category"><i class="bi bi-tags"></i> Category</a>
    <a href="/product"><i class="bi bi-box-seam"></i> Products</a>
    <a href="{{ route('admin.messages') }}"><i class="bi bi-bar-chart-line"></i> User Report</a>
    <a href="#"><i class="bi bi-gear"></i> Settings</a>
    <form action="/" method="POST" class="px-3 mt-3">
      @csrf
      <button type="submit" class="btn btn-outline-light w-100">
        <i class="bi bi-box-arrow-right"></i> Logout
      </button>
    </form>
  </div>

  <!-- Toggle Button -->
  <button class="btn btn-dark toggle-btn" onclick="toggleSidebar()">
    <i class="bi bi-list"></i>
  </button>

  <!-- Main Content -->
  <div class="main-content" id="mainContent">
    <!-- Top Navbar -->
    <div class="navbar d-flex justify-content-end align-items-center">
      <span class="me-3">Login as: <strong>{{ session()->get('USER') }}</strong></span>
    </div>

    <!-- Page Content -->
    <div class="fade-in">
      <h2>@yield('title')</h2>
      <section>
        @yield('contents')
      </section>
    </div>
  </div>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    function toggleSidebar() {
      const sidebar = document.getElementById('sidebar');
      const mainContent = document.getElementById('mainContent');

      sidebar.classList.toggle('collapsed');
      mainContent.classList.toggle('expanded');
    }
  </script>
</body>
</html>
