<?php

namespace Tests\Feature;

use App\Models\Resep;
use App\Models\User;
use App\Services\JwtTokenService;
use Database\Seeders\RecipeCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RecipeFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_php_recipe_catalog_is_seeded_into_laravel_with_its_photos(): void
    {
        Storage::fake('public');
        $catalog = json_decode(
            file_get_contents(database_path('seeders/data/resep.json')),
            true,
            flags: JSON_THROW_ON_ERROR
        );

        $this->seed(RecipeCatalogSeeder::class);

        $this->assertSame(count($catalog['resep']), Resep::query()->count());

        $resep = Resep::query()->where('judul', 'Nasi Goreng Kampung')->firstOrFail();
        $this->assertSame('15 Menit', $resep->estimasi);
        $this->assertSame('1 piring', $resep->porsi);
        $this->assertStringContainsString('1 butir telur', $resep->bahan);
        Storage::disk('public')->assertExists($resep->image);

        $this->get('/resep')
            ->assertOk()
            ->assertSee('Masak apa hari ini?')
            ->assertSee('Nasi Goreng Kampung')
            ->assertSee('Sarapan');

        $this->get('/resep/nasi-goreng-kampung')
            ->assertOk()
            ->assertSee('Nasi Goreng Kampung')
            ->assertSee('Cara membuat')
            ->assertSee('Panaskan minyak');

        Resep::query()->where('judul', 'Nasi Goreng Kampung')->update([
            'slug' => null,
            'deskripsi' => null,
            'estimasi' => null,
            'tingkat' => null,
            'porsi' => null,
            'image' => null,
        ]);

        $this->seed(RecipeCatalogSeeder::class);
        $resep->refresh();
        $this->assertSame('nasi-goreng-kampung', $resep->slug);
        $this->assertSame('15 Menit', $resep->estimasi);
        Storage::disk('public')->assertExists($resep->image);
        $this->assertSame(count($catalog['resep']), Resep::query()->count());
    }

    public function test_recipe_upload_persists_an_image_path_and_unique_slug(): void
    {
        Storage::fake('public');
        $image = $this->fakePng('resep.png');
        $imagePath = $image->store('resep', 'public');

        $first = Resep::create([
            'judul' => 'Nasi Goreng',
            'kategori' => 'Makan Siang',
            'bahan' => 'Nasi, telur',
            'langkah' => 'Masak sampai matang.',
            'image' => $imagePath,
        ]);
        $second = Resep::create([
            'judul' => 'Nasi Goreng',
            'kategori' => 'Makan Malam',
            'bahan' => 'Nasi, sayur',
            'langkah' => 'Masak sampai matang.',
        ]);

        $this->assertSame('nasi-goreng', $first->slug);
        $this->assertSame('nasi-goreng-2', $second->slug);
        Storage::disk('public')->assertExists($first->image);

        $this->get('/resep/nasi-goreng')
            ->assertOk()
            ->assertSee('<title>Nasi Goreng | Resep Rumahan ResepKu</title>', false)
            ->assertSee('rel="canonical"', false)
            ->assertSee('alt="Foto Nasi Goreng"', false)
            ->assertSee('loading="eager"', false);
    }

    public function test_recipe_image_upload_is_validated_stored_and_cleaned_up_through_api(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $token = app(JwtTokenService::class)->issue($user);
        $payload = [
            'judul' => 'Orek Tempe',
            'kategori' => 'Makan Siang',
            'deskripsi' => 'Lauk rumahan manis gurih.',
            'estimasi' => '15 menit',
            'tingkat' => 'Mudah',
            'porsi' => '3 porsi',
            'bahan' => 'Tempe, kecap',
            'langkah' => 'Tumis hingga matang.',
        ];

        $created = $this->withToken($token)->post('/api/programs', $payload + [
            'image' => $this->fakePng('orek-tempe.png'),
        ], ['Accept' => 'application/json'])->assertCreated();

        $recipeId = $created->json('data.id');
        $oldPath = $created->json('data.image');
        $this->assertSame('15 menit', $created->json('data.estimasi'));
        $this->assertSame('3 porsi', $created->json('data.porsi'));
        Storage::disk('public')->assertExists($oldPath);

        $updated = $this->withToken($token)->post('/api/programs/'.$recipeId, array_merge($payload, [
            '_method' => 'PUT',
            'judul' => 'Orek Tempe Manis',
            'image' => $this->fakePng('orek-tempe-baru.png'),
        ]), ['Accept' => 'application/json'])->assertOk();

        $newPath = $updated->json('data.image');
        $this->assertNotSame($oldPath, $newPath);
        Storage::disk('public')->assertExists($newPath);
        Storage::disk('public')->assertMissing($oldPath);

        $this->withToken($token)->deleteJson('/api/programs/'.$recipeId)->assertOk();
        Storage::disk('public')->assertMissing($newPath);
    }

    public function test_recipe_api_rejects_missing_non_image_and_oversized_files(): void
    {
        $user = User::factory()->create();
        $token = app(JwtTokenService::class)->issue($user);
        $payload = [
            'judul' => 'Resep Uji',
            'kategori' => 'Camilan',
            'bahan' => 'Bahan uji',
            'langkah' => 'Langkah uji',
        ];

        $this->withToken($token)
            ->postJson('/api/programs', $payload)
            ->assertUnprocessable()
            ->assertJsonValidationErrors('image');

        $this->withToken($token)->post('/api/programs', $payload + [
            'image' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
        ], ['Accept' => 'application/json'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('image');

        $this->withToken($token)->post('/api/programs', $payload + [
            'image' => UploadedFile::fake()->createWithContent(
                'terlalu-besar.png',
                $this->pngContent().str_repeat('x', 2 * 1024 * 1024)
            ),
        ], ['Accept' => 'application/json'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('image');
    }

    public function test_web_recipe_form_saves_uploaded_image(): void
    {
        Storage::fake('public');

        $response = $this->post('/resep', [
            'judul' => 'Pisang Goreng',
            'kategori' => 'Camilan',
            'deskripsi' => 'Pisang goreng renyah untuk camilan.',
            'estimasi' => '15 menit',
            'tingkat' => 'Mudah',
            'porsi' => '3 porsi',
            'bahan' => 'Pisang dan tepung',
            'langkah' => 'Goreng hingga keemasan.',
            'image' => $this->fakePng('pisang.png'),
        ]);

        $response->assertRedirect(route('resep.index'));

        $resep = Resep::query()->where('judul', 'Pisang Goreng')->firstOrFail();
        $this->assertSame('pisang-goreng', $resep->slug);
        $this->assertSame('15 menit', $resep->estimasi);
        $this->assertSame('3 porsi', $resep->porsi);
        Storage::disk('public')->assertExists($resep->image);
    }

    public function test_cors_allows_the_configured_frontend_origin_and_sitemap_is_current(): void
    {
        $user = User::factory()->create();
        $token = app(JwtTokenService::class)->issue($user);
        Resep::create([
            'judul' => 'Sayur Sop',
            'kategori' => 'Makan Siang',
            'bahan' => 'Sayur dan air',
            'langkah' => 'Rebus sampai matang.',
        ]);

        $this->withToken($token)
            ->withHeader('Origin', 'http://localhost:3000')
            ->getJson('/api/programs')
            ->assertOk()
            ->assertHeader('Access-Control-Allow-Origin', 'http://localhost:3000');

        $this->withHeaders([
            'Origin' => 'http://localhost:3000',
            'Access-Control-Request-Method' => 'POST',
            'Access-Control-Request-Headers' => 'authorization,content-type',
        ])->options('/api/programs')
            ->assertNoContent()
            ->assertHeader('Access-Control-Allow-Origin', 'http://localhost:3000');

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('sayur-sop', false);

        $this->get('/robots.txt')
            ->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->assertSee('/sitemap.xml');
    }

    private function fakePng(string $name): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, $this->pngContent());
    }

    private function pngContent(): string
    {
        $content = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/lqAAAAAASUVORK5CYII=',
            true
        );

        if ($content === false) {
            throw new \RuntimeException('The test PNG fixture could not be decoded.');
        }

        return $content;
    }
}
