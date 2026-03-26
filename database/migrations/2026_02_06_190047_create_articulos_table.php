public function up(): void
{
    Schema::create('articulos', function (Blueprint $table) {
        $table->id();
        $table->string('nombre');
        $table->text('descripcion')->nullable();
        $table->decimal('precio', 10, 2);
        $table->integer('stock')->default(0);
        $table->string('estado')->default('activo');

        $table->foreignId('tipo_id')
              ->constrained('tipos')
              ->onDelete('cascade');

        $table->timestamps();
    });
}
