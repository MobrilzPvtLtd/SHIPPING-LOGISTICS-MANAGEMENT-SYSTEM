@extends('core::layouts.app')

@section('content')
    <div class="max-w-5xl mx-auto py-10 px-4 font-sans text-gray-900" x-data="{ showCommercialInvoice: {{ old('create_commercial_invoice') === '1' ? 'true' : 'false' }}, forwardOption: '{{ old('document_forwarding_option', 'broker') }}' }">
        <div class="flex items-center justify-between mb-6 print:hidden">
            <h1 class="text-2xl font-black uppercase tracking-tight text-gray-800">{{ __('Create Shipment') }}</h1>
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

        <form method="POST" action="{{ route('shipments.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Shipment Info Card -->
            <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm space-y-6 print:hidden">
                <h2 class="text-lg font-bold text-gray-800 border-b border-gray-100 pb-3">{{ __('Shipment Information') }}</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- what_shipping -->
                    <div class="col-span-2">
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1">What are you shipping? <span class="text-red-500">*</span></label>
                        <input type="text" name="what_shipping" value="{{ old('what_shipping') }}" required 
                            class="w-full border border-gray-300 rounded-lg p-2.5 focus:border-blue-500 focus:ring-blue-500 text-sm" placeholder="e.g. Clothes, electronics, shoes...">
                    </div>

                    <!-- expected_arrival_date -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1">When do you expect this shipment to arrive in our warehouse? <span class="text-red-500">*</span></label>
                        <input type="date" name="expected_arrival_date" value="{{ old('expected_arrival_date') }}" required 
                            class="w-full border border-gray-300 rounded-lg p-2.5 focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>

                    <!-- number_of_boxes -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1">How many boxes? <span class="text-red-500">*</span></label>
                        <input type="number" name="number_of_boxes" min="1" value="{{ old('number_of_boxes', 1) }}" required 
                            class="w-full border border-gray-300 rounded-lg p-2.5 focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>

                    <!-- number_of_suppliers -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1">How many suppliers? <span class="text-red-500">*</span></label>
                        <input type="number" name="number_of_suppliers" min="1" value="{{ old('number_of_suppliers', 1) }}" required 
                            class="w-full border border-gray-300 rounded-lg p-2.5 focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>

                    <!-- forwarding option -->
                    <div class="col-span-2">
                        <span class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-2">Should we forward your documents? <span class="text-red-500">*</span></span>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <label class="relative flex flex-col p-4 border rounded-lg cursor-pointer hover:bg-gray-50 focus:outline-none" :class="forwardOption === 'broker' ? 'border-blue-600 bg-blue-50/30' : 'border-gray-200'">
                                <div class="flex items-center">
                                    <input type="radio" name="document_forwarding_option" value="broker" x-model="forwardOption" class="h-4 w-4 text-blue-600 border-gray-300 focus:ring-blue-500">
                                    <span class="ml-3 font-semibold text-gray-900 text-xs uppercase">Option 1: Broker</span>
                                </div>
                                <p class="mt-2 text-[10px] text-gray-500 leading-tight">Forward all documents to your customs broker.</p>
                            </label>
                            
                            <label class="relative flex flex-col p-4 border rounded-lg cursor-pointer hover:bg-gray-50 focus:outline-none" :class="forwardOption === 'email' ? 'border-blue-600 bg-blue-50/30' : 'border-gray-200'">
                                <div class="flex items-center">
                                    <input type="radio" name="document_forwarding_option" value="email" x-model="forwardOption" class="h-4 w-4 text-blue-600 border-gray-300 focus:ring-blue-500">
                                    <span class="ml-3 font-semibold text-gray-900 text-xs uppercase">Option 2: Email to you</span>
                                </div>
                                <p class="mt-2 text-[10px] text-gray-500 leading-tight">We will email the documents directly to you.</p>
                            </label>
                            
                            <label class="relative flex flex-col p-4 border rounded-lg cursor-pointer hover:bg-gray-50 focus:outline-none" :class="forwardOption === 'clearance' ? 'border-blue-600 bg-blue-50/30' : 'border-gray-200'">
                                <div class="flex items-center">
                                    <input type="radio" name="document_forwarding_option" value="clearance" x-model="forwardOption" class="h-4 w-4 text-blue-600 border-gray-300 focus:ring-blue-500">
                                    <span class="ml-3 font-semibold text-gray-900 text-xs uppercase">Option 3: Clear for you</span>
                                </div>
                                <p class="mt-2 text-[10px] text-gray-500 leading-tight">We clear the shipment for you. (some fees may apply)</p>
                            </label>
                        </div>
                    </div>

                    <!-- Invoice Upload -->
                    <div class="col-span-2">
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1">Upload Invoices <span class="text-[10px] text-gray-500 lowercase">(PDF, JPEG, JPG, PNG)</span></label>
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg bg-gray-50">
                            <div class="space-y-1 text-center">
                                <svg class="mx-auto h-10 w-10 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <div class="flex text-sm text-gray-600 justify-center">
                                    <label for="invoice_files" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none">
                                        <span>Upload files</span>
                                        <input id="invoice_files" name="invoice_files[]" type="file" multiple accept="image/*,application/pdf" class="sr-only">
                                    </label>
                                    <p class="pl-1">or drag and drop</p>
                                </div>
                                <p class="text-xs text-gray-400">Take a picture, screenshot, or upload PDF/images</p>
                                <div id="invoice_file_preview" class="mt-2 text-xs text-gray-500 flex flex-wrap gap-2 justify-center"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Tracking Numbers -->
                    <div class="col-span-2" x-data="{ trackingNumbers: {{ json_encode(old('tracking_numbers', [''])) }} }">
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1">Tracking Numbers <span class="text-[10px] text-gray-400 lowercase">(can be uploaded later but you must upload them eventually)</span></label>
                        <div class="space-y-2">
                            <template x-for="(num, index) in trackingNumbers" :key="index">
                                <div class="flex items-center gap-2">
                                    <input type="text" name="tracking_numbers[]" x-model="trackingNumbers[index]" 
                                        class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:border-blue-500 focus:ring-blue-500" placeholder="e.g. 1Z999AA10123456784">
                                    <button type="button" @click="if(trackingNumbers.length > 1) trackingNumbers.splice(index, 1)" class="p-2 text-red-600 hover:bg-red-50 rounded-lg" :disabled="trackingNumbers.length <= 1">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                    </button>
                                </div>
                            </template>
                            <button type="button" @click="trackingNumbers.push('')" class="inline-flex items-center text-xs text-blue-600 font-semibold hover:underline">
                                + Add Another Tracking Number
                            </button>
                        </div>
                    </div>

                    <!-- Commercial Invoice Switcher -->
                    <div class="col-span-2 border-t border-gray-100 pt-6">
                        <div class="flex flex-col items-center justify-center bg-gray-50 p-6 border border-dashed border-gray-300 rounded-xl">
                            <p class="text-xs text-gray-500 mb-3 text-center">
                                {{ __('If original invoice is missing or items are personal, you must create a commercial invoice for customs.') }}
                            </p>
                            <button type="button" @click="showCommercialInvoice = !showCommercialInvoice" 
                                class="px-5 py-2.5 text-xs font-black uppercase tracking-wider rounded-lg border shadow-sm transition-all duration-200"
                                :class="showCommercialInvoice ? 'bg-red-600 text-white border-red-600 hover:bg-red-700' : 'bg-black text-white border-black hover:bg-gray-900'">
                                <span x-text="showCommercialInvoice ? 'Remove Commercial Invoice' : 'Create Commercial Invoice'"></span>
                            </button>
                            <input type="hidden" name="create_commercial_invoice" :value="showCommercialInvoice ? '1' : '0'">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Commercial Invoice Form (Toggled) -->
            <div x-show="showCommercialInvoice" x-transition class="bg-white border-[1.5px] border-black text-[11px] leading-tight shadow-sm" style="display: none;">
                <div class="bg-[#f1eeea] p-2 border-b border-black text-center font-bold text-lg uppercase tracking-widest">
                    {{ __('Commercial Invoice') }}
                </div>

                <div class="grid grid-cols-2 border-b border-black">
                    <div class="p-2 border-r border-black h-14">
                        <label class="block text-[10px] font-semibold text-gray-600 uppercase">{{ __('Date') }}</label>
                        <input type="date" name="invoice_date"
                            value="{{ old('invoice_date', date('Y-m-d')) }}"
                            class="w-full border-none p-0 focus:ring-0 text-sm bg-transparent" />
                    </div>
                    <div class="p-2 h-14">
                        <label class="block text-[10px] font-semibold text-gray-600 uppercase">{{ __('Invoice No.') }}</label>
                        <input type="text" name="invoice_number"
                            value="{{ old('invoice_number') }}"
                            placeholder="Enter number..."
                            class="w-full border-none p-0 focus:ring-0 text-sm bg-transparent" />
                    </div>
                </div>

                <div class="grid grid-cols-2 border-b border-black">
                    <div class="p-3 border-r border-black space-y-2">
                        <div><label class="block text-gray-500 uppercase text-[9px]">{{ __('Exporter') }}</label><input
                                name="exporter_name" value="{{ old('exporter_name') }}"
                                class="w-full border-none p-0 focus:ring-0 font-bold bg-transparent" /></div>
                        <div><label class="block text-gray-500 uppercase text-[9px]">{{ __('Address') }}</label>
                            <textarea name="exporter_address" rows="2" class="w-full border-none p-0 focus:ring-0 resize-none bg-transparent">{{ old('exporter_address') }}</textarea>
                        </div>
                        <div><label class="block text-gray-500 uppercase text-[9px]">{{ __('City/State/Zip') }}</label><input
                                name="exporter_city_zip" value="{{ old('exporter_city_zip') }}"
                                class="w-full border-none p-0 focus:ring-0 bg-transparent" /></div>
                        <div><label class="block text-gray-500 uppercase text-[9px]">{{ __('Country') }}</label><input
                                name="exporter_country" value="{{ old('exporter_country') }}"
                                class="w-full border-none p-0 focus:ring-0 bg-transparent" /></div>
                        <div><label class="block text-gray-500 uppercase text-[9px]">{{ __('Phone/Fax') }}</label><input
                                name="exporter_phone" value="{{ old('exporter_phone') }}"
                                class="w-full border-none p-0 focus:ring-0 bg-transparent" /></div>
                        <div><label class="block text-gray-500 uppercase text-[9px]">{{ __('Contact Person') }}</label><input
                                name="contact_person" value="{{ old('contact_person') }}"
                                class="w-full border-none p-0 focus:ring-0 bg-transparent" /></div>
                    </div>
                    <div class="p-3 space-y-2">
                        <div><label class="block text-gray-500 uppercase text-[9px]">{{ __('Consignee') }}</label><input
                                name="consignee_name" value="{{ old('consignee_name') }}"
                                class="w-full border-none p-0 focus:ring-0 font-bold bg-transparent" /></div>
                        <div><label class="block text-gray-500 uppercase text-[9px]">{{ __('Address') }}</label>
                            <textarea name="consignee_address" rows="2" class="w-full border-none p-0 focus:ring-0 resize-none bg-transparent">{{ old('consignee_address') }}</textarea>
                        </div>
                        <div><label class="block text-gray-500 uppercase text-[9px]">{{ __('City/State/Zip') }}</label><input
                                name="consignee_city_zip" value="{{ old('consignee_city_zip') }}"
                                class="w-full border-none p-0 focus:ring-0 bg-transparent" /></div>
                        <div><label class="block text-gray-500 uppercase text-[9px]">{{ __('Country') }}</label><input
                                name="consignee_country" value="{{ old('consignee_country') }}"
                                class="w-full border-none p-0 focus:ring-0 bg-transparent" /></div>
                        <div><label class="block text-gray-500 uppercase text-[9px]">{{ __('Phone/Fax') }}</label><input
                                name="consignee_phone" value="{{ old('consignee_phone') }}"
                                class="w-full border-none p-0 focus:ring-0 bg-transparent" /></div>
                        <div><label class="block text-gray-500 uppercase text-[9px]">{{ __('Contact Person') }}</label><input
                                name="consignee_contact" value="{{ old('consignee_contact') }}"
                                class="w-full border-none p-0 focus:ring-0 bg-transparent" /></div>
                    </div>
                </div>

                <div class="grid grid-cols-12 border-b border-black h-36">
                    <div class="col-span-8 grid grid-cols-4 grid-rows-2 border-r border-black h-full">
                        <div class="border-r border-b border-black p-1"><label
                                class="block text-[8px] font-bold uppercase">{{ __('Tax ID No (EIN)') }}</label><input
                                name="reference_tax_id" value="{{ old('reference_tax_id') }}"
                                class="w-full border-none p-0 focus:ring-0 bg-transparent" /></div>
                        <div class="border-r border-b border-black p-1"><label
                                class="block text-[8px] font-bold uppercase">{{ __('Total Gross Weight') }}</label><input
                                name="total_gross_weight" value="{{ old('total_gross_weight') }}"
                                class="w-full border-none p-0 focus:ring-0 bg-transparent" /></div>
                        <div class="border-r border-b border-black p-1"><label
                                class="block text-[8px] font-bold uppercase">{{ __('Transportation') }}</label><input
                                name="transportation" value="{{ old('transportation') }}"
                                class="w-full border-none p-0 focus:ring-0 bg-transparent" /></div>
                        <div class="border-b border-black p-1"><label
                                class="block text-[8px] font-bold uppercase">{{ __('Consignee Tax ID No (EIN)') }}</label><input
                                name="consignee_tax_id" value="{{ old('consignee_tax_id') }}"
                                class="w-full border-none p-0 focus:ring-0 bg-transparent" /></div>

                        <div class="border-r border-black p-1"><label
                                class="block text-[8px] font-bold uppercase">{{ __('Other') }}</label><input
                                name="other_info" value="{{ old('other_info') }}"
                                class="w-full border-none p-0 focus:ring-0 bg-transparent" /></div>
                        <div class="border-r border-black p-1"><label
                                class="block text-[8px] font-bold uppercase">{{ __('Total # of Pieces') }}</label><input
                                name="total_pieces" value="{{ old('total_pieces') }}"
                                class="w-full border-none p-0 focus:ring-0 bg-transparent" /></div>
                        <div class="border-r border-black p-1"><label
                                class="block text-[8px] font-bold uppercase">{{ __('AWB/BL#') }}</label><input
                                name="awb_bl_number" value="{{ old('awb_bl_number') }}"
                                class="w-full border-none p-0 focus:ring-0 bg-transparent" /></div>
                        <div class="p-1"><label
                                class="block text-[8px] font-bold uppercase">{{ __('Currency') }}</label><input name="currency"
                                value="{{ old('currency', 'USD') }}" class="w-full border-none p-0 focus:ring-0 bg-transparent" /></div>
                    </div>
                    <div class="col-span-4 p-2 h-full">
                        <label class="block text-[9px] font-bold uppercase mb-1">{{ __('Terms of Sale') }}</label>
                        <textarea name="terms_of_sale" class="w-full border-none p-0 focus:ring-0 resize-none h-24 bg-transparent">{{ old('terms_of_sale') }}</textarea>
                    </div>
                </div>

                <div class="flex items-center justify-between mt-4 mb-2 p-2 print:hidden">
                    <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-700">{{ __('Commodities') }}</h2>
                    <button type="button" onclick="addCommodityRow()"
                        class="px-3 py-1 bg-blue-600 text-white rounded text-xs">{{ __('Add Item') }}</button>
                </div>

                <div id="commodity-rows" class="space-y-2">
                    <div class="commodity-row grid grid-cols-12 border-b border-black divide-x divide-black bg-white min-h-[300px]">
                        <div class="col-span-3 flex flex-col h-full">
                            <div class="bg-[#f1eeea] p-2 border-b border-black text-[9px] font-bold uppercase text-gray-700 h-10 flex items-center justify-center text-center">
                                {{ __('Commodity Description') }}
                            </div>
                            <div class="p-2 grow flex">
                                <textarea name="commodity_description[]"
                                    class="w-full h-full border-none p-0 focus:ring-0 resize-none text-[11px] leading-tight bg-transparent">{{ old('commodity_description.0') }}</textarea>
                            </div>
                        </div>

                        <div class="col-span-1 flex flex-col h-full">
                            <div class="bg-[#f1eeea] p-2 border-b border-black text-[9px] font-bold uppercase text-gray-700 h-10 flex items-center justify-center text-center">
                                {{ __('HS') }}
                            </div>
                            <div class="p-2 grow flex items-start">
                                <input name="hs_code[]" value="{{ old('hs_code.0') }}"
                                    class="w-full border-none p-0 focus:ring-0 text-center text-[11px] bg-transparent" />
                            </div>
                        </div>

                        <div class="col-span-2 flex flex-col h-full">
                            <div class="bg-[#f1eeea] p-2 border-b border-black text-[8px] font-bold uppercase text-gray-700 h-10 flex items-center justify-center text-center leading-none">
                                {{ __('Country of Manufacture') }}
                            </div>
                            <div class="p-2 grow flex items-start">
                                <input name="country_of_manufacture[]" value="{{ old('country_of_manufacture.0') }}"
                                    class="w-full border-none p-0 focus:ring-0 text-center text-[11px] bg-transparent" />
                            </div>
                        </div>

                        <div class="col-span-1 flex flex-col h-full">
                            <div class="bg-[#f1eeea] p-2 border-b border-black text-[9px] font-bold uppercase text-gray-700 h-10 flex items-center justify-center text-center">
                                {{ __('QTY') }}
                            </div>
                            <div class="p-2 grow flex items-start">
                                <input name="quantity[]" value="{{ old('quantity.0') }}"
                                    class="w-full border-none p-0 focus:ring-0 text-center text-[11px] bg-transparent" />
                            </div>
                        </div>

                        <div class="col-span-1 flex flex-col h-full">
                            <div class="bg-[#f1eeea] p-2 border-b border-black text-[9px] font-bold uppercase text-gray-700 h-10 flex items-center justify-center text-center">
                                {{ __('UOM') }}
                            </div>
                            <div class="p-2 grow flex items-start">
                                <input name="uom[]" value="{{ old('uom.0') }}"
                                    class="w-full border-none p-0 focus:ring-0 text-center text-[11px] bg-transparent" />
                            </div>
                        </div>

                        <div class="col-span-2 flex flex-col h-full">
                            <div class="bg-[#f1eeea] p-2 border-b border-black text-[9px] font-bold uppercase text-gray-700 h-10 flex items-center justify-center text-center">
                                {{ __('Unit Price') }}
                            </div>
                            <div class="p-2 grow flex items-start">
                                <input name="unit_price[]" value="{{ old('unit_price.0') }}"
                                    class="w-full border-none p-0 focus:ring-0 text-right px-2 text-[11px] bg-transparent" />
                            </div>
                        </div>

                        <div class="col-span-2 flex flex-col h-full">
                            <div class="bg-[#f1eeea] p-2 border-b border-black text-[9px] font-bold uppercase text-gray-700 h-10 flex items-center justify-center text-center">
                                {{ __('Total Amount') }}
                            </div>
                            <div class="p-2 grow flex items-start">
                                <input name="line_total[]" value="{{ old('line_total.0') }}"
                                    class="w-full border-none p-0 focus:ring-0 text-right px-2 text-[11px] font-bold bg-transparent" />
                            </div>
                        </div>

                        <div class="col-span-12 p-2 text-right print:hidden">
                            <button type="button" class="remove-commodity-row px-2 py-1 bg-red-600 text-white text-xs rounded disabled:opacity-40"
                                onclick="removeCommodityRow(this)">{{ __('Remove') }}</button>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-12 h-44 mt-4 border-t border-black">
                    <div class="col-span-7 p-4 text-[9px] italic border-r border-black leading-tight text-gray-700 bg-transparent">
                        {{ __('These commodities, technologies, or software were exported from the United States in accordance with export administration regulations. Diversions contrary to United States law prohibited. We certify that this commercial invoice is true and correct.') }}
                    </div>
                    <div class="col-span-5 flex flex-col border-l border-black">
                        <div class="grid grid-cols-3 border-b border-black h-1/4">
                            <div class="col-span-2 bg-[#f1eeea] border-r border-black p-2 font-bold uppercase flex items-center">
                                {{ __('Subtotal') }}</div>
                            <div class="p-2 flex items-center"><input name="subtotal_amount"
                                    value="{{ old('subtotal_amount') }}"
                                    class="w-full border-none p-0 focus:ring-0 text-right bg-transparent" /></div>
                        </div>
                        <div class="grid grid-cols-3 border-b border-black h-1/4">
                            <div class="col-span-2 border-r border-black p-2 font-bold uppercase flex items-center">
                                {{ __('Freight Cost') }}</div>
                            <div class="p-2 flex items-center"><input name="freight_cost"
                                    value="{{ old('freight_cost') }}"
                                    class="w-full border-none p-0 focus:ring-0 text-right bg-transparent" /></div>
                        </div>
                        <div class="grid grid-cols-3 border-b border-black h-1/4">
                            <div class="col-span-2 bg-[#f1eeea] border-r border-black p-2 font-bold uppercase flex items-center">
                                {{ __('Insurance Cost') }}</div>
                            <div class="p-2 flex items-center"><input name="insurance_cost"
                                    value="{{ old('insurance_cost') }}"
                                    class="w-full border-none p-0 focus:ring-0 text-right bg-transparent" /></div>
                        </div>
                        <div class="grid grid-cols-3 h-1/4 bg-[#f1eeea]">
                            <div class="col-span-2 border-r border-black p-2 font-black uppercase text-[12px] flex items-center">
                                {{ __('Total Invoice Value') }}</div>
                            <div class="p-2 flex items-center"><input name="total_invoice_value"
                                    value="{{ old('total_invoice_value') }}"
                                    class="w-full border-none p-0 focus:ring-0 text-right font-black text-sm bg-transparent" /></div>
                        </div>
                    </div>
                </div>

                <div class="border-t border-black p-3">
                    <p class="mb-4 text-[10px] font-medium">
                        {{ __('I/we hereby certify that the information on this invoice is true and correct and that the contents of this shipment are as stated above.') }}
                    </p>

                    <div class="grid grid-cols-3 border border-black h-44">
                        <div class="border-r border-black p-2">
                            <label class="block text-[8px] font-bold uppercase text-gray-500 mb-1">{{ __('Name') }}</label>
                            <input name="signer_name" value="{{ old('signer_name') }}" class="w-full border-none p-0 focus:ring-0 text-[11px] font-bold bg-transparent" />
                        </div>
                        <div class="border-r border-black p-2 flex flex-col">
                            <label class="block text-[8px] font-bold uppercase text-gray-500 mb-1">{{ __('Signature') }}</label>
                            <canvas id="signatureCanvas" width="400" height="120" class="border border-gray-300 rounded-lg bg-white w-full"></canvas>
                            <div class="mt-2 flex gap-2">
                                <button type="button" id="clearSignature" class="px-3 py-1 bg-gray-200 rounded text-xs">{{ __('Clear') }}</button>
                                <button type="button" id="saveSignature" class="px-3 py-1 bg-blue-600 text-white rounded text-xs">{{ __('Save') }}</button>
                            </div>
                            <input type="hidden" name="signature_data" id="signature_data" value="{{ old('signature_data') }}">
                            <div id="signature_preview" class="mt-2"></div>
                        </div>
                        <div class="p-2">
                            <label class="block text-[8px] font-bold uppercase text-gray-500 mb-1">{{ __('Date') }}</label>
                            <input type="date" name="signature_date" value="{{ old('signature_date') }}" class="w-full border-none p-0 focus:ring-0 text-[11px] bg-transparent" />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end pt-4 print:hidden">
                <button type="submit" class="bg-blue-600 text-white px-8 py-3 rounded-lg font-bold uppercase text-xs tracking-widest hover:bg-blue-700 shadow-sm transition-colors">
                    {{ __('Create Shipment') }}
                </button>
            </div>
        </form>
    </div>

    <style>
        input,
        textarea {
            background: transparent !important;
        }

        input:focus,
        textarea:focus {
            outline: none !important;
            box-shadow: none !important;
        }

        @media print {
            .print\:hidden {
                display: none;
            }
        }
    </style>

    <template id="commodity-row-template">
        <div class="commodity-row grid grid-cols-12 border-b border-black divide-x divide-black bg-white min-h-[300px]">
            <div class="col-span-3 flex flex-col h-full">
                <div class="bg-[#f1eeea] p-2 border-b border-black text-[9px] font-bold uppercase text-gray-700 h-10 flex items-center justify-center text-center">
                    {{ __('Commodity Description') }}
                </div>
                <div class="p-2 grow flex">
                    <textarea name="commodity_description[]" class="w-full h-full border-none p-0 focus:ring-0 resize-none text-[11px] leading-tight bg-transparent"></textarea>
                </div>
            </div>
            <div class="col-span-1 flex flex-col h-full">
                <div class="bg-[#f1eeea] p-2 border-b border-black text-[9px] font-bold uppercase text-gray-700 h-10 flex items-center justify-center text-center">
                    {{ __('HS') }}
                </div>
                <div class="p-2 grow flex items-start">
                    <input name="hs_code[]" class="w-full border-none p-0 focus:ring-0 text-center text-[11px] bg-transparent" />
                </div>
            </div>
            <div class="col-span-2 flex flex-col h-full">
                <div class="bg-[#f1eeea] p-2 border-b border-black text-[8px] font-bold uppercase text-gray-700 h-10 flex items-center justify-center text-center leading-none">
                    {{ __('Country of Manufacture') }}
                </div>
                <div class="p-2 grow flex items-start">
                    <input name="country_of_manufacture[]" class="w-full border-none p-0 focus:ring-0 text-center text-[11px] bg-transparent" />
                </div>
            </div>
            <div class="col-span-1 flex flex-col h-full">
                <div class="bg-[#f1eeea] p-2 border-b border-black text-[9px] font-bold uppercase text-gray-700 h-10 flex items-center justify-center text-center">
                    {{ __('QTY') }}
                </div>
                <div class="p-2 grow flex items-start">
                    <input name="quantity[]" class="w-full border-none p-0 focus:ring-0 text-center text-[11px] bg-transparent" />
                </div>
            </div>
            <div class="col-span-1 flex flex-col h-full">
                <div class="bg-[#f1eeea] p-2 border-b border-black text-[9px] font-bold uppercase text-gray-700 h-10 flex items-center justify-center text-center">
                    {{ __('UOM') }}
                </div>
                <div class="p-2 grow flex items-start">
                    <input name="uom[]" class="w-full border-none p-0 focus:ring-0 text-center text-[11px] bg-transparent" />
                </div>
            </div>
            <div class="col-span-2 flex flex-col h-full">
                <div class="bg-[#f1eeea] p-2 border-b border-black text-[9px] font-bold uppercase text-gray-700 h-10 flex items-center justify-center text-center">
                    {{ __('Unit Price') }}
                </div>
                <div class="p-2 grow flex items-start">
                    <input name="unit_price[]" class="w-full border-none p-0 focus:ring-0 text-right px-2 text-[11px] bg-transparent" />
                </div>
            </div>
            <div class="col-span-2 flex flex-col h-full">
                <div class="bg-[#f1eeea] p-2 border-b border-black text-[9px] font-bold uppercase text-gray-700 h-10 flex items-center justify-center text-center">
                    {{ __('Total Amount') }}
                </div>
                <div class="p-2 grow flex items-start">
                    <input name="line_total[]" class="w-full border-none p-0 focus:ring-0 text-right px-2 text-[11px] font-bold bg-transparent" />
                </div>
            </div>
            <div class="col-span-12 p-2 text-right print:hidden">
                <button type="button" class="remove-commodity-row px-2 py-1 bg-red-600 text-white text-xs rounded"
                    onclick="removeCommodityRow(this)">{{ __('Remove') }}</button>
            </div>
        </div>
    </template>

    <script>
        // Preview selected files
        document.getElementById('invoice_files').addEventListener('change', function(e) {
            const preview = document.getElementById('invoice_file_preview');
            preview.innerHTML = '';
            for (let i = 0; i < e.target.files.length; i++) {
                const file = e.target.files[i];
                const span = document.createElement('span');
                span.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 border border-blue-200';
                span.innerText = file.name;
                preview.appendChild(span);
            }
        });

        function addCommodityRow() {
            const template = document.getElementById('commodity-row-template');
            const row = template.content.cloneNode(true);
            document.getElementById('commodity-rows').appendChild(row);
            updateCommodityButtons();
        }

        function removeCommodityRow(button) {
            const rows = document.querySelectorAll('#commodity-rows .commodity-row');
            if (rows.length <= 1) {
                return;
            }
            button.closest('.commodity-row').remove();
            updateCommodityButtons();
        }

        function updateCommodityButtons() {
            const rows = document.querySelectorAll('#commodity-rows .commodity-row');
            rows.forEach(row => {
                const removeBtn = row.querySelector('.remove-commodity-row');
                if (removeBtn) {
                    removeBtn.disabled = rows.length <= 1;
                }
            });
        }

        document.addEventListener('DOMContentLoaded', updateCommodityButtons);

        document.addEventListener('DOMContentLoaded', function () {
            const canvas = document.getElementById('signatureCanvas');
            if (!canvas) return;

            const ctx = canvas.getContext('2d');
            ctx.lineWidth = 2;
            ctx.lineCap = 'round';
            ctx.strokeStyle = '#000';
            ctx.fillStyle = '#fff';
            ctx.fillRect(0, 0, canvas.width, canvas.height);

            let drawing = false;
            let lastX = 0;
            let lastY = 0;
            let hasDrawn = false;

            function getPosition(event) {
                const rect = canvas.getBoundingClientRect();
                const x = event.touches ? event.touches[0].clientX - rect.left : event.clientX - rect.left;
                const y = event.touches ? event.touches[0].clientY - rect.top : event.clientY - rect.top;
                return { x, y };
            }

            function startDraw(event) {
                event.preventDefault();
                drawing = true;
                const pos = getPosition(event);
                lastX = pos.x;
                lastY = pos.y;
            }

            function draw(event) {
                if (!drawing) return;
                event.preventDefault();
                const pos = getPosition(event);
                ctx.beginPath();
                ctx.moveTo(lastX, lastY);
                ctx.lineTo(pos.x, pos.y);
                ctx.stroke();
                lastX = pos.x;
                lastY = pos.y;
                hasDrawn = true;
            }

            function stopDraw() {
                drawing = false;
            }

            canvas.addEventListener('mousedown', startDraw);
            canvas.addEventListener('touchstart', startDraw, { passive: false });
            canvas.addEventListener('mousemove', draw);
            canvas.addEventListener('touchmove', draw, { passive: false });
            canvas.addEventListener('mouseup', stopDraw);
            canvas.addEventListener('mouseleave', stopDraw);
            canvas.addEventListener('touchend', stopDraw);
            canvas.addEventListener('touchcancel', stopDraw);

            const signatureInput = document.getElementById('signature_data');
            const signaturePreview = document.getElementById('signature_preview');
            const form = canvas.closest('form');

            function renderPreview(dataUrl) {
                signaturePreview.innerHTML = dataUrl ? '<img src="' + dataUrl + '" class="h-20 border border-gray-300 rounded" />' : '';
            }

            function clearCanvas() {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                ctx.fillStyle = '#fff';
                ctx.fillRect(0, 0, canvas.width, canvas.height);
            }

            document.getElementById('clearSignature').addEventListener('click', function () {
                clearCanvas();
                signatureInput.value = '';
                hasDrawn = false;
                renderPreview('');
            });

            document.getElementById('saveSignature').addEventListener('click', function () {
                const dataUrl = canvas.toDataURL('image/png');
                signatureInput.value = dataUrl;
                renderPreview(dataUrl);
                hasDrawn = false;
            });

            if (signatureInput.value) {
                renderPreview(signatureInput.value);
            }

            if (form) {
                form.addEventListener('submit', function () {
                    if (hasDrawn && !signatureInput.value) {
                        signatureInput.value = canvas.toDataURL('image/png');
                        renderPreview(signatureInput.value);
                    }
                });
            }
        });
    </script>
@endsection
