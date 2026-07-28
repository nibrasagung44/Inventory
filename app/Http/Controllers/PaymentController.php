<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Services\DokuPaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;

class PaymentController extends Controller
{
    public function index(): View
    {
        return view('payments.index', [
            'payments' => Payment::query()->latest()->paginate(10),
        ]);
    }

    public function store(Request $request, DokuPaymentService $doku): RedirectResponse
    {
        $data = $request->validate([
            'amount' => ['required', 'integer', 'min:1000', 'max:999999999999'],
            'customer_name' => ['nullable', 'string', 'max:255'],
            'customer_email' => ['nullable', 'email', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $user = $request->user();

        $payment = Payment::create([
            'user_id' => $user?->id,
            'invoice_number' => $this->invoiceNumber(),
            'amount' => $data['amount'],
            'currency' => 'IDR',
            'status' => 'PENDING',
            'customer_name' => $data['customer_name'] ?: $user?->name,
            'customer_email' => $data['customer_email'] ?: $user?->email,
            'description' => $data['description'],
        ]);

        try {
            $doku->createCheckout($payment);
        } catch (RuntimeException $exception) {
            $payment->update(['status' => 'FAILED']);

            return back()->withErrors([
                'amount' => 'DOKU menolak permintaan pembayaran: '.$exception->getMessage(),
            ])->withInput();
        }

        return redirect()->away($payment->doku_payment_url);
    }

    public function show(Payment $payment): View
    {
        return view('payments.show', [
            'payment' => $payment,
        ]);
    }

    public function refreshStatus(Payment $payment, DokuPaymentService $doku): RedirectResponse
    {
        try {
            $doku->checkStatus($payment);
        } catch (RuntimeException $exception) {
            return back()->withErrors([
                'status' => 'Gagal mengecek status DOKU: '.$exception->getMessage(),
            ]);
        }

        return back()->with('status', 'Status pembayaran diperbarui.');
    }

    public function notification(Request $request, DokuPaymentService $doku): JsonResponse
    {
        $rawBody = $request->getContent();
        $requestTarget = '/'.$request->path();

        $valid = $doku->verifyNotification(
            (string) $request->header('Client-Id'),
            (string) $request->header('Request-Id'),
            (string) $request->header('Request-Timestamp'),
            $requestTarget,
            $rawBody,
            (string) $request->header('Signature')
        );

        if (! $valid) {
            return response()->json(['message' => 'Invalid signature'], 401);
        }

        $payload = json_decode($rawBody, true) ?: [];
        $invoiceNumber = data_get($payload, 'order.invoice_number');

        if ($invoiceNumber) {
            $payment = Payment::where('invoice_number', $invoiceNumber)->first();

            if ($payment) {
                $doku->applyStatus($payment, $payload);
            }
        }

        return response()->json(['message' => 'OK']);
    }

    private function invoiceNumber(): string
    {
        return 'INV-'.now()->format('YmdHis').'-'.Str::upper(Str::random(6));
    }
}
