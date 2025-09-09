@extends('admin.pages.layout.main')
@section('title', 'Unit')
@section('content')

<div class="flex flex-col md:flex-row justify-between items-center mb-6">
    <h1 class="text-2xl font-semibold text-gray-900">Set Charge </h1>
    <a href="{{ route('charge.testconfig') }}"
        class="mt-2 md:mt-0 inline-block px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300 transition">
        &larr; Back
    </a>
</div>
<div class="space-y-6">
    <!-- Basic Information Card -->
    <div class="bg-white rounded-xl shadow-md p-4">
        <h2 class="text-xl font-semibold text-gray-800 mb-6">Basic Information</h2>

        <div class="space-y-6 w-full ">
            <!-- Config Name -->
            <div>
                <label class="block mb-1 text-sm font-semibold text-gray-700">
                    Charge Name <span class="text-red-500">*</span>
                </label>
                <input type="text" placeholder="Enter Charge Name"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400" />
            </div>

            <!-- Charge Type -->
            <div>
                <label class="block mb-1 text-sm font-semibold text-gray-700">
                    Charge Type <span class="text-red-500">*</span>
                </label>

                <div class="flex items-center gap-4">
                    <label class="inline-flex items-center">
                        <input type="radio" name="charge_type" value="NEW YEAR"
                            class="text-blue-600 focus:ring-blue-400" checked>
                        <span class="ml-2 text-sm text-gray-700">Delivery Charge</span>
                    </label>

                    <label class="inline-flex items-center">
                        <input type="radio" name="charge_type" value="CHRISTMAS"
                            class="text-blue-600 focus:ring-blue-400">
                        <span class="ml-2 text-sm text-gray-700">Handling Charge</span>
                    </label>
                </div>
            </div>

            <div>
                <label class="block mb-1 text-sm font-semibold text-gray-700">
                    Calculation Type <span class="text-red-500">*</span>
                </label>
                <div class="flex items-center gap-4">
                    <label class="flex items-center space-x-2">
                        <input type="radio" name="calculation_type" value="percentage"
                            class="text-blue-500 text-sm ml-2">
                        <span class="text-sm text-gray-700 ml-2">Fixed</span>
                    </label>
                    <label class="flex items-center space-x-2">
                        <input type="radio" name="calculation_type" value="fixed" class="text-blue-500 text-sm ml-2">
                        <span class="text-sm text-gray-700 ml-2">Percentage</span>
                    </label>
                </div>
            </div>

            <div>
                <label class="block mb-1 text-sm font-semibold text-gray-700">
                    Rate <span class="text-red-500">*</span>
                </label>
                <input type="text" placeholder="Enter Rate"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400" />
            </div>

            <div x-data="{ slabApplicable: false }" class="mt-6 p-4 bg-white rounded shadow-sm">
                <div class="flex items-center space-x-3">


                    <!-- Toggle Button -->
                    <button @click="slabApplicable = !slabApplicable"
                        :class="slabApplicable ? 'bg-green-500' : 'bg-gray-300'"
                        class="w-8 h-4 rounded-full relative transition-colors duration-300">
                        <div :class="slabApplicable ? 'translate-x-4' : 'translate-x-0'"
                            class="absolute top-0.5 left-0.5 w-3 h-3 bg-white rounded-full shadow transition-transform duration-300">
                        </div>
                    </button>
                    <span class="font-semibold text-sm text-gray-700">Slab Applicable</span>
                </div>

                <!-- Amount Fields - Show only when active -->
                <div x-show="slabApplicable" x-transition class="mt-4 grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Minimum Amount</label>
                        <input type="number" name="min_amount" placeholder="Enter Minimum Amount"
                            class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Maximum Amount</label>
                        <input type="number" name="max_amount" placeholder="Enter Maximum Amount"
                            class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400">
                    </div>
                </div>

            </div>
        </div>


    </div>
</div>
<div class="flex justify-start">
    <button type="submit" class="bg-green-500  text-white font-medium py-3 px-8 mt-6 rounded-lg ">
        Save charge
    </button>
</div>
<!-- Include Alpine.js -->
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
@endsection