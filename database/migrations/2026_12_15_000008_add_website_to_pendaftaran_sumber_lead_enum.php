<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement(
            "ALTER TABLE pendaftaran MODIFY sumber_lead ENUM('Marketing','Walk-in/CS','Agen','Cabang','Website') NOT NULL DEFAULT 'Walk-in/CS'"
        );
    }

    public function down(): void
    {
        $hasWebsiteRows = DB::table('pendaftaran')->where('sumber_lead', 'Website')->exists();

        if (! $hasWebsiteRows) {
            DB::statement(
                "ALTER TABLE pendaftaran MODIFY sumber_lead ENUM('Marketing','Walk-in/CS','Agen','Cabang') NOT NULL DEFAULT 'Walk-in/CS'"
            );
        }
    }
};
