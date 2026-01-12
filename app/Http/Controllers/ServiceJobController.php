<?php

namespace App\Http\Controllers;

use App\Models\ServiceJob;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Service;
use App\Models\ServiceType;
use Illuminate\Http\Request;

class ServiceJobController extends Controller
{
    public function index()
    {
        $serviceJobs = ServiceJob::with([
            'customer',
            'service',
            'spares'
        ])->latest()->paginate(10);

        return view('service_jobs.index', compact('serviceJobs'));
    }

    public function create()
    {
        $services = Service::all();
        $customers = Customer::all();
        $products = Product::all();
        return view('service_jobs.create', compact( 'services', 'customers', 'products'));
    }




public function store(Request $request)
{
    $data = $request->validate([
        'customer_id' => 'required|exists:customers,id',
        'service_id' => 'required|exists:services,id',
        'labor_cost' => 'required|numeric',
        'status' => 'required|string',
        'notes' => 'nullable|string',
        'spares' => 'nullable|array',
        'spares.*.product_id' => 'nullable|exists:products,id',
        'spares.*.quantity' => 'nullable|numeric|min:1',
        'spares.*.price' => 'nullable|numeric|min:0',
    ]);


    $serviceJob = ServiceJob::create($data);

    if (!empty($data['spares'])) {
        foreach ($data['spares'] as $spare) {

            // Skip empty spare rows (very important)
            if (
                empty($spare['product_id']) ||
                empty($spare['price']) ||
                empty($spare['quantity'])
            ) {
                continue;
            }

            $serviceJob->spares()->create([
                'product_id' => $spare['product_id'],
                'quantity'   => $spare['quantity'],
                'price'      => $spare['price'],
            ]);
        }
    }

    return redirect()->route('service-jobs.show', $serviceJob)->with('success','Service Job Created Successfully!');
}


    public function show(ServiceJob $serviceJob)
    {
        $serviceJob->load('customer', 'service', 'spares.product');
        return view('service_jobs.show', compact('serviceJob'));
    }

    public function edit(ServiceJob $serviceJob)
    {
        $customers = Customer::all();
        $services = Service::all();
        $products = Product::all();

        $serviceJob->load('spares.product');

        return view('service_jobs.edit', compact(
            'serviceJob',
            'customers',
            'services',
            'products'
        ));
    }


 // Update action (handles form submission from edit)
 public function update(Request $request, ServiceJob $serviceJob)
 {
    // Update main service job fields
$serviceJob->update($request->only([
    'customer_id',
    'service_id',
    'labor_cost',
    'status',
    'notes',
]));

// Handle existing spares
foreach ($request->spares_existing ?? [] as $id => $spareData) {
    $spare = $serviceJob->spares()->find($id);
    if (!$spare) continue;

    // Remove if cancel checked
    if (!empty($spareData['remove'])) {
        $spare->delete();
        continue;
    }

    // Update existing spare
    $spare->update([
        'product_id' => $spareData['product_id'],
        'quantity'   => $spareData['quantity'] ?? 1,
        'price'      => $spareData['price'] ?? 0,
    ]);
}

// Handle new spares
foreach ($request->spares_new ?? [] as $spareData) {
    if (!empty($spareData['product_id'])) {
        $serviceJob->spares()->create([
            'product_id' => $spareData['product_id'],
            'quantity'   => $spareData['quantity'] ?? 1,
            'price'      => $spareData['price'] ?? 0,
        ]);
    }
}


    return redirect()
        ->route('service-jobs.show', $serviceJob)
        ->with('success', 'Service job updated successfully');
}
}
