
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
</head>
<body>

    <h1>Add New Product</h1>

    @if($errors->any())
        @foreach($errors->all() as $error)
            <p style="color:red">{{ $error }}</p>
        @endforeach
    @endif

    <form action="{{ route('products.store') }}" method="POST">

        @csrf

        <label>Product Name:</label>
        <input
            type="text"
            name="name"
            value="{{ old('name') }}"
        >

        <br><br>

        <label>Description:</label>
        <textarea name="description">{{ old('description') }}</textarea>

        <br><br>

        <label>Price:</label>
        <input
            type="number"
            name="price"
            step="0.01"
            value="{{ old('price') }}"
        >

        <br><br>

        <button type="submit">Save Product</button>

    </form>

    <br>

    <a href="{{ route('products.index') }}">Back to Products</a>

</body>
</html>
