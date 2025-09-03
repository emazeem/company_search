@extends('layouts.app')
@section('content')
        <?php
    $cart = session()->get('company_cart', []);
    $cartItems = collect($cart);
    $total = $cartItems->reduce(function ($carry, $item) {
        return $carry + ($item['price'] * $item['qty']);
    }, 0);
        ?>
        <div class="max-w-7xl mx-auto px-6 py-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Company & Reports (main) -->
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white rounded-xl shadow p-6">
                        <div class="flex justify-between items-start">
                            <div>
                                <h1 class="text-2xl text-gray-800">Basic Information</h1>
                                <h1 class="text-xl text-gray-800">{{ $company->name }}</h1>
                                <p class="text-sm text-gray-500 mt-1">
                                    Country: <span class="font-medium">{{ $country }}</span>
                                </p>
                                @if($company->registration_number)
                                    <p class="text-sm text-gray-500 mt-1">Registration #: {{ $company->registration_number }}</p>
                                @endif
                                @if($company->slug)
                                    <p class="text-sm text-gray-500 mt-1">Slug : {{ $company->slug }}</p>
                                @endif

                                @if($company->brand_name)
                                    <p class="text-sm text-gray-500 mt-1">Brand name : {{ $company->brand_name }}</p>
                                @endif
                                @if($company->address)
                                    <p class="text-sm text-gray-500 mt-2">📍 {{ $company->address }}</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow p-6">
                        <h2 class="text-lg font-semibold mb-4">Reports</h2>

                        @if($reports->isEmpty())
                            <div class="text-gray-500">No reports found.</div>
                        @else
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @foreach($reports as $report)
                                    <div class="border rounded-lg p-4">
                                        <h3 class="font-medium text-gray-800">{{ $report->name }}</h3>
                                        @if($report->info)
                                            <p class="text-sm text-gray-500 mt-1">{{ $report->info }}</p>
                                        @endif
                                        <div class="mt-4 flex items-center justify-between">
                                            <div class="text-lg font-semibold">
                                                $ {{$report->price }}
                                            </div>

                                            <form method="POST" action="{{ route('cart.add') }}" class="flex items-center space-x-2">
                                                @csrf
                                                <input type="hidden" name="country" value="{{ $country }}">
                                                <input type="hidden" name="company_id" value="{{ $company->id }}">
                                                <input type="hidden" name="report_id" value="{{ $report->id }}">
                                                <input type="hidden" name="title" value="{{ $report?->name }}">
                                                <input type="hidden" name="price" value="{{ $report->price }}">
                                                <input type="number" name="qty" value="1" min="1"
                                                    class="w-16 rounded border px-2 py-1 text-sm">
                                                <button type="submit"
                                                    class="ml-2 inline-block bg-indigo-600 text-white px-3 py-1.5 rounded hover:bg-indigo-700 text-sm">
                                                    Add
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
                <div class="space-y-4">
                    <div class="bg-white rounded-xl shadow p-4 sticky top-6">
                        <h3 class="text-lg font-semibold">🛒 Cart</h3>


                        @if($cartItems->isEmpty())
                            <div class="text-gray-500 mt-4">Your cart is empty.</div>
                        @else
                            <div class="mt-4 divide-y">
                                @foreach($cartItems as $key => $item)
                                    <div class="py-3 flex justify-between items-start">
                                        <div class="pr-2">
                                            <div class="text-sm font-medium text-gray-800">{{ $item['title'] }}</div>
                                            <div class="text-xs text-gray-500">Country: {{ $item['country'] }} · Company ID:
                                                {{ $item['company_id'] }}
                                            </div>
                                            <div class="text-sm mt-1">Price: ${{ number_format($item['price'], 2) }}</div>
                                        </div>

                                        <div class="flex items-center space-x-2 justify-end">
                                            <form method="POST" action="{{ route('cart.update') }}" class="flex items-center space-x-2">
                                                @csrf
                                                <input type="hidden" name="key" value="{{ $key }}">
                                                <input type="number" name="qty" value="{{ $item['qty'] }}" min="0"
                                                    class="w-16 rounded border px-2 py-1 text-sm">
                                                <button type="submit" class="text-sm text-indigo-600 hover:text-indigo-800">
                                                    <i class="fa fa-refresh"></i>
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('cart.remove') }}">
                                                @csrf
                                                <input type="hidden" name="key" value="{{ $key }}">
                                                <button type="submit" class="text-sm text-red-600 hover:text-red-800">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>

                                    </div>
                                @endforeach
                            </div>

                            <div class="mt-4">
                                <div class="flex justify-between items-center">
                                    <div class="text-sm text-gray-600">Total</div>
                                    <div class="text-xl font-semibold">${{ number_format($total) }}</div>
                                </div>
                                <div class="mt-4 flex space-x-2">
                                    <form method="POST" action="{{ route('cart.clear') }}">
                                        @csrf
                                        <button type="submit" class="px-3 py-2 bg-gray-200 rounded text-sm">Clear</button>
                                    </form>
                                    <a href="#" class="px-3 py-2 bg-indigo-600 text-white rounded text-sm float-right">Checkout</a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
@endsection
