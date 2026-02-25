<!DOCTYPE html>
<html>
<head>
    <title>Inventory Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Inventory Management Dashboard</h2>
    <hr>

    <div class="row mt-4">

        <!-- Products -->
        <div class="col-md-3">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Products</h5>
                    <p class="card-text">Manage your products</p>
                    <a href="{{ route('product.index') }}" class="btn btn-primary btn-sm">View product</a>
                    <a href="{{ route('product.create') }}" class="btn btn-success btn-sm">Add Product</a>
                </div>
            </div>
        </div>

        <!-- Sales -->
        <div class="col-md-3">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Sales</h5>
                    <p class="card-text">Record product sales</p>
                    <a href="{{ route('sale.create') }}" class="btn btn-success btn-sm">Create Sale</a>
                </div>
            </div>
        </div>

        <!-- Expenses -->
        <div class="col-md-3">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Expenses</h5>
                    <p class="card-text">Add operational expenses</p>
                    <a href="{{ route('expense.create') }}" class="btn btn-warning btn-sm">Add Expense</a>
                </div>
            </div>
        </div>

        <!-- Financial Reports -->
        <div class="col-md-3">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Financial Report</h5>
                    <p class="card-text">View date-wise reports</p>
                    <a href="{{ route('financial.report') }}" class="btn btn-dark btn-sm">View Report</a>
                </div>
            </div>
        </div>

    </div>  

</div>
</body>
</html>