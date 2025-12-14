<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ url('/') }}">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-university"></i>
        </div>
        <div class="sidebar-brand-text mx-3">Prodi TI</div>
    </a>

    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item {{ request()->is('dashboard*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ url('/dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    @if(isset($menus))
        @foreach ($menus as $menu)
            @if ($menu->children->isEmpty())
                <li class="nav-item {{ request()->is(ltrim($menu->url, '/').'*') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ url($menu->url) }}">
                        <i class="fas fa-fw fa-folder"></i>
                        <span>{{ $menu->name }}</span>
                    </a>
                </li>
            @else
                <li class="nav-item">
                    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapse{{ $menu->id }}"
                        aria-expanded="true" aria-controls="collapse{{ $menu->id }}">
                        <i class="fas fa-fw fa-folder"></i>
                        <span>{{ $menu->name }}</span>
                    </a>
                    <div id="collapse{{ $menu->id }}" class="collapse" aria-labelledby="heading{{ $menu->id }}" data-parent="#accordionSidebar">
                        <div class="bg-white py-2 collapse-inner rounded">
                            @foreach ($menu->children as $child)
                                <a class="collapse-item" href="{{ url($child->url) }}">{{ $child->name }}</a>
                            @endforeach
                        </div>
                    </div>
                </li>
            @endif
        @endforeach
    @endif


    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>