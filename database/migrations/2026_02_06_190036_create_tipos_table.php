
public function up(): void
{
    Schema::create('tipos', function (Blueprint $table) {
        $table->id();
        $table->string('nombre_tipo');
        $table->timestamps();
    });
}
