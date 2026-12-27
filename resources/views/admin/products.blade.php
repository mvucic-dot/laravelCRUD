@extends("layout")

@section("pageContent")

    <div class="container mt-4">

        <h2 class="mb-4">All Products</h2>

        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach($products as $product)
                    <tr>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->description }}</td>
                        <td>{{ $product->price }} &euro;</td>
                        <td>{{ $product->quantity }}</td>
                        <td>{{ $product->image }}</td>
                        <td>
                            
                            <a href="{{ route('product.delete', ['product' => $product->id]) }}" class=" btn btn-danger">Delete</a>
                            <a href="" class=" btn btn-primary">Update</a>

                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    </div>

@endsection