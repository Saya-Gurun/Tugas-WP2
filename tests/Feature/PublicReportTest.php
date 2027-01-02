<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Report;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_public_user_can_submit_a_lost_item_report(): void
    {
        Storage::fake('public');
        $category = Category::create([
            'name' => 'Elektronik',
            'slug' => 'elektronik',
            'description' => 'Perangkat elektronik.',
        ]);

        $response = $this->post(route('public.report.store'), [
            'type' => 'lost',
            'item_name' => 'Laptop Hitam',
            'category_id' => $category->id,
            'color' => 'Hitam',
            'description' => 'Laptop tertinggal setelah kuliah.',
            'special_marks' => 'Stiker berwarna biru.',
            'location' => 'Perpustakaan',
            'incident_date' => now()->subDay()->toDateString(),
            'reporter_name' => 'Mahasiswa',
            'reporter_whatsapp' => '081234567890',
            'reporter_email' => 'mahasiswa@example.com',
            'photo' => UploadedFile::fake()->image('laptop.jpg'),
        ]);

        $response->assertRedirect(route('public.report.form'));
        $response->assertSessionHas('created_report_number');
        $this->assertDatabaseHas('laporan_barang', [
            'nama_barang' => 'Laptop Hitam',
            'jenis' => 'hilang',
            'status' => 'Pending',
        ]);
        Storage::disk('public')->assertExists('reports/'.basename($this->getReportPhotoPath()));
    }

    private function getReportPhotoPath(): string
    {
        return Report::query()->firstOrFail()->photo_path;
    }
}
