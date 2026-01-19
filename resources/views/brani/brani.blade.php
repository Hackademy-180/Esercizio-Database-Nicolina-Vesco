<x-layout>
    <main class="container">
        <section class="row">
            @foreach($brani as $brano)
            <article class="col-12 col-md-3">
                <div class="card">
                    <img src="{{Storage::url($brano->img)}}" class="card-img-top" alt="foto da pc">
                    <audio controls>
                        <source src="{{ Storage::url($brano->song)}}">
                    </audio>
                    <h5 class="card-title">{{$brano->title}}</h5>
                    <div class="card-body d-flex align-items-center gap-3 justify-content-center">
                        <a href="{{route('brano_show', compact('brano'))}}" class="btn btn-primary">Visualizza dettaglio</a>
                          @if(Auth::id()==$brano->user->id)
                              <form action="{{route('brano_destroy', compact('brano'))}}" method="POST">
                                  @csrf
                                  @method("DELETE")
                                  <button type="submit"><i class="fa-regular fa-trash-can" style="color: #ff0000;"></i></button>
                              </form>
                          @endif
                    </div>
                </div>
            </article>
            @endforeach
        </section>
    </main>

</x-layout>