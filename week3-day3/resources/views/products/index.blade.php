
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Management</title>
</head>
<body>

    <h1>Product Management</h1>

    @if(session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    <a href="{{ route('products.create') }}">
        Add New Product
    </a>

    <hr>

    @forelse($products as $product)

        <h2>{{ $product->name }}</h2>

        <p>{{ $product->description }}</p>

        <p>Price: ₹{{ $product->price }}</p>

        <a href="{{ route('products.show', $product) }}">
            View
        </a>

        <a href="{{ route('products.edit', $product) }}">
            Edit
        </a>

        <form action="{{ route('products.destroy', $product) }}"
              method="POST">

            @csrf
            @method('DELETE')

            <button type="submit">Delete</button>

        </form>

        <hr>

    @empty

        <p>No products found.</p>

    @endforelse

</body>
</html>
