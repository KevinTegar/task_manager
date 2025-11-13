<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Creato Task Management</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Alpine.js -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    
    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3a0ca3;
            --accent-color: #7209b7;
            --light-color: #f8f9fa;
            --dark-color: #212529;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f7fb;
            color: #333;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }
        
        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            transition: all 0.3s ease;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 1000;
        }
        
        .sidebar-mini {
            width: 80px;
        }
        
        .main-content {
            margin-left: 260px;
            transition: all 0.3s ease;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        .main-content-full {
            margin-left: 80px;
        }
        
        .navbar {
            background: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            z-index: 100;
            position: sticky;
            top: 0;
        }
        
        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }
        
        .stats-card {
            border-left: 4px solid var(--primary-color);
        }
        
        .stats-card.completed {
            border-left-color: #10b981;
        }
        
        .stats-card.in-progress {
            border-left-color: #f59e0b;
        }
        
        .stats-card.delayed {
            border-left-color: #ef4444;
        }
        
        .progress-bar {
            height: 8px;
            border-radius: 4px;
            background-color: #e5e7eb;
            overflow: hidden;
        }
        
        .progress-fill {
            height: 100%;
            border-radius: 4px;
            background: linear-gradient(90deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        }
        
        .menu-item {
            padding: 12px 20px;
            border-radius: 8px;
            margin: 6px 12px;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .menu-item:hover, .menu-item.active {
            background: rgba(255, 255, 255, 0.1);
        }
        
        .menu-item i {
            width: 24px;
            text-align: center;
        }
        
        .notification-dot {
            position: absolute;
            top: 8px;
            right: 8px;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: #ef4444;
        }
        
        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }
        
        .badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
        
        .badge-success {
            background-color: #dcfce7;
            color: #16a34a;
        }
        
        .badge-warning {
            background-color: #fef3c7;
            color: #d97706;
        }
        
        .badge-danger {
            background-color: #fee2e2;
            color: #dc2626;
        }
        
        .task-item {
            border-left: 3px solid #e5e7eb;
            padding-left: 15px;
            transition: all 0.3s ease;
        }
        
        .task-item:hover {
            border-left-color: var(--primary-color);
            background-color: #f9fafb;
        }
        
        .task-item.high {
            border-left-color: #ef4444;
        }
        
        .task-item.medium {
            border-left-color: #f59e0b;
        }
        
        .task-item.low {
            border-left-color: #10b981;
        }
        
        .sidebar-content {
            flex: 1;
            overflow-y: auto;
            padding-bottom: 20px;
        }
        
        .sidebar-footer {
            padding: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: auto;
        }

        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }

        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        
        /* Active menu indicator */
        .menu-item.active {
            position: relative;
        }
        
        .menu-item.active::before {
            content: '';
            position: absolute;
            left: -12px;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 24px;
            background: white;
            border-radius: 0 2px 2px 0;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                width: 260px;
            }
            
            .sidebar.open {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0 !important;
            }
            
            .mobile-overlay {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0, 0, 0, 0.5);
                z-index: 999;
            }
            
            .mobile-overlay.open {
                display: block;
            }
            
            .navbar {
                padding: 1rem;
            }
        }
    </style>
</head>
<body class="flex h-screen overflow-hidden">
    <!-- Mobile Overlay -->
    <div class="mobile-overlay" id="mobile-overlay" onclick="toggleSidebar()"></div>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="p-5 flex items-center justify-between">
            <div class="flex items-center">
                <div class="w-10 h-10 rounded-full bg-white flex items-center justify-center mr-3">
                    <i class="fas fa-tasks text-indigo-600 text-xl"></i>
                </div>
                <span class="text-xl font-bold" id="logo-text">Creato</span>
            </div>
            <button class="text-white" id="toggle-sidebar">
                <i class="fas fa-bars"></i>
            </button>
        </div>
        
        <div class="sidebar-content overflow-y-auto scrollbar-hide">
            <div class="mt-4">
                <div class="menu-item {{ Request::is('dashboard') ? 'active' : '' }}">
                    <a class="flex items-center" href="{{ route('dashboard') }}">
                        <i class="fas fa-home"></i>
                        <span class="menu-text ml-3">Dashboard</span>
                    </a>
                </div>
                <div class="menu-item {{ Request::is('project*') ? 'active' : '' }}">
                    <a class="flex items-center" href="{{ route('project.index') }}">
                        <i class="fas fa-project-diagram"></i>
                        <span class="menu-text ml-3">Proyek</span>
                    </a>
                </div>
                <div class="menu-item {{ Request::is('task*') ? 'active' : '' }}">
                    <a class="flex items-center" href="{{ route('task.index') }}">
                        <i class="fas fa-tasks"></i>
                        <span class="menu-text ml-3">Tugas</span>
                    </a>
                </div>
                <div class="menu-item {{ Request::is('calendar*') ? 'active' : '' }}">
                    <a class="flex items-center" href="{{ route('calendar.index') }}">
                        <i class="fas fa-calendar-alt"></i>
                        <span class="menu-text ml-3">Kalender</span>
                    </a>
                </div>
                <div class="menu-item {{ Request::is('team*') ? 'active' : '' }}">
                    <a class="flex items-center" href="{{ route('team.index') }}">
                        <i class="fas fa-users"></i>
                        <span class="menu-text ml-3">Tim</span>
                    </a>
                </div>
                <div class="menu-item {{ Request::is('report*') ? 'active' : '' }}">
                    <a class="flex items-center" href="{{ route('report.index') }}">
                        <i class="fas fa-chart-bar"></i>
                        <span class="menu-text ml-3">Laporan</span>
                    </a>
                </div>
            </div>
            
            <div class="mt-8 px-4">
                <h3 class="text-sm uppercase text-white opacity-70 mb-3 pl-3 menu-text">Proyek Aktif</h3>
                <div class="bg-white bg-opacity-10 rounded-lg p-3 mb-2">
                    <div class="flex items-center">
                        <span class="w-2 h-2 rounded-full bg-green-500 mr-2"></span>
                        <span class="text-sm truncate menu-text">Video Komersial Toyota</span>
                    </div>
                </div>
                <div class="bg-white bg-opacity-10 rounded-lg p-3 mb-2">
                    <div class="flex items-center">
                        <span class="w-2 h-2 rounded-full bg-yellow-500 mr-2"></span>
                        <span class="text-sm truncate menu-text">Animasi Produk Honda</span>
                    </div>
                </div>
                <div class="bg-white bg-opacity-10 rounded-lg p-3">
                    <div class="flex items-center">
                        <span class="w-2 h-2 rounded-full bg-red-500 mr-2"></span>
                        <span class="text-sm truncate menu-text">Video Company Profile</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="sidebar-footer">
            <div class="menu-item">
                <form action="{{ route('logout') }}" method="POST" class="w-full">
                    @csrf
                    <button type="submit" class="flex items-center w-full text-left">
                        <i class="fas fa-sign-out-alt"></i>
                        <span class="menu-text ml-3">Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content flex-1 flex flex-col overflow-hidden" id="main-content">
        <!-- Navbar -->
        <header class="navbar">
            <div class="flex items-center justify-between p-4">
                <button class="md:hidden text-gray-600" onclick="toggleSidebar()">
                    <i class="fas fa-bars text-xl"></i>
                </button>
                
                <div class="flex items-center space-x-4 ml-auto">
                    <div class="relative">
                        <button class="p-2 rounded-full hover:bg-gray-100 relative">
                            <i class="fas fa-bell text-xl text-gray-600"></i>
                            <span class="notification-dot"></span>
                        </button>
                    </div>
                    
                    <!-- Dropdown Profil dengan Alpine.js -->
                    <div class="relative" x-data="{ open: false }">
                        <button 
                            @click="open = !open" 
                            class="flex items-center space-x-2 focus:outline-none"
                        >
                            <div class="avatar">{{ substr(Auth::user()->nama, 0, 2) }}</div>
                            <div class="hidden md:block text-left">
                                <p class="text-sm font-medium">{{ Auth::user()->nama }}</p>
                                <p class="text-xs text-gray-500">CV Creato Visual</p>
                            </div>
                            <i class="fas fa-chevron-down text-gray-500 transition-transform duration-200" :class="{ 'transform rotate-180': open }"></i>
                        </button>
                        
                        <!-- Dropdown Menu -->
                        <div 
                            x-show="open" 
                            @click.away="open = false" 
                            x-transition:enter="transition ease-out duration-100"
                            x-transition:enter-start="transform opacity-0 scale-95"
                            x-transition:enter-end="transform opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-75"
                            x-transition:leave-start="transform opacity-100 scale-100"
                            x-transition:leave-end="transform opacity-0 scale-95"
                            class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-1 z-50 border border-gray-200"
                            style="display: none;"
                        >
                            <a href="{{ route('profile.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 flex items-center">
                                <i class="fas fa-user-circle mr-2 w-4 text-center"></i> Profil Saya
                            </a>
                            <div class="border-t border-gray-100 my-1"></div>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 flex items-center">
                                    <i class="fas fa-sign-out-alt mr-2 w-4 text-center"></i> Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Content Area -->
        <main class="flex-1 overflow-y-auto scrollbar-hide p-4 md:p-6">
            @yield('content')
        </main>
    </div>

    <script>
        // Toggle sidebar function
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('main-content');
            const overlay = document.getElementById('mobile-overlay');
            const logoText = document.getElementById('logo-text');
            const menuText = document.querySelectorAll('.menu-text');
            
            if (window.innerWidth < 768) {
                // Mobile behavior
                sidebar.classList.toggle('open');
                overlay.classList.toggle('open');
            } else {
                // Desktop behavior
                sidebar.classList.toggle('sidebar-mini');
                mainContent.classList.toggle('main-content-full');
                
                if (sidebar.classList.contains('sidebar-mini')) {
                    logoText.classList.add('hidden');
                    menuText.forEach(item => {
                        item.classList.add('hidden');
                    });
                } else {
                    logoText.classList.remove('hidden');
                    menuText.forEach(item => {
                        item.classList.remove('hidden');
                    });
                }
            }
        }

        // Initialize sidebar toggle
        document.getElementById('toggle-sidebar').addEventListener('click', toggleSidebar);

        // Close sidebar when clicking on mobile overlay
        document.getElementById('mobile-overlay').addEventListener('click', toggleSidebar);

        // Handle responsive behavior
        function handleResize() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('main-content');
            const overlay = document.getElementById('mobile-overlay');
            
            if (window.innerWidth >= 768) {
                // Desktop - ensure sidebar is visible
                sidebar.classList.remove('open');
                overlay.classList.remove('open');
                sidebar.classList.remove('sidebar-mini');
                mainContent.classList.remove('main-content-full');
                
                // Show all text elements
                document.getElementById('logo-text').classList.remove('hidden');
                document.querySelectorAll('.menu-text').forEach(item => {
                    item.classList.remove('hidden');
                });
            } else {
                // Mobile - ensure sidebar is hidden by default
                sidebar.classList.remove('sidebar-mini');
                mainContent.classList.remove('main-content-full');
                sidebar.classList.remove('open');
                overlay.classList.remove('open');
            }
        }

        // Initial call and event listener
        handleResize();
        window.addEventListener('resize', handleResize);

        // Active menu highlighting based on current URL
        function setActiveMenu() {
            const currentPath = window.location.pathname;
            const menuItems = document.querySelectorAll('.menu-item');
            
            menuItems.forEach(item => {
                const link = item.querySelector('a');
                if (link) {
                    const href = link.getAttribute('href');
                    if (href && currentPath.startsWith(href)) {
                        item.classList.add('active');
                    } else {
                        item.classList.remove('active');
                    }
                }
            });
        }

        // Set active menu on page load
        document.addEventListener('DOMContentLoaded', setActiveMenu);
    </script>
    
    @stack('scripts')
</body>
</html>