<!DOCTYPE html>
<html>

<head>
    <title>Financial Report</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-size: 14px;
        }

        h3 {
            margin-bottom: 20px;
        }

        .report-table th,
        .report-table td {
            text-align: right;
        }

        .report-table th:first-child,
        .report-table td:first-child {
            text-align: left;
        }
    </style>
</head>

<body>

    <div class="container mt-5">
@include('layout')
        <h3 class="text-center">Financial Report</h3>

        <!-- Filter Form -->
        <form method="GET" action="{{ route('financial.report') }}" class="row g-3 mb-4">
            <div class="col-md-3">
                <label>From Date</label>
                <input type="date" name="from_date" value="{{ $from }}" class="form-control">
            </div>

            <div class="col-md-3">
                <label>To Date</label>
                <input type="date" name="to_date" value="{{ $to }}" class="form-control">
            </div>

            <div class="col-md-3 align-self-end">
                <button type="submit" class="btn btn-primary">
                    Filter Report
                </button>

                <a href="{{ route('financial.report') }}" class="btn btn-danger">
                    Clear
                </a>
            </div>
        </form>

        <!-- Report Table -->
        <table class="table table-bordered report-table">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Description</th>
                    <th>Debit (TK)</th>
                    <th>Credit (TK)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>Total Sales</td>
                    <td></td>
                    <td>{{ number_format($totalSales, 2) }}</td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>Total Expense</td>
                    <td>{{ number_format($totalExpense, 2) }}</td>
                    <td></td>
                </tr>
                <tr class="table-secondary fw-bold">
                    <td colspan="2">Net Profit</td>
                    <td colspan="2">{{ number_format($profit, 2) }} TK</td>
                </tr>
            </tbody>
        </table>

    </div>

</body>

</html>