
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Details | My E-Commerce</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
            color: #333;
        }
        .container {
            max-width: 750px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
        }
        .product-image {
            width: 100%;
            max-height: 350px;
            object-fit: contain;
            background: #f8fafc;
            border-radius: 6px;
        }
        .detail { margin: 18px 0; }
        .detail strong {
            display: block;
            color: #64748b;
            margin-bottom: 5px;
        }
        .btn {
            display: inline-block;
            padding: 10px 16px;
            border-radius: 5px;
            text-decoration: none;
            color: white;
            margin: 15px 5px 0 0;
        }
        .primary { background: #2563eb; }
        .secondary { background: #64748b; }
    </style>
</head>
<body>
<div class="container">

    <h1>Product Details</h1>

    @if($product->image)
        <img src="{{ asset('storage/' . $product->image) }}"
             alt="{{ $product->name }}" class="product-image">
    @endif

    <div class="detail">
        <strong>Product Name</strong>
        {{ $product->name }}
    </div>

    <div class="detail">
        <strong>Category</strong>
        {{ $product->category->name ?? 'Uncategorized' }}
    </div>

    <div class="detail">
        <strong>Description</strong>
        {{ $product->description ?: 'No description available.' }}
    </div>

    <div class="detail">
        <strong>Price</strong>
        ₱{{ number_format($product->price, 2) }}
    </div>

    <div class="detail">
        <strong>Stock</strong>
        {{ $product->stock }}
    </div>

    <a href="{{ route('products.edit', $product) }}" class="btn primary">
        Edit Product
    </a>

    <a href="{{ route('products.index') }}" class="btn secondary">
        Back to Products
    </a>

</div>
</body>
</html>
