<aside class="sidebar">
    <div class="brand">
        <div class="brand-icon">
            <i class="bi bi-box-seam"></i>
        </div>
        <div class="brand-title">
            <div>Sales Inventory</div>
            <small class="text-white-50">Management System</small>
        </div>
        <button type="button" class="sidebar-close" data-sidebar-close aria-label="Close navigation">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <nav class="nav-menu">
        <div class="nav-section">Overview</div>
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard', 'dashboard.index') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i>
            <span>Dashboard</span>
        </a>

        <div class="nav-section">Master Data</div>
        <a href="{{ route('products.index') }}" class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
            <i class="bi bi-boxes"></i>
            <span>Products</span>
        </a>
        <a href="{{ route('customers.index') }}" class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i>
            <span>Customers</span>
        </a>

        <div class="nav-section">Operations</div>
        <a href="{{ route('transactions.index') }}" class="nav-link {{ request()->routeIs('transactions.*') ? 'active' : '' }}">
            <i class="bi bi-receipt"></i>
            <span>Transactions</span>
        </a>
        <a href="{{ route('purchases.index') }}" class="nav-link {{ request()->routeIs('purchases.*') ? 'active' : '' }}">
            <i class="bi bi-bag-plus"></i>
            <span>Purchases</span>
        </a>

        <div class="nav-section">Management</div>
        <a href="{{ route('reports.profit') }}" class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
            <i class="bi bi-graph-up-arrow"></i>
            <span>Reports</span>
        </a>
        <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
            <i class="bi bi-person-gear"></i>
            <span>User Management</span>
        </a>
    </nav>

    <div class="sidebar-profile">
        <div class="d-flex align-items-center gap-2">
            <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}</div>
            <div>
                <div class="fw-semibold text-truncate">{{ auth()->user()->name ?? 'User' }}</div>
                <small>{{ ucfirst(auth()->user()->role ?? 'staff') }} Account</small>
            </div>
        </div>
    </div>
</aside>
