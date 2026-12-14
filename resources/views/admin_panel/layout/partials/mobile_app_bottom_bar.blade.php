@php
    $authUser = Auth::user();
    $isAdminUser = $authUser && ($authUser->isSuperAdmin() || $authUser->usertype === 'admin');
    $isEmployee = $authUser && $authUser->usertype !== 'admin';
    $isCycleCountRoute = request()->is('cycle-count*');
    $isPortalRoute = request()->is('staff-portal*') || request()->is('employee/variant-images*');

    $canCycleCount = $isAdminUser || ($authUser && $authUser->can('cycle_count.view'));
    $canVariantImages = $isAdminUser || ($authUser && $authUser->canAny(['variant_images.view', 'variant_images.edit', 'products.edit']));
    $canAttendance = $isAdminUser || ($authUser && $authUser->canAny(['my_attendance.view', 'hr.attendance.view']));
@endphp

<!-- Fixed Native App Bottom Navigation Bar (Visible only on < 992px) -->
<nav class="app-mobile-bottom-bar d-flex d-lg-none" aria-label="Mobile Bottom Navigation">
    @if($isEmployee)
        {{-- ===============================================
             UNIFIED STAFF ERP MOBILE APP BOTTOM NAVIGATION
             =============================================== --}}
        <!-- Tab 1: Staff Portal Home -->
        <a href="{{ $isEmployee ? route('employee.portal') : url('/home') }}" class="bottom-tab-item {{ request()->routeIs('employee.portal') || ((request()->is('home') || request()->is('dashboard')) && !$isCycleCountRoute) ? 'active' : '' }}">
            <div class="bottom-tab-icon">
                <i class="fas fa-th-large"></i>
            </div>
            <span class="bottom-tab-label">Portal</span>
        </a>

        <!-- Tab 2: Cycle Counts (Only if permitted) -->
        @if($canCycleCount)
            <a href="{{ route('cycle_count.index') }}" class="bottom-tab-item {{ request()->is('cycle-count*') && !request()->routeIs('cycle_count.sheet') ? 'active' : '' }}">
                <div class="bottom-tab-icon">
                    <i class="far fa-check-square"></i>
                </div>
                <span class="bottom-tab-label">Counts</span>
            </a>
        @endif

        <!-- Tab 3: Scanner (if on sheet) OR Variant Images (if permitted) -->
        @if(request()->routeIs('cycle_count.sheet'))
            <a href="javascript:void(0)" class="bottom-tab-item active" onclick="document.getElementById('mQuickScannerInput')?.focus();" style="color: #059669 !important;">
                <div class="bottom-tab-icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 7V5a2 2 0 0 1 2-2h2"></path>
                        <path d="M17 3h2a2 2 0 0 1 2 2v2"></path>
                        <path d="M21 17v2a2 2 0 0 1-2 2h-2"></path>
                        <path d="M7 21H5a2 2 0 0 1-2-2v-2"></path>
                        <line x1="7" y1="8" x2="7" y2="16"></line>
                        <line x1="10" y1="8" x2="10" y2="16"></line>
                        <line x1="13" y1="8" x2="13" y2="16"></line>
                        <line x1="17" y1="8" x2="17" y2="16"></line>
                    </svg>
                </div>
                <span class="bottom-tab-label" style="color: #059669 !important; font-weight: 700;">Scanner</span>
            </a>
        @elseif($canVariantImages)
            <a href="{{ route('employee.variant_images.index') }}" class="bottom-tab-item {{ request()->is('employee/variant-images*') ? 'active' : '' }}">
                <div class="bottom-tab-icon">
                    <i class="fas fa-images"></i>
                </div>
                <span class="bottom-tab-label">Images</span>
            </a>
        @endif

        <!-- Tab 4: My Attendance (Only if permitted) -->
        @if($canAttendance)
            <a href="{{ route('my-attendance') }}" class="bottom-tab-item {{ request()->is('my-attendance*') ? 'active' : '' }}">
                <div class="bottom-tab-icon">
                    <i class="fas fa-user-clock"></i>
                </div>
                <span class="bottom-tab-label">Attendance</span>
            </a>
        @endif

        <!-- Tab 5: App Menu Drawer Trigger -->
        <button type="button" class="bottom-tab-item" id="bottomDrawerTriggerBtn" aria-label="Open Navigation Menu">
            <div class="bottom-tab-icon">
                <i class="fas fa-bars"></i>
            </div>
            <span class="bottom-tab-label">Menu</span>
        </button>
    @else
        {{-- ===============================================
             ADMIN & MANAGER BOTTOM NAVIGATION
             =============================================== --}}
        <!-- Tab 1: Home / Dashboard -->
        <a href="{{ url('/home') }}" class="bottom-tab-item {{ request()->is('home') || request()->is('dashboard') ? 'active' : '' }}">
            <div class="bottom-tab-icon">
                <i class="fas fa-home"></i>
            </div>
            <span class="bottom-tab-label">Home</span>
        </a>

        <!-- Tab 2: POS Quick Sale -->
        @canany(['sales.create', 'sales.view'])
            <a href="{{ route('pos.index') }}" class="bottom-tab-item {{ request()->is('pos*') ? 'active' : '' }}">
                <div class="bottom-tab-icon">
                    <i class="fas fa-cash-register"></i>
                </div>
                <span class="bottom-tab-label">POS</span>
            </a>
        @else
            <a href="{{ url('sale') }}" class="bottom-tab-item {{ request()->is('sale*') ? 'active' : '' }}">
                <div class="bottom-tab-icon">
                    <i class="fas fa-receipt"></i>
                </div>
                <span class="bottom-tab-label">Sales</span>
            </a>
        @endcanany

        <!-- Tab 3: Products / Stock -->
        @can('products.view')
            <a href="{{ route('product') }}" class="bottom-tab-item {{ request()->is('product*') ? 'active' : '' }}">
                <div class="bottom-tab-icon">
                    <i class="fas fa-boxes-stacked"></i>
                </div>
                <span class="bottom-tab-label">Products</span>
            </a>
        @else
            <a href="{{ route('checkbook.index') }}" class="bottom-tab-item {{ request()->is('checkbook*') ? 'active' : '' }}">
                <div class="bottom-tab-icon">
                    <i class="fas fa-wallet"></i>
                </div>
                <span class="bottom-tab-label">Cashbook</span>
            </a>
        @endcan

        <!-- Tab 4: Physical Cycle Counts & Audit -->
        <a href="{{ route('cycle_count.index') }}" class="bottom-tab-item {{ request()->is('cycle-count*') ? 'active' : '' }}">
            <div class="bottom-tab-icon">
                <i class="fas fa-clipboard-check"></i>
            </div>
            <span class="bottom-tab-label">Audit</span>
        </a>

        <!-- Tab 5: App Menu Drawer Trigger -->
        <button type="button" class="bottom-tab-item" id="bottomDrawerTriggerBtn" aria-label="Open Navigation Menu">
            <div class="bottom-tab-icon">
                <i class="fas fa-bars"></i>
            </div>
            <span class="bottom-tab-label">Menu</span>
        </button>
    @endif
</nav>
