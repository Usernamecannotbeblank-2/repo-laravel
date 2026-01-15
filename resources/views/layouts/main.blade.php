<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <header>
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">Parketara</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav" style="margin-right:">
                    @guest
                        <li class="nav-item">
                        <a class="nav-link active" href="/">Home</a>
                        </li>
                        <li class="nav-item">
                        <a class="nav-link" href="{{ route('parkets.index') }}">Katalog</a>
                        </li>  
                    @endguest
                    
                    @auth
                        @if (auth()->user()->role === 'kupac')
                            <li class="nav-item">
                            <a class="nav-link active" href="/">Home</a>
                            </li>
                            <li class="nav-item">
                            <a class="nav-link" href="{{ route('parkets.index') }}">Katalog</a>
                            </li>  
                            <li class="nav-item">
                            <a class="nav-link" href="{{ route('porudzbine_kupca') }}">Porudžbine</a>
                            </li>
                        @endif
                        @if (auth()->user()->role === 'vozac')
                            <li class="nav-item">
                            <a class="nav-link" href="{{ route('porudzbine_vozaca_index') }}">Isporuke</a>
                            </li>  
                            <li class="nav-item">
                            <a class="nav-link" href="{{ route('porudzbine_vozaca') }}">Moje Isporuke</a>
                            </li>
                        @endif
                        @if (auth()->user()->role === 'magacioner')
                            <li class="nav-item">
                            <a class="nav-link" href="{{ route('zalihas.index') }}">Zalihe</a>
                            </li> 
                        @endif
                        @if (auth()->user()->role === 'admin')
                            <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin_users') }}">Upravljanje korisnicima</a>
                            </li>
                            <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin_parkets') }}">Upravljanje parketima</a>
                            </li>
                            <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin_zalihas') }}">Pregled zaliha</a>
                            </li>
                            <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin_porudzbinas') }}">Pregled porudzbina</a>
                            </li>
                        @endif
                    @endauth
                    
                </ul>
                {{-- login/register/user profile --}}
                    @auth
                        {{-- @if (auth()->user()->role === 'kupac') --}}
                            <ul class="navbar-nav ms-auto">
                                <li class="nav-item dropdown">
                                    <a
                                        class="nav-link dropdown-toggle"
                                        href="#"
                                        id="userDropdown"
                                        role="button"
                                        data-bs-toggle="dropdown"
                                        aria-expanded="false"
                                    >
                                        {{ Auth::user()->name }}
                                    </a>

                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                        <li>
                                            <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                                Profile
                                            </a>
                                        </li>

                                        <li><hr class="dropdown-divider"></li>

                                        <li>
                                            <form method="POST" action="{{ route('logout') }}">
                                                @csrf
                                                <button type="submit" class="dropdown-item">
                                                    Log Out
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        {{-- @endif --}}
                        @if (auth()->user()->role === 'vozac')
                            
                        @endif
                        
                    @endauth

                    @guest
                        <div class="navbar-nav ms-auto">
                            <li class="nav-item">
                            <a class="btn btn-light" href="{{ route('login.create') }}">Sign in</a>
                            </li>
                            <li class="nav-item">
                            <a class="btn btn-dark" href="{{ route('register.create') }}">Register</a>
                            </li>
                        </div>
                    @endguest
                        
                </div>
            </div>
        </nav>
    </header>
    @yield("content")
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>