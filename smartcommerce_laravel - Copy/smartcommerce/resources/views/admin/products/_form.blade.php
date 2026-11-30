@php
    $editing = isset($product);
@endphp

<form method="post" action="{{ $editing ? route('api.admin.products.update', $product) : route('api.admin.products.store') }}" enctype="multipart/form-data" class="admin-form" novalidate>
    @csrf
    @if($editing)
        @method('patch')
    @endif

    <div class="admin-form-grid">
        <div class="admin-form-main">
            <section class="admin-card" aria-labelledby="product-basics-title">
                <div class="admin-card-head">
                    <div>
                        <h2 id="product-basics-title">Product details</h2>
                        <p>What shoppers see on the shelf and product page.</p>
                    </div>
                </div>

                <div class="form-field">
                    <label class="field-label" for="name">Product name</label>
                    <input class="input" id="name" type="text" name="name" value="{{ old('name', $product->name ?? '') }}" maxlength="180" required autofocus>
                    @error('name')<span class="field-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-grid form-grid-2">
                    <div class="form-field">
                        <label class="field-label" for="category_id">Category</label>
                        <select class="select" id="category_id" name="category_id">
                            <option value="">Uncategorised</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) old('category_id', $product->category_id ?? '') === (string) $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-field">
                        <label class="field-label" for="price">Price ({{ $store['currency'] }})</label>
                        <input class="input" id="price" type="number" name="price" value="{{ old('price', $product->price ?? '') }}" min="0" step="0.01" required inputmode="decimal">
                        @error('price')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="form-field">
                    <label class="field-label" for="detail">Description</label>
                    <textarea class="textarea" id="detail" name="detail" rows="5" maxlength="5000" placeholder="Pack size, origin, or what makes this product useful.">{{ old('detail', $product->detail ?? '') }}</textarea>
                    @error('detail')<span class="field-error">{{ $message }}</span>@enderror
                </div>
            </section>

            <section class="admin-card" aria-labelledby="product-image-title">
                <div class="admin-card-head">
                    <div>
                        <h2 id="product-image-title">Product image</h2>
                        <p>Upload a square or landscape photo, or link to an existing image.</p>
                    </div>
                </div>

                <div class="image-editor">
                    <div class="image-preview">
                        <img src="{{ $editing ? $product->imageUrl() : asset('images/demo/basket.svg') }}" alt="Current product image" width="180" height="150" id="image-preview">
                    </div>
                    <div class="image-fields">
                        <div class="form-field">
                            <label class="field-label" for="image">Upload new image <span class="field-hint">JPG, PNG or WebP · max 4 MB</span></label>
                            <input class="input input-file" id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp" data-image-input>
                            @error('image')<span class="field-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-field">
                            <label class="field-label" for="image_url">Or image URL</label>
                            <input class="input" id="image_url" type="url" name="image_url" value="{{ old('image_url', ($product->image_url ?? null) && ! str_starts_with((string) $product->image_url, '/uploads/') ? $product->image_url : '') }}" maxlength="2048" placeholder="https://…">
                            @error('image_url')<span class="field-error">{{ $message }}</span>@enderror
                        </div>
                        @if($editing && $product->image_url)
                            <label class="checkbox-row">
                                <input type="checkbox" name="remove_image" value="1">
                                <span>Remove the current image</span>
                            </label>
                        @endif
                    </div>
                </div>
            </section>
        </div>

        <aside class="admin-form-aside">
            <section class="admin-card" aria-labelledby="product-publish-title">
                <div class="admin-card-head">
                    <div>
                        <h2 id="product-publish-title">Publishing</h2>
                        <p>Control visibility and stock.</p>
                    </div>
                </div>

                <div class="form-field">
                    <label class="field-label" for="stock">Stock on hand</label>
                    <input class="input" id="stock" type="number" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" min="0" max="2147483647" required inputmode="numeric">
                    @error('stock')<span class="field-error">{{ $message }}</span>@enderror
                </div>

                <input type="hidden" name="is_active" value="0">
                <label class="toggle-row">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active ?? true))>
                    <span class="toggle-ui" aria-hidden="true"></span>
                    <span><strong>Active on storefront</strong><small>Hidden products stay in the catalogue but cannot be bought.</small></span>
                </label>

                <input type="hidden" name="is_featured" value="0">
                <label class="toggle-row">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured ?? false))>
                    <span class="toggle-ui" aria-hidden="true"></span>
                    <span><strong>Feature on the home page</strong><small>Featured products appear in the staff picks shelf.</small></span>
                </label>

                <div class="admin-form-actions">
                    <button class="button button-primary button-block" type="submit">{{ $editing ? 'Save changes' : 'Publish product' }}</button>
                    <a class="button button-ghost button-block" href="{{ route('admin.products') }}">Cancel</a>
                </div>

                @if($editing)
                    <p class="admin-form-note">Need to remove this product? Use the delete action below the form.</p>
                @endif
            </section>
        </aside>
    </div>
</form>
