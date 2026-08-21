<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            if (! Schema::hasColumn('shipments', 'what_shipping')) {
                $table->text('what_shipping')->nullable()->after('user_id');
            }
            if (! Schema::hasColumn('shipments', 'expected_arrival_date')) {
                $table->date('expected_arrival_date')->nullable()->after('what_shipping');
            }
            if (! Schema::hasColumn('shipments', 'number_of_boxes')) {
                $table->integer('number_of_boxes')->nullable()->after('expected_arrival_date');
            }
            if (! Schema::hasColumn('shipments', 'number_of_suppliers')) {
                $table->integer('number_of_suppliers')->nullable()->after('number_of_boxes');
            }
            if (! Schema::hasColumn('shipments', 'document_forwarding_option')) {
                $table->string('document_forwarding_option')->nullable()->after('number_of_suppliers');
            }
            if (! Schema::hasColumn('shipments', 'invoice_files')) {
                $table->json('invoice_files')->nullable()->after('invoice_file_path');
            }
            if (! Schema::hasColumn('shipments', 'tracking_numbers')) {
                $table->json('tracking_numbers')->nullable()->after('invoice_files');
            }
        });

        // Modify invoice_date to be nullable
        Schema::table('shipments', function (Blueprint $table) {
            $table->date('invoice_date')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->date('invoice_date')->nullable(false)->change();

            $columns = [
                'what_shipping',
                'expected_arrival_date',
                'number_of_boxes',
                'number_of_suppliers',
                'document_forwarding_option',
                'invoice_files',
                'tracking_numbers'
            ];
            $table->dropColumn($columns);
        });
    }
};
