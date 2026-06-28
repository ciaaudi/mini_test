<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sales Inventory System')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/2.0.8/css/dataTables.bootstrap5.css" rel="stylesheet">

    <style>
        :root {
            --navy-950: #07111f;
            --navy-900: #0b1b31;
            --navy-800: #102a46;
            --navy-700: #15395e;
            --navy-600: #1d4b78;
            --teal-400: #2dd4bf;
            --surface: #ffffff;
            --soft: #f6f8fb;
            --line: #d9e2ef;
            --muted: #66758a;
        }

        * {
            min-width: 0;
        }

        body {
            background: #eef3f9;
            color: #182333;
            font-size: 0.95rem;
            -webkit-font-smoothing: antialiased;
        }

        body.sidebar-open {
            overflow: hidden;
        }

        .app-shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 284px minmax(0, 1fr);
        }

        .sidebar {
            background:
                linear-gradient(180deg, rgba(45, 212, 191, .08), rgba(45, 212, 191, 0) 34%),
                linear-gradient(180deg, var(--navy-950), var(--navy-900));
            color: #fff;
            position: sticky;
            top: 0;
            height: 100vh;
            padding: 1rem;
            display: flex;
            flex-direction: column;
            border-right: 1px solid rgba(255, 255, 255, .08);
            z-index: 1040;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: .75rem;
            padding: .35rem .35rem 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, .12);
            font-weight: 700;
            letter-spacing: 0;
        }

        .brand-icon {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            display: grid;
            place-items: center;
            background: var(--teal-400);
            color: var(--navy-950);
            flex: 0 0 auto;
            box-shadow: 0 10px 28px rgba(45, 212, 191, .22);
        }

        .brand-title {
            line-height: 1.15;
        }

        .sidebar-close {
            width: 36px;
            height: 36px;
            display: none;
            place-items: center;
            margin-left: auto;
            border: 1px solid rgba(255, 255, 255, .14);
            color: #e6eef8;
            background: rgba(255, 255, 255, .06);
            border-radius: 8px;
        }

        .nav-menu {
            margin-top: 1rem;
            display: grid;
            gap: .25rem;
            overflow-y: auto;
            padding-right: .15rem;
        }

        .nav-section {
            color: #7f92ab;
            font-size: .72rem;
            font-weight: 700;
            text-transform: uppercase;
            margin: 1rem .75rem .35rem;
        }

        .nav-link {
            color: #cbd8e8;
            border-radius: 8px;
            padding: .72rem .8rem;
            display: flex;
            align-items: center;
            gap: .75rem;
            position: relative;
            font-weight: 600;
            min-height: 44px;
            transition: background-color .16s ease, color .16s ease, transform .16s ease;
        }

        .nav-link i {
            width: 22px;
            height: 22px;
            display: grid;
            place-items: center;
            color: #9fb1c8;
            font-size: 1.05rem;
        }

        .nav-link:hover,
        .nav-link.active {
            color: #fff;
            background: rgba(255, 255, 255, .09);
        }

        .nav-link:hover {
            transform: translateX(2px);
        }

        .nav-link.active {
            box-shadow: inset 3px 0 0 var(--teal-400);
        }

        .nav-link.active i {
            color: var(--teal-400);
        }

        .sidebar-profile {
            margin-top: auto;
            border: 1px solid rgba(255, 255, 255, .12);
            background: rgba(255, 255, 255, .06);
            border-radius: 8px;
            padding: .85rem;
        }

        .sidebar-profile small {
            color: #9fb1c8;
        }

        .main-panel {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            background: rgba(255, 255, 255, .92);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--line);
            padding: .85rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 10;
            gap: 1rem;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: .85rem;
        }

        .sidebar-toggle {
            width: 40px;
            height: 40px;
            display: none;
            place-items: center;
            border: 1px solid var(--line);
            background: var(--surface);
            color: var(--navy-800);
            border-radius: 8px;
        }

        .page-heading {
            line-height: 1.2;
        }

        .page-heading h1 {
            font-size: 1.2rem;
            font-weight: 750;
            margin: 0;
            color: #162236;
        }

        .page-heading small {
            color: var(--muted);
            display: block;
            margin-top: .2rem;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: .6rem;
            flex: 0 0 auto;
        }

        .quick-action-btn {
            border-color: #c9d6e6;
            color: var(--navy-800);
            font-weight: 600;
            background: #fff;
        }

        .user-menu-btn {
            min-height: 40px;
            border: 1px solid #c9d6e6;
            background: #fff;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: .55rem;
            padding: .35rem .65rem;
        }

        .user-avatar {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            display: grid;
            place-items: center;
            background: #e8f7f5;
            color: #087f72;
            font-weight: 800;
            flex: 0 0 auto;
        }

        .dropdown-item i {
            color: var(--navy-700);
        }

        .content {
            padding: 1.5rem;
            flex: 1 0 auto;
        }

        .page-card,
        .metric-card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 8px;
            box-shadow: 0 10px 28px rgba(7, 17, 31, .055);
        }

        .page-card {
            padding: 1.25rem;
        }

        .metric-card {
            padding: 1.1rem;
            height: 100%;
        }

        .metric-icon {
            width: 42px;
            height: 42px;
            border-radius: 8px;
            display: grid;
            place-items: center;
            background: #e8f7f5;
            color: #087f72;
        }

        .btn-primary,
        .btn-primary:focus {
            background: var(--navy-700);
            border-color: var(--navy-700);
        }

        .btn-primary:hover {
            background: var(--navy-800);
            border-color: var(--navy-800);
        }

        .table thead th {
            background: #f4f7fb;
            color: #34445a;
            font-weight: 700;
            white-space: nowrap;
        }

        .form-label {
            font-weight: 600;
            color: #26364a;
        }

        .required::after {
            content: " *";
            color: #dc3545;
        }

        .app-footer {
            border-top: 1px solid var(--line);
            background: rgba(255, 255, 255, .72);
            padding: .9rem 1.5rem;
            color: var(--muted);
            font-size: .86rem;
        }

        .sidebar-backdrop {
            display: none;
        }

        @media (max-width: 991.98px) {
            .app-shell {
                display: block;
            }

            .sidebar {
                position: fixed;
                left: 0;
                top: 0;
                bottom: 0;
                width: min(86vw, 320px);
                height: 100vh;
                transform: translateX(-105%);
                transition: transform .22s ease;
                box-shadow: 24px 0 70px rgba(7, 17, 31, .34);
            }

            body.sidebar-open .sidebar {
                transform: translateX(0);
            }

            .sidebar-close,
            .sidebar-toggle {
                display: grid;
            }

            .sidebar-backdrop {
                position: fixed;
                inset: 0;
                background: rgba(7, 17, 31, .52);
                z-index: 1030;
            }

            body.sidebar-open .sidebar-backdrop {
                display: block;
            }

            .nav-menu {
                grid-template-columns: 1fr;
            }

            .topbar {
                padding: .75rem 1rem;
                align-items: flex-start;
            }

            .page-heading h1 {
                font-size: 1.05rem;
            }

            .page-heading small {
                max-width: 56vw;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            .content {
                padding: 1rem;
            }

            .page-card {
                padding: 1rem;
            }

            .app-footer {
                padding: .85rem 1rem;
            }
        }

        @media (max-width: 575.98px) {
            body {
                font-size: .9rem;
            }

            .topbar {
                gap: .65rem;
            }

            .quick-action-btn .label,
            .user-menu-btn .user-name,
            .topbar-date {
                display: none !important;
            }

            .user-menu-btn {
                padding: .3rem;
            }

            .metric-card {
                padding: .95rem;
            }

            .table-responsive {
                border: 1px solid var(--line);
                border-radius: 8px;
            }

            .table-responsive .table {
                margin-bottom: 0;
            }
        }

        @media print {
            .sidebar,
            .topbar,
            .app-footer,
            .sidebar-backdrop,
            .no-print {
                display: none !important;
            }

            .app-shell {
                display: block;
            }

            .content {
                padding: 0;
            }

            .page-card {
                border: none;
                box-shadow: none;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="app-shell">
        @include('partials.sidebar')
        <div class="sidebar-backdrop" data-sidebar-close></div>
        <main class="main-panel">
            @include('partials.navbar')
            <div class="content">
                @include('partials.alert')
                @yield('content')
            </div>
            @include('partials.footer')
        </main>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.datatables.net/2.0.8/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.0.8/js/dataTables.bootstrap5.js"></script>
    <script>
        async function submitAjaxForm(form) {
            const submitButton = form.querySelector('[type="submit"]');
            const originalHtml = submitButton ? submitButton.innerHTML : '';

            if (submitButton) {
                submitButton.disabled = true;
                submitButton.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Processing';
            }

            try {
                const response = await fetch(form.action, {
                    method: form.method || 'POST',
                    body: new FormData(form),
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });
                const payload = await response.json();

                if (!response.ok || !payload.success) {
                    const errors = payload.errors ? Object.values(payload.errors).flat().join('<br>') : payload.message;

                    Swal.fire({
                        icon: 'error',
                        title: 'Request Failed',
                        html: errors || 'Please check your input and try again.',
                    });

                    return;
                }

                await Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: payload.message,
                    showConfirmButton: false,
                    timer: 1800,
                    timerProgressBar: true,
                });

                if (payload.redirect) {
                    window.location.href = payload.redirect;
                } else {
                    window.location.reload();
                }
            } catch (error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Request Failed',
                    text: 'The server response could not be processed.',
                });
            } finally {
                if (submitButton) {
                    submitButton.disabled = false;
                    submitButton.innerHTML = originalHtml;
                }
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('[data-sidebar-toggle]').forEach((button) => {
                button.addEventListener('click', () => {
                    document.body.classList.add('sidebar-open');
                });
            });

            document.querySelectorAll('[data-sidebar-close]').forEach((button) => {
                button.addEventListener('click', () => {
                    document.body.classList.remove('sidebar-open');
                });
            });

            document.querySelectorAll('.sidebar .nav-link').forEach((link) => {
                link.addEventListener('click', () => {
                    document.body.classList.remove('sidebar-open');
                });
            });

            document.querySelectorAll('[data-datatable]').forEach((table) => {
                new DataTable(table);
            });

            document.querySelectorAll('[data-ajax-form]').forEach((form) => {
                form.addEventListener('submit', (event) => {
                    event.preventDefault();
                    submitAjaxForm(form);
                });
            });

            document.querySelectorAll('[data-confirm-delete]').forEach((form) => {
                form.addEventListener('submit', (event) => {
                    event.preventDefault();

                    Swal.fire({
                        title: 'Delete this record?',
                        text: 'This action cannot be undone.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#15395e',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Yes, delete it',
                        cancelButtonText: 'Cancel'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            submitAjaxForm(form);
                        }
                    });
                });
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
