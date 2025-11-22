<div class="vertical-menu">
    <!-- LOGO -->
    <div class="navbar-brand-box">
        <a href="{{ url('index') }}" class="logo logo-dark">
            <span class="logo-sm">
                <img src="{{ URL::asset('/assets/images/logo-sm.png') }}" alt="" height="22">
            </span>
            <span class="logo-lg">
                <img src="{{ URL::asset('/assets/images/logo-dark.png') }}" alt="" height="20">
            </span>
        </a>

        <a href="{{ url('index') }}" class="logo logo-light">
            <span class="logo-sm">
                <img src="{{ URL::asset('/assets/images/logo-sm.png') }}" alt="" height="22">
            </span>
            <span class="logo-lg">
                <img src="{{ URL::asset('/assets/images/logo-light.png') }}" alt="" height="20">
            </span>
        </a>
    </div>

    <div data-simplebar class="sidebar-menu-scroll">
        <div id="sidebar-menu">
            <ul class="metismenu list-unstyled" id="side-menu">

                <!-- Sección: Inicio -->
                <li class="menu-title">Menú Principal</li>
                <li>
                    <a href="{{ url('index') }}">
                        <i class="uil-home-alt"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <!-- Sección: Ventas -->
                <li class="menu-title">Ventas</li>

                @can('ver pedidos')
                <li>
                    <a href="{{ route('pedidos.index') }}">
                        <i class="uil-notes"></i>
                        <span>Pedidos</span>
                    </a>
                </li>
                @endcan

                @can('ver comprobantes')
                <li>
                    <a href="{{ route('comprobantes.index') }}">
                        <i class="uil-receipt"></i>
                        <span>Comprobantes</span>
                    </a>
                </li>
                @endcan

                <!-- Sección: Caja -->
                @can('ver caja')
                <li class="menu-title">Caja</li>

                <li>
                    <a href="{{ route('caja.index') }}">
                        <i class="uil-money-bill"></i>
                        <span>Gestión de Caja</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('caja.historial') }}">
                        <i class="uil-history"></i>
                        <span>Historial de Caja</span>
                    </a>
                </li>
                @endcan

                <!-- Sección: Gestión -->
                <li class="menu-title">Gestión</li>

                @can('ver clientes')
                <li>
                    <a href="{{ route('clientes.index') }}">
                        <i class="uil-user"></i>
                        <span>Clientes</span>
                    </a>
                </li>
                @endcan

                @can('ver productos')
                <li>
                    <a href="{{ route('productos.index') }}">
                        <i class="uil-box"></i>
                        <span>Productos</span>
                    </a>
                </li>
                @endcan

                @can('ver categorias')
                <li>
                    <a href="{{ route('categorias.index') }}">
                        <i class="uil-layer-group"></i>
                        <span>Categorías</span>
                    </a>
                </li>
                @endcan

                @can('ver mesas')
                <li>
                    <a href="{{ route('mesas.index') }}">
                        <i class="uil-chair"></i>
                        <span>Mesas</span>
                    </a>
                </li>
                @endcan

                <!-- Sección: Administración -->
                <li class="menu-title">Administración</li>

                @can('ver usuarios')
                <li>
                    <a href="{{ route('usuarios.index') }}">
                        <i class="uil-user-circle"></i>
                        <span>Usuarios</span>
                    </a>
                </li>
                @endcan

                @can('ver roles')
                <li>
                    <a href="{{ route('roles.index') }}">
                        <i class="uil-shield-check"></i>
                        <span>Roles</span>
                    </a>
                </li>
                @endcan

                @can('ver reportes')
                <li>
                    <a href="{{ route('reportes.index') }}">
                        <i class="uil-chart-line"></i>
                        <span>Reportes</span>
                    </a>
                </li>
                @endcan

            </ul>
        </div>
    </div>
</div>
