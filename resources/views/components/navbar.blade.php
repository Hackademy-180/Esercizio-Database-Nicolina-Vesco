<nav class="navbar navbar-expand-lg bg-warning">
  <div class="container-fluid">
    <a class="navbar-brand" href="{{route("homepage")}}">Navbar</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="{{route("homepage")}}">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{route("brani")}}">Brani</a>
        </li>
        @auth

        <li class="nav-item">
          <a class="nav-link" href="{{route("brani_create")}}">Aggiungi brani</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Autori</a>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fa-regular fa-user icon-right"></i> {{Auth::user()->name}}
          </a>
          <ul class="dropdown-menu">
            <li>
              <form action="{{route('logout')}}" method="POST">
                @csrf
                <button class="dropdown-item" type="submit">Logout</button>
              </form>
            </li>
          </ul>
        </li>
        @else
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Benvenuto
            <i class="fa-regular fa-user icon-right"></i>
          </a>
          <ul class="dropdown-menu">
            <li><a href="{{route('register')}}" class="dropdown-item">Registrati <i class="fa-solid fa-arrow-right-to-bracket"></i></a></li>
            <li><a href="{{route('login')}}" class="dropdown-item">Login <i class="fa-regular fa-user icon-right"></i></a></li>
          </ul>
        </li>
        @endauth
      </ul>

    </div>
  </div>
</nav>