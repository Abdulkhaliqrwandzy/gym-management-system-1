<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    plan: Object,
});

const form = useForm({
    payment_method: 'credit_card',
});

const submit = () => {
    form.post(route('member.checkout.process', props.plan.id));
};
</script>

<template>
    <Head :title="`Checkout - ${plan.name}`" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center">
                <Link :href="route('pricing')" class="text-slate-400 hover:text-slate-300 mr-4">
                    ← Back
                </Link>
                <h2 class="font-semibold text-xl text-white leading-tight">
                    Checkout
                </h2>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Order Summary -->
                    <div class="bg-slate-800 overflow-hidden shadow-lg rounded-2xl">
                        <div class="p-6 border-b border-slate-700">
                            <h3 class="text-lg font-semibold text-white">Order Summary</h3>
                        </div>
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <h4 class="text-xl font-semibold text-white">{{ plan.name }}</h4>
                                    <p class="text-slate-400 text-sm">{{ plan.duration_months }} month{{ plan.duration_months > 1 ? 's' : '' }} subscription</p>
                                </div>
                            </div>

                            <div v-if="plan.features?.length" class="mb-6">
                                <h5 class="text-sm font-medium text-slate-300 mb-2">Includes:</h5>
                                <ul class="space-y-1">
                                    <li v-for="(feature, idx) in plan.features" :key="idx" class="flex items-center text-sm text-slate-400">
                                        <svg class="h-4 w-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                        {{ feature }}
                                    </li>
                                </ul>
                            </div>

                            <div class="border-t border-slate-700 pt-4">
                                <div class="flex justify-between text-sm mb-2">
                                    <span class="text-slate-400">Subtotal</span>
                                    <span class="text-white">{{ plan.price }} IQD</span>
                                </div>
                                <div class="flex justify-between text-sm mb-2">
                                    <span class="text-slate-400">Tax</span>
                                    <span class="text-white">0.00 IQD</span>
                                </div>
                                <div class="flex justify-between text-lg font-semibold mt-4 pt-4 border-t border-slate-700">
                                    <span class="text-white">Total</span>
                                    <span class="text-white">{{ plan.price }} IQD</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Form -->
                    <div class="bg-slate-800 overflow-hidden shadow-lg rounded-2xl">
                        <div class="p-6 border-b border-slate-700">
                            <h3 class="text-lg font-semibold text-white">Payment Method</h3>
                        </div>
                        <form @submit.prevent="submit" class="p-6">
                            <div class="space-y-4">
                                <label class="flex items-center p-4 border rounded-xl cursor-pointer" :class="form.payment_method === 'credit_card' ? 'border-indigo-500 bg-indigo-500/20' : 'border-slate-600'">
                                    <input type="radio" v-model="form.payment_method" value="credit_card" class="mr-3" />
                                    <div class="flex-1">
                                        <div class="font-medium text-white">💳 Credit Card</div>
                                        <div class="text-sm text-slate-400">Visa, Mastercard, Amex</div>
                                    </div>
                                </label>

                                <label class="flex items-center p-4 border rounded-xl cursor-pointer" :class="form.payment_method === 'debit_card' ? 'border-indigo-500 bg-indigo-500/20' : 'border-slate-600'">
                                    <input type="radio" v-model="form.payment_method" value="debit_card" class="mr-3" />
                                    <div class="flex-1">
                                        <div class="font-medium text-white">🏦 Debit Card</div>
                                        <div class="text-sm text-slate-400">Direct bank debit</div>
                                    </div>
                                </label>

                                <label class="flex items-center p-4 border rounded-xl cursor-pointer" :class="form.payment_method === 'paypal' ? 'border-indigo-500 bg-indigo-500/20' : 'border-slate-600'">
                                    <input type="radio" v-model="form.payment_method" value="paypal" class="mr-3" />
                                    <div class="flex-1">
                                        <div class="font-medium text-white">🅿️ PayPal</div>
                                        <div class="text-sm text-slate-400">Pay with PayPal account</div>
                                    </div>
                                </label>

                                <label class="flex items-center p-4 border rounded-xl cursor-pointer" :class="form.payment_method === 'cash' ? 'border-indigo-500 bg-indigo-500/20' : 'border-slate-600'">
                                    <input type="radio" v-model="form.payment_method" value="cash" class="mr-3" />
                                    <div class="flex-1">
                                        <div class="font-medium text-white">💵 Cash</div>
                                        <div class="text-sm text-slate-400">Pay at the front desk</div>
                                    </div>
                                </label>
                            </div>

                            <div class="mt-6 text-xs text-slate-400">
                                By completing this purchase, you agree to our Terms of Service and Privacy Policy.
                            </div>

                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="mt-6 w-full bg-indigo-600 hover:bg-indigo-700 text-white py-3 rounded-xl font-medium disabled:opacity-50"
                            >
                                {{ form.processing ? 'Processing...' : `Pay ${plan.price} IQD` }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
