<x-layout>
    <h1>Aggiungi nuovi brani</h1>
    <main class="conainer">
        <section class="row justify-content-center">
            <div class="col-6 col-md-6"> 
                <form action="{{route("brano_add")}}" method="POST">
                    @csrf               
                    <div class="mb-3">
                        <label for="title" class="form-label">Titolo:</label>
                        <input type="text" class="form-control" id="title" placeholder="" name="title">
                    </div>
                    <div class="mb-3">
                        <label for="text" class="form-label">Autore:</label>
                        <input type="text" class="form-control" id="text" placeholder="" name="author">
                    </div>
                    <div class="mb-3">
                        <label for="year" class="form-label">Anno:</label>
                        <input type="number" class="form-control" id="year" placeholder="" name="year">
                    </div>
                    <div class="col-auto">
                       <button type="submit" class="btn btn-primary mb-3">Aggiungi</button>
                    </div>
                </form>
            </div>
        </section>
    </main>
</x-layout>