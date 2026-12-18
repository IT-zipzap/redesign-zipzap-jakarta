<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category')->latest();
        
        if ($request->has('category')) {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        $products = $query->paginate(10);
        $categories = Category::all();
        
        return view('admin.katalog.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.katalog.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'important_info' => 'nullable|string',
            'specs' => 'nullable|array',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'image_alt' => 'nullable|string|max:255',
            'gallery' => 'nullable|array',
            'gallery.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);
        $data['slug'] = Str::slug($request->title) . '-' . time();
        $data['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = $file->hashName();
            $file->move(public_path('assets/images/products'), $filename);
            $data['image'] = 'products/' . $filename;
        }
        $data['image_alt'] = $request->input('image_alt') ?: ($data['title'] . ' - Konveksi ZIPZAP');

        if ($request->hasFile('gallery')) {
            $gallery = [];
            foreach ($request->file('gallery') as $file) {
                $filename = $file->hashName();
                $file->move(public_path('assets/images/products/gallery'), $filename);
                $gallery[] = 'products/gallery/' . $filename;
            }
            $data['gallery'] = $gallery;
        }

        Product::create($data);

        return redirect()->route('admin.product.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.katalog.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'important_info' => 'nullable|string',
            'specs' => 'nullable|array',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'image_alt' => 'nullable|string|max:255',
            'gallery' => 'nullable|array',
            'gallery.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);
        $data['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('image')) {
            if ($product->image) File::delete(public_path('assets/images/'.$product->image));
            $file = $request->file('image');
            $filename = $file->hashName();
            $file->move(public_path('assets/images/products'), $filename);
            $data['image'] = 'products/' . $filename;
        }
        $data['image_alt'] = $request->input('image_alt') ?: ($data['title'] . ' - Konveksi ZIPZAP');

        if ($request->hasFile('gallery')) {
            $gallery = is_array($product->gallery) ? $product->gallery : [];
            foreach ($request->file('gallery') as $file) {
                $filename = $file->hashName();
                $file->move(public_path('assets/images/products/gallery'), $filename);
                $gallery[] = 'products/gallery/' . $filename;
            }
            $data['gallery'] = $gallery;
        }

        $product->update($data);

        return redirect()->route('admin.product.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        if ($product->image) File::delete(public_path('assets/images/'.$product->image));
        if ($product->gallery) {
            foreach ($product->gallery as $img) {
                File::delete(public_path('assets/images/'.$img));
            }
        }
        $product->delete();

        return redirect()->route('admin.product.index')->with('success', 'Produk berhasil dihapus.');
    }

    public function upload(Request $request)
    {
        $inputName = $request->hasFile('upload') ? 'upload' : 'file';

        $request->validate([
            $inputName => 'required|file|mimes:jpeg,png,jpg,webp,gif|max:5120',
        ]);

        if ($request->hasFile($inputName)) {
            $file = $request->file($inputName);
            $filename = $file->hashName();
            $path = $file->storeAs('products/content', $filename, 'public');
            $url = asset('storage/' . $path);

            if ($request->has('CKEditorFuncNum')) {
                $funcNum = $request->input('CKEditorFuncNum');
                return response("<script type='text/javascript'>window.parent.CKEDITOR.tools.callFunction($funcNum, '$url', 'Gambar berhasil diupload!');</script>")
                    ->header('Content-Type', 'text/html');
            }

            return response()->json([
                'uploaded' => 1,
                'fileName' => $filename,
                'url' => $url
            ]);
        }

        return response()->json(['uploaded' => 0, 'error' => ['message' => 'No file uploaded']], 400);
    }
}
