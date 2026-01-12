<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ServiceJob;
use App\Models\Invoice;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{


    public function store(ServiceJob $serviceJob)
    {
        if ($serviceJob->invoice) {
            return back()->with('error', 'Invoice already exists.');
        }

        $invoice = Invoice::create([
            'invoice_number' => 'INV-' . strtoupper(Str::random(6)),
            'customer_id'    => $serviceJob->customer_id,
            'service_job_id' => $serviceJob->id,
            'total'          => $serviceJob->totalCost(),
            'type'           => 'service_job',
        ]);

        foreach ($serviceJob->spares as $spare) {
            $invoice->items()->create([
                'item_type'  => 'spare',
                // 'item_id'   => $spare->id, // or keep as reference
                'product_id' => $spare->product_id, // <- this fixes the null name
                'quantity'   => $spare->quantity,
                'price'      => $spare->price,
                'subtotal'   => $spare->quantity * $spare->price,
            ]);
        }

        return redirect()
            ->route('invoices.show', $invoice)
            ->with('success', 'Invoice generated successfully.');
    }



    public function show(Invoice $invoice)
    {
        $invoice->load('items.product', 'customer');
        return view('invoices.show', compact('invoice'));
    }
}
