@extends("layout")

@section("pageTitle")
    Shop page
@endsection

@section("pageContent")

<div class="container">

    @foreach($products as $singleProduct )

        @if($singleProduct == "iPhone 14" || $singleProduct == "iPhone 13 Pro")
            <p> {{$singleProduct}} - Super SALE</p>
        @else
            <p>{{ $singleProduct }}</p>
        @endif

    @endforeach

</div>
    
@endsection