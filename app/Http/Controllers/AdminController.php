<?php

namespace App\Http\Controllers;

use App\Models\Collection;
use App\Models\Color;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{

    public static function resolveAssetPath(string $subFolder): string
    {
        $parentDir = dirname(base_path());

        if (file_exists($parentDir . '/index.php')) {
            $baseDir = $parentDir;
        } elseif (file_exists($parentDir . '/public_html/index.php')) {
            $baseDir = $parentDir . '/public_html';
        } else {
            $baseDir = public_path();
        }

        $targetDir = rtrim($baseDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . ltrim($subFolder, DIRECTORY_SEPARATOR);

        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        return $targetDir;
    }

    public function addProduct()
    {
        $collections = Collection::all();
        $colors = Color::all();
        // تمت إضافة 'colors' هنا
        return view('admin.products.create', compact('collections', 'colors'));
    }

public function storeProduct(Request $request)
    {
        $request->validate([
            'name'             => 'required|string|max:255',
            'price'            => 'required|numeric|min:0',
            'collection_id'    => 'required|exists:collections,id',
            'image'            => 'required|image|max:10240',
            'images'           => 'nullable|array',
            'images.*'         => 'image|max:10240',
            'image_colors'     => 'nullable|array',
            'image_colors.*'   => 'nullable|string|max:255',
        ]);

        DB::beginTransaction();

        try {
            $path = $this->resolveAssetPath('products');

            $mainImage = $request->file('image');
            $mainImageName = time() . '_' . uniqid() . '.' . $mainImage->getClientOriginalExtension();
            $mainImage->move($path, $mainImageName);

            $product = Product::create([
                'name'          => $request->name,
                'price'         => $request->price,
                'collection_id' => $request->collection_id,
                'image'         => $mainImageName,
                'hover_image'   => $mainImageName,
            ]);

            // حفظ صور المعرض مع اسم اللون كنص
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $index => $image) {
                    $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                    $image->move($path, $imageName);

                    ProductImage::create([
                        'product_id' => $product->id,
                        'image'      => $imageName,
                        'color_name' => $request->image_colors[$index] ?? null,
                    ]);
                }
            }

            $firstImage = $product->images()->first();
            if ($firstImage) {
                $product->update([
                    'hover_image' => $firstImage->image
                ]);
            }

            DB::commit();
            return back()->with('success', 'تم إضافة المنتج بنجاح');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function updateProduct(Request $request, $id)
    {
        $product = Product::with('images')->findOrFail($id);

        $request->validate([
            'name'             => 'required|string|max:255',
            'price'            => 'required|numeric|min:0',
            'collection_id'    => 'required|exists:collections,id',
            'image'            => 'nullable|image|max:10240',
            'images'           => 'nullable|array',
            'images.*'         => 'image|max:10240',
            'image_colors'     => 'nullable|array',
            'image_colors.*'   => 'nullable|string|max:255',
            'deleted_images'   => 'nullable|array',
        ]);

        DB::beginTransaction();

        try {
            $path = $this->resolveAssetPath('products');

            $product->name = $request->name;
            $product->price = $request->price;
            $product->collection_id = $request->collection_id;
            $product->sold_out = $request->boolean('sold_out') ? 1 : 0;

            if ($request->hasFile('image')) {
                $oldImage = $product->image;
                $mainImage = $request->file('image');
                $mainImageName = time() . '_' . uniqid() . '.' . $mainImage->getClientOriginalExtension();
                $mainImage->move($path, $mainImageName);
                $product->image = $mainImageName;

                if ($oldImage && file_exists($path . '/' . $oldImage)) {
                    @unlink($path . '/' . $oldImage);
                }
            }

            $product->save();

            if ($request->filled('deleted_images')) {
                $imagesToDelete = ProductImage::where('product_id', $product->id)
                    ->whereIn('id', $request->deleted_images)
                    ->get();

                foreach ($imagesToDelete as $img) {
                    if ($img->image && file_exists($path . '/' . $img->image)) {
                        @unlink($path . '/' . $img->image);
                    }
                    $img->delete();
                }
            }

            // حفظ الصور الجديدة مع اسم اللون
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $index => $image) {
                    $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                    $image->move($path, $imageName);

                    ProductImage::create([
                        'product_id' => $product->id,
                        'image'      => $imageName,
                        'color_name' => $request->image_colors[$index] ?? null,
                    ]);
                }
            }

            // تحديث الـ Hover Image
            $firstImage = ProductImage::where('product_id', $product->id)->first();
            $product->update([
                'hover_image' => $firstImage ? $firstImage->image : $product->image,
            ]);

            DB::commit();
            return back()->with('success', 'تم تحديث المنتج بنجاح');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', $e->getMessage());
        }
    }
    public function editProduct($id)
    {
        $product = Product::findOrFail($id);
        $collections = Collection::all();

        return view('admin.products.edit', compact('product', 'collections'));
    }
   
    public function destroyProduct($id)
    {
        $product = Product::with('images')->findOrFail($id);

        DB::beginTransaction();

        try {

            $path = $this->resolveAssetPath('products');

            if (
                $product->image &&
                file_exists($path . '/' . $product->image)
            ) {
                unlink($path . '/' . $product->image);
            }

            if (
                $product->hover_image &&
                $product->hover_image != $product->image &&
                file_exists($path . '/' . $product->hover_image)
            ) {
                unlink($path . '/' . $product->hover_image);
            }

            foreach ($product->images as $image) {

                if (
                    $image->image &&
                    file_exists($path . '/' . $image->image)
                ) {
                    unlink($path . '/' . $image->image);
                }

                $image->delete();
            }

            $product->delete();

            DB::commit();

            return back()->with(
                'success',
                'Product deleted successfully'
            );
        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with(
                'error',
                $e->getMessage()
            );
        }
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
            'desktop_image' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:10240',
            'mobile_image'  => 'nullable|image|mimes:png,jpg,jpeg,webp|max:10240',
        ]);

        if (!$request->hasFile('desktop_image') && !$request->hasFile('mobile_image')) {
            return back()->with('error', 'من فضلك اختر صورة واحدة على الأقل للتحديث.');
        }

        $homePath = $this->resolveAssetPath('home');

        // تحديث صورة الديسكتوب
        if ($request->hasFile('desktop_image')) {
            $request->file('desktop_image')->move($homePath, 'base_image_desktop.png');
        }

        // تحديث صورة الموبايل
        if ($request->hasFile('mobile_image')) {
            $request->file('mobile_image')->move($homePath, 'base_image_mobile.png');
        }

        return back()->with('success', 'تم تحديث صورة الغلاف بنجاح');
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
    public function showOrder($id)
    {
        $order = Order::with('items')->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }
    public function updateStatusOrder(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $order->status = $request->status;
        $order->save();

        return back()->with('success', 'Order status updated successfully.');
    }

    public function indexUsers()
    {
        $users = \App\Models\User::latest()->get();
        return view('admin.users.index', compact('users'));
    }

    public function deleteUser($id)
    {
        $user = \App\Models\User::findOrFail($id);

        if (auth()->id() === $user->id) {
            return back()->with('error', 'لا يمكنك حذف حسابك الحالي.');
        }

        $user->delete();

        return back()->with('success', 'تم حذف المستخدم بنجاح.');
    }
}
