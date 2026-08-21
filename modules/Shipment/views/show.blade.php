@extends('core::layouts.app')

@section('content')
    <div class="max-w-5xl mx-auto py-10 px-4 font-sans text-gray-900">
        <div class="flex items-center justify-between mb-6 print:hidden">
            <h1 class="text-2xl font-black uppercase tracking-tight text-gray-800">{{ __('Shipment Details') }}</h1>
            <a href="{{ route('shipments.index') }}" class="text-blue-600 hover:underline text-sm font-medium">← {{ __('Back to Shipments') }}</a>
        </div>

        @if (session('status'))
            <div class="p-4 mb-4 border border-green-200 bg-green-50 text-green-700 rounded-lg">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="p-4 mb-4 border border-red-200 bg-red-50 text-red-700 rounded-lg">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="space-y-6">
            <!-- Shipment General Metadata -->
            <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                <div>
                    <p class="text-[10px] uppercase tracking-wider font-bold text-gray-400">{{ __('What are you shipping?') }}</p>
                    <p class="font-semibold text-gray-800 text-sm mt-1">{{ $shipment->what_shipping ?: '-' }}</p>
                </div>
                <div>
                    <p class="text-[10px] uppercase tracking-wider font-bold text-gray-400">{{ __('Expected Warehouse Arrival') }}</p>
                    <p class="font-semibold text-gray-800 text-sm mt-1">{{ $shipment->expected_arrival_date?->format('Y-m-d') ?: '-' }}</p>
                </div>
                <div>
                    <p class="text-[10px] uppercase tracking-wider font-bold text-gray-400">{{ __('Number of Boxes') }}</p>
                    <p class="font-semibold text-gray-800 text-sm mt-1">{{ $shipment->number_of_boxes ?: '-' }}</p>
                </div>
                <div>
                    <p class="text-[10px] uppercase tracking-wider font-bold text-gray-400">{{ __('Number of Suppliers') }}</p>
                    <p class="font-semibold text-gray-800 text-sm mt-1">{{ $shipment->number_of_suppliers ?: '-' }}</p>
                </div>
                <div>
                    <p class="text-[10px] uppercase tracking-wider font-bold text-gray-400">{{ __('Forwarding Option') }}</p>
                    <p class="font-semibold text-gray-800 text-sm mt-1 uppercase">
                        @if ($shipment->document_forwarding_option === 'broker')
                            Option 1: Broker
                        @elseif ($shipment->document_forwarding_option === 'email')
                            Option 2: Email
                        @elseif ($shipment->document_forwarding_option === 'clearance')
                            Option 3: Clear for you
                        @else
                            -
                        @endif
                    </p>
                </div>
            </div>

            <!-- Documents and Tracking Dynamic Management -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Invoices & Documents Card -->
                <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm space-y-4">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-gray-700 pb-2 border-b border-gray-100 flex justify-between items-center">
                        <span>{{ __('Invoices & Documents') }}</span>
                    </h3>
                    
                    @php($invoices = $shipment->invoice_files ?: ($shipment->invoice_file_path ? [$shipment->invoice_file_path] : []))
                    @if (count($invoices) > 0)
                        <ul class="divide-y divide-gray-100">
                            @foreach ($invoices as $idx => $invoicePath)
                                <li class="py-2.5 flex items-center justify-between">
                                    <div class="flex items-center space-x-2">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        <span class="text-xs font-semibold text-gray-700 truncate max-w-[200px]">
                                            {{ basename($invoicePath) }}
                                        </span>
                                    </div>
                                    <a href="{{ asset('storage/' . $invoicePath) }}" target="_blank" class="text-xs font-bold text-blue-600 hover:text-blue-500 hover:underline">
                                        {{ __('View / Download') }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-xs text-gray-500 italic py-2">{{ __('No invoice files uploaded.') }}</p>
                    @endif

                    <!-- Add Invoices Form -->
                    <form method="POST" action="{{ route('shipments.addDocuments', $shipment) }}" enctype="multipart/form-data" class="pt-4 border-t border-gray-100 space-y-3 print:hidden">
                        @csrf
                        <div>
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-gray-500 mb-1">Add More Invoices</label>
                            <input type="file" name="invoice_files[]" multiple accept="image/*,application/pdf" class="w-full text-xs text-gray-500 file:mr-4 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-[10px] file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        </div>
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold uppercase text-[10px] py-2 rounded-md shadow-sm transition">
                            Upload Invoices
                        </button>
                    </form>
                </div>

                <!-- Tracking Numbers Card -->
                <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm space-y-4" x-data="{ trackingList: [''] }">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-gray-700 pb-2 border-b border-gray-100">
                        {{ __('Tracking Numbers') }}
                    </h3>

                    @php($trackingNumbers = $shipment->tracking_numbers ?: [])
                    @if (count($trackingNumbers) > 0)
                        <ul class="divide-y divide-gray-100">
                            @foreach ($trackingNumbers as $number)
                                <li class="py-2.5 flex items-center justify-between text-sm font-medium text-gray-700">
                                    <div class="flex items-center space-x-2">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        <span class="text-xs font-semibold text-gray-700">{{ $number }}</span>
                                    </div>
                                    <a href="https://www.google.com/search?q={{ urlencode($number) }}" target="_blank" class="text-xs text-blue-600 hover:underline">
                                        Track
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-xs text-gray-500 italic py-2">{{ __('No tracking numbers added.') }}</p>
                    @endif

                    <!-- Add Tracking Numbers Form -->
                    <form method="POST" action="{{ route('shipments.addDocuments', $shipment) }}" class="pt-4 border-t border-gray-100 space-y-3 print:hidden">
                        @csrf
                        <span class="block text-[10px] font-bold uppercase tracking-wider text-gray-500 mb-1">Add Tracking Numbers</span>
                        <div class="space-y-2">
                            <template x-for="(val, idx) in trackingList" :key="idx">
                                <div class="flex items-center gap-1">
                                    <input type="text" name="tracking_numbers[]" x-model="trackingList[idx]" class="w-full border-gray-300 rounded-md p-1.5 text-xs focus:border-blue-500 focus:ring-blue-500" placeholder="Enter tracking number...">
                                    <button type="button" @click="if(trackingList.length > 1) trackingList.splice(idx,1)" class="text-red-500 p-1" :disabled="trackingList.length <= 1">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                    </button>
                                </div>
                            </template>
                            <button type="button" @click="trackingList.push('')" class="text-[10px] text-blue-600 font-semibold hover:underline">+ Add dynamic field</button>
                        </div>
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold uppercase text-[10px] py-2 rounded-md shadow-sm transition">
                            Save Tracking Numbers
                        </button>
                    </form>
                </div>
            </div>

            <!-- Commercial Invoice Details (Display only if filled) -->
            @if ($shipment->exporter_name || !empty($shipment->commodities))
                <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm space-y-6">
                    <h2 class="text-lg font-bold text-gray-800 border-b border-gray-100 pb-3">{{ __('Commercial Invoice Details') }}</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
                        <div class="space-y-1">
                            <p class="text-xs uppercase font-bold text-gray-400">{{ __('Exporter') }}</p>
                            <p class="font-bold text-gray-800">{{ $shipment->exporter_name ?: '-' }}</p>
                            <p class="text-gray-600 text-xs whitespace-pre-line">{{ $shipment->exporter_address }}</p>
                            @if ($shipment->exporter_city_zip || $shipment->exporter_country)
                                <p class="text-gray-600 text-xs">{{ $shipment->exporter_city_zip }} {{ $shipment->exporter_country }}</p>
                            @endif
                            @if ($shipment->exporter_phone)
                                <p class="text-gray-600 text-xs">Phone: {{ $shipment->exporter_phone }}</p>
                            @endif
                            @if ($shipment->contact_person)
                                <p class="text-gray-600 text-xs">Contact: {{ $shipment->contact_person }}</p>
                            @endif
                        </div>

                        <div class="space-y-1">
                            <p class="text-xs uppercase font-bold text-gray-400">{{ __('Consignee') }}</p>
                            <p class="font-bold text-gray-800">{{ $shipment->consignee_name ?: '-' }}</p>
                            <p class="text-gray-600 text-xs whitespace-pre-line">{{ $shipment->consignee_address }}</p>
                            @if ($shipment->consignee_city_zip || $shipment->consignee_country)
                                <p class="text-gray-600 text-xs">{{ $shipment->consignee_city_zip }} {{ $shipment->consignee_country }}</p>
                            @endif
                            @if ($shipment->consignee_phone)
                                <p class="text-gray-600 text-xs">Phone: {{ $shipment->consignee_phone }}</p>
                            @endif
                            @if ($shipment->consignee_contact)
                                <p class="text-gray-600 text-xs">Contact: {{ $shipment->consignee_contact }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="border-t border-gray-100 pt-6">
                        <p class="text-xs uppercase font-bold text-gray-400 mb-3">{{ __('Commodities') }}</p>
                        @if (!empty($shipment->commodities))
                            <table class="w-full text-left text-xs border-collapse border border-gray-200">
                                <thead>
                                    <tr class="bg-gray-50 text-gray-600 uppercase text-[10px] font-bold">
                                        <th class="border border-gray-200 p-2.5">{{ __('Commodity') }}</th>
                                        <th class="border border-gray-200 p-2.5">{{ __('HS') }}</th>
                                        <th class="border border-gray-200 p-2.5">{{ __('Country') }}</th>
                                        <th class="border border-gray-200 p-2.5 text-center">{{ __('QTY') }}</th>
                                        <th class="border border-gray-200 p-2.5 text-center">{{ __('UOM') }}</th>
                                        <th class="border border-gray-200 p-2.5 text-right">{{ __('Price') }}</th>
                                        <th class="border border-gray-200 p-2.5 text-right">{{ __('Total') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="text-gray-700">
                                    @foreach ($shipment->commodities as $commodity)
                                        <tr>
                                            <td class="border border-gray-200 p-2.5 font-medium">{{ data_get($commodity, 'commodity_description') ?? data_get($commodity, 'description') ?? '-' }}</td>
                                            <td class="border border-gray-200 p-2.5">{{ data_get($commodity, 'hs_code') ?? '-' }}</td>
                                            <td class="border border-gray-200 p-2.5">{{ data_get($commodity, 'country_of_manufacture') ?? '-' }}</td>
                                            <td class="border border-gray-200 p-2.5 text-center">{{ data_get($commodity, 'quantity') ?? '-' }}</td>
                                            <td class="border border-gray-200 p-2.5 text-center">{{ data_get($commodity, 'uom') ?? '-' }}</td>
                                            <td class="border border-gray-200 p-2.5 text-right font-medium">{{ data_get($commodity, 'unit_price') ?? data_get($commodity, 'value') ?? '-' }}</td>
                                            <td class="border border-gray-200 p-2.5 text-right font-semibold">{{ data_get($commodity, 'line_total') ?? data_get($commodity, 'value') ?? '-' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <p class="text-xs text-gray-500 italic">{{ __('No commodities were saved.') }}</p>
                        @endif
                    </div>

                    @if($shipment->total_invoice_value || $shipment->signer_name)
                        <div class="border-t border-gray-100 pt-6 flex flex-wrap justify-between items-start text-sm">
                            <div class="space-y-1">
                                <p class="text-xs uppercase font-bold text-gray-400">{{ __('Certification & Signer') }}</p>
                                <p class="font-bold text-gray-800">{{ $shipment->signer_name ?: '-' }}</p>
                                <p class="text-gray-500 text-xs">Date: {{ $shipment->signature_date?->format('Y-m-d') ?: '-' }}</p>
                                @if($shipment->signature_data)
                                    <div class="mt-2 border border-gray-100 rounded-lg p-2 bg-gray-50 inline-block">
                                        <img src="{{ $shipment->signature_data }}" alt="Signature" class="h-12 border border-gray-200 rounded bg-white">
                                    </div>
                                @endif
                            </div>
                            <div class="w-64 bg-gray-50 border border-gray-200 rounded-lg p-4 space-y-2 mt-4 md:mt-0 text-xs">
                                <div class="flex justify-between">
                                    <span class="text-gray-500 font-medium">Subtotal</span>
                                    <span class="font-semibold text-gray-800">{{ $shipment->subtotal_amount ?: '-' }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-500 font-medium">Freight</span>
                                    <span class="font-semibold text-gray-800">{{ $shipment->freight_cost ?: '-' }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-500 font-medium">Insurance</span>
                                    <span class="font-semibold text-gray-800">{{ $shipment->insurance_cost ?: '-' }}</span>
                                </div>
                                <div class="flex justify-between pt-2 border-t border-gray-200 font-bold text-sm">
                                    <span>Total Value</span>
                                    <span class="text-blue-600">{{ $shipment->total_invoice_value ?: '-' }}</span>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            @endif

            <!-- Packages Section -->
            <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm space-y-4">
                <h2 class="text-lg font-bold text-gray-800 border-b border-gray-100 pb-3">{{ __('Warehouse Packages') }}</h2>
                @if ($shipment->packages->isNotEmpty())
                    <table class="w-full text-left text-xs border-collapse border border-gray-200">
                        <thead>
                            <tr class="bg-gray-50 text-gray-600 uppercase text-[10px] font-bold">
                                <th class="border border-gray-200 p-2.5 text-center">{{ __('Units') }}</th>
                                <th class="border border-gray-200 p-2.5 text-center">{{ __('L (cm)') }}</th>
                                <th class="border border-gray-200 p-2.5 text-center">{{ __('W (cm)') }}</th>
                                <th class="border border-gray-200 p-2.5 text-center">{{ __('H (cm)') }}</th>
                                <th class="border border-gray-200 p-2.5 text-center">{{ __('Weight (kg)') }}</th>
                                <th class="border border-gray-200 p-2.5">{{ __('Notes') }}</th>
                                <th class="border border-gray-200 p-2.5">{{ __('Photos') }}</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-700">
                            @foreach ($shipment->packages as $package)
                                <tr>
                                    <td class="border border-gray-200 p-2.5 text-center font-medium">{{ $package->units }}</td>
                                    <td class="border border-gray-200 p-2.5 text-center">{{ $package->length_cm }}</td>
                                    <td class="border border-gray-200 p-2.5 text-center">{{ $package->width_cm }}</td>
                                    <td class="border border-gray-200 p-2.5 text-center">{{ $package->height_cm }}</td>
                                    <td class="border border-gray-200 p-2.5 text-center font-semibold">{{ $package->weight_kg }}</td>
                                    <td class="border border-gray-200 p-2.5 text-gray-600">{{ $package->condition_notes ?? '-' }}</td>
                                    <td class="border border-gray-200 p-2.5">
                                        @php($photos = is_array($package->photos) ? $package->photos : [])
                                        @if (count($photos))
                                            <div class="flex items-center gap-1.5">
                                                @foreach (array_slice($photos, 0, 3) as $photo)
                                                    <a href="{{ asset('storage/' . $photo) }}" target="_blank">
                                                        <img src="{{ asset('storage/' . $photo) }}" alt="Package photo"
                                                            class="h-8 w-8 object-cover rounded border border-gray-200">
                                                    </a>
                                                @endforeach
                                                @if (count($photos) > 3)
                                                    <span class="text-gray-500 text-[10px] font-bold">+{{ count($photos) - 3 }}</span>
                                                @endif
                                            </div>
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-xs text-gray-500 italic py-2">{{ __('No package records associated with this shipment by warehouse staff yet.') }}</p>
                @endif
            </div>
        </div>
    </div>
@endsection
