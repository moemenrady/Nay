<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Scarf;
use App\Models\Color;
use Spatie\Color\Hex;


class ColorController extends Controller
{
    // عرض جميع الألوان
    public function index()
    {
        $colors = Color::latest()->get();
        return view('admin.colors.index', compact('colors'));
    }

    // صفحة إضافة لون جديد
    public function create()
    {
        return view('admin.colors.form');
    }

    // حفظ اللون الجديد
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'hex'   => 'required|string|max:7',
            'lab_l' => 'nullable|numeric',
            'lab_a' => 'nullable|numeric',
            'lab_b' => 'nullable|numeric',
        ]);

        Color::create($validated);

        return redirect()->route('admin.colors.index')->with('success', 'تم إضافة اللون بنجاح!');
    }

    // صفحة تعديل لون
    public function edit(Color $color)
    {
        return view('admin.colors.form', compact('color'));
    }

    // تحديث بيانات اللون
    public function update(Request $request, Color $color)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'hex'   => 'required|string|max:7',
            'lab_l' => 'nullable|numeric',
            'lab_a' => 'nullable|numeric',
            'lab_b' => 'nullable|numeric',
        ]);

        $color->update($validated);

        return redirect()->route('admin.colors.index')->with('success', 'تم تعديل اللون بنجاح!');
    }

    // حذف اللون
    public function destroy(Color $color)
    {
        $color->delete();
        return back()->with('success', 'تم حذف اللون بنجاح!');
    }
}