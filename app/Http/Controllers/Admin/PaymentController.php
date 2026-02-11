<?php

namespace App\Http\Controllers\Admin;

use App\Models\Payment;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $q = request('q');
        $status = request('status');
        $method = request('method');

        $payments = Payment::with('order')
            ->when($q, function ($query) use ($q) {
                $query->where('transaction_id', 'like', "%{$q}%")
                    ->orWhere('id', $q)
                    ->orWhere('order_id', $q);
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->when($method, function ($query) use ($method) {
                $query->where('method', $method);
            })
            ->orderBy('id', 'desc')
            ->paginate(15)
            ->withQueryString();
        return view('admin.payments.index', compact('payments'));
    }

    public function show(Payment $payment)
    {
        $payment->load('order');
        return view('admin.payments.show', compact('payment'));
    }

    public function edit(Payment $payment)
    {
        $statuses = Payment::STATUSES;
        return view('admin.payments.edit', compact('payment', 'statuses'));
    }

    public function update(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'status' => 'required|in:' . implode(',', Payment::STATUSES),
            'transaction_id' => 'nullable|string',
        ]);

        $payment->update($validated);
        return redirect('/admin/payments')->with('success', 'Cập nhật thanh toán thành công');
    }
}
