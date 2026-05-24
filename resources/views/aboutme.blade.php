<x-layout>

    {{-- Section About me --}}
    <section class="container about-me">
        <div class="row">
            <div class="col-12">
                <h2 class="h1 text-center fw-bold my-3">Io sono {{$pg["name"]}}</h2>
            </div>
            <div class="col-12 col-md-6 d-flex justify-content-end">
                <img src="{{$pg["url"]}}" alt="{{$pg["name"]}}" class="img-fluid">
            </div>
            <div class="col-12 col-md-6 d-flex ">
                <p class="align-self-center ">{{$pg["Description"]}}</p>
            </div>
            <div class="col-12">
                <h3 class="text-center fw bold">Questa è la storia del mio gioco</h3>
                <p class="my-5 ">{{$pg["gameStory"]}}</p>
            </div>
            <div class="col-12 d-flex justify-content-center">
            <a href="{{route("chisiamo")}}"><button class="btn btn-custom mb-5">Go back</button></a>
        </div>
    </section>
</x-layout>