@extends('layouts.app')
@section('content')
    <div class="max-w-6xl mx-auto px-6 py-8">
        <form method="GET" action="{{ route('companies') }}" class="mb-8">
            <div class="flex">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Search for a company..."
                    class="flex-grow rounded-l-md border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-indigo-500">
                <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-r-md hover:bg-indigo-700">
                    Search
                </button>
            </div>
        </form>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($companies as $company)
                <div class="bg-white rounded-xl shadow hover:shadow-lg transition p-5 flex flex-col h-full">
                    <p class="mt-1 text-xs font-medium text-indigo-600 self-end">
                        {{ $company['country'] }}
                    </p>
                    <h2 class="text-lg font-semibold text-gray-800">
                        {{ $company['name'] }}
                    </h2>
                    @if($company['address'])
                        <p class="text-sm text-gray-500">📍 {{ $company['address'] }}</p>
                    @endif

                    @if($company['registration_number'])
                        <p class="text-sm text-gray-500 mt-1">Registration #: {{ $company['registration_number'] }}</p>
                    @endif
                    @if($company['brand_name'])
                        <p class="text-sm text-gray-500 mt-1">Brand name : {{ $company['brand_name'] }}</p>
                    @endif

                    <div class="mt-auto text-right">
                        <a href="{{ route('companies.show', [$company['country'], $company['id']]) }}"
                            class="inline-block bg-indigo-500 text-white text-sm px-4 py-2 rounded-md hover:bg-indigo-600">
                            View
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-8">
            {{ $companies->withQueryString()->links() }}
        </div>
    </div>
@endsection
