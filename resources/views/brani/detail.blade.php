<x-layout>
    <main class="container">
        <section class="row">
            <article class="col-12 text-center">
                <h1>Dettagli brano:</h1>
            </article>
            <article class="col-12 mt-3 text-center">
                <p class="lead">
                    <strong>Titolo:</strong> {{$brano->title}}
                </p>
                <p class="lead">
                    <strong>Autore:</strong> {{$brano->author}}
                </p>
                <p class="lead">
                    <strong>Anno:</strong> {{$brano->year}}
                </p>
                <p class="lead">
                    <strong>Aggiunto da:</strong> {{$brano->user->name}}
                </p>
                @foreach($brano->genres as $genre)
                <p class="lead">
                    <strong>Generi:</strong> {{$genre->name}}
                </p>
                @endforeach
                @if(Auth::id()== $brano->user->id)
                    <a href="{{route('brano_edit', compact('brano'))}}" class="btn btn-primary">Modifica</a>
                    <a href="{{route('brani')}}" class="btn btn-primary">Tutti i brani</a>
                @endif
            </article>
        </section>
    </main>
</x-layout>