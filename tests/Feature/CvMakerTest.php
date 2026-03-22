<?php

namespace Tests\Feature;

use App\Models\Cv;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CvMakerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->withoutMiddleware(ValidateCsrfToken::class);
    }

    public function test_home_redirects_to_cv_index(): void
    {
        $this->get('/')->assertRedirect(route('cvs.index'));
    }

    public function test_can_create_and_list_cv(): void
    {
        $this->get(route('cvs.index'))->assertOk()->assertSee('Your CVs');

        $payload = [
            'title' => 'Test CV',
            'template' => 'classic_pro',
            'full_name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'phone' => '555-0100',
            'address' => 'Berlin',
            'summary' => 'Engineer.',
            'linkedin' => 'https://linkedin.com/in/jane',
            'github' => 'https://github.com/jane',
            'website' => 'https://jane.example',
            'experience' => [
                [
                    'title' => 'Dev',
                    'company' => 'Acme',
                    'period' => '2020 – Present',
                    'description' => 'Built things.',
                    'links' => [
                        ['label' => 'Site', 'url' => 'https://acme.test'],
                    ],
                ],
            ],
            'education' => [
                [
                    'degree' => 'BSc CS',
                    'school' => 'State U',
                    'year' => '2018',
                    'description' => 'Honors',
                    'links' => [],
                ],
            ],
            'projects' => [
                [
                    'title' => 'Side project',
                    'description' => 'Cool app',
                    'url' => 'https://project.test',
                    'links' => [],
                ],
            ],
            'others' => [
                [
                    'title' => 'Certs',
                    'body' => 'AWS',
                    'links' => [],
                ],
            ],
            'skills' => ['PHP', 'Laravel'],
        ];

        $this->post(route('cvs.store'), $payload)->assertRedirect(route('cvs.index'));

        $this->get(route('cvs.index'))->assertOk()->assertSee('Test CV')->assertSee('Jane Doe');
    }

    public function test_can_edit_and_delete_cv(): void
    {
        $cv = Cv::query()->create([
            'title' => 'Old',
            'template' => 'classic_pro',
            'full_name' => 'Name',
            'skills' => [],
        ]);

        $this->put(route('cvs.update', $cv), [
            'title' => 'Updated',
            'template' => 'modern_clean',
            'full_name' => 'Name',
        ])->assertRedirect(route('cvs.index'));

        $this->get(route('cvs.index'))->assertSee('Updated');

        $this->delete(route('cvs.destroy', $cv))->assertRedirect(route('cvs.index'));

        $this->get(route('cvs.index'))->assertDontSee('Updated');
    }

    public function test_pdf_download_works(): void
    {
        $cv = Cv::query()->create([
            'title' => 'PDF Test',
            'template' => 'classic_pro',
            'full_name' => 'PDF User',
            'email' => 'p@example.com',
            'summary' => 'Hello',
            'skills' => ['A', 'B'],
        ]);

        $response = $this->get(route('cvs.pdf', $cv));

        $response->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $response->headers->get('content-type'));
    }

    public function test_pdf_modern_template_download_works(): void
    {
        $cv = Cv::query()->create([
            'title' => 'Modern PDF',
            'template' => 'modern_clean',
            'full_name' => 'Modern User',
            'skills' => [],
        ]);

        $response = $this->get(route('cvs.pdf', $cv));

        $response->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $response->headers->get('content-type'));
    }
}
