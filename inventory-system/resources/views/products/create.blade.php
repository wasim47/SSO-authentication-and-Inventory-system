<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    @include('layout')
    <div class="d-flex justify-content-between mb-3">
        <h3>New Product</h3>
        <a href="{{ route('product.index') }}" class="btn btn-primary">Product List</a>
    </div>
    <div class="card">
        <div class="card-header">
            Add Product (Opening Stock)
        </div>
        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('product.store') }}">
                @csrf

                <div class="mb-3">
                    <label>Product Name</label>
                    <input type="text" name="name" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Purchase Price</label>
                    <input type="number" name="purchase_price" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Sell Price</label>
                    <input type="number" name="sell_price" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Opening Stock</label>
                    <input type="number" name="stock_quantity" class="form-control">
                </div>

                <button class="btn btn-primary">Save Product</button>
            </form>

        </div>
    </div>
</div>

</body>
</html>