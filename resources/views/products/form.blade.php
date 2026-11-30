<div>
    <label for="name">Name</label>
    <input type="text" id="name" name="name"
           value="{{ old('name', $product?->name) }}">

    <label for="description">Description</label>
    <textarea name="description" id="description" cols="30" rows="10">
        {{ old('description', $product?->description) }}
    </textarea>

    <label for="price">Price</label>
    <input type="number" name="price" id="price"
           value="{{ old('price', $product?->price) }}">

    <input type="submit" value="Save">
</div>
