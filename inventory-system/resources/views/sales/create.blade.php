<!DOCTYPE html>
<html>
<head>
    <title>Create Sale</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    @include('layout')
    <h3>Create Sale</h3>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="card">
        <div class="card-body">

            <form method="POST" action="{{ route('sale.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Select Product</label>
                    <select name="product_id" class="form-control" required>
                        <option value="">-- Select Product --</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}">
                                {{ $product->name }} 
                                (Price: {{ $product->sell_price }} TK | 
                                Stock: {{ $product->stock_quantity }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Quantity</label>
                    <input type="number" name="quantity" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Discount (TK)</label>
                    <input type="number" name="discount" value="0" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Paid Amount (TK)</label>
                    <input type="number" name="paid_amount" value="0" class="form-control">
                </div>

                <button type="submit" class="btn btn-success">
                    Complete Sale
                </button>

            </form>

        </div>
    </div>

</div>

</body>
</html>