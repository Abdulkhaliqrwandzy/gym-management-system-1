@extends('layouts.app')

@section('title', 'Payment Details')
@section('page-title', 'Payment Details')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('admin.payments.index') }}" class="text-indigo-600 hover:text-indigo-800 dark:text-indigo-300 dark:hover:text-indigo-200 transition">
            <i class="fas fa-arrow-left mr-2"></i>Back to Payments
        </a>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-indigo-200">Payment</p>
                    <p class="text-3xl font-bold">#{{ $payment->id }}</p>
                </div>
                <span class="px-4 py-2 rounded-full text-sm font-medium
                    {{ $payment->status === 'completed' ? 'bg-green-500' : '' }}
                    {{ $payment->status === 'pending' ? 'bg-yellow-500' : '' }}
                    {{ $payment->status === 'failed' ? 'bg-red-500' : '' }}
                    {{ $payment->status === 'refunded' ? 'bg-gray-500' : '' }}">
                    {{ ucfirst($payment->status) }}
                </span>
            </div>
        </div>

        <div class="p-6 space-y-6">
            <!-- Amount -->
            <div class="text-center py-6 border-b border-gray-100 dark:border-gray-700">
                <p class="text-gray-500 dark:text-gray-400">Amount</p>
                <p class="text-5xl font-bold text-gray-900 dark:text-gray-100">{{ number_format($payment->amount, 2) }} IQD</p>
            </div>

            <!-- Details -->
            <div class="grid grid-cols-2 gap-6">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Member</p>
                    <p class="font-semibold text-gray-900 dark:text-gray-100">{{ $payment->membership->user->name ?? 'Unknown' }}</p>
                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ $payment->membership->user->email ?? '' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Payment Method</p>
                    <p class="font-semibold text-gray-900 dark:text-gray-100">{{ ucfirst($payment->payment_method ?? 'N/A') }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Plan</p>
                    <p class="font-semibold text-gray-900 dark:text-gray-100">{{ $payment->membership->subscriptionPlan->name ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Transaction ID</p>
                    <p class="font-mono text-sm text-gray-900 dark:text-gray-100">{{ $payment->transaction_id ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Created At</p>
                    <p class="font-semibold text-gray-900 dark:text-gray-100">{{ $payment->created_at->format('M d, Y h:i A') }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Updated At</p>
                    <p class="font-semibold text-gray-900 dark:text-gray-100">{{ $payment->updated_at->format('M d, Y h:i A') }}</p>
                </div>
            </div>

            @if($payment->membership)
            <div class="pt-6 border-t border-gray-100 dark:border-gray-700">
                <h4 class="font-semibold text-gray-900 dark:text-gray-100 mb-4">Membership Information</h4>
                <div class="bg-gray-50 dark:bg-gray-900/50 rounded-lg p-4">
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <p class="text-gray-500 dark:text-gray-400">Membership Period</p>
                            <p class="font-medium text-gray-900 dark:text-gray-100">
                                {{ $payment->membership->start_date?->format('M d, Y') }} -
                                {{ $payment->membership->end_date?->format('M d, Y') }}
                            </p>
                        </div>
                        <div>
                            <p class="text-gray-500 dark:text-gray-400">Membership Status</p>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                {{ $payment->membership->status === 'active' ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-200' : 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-100' }}">
                                {{ ucfirst($payment->membership->status) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
