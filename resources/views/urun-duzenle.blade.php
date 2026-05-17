<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Ürün Düzenle</title>
</head>
<body>

    <h2>Ürünü Düzenle</h2>

    <form action="/urun-guncelle/{{ $product->id }}" method="POST">
        @csrf
        @method('PUT')

        <label>Kategori:</label>
        <select name="category_id">
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                    {{ $category->ad }}
                </option>
            @endforeach
        </select>
        <br><br>

        <label>Ürün Adı:</label>
        <input type="text" name="ad" value="{{ $product->ad }}">
        <br><br>

        <label>Fiyat:</label>
        <input type="number" name="fiyat" value="{{ $product->fiyat }}">
        <br><br>

        <label>Stok:</label>
        <input type="number" name="stok" value="{{ $product->stok }}">
        <br><br>

        <button type="submit">Güncelle</button>
    </form>

</body>
</html>