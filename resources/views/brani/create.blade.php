<x-layout>
    @if (session('status'))
    <div class="alert alert-success">
        {{ session('status') }}
    </div>
    @endif
    <h1 class="text-center">Aggiungi nuovi brani</h1>
    <main class="conainer">
        <section class="row justify-content-center">
            <div class="col-6 col-md-6">
                <form action="{{route('brano_add')}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="title" class="form-label">Titolo:</label>
                        <input type="text" class="form-control" id="title" placeholder="" name="title">
                    </div>
                    <div class="mb-3">
                        <label for="author" class="form-label">Autore:</label>
                        <input type="text" class="form-control" id="text" placeholder="" name="author">
                    </div>
                    <div class="mb-3">
                        <label for="year" class="form-label">Anno:</label>
                        <input type="number" class="form-control" id="year" placeholder="" name="year">
                    </div>
                    <div class="mb-3">
                        <label for="img" class="form-label">Copertina:</label>
                        <input class="form-control" type="file" id="img" name="img">
                    </div>
                    <div class="mb-3">
                        <label for="song" class="form-label">Canzone:</label>
                        <input class="form-control" type="file" id="song" name="song">
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary mb-3">Aggiungi</button>
                    </div>
                </form>
            </div>
        </section>
    </main>
</x-layout>