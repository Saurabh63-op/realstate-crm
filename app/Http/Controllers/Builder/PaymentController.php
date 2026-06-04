<?php
namespace App\Http\Controllers\Builder;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Property;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PaymentController extends Controller {
    public function index(Request $request) {
        $properties = Property::all();
        
        $selectedPropertyId = $request->get('property_id');
        $selectedBookingId = $request->get('booking_id');
        $search = $request->get('search');
        $statusFilter = $request->get('status');
        
        $clients = null;
        $propertyStats = [
            'expected' => 0,
            'collected' => 0,
            'outstanding' => 0,
        ];

        if ($selectedPropertyId) {
            $query = Booking::with(['lead', 'unit', 'payments'])->where('property_id', $selectedPropertyId);

            $propertyStats['expected'] = Booking::where('property_id', $selectedPropertyId)->sum('total_amount');
            $propertyStats['collected'] = Booking::where('property_id', $selectedPropertyId)->sum('paid_amount');
            $propertyStats['outstanding'] = max(0, $propertyStats['expected'] - $propertyStats['collected']);

            if ($search) {
                $query->whereHas('lead', function($q) use ($search) {
                    $q->where('client_name', 'like', "%{$search}%")
                      ->orWhere('client_phone', 'like', "%{$search}%");
                })->orWhereHas('unit', function($q) use ($search) {
                    $q->where('unit_number', 'like', "%{$search}%");
                });
            }

            $clients = $query->paginate(9)->withQueryString();
        }

        $selectedBooking = null;
        if ($selectedBookingId) {
            $selectedBooking = Booking::with(['lead', 'property', 'unit', 'payments' => function($q) {
                $q->orderByRaw('paid_date IS NULL DESC, due_date ASC, paid_date ASC');
            }])->find($selectedBookingId);
        }

        return view('builder.payments.index', compact('properties', 'clients', 'selectedBooking', 'propertyStats'));
    }

    public function store(Request $request) {
        $r = $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'amount' => 'required|numeric|min:1',
            'payment_method' => 'required|in:NEFT,UPI,cheque,cash',
            'transaction_id' => 'nullable|string',
            'paid_date' => 'required|date',
            'remarks' => 'nullable|string',
            'proof' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'is_verified' => 'nullable|boolean',
        ]);

        $proofPath = null;
        if ($request->hasFile('proof')) {
            $proofPath = $request->file('proof')->store('payments/proofs', 'public');
        }

        Payment::create([
            'booking_id' => $r['booking_id'],
            'amount' => $r['amount'],
            'payment_method' => $r['payment_method'],
            'transaction_id' => $r['transaction_id'],
            'due_date' => $r['paid_date'],
            'paid_date' => $r['paid_date'],
            'status' => 'paid',
            'remarks' => $r['remarks'],
            'proof_path' => $proofPath,
            'is_verified' => $request->has('is_verified') ? true : false,
            'milestone' => 'Payment Received',
        ]);

        $booking = Booking::find($r['booking_id']);
        $booking->increment('paid_amount', $r['amount']);

        return redirect()->back()->with('success', 'Payment recorded successfully.');
    }

    public function verify(Payment $payment) {
        $payment->update(['is_verified' => true]);
        return redirect()->back()->with('success', 'Payment verified successfully.');
    }

    public function invoice(Payment $payment) {
        $payment->load('booking.lead', 'booking.property', 'booking.unit');
        $booking = $payment->booking;
        $totalPaidSoFar = $booking->payments()->where('status', 'paid')->where('paid_date', '<=', $payment->paid_date)->sum('amount');
        $remainingBalance = $booking->total_amount - $totalPaidSoFar;

        $pdf = Pdf::loadView('agent.payments.invoice', compact('payment', 'booking', 'totalPaidSoFar', 'remainingBalance'));
        return $pdf->download("Invoice_{$payment->invoice_number}.pdf");
    }

    public function ledgerPdf(Booking $booking) {
        $booking->load(['lead', 'property', 'unit', 'payments' => function($q) {
            $q->where('status', 'paid')->orderBy('paid_date', 'asc');
        }]);
        $pdf = Pdf::loadView('agent.payments.ledger_pdf', compact('booking'));
        return $pdf->download("Ledger_{$booking->lead->client_name}.pdf");
    }

    public function exportCsv(Booking $booking) {
        $booking->load(['lead', 'property', 'unit', 'payments' => function($q) {
            $q->orderByRaw('paid_date IS NULL DESC, due_date ASC, paid_date ASC');
        }]);

        $filename = "Ledger_" . str_replace(' ', '_', $booking->lead->client_name) . ".csv";
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['Invoice', 'Milestone', 'Due Date', 'Paid Date', 'Method', 'Transaction ID', 'Amount (INR)', 'Status', 'Verified', 'Remarks'];

        $callback = function() use($booking, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ["Client: " . $booking->lead->client_name, "Property: " . $booking->property->name, "Unit: " . ($booking->unit->unit_number ?? 'N/A')]);
            fputcsv($file, ["Total Amount: " . $booking->total_amount, "Paid: " . $booking->paid_amount, "Balance: " . ($booking->total_amount - $booking->paid_amount)]);
            fputcsv($file, []);
            fputcsv($file, $columns);

            foreach ($booking->payments as $p) {
                fputcsv($file, [
                    $p->invoice_number ?? 'N/A',
                    $p->milestone,
                    $p->due_date ? $p->due_date->format('Y-m-d') : '',
                    $p->paid_date ? $p->paid_date->format('Y-m-d') : '',
                    $p->payment_method,
                    $p->transaction_id,
                    $p->amount,
                    $p->status,
                    $p->is_verified ? 'Yes' : 'No',
                    $p->remarks
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
