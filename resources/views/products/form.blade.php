@props(['product' => null, 'categories' => []])

<form method="POST" action="{{ $product ? route('products.update', $product) : route('products.store') }}">
    @csrf
    @if($product)
        @method('PUT')
    @endif

    <x-input name="name" label="Name" :value="$product->name ?? ''" />
    <x-input name="price" label="Price" type="number" :value="$product->price ?? ''" />

    <div class="form-group">
        <label for="category_id">Category</label>
        <select name="category_id" id="category_id" class="form-control">
            @foreach($categories as $c)
                <option value="{{ $c->id }}" {{ (isset($product) && $product->category_id == $c->id) ? 'selected' : '' }}>
                    {{ $c->name }}</option>
            @endforeach
        </select>
        @error('category_id')<small class="text-danger">{{ $message }}</small>@enderror
    </div>

    <x-input name="stock" label="Stock" type="number" :value="$product->stock ?? 0" />

    <div class="form-group">
        <button class="btn btn-primary" type="submit">Save</button>
        <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancel</a>
    </div>
</form>