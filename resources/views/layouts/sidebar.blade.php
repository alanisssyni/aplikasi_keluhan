<aside class="left-sidebar">
    <div class="scroll-sidebar">
        <nav class="sidebar-nav">
            <ul id="sidebarnav">

                <li class="nav-small-cap">MENU UTAMA</li>

                <li class="sidebar-item {{ request()->routeIs('dashboard.*') ? 'active' : '' }}">
                    <a class="sidebar-link {{ request()->routeIs('dashboard.*') ? 'active' : '' }}" href="{{ route('dashboard.index') }}">
                        <i class="mdi mdi-view-dashboard-outline"></i>
                        <span class="hide-menu">Dashboard</span>
                    </a>
                </li>

                <li class="nav-small-cap">KELOLA DATA</li>

                <li class="sidebar-item {{ request()->routeIs('admin.*') ? 'active' : '' }}">
                    <a class="sidebar-link {{ request()->routeIs('admin.*') ? 'active' : '' }}" href="{{ route('admin.index') }}">
                        <i class="mdi mdi-account-circle-outline"></i>
                        <span class="hide-menu">Admin</span>
                    </a>
                </li>

                <li class="sidebar-item {{ request()->routeIs('peserta.*') ? 'active' : '' }}">
                    <a class="sidebar-link {{ request()->routeIs('peserta.*') ? 'active' : '' }}" href="{{ route('peserta.index') }}">
                        <i class="mdi mdi-account-multiple-outline"></i>
                        <span class="hide-menu">Data Peserta</span>
                    </a>
                </li>

                <li class="sidebar-item {{ request()->routeIs('keluhan.*') ? 'active' : '' }}">
                    <a class="sidebar-link {{ request()->routeIs('keluhan.*') ? 'active' : '' }}" href="{{ route('keluhan.index') }}">
                        <i class="mdi mdi-comment-text-outline"></i>
                        <span class="hide-menu">Data Keluhan</span>
                    </a>
                </li>

                <li class="sidebar-item mt-3">
                    <a href="{{ route('actionLogout') }}" class="sidebar-link logout-link">
                        <i class="mdi mdi-logout"></i>
                        <span class="hide-menu">Logout</span>
                    </a>
                </li>

            </ul>
        </nav>
    </div>
</aside>