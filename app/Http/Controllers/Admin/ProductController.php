<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    private array $defaultCategories = [
        'Pool Filters'   => 'Explore our high-performance range of pool filters designed for commercial and residential swimming pools.',
        'Pool Pumps'     => 'Explore our durable and high-efficiency pool pumps engineered for reliable water circulation.',
        'Pool Fittings'  => 'Explore our precision-engineered pool fittings, drains, and nozzles for safe water flow.',
    ];

    public function index()
    {
        $categories = $this->syncAndGetCategories();
        $allProducts = Product::orderBy('id')->get();

        foreach ($categories as $cat) {
            $subs = $this->getSubProductsByCategoryTitle($cat->title, $allProducts);
            $cat->setRelation('children', $subs);
        }

        return view('admin.products.index', ['products' => $categories]);
    }

    public function create(Request $request)
    {
        $categories = $this->syncAndGetCategories();
        $selectedCategory = $request->query('category');

        return view('admin.products.create', compact('categories', 'selectedCategory'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'category'    => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Agar sub-product create ho raha hai toh category title products.title me jayega
        // aur product ka naam slug/name ke roop me set hoga
        $productData = [
            'title'       => $data['category'] ?: $data['title'],
            'slug'        => $this->generateUniqueSlug($data['title']),
            'description' => $data['description'] ?? null,
        ];

        if ($request->hasFile('image')) {
            $productData['image'] = $request->file('image')->store('products', 'public');
        }

        $product = Product::create($productData);

        if (!empty($data['category'])) {
            $cat = ProductCategory::where('title', $data['category'])->first();
            if ($cat) {
                return redirect()
                    ->route('admin.products.category.edit', $cat->id)
                    ->with('success', 'Sub-product added successfully.');
            }
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Saved successfully.');
    }

    // Main Category ka Edit page: upar Category Title & Description, neeche uske saare Sub-Products
    public function editCategory(ProductCategory $category)
    {
        $allProducts = Product::orderBy('id')->get();
        $subProducts = $this->getSubProductsByCategoryTitle($category->title, $allProducts);

        return view('admin.products.edit-category', compact('category', 'subProducts'));
    }

    public function updateCategory(Request $request, ProductCategory $category)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $oldTitle = $category->title;

        if ($request->hasFile('image')) {
            if ($category->image && Storage::disk('public')->exists($category->image)) {
                Storage::disk('public')->delete($category->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $category->update($data);

        // Agar category ka title badla hai toh uske sub-products ka title bhi update kar do
        if ($oldTitle !== $data['title']) {
            Product::where('title', $oldTitle)->update(['title' => $data['title']]);
            Cache::forget('site-view-data');
        }

        return redirect()
            ->route('admin.products.category.edit', $category->id)
            ->with('success', 'Category updated successfully.');
    }

    // Sub-Product ka Edit page: sirf Image, Title, Description
    public function edit($id)
{
    $allProducts = Product::orderBy('id')->get();
    $product = Product::find($id);

    // Agar products table me $id nahi mila (jaise id=1 sirf product_categories me hai)
    // toh category edit view dikhao taaki 404 na aaye
    if (!$product) {
        $categories = $this->syncAndGetCategories();
        $category = ProductCategory::find($id) ?? $categories->first();
        $subProducts = $category
            ? $this->getSubProductsByCategoryTitle($category->title, $allProducts)
            : collect();

        return view('admin.products.edit-category', compact('category', 'subProducts'));
    }

    // Agar $product mil gaya aur woh main category hai, toh upar category edit + neeche sub-products
    $category = ProductCategory::whereRaw('LOWER(TRIM(title)) = ?', [strtolower(trim($product->title))])->first();
    $displayTitle = $product->name ?? \Illuminate\Support\Str::title(str_replace('-', ' ', $product->slug));

    return view('admin.products.edit', compact('product', 'category', 'displayTitle'));
}

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $updatePayload = [
            'description' => $data['description'] ?? null,
            'slug'        => $this->generateUniqueSlug($data['title'], $product->id),
        ];

        // Agar products table me 'name' column hai toh usme product ka naam save karo
        if (\Schema::hasColumn('products', 'name')) {
            $updatePayload['name'] = $data['title'];
        }

        if ($request->hasFile('image')) {
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            $updatePayload['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($updatePayload);

        $category = ProductCategory::whereRaw('LOWER(TRIM(title)) = ?', [strtolower(trim($product->title))])->first();

        if ($category) {
            return redirect()
                ->route('admin.products.category.edit', $category->id)
                ->with('success', 'Sub-product updated successfully.');
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Sub-product updated successfully.');
    }

    public function destroy(Product $product)
    {
        $category = ProductCategory::whereRaw('LOWER(TRIM(title)) = ?', [strtolower(trim($product->title))])->first();

        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        if ($category) {
            return redirect()
                ->route('admin.products.category.edit', $category->id)
                ->with('success', 'Sub-product deleted.');
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Deleted successfully.');
    }

    private function syncAndGetCategories()
    {
        if (ProductCategory::count() === 0) {
            foreach ($this->defaultCategories as $title => $desc) {
                $sampleProduct = Product::whereRaw('LOWER(TRIM(title)) = ?', [strtolower($title)])->first();
                ProductCategory::create([
                    'title'       => $title,
                    'description' => $desc,
                    'image'       => $sampleProduct?->image,
                ]);
            }
        }

        return ProductCategory::orderBy('id')->get();
    }

    private function getSubProductsByCategoryTitle(string $categoryTitle, $allProducts)
    {
        $target = strtolower(trim($categoryTitle));

        return $allProducts->filter(function ($item) use ($target) {
            return strtolower(trim($item->title)) === $target;
        })->map(function ($item) {
            $item->display_title = $item->name
                ?? Str::title(str_replace('-', ' ', $item->slug));
            return $item;
        })->values();
    }

    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title) ?: 'product';
        $slug = $baseSlug;
        $count = 1;

        while (
            Product::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $count++;
        }

        return $slug;
    }
}