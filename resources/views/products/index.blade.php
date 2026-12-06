
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products | My E-Commerce</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #333;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 15px;
        }

        h1 {
            margin: 0;
        }

        .btn {
            display: inline-block;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            color: white;
            cursor: pointer;
            font-size: 14px;
        }

        .primary {
            background: #2563eb;
        }

        .success {
            background: #16a34a;
        }

        .warning {
            background: #d97706;
        }

        .danger {
            background: #dc2626;
        }

        .secondary {
            background: #64748b;
        }

        .filters {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        input, select {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }

        .filters input {
            flex: 1;
            min-width: 180px;
        }

        .table-wrapper {
            background: white;
            border-radius: 8px;
            padding: 15px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th, td {
            padding: 13px 10px;
            border-bottom: 1px solid #eee;
            vertical-align: middle;
        }

        th {
            background: #f8fafc;
        }

        .product-image {
            width: 65px;
            height: 65px;
            object-fit: cover;
            border-radius: 5px;
        }

        .actions {
            display: flex;
            gap: 5px;
            flex-wrap: wrap;
        }

        .alert {
            padding: 12px;
            background: #dcfce7;
            color: #166534;
            border-radius: 5px;
            margin-bottom: 15px;
        }

        /* Custom Pagination */
        .pagination {
            margin-top: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            font-size: 14px;
        }

        .page-link {
            display: inline-block;
            padding: 8px 14px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .page-link:hover {
            background: #1d4ed8;
        }

        .page-link.disabled {
            background: #e5e7eb;
            color: #9ca3af;
            cursor: not-allowed;
        }

        .page-number {
            color: #555;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            .header {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div>
            <h1>My Products</h1>
            <p>Manage your store products</p>
        </div>

        <a href="{{ route('products.create') }}" class="btn primary">
            + Add Product
        </a>
    </div>

    @if(session('success'))
        <div class="alert">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('products.index') }}" method="GET" class="filters">

        <input
            type="text"
            name="search"
            placeholder="Search products..."
            value="{{ request('search') }}"
        >

        <select name="category">
            <option value="">All Categories</option>

            @foreach($categories as $category)
                <option
                    value="{{ $category->id }}"
                    {{ request('category') == $category->id ? 'selected' : '' }}
                >
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="btn primary">
            Search
        </button>

        <a href="{{ route('products.index') }}" class="btn secondary">
            Reset
        </a>

    </form>

    <div class="table-wrapper">

        <table>
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($products as $product)

                    <tr>
                        <td>
                            @if($product->image)
                                <img
                                    src="{{ asset('storage/' . $product->image) }}"
                                    class="product-image"
                                    alt="{{ $product->name }}"
                                >
                            @else
                                No image
                            @endif
                        </td>

                        <td>{{ $product->name }}</td>

                        <td>
                            {{ $product->category->name ?? 'Uncategorized' }}
                        </td>

                        <td>
                            ₱{{ number_format($product->price, 2) }}
                        </td>

                        <td>{{ $product->stock }}</td>

                        <td>
                            <div class="actions">

                                <a
                                    href="{{ route('products.show', $product) }}"
                                    class="btn success"
                                >
                                    View
                                </a>

                                <a
                                    href="{{ route('products.edit', $product) }}"
                                    class="btn warning"
                                >
                                    Edit
                                </a>

                                <form
                                    action="{{ route('products.destroy', $product) }}"
                                    method="POST"
                                    onsubmit="return confirm('Delete this product?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn danger">
                                        Delete
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="6" style="text-align:center;">
                            No products found.
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>

        <!-- Custom Pagination -->

        @if($products->hasPages())

            <div class="pagination">

                @if($products->onFirstPage())
                    <span class="page-link disabled">
                        « Previous
                    </span>
                @else
                    <a
                        href="{{ $products->previousPageUrl() }}"
                        class="page-link"
                    >
                        « Previous
                    </a>
                @endif

                <span class="page-number">
                    Page {{ $products->currentPage() }}
                    of {{ $products->lastPage() }}
                </span>

                @if($products->hasMorePages())
                    <a
                        href="{{ $products->nextPageUrl() }}"
                        class="page-link"
                    >
                        Next »
                    </a>
                @else
                    <span class="page-link disabled">
                        Next »
                    </span>
                @endif

            </div>

        @endif

    </div>

</div>

</body>
</html>
