<?php

namespace App\Http\Controllers;

use App\Http\Requests\CvRequest;
use App\Models\Cv;
use App\Support\CvTemplate;
use App\Models\CvEducation;
use App\Models\CvExperience;
use App\Models\CvOtherSection;
use App\Models\CvProject;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CvController extends Controller
{
    public function index(): View
    {
        $cvs = Cv::query()->latest()->get();

        return view('cv.index', ['cvs' => $cvs]);
    }

    public function create(): View
    {
        return view('cv.create', [
            'cv' => null,
        ]);
    }

    public function store(CvRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated) {
            $cv = Cv::query()->create([
                'title' => $validated['title'],
                'template' => CvTemplate::normalizeKey($validated['template']),
                'full_name' => $validated['full_name'],
                'email' => $validated['email'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'address' => $validated['address'] ?? null,
                'summary' => $validated['summary'] ?? null,
                'linkedin' => $this->normalizeUrl($validated['linkedin'] ?? null),
                'github' => $this->normalizeUrl($validated['github'] ?? null),
                'website' => $this->normalizeUrl($validated['website'] ?? null),
                'skills' => $this->normalizeSkills($validated['skills'] ?? []),
            ]);

            $this->syncExperiences($cv, $validated['experience'] ?? []);
            $this->syncEducation($cv, $validated['education'] ?? []);
            $this->syncProjects($cv, $validated['projects'] ?? []);
            $this->syncOthers($cv, $validated['others'] ?? []);
        });

        return redirect()->route('cvs.index')->with('status', 'CV created.');
    }

    public function show(Cv $cv): View
    {
        $cv->load(['experiences', 'educationRows', 'projects', 'otherSections']);

        return view('cv.show', [
            'cv' => $cv,
            'templateView' => CvTemplate::viewFor($cv->template),
        ]);
    }

    public function edit(Cv $cv): View
    {
        $cv->load(['experiences', 'educationRows', 'projects', 'otherSections']);

        return view('cv.edit', [
            'cv' => $cv,
        ]);
    }

    public function update(CvRequest $request, Cv $cv): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($cv, $validated) {
            $cv->update([
                'title' => $validated['title'],
                'template' => CvTemplate::normalizeKey($validated['template']),
                'full_name' => $validated['full_name'],
                'email' => $validated['email'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'address' => $validated['address'] ?? null,
                'summary' => $validated['summary'] ?? null,
                'linkedin' => $this->normalizeUrl($validated['linkedin'] ?? null),
                'github' => $this->normalizeUrl($validated['github'] ?? null),
                'website' => $this->normalizeUrl($validated['website'] ?? null),
                'skills' => $this->normalizeSkills($validated['skills'] ?? []),
            ]);

            $cv->experiences()->delete();
            $cv->educationRows()->delete();
            $cv->projects()->delete();
            $cv->otherSections()->delete();

            $this->syncExperiences($cv, $validated['experience'] ?? []);
            $this->syncEducation($cv, $validated['education'] ?? []);
            $this->syncProjects($cv, $validated['projects'] ?? []);
            $this->syncOthers($cv, $validated['others'] ?? []);
        });

        return redirect()->route('cvs.index')->with('status', 'CV updated.');
    }

    public function destroy(Cv $cv): RedirectResponse
    {
        $cv->delete();

        return redirect()->route('cvs.index')->with('status', 'CV deleted.');
    }

    public function pdf(Cv $cv): Response
    {
        $cv->load(['experiences', 'educationRows', 'projects', 'otherSections']);

        $view = CvTemplate::viewFor($cv->template);
        $filename = 'cv-'.preg_replace('/[^a-z0-9_-]+/i', '-', $cv->title).'.pdf';

        return Pdf::loadView('cv.pdf.'.$view, ['cv' => $cv])
            ->download($filename);
    }

    /**
     * @param  array<int, mixed>  $rows
     */
    private function syncExperiences(Cv $cv, array $rows): void
    {
        $order = 0;

        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }

            $title = trim((string) ($row['title'] ?? ''));
            $company = trim((string) ($row['company'] ?? ''));
            $period = trim((string) ($row['period'] ?? ''));
            $description = trim((string) ($row['description'] ?? ''));

            if ($title === '' && $company === '' && $period === '' && $description === '') {
                continue;
            }

            CvExperience::query()->create([
                'cv_id' => $cv->id,
                'sort_order' => $order++,
                'title' => $title,
                'company' => $company,
                'period' => $period,
                'description' => $description !== '' ? $description : null,
                'links' => $this->normalizeLinkRows($row['links'] ?? null),
            ]);
        }
    }

    /**
     * @param  array<int, mixed>  $rows
     */
    private function syncEducation(Cv $cv, array $rows): void
    {
        $order = 0;

        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }

            $degree = trim((string) ($row['degree'] ?? ''));
            $school = trim((string) ($row['school'] ?? ''));
            $year = trim((string) ($row['year'] ?? ''));
            $description = trim((string) ($row['description'] ?? ''));

            if ($degree === '' && $school === '' && $year === '' && $description === '') {
                continue;
            }

            CvEducation::query()->create([
                'cv_id' => $cv->id,
                'sort_order' => $order++,
                'degree' => $degree,
                'school' => $school,
                'year' => $year,
                'description' => $description !== '' ? $description : null,
                'links' => $this->normalizeLinkRows($row['links'] ?? null),
            ]);
        }
    }

    /**
     * @param  array<int, mixed>  $rows
     */
    private function syncProjects(Cv $cv, array $rows): void
    {
        $order = 0;

        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }

            $title = trim((string) ($row['title'] ?? ''));
            $description = trim((string) ($row['description'] ?? ''));
            $url = trim((string) ($row['url'] ?? ''));

            if ($title === '' && $description === '' && $url === '') {
                continue;
            }

            CvProject::query()->create([
                'cv_id' => $cv->id,
                'sort_order' => $order++,
                'title' => $title,
                'description' => $description !== '' ? $description : null,
                'url' => $this->normalizeUrl($url),
                'links' => $this->normalizeLinkRows($row['links'] ?? null),
            ]);
        }
    }

    /**
     * @param  array<int, mixed>  $rows
     */
    private function syncOthers(Cv $cv, array $rows): void
    {
        $order = 0;

        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }

            $title = trim((string) ($row['title'] ?? ''));
            $body = trim((string) ($row['body'] ?? ''));

            if ($title === '' && $body === '') {
                continue;
            }

            CvOtherSection::query()->create([
                'cv_id' => $cv->id,
                'sort_order' => $order++,
                'title' => $title,
                'body' => $body !== '' ? $body : null,
                'links' => $this->normalizeLinkRows($row['links'] ?? null),
            ]);
        }
    }

    /**
     * @return list<array{label: string, url: string}>
     */
    private function normalizeLinkRows(mixed $links): array
    {
        if (! is_array($links)) {
            return [];
        }

        $out = [];

        foreach ($links as $link) {
            if (! is_array($link)) {
                continue;
            }

            $label = trim((string) ($link['label'] ?? ''));
            $url = trim((string) ($link['url'] ?? ''));

            if ($label === '' && $url === '') {
                continue;
            }

            $href = $this->normalizeUrl($url);

            if ($href === null || $href === '') {
                continue;
            }

            $out[] = [
                'label' => $label !== '' ? $label : $href,
                'url' => $href,
            ];
        }

        return $out;
    }

    /**
     * @param  array<int, mixed>  $skills
     * @return list<string>
     */
    private function normalizeSkills(array $skills): array
    {
        $out = [];

        foreach ($skills as $skill) {
            if (! is_string($skill)) {
                continue;
            }

            $skill = trim($skill);

            if ($skill !== '') {
                $out[] = $skill;
            }
        }

        return $out;
    }

    private function normalizeUrl(?string $url): ?string
    {
        if ($url === null || trim($url) === '') {
            return null;
        }

        $url = trim($url);

        if ($url === '') {
            return null;
        }

        if (! preg_match('#^https?://#i', $url)) {
            $url = 'https://'.$url;
        }

        return $url;
    }
}
