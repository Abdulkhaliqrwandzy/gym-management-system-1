@extends('layouts.app')

@section('title', __('messages.invoice.title'))
@section('page-title', __('messages.invoice.title'))

@section('content')
<style>
    @media print {
        .no-print { display: none !important; }
        body { background: #fff !important; }
        .print\:shadow-none { box-shadow: none !important; }
        .print\:border-0 { border: 0 !important; }
        .print\:p-0 { padding: 0 !important; }
    }
</style>

<div class="max-w-3xl mx-auto space-y-4" dir="{{ in_array(app()->getLocale(), ['ar', 'ku'], true) ? 'rtl' : 'ltr' }}">
    <div class="no-print flex items-center justify-between">
        <a href="{{ route('admin.memberships.index') }}" class="text-indigo-600 hover:text-indigo-800 transition">
            <i class="fas fa-arrow-left mr-2"></i>{{ __('messages.invoice.back_to_memberships') }}
        </a>
        <button type="button" onclick="window.print()"
            class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
            <i class="fas fa-print mr-2"></i>{{ __('messages.invoice.print') }}
        </button>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 print:shadow-none print:border-0 print:p-0">
        <div class="flex items-start justify-between gap-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ __('messages.invoice.title') }}</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('messages.invoice.invoice_number') }}: <span class="font-mono">{{ $invoiceNumber }}</span></p>
                <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('messages.invoice.date') }}: {{ now()->format('M d, Y') }}</p>
            </div>
            <div class="text-right">
                <p class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ config('app.name') }}</p>
                <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('messages.invoice.membership_invoice') }}</p>
            </div>
        </div>

        <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div class="rounded-lg border border-gray-100 dark:border-gray-700 p-4">
                <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">{{ __('messages.invoice.bill_to') }}</p>
                <p class="mt-2 font-semibold text-gray-900 dark:text-gray-100">{{ $user->name ?? __('messages.unknown') }}</p>
                @if(!empty($user->email))
                    <p class="text-sm text-gray-600 dark:text-gray-300">{{ $user->email }}</p>
                @endif
            </div>
            <div class="rounded-lg border border-gray-100 dark:border-gray-700 p-4">
                <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">{{ __('messages.invoice.contract') }}</p>
                <p class="mt-2 text-sm text-gray-700 dark:text-gray-200">{{ __('messages.invoice.plan') }}: <span class="font-medium">{{ $plan->name ?? __('messages.na') }}</span></p>
                <p class="text-sm text-gray-700 dark:text-gray-200">{{ __('messages.invoice.duration') }}: <span class="font-medium">{{ $durationMonths ?? __('messages.na') }} {{ __('messages.invoice.months_suffix') }}</span></p>
                <p class="text-sm text-gray-700 dark:text-gray-200">{{ __('messages.invoice.from') }}: <span class="font-medium">{{ $membership->start_date?->format('M d, Y') ?? __('messages.na') }}</span></p>
                <p class="text-sm text-gray-700 dark:text-gray-200">{{ __('messages.invoice.to') }}: <span class="font-medium">{{ $membership->end_date?->format('M d, Y') ?? __('messages.na') }}</span></p>
                <p class="text-sm text-gray-700 dark:text-gray-200">{{ __('messages.status') }}: <span class="font-medium">{{ __('messages.' . ($membership->status ?? 'na')) }}</span></p>
            </div>
        </div>

        <div class="mt-6 overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-gray-900/40 border border-gray-100 dark:border-gray-700">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">{{ __('messages.invoice.item') }}</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">{{ __('messages.invoice.details') }}</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">{{ __('messages.invoice.amount') }}</th>
                    </tr>
                </thead>
                <tbody class="border border-gray-100 dark:border-gray-700">
                    <tr class="border-t border-gray-100 dark:border-gray-700">
                        <td class="px-4 py-4 text-gray-900 dark:text-gray-100 font-medium">{{ __('messages.invoice.membership') }}</td>
                        <td class="px-4 py-4 text-sm text-gray-600 dark:text-gray-300">
                            {{ $plan->name ?? __('messages.invoice.membership_plan') }}
                            @if(!empty($durationMonths))
                                ({{ $durationMonths }} {{ __('messages.invoice.months_suffix') }})
                            @endif
                        </td>
                        <td class="px-4 py-4 text-right font-semibold text-gray-900 dark:text-gray-100">
                            {{ number_format((float) ($payment?->amount ?? $membership->total_price ?? 0), 2) }} IQD
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="mt-6 flex justify-end">
            <div class="w-full sm:w-80 space-y-2">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600 dark:text-gray-300">{{ __('messages.invoice.subtotal') }}</span>
                    <span class="text-gray-900 dark:text-gray-100 font-medium">{{ number_format((float) ($payment?->amount ?? $membership->total_price ?? 0), 2) }} IQD</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600 dark:text-gray-300">{{ __('messages.invoice.discount') }}</span>
                    <span class="text-gray-900 dark:text-gray-100 font-medium">0.00 IQD</span>
                </div>
                <div class="flex justify-between border-t border-gray-100 dark:border-gray-700 pt-2">
                    <span class="text-gray-900 dark:text-gray-100 font-semibold">{{ __('messages.invoice.total') }}</span>
                    <span class="text-gray-900 dark:text-gray-100 font-semibold">{{ number_format((float) ($payment?->amount ?? $membership->total_price ?? 0), 2) }} IQD</span>
                </div>
            </div>
        </div>

        <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div class="rounded-lg border border-gray-100 dark:border-gray-700 p-4">
                <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">{{ __('messages.invoice.payment') }}</p>
                <p class="mt-2 text-sm text-gray-700 dark:text-gray-200">{{ __('messages.invoice.method') }}: <span class="font-medium">{{ ucfirst(str_replace('_', ' ', $payment->payment_method ?? $membership->payment_method ?? __('messages.na'))) }}</span></p>
                <p class="text-sm text-gray-700 dark:text-gray-200">{{ __('messages.status') }}: <span class="font-medium">{{ $payment?->status ? __('messages.' . $payment->status) : __('messages.na') }}</span></p>
                @if(!empty($payment?->transaction_id))
                    <p class="text-sm text-gray-700 dark:text-gray-200">{{ __('messages.invoice.transaction') }}: <span class="font-mono">{{ $payment->transaction_id }}</span></p>
                @endif
            </div>
            <div class="rounded-lg border border-gray-100 dark:border-gray-700 p-4">
                <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">{{ __('messages.invoice.notes') }}</p>
                <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">
                    {{ $payment->notes ?? $membership->notes ?? __('messages.invoice.thank_you') }}
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
