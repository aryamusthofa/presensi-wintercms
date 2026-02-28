<?php

use Winter\Storm\Database\Updates\Migration;

return new class extends Migration
{
    public function up()
    {
        // Kolom timestamps sudah ada, jadi tidak lakukan apa-apa
    }

    public function down()
    {
        // Tidak perlu rollback
    }
};