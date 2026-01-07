<x-layout>
    <main class="container">
        <section class="row">
            @foreach($brani as $brano)
             <article class="col-12 col-md-3">
                <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">{{$brano->title}}</h5>
                            <p class="card-text">{{$brano->author}}</p>
                            <p class="card-text">{{$brano->year}}</p>

                            
                        </div>
                </div>
             </article>

            @endforeach
        </section>
    </main>

</x-layout>