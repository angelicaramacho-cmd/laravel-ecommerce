
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product | My E-Commerce</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
            color: #333;
        }
        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
        }
        h1 { margin-top: 0; }
        label {
            display: block;
            margin: 15px 0 7px;
            font-weight: bold;
        }
        input, select, textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }
        textarea { min-height: 100px; resize: vertical; }
        .current-image {
            display: block;
            width: 150px;
            height: 150px;
            object-fit: cover;
            margin-top: 10px;
            border-radius: 5px;
        }
        .btn {
            display: inline-block;
            padding: 11px 17px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            color: white;
            cursor: pointer;
            margin-top: 20px;
            font-size: 14px;
        }
        .primary { background: #2563eb; }
        .secondary { background: #64748b; }
        .error-box {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
<div class="container">

    <h1>Edit Product</h1>
    <p>Update the product information below.</p>

    @if($errors->any())
        <div class="error-box">
            <strong>Please fix the following errors:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.update', $product) }}"
          method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label for="category_id">Category</label>
        <select name="category_id" id="category_id" required>
            <option value="">Select Category</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <label for="name">Product Name</label>
        <input type="text" name="name" id="name"
               value="{{ old('name', $product->name) }}" required>

        <label for="description">Description</label>
        <textarea name="description" id="description">{{ old('description', $product->description) }}</textarea>

        <label for="price">Price (₱)</label>
        <input type="number" name="price" id="price"
               step="0.01" min="0"
               value="{{ old('price', $product->price) }}" required>

        <label for="stock">Stock Quantity</label>
        <input type="number" name="stock" id="stock"
               min="0" value="{{ old('stock', $product->stock) }}" required>

        <label>Current Image</label>
        @if($product->image)
            <img src="{{ asset('storage/' . $product->image) }}"
                 alt="{{ $product->name }}" class="current-image">
        @else
            <p>No image uploaded.</p>
        @endif

        <label for="image">Replace Image (Optional)</label>
        <input type="file" name="image" id="image"
               accept=".jpg,.jpeg,.png,.webp">

        <button type="submit" class="btn primary">Update Product</button>
        <a href="{{ route('products.index') }}" class="btn secondary">Cancel</a>
    </form>

</div>
</body>
</html>
