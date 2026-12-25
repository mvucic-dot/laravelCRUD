@extends("layout")

@section("pageTitle")
    Shop page
@endsection

@section("pageContent")

<div class="container">
    <div class="row g-4 justify-content-center">

        @foreach($products as $product)
            <div class="col-12 col-md-6 col-lg-4">
                <section class="card h-100" style="max-width: 420px">
                    <div class="card-body">
                        <h1 class="card-title">{{ $product->name }}</h1>
                        <p class="card-text">{{ $product->description }}</p>
                        <h3 class="card-text">{{ $product->price }}&euro;</h3>
                        <p class="card-text">{{ $product->quantity }}</p>
                    </div>
                </section>
            </div>
        @endforeach

    </div>
</div>

@endsection