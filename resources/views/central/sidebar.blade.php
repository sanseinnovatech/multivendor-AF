@php
    use App\Helpers\PermissionHelper;
    $vendor = request()->route('vendor');           // null/empty = central
    $can = fn($key) => (PermissionHelper::hasPermission($key)->read ?? false);
    $isCentral = empty($vendor);
@endphp

<aside class="position-fixed bg-white topBar w-100 bg-light pt-3 px-4 shadow-lg"
       id="top-bar"
       style="min-height:70px;z-index:9;left:0;user-select:none;">
  <nav class="sidebar-nav scroll-sidebar" id="top-bar-content">
    <ul id="sidebarnav"
        class="d-flex flex-row flex-nowrap align-items-center gap-3 mb-0">

      {{-- DASHBOARD (anchor pertama) --}}
      <li class="sidebar-item">
        <a class="sidebar-link btn border-0 px-3 py-1 {{ $vendor ? 'btn-outline-primary' : (request()->routeIs('central.dashboard') ? 'btn-primary text-white' : 'btn-outline-primary') }}"
           href="{{ $vendor ? route('dashboard', ['vendor' => $vendor]) : route('central.dashboard') }}">
          <i class="ti ti-dashboard me-1"></i>
          <span class="hide-menu">DASHBOARD</span>
        </a>
      </li>

      {{-- ====== MENU KHUSUS CENTRAL (tidak ada vendor di URL) ====== --}}
      @if ($isCentral)
        {{-- Kelola Tenant --}}
        <li class="sidebar-item">
          <a class="sidebar-link btn border-0 px-3 py-1 {{ request()->routeIs('central.tenants.*') ? 'btn-primary text-white' : 'btn-outline-primary' }}"
             href="{{ route('central.tenants.index') }}">
            <i class="ti ti-building-store me-1"></i>
            <span class="hide-menu">TENANT</span>
          </a>
        </li>

        {{-- Kelola User Central --}}
        <li class="sidebar-item">
          <a class="sidebar-link btn border-0 px-3 py-1 {{ request()->routeIs('central.users.*') ? 'btn-primary text-white' : 'btn-outline-primary' }}"
             href="{{ route('central.users.index') }}">
            <i class="ti ti-users me-1"></i>
            <span class="hide-menu">USER (CENTRAL)</span>
          </a>
        </li>

        {{-- Kelola Role Central --}}
        <li class="sidebar-item">
          <a class="sidebar-link btn border-0 px-3 py-1 {{ request()->routeIs('central.roles.*') ? 'btn-primary text-white' : 'btn-outline-primary' }}"
             href="{{ route('central.roles.index') }}">
            <i class="ti ti-shield-lock me-1"></i>
            <span class="hide-menu">ROLE (CENTRAL)</span>
          </a>
        </li>

        {{-- Masuk ke Vendor (Login Selector) --}}
        <li class="sidebar-item">
          <a class="sidebar-link btn border-0 px-3 py-1 {{ request()->routeIs('login.selector') ? 'btn-primary text-white' : 'btn-outline-secondary' }}"
             href="{{ route('login.selector') }}">
            <i class="ti ti-login me-1"></i>
            <span class="hide-menu">PILIH VENDOR</span>
          </a>
        </li>
      @endif


    </ul>
  </nav>
</aside>
