<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\CompanyProfile;
use App\Models\Product;
use App\Models\Project;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_testimonials_require_rating_and_wait_for_admin_publication(): void
    {
        $legacy = Testimonial::create([
            'name' => 'Pelanggan lama',
            'message' => 'Pesan lama tanpa rating.',
            'is_published' => true,
        ]);

        $this->get('/testimoni')->assertOk()->assertSee('Tulis testimoni')
            ->assertSee('type="radio" name="rating" value="1"', false)
            ->assertSee('type="radio" name="rating" value="5"', false)
            ->assertDontSee('<select id="rating"', false);
        $this->get('/')->assertSee($legacy->message)->assertDontSee('testimonial-stars');

        $submission = ['name' => 'Pelanggan baru', 'message' => 'Perlengkapan datang tepat waktu.'];
        $this->post('/testimoni', $submission)->assertSessionHasErrors('rating');
        $this->post('/testimoni', $submission + ['rating' => 6])->assertSessionHasErrors('rating');
        $this->assertDatabaseCount('testimonials', 1);

        $this->post('/testimoni', $submission + ['rating' => 4, 'is_published' => true])
            ->assertRedirect('/testimoni')
            ->assertSessionHas('testimonial_submitted', 'Terima kasih. Testimoni Anda sudah dikirim.');
        $testimonial = Testimonial::where('name', $submission['name'])->firstOrFail();
        $this->assertSame(4, $testimonial->rating);
        $this->assertFalse($testimonial->is_published);
        $this->get('/')->assertDontSee($testimonial->message);
        $this->get('/testimoni')->assertDontSee($testimonial->message);

        $this->actingAs(User::factory()->create());
        $this->get('/admin/testimonials')->assertSee($testimonial->name)->assertSee('Rating 4/5');
        $this->get("/admin/testimonials/{$testimonial->id}/edit")->assertSee('Rating (1–5)');
        $this->put("/admin/testimonials/{$testimonial->id}", $submission + ['rating' => 0, 'is_published' => true])
            ->assertSessionHasErrors('rating');
        $this->put("/admin/testimonials/{$testimonial->id}", $submission + ['rating' => 3, 'is_published' => true])
            ->assertSessionHasNoErrors();
        $this->get('/')->assertSee($testimonial->message)->assertSee('Rating 3 dari 5 bintang')
            ->assertSee('★★★')->assertSee('☆☆');
        $this->get('/testimoni')->assertSee($testimonial->message)->assertSee('Rating 3 dari 5 bintang');

        $this->put("/admin/testimonials/{$testimonial->id}", $submission + ['rating' => 3, 'is_published' => false])
            ->assertSessionHasNoErrors();
        $this->get('/testimoni')->assertDontSee($testimonial->message)->assertSee($legacy->message);
    }

    public function test_home_limits_the_slider_and_project_grid_to_published_photos(): void
    {
        CompanyProfile::create([
            'name' => 'tendainaja',
            'introduction' => 'Penyewaan perlengkapan acara.',
            'description' => 'Perlengkapan satuan dan paket.',
            'service_area' => 'Kota Tangerang',
            'whatsapp' => '6281234567890',
            'email' => 'preview@example.test',
            'hero_image' => 'company/hero.jpg',
        ]);

        foreach (range(1, 6) as $number) {
            Project::create([
                'name' => "Dokumentasi uji $number",
                'description' => 'Penataan perlengkapan.',
                'image_path' => "projects/{$number}.jpg",
                'is_published' => $number !== 6,
            ]);
        }

        $this->get('/')->assertOk()
            ->assertSeeInOrder(['storage/company/hero.jpg', 'storage/projects/5.jpg', 'storage/projects/4.jpg', 'storage/projects/3.jpg', 'storage/projects/2.jpg'])
            ->assertSee('Foto berikutnya')
            ->assertSee('Dokumentasi uji 2')
            ->assertDontSee('storage/projects/1.jpg')
            ->assertDontSee('storage/projects/6.jpg');
    }

    public function test_guests_cannot_access_admin_pages_or_mutate_content(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->patch('/admin/profil-kontak')->assertRedirect('/login');

        foreach (['categories', 'products', 'projects', 'testimonials'] as $module) {
            $this->get("/admin/$module")->assertRedirect('/login');
            $this->post("/admin/$module")->assertRedirect('/login');
            $this->put("/admin/$module/1")->assertRedirect('/login');
            $this->delete("/admin/$module/1")->assertRedirect('/login');
        }
    }

    public function test_catalog_follows_admin_edits_and_protects_package_items(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());

        $this->post('/admin/categories', ['name' => 'Pendingin', 'sort_order' => 3])->assertSessionHasNoErrors();
        $category = Category::where('name', 'Pendingin')->firstOrFail();
        $this->put("/admin/categories/{$category->id}", ['name' => 'Kipas dan AC', 'sort_order' => 2])
            ->assertSessionHasNoErrors();
        $category->refresh();
        $categoryUrl = '/perlengkapan?kategori=' . $category->slug;
        $this->get('/admin/products/create')->assertOk()->assertSee('Sembunyikan dari katalog');

        $data = [
            'type' => 'item', 'category_id' => $category->id, 'name' => 'Kipas Blower',
            'description' => 'Kipas area acara.', 'daily_price' => 300000, 'minimum_quantity' => 2,
            'sort_order' => 0, 'hide_from_catalog' => 1,
        ];
        $this->post('/admin/products', array_replace($data, [
            'description' => '', 'daily_price' => '1.5', 'minimum_quantity' => 0,
        ]))->assertSessionHasErrors(['description', 'daily_price', 'minimum_quantity', 'image']);
        $this->post('/admin/products', $data + ['image' => $this->photo('kipas.png')])
            ->assertSessionHasNoErrors();
        $item = Product::where('name', 'Kipas Blower')->firstOrFail();
        Storage::disk('public')->assertExists($item->image_path);
        $detail = '/perlengkapan/' . $item->slug;
        $this->get($detail)->assertNotFound();
        $this->get('/perlengkapan')->assertDontSee('Kipas dan AC');
        $this->delete("/admin/categories/{$category->id}")->assertSessionHasErrors('category');
        $this->get("/admin/products/{$item->id}/edit")->assertOk()->assertSee('Kipas Blower');
        $this->put("/admin/products/{$item->id}", array_replace($data, [
            'daily_price' => 350000, 'hide_from_catalog' => 0,
        ]))->assertSessionHasNoErrors();
        $this->get($categoryUrl)->assertOk()->assertSee('Rp350.000 / unit / hari')->assertSee('Minimum 2 unit');
        $this->get('/')->assertSee('Kipas dan AC')->assertSee($categoryUrl);

        $this->get('/admin/products/create?type=package')->assertOk()->assertSee('Isi paket');
        $packageData = [
            'type' => 'package', 'name' => 'Paket Resepsi', 'description' => 'Paket perlengkapan.',
            'daily_price' => 900000, 'sort_order' => 0, 'hide_from_catalog' => 0,
            'quantities' => [$item->id => 3], 'minimum_quantity' => 99,
        ];
        $this->post('/admin/products', array_replace($packageData, [
            'quantities' => [$item->id => 0], 'image' => $this->photo('paket.png'),
        ]))->assertSessionHasErrors('quantities.' . $item->id);
        $this->post('/admin/products', $packageData + ['image' => $this->photo('paket.png')])
            ->assertSessionHasNoErrors();
        $package = Product::where('type', 'package')->firstOrFail();
        $this->assertSame('Paket Event', $package->category->name);
        $this->get('/perlengkapan?kategori=' . $package->category->slug)->assertOk()
            ->assertSee('Rp900.000 / paket / hari')->assertSee('Minimum 1 paket')->assertSee('3 Kipas Blower');
        $packageUrl = '/perlengkapan/' . $package->slug;
        $this->get($packageUrl)->assertOk()->assertSee('Rp900.000 / paket / hari')
            ->assertSee('Minimum 1 paket')->assertSee('Kipas Blower · 3 unit');

        $this->put("/admin/products/{$item->id}", $data)->assertSessionHasNoErrors();
        $this->get($detail)->assertNotFound();
        $this->get($categoryUrl)->assertNotFound();
        $this->get('/')->assertDontSee($categoryUrl)->assertSee('Paket Event');
        $this->get($packageUrl)->assertOk()->assertSee('Rp900.000 / paket / hari')->assertSee('Kipas Blower · 3 unit');
        $this->delete("/admin/products/{$item->id}")->assertSessionHasErrors('confirmed');
        $this->delete("/admin/products/{$item->id}", ['confirmed' => '1'])->assertSessionHasErrors('product');

        $this->post('/admin/products', array_replace($data, [
            'name' => 'AC', 'image' => $this->photo('ac.png'),
        ]))->assertSessionHasNoErrors();
        $replacement = Product::where('name', 'AC')->firstOrFail();
        $this->put("/admin/products/{$package->id}", array_replace($packageData, [
            'quantities' => [$replacement->id => 2],
        ]))->assertSessionHasNoErrors();
        $this->delete("/admin/products/{$item->id}", ['confirmed' => '1'])->assertSessionHasNoErrors();
        $this->assertModelMissing($item);
        $this->get($packageUrl)->assertSee('AC · 2 unit')->assertDontSee('Kipas Blower');

        $this->post('/admin/categories', ['name' => 'Peralatan', 'sort_order' => 1])->assertSessionHasNoErrors();
        $newCategory = Category::where('name', 'Peralatan')->firstOrFail();
        $this->put("/admin/products/{$replacement->id}", array_replace($data, [
            'category_id' => $newCategory->id, 'name' => 'AC',
        ]))->assertSessionHasNoErrors();
        $this->delete("/admin/categories/{$category->id}")->assertSessionHasNoErrors();
        $this->assertModelMissing($category);
        $this->get('/admin/products')->assertOk()->assertSee('Peralatan');
    }

    public function test_profile_contact_and_published_content_reach_the_public_site(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());
        $this->get('/dashboard')->assertSee('Kelola Dokumentasi Proyek')->assertSee('Kelola Testimoni');

        $profile = [
            'name' => 'tendainaja', 'introduction' => 'Penyewaan perlengkapan acara.',
            'description' => 'Pemasangan tenda dan perlengkapan.', 'service_area' => 'Kota Tangerang',
            'whatsapp' => '6281234567890', 'email' => 'tendainaja-uji@gmail.com',
            'hero_image' => $this->photo('hero.png'),
        ];
        $this->patch('/admin/profil-kontak', $profile)->assertSessionHasNoErrors();
        $this->get('/')->assertSee('Penyewaan perlengkapan acara.')->assertSee('storage/company/');
        $this->get('/tentang-kami')->assertSee('Pemasangan tenda dan perlengkapan.');
        $this->get('/kontak')->assertSee('https://wa.me/6281234567890')->assertSee('tendainaja-uji@gmail.com')
            ->assertSee('https://maps.google.com/maps?q=Kota%20Tangerang&output=embed')
            ->assertSee('Buka di Google Maps')->assertDontSee('<dt', false);

        $category = Category::create(['name' => 'Tenda', 'slug' => 'tenda']);
        $this->post('/admin/products', [
            'type' => 'item', 'category_id' => $category->id, 'name' => 'Tenda Uji',
            'description' => 'Tenda untuk acara.', 'daily_price' => 200000, 'minimum_quantity' => 1,
            'sort_order' => 0, 'hide_from_catalog' => 0, 'image' => $this->photo('tenda.png'),
        ])->assertSessionHasNoErrors();
        $item = Product::where('name', 'Tenda Uji')->firstOrFail();
        $detail = '/perlengkapan/' . $item->slug;
        $this->get($detail)->assertSee('https://wa.me/6281234567890')
            ->assertSee(rawurlencode('Tanggal acara: '), false)->assertSee(rawurlencode('Jumlah unit: '), false)
            ->assertSee(rawurlencode('Tenda Uji'), false);
        unset($profile['hero_image']);
        $this->patch('/admin/profil-kontak', array_replace($profile, ['whatsapp' => '6289876543210']))
            ->assertSessionHasNoErrors();
        $this->get($detail)->assertSee('https://wa.me/6289876543210')->assertDontSee('https://wa.me/6281234567890');

        $project = ['name' => 'Panggung Uji', 'description' => 'Pemasangan panggung.', 'is_published' => 0];
        $this->get('/admin/projects/create')->assertOk();
        $this->post('/admin/projects', $project)->assertSessionHasErrors('image');
        $this->post('/admin/projects', $project + ['image' => $this->photo('panggung.png')])
            ->assertSessionHasNoErrors();
        $projectId = Project::firstOrFail()->id;
        $this->get('/dokumentasi')->assertDontSee('Panggung Uji');
        $this->get("/admin/projects/$projectId/edit")->assertOk()->assertSee('Panggung Uji');
        $this->put("/admin/projects/$projectId", array_replace($project, ['is_published' => 1]))->assertSessionHasNoErrors();
        $this->get('/dokumentasi')->assertSee('Pemasangan panggung.')->assertSee('storage/projects/');
        $this->get('/')->assertSee('Panggung Uji');
        $this->put("/admin/projects/$projectId", $project)->assertSessionHasNoErrors();
        $this->get('/')->assertDontSee('Panggung Uji');
        $this->delete("/admin/projects/$projectId", ['confirmed' => '1'])->assertSessionHasNoErrors();
        $this->assertDatabaseMissing('projects', ['id' => $projectId]);

        $testimonial = ['name' => 'Pelanggan Uji', 'message' => '<b>Tepat waktu.</b>', 'is_published' => 0];
        $this->post('/admin/testimonials', $testimonial)->assertSessionHasNoErrors();
        $testimonialId = Testimonial::firstOrFail()->id;
        $this->get('/testimoni')->assertSee('Belum ada testimoni yang dipublikasikan.');
        $this->get("/admin/testimonials/$testimonialId/edit")->assertOk()->assertSee('Pelanggan Uji');
        $this->put("/admin/testimonials/$testimonialId", array_replace($testimonial, ['is_published' => 1]))
            ->assertSessionHasNoErrors();
        $this->get('/testimoni')->assertSee($testimonial['message'])->assertDontSee($testimonial['message'], false);
        $this->get('/')->assertSee('Pelanggan Uji');
        $this->put("/admin/testimonials/$testimonialId", $testimonial)->assertSessionHasNoErrors();
        $this->get('/testimoni')->assertDontSee('Pelanggan Uji');
        $this->delete("/admin/testimonials/$testimonialId", ['confirmed' => '1'])->assertSessionHasNoErrors();
        $this->assertDatabaseMissing('testimonials', ['id' => $testimonialId]);
    }
    private function photo(string $name): UploadedFile
    {
        return new UploadedFile(public_path('images/image1.png'), $name, 'image/png', UPLOAD_ERR_OK, true);
    }
}
