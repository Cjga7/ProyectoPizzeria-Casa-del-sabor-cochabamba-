<div class="vertical-menu">
    <!-- LOGO -->
    <div class="navbar-brand-box">
        <a href="{{url('index')}}" class="logo logo-dark">
            <span class="logo-sm">
                <img src="{{ URL::asset('/assets/images/logo-sm.png') }}" alt="" height="22">
            </span>
            <span class="logo-lg">
                <img src="{{ URL::asset('/assets/images/logo-dark.png') }}" alt="" height="20">
            </span>
        </a>

        <a href="{{url('index')}}" class="logo logo-light">
            <span class="logo-sm">
                <img src="{{ URL::asset('/assets/images/logo-sm.png') }}" alt="" height="22">
            </span>
            <span class="logo-lg">
                <img src="{{ URL::asset('/assets/images/logo-light.png') }}" alt="" height="20">
            </span>
        </a>
    </div>

    <div data-simplebar class="sidebar-menu-scroll">
        <!--- Sidemenu -->
        <div id="sidebar-menu">
            <!-- Left Menu Start -->
            <ul class="metismenu list-unstyled" id="side-menu">
                <li class="menu-title">@lang('translation.Menu')</li>
                <li>
                    <a href="{{url('index')}}">
                        <i class="uil-home-alt"></i><span class="badge rounded-pill bg-primary float-end">01</span>
                        <span>@lang('translation.Dashboard')</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('clientes.index') }}">
                        <i class="uil-users-alt"></i>
                        <span>Clientes</span>
                    </a>
                    
                </li>
                <li>
                    <a href="{{ route('categorias.index') }}">
                        <i class="uil-users-alt"></i>
                        <span>Categorias</span>
                    </a>
                    
                </li>
                <li>
                    <a href="{{ route('productos.index') }}">
                        <i class="uil-users-alt"></i>
                        <span>Productos</span>
                    </a>
                    
                </li>
                <li>
                    <a href="{{ route('mesas.index') }}">
                        <i class="uil-users-alt"></i>
                        <span>Mesas</span>
                    </a>
                    
                </li>
                <li>
                    <a href="{{ route('pedidos.index') }}">
                        <i class="uil-users-alt"></i>
                        <span>Pedidos</span>
                    </a>
                    
                </li>
                <li>
                    <a href="{{ route('comprobantes.index') }}">
                        <i class="uil-receipt"></i>
                        <span>Comprobantes</span>
                    </a>
                </li>

                 <li>
                    <a href="{{ route('usuarios.index') }}">
                        <i class="uil-users-alt"></i>
                        <span>Usuarios</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>
