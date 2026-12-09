<?php

namespace Tests\Feature;

use App\Models\MonHoc;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SubjectSoftDeleteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('mon_hoc', function (Blueprint $table) {
            $table->id('ma_mon_hoc');
            $table->string('ten_mon_hoc')->unique();
            $table->text('mo_ta')->nullable();
            $table->softDeletes();
        });
    }

    public function test_soft_deleted_subject_can_be_restored(): void
    {
        $monHoc = MonHoc::create(['ten_mon_hoc' => 'Toán']);
        $monHoc->delete();

        $this->assertSoftDeleted('mon_hoc', ['ma_mon_hoc' => $monHoc->ma_mon_hoc]);
        $this->assertNull(MonHoc::find($monHoc->ma_mon_hoc));

        $monHoc->restore();

        $this->assertDatabaseHas('mon_hoc', [
            'ma_mon_hoc' => $monHoc->ma_mon_hoc,
            'deleted_at' => null,
        ]);
        $this->assertNotNull(MonHoc::find($monHoc->ma_mon_hoc));
    }

    public function test_force_delete_removes_a_soft_deleted_subject(): void
    {
        $monHoc = MonHoc::create(['ten_mon_hoc' => 'Vật lý']);
        $monHoc->delete();
        $monHoc->forceDelete();

        $this->assertDatabaseMissing('mon_hoc', ['ma_mon_hoc' => $monHoc->ma_mon_hoc]);
    }
}
