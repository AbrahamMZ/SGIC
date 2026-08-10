<?php

namespace Tests\Feature;

use App\Models\Parish;
use App\Models\Sacrament;
use App\Models\SacramentCertificate;
use App\Models\Student;
use App\Models\User;
use App\Services\GenerateSacramentCertificate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SacramentModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_confirmation_requires_first_communion(): void
    {
        $parish = Parish::factory()->create();
        $admin = User::factory()->admin()->create(['parish_id' => $parish->id]);
        $student = Student::factory()->create([
            'parish_id' => $parish->id,
            'date_of_birth' => now()->subYears(13)->toDateString(),
            'is_baptized' => true,
            'first_communion_date' => null,
        ]);

        $this->actingAs($admin)->from(route('sacraments.create'))->post(route('sacraments.store'), [
            'student_id' => $student->id,
            'parish_id' => $parish->id,
            'sacrament_type' => 'confirmacion',
            'sacrament_date' => now()->toDateString(),
            'is_verified' => true,
            'generate_certificate' => false,
        ])->assertRedirect();

        $this->assertDatabaseMissing('sacraments', [
            'student_id' => $student->id,
            'sacrament_type' => 'confirmacion',
        ]);
    }

    public function test_min_age_for_primera_comunion_is_nine(): void
    {
        $parish = Parish::factory()->create();
        $admin = User::factory()->admin()->create(['parish_id' => $parish->id]);
        $student = Student::factory()->create([
            'parish_id' => $parish->id,
            'date_of_birth' => now()->subYears(8)->toDateString(),
            'is_baptized' => true,
        ]);

        Sacrament::factory()->create([
            'student_id' => $student->id,
            'parish_id' => $parish->id,
            'sacrament_type' => 'bautismo',
            'sacrament_date' => now()->subYears(7)->toDateString(),
        ]);

        $this->actingAs($admin)->from(route('sacraments.create'))->post(route('sacraments.store'), [
            'student_id' => $student->id,
            'parish_id' => $parish->id,
            'sacrament_type' => 'primera_comunion',
            'sacrament_date' => now()->toDateString(),
            'generate_certificate' => false,
        ])->assertRedirect();

        $this->assertDatabaseMissing('sacraments', [
            'student_id' => $student->id,
            'sacrament_type' => 'primera_comunion',
        ]);
    }

    public function test_can_register_primera_comunion_and_generate_pdf(): void
    {
        Storage::fake('local');

        $parish = Parish::factory()->create();
        $admin = User::factory()->admin()->create(['parish_id' => $parish->id]);
        $student = Student::factory()->create([
            'parish_id' => $parish->id,
            'date_of_birth' => now()->subYears(10)->toDateString(),
            'is_baptized' => true,
        ]);

        Sacrament::factory()->create([
            'student_id' => $student->id,
            'parish_id' => $parish->id,
            'sacrament_type' => 'bautismo',
            'sacrament_date' => now()->subYears(9)->toDateString(),
        ]);

        $response = $this->actingAs($admin)->post(route('sacraments.store'), [
            'student_id' => $student->id,
            'parish_id' => $parish->id,
            'sacrament_type' => 'primera_comunion',
            'sacrament_date' => now()->toDateString(),
            'church_name' => 'Parroquia Test',
            'minister_name' => 'Juan Pérez',
            'is_verified' => true,
            'generate_certificate' => true,
        ]);

        $response->assertRedirect();
        $sacrament = Sacrament::query()
            ->where('student_id', $student->id)
            ->where('sacrament_type', 'primera_comunion')
            ->first();
        $this->assertNotNull($sacrament);

        $certificate = SacramentCertificate::query()->where('sacrament_id', $sacrament->id)->first();
        $this->assertNotNull($certificate);
        $this->assertNotEmpty($certificate->pdf_path);
        Storage::disk('local')->assertExists($certificate->pdf_path);
        $this->assertGreaterThan(0, strlen(Storage::disk('local')->get($certificate->pdf_path)));
    }

    public function test_public_certificate_verification_works_without_auth(): void
    {
        Storage::fake('local');

        $parish = Parish::factory()->create();
        $admin = User::factory()->admin()->create(['parish_id' => $parish->id]);
        $student = Student::factory()->create([
            'parish_id' => $parish->id,
            'date_of_birth' => now()->subYears(10)->toDateString(),
            'is_baptized' => true,
        ]);
        $sacrament = Sacrament::factory()->create([
            'student_id' => $student->id,
            'parish_id' => $parish->id,
            'sacrament_type' => 'primera_comunion',
            'sacrament_date' => now()->toDateString(),
        ]);

        $certificate = app(GenerateSacramentCertificate::class)->handle($sacrament, $admin);

        $this->get(route('certificates.verify', [
            'folio' => $certificate->certificate_folio,
            'code' => $certificate->verification_code,
        ]))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Sacraments/Verify')
                ->where('is_valid', true)
                ->where('certificate.certificate_folio', $certificate->certificate_folio));
    }

    public function test_sacrament_destroy_is_forbidden(): void
    {
        $parish = Parish::factory()->create();
        $admin = User::factory()->admin()->create(['parish_id' => $parish->id]);
        $student = Student::factory()->create(['parish_id' => $parish->id]);
        $sacrament = Sacrament::factory()->create([
            'student_id' => $student->id,
            'parish_id' => $parish->id,
            'sacrament_type' => 'bautismo',
        ]);

        $this->actingAs($admin)
            ->delete(route('sacraments.destroy', $sacrament))
            ->assertRedirect();

        $this->assertDatabaseHas('sacraments', ['id' => $sacrament->id]);
    }
}
