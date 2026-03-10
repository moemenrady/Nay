<?php

namespace App\Http\Controllers;

use App\Models\Collection;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class AdminController extends Controller
{

    public function addProduct()
    {
        $collections = Collection::all();
        return view('admin.products.create', compact('collections'));
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required',
        ]);

        // حفظ الصورة
        $image = $request->file('image');
        $imageName = time() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path('products'), $imageName);

        // إنشاء المنتج
        $product = Product::create([
            'name' => $request->name,
            'price' => $request->price,
            'image' => $imageName,
            'hover_image' => $imageName,
            'collection_id' => $request->collection_id,
        ]);


        return back()->with('success', 'Added product successfully');
    }

    public function addCollection()
    {
        $collections = Collection::latest()->get();
        return view('admin.collections.create', compact('collections'));
    }


    public function storeCollection(Request $request)
    {
        $request->validate([
            'name' => 'required',
        ]);

        Collection::create([
            'name' => $request->name,
        ]);

        return redirect()
            ->route('admin.collections.create')
            ->with('success', 'Added collection successfully');
    }
    public function showCollection($id)
    {
        $collection = Collection::findOrFail($id);
        return view('admin.collections.show', compact('collection'));
    }
    public function  indexOrders()
    {
        $orders = Order::with("items")->get();
        return view('admin.orders.index', compact('orders'));
    }


    public function editHeroImage()
    {
        return view('admin.hero.edit');
    }

    public function updateHeroImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:png,jpg,jpeg,webp|max:4096',
        ]);

        $path = public_path('home');
        $fileName = 'base_image.png';

        if (!file_exists($path)) {
            mkdir($path, 0755, true);
        }

        $request->file('image')->move($path, $fileName);

        return back()->with('success', 'Hero image updated successfully');
    }



    public function ordersIndex()
    {
        $orders = Order::latest()->get();
        return view('admin.orders.index', compact('orders'));
    }

    public function orderShow(Order $order)
    {
        $order->load('items'); // جلب المنتجات المرتبطة بالطلب
        return view('admin.orders.show', compact('order'));
    }
}
