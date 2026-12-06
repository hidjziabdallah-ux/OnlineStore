<!DOCTYPE html>
<html>
<head>
    <title>Online Store</title>
</head>
<body>

    <h1>Our Products</h1>

    @forelse ($products as $product)
        <div>
            <h3>{{ $product->name }}</h3>
            <p>{{ $product->description }}</p>
            <p>Price: {{ $product->price }} TL</p>
            <p>Quantity: {{ $product->quantity }}</p>
        </div>
        <hr>
    @empty
        <p>No products found.</p>
    @endforelse

</body>
</html>