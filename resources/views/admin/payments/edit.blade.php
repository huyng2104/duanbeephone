@extends('admin.layout')

@section('title', 'Chỉnh sửa thanh toán')

@section('content')
<div class="flex flex-col w-full">
    <main class="max-w-[600px] mx-auto w-full px-6 py-8">
        <div class="flex items-center gap-4 mb-8">
            <a class="flex size-10 items-center justify-center rounded-lg border border-[#e6e3db] bg-white text-[#8a8060] hover:text-primary hover:border-primary transition-all shadow-sm" href="/admin/payments">
                <span class="material-symbols-outlined">arrow_back</span>
            </a>
            <h1 class="text-[#181611] text-xl font-black tracking-tight">Chỉnh sửa thanh toán #{{ $payment->id }}</h1>
        </div>

        <form method="POST" action="/admin/payments/{{ $payment->id }}" class="bg-white rounded-xl border border-[#e6e3db] p-6 shadow-sm flex flex-col gap-6">
            @csrf
            @method('PUT')

            <div class="flex flex-col gap-2">
                <label class="text-sm font-bold text-[#181611]">Trạng thái</label>
                <select name="status" required class="rounded-lg border border-[#e6e3db] bg-white px-3 py-2 text-sm font-semibold text-[#181611] focus:border-primary focus:ring-2 focus:ring-primary/20">
                    @foreach($statuses as $status)
                    <option value="{{ $status }}" {{ $payment->status === $status ? 'selected' : '' }}>
                        {{ \App\Models\Payment::STATUS_LABELS[$status] ?? $status }}
                    </option>
                    @endforeach
                </select>
                @error('status') <span class="text-red-600 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <div class="flex flex-col gap-2">
                <label class="text-sm font-bold text-[#181611]">Mã giao dịch</label>
                <input type="text" name="transaction_id" value="{{ $payment->transaction_id }}" class="rounded-lg border border-[#e6e3db] bg-white px-3 py-2 text-sm font-semibold text-[#181611] focus:border-primary focus:ring-2 focus:ring-primary/20">
                @error('transaction_id') <span class="text-red-600 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="inline-flex items-center gap-2 rounded-lg h-10 px-5 bg-primary text-white text-sm font-bold hover:bg-primary/90 transition-all">
                <span class="material-symbols-outlined text-lg">check_circle</span>
                Lưu thay đổi
            </button>
        </form>
    </main>
</div>
@endsection