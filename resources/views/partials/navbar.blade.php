<header class="topbar">
    <div class="topbar-left">
        <button type="button" class="sidebar-toggle no-print" data-sidebar-toggle aria-label="Open navigation">
            <i class="bi bi-list"></i>
        </button>
        <div class="page-heading">
            <h1>@yield('page_title', 'Dashboard')</h1>
            <small>@yield('page_description', 'Monitor products, customers, and sales transactions.')</small>
        </div>
    </div>
    <div class="topbar-actions">
        <div class="topbar-date d-none d-md-flex align-items-center gap-2 text-muted">
            <i class="bi bi-calendar3"></i>
            <span>{{ now()->format('d M Y') }}</span>
        </div>
        <div class="dropdown no-print">
            <button class="btn btn-sm dropdown-toggle quick-action-btn" type="button" data-bs-toggle="dropdown">
                <i class="bi bi-plus-lg"></i>
                <span class="label">Create</span>
            </button>
            <div class="dropdown-menu dropdown-menu-end">
                <a class="dropdown-item" href="{{ route('transactions.create') }}">
                    <i class="bi bi-receipt me-2"></i>Transaction
                </a>
                <a class="dropdown-item" href="{{ route('purchases.create') }}">
                    <i class="bi bi-bag-plus me-2"></i>Purchase
                </a>
                <a class="dropdown-item" href="{{ route('products.create') }}">
                    <i class="bi bi-box me-2"></i>Product
                </a>
                <a class="dropdown-item" href="{{ route('customers.create') }}">
                    <i class="bi bi-person-plus me-2"></i>Customer
                </a>
            </div>
        </div>
        <div class="dropdown no-print">
            <button class="user-menu-btn dropdown-toggle" type="button" data-bs-toggle="dropdown">
                <span class="user-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}</span>
                <span class="user-name">{{ auth()->user()->name ?? 'User' }}</span>
            </button>
            <div class="dropdown-menu dropdown-menu-end">
                <div class="dropdown-header">
                    <div class="fw-semibold">{{ auth()->user()->email ?? '' }}</div>
                    <small class="text-muted">{{ ucfirst(auth()->user()->role ?? 'staff') }}</small>
                </div>
                <div class="dropdown-divider"></div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="dropdown-item">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
