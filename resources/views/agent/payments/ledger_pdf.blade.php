<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Customer Ledger - {{ $booking->lead->client_name }}</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; color: #333; font-size: 12px; line-height: 1.5; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #14b8a6; padding-bottom: 10px; }
        .header h1 { margin: 0; color: #14b8a6; text-transform: uppercase; }
        .info-table { width: 100%; margin-bottom: 30px; }
        .info-table td { padding: 5px; vertical-align: top; }
        .label { font-weight: bold; color: #666; width: 150px; }
        .ledger-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .ledger-table th { background: #f4f4f4; border: 1px solid #ddd; padding: 10px; text-align: left; }
        .ledger-table td { border: 1px solid #ddd; padding: 10px; }
        .summary-box { margin-top: 30px; float: right; width: 250px; }
        .summary-box table { width: 100%; }
        .summary-box td { padding: 5px; text-align: right; }
        .summary-box .total { font-size: 16px; font-weight: bold; color: #14b8a6; border-top: 1px solid #ddd; }
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 10px; color: #aaa; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Client Payment Ledger</h1>
        <div>RealCRM Real Estate Management System</div>
    </div>

    <table class="info-table">
        <tr>
            <td>
                <div class="label">CLIENT NAME</div>
                <div>{{ $booking->lead->client_name }}</div>
                <div class="label" style="margin-top:10px">CONTACT</div>
                <div>{{ $booking->lead->client_phone }} | {{ $booking->lead->client_email }}</div>
            </td>
            <td>
                <div class="label">PROPERTY / UNIT</div>
                <div>{{ $booking->property->name }}</div>
                <div>Unit: {{ $booking->unit->unit_number ?? 'N/A' }}</div>
                <div class="label" style="margin-top:10px">BOOKING DATE</div>
                <div>{{ $booking->created_at->format('d M, Y') }}</div>
            </td>
        </tr>
    </table>

    <table class="ledger-table">
        <thead>
            <tr>
                <th>Date</th>
                <th>Invoice #</th>
                <th>Description</th>
                <th>Method</th>
                <th>Amount Paid</th>
                <th>Balance</th>
            </tr>
        </thead>
        <tbody>
            @php $runningBalance = $booking->total_amount; @endphp
            @foreach($booking->payments as $p)
                @php $runningBalance -= $p->amount; @endphp
                <tr>
                    <td>{{ $p->paid_date->format('d M, Y') }}</td>
                    <td>{{ $p->invoice_number }}</td>
                    <td>{{ $p->milestone ?: 'Installment' }}</td>
                    <td>{{ strtoupper($p->payment_method) }}</td>
                    <td style="text-align: right">₹{{ number_format($p->amount, 2) }}</td>
                    <td style="text-align: right">₹{{ number_format($runningBalance, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary-box">
        <table>
            <tr>
                <td>Total Deal Value:</td>
                <td>₹{{ number_format($booking->total_amount, 2) }}</td>
            </tr>
            <tr>
                <td>Total Amount Paid:</td>
                <td>₹{{ number_format($booking->paid_amount, 2) }}</td>
            </tr>
            <tr class="total">
                <td>Balance Due:</td>
                <td>₹{{ number_format($booking->balance, 2) }}</td>
            </tr>
        </table>
    </div>

    <div class="footer">
        This is an official payment ledger for {{ $booking->lead->client_name }}. Generated on {{ date('d M, Y H:i') }}.
    </div>
</body>
</html>
