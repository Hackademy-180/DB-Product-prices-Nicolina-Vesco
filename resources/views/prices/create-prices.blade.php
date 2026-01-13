<x-layout>
    <h1>Aggiungi prodotto</h1>
    <main class="container">
        <section class="row">
            <div class="col-6 col-md-6">
                <form action="{{route("add_price")}}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Prodotto:</label>
                        <input type="name" class="form-control" id="name" placeholder="" name="name">
                    </div>
                    <div class="mb-3">
                        <label for="price" class="form-label">Prezzo:</label>
                        <input type="price" class="form-control" id="price" placeholder="" name="price">
                    </div>
                    <div class="mb-3">
                        <label for="info" class="form-label">Descrizione</label>
                        <textarea class="form-control" id="info" rows="3" name="info"></textarea>
                    </div>
                    <div class="col-auto">
                       <button type="submit" class="btn btn-primary mb-3">Aggiungi</button>
                    </div>
                </form>
            </div>
        </section>

    </main>




</x-layout>