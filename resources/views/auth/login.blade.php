@extends('layouts.master-without-nav')

@section('title')
    @lang('translation.Login')
@endsection

@section('content')
    {{-- Fondo con overlay oscuro --}}
    <div class="account-pages position-relative" 
         style="background: url('{{ asset('assets/images/fondoc.png') }}') no-repeat center center; background-size: cover; min-height: 100vh;">
        
        {{-- 🔲 Capa semitransparente oscura --}}
        <div class="overlay position-absolute w-100 h-100" 
             style="background-color: rgba(0, 0, 0, 0.5); top: 0; left: 0; z-index: 1;"></div>

        {{-- Contenido principal sobre el overlay --}}
        <div class="container position-relative" style="z-index: 2;">
            <div class="row">
                <div class="col-lg-12">
                    <div class="text-center">
                        <a href="{{ url('index') }}" class="mb-5 d-block auth-logo">
                            <img src="{{ URL::asset('/assets/images/logo-dark.png') }}" alt="" height="22"
                                class="logo logo-dark">
                            <img src="{{ URL::asset('/assets/images/logo-light.png') }}" alt="" height="22"
                                class="logo logo-light">
                        </a>
                    </div>
                </div>
            </div>

            <div class="row align-items-center justify-content-center">
                <div class="col-md-8 col-lg-6 col-xl-5">
                    <div class="card shadow-lg">
                        <div class="card-body p-4">
                            <div class="text-center mt-2">
                                <h5 class="text-primary">¡Bienvenido de nuevo!</h5>
                                <p class="text-muted">Inicia sesión para continuar con el sistema.</p>
                            </div>

                            <div class="p-2 mt-4">
                                <form method="POST" action="{{ route('login') }}">
                                    @csrf

                                    {{-- Email --}}
                                    <div class="mb-3">
                                        <label class="form-label" for="email">Email</label>
                                        <input type="text" class="form-control @error('email') is-invalid @enderror"
                                            name="email" value="{{ old('email', 'admin@themesbrand.com') }}" id="email"
                                            placeholder="Correo electrónico">
                                        @error('email')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    {{-- Password --}}
                                    <div class="mb-3">
                                        <!--div class="float-end">
                                            @if (Route::has('password.request'))
                                                <a href="{{ route('password.request') }}" class="text-muted">¿Olvidaste tu contraseña?</a>
                                            @endif
                                        </div-->
                                        <label class="form-label" for="userpassword">Contraseña</label>
                                        <input type="password" class="form-control @error('password') is-invalid @enderror"
                                            name="password" id="userpassword" placeholder="Contraseña" value="12345678">
                                        @error('password')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    {{-- Remember me --}}
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="auth-remember-check"
                                            name="remember" {{ old('remember') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="auth-remember-check">Recordarme</label>
                                    </div>

                                    {{-- Submit --}}
                                    <div class="mt-3 text-end">
                                        <button class="btn btn-primary w-sm waves-effect waves-light" type="submit">Iniciar sesión</button>
                                    </div>

                                    {{-- Registro --}}
                                    <!--div class="mt-4 text-center">
                                        <p class="mb-0">¿No tienes cuenta? <a href="{{ url('register') }}"
                                                class="fw-medium text-primary"> Regístrate ahora </a> </p>
                                    </div-->
                                </form>
                            </div>
                        </div>
                    </div>

                    {{-- Footer --}}
                    <div class="mt-5 text-center text-white">
                        <p>© <script>document.write(new Date().getFullYear())</script> Minible. Con ❤️ por EnriqueLa</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
