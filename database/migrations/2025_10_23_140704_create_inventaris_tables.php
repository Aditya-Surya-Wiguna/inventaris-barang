<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /**
         * ============================================
         * 1️⃣ USERS (Akun admin tunggal)
         * ============================================
         */
        Schema::create('users', function (Blueprint $table) {
            $table->id('id_user');
            $table->string('username', 50)->unique();
            $table->string('password');
            $table->rememberToken()->nullable();
            $table->timestamps();
        });

        /**
         * ============================================
         * 2️⃣ BARANG (Data aset utama)
         * ============================================
         */
        Schema::create('barang', function (Blueprint $table) {
            $table->id('id_barang');
            $table->string('kode_barang', 50)->unique()->index();
            $table->string('barcode_path')->nullable();
            $table->string('nama_barang', 100);
            $table->string('kategori', 50)->nullable();
            $table->string('merek', 100)->nullable();
            $table->unsignedInteger('jumlah')->default(1);

            // Kondisi barang dengan tambahan 'Perbaikan'
            $table->enum('kondisi', ['Baik', 'Rusak', 'Perbaikan', 'Hilang'])->default('Baik');

            $table->string('lokasi', 100)->nullable();
            $table->date('tanggal_masuk')->nullable();
            $table->string('foto', 150)->nullable();
            $table->text('keterangan')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });

        /**
         * ============================================
         * 3️⃣ PEMINJAMAN (Riwayat penggunaan barang)
         * ============================================
         */
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->id('id_peminjaman');
            $table->foreignId('id_barang')
                ->constrained('barang', 'id_barang')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->string('nama_peminjam', 100);
            $table->string('kontak_peminjam', 50)->nullable();
            $table->date('tanggal_pinjam');
            $table->date('tanggal_kembali')->nullable();
            $table->enum('status', ['Dipinjam', 'Dikembalikan'])->default('Dipinjam');
            $table->text('catatan')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });

        /**
         * ============================================
         * 4️⃣ PEMELIHARAAN (Riwayat perawatan/perbaikan)
         * ============================================
         */
        Schema::create('pemeliharaan', function (Blueprint $table) {
            $table->id('id_pemeliharaan');
            $table->foreignId('id_barang')
                ->constrained('barang', 'id_barang')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            // Detail kerusakan dan status
            $table->date('tanggal')->useCurrent();
            $table->enum('status_perbaikan', ['Rusak', 'Perbaikan', 'Selesai'])->default('Rusak');
            $table->text('keterangan')->nullable();

            // Informasi tambahan perbaikan
            $table->date('tanggal_selesai')->nullable();
            $table->decimal('biaya_perbaikan', 12, 2)->nullable()->default(0);

            $table->timestamps();
            $table->softDeletes();
        });

        /**
         * ============================================
         * 5️⃣ LAPORAN (Rekapitulasi otomatis tiap periode)
         * ============================================
         */
        Schema::create('laporan', function (Blueprint $table) {
            $table->id('id_laporan');
            $table->string('periode', 30);
            $table->unsignedInteger('total_barang')->default(0);
            $table->unsignedInteger('barang_rusak')->default(0);
            $table->unsignedInteger('barang_dipinjam')->default(0);
            $table->unsignedInteger('barang_tersedia')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan');
        Schema::dropIfExists('pemeliharaan');
        Schema::dropIfExists('peminjaman');
        Schema::dropIfExists('barang');
        Schema::dropIfExists('users');
    }
};
