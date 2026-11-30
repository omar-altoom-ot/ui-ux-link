<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class AdminProductController extends AdminController
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => ['nullable', 'string', 'max:180'],
            'category' => ['nullable', 'integer', 'exists:categories,id'],
            'status' => ['nullable', 'in:active,hidden,low,out'],
        ]);

        $products = Product::with('category')
            ->withAvg(['reviews as approved_reviews_avg_rating' => fn ($q) => $q->where('is_approved', true)], 'rating')
            ->withCount(['reviews as approved_reviews_count' => fn ($q) => $q->where('is_approved', true)])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->toString();
                $query->where(fn ($q) => $q->where('name', 'like', '%'.$search.'%')->orWhere('slug', 'like', '%'.$search.'%'));
            })
            ->when($request->filled('category'), fn ($query) => $query->where('category_id', $request->integer('category')))
            ->when($request->input('status') === 'active', fn ($query) => $query->where('is_active', true))
            ->when($request->input('status') === 'hidden', fn ($query) => $query->where('is_active', false))
            ->when($request->input('status') === 'low', fn ($query) => $query->where('stock', '>', 0)->where('stock', '<=', 5))
            ->when($request->input('status') === 'out', fn ($query) => $query->where('stock', '<=', 0))
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return $this->page('admin.products.index', [
            'products' => $products,
            'categories' => Category::orderBy('name')->get(),
            'featuredCount' => Product::where('is_featured', true)->count(),
        ]);
    }

    public function create()
    {
        return $this->page('admin.products.create', [
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        $data['slug'] = Str::slug($data['name']).'-'.Str::lower(Str::random(8));
        $data['is_active'] = $request->boolean('is_active', true);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['image_url'] = $this->resolveImage($request) ?? ($data['image_url'] ?? null);

        Product::create($data);

        return response()->json($this->savedData('Product published successfully.', 'admin.products'));
    }

    public function edit(Product $product)
    {
        return $this->page('admin.products.edit', [
            'product' => $product,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'price' => ['required', 'numeric', 'min:0', 'max:99999999.99', 'decimal:0,2'],
            'stock' => ['required', 'integer', 'min:0', 'max:2147483647'],
            'is_active' => ['required', 'boolean'],
            'name' => ['sometimes', 'required', 'string', 'max:180'],
            'category_id' => ['sometimes', 'nullable', 'integer', 'exists:categories,id'],
            'detail' => ['sometimes', 'nullable', 'string', 'max:5000'],
            'image_url' => ['sometimes', 'nullable', 'url:http,https', 'max:2048'],
            'image' => ['sometimes', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'is_featured' => ['sometimes', 'boolean'],
            'remove_image' => ['sometimes', 'boolean'],
        ]);

        $newImage = $this->resolveImage($request);
        $currentImage = (string) $product->image_url;
        $managedImage = str_starts_with($currentImage, '/uploads/products/');

        if ($newImage) {
            $this->deleteManagedImage($product->image_url);
            $data['image_url'] = $newImage;
        } elseif ($request->boolean('remove_image')) {
            $this->deleteManagedImage($product->image_url);
            $data['image_url'] = null;
        } elseif (! $managedImage && $request->has('image_url') && ! $request->filled('image_url')) {
            $this->deleteManagedImage($product->image_url);
            $data['image_url'] = null;
        } elseif ($managedImage && $request->has('image_url') && ! $request->filled('image_url')) {
            // The URL field is intentionally blank for managed uploads; keep the current file.
            unset($data['image_url']);
        }

        $data['is_active'] = $request->boolean('is_active');
        if ($request->has('is_featured')) {
            $data['is_featured'] = $request->boolean('is_featured');
        }
        unset($data['image'], $data['remove_image']);

        if (isset($data['name']) && $data['name'] !== $product->name) {
            $data['slug'] = Str::slug($data['name']).'-'.Str::lower(Str::random(8));
        }

        $product->update($data);

        return response()->json($this->savedData('Product updated.', 'admin.products'));
    }

    public function destroy(Product $product)
    {
        $this->deleteManagedImage($product->image_url);
        $product->delete();

        return response()->json($this->savedData('Product deleted.', 'admin.products'));
    }

    /**
     * @return array<string, mixed>
     */
    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:180'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999.99', 'decimal:0,2'],
            'stock' => ['required', 'integer', 'min:0', 'max:2147483647'],
            'detail' => ['nullable', 'string', 'max:5000'],
            'image_url' => ['nullable', 'url:http,https', 'max:2048'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'is_active' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
        ];
    }

    private function resolveImage(Request $request): ?string
    {
        if (! $request->hasFile('image') || ! $request->file('image')?->isValid()) {
            return null;
        }

        $directory = public_path('uploads/products');
        File::ensureDirectoryExists($directory);

        $file = $request->file('image');
        $name = Str::lower(Str::random(24)).'.'.strtolower($file->getClientOriginalExtension());
        $file->move($directory, $name);

        return '/uploads/products/'.$name;
    }

    private function deleteManagedImage(?string $path): void
    {
        if (! $path || ! str_starts_with($path, '/uploads/products/')) {
            return;
        }

        $fullPath = public_path(ltrim($path, '/'));
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }
}
