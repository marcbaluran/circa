@extends('layouts.app')
@section('content')



<div class="app-main__outer">
    <div class="app-main__inner">
    <div class="container">
        <div class="col-md-12">
        <div class="card shadow">
            <div class="card-body">
                <form method="GET" action="{{ route('reports/paymenthistory') }}" class="mb-3 row g-2">
<div class="col-md-3">
        <label>Payment Status</label>
        <select name="payment_status" class="form-control">
            <option value="">-- All --</option>
            <option value="0" {{ request('payment_status') == '0' ? 'selected' : '' }}>Not Paid</option>
            <option value="1" {{ request('payment_status') == '1' ? 'selected' : '' }}>Paid</option>
            <option value="3" {{ request('payment_status') == '3' ? 'selected' : '' }}>Cancelled</option>
        </select>
    </div>

    <div class="col-md-3">
        <label>Order Status</label>
        <select name="order_status" class="form-control">
            <option value="">-- All --</option>
            <option value="0" {{ request('order_status') == '0' ? 'selected' : '' }}>Pending/Done</option>
            <option value="1" {{ request('order_status') == '1' ? 'selected' : '' }}>Cancelled</option>
        </select>
    </div>

    <div class="col-md-2">
        <label>Start Date</label>
        <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
    </div>

    <div class="col-md-2">
        <label>End Date</label>
        <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
    </div>

    <div class="col-md-2 d-flex align-items-end">
        <button type="submit" class="btn btn-primary w-100 mr-2">Filter</button>
    
        <a href="{{ route('reports/paymenthistory') }}" class="btn btn-secondary">Reset</a>
    </div>
    </form>
        <div class="mb-3">
        <button class="btn btn-success" onclick="printReport()">🖨 Print</button>
    </div>
    <script>
function printReport() {
    var printContents = document.querySelector('.table').outerHTML;
    var newWin = window.open('', '', 'width=1000,height=700');
    newWin.document.write(`
        <html>
        <head>
            <title>Payment History Report</title>
            <style>
                table { width: 100%; border-collapse: collapse; }
                table, th, td { border: 1px solid black; padding: 5px; }
                th { background: #f2f2f2; }
            </style>
        </head>
        <body>
            <h3>Payment History Report</h3>
            ${printContents}
        </body>
        </html>
    `);
    newWin.document.close();
    newWin.print();
}
</script>

        <h5 class="mb-3">Transaction History</h5>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Order No</th>
                        <th>Date</th>
                        <th>Order Type</th>
                        <th>Payment Type</th>
                        <th >Customer Amount (₱)</th>
                        <th>Total Price (₱)</th>
                        <th>Payment Status</th>
                        <th>Order Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $payment)
                        <tr>
                            <td>{{ $payment->order_no }}</td>
                            <td>{{ \Carbon\Carbon::parse($payment->date)->format('M d, Y') }}</td>
                            <td>
                                @if($payment->order_type == 0)
                                    Dine In
                                @elseif($payment->order_type == 1)
                                    Take Out
                                @else
                                    Unknown
                                @endif
                            </td>
                               <td>{{ $payment->payment_type == 0 ? 'Cash' : 'Card' }}</td>
                            <td class="text-right">₱ {{ number_format($payment->customer_amount, 2) }}</td>
                            <td class="text-right">₱ {{ number_format($payment->total_price, 2) }}</td>
                            <td>
                                @if($payment->payment_status == 1)
                                    Paid
                                @elseif($payment->payment_status == 3)
                                    Cancelled
                                @else
                                    Not Paid
                                @endif
                            </td>

                            <td>
                                @if($payment->payment_status == 0)
                                    {{ $payment->order_status == 0 ? 'Pending' : 'Cancelled' }}
                                @else
                                    {{ $payment->order_status == 0 ? 'Done' : 'Cancelled' }}
                                @endif
                            </td>

                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center">No Transaction history found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-body">
                         <div class="d-flex pagination-rounded">
                            {{ $payments->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
           </div>
    </div>
        
    </div>
    </div>
   
    
@endsection