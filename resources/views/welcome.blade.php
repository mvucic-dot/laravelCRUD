@extends("layout")

@section("pageTitle")
    Home page
@endsection

@section("pageContent")

<div class="container mt-6">
  <h1>Welcome</h1>

  @if($currentHour >=0 && $currentHour <=12 )
    <p>Good morning!</p>
  @else
     <p>Good day!</p>
  @endif

  <p>The current time is {{ $currentTime }}</p>
  
</div>

<div class="container d-flex justify-content-center align-items-center gap-2">

  @foreach($products as $product)

    <section class="card" style="max-width: 320px">
      <img src="..." class="card-img-top" alt="...">

      <div class="card-body">

        <h4 class="card-title"> {{ $product->name }} </h4>
        <p class="card-text"> {{ $product->price }}&euro; </p>
        <a href="/shop" class="btn-solid theme-primary">Shop now</a>

      </div>

    </section>

  @endforeach

</div>



<div class="container d-flex justify-content-center align-items-center gap-2 mt-6"> 

  <form action="/send-contact" method="POST">

    <div>

      @if($errors->any())

        <p>Error: {{ $errors->first() }}</p>

      @endif

    </div>
    <div class="d-flex">
      {{ csrf_field() }}
      <input type="email" name="email" placeholder="Enter your email "id="" required class="border">
      <input type="text" name="subject" placeholder="Enter message subject" id="" required class="border">
      <textarea name="message" id="" class="border"></textarea>
      <button class="btn border">Contact us</button>
    </div>
  </form>

</div>
    
@endsection