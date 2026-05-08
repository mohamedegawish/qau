<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quality Management System</title>

    {{-- Core styles --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/components.css') }}">
    <link rel="stylesheet" href="{{ asset('css/components-styles.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pages-styles.css') }}">
    <link rel="stylesheet" href="{{ asset('css/logout-button.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sidebar-footer.css') }}">

    {{-- Component Scripts (head) --}}
    <script src="{{ asset('js/components/toast.js') }}" defer></script>
    <script src="{{ asset('js/components/modal.js') }}" defer></script>
    <script src="{{ asset('js/components/datatable.js') }}" defer></script>

    {{-- Global configuration and icons --}}
    <script src="{{ asset('js/dashboard-config.js') }}" defer></script>
    <script src="{{ asset('js/icons.js') }}" defer></script>

    {{-- Pages configuration and main script --}}
    <script src="{{ asset('js/pages-config.js') }}" defer></script>
    <script src="{{ asset('js/script.js') }}" defer></script>

    @stack('head')
</head>

<body class="ltr">
    <div id="app">
        @yield('content')
    </div>

    {{-- Mobile sidebar overlay --}}
    <div id="sidebarOverlay" class="sidebar-mobile-overlay" onclick="closeMobileSidebar()"></div>

    @stack('scripts')

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            lucide.createIcons();

            // Initialize language as English (LTR)
            if (!localStorage.getItem('lang')) {
                localStorage.setItem('lang', 'en');
            }
        });

        function toggleMobileSidebar() {
            const sidebar = document.querySelector('.sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            if (sidebar) {
                sidebar.classList.toggle('sidebar-open');
                overlay.classList.toggle('active');
            }
        }

        function closeMobileSidebar() {
            const sidebar = document.querySelector('.sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            if (sidebar) {
                sidebar.classList.remove('sidebar-open');
                overlay.classList.remove('active');
            }
        }
    </script>
</body>

</html>
