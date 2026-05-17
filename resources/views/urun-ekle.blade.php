<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>E-Ticaret Projesi</title>
    <style>
        .hata-kutusu{
            color:red; border:1px solid red; padding:10px; margin-bottom: 20px;
        }
        .form{margin-bottom:15px;}
        label {display: block; font-weight: bold;}
    </style>
</head>
<body>
    <h1>Yeni Ürün Ekle</h1>
    @if ($errors->any())
        <div class="hata-kutusu">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="/urun-ekle" method="POST">
        @csrf
        <div class="form-grup">
            
            <label>Kategori Seçin:</label>
<select name="category_id">
    <option value="">Seçiniz</option>
    @foreach($categories as $category)
        <option value="{{ $category->id }}">{{ $category->ad }}</option>
    @endforeach
</select>
        </div>
        <div class="form-grup">
            <label for="ad">Ürün Adı:</label>
            <input type="text" name="ad" id="ad">
        </div>
        <div class="form-grup">
            <label for="fiyat">Ürün Fiyatı:</label>
            <input type="text" name="fiyat" id="fiyat">
        </div>
        <div class="form-grup">
            <label for="stok">Ürün Stok Sayısı:</label>
            <input type="number" name="stok" id="stok">
        </div>
        
            <button type="submit">Ürün Ekle</button>
        
    </form>
    <hr> <h2>Ürün Listesi</h2>
    <table border="1">
    <thead>
        <tr>
            <th>Ürün Adı</th>
            <th>Kategori</th>
            <th>Fiyat</th>
            <th>Stok</th>
            <th>İşlemler</th>
        </tr>

    </thead>
    <tbody>
        @foreach($products as $product)
        <tr>
            <td>{{ $product->ad }}</td>
            <td>{{ $product->category->ad }}</td>
            <td>{{ $product->fiyat }}</td>
            <td>{{ $product->stok }}</td>
            <td>
                <a href="/urun-duzenle/{{ $product->id }}">Düzenle</a>
                <br><br>
                <form action="/urun-sil/{{$product->id}}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit">Sil</button>

            </form>
            </td>
        </tr>
        @endforeach
    </tbody>
    </table>
        
    
</body>
</html>