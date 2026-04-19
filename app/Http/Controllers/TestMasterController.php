<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TestMaster;
use Illuminate\Support\Str;

class TestMasterController extends Controller
{
    public function index()
    {
        $tests = TestMaster::all();
        return view('admin.test_category.index', compact('tests'));
    }

    // 📌 Show create form
    public function create()
    {
        return view('admin.test_category.create');
    }

    // 📌 Store data
    public function store(Request $request)
    {
        $request->validate([
            'test_name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        TestMaster::create([
            'test_name' => $request->test_name,
            'slug' => Str::slug($request->test_name),
            'category' => $request->category,
            'description' => $request->description,
            'is_active' => 1,
        ]);

        return redirect()->route('test-master.index')->with('success', 'Test created successfully');
    }

    // 📌 Edit form
    public function edit($id)
    {
        $test = TestMaster::findOrFail($id);
        return view('admin.test_category.edit', compact('test'));
    }

    // 📌 Update data
    public function update(Request $request, $id)
    {
        $test = TestMaster::findOrFail($id);

        $request->validate([
            'test_name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'required|boolean',
        ]);

        $test->update([
            'test_name' => $request->test_name,
            'slug' => Str::slug($request->test_name),
            'category' => $request->category,
            'description' => $request->description,
            'is_active' => $request->is_active,
        ]);

        return redirect()->route('test-master.index')->with('success', 'Test updated successfully');
    }

    // 📌 Delete
    public function destroy($id)
    {
        TestMaster::findOrFail($id)->delete();
        return back()->with('success', 'Test deleted');
    }
}
