<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SG\Company as SGCompany;
use App\Models\MX\Company as MXCompany;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class CompanyController extends Controller
{

    public function search(Request $request)
    {
        $key = $request->get('q', '');
        $perPage = 20;
        $mxResults = MXCompany::when($key, function ($q) use ($key) {
            $q->where(function ($sub) use ($key) {
                $sub->where('name', 'like', "%{$key}%")
                    ->orWhere('address', 'like', "%{$key}%");
            });
        })
            ->select('id', 'name', 'brand_name', 'address')
            ->get()
            ->map(fn($c) => [
                'id' => $c->id,
                'name' => $c->name,
                'brand_name' => $c->brand_name,
                'registration_number' => '',
                'address' => $c->address,
                'country' => 'MX',
            ]);
        $sgResults = SGCompany::when($key, function ($q) use ($key) {
            $q->where(function ($sub) use ($key) {
                $sub->where('name', 'like', "%{$key}%")
                    ->orWhere('address', 'like', "%{$key}%");
            });
        })
            ->select('id', 'name', 'registration_number', 'address')
            ->get()
            ->map(fn($c) => [
                'id' => $c->id,
                'name' => $c->name,
                'brand_name' => '',
                'registration_number' => $c->registration_number,
                'address' => $c->address,
                'country' => 'SG',
            ]);
        $results = $mxResults->merge($sgResults);
        $results = $results->sortBy('name');

        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $currentItems = $results->slice(($currentPage - 1) * $perPage, $perPage)->values();
        $companies = new LengthAwarePaginator(
            $currentItems,
            $results->count(),
            $perPage,
            $currentPage,
            ['path' => request()->url(), 'query' => request()->query()]
        );
        return view('companies.index', compact('companies'));
    }

    public function show($country, $id)
    {
        $country = strtoupper($country);

        if ($country === 'SG') {
            $company = SGCompany::findOrFail($id);
            $reports = $company->reports()
                ->select('id', 'name', 'info', 'amount')
                ->get()
                ->map(fn($r) => (object) [
                    'id' => $r->id,
                    'name' => $r->name,
                    'info' => $r->info ?? null,
                    'price' => (float) ($r->amount ?? 0),
                    'country_price_source' => 'reports.amount',
                ]);

        } elseif ($country === 'MX') {
            $company = MXCompany::with(['state', 'reports'])->findOrFail($id);
            $reports = $company->reports->map(fn($r) => (object) [
                'id' => $r->id,
                'name' => $r->title ?? $r->name,       // handle both cases safely
                'info' => $r->description ?? $r->info ?? null,
                'price' => (float) ($r->pivot->amount ?? 0), // comes from pivot
                'country_price_source' => 'report_state.amount',
            ]);
        }

        return view('companies.show', compact('company', 'reports', 'country'));
    }
}
