<?php

namespace App\Http\Controllers\SupportTeam;

use App\Http\Controllers\Controller;
use App\Models\Faculty;
use App\Models\MyClass;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FacultyController extends Controller
{
    public function index()
    {
        $faculties = Faculty::with('courses')->orderBy('order')->orderBy('id', 'asc')->get();
        $courses = MyClass::orderBy('name', 'asc')->get();

        return view('pages.support_team.faculty.index', compact('faculties', 'courses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'designation' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'credentials' => 'nullable|string|max:255',
            'experience' => 'nullable|string|max:255',
            'languages' => 'nullable|string|max:255',
            'cohort' => 'nullable|string|max:255',
            'specialization' => 'nullable|string|max:500',
            'biography' => 'nullable|string',
            'responsibilities' => 'nullable|string',
            'photo' => 'nullable',
            'order' => 'nullable|integer',
        ]);

        $slug = Str::slug($request->name);
        $originalSlug = $slug;
        $counter = 1;
        while (Faculty::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter++;
        }

        $photoPath = 'assets/images/faculty/' . $slug . '.png';
        if ($request->hasFile('photo_file')) {
            $file = $request->file('photo_file');
            $ext = $file->getClientOriginalExtension();
            $fileName = $slug . '-' . time() . '.' . $ext;
            $file->move(public_path('assets/images/faculty'), $fileName);
            $photoPath = 'assets/images/faculty/' . $fileName;
        } elseif ($request->filled('photo_url')) {
            $photoPath = $request->photo_url;
        }

        $faculty = Faculty::create([
            'name' => trim($request->name),
            'slug' => $slug,
            'designation' => trim($request->designation),
            'department' => trim($request->department),
            'credentials' => $request->credentials ? trim($request->credentials) : null,
            'experience' => $request->experience ? trim($request->experience) : null,
            'languages' => $request->languages ? trim($request->languages) : null,
            'cohort' => $request->cohort ? trim($request->cohort) : null,
            'specialization' => $request->specialization ? trim($request->specialization) : null,
            'biography' => $request->biography ? trim($request->biography) : null,
            'responsibilities' => $request->responsibilities ? trim($request->responsibilities) : null,
            'photo' => $photoPath,
            'order' => (int) ($request->order ?? (Faculty::max('order') + 1)),
            'is_active' => true,
        ]);

        // Attach assigned programs / courses
        if ($request->has('assigned_courses') && is_array($request->assigned_courses)) {
            $attachData = [];
            foreach ($request->assigned_courses as $courseId) {
                $attachData[$courseId] = [
                    'role_title' => $request->course_roles[$courseId] ?? $faculty->designation,
                    'order' => 0,
                ];
            }
            $faculty->courses()->sync($attachData);
        }

        return redirect()->route('admin.faculty.index')
            ->with('flash_success', 'Faculty profile for ' . $faculty->name . ' has been created successfully!');
    }

    public function show($id)
    {
        $faculty = Faculty::with('courses')->findOrFail($id);
        return response()->json($faculty);
    }

    public function update(Request $request, $id)
    {
        $faculty = Faculty::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'designation' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'credentials' => 'nullable|string|max:255',
            'experience' => 'nullable|string|max:255',
            'languages' => 'nullable|string|max:255',
            'cohort' => 'nullable|string|max:255',
            'specialization' => 'nullable|string|max:500',
            'biography' => 'nullable|string',
            'responsibilities' => 'nullable|string',
            'order' => 'nullable|integer',
        ]);

        $photoPath = $faculty->photo;
        if ($request->hasFile('photo_file')) {
            $file = $request->file('photo_file');
            $ext = $file->getClientOriginalExtension();
            $fileName = $faculty->slug . '-' . time() . '.' . $ext;
            $file->move(public_path('assets/images/faculty'), $fileName);
            $photoPath = 'assets/images/faculty/' . $fileName;
        } elseif ($request->filled('photo_url')) {
            $photoPath = $request->photo_url;
        }

        $faculty->update([
            'name' => trim($request->name),
            'designation' => trim($request->designation),
            'department' => trim($request->department),
            'credentials' => $request->credentials ? trim($request->credentials) : null,
            'experience' => $request->experience ? trim($request->experience) : null,
            'languages' => $request->languages ? trim($request->languages) : null,
            'cohort' => $request->cohort ? trim($request->cohort) : null,
            'specialization' => $request->specialization ? trim($request->specialization) : null,
            'biography' => $request->biography ? trim($request->biography) : null,
            'responsibilities' => $request->responsibilities ? trim($request->responsibilities) : null,
            'photo' => $photoPath,
            'order' => (int) ($request->order ?? $faculty->order),
        ]);

        // Sync assigned programs
        $assigned = $request->input('assigned_courses', []);
        $attachData = [];
        foreach ($assigned as $courseId) {
            $attachData[$courseId] = [
                'role_title' => $request->course_roles[$courseId] ?? $faculty->designation,
                'order' => 0,
            ];
        }
        $faculty->courses()->sync($attachData);

        return redirect()->route('admin.faculty.index')
            ->with('flash_success', 'Faculty profile for ' . $faculty->name . ' updated successfully!');
    }

    public function destroy($id)
    {
        $faculty = Faculty::findOrFail($id);
        $name = $faculty->name;
        $faculty->courses()->detach();
        $faculty->delete();

        return redirect()->route('admin.faculty.index')
            ->with('flash_success', 'Faculty profile for ' . $name . ' has been removed.');
    }

    public function toggleStatus($id)
    {
        $faculty = Faculty::findOrFail($id);
        $faculty->is_active = !$faculty->is_active;
        $faculty->save();

        return response()->json([
            'success' => true,
            'is_active' => $faculty->is_active,
            'message' => 'Status updated successfully.',
        ]);
    }
}
