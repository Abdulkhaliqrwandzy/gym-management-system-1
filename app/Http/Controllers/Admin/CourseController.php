<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Trainer;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $query = Course::with('trainer');

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        // Filter by minimum price
        if ($request->filled('min_price')) {
            $query->where('price_per_session', '>=', $request->min_price);
        }

        // Filter by maximum price
        if ($request->filled('max_price')) {
            $query->where('price_per_session', '<=', $request->max_price);
        }

        $courses = $query->orderBy('created_at', 'desc')->paginate(10);

        // Append filter parameters to pagination links
        $courses->appends($request->only(['search', 'min_price', 'max_price']));

        return view('admin.courses.index', compact('courses'));
    }

    public function create()
    {
        return view('admin.courses.create');
    }

    public function store(Request $request)
    {
        $fallbackTrainer = Trainer::where('is_active', true)->orderBy('id')->first();
        if (!$fallbackTrainer) {
            return redirect()->route('admin.courses.index')
                ->with('error', 'No active trainers found. Please add a trainer before creating a course.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'weight' => 'required|numeric|min:0|max:999999.99',
            'phone_number' => 'required|string|max:32',
            'description' => 'required|string',
            'price' => 'nullable|numeric|min:0',
        ]);

        Course::create([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'weight' => $validated['weight'],
            'phone_number' => $validated['phone_number'],
            'trainer_id' => $fallbackTrainer->id,
            'max_members' => 20,
            'price_per_session' => $validated['price'] ?? 0,
            'difficulty_level' => 'beginner',
            'is_active' => true,
        ]);

        return redirect()->route('admin.courses.index')
            ->with('success', 'Course created successfully!');
    }

    public function edit(Course $course)
    {
        return view('admin.courses.edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'weight' => 'required|numeric|min:0|max:999999.99',
            'phone_number' => 'required|string|max:32',
            'description' => 'required|string',
            'price' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
        ]);

        $course->update([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'weight' => $validated['weight'],
            'phone_number' => $validated['phone_number'],
            'price_per_session' => $validated['price'] ?? 0,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.courses.index')
            ->with('success', 'Course updated successfully!');
    }

    public function destroy(Course $course)
    {
        $course->delete();

        return redirect()->route('admin.courses.index')
            ->with('success', 'Course deleted successfully!');
    }

    public function export()
    {
        $courses = Course::with('trainer')->orderBy('id')->get();

        $escape = static fn($value) => e((string) ($value ?? ''));

        $html = "<!DOCTYPE html><html><head><meta charset=\"utf-8\"><title>Courses Export</title></head><body>";
        $html .= '<h2>Courses Export</h2>';
        $html .= '<table border="1" cellpadding="6" cellspacing="0" style="border-collapse:collapse; width:100%;">';
        $html .= '<tr>';
        $html .= '<th>Name</th><th>Description</th><th>Trainer</th><th>Max Members</th><th>Price Per Session</th><th>Difficulty Level</th><th>Is Active</th><th>Current Members</th>';
        $html .= '</tr>';

        foreach ($courses as $course) {
            $html .= '<tr>';
            $html .= '<td>' . $escape($course->name) . '</td>';
            $html .= '<td>' . $escape($course->description) . '</td>';
            $html .= '<td>' . $escape($course->trainer?->name ?? '') . '</td>';
            $html .= '<td>' . $escape($course->max_members) . '</td>';
            $html .= '<td>' . $escape($course->price_per_session) . '</td>';
            $html .= '<td>' . $escape($course->difficulty_level) . '</td>';
            $html .= '<td>' . ($course->is_active ? 'Yes' : 'No') . '</td>';
            $html .= '<td>' . $escape($course->current_members) . '</td>';
            $html .= '</tr>';
        }

        $html .= '</table>';
        $html .= '</body></html>';

        return response($html)
            ->header('Content-Type', 'application/msword')
            ->header('Content-Disposition', 'attachment; filename="courses.doc"');
    }

    public function import(Request $request)
    {
        $request->validate([
            // We import the .doc exported by this app (HTML-in-Word).
            'file' => 'required|mimes:doc,htm,html|max:10240',
        ]);

        try {
            $file = $request->file('file');
            $contents = file_get_contents($file->getRealPath());

            if ($contents === false || trim($contents) === '') {
                return redirect()->route('admin.courses.index')
                    ->with('error', 'Uploaded file is empty or unreadable.');
            }

            $trainersFallback = Trainer::where('is_active', true)->orderBy('id')->first();
            if (!$trainersFallback) {
                return redirect()->route('admin.courses.index')
                    ->with('error', 'No active trainers found. Please add a trainer before importing courses.');
            }

            libxml_use_internal_errors(true);
            $dom = new \DOMDocument();
            $dom->loadHTML($contents);
            libxml_clear_errors();

            $tables = $dom->getElementsByTagName('table');
            if ($tables->length === 0) {
                return redirect()->route('admin.courses.index')
                    ->with('error', 'No table found in the uploaded Word file. Please use the exported Word file format.');
            }

            $table = $tables->item(0);
            $rows = $table->getElementsByTagName('tr');
            if ($rows->length < 2) {
                return redirect()->route('admin.courses.index')
                    ->with('error', 'No data rows found in the uploaded Word file.');
            }

            $normalize = static function (string $value): string {
                $value = strtolower(trim($value));
                $value = preg_replace('/[^a-z0-9]+/', '', $value) ?? '';
                return $value;
            };

            $headings = [];
            $headerCells = $rows->item(0)->getElementsByTagName('th');
            if ($headerCells->length === 0) {
                $headerCells = $rows->item(0)->getElementsByTagName('td');
            }
            foreach ($headerCells as $cell) {
                $headings[] = $normalize($cell->textContent ?? '');
            }

            // Expected headings from our export
            // name, description, trainer, maxmembers, pricepersession, difficultylevel, isactive, currentmembers

            $createdCount = 0;

            for ($i = 1; $i < $rows->length; $i++) {
                $cells = $rows->item($i)->getElementsByTagName('td');
                if ($cells->length === 0) {
                    continue;
                }

                $values = [];
                for ($c = 0; $c < $cells->length; $c++) {
                    $key = $headings[$c] ?? (string) $c;
                    $values[$key] = trim($cells->item($c)->textContent ?? '');
                }

                $name = $values['name'] ?? $values['0'] ?? '';
                if ($name === '') {
                    continue;
                }

                $description = $values['description'] ?? $values['1'] ?? '';
                $trainerName = $values['trainer'] ?? $values['2'] ?? '';
                $maxMembersRaw = $values['maxmembers'] ?? $values['maxmembers'] ?? $values['3'] ?? '';
                $priceRaw = $values['pricepersession'] ?? $values['4'] ?? '';
                $difficultyRaw = $values['difficultylevel'] ?? $values['5'] ?? '';
                $isActiveRaw = $values['isactive'] ?? $values['6'] ?? '';
                $currentMembersRaw = $values['currentmembers'] ?? $values['7'] ?? '';

                $trainer = null;
                if ($trainerName !== '') {
                    $trainer = Trainer::where('name', $trainerName)->first();
                }
                $trainerId = $trainer?->id ?? $trainersFallback->id;

                $maxMembers = (int) ($maxMembersRaw !== '' ? $maxMembersRaw : 20);
                if ($maxMembers < 1) {
                    $maxMembers = 20;
                }

                $currentMembers = (int) ($currentMembersRaw !== '' ? $currentMembersRaw : 0);
                if ($currentMembers < 0) {
                    $currentMembers = 0;
                }

                $difficulty = strtolower($difficultyRaw);
                if (!in_array($difficulty, ['beginner', 'intermediate', 'advanced'], true)) {
                    $difficulty = 'beginner';
                }

                $isActiveNormalized = strtolower($isActiveRaw);
                $isActive = in_array($isActiveNormalized, ['yes', 'true', '1', 'active'], true);

                $price = null;
                if ($priceRaw !== '') {
                    $price = (float) preg_replace('/[^0-9.]+/', '', $priceRaw);
                }

                $slugBase = Str::slug($name);
                $slug = $slugBase;
                $suffix = 1;
                while (Course::where('slug', $slug)->exists()) {
                    $suffix++;
                    $slug = $slugBase . '-' . $suffix;
                }

                Course::create([
                    'name' => $name,
                    'slug' => $slug,
                    'description' => $description,
                    'trainer_id' => $trainerId,
                    'max_members' => $maxMembers,
                    'price_per_session' => $price,
                    'difficulty_level' => $difficulty,
                    'is_active' => $isActive,
                    'current_members' => $currentMembers,
                ]);

                $createdCount++;
            }

            if ($createdCount === 0) {
                return redirect()->route('admin.courses.index')
                    ->with('error', 'No courses were imported. Make sure the Word file uses the exported format and includes at least a Name column.');
            }

            return redirect()->route('admin.courses.index')
                ->with('success', "Courses imported successfully! ({$createdCount} added)");
        } catch (\Exception $e) {
            return redirect()->route('admin.courses.index')
                ->with('error', 'Error importing courses: ' . $e->getMessage());
        }
    }
}
