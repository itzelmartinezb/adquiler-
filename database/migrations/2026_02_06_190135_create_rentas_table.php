
public function up(): void
{
    Schema::create('rentas', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

        $table->date('fecha_renta');
        $table->date('fecha_entrega');
        $table->decimal('total', 10, 2)->default(0);
        $table->string('estado')->default('pendiente');
        $table->string('direccion_evento');

        $table->timestamps();
    });
}

