
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Details</title>
</head>
<body>

    <h1>Product Details</h1>

    <h2>{{ $product->name }}</h2>

    <p>
        Description: {{ $product->description }}
    </p>

    <h3>
        Price: ₹{{ $product->price }}
    </h3>

    <a href="{{ route('products.edit', $product) }}">
        Edit Product
    </a>

    <br><br>

    <a href="{{ route('products.index') }}">
        Back to Products
    </a>

</body>
</html>
