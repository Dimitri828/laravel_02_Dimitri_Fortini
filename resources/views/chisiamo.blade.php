<x-layout>
    {{-- Section Card --}}
    <section class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="h1 text-center mt-5">Conosci i nostri personaggi</h2>
            </div>
            @foreach ($arrayPgs as $pg)
            <div class="col-12 col-md-3 my-5">
                <div class="card text-bg-dark card-custom">
                    <img src="{{ $pg['url'] }}" class="card-img img-fluid " alt="{{ $pg['name'] }}">
                    <div class="card-img-overlay">
                        <h5 class="card-title">{{ strtoupper($pg['name']) }}</h5>
                        <a href="{{route("chisono",$pg["id"])}}"><button class="btn btn-custom">Read more</button></a>
                        
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>

    {{-- Section Card End --}}

</x-layout>
