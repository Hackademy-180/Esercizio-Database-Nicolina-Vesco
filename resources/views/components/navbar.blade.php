<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="route{{route("homepage")}}">Navbar</a>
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
        <li class="nav-item">
          <a class="nav-link" href="{{route("brani_create")}}">Aggiungi brani</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Autori</a>
        </li>
      </ul>
    </div>
  </div>
</nav>