use Winter\Storm\Database\Schema\Blueprint;
use Winter\Storm\Database\Updates\Migration;
use Winter\Storm\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('presensi_presensi', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->increments('id');
            $table->unsignedInteger('pegawai_id');
            $table->enum('tipe', ['masuk', 'pulang']);
            $table->dateTime('waktu');
            $table->timestamps();

            $table->foreign('pegawai_id')->references('id')->on('presensi_pegawai')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('presensi_presensi');
    }
};