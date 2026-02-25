<!DOCTYPE html>
<html>
<head>
    <title>Add Expense</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
@include('layout')
    <div class="d-flex justify-content-between mb-3">
        <h3>Add Expense</h3>
        <a href="{{ route('financial.report') }}" class="btn btn-secondary">View Financial Report</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-body">

            <form method="POST" action="{{ route('expense.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Expense Title</label>
                    <input type="text" name="title" class="form-control" placeholder="Enter expense title" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Amount (TK)</label>
                    <input type="number" name="amount" class="form-control" placeholder="Enter amount" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Expense Date</label>
                    <input type="date" name="expense_date" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-success">
                    Add Expense
                </button>

            </form>

        </div>
    </div>

</div>

</body>
</html>