<?php

namespace Tests\Feature;

use App\Enums\TrangThaiLopHoc;
use App\Http\Controllers\ParentClassController;
use App\Models\TaiKhoan;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ClassSoftDeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_parent_class_relation_can_query_only_trashed_classes(): void
    {
        Schema::create('lop_hoc', function (Blueprint $table) {
            $table->id('ma_lop_hoc');
            $table->unsignedBigInteger('ma_phu_huynh');
            $table->softDeletes();
        });

        DB::table('lop_hoc')->insert([
            ['ma_lop_hoc' => 1, 'ma_phu_huynh' => 7, 'deleted_at' => now()],
            ['ma_lop_hoc' => 2, 'ma_phu_huynh' => 7, 'deleted_at' => null],
            ['ma_lop_hoc' => 3, 'ma_phu_huynh' => 8, 'deleted_at' => now()],
        ]);

        $parent = new TaiKhoan;
        $parent->mataikhoan = 7;

        $trashedClasses = $parent->lopHocsPhuHuynh()->onlyTrashed()->get();

        $this->assertCount(1, $trashedClasses);
        $this->assertSame(1, $trashedClasses->first()->ma_lop_hoc);
    }

    public function test_cancelling_a_class_moves_it_to_the_trash(): void
    {
        Schema::create('lop_hoc', function (Blueprint $table) {
            $table->id('ma_lop_hoc');
            $table->unsignedBigInteger('ma_phu_huynh');
            $table->unsignedBigInteger('ma_gia_su_duoc_giao')->nullable();
            $table->string('trang_thai');
            $table->softDeletes();
        });

        DB::table('lop_hoc')->insert([
            'ma_lop_hoc' => 1,
            'ma_phu_huynh' => 7,
            'trang_thai' => TrangThaiLopHoc::ChoDuyet->value,
        ]);

        $parent = new TaiKhoan;
        $parent->mataikhoan = 7;
        Auth::setUser($parent);

        (new ParentClassController)->cancel(1);

        $this->assertSame(
            TrangThaiLopHoc::DaHuy->value,
            DB::table('lop_hoc')->where('ma_lop_hoc', 1)->value('trang_thai')
        );
        $this->assertNotNull(DB::table('lop_hoc')->where('ma_lop_hoc', 1)->value('deleted_at'));
        $this->assertCount(1, $parent->lopHocsPhuHuynh()->onlyTrashed()->get());
    }

    public function test_migration_moves_previously_cancelled_classes_to_the_trash(): void
    {
        Schema::create('lop_hoc', function (Blueprint $table) {
            $table->id('ma_lop_hoc');
            $table->string('trang_thai');
            $table->softDeletes();
        });

        DB::table('lop_hoc')->insert([
            ['ma_lop_hoc' => 1, 'trang_thai' => TrangThaiLopHoc::DaHuy->value, 'deleted_at' => null],
            ['ma_lop_hoc' => 2, 'trang_thai' => TrangThaiLopHoc::ChoDuyet->value, 'deleted_at' => null],
        ]);

        $migration = require database_path('migrations/2026_12_09_120002_move_cancelled_classes_to_trash.php');
        $migration->up();

        $this->assertNotNull(DB::table('lop_hoc')->where('ma_lop_hoc', 1)->value('deleted_at'));
        $this->assertNull(DB::table('lop_hoc')->where('ma_lop_hoc', 2)->value('deleted_at'));
    }
}
