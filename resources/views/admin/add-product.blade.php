@extends("layout")

@section("pageContent")


<div class="container mt-5 ">

    <h1>Add New Product</h1>

    @if($errors->any())
        <div class="alert alert-danger">
            <p>Error: {{ $errors->first() }}</p>
        </div>
    @endif

    <form method="POST" action="/send-product" class="col-12 col-md-6 col-lg-4">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">Product name:</label>
            <input type="text" class="form-control" name="name" id="name" placeholder="Enter product name" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description:</label>
            <textarea class="form-control" name="description" id="description" rows="4" placeholder="Enter description" required></textarea>
        </div>

        <div class="mb-3">
            <label for="price" class="form-label">Product price:</label>
            <input type="number" step="0.01" class="form-control" name="price" id="price" placeholder="Enter product price" required>
        </div>

        <div class="mb-3">
            <label for="quantity" class="form-label">Product quantity:</label>
            <input type="number" class="form-control" name="quantity" id="quantity" placeholder="Enter product quantity" required>
        </div>

        <div class="mb-4">
            <label for="image" class="form-label">Product image:</label>
            <input type="text" class="form-control" name="image" id="image" placeholder="Enter image URL">
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-primary btn-lg"> Save Product </button>
        </div>

    </form>

</div>
@endsection