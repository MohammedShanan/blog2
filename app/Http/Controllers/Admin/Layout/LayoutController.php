<?php
namespace App\Http\Controllers\Admin\Layout;

use App\Http\Controllers\Controller;
use App\Models\Layout;
use Illuminate\Http\Request;

class LayoutController extends Controller
{

    public function index()
    {
        $layouts = Layout::all();
        return view('admin.layout.index', compact('layouts'));
    }

    public function create()
    {
        return view('admin.layout.create');
    }
    public function show()
    {
        return view('admin.layout.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'      => 'required|string|max:255',
            'view_key'  => 'required|string|max:255',
            'is_active' => 'nullable|boolean',
        ]);

        // if new layout is set as active, deactivate others
        if (! empty($data['is_active']) && $data['is_active']) {
            Layout::query()->update(['is_active' => false]);
        }

        Layout::create($data);

        return redirect()->route('admin.layout.index')
            ->with('success', 'Layout created successfully.');
    }

    public function edit(Layout $layout)
    {
        return view('admin.layout.edit', compact('layout'));
    }

    public function update(Request $request, Layout $layout)
    {
        $data = $request->validate([
            'name'      => 'required|string|max:255',
            'view_key'  => 'required|string|max:255',
            'is_active' => 'required|boolean',
        ]);
        if ($data['is_active']) {
            Layout::query()->update(['is_active' => false]);
        }

        $layout->update($data);
        return redirect()->route('admin.layout.index')
            ->with('success', 'Layout updated successfully.');
    }

    public function destroy(Layout $layout)
    {
        $layout->delete();

        return redirect()->route('admin.layout.index')
            ->with('success', 'Layout deleted successfully.');
    }
}
