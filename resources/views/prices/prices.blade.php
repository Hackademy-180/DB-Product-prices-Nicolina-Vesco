<x-layout>
    <main class="container">
        <section class="row">
            @foreach ($prices as $price)
                <article class="col-12 col-md-3">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">{{$price->name}}</h5>
                            <p class="card-text">{{$price->price}}</p>
                            <p class="card-text">{{$price->info}}</p>
                        </div>
                </div>
                </article>
            @endforeach
        </section>
    </main>

</x-layout>