<?php

namespace App\Http\Controllers\SupportTeam;

use App\Http\Controllers\Controller;
use App\Models\DigitalProduct;
use App\Models\MyClass;
use App\Models\TestSeries;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * 1. Courses Product Catalog Management
     */
    public function courses(Request $request)
    {
        $search = $request->query('search');
        $query = MyClass::with(['class_type', 'sections'])->orderBy('id', 'asc');

        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }

        $courses = $query->paginate(15);

        return view('pages.support_team.products.courses', compact('courses', 'search'));
    }

    /**
     * 2. Test Series Products Management
     */
    public function testSeries(Request $request)
    {
        $search = $request->query('search');
        $query = TestSeries::orderBy('id', 'desc');

        if ($search) {
            $query->where('title', 'like', "%{$search}%");
        }

        $testSeriesList = $query->paginate(15);

        return view('pages.support_team.products.test_series', compact('testSeriesList', 'search'));
    }

    /**
     * Store new Test Series
     */
    public function storeTestSeries(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'total_tests' => 'required|integer|min:1',
            'duration_minutes' => 'required|integer|min:5',
            'price' => 'nullable|numeric|min:0',
            'mrp' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $slug = Str::slug($request->title);
        $originalSlug = $slug;
        $counter = 1;
        while (TestSeries::where('slug', $slug)->exists()) {
            $slug = "{$originalSlug}-{$counter}";
            $counter++;
        }

        TestSeries::create([
            'title' => $request->title,
            'slug' => $slug,
            'category' => $request->category ?: 'Islamic Studies',
            'total_tests' => $request->total_tests,
            'duration_minutes' => $request->duration_minutes,
            'price' => $request->price ?: 0,
            'mrp' => $request->mrp ?: ($request->price ?: 0),
            'description' => $request->description,
            'is_active' => true,
        ]);

        return redirect()->route('admin.products.test_series')->with('flash_success', 'Test Series created successfully!');
    }

    /**
     * 3. Digital Products Management
     */
    public function digitalProducts(Request $request)
    {
        $search = $request->query('search');
        $query = DigitalProduct::orderBy('id', 'desc');

        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }

        $digitalProducts = $query->paginate(15);

        return view('pages.support_team.products.digital_products', compact('digitalProducts', 'search'));
    }

    /**
     * Store new Digital Product
     */
    public function storeDigitalProduct(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|in:ebook,audio,kit,pdf,notes',
            'price' => 'nullable|numeric|min:0',
            'mrp' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $slug = Str::slug($request->name);
        $originalSlug = $slug;
        $counter = 1;
        while (DigitalProduct::where('slug', $slug)->exists()) {
            $slug = "{$originalSlug}-{$counter}";
            $counter++;
        }

        DigitalProduct::create([
            'name' => $request->name,
            'slug' => $slug,
            'type' => $request->type,
            'category' => $request->category ?: 'Islamic Studies',
            'price' => $request->price ?: 0,
            'mrp' => $request->mrp ?: ($request->price ?: 0),
            'description' => $request->description,
            'is_active' => true,
        ]);

        return redirect()->route('admin.products.digital_products')->with('flash_success', 'Digital product added to store catalog!');
    }
}
