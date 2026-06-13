<!DOCTYPE html>
<html lang="km">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@100..700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Kantumruy Pro', sans-serif;
            background: #f4f6f9;
            overflow: hidden;
        }

        /* ================= SIDEBAR ================= */
        #sidebar-wrapper {
            width: 260px;
            height: 100vh;
            background: #2c3e50;
            position: fixed;
            top: 0;
            left: 0;
            display: flex;
            flex-direction: column;
            transition: .3s;
        }

        #sidebar-wrapper.toggled {
            left: -260px;
        }

        .sidebar-header {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid #34495e;
            color: #fff;
        }

        .sidebar-body {
            flex: 1;
            overflow-y: auto;
        }

        .sidebar-body a {
            color: #bdc3c7;
            text-decoration: none;
            display: block;
            padding: 12px 20px;
            transition: .2s;
        }

        .sidebar-body a:hover,
        .sidebar-body a.active {
            background: #1a252f;
            color: #fff;
            border-left: 4px solid #3498db;
        }

        .menu-title {
            padding: 15px 20px 5px;
            font-size: 12px;
            color: #95a5a6;
            font-weight: bold;
        }

        .sidebar-footer {
            padding: 12px;
            border-top: 1px solid #34495e;
        }

        .logout-btn {
            color: #ff6b6b;
            text-decoration: none;
            display: block;
            padding: 10px;
        }

        .logout-btn:hover {
            background: #1a252f;
            color: #fff;
        }

        /* Scrollbar */
        .sidebar-body::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar-body::-webkit-scrollbar-thumb {
            background: #3498db;
            border-radius: 10px;
        }

        /* ================= CONTENT ================= */
        #page-content-wrapper {
            margin-left: 260px;
            height: 100vh;
            overflow: hidden;
            transition: .3s;
        }

        #page-content-wrapper.full {
            margin-left: 0;
        }

        .main-content {
            height: calc(100vh - 70px);
            overflow-y: auto;
            padding: 15px;
        }

        .main-content::-webkit-scrollbar {
            width: 6px;
        }

        .main-content::-webkit-scrollbar-thumb {
            background: #28a745;
            border-radius: 10px;
        }

        /* ================= NAVBAR ================= */
        .navbar {
            background: #fff;
            box-shadow: 0 1px 10px rgba(0, 0, 0, .05);
        }

        /* ================= CARD ================= */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, .08);
        }

        /* ================= MOBILE ================= */
        @media(max-width:992px) {
            #sidebar-wrapper {
                left: -260px;
            }

            #sidebar-wrapper.toggled {
                left: 0;
            }

            #page-content-wrapper {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>

    <div id="sidebar-wrapper">

        <div class="sidebar-header">
            <h4>{{ $setting->shop_name ?? 'LS STORE' }}</h4>
            <span class="badge mt-2 px-3 py-2 {{ Auth::user()->role_id == 1 ? 'bg-danger' : (Auth::user()->role_id == 2 ? 'bg-success' : 'bg-warning text-dark') }}">
                @if(Auth::user()->role_id == 1)
                អ្នកគ្រប់គ្រង (Admin)
                @elseif(Auth::user()->role_id == 2)
                អ្នកគិតលុយ (Cashier)
                @else
                ផ្នែកឃ្លាំង (Stock)
                @endif
            </span>
        </div>

        <div class="sidebar-body">

            <a href="{{ route('dashboard.index') }}"
                class="{{ request()->is('dashboard*') ? 'active' : '' }}">
                <i class="fas fa-home me-2"></i> ផ្ទាំងគ្រប់គ្រង
            </a>

            @if(in_array(Auth::user()->role_id, [1, 2]))
            <div class="menu-title">ប្រព័ន្ធលក់</div>
            <a href="{{ route('pos.index') }}"
                class="{{ request()->is('pos*') ? 'active' : '' }}">
                <i class="fas fa-cash-register me-2"></i> ចំណុចលក់ (POS)
            </a>

            @endif

            {{-- គ្រប់គ្រងឃ្លាំង -> បង្ហាញសម្រាប់ Admin (1) និង Stock (3) ប៉ុណ្ណោះ --}}
            @if(in_array(Auth::user()->role_id, [1, 3]))
            <div class="menu-title">គ្រប់គ្រងស្តុក</div>

            <a href="{{ route('products.index') }}"
                class="{{ request()->is('products*') ? 'active' : '' }}">
                <i class="fas fa-box me-2"></i> ទំនិញ
            </a>

            <a href="{{ route('categories.index') }}"
                class="{{ request()->is('categories*') ? 'active' : '' }}">
                <i class="fas fa-tags me-2"></i> ប្រភេទ
            </a>

            <a href="{{ route('suppliers.index') }}"
                class="{{ request()->is('suppliers*') ? 'active' : '' }}">
                <i class="fas fa-truck me-2"></i> អ្នកផ្គត់ផ្គង់
            </a>

            <a href="{{ route('purchases.index') }}"
                class="{{ request()->is('purchases*') ? 'active' : '' }}">
                <i class="fas fa-shopping-bag me-2"></i> ការទិញចូល
            </a>

            <a href="{{ route('purchase-items.index') }}"
                class="{{ request()->is('purchase-items*') ? 'active' : '' }}">
                <i class="fas fa-boxes me-2"></i> មុខទំនិញទិញចូល
            </a>
            @endif

            {{-- ម្ចាស់ហាង (Super Admin = 1) ម្នាក់គត់ --}}
            @if(Auth::user()->role_id == 1)
            <div class="menu-title">ទិន្នន័យអតិថិជន</div>
            <a href="{{ route('customers.index') }}"
                class="{{ request()->is('customers*') ? 'active' : '' }}">
                <i class="fas fa-user me-2"></i> អតិថិជន
            </a>

            <div class="menu-title">របាយការណ៍</div>
            <a href="{{ route('reports.sales') }}"
                class="{{ request()->is('sales*') ? 'active' : '' }}">
                <i class="fas fa-chart-line me-2"></i> របាយការណ៍លក់
            </a>

            <div class="menu-title">ប្រព័ន្ធ និងបុគ្គលិក</div>
            <a href="{{ route('users.index') }}"
                class="{{ request()->is('users*') ? 'active' : '' }}">
                <i class="fas fa-users me-2"></i> អ្នកប្រើប្រាស់
            </a>

            <a href="{{ route('roles.index') }}"
                class="{{ request()->is('roles*') ? 'active' : '' }}">
                <i class="fas fa-user-shield me-2"></i> សិទ្ធប្រើប្រាស់
            </a>

            <a href="{{ route('settings.index') }}"
                class="{{ request()->is('settings*') ? 'active' : '' }}">
                <i class="fas fa-cogs me-2"></i> ការកំណត់
            </a>
            @endif

            <div class="menu-title">គណនី</div>
            {{-- គ្រប់គ្នាអាចមើលឃើញ --}}
            <a href="{{ route('profiles.index') }}"
                class="{{ request()->is('profiles*') ? 'active' : '' }}">
                <i class="fas fa-user-circle me-2"></i> ប្រវត្តិរូប
            </a>
        </div>

        <div class="sidebar-footer">
            <a href="#" class="logout-btn" onclick="logoutConfirm()">
                <i class="fas fa-sign-out-alt me-2"></i> ចាកចេញ
            </a>
        </div>

    </div>

    <div id="page-content-wrapper">

        <nav class="navbar px-3 py-2">
            <button class="btn btn-outline-secondary" id="menu-toggle">
                <i class="fas fa-bars"></i>
            </button>

            <h6 class="ms-3 mb-0 text-primary fw-bold">
                POS SYSTEM
            </h6>

            <div class="ms-auto fw-bold text-secondary">
                <i class="fas fa-user-circle me-1"></i> {{ Auth::user()->name }}
            </div>
        </nav>

        <div class="main-content">
            @yield('content')
        </div>

    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>

    <script>
        $("#menu-toggle").on("click", function() {
            $("#sidebar-wrapper").toggleClass("toggled");
            $("#page-content-wrapper").toggleClass("full");
        });

        function logoutConfirm() {
            Swal.fire({
                title: 'ចាកចេញពីប្រព័ន្ធ?',
                text: "តើអ្នកពិតជាចង់ចាកចេញមែនទេ?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'បាទ/ចាស',
                cancelButtonText: 'បោះបង់'
            }).then((r) => {
                if (r.isConfirmed) {
                    document.getElementById('logout-form').submit();
                }
            });
        }
    </script>

    <script>
        function showAlert(message, type = 'success') {
            let bgColor = type === 'success' ?
                "linear-gradient(to right, #00b09b, #96c93d)" :
                "linear-gradient(to right, #ff416c, #ff4b2b)";

            Toastify({
                text: message,
                {
                    {
                        --🔄បង្ ហា ញសា រ dynamic ទៅ តា ម Session ផ្ ញើ មក--
                    }
                }
                duration: 3000,
                close: true,
                gravity: "bottom",
                position: "center",
                style: {
                    background: bgColor,
                    borderRadius: "10px",
                    boxShadow: "0 3px 6px -1px rgba(0, 0, 0, 0.12)"
                }
            }).showToast();
        }

        @if(Session::has('success'))
        showAlert("{{ Session::get('success') }}", 'success');
        @endif
        @if(Session::has('error'))
        showAlert("{{ Session::get('error') }}", 'error');
        @endif
    </script>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
        @csrf
    </form>

    @yield('script')

</body>

</html>