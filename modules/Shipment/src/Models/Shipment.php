<?php

namespace Modules\Shipment\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Package\Models\Package;

class Shipment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'invoice_date',
        'invoice_number',
        'invoice_file_path',
        'bill_of_lading_file_path',
        'bill_of_lading_data',
        'excise_tax_data',
        'exporter_name',
        'exporter_address',
        'exporter_city_zip',
        'exporter_country',
        'exporter_phone',
        'contact_person',
        'consignee_name',
        'consignee_address',
        'consignee_city_zip',
        'consignee_country',
        'consignee_phone',
        'consignee_contact',
        'reference_tax_id',
        'total_gross_weight',
        'transportation',
        'consignee_tax_id',
        'other_info',
        'total_pieces',
        'awb_bl_number',
        'currency',
        'terms_of_sale',
        'commodities',
        'subtotal_amount',
        'freight_cost',
        'insurance_cost',
        'total_invoice_value',
        'signer_name',
        'signature_data',
        'signature_date',
        'what_shipping',
        'expected_arrival_date',
        'number_of_boxes',
        'number_of_suppliers',
        'document_forwarding_option',
        'invoice_files',
        'tracking_numbers',
    ];

    protected $casts = [
        'invoice_date' => 'date',
        'signature_date' => 'date',
        'commodities' => 'array',
        'bill_of_lading_data' => 'array',
        'excise_tax_data' => 'array',
        'expected_arrival_date' => 'date',
        'invoice_files' => 'array',
        'tracking_numbers' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(\Modules\User\Models\User::class);
    }

    public function packages()
    {
        return $this->hasMany(Package::class);
    }
}
