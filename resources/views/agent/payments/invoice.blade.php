<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice - {{ $payment->invoice_number }}</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; color: #333; margin: 0; padding: 0; line-height: 1.4; }
        .invoice-box { max-width: 800px; margin: auto; padding: 30px; border: 1px solid #eee; font-size: 14px; color: #555; position: relative; }
        .invoice-box table { width: 100%; line-height: inherit; text-align: left; border-collapse: collapse; }
        .invoice-box table td { padding: 5px; vertical-align: top; }
        .invoice-box table tr td:nth-child(2) { text-align: right; }
        .invoice-box table tr.top table td { padding-bottom: 20px; }
        .invoice-box table tr.top table td.title { font-size: 45px; line-height: 45px; color: #14b8a6; font-weight: bold; }
        .invoice-box table tr.information table td { padding-bottom: 40px; }
        .invoice-box table tr.heading td { background: #f9f9f9; border-bottom: 1px solid #ddd; font-weight: bold; padding: 10px; }
        .invoice-box table tr.item td { border-bottom: 1px solid #eee; padding: 10px; }
        .invoice-box table tr.item.last td { border-bottom: none; }
        .invoice-box table tr.total td:nth-child(2) { border-top: 2px solid #eee; font-weight: bold; font-size: 18px; color: #14b8a6; }
        
        .paid-stamp {
            position: absolute;
            top: 150px;
            right: 50px;
            border: 4px solid #14b8a6;
            color: #14b8a6;
            font-size: 40px;
            font-weight: bold;
            padding: 10px 20px;
            transform: rotate(-15deg);
            opacity: 0.2;
            border-radius: 10px;
            text-transform: uppercase;
        }

        .details-grid { margin-top: 20px; border: 1px solid #eee; border-radius: 8px; padding: 15px; background: #fafafa; }
        .details-grid table td { padding: 8px 0; }
        .label { color: #888; font-size: 12px; text-transform: uppercase; font-weight: bold; }
        .value { color: #333; font-weight: 500; }
        
        .footer { margin-top: 50px; text-align: center; font-size: 12px; color: #aaa; border-top: 1px solid #eee; padding-top: 20px; }
    </style>
</head>
<body>
    <div class="invoice-box">
        <div class="paid-stamp">PAID</div>
        
        <table cellpadding="0" cellspacing="0">
            <tr class="top">
                <td colspan="2">
                    <table>
                        <tr>
                            <td class="title">RealCRM</td>
                            <td>
                                Invoice #: {{ $payment->invoice_number }}<br>
                                Date: {{ $payment->paid_date ? $payment->paid_date->format('d M, Y') : date('d M, Y') }}<br>
                                Status: <span style="color: #14b8a6; font-weight: bold;">PAID</span>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
            
            <tr class="information">
                <td colspan="2">
                    <table>
                        <tr>
                            <td>
                                <strong>RealCRM Real Estate</strong><br>
                                Corporate Office, 123 Business Park<br>
                                New Delhi, India<br>
                                support@realcrm.com
                            </td>
                            <td>
                                <strong>Client Details:</strong><br>
                                Name: {{ $payment->booking->lead->client_name ?? 'N/A' }}<br>
                                Phone: {{ $payment->booking->lead->client_phone ?? 'N/A' }}<br>
                                Email: {{ $payment->booking->lead->client_email ?? 'N/A' }}
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <div style="margin-bottom: 20px;">
            <h3 style="border-bottom: 2px solid #14b8a6; padding-bottom: 5px; display: inline-block;">Property Details</h3>
            <table style="margin-top: 10px;">
                <tr>
                    <td class="label">Property Name:</td>
                    <td class="value">{{ $payment->booking->property->name }}</td>
                </tr>
                <tr>
                    <td class="label">Unit Number:</td>
                    <td class="value">{{ $payment->booking->unit->unit_number ?? 'N/A' }}</td>
                </tr>
            </table>
        </div>

        <table cellpadding="0" cellspacing="0">
            <tr class="heading">
                <td>Payment Description</td>
                <td>Amount</td>
            </tr>
            
            <tr class="item">
                <td>
                    <strong>{{ $payment->milestone ?: 'Property Installment' }}</strong><br>
                    <span style="font-size: 12px; color: #888;">Mode: {{ strtoupper($payment->payment_method) }} | TXN ID: {{ $payment->transaction_id ?: 'N/A' }}</span>
                </td>
                <td>₹{{ number_format($payment->amount, 2) }}</td>
            </tr>
            
            <tr class="total">
                <td></td>
                <td>Total Paid: ₹{{ number_format($payment->amount, 2) }}</td>
            </tr>
        </table>

        <div class="details-grid">
            <table>
                <tr>
                    <td class="label" width="50%">Total Deal Amount:</td>
                    <td class="value">₹{{ number_format($booking->total_amount, 2) }}</td>
                </tr>
                <tr>
                    <td class="label">Total Amount Paid So Far:</td>
                    <td class="value">₹{{ number_format($totalPaidSoFar, 2) }}</td>
                </tr>
                <tr>
                    <td class="label" style="color: #e53e3e;">Remaining Balance:</td>
                    <td class="value" style="color: #e53e3e; font-weight: bold;">₹{{ number_format($remainingBalance, 2) }}</td>
                </tr>
            </table>
        </div>

        <div class="footer">
            This is a computer-generated invoice and does not require a physical signature.<br>
            Thank you for choosing RealCRM!
        </div>
    </div>
</body>
</html>
