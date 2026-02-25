<!DOCTYPE html>
<html>
<head>
    <title>Product List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    @include('layout')

    <div class="d-flex justify-content-between mb-3">
        <h3>Product List</h3>
        <a href="{{ route('product.create') }}" class="btn btn-primary">+ Add Product</a>
    </div>

    <!-- Total Inventory Value -->
    <div class="alert alert-info">
        <strong>Total Inventory Value:</strong> 
        {{ number_format($totalInventoryValue, 2) }} TK
    </div>

    <div class="card">
        <div class="card-body">

            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Purchase Price</th>
                        <th>Sell Price</th>
                        <th>Stock</th>
                        <th>Stock Value</th>
                        <th>Created At</th>
                    </tr>
                </thead>
                <tbody>

                @forelse($products as $key => $product)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $product->name }}</td>
                        <td>{{ number_format($product->purchase_price,2) }} TK</td>
                        <td>{{ number_format($product->sell_price,2) }} TK</td>
                        <td>
                            {{ $product->stock_quantity }}

                            @if($product->stock_quantity < 5)
                                <span class="badge bg-danger">Low Stock</span>
                            @endif
                        </td>
                        <td>
                            {{ number_format($product->purchase_price * $product->stock_quantity,2) }} TK
                        </td>
                        <td>{{ $product->created_at->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">
                            No Products Found
                        </td>
                    </tr>
                @endforelse

                </tbody>
            </table>

        </div>
    </div>

</div>

</body>
</html>