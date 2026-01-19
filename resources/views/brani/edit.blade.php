<x-layout>
    <main class="container">
        <section class="row justify-content-center">
            <div class="col-6 col-md-6">
                <form action="{{route('brano_update', compact('brano'))}}" method="POST">
                    @csrf
                    @method("put")
                    <div class="mb-3 mt-5">
                        <label for="title" class="form-label">Nuovo Titolo:</label>
                        <input type="text" class="form-control" id="title" placeholder="" name="title" value="{{$brano->title}}">
                    </div>
                    <div class="mb-3">
                        <label for="author" class="form-label">Nuovo Autore:</label>
                        <input type="text" class="form-control" id="author" placeholder="" name="author" value="{{$brano->author}}">
                    </div>
                    <div class="mb-3">
                        <label for="year" class="form-label">Nuovo Anno:</label>
                        <input type="number" class="form-control" id="year" placeholder="" name="year" value="{{$brano->year}}">
                    </div>
                    <div class="mb-3">
                        <label for="img" class="form-label">Nuova Copertina:</label>
                        <input class="form-control" type="file" id="img" name="img" value="{{$brano->img}}">
                    </div>
                    <div class="mb-3">
                        <label for="song" class="form-label">Nuova Canzone:</label>
                        <input class="file" type="file" id="song" name="song" value="{{$brano->song}}">
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary mb-3">Modifica</button>
                    </div>
                </form>
            </div>

        </section>
    </main>
</x-layout>