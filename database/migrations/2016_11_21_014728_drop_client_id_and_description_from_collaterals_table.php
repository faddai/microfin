<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DropClientIdAndDescriptionFromCollateralsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (DB::getDriverName() === 'sqlite') {
            // SQLite has no DROP FOREIGN KEY, and its native DROP COLUMN
            // refuses a column named in a foreign key definition, so
            // rebuild the table without client_id and description.
            // (Table at this point: id, label, description, client_id,
            // created_at, updated_at, FK fk_collaterals_client_id.)
            DB::statement('CREATE TABLE collaterals_new (id INTEGER PRIMARY KEY AUTOINCREMENT, label VARCHAR(255) NULL, created_at DATETIME NULL, updated_at DATETIME NULL)');
            DB::statement('INSERT INTO collaterals_new (id, label, created_at, updated_at) SELECT id, label, created_at, updated_at FROM collaterals');
            DB::statement('DROP TABLE collaterals');
            DB::statement('ALTER TABLE collaterals_new RENAME TO collaterals');

            return;
        }

        Schema::table('collaterals', function (Blueprint $table) {
            $table->dropForeign('fk_collaterals_client_id');
            $table->dropColumn(['client_id', 'description']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('collaterals', function (Blueprint $table) {
            $table->unsignedInteger('client_id')->nullable();
            $table->string('description')->nullable();

            $table->foreign('client_id', 'fk_collaterals_client_id')->references('id')->on('clients')
                ->onUpdate('cascade')->onDelete('set null');
        });
    }
}
