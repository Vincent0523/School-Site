@extends('layouts.portal')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-gray-900">Fees & Billing</h1>
        <p class="text-gray-500 mt-1">Manage school fees for {{ $student->full_name }}</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Total Fees -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <p class="text-gray-500 text-sm font-medium mb-2">Total Termly Fees</p>
            <p class="text-4xl font-extrabold text-gray-900">GH₵ {{ number_format($fees['total'], 2) }}</p>
        </div>

        <!-- Amount Paid -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <p class="text-gray-500 text-sm font-medium mb-2">Amount Paid</p>
            <p class="text-4xl font-extrabold text-green-600">GH₵ {{ number_format($fees['paid'], 2) }}</p>
        </div>

        <!-- Balance -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 relative overflow-hidden">
            <div class="absolute top-0 left-0 w-1 h-full bg-red-500"></div>
            <p class="text-gray-500 text-sm font-medium mb-2">Outstanding Balance</p>
            <p class="text-4xl font-extrabold text-red-600">GH₵ {{ number_format($fees['balance'], 2) }}</p>
            <p class="text-sm text-red-500 font-medium mt-2">Due: {{ $fees['due_date'] }}</p>
        </div>
    </div>

    <!-- Breakdown Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-8 py-5 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
            <h3 class="text-lg font-bold text-gray-800">Fee Breakdown</h3>
            <button class="bg-brand hover:bg-brand-dark text-white text-sm font-semibold px-4 py-2 rounded-lg transition">
                Pay Now
            </button>
        </div>
        <table class="w-full text-left border-collapse">
            <tbody>
                <tr class="border-b border-gray-50">
                    <td class="py-4 px-8 font-medium text-gray-700">Tuition</td>
                    <td class="py-4 px-8 text-right text-gray-900 font-bold">GH₵ {{ $fees['tuition'] }}.00</td>
                </tr>
                <tr class="border-b border-gray-50">
                    <td class="py-4 px-8 font-medium text-gray-700">PTA Levy</td>
                    <td class="py-4 px-8 text-right text-gray-900 font-bold">GH₵ {{ $fees['pta'] }}.00</td>
                </tr>
                <tr class="border-b border-gray-50">
                    <td class="py-4 px-8 font-medium text-gray-700">ICT Levy</td>
                    <td class="py-4 px-8 text-right text-gray-900 font-bold">GH₵ {{ $fees['ict'] }}.00</td>
                </tr>
                <tr class="bg-gray-50">
                    <td class="py-4 px-8 font-bold text-gray-900 text-lg">Total</td>
                    <td class="py-4 px-8 text-right font-extrabold text-gray-900 text-lg">GH₵ {{ $fees['total'] }}.00</td>
                </tr>
            </tbody>
        </table>
    </div>
@endsection