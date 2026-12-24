@extends("layout")

@section("pageTitle")
    Home page
@endsection

@section("pageContent")

<div class="container">
  <h1>Welcome</h1>

  @if($currentHour >=0 && $currentHour <=12 )
    <p>Good morning!</p>
  @else
     <p>Good day!</p>
  @endif

  <p>The current time is {{ $currentTime }}</p>
  
</div>
    
@endsection