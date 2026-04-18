<div class="sidebar d-none d-lg-block">
    <h4>RBAC Admin</h4>

    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"><i class="bx bx-home"></i> Dashboard</a>

    @if(Auth::user()->can('user.list'))
        <a href="{{route('users.index')}}" class="{{ request()->routeIs('users.*') ? 'active' : '' }}"><i class="bx bx-user"></i> Users</a>
    @endif

    @if(Auth::user()->can('role.list'))
        <a href="{{route('roles.index')}}" class="{{ request()->routeIs('roles.*') ? 'active' : '' }}"><i class="bx bx-lock"></i> Roles</a>
    @endif

    @if(Auth::user()->can('permission.list'))
        <a href="{{route('permissions.index')}}" class="{{ request()->routeIs('permissions.*') ? 'active' : '' }}"><i class="bx bx-lock-alt"></i> Permissions</a>
    @endif

    @if(Auth::user()->can('permission category.list'))
        <a href="{{route('permission-group.index')}}" class="{{ request()->routeIs('permission-group.*') ? 'active' : '' }}"><i class="bx bx-shield-quarter"></i> Permission Groups</a>
    @endif

    <a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile') ? 'active' : '' }}"><i class="bx bx-user-circle"></i> Profile</a>
    <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
        <i class='bx bx-log-out'></i>
        <span>Logout</span>
    </a>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
        @csrf
    </form>

</div>

<div class="offcanvas offcanvas-start text-white" tabindex="-1" id="mobileSidebar" style="background: linear-gradient(135deg, #4e73df, #1cc88a);">

    <div class="offcanvas-header">
        <h5 class="offcanvas-title">RBAC Admin</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>

    <div class="offcanvas-body">
        <a class="d-block text-white py-2 text-decoration-none {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>

        @if(Auth::user()->can('user.list'))
            <a class="d-block text-white py-2 text-decoration-none {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{route('users.index')}}">Users</a>
        @endif

        @if(Auth::user()->can('role.list'))
            <a class="d-block text-white py-2 text-decoration-none" {{ request()->routeIs('roles.*') ? 'active' : '' }} href="{{route('roles.index')}}">Roles</a>
        @endif

        @if(Auth::user()->can('permission.list'))
            <a class="d-block text-white py-2 text-decoration-none {{ request()->routeIs('permissions.*') ? 'active' : '' }}" href="{{route('permissions.index')}}">Permissions</a>
        @endif

        @if(Auth::user()->can('permission category.list'))
            <a class="d-block text-white py-2 text-decoration-none {{ request()->routeIs('permission-group.*') ? 'active' : '' }}" href="{{route('permission-group.index')}}">Permission Groups</a>
        @endif
        
        <a class="d-block text-white py-2 text-decoration-none {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.edit') }}">Profile</a>
        <a class="d-block text-white py-2 text-decoration-none" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            Logout
        </a>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
        </form>
    </div>

</div>