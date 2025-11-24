<x-layout>
    <x-slot:title>Katalog Sepatu</x-slot:title>

    <style>
        /* CSS untuk Tata Letak Grid Produk */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); /* Responsif */
            gap: 30px;
            padding: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }

        /* Styling untuk Setiap Kartu Produk */
        .product-card {
            display: block;
            text-decoration: none;
            color: inherit;
            background-color: #fff;
            border-radius: 4px;
            overflow: hidden;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            max-width: 380px;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .product-image-wrapper {
            width: 100%;
            height: 200px;
            overflow: hidden;
        }

        .product-image-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }

        .product-card:hover .product-image-wrapper img {
            transform: scale(1.05);
        }

        .product-details {
            padding: 15px 10px;
        }

        .product-details h2 {
            font-size: 1.1rem;
            font-weight: bold;
            margin-bottom: 5px;
            color: #333;
        }

        .product-details .brand-type {
            font-size: 0.9rem;
            color: #777;
            margin-bottom: 5px;
        }

        .product-details .price {
            font-size: 1.1rem;
            font-weight: bold;
            color: #000;
        }

        /* === FORM INPUT DI BAGIAN ATAS KANAN === */
        .top-bar {
            display: flex;
            justify-content: flex-start;
            padding: 20px 40px 0 40px;
        }

        .input-form {
            background-color: #fff;
            padding: 15px 20px;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
        }

        .input-form input[type="text"],
        .input-form input[type="number"],
        .input-form input[type="file"] {
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 0.9rem;
        }

        .input-form button {
            background-color: #222;
            color: white;
            padding: 9px 14px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .input-form button:hover {
            background-color: #444;
        }
    </style>

    <!-- === FORM INPUT DI BAGIAN ATAS kiri === -->
    <div class="top-bar">
        <form action="{{ route('shirt.index') }}" method="GET" class="input-form">
            @csrf
            <input type="text" name="search" placeholder="Search Shoes" required>
            <button type="submit">Tambah</button>
        </form>
    </div>

    <!-- === GRID PRODUK === -->
    <div class="product-grid">
        @foreach ($shirts as $shirt)
            <a href="/shirt/{{ $shirt->id }}" class="product-card">
                <div class="product-image-wrapper">
                    <img
                        src="{{ asset($shirt->image_url) ?? asset('img/nb_1.png')}}"
                        alt="{{ $shirt->name }}"
                    >
                </div>

                <div class="product-details">
                    <h2 class="mb-1">{{ $shirt->name }}</h2>
                    <div class="brand-type">
                        {{ $shirt->brand }} | {{ $shirt->type }}
                    </div>
                    <div class="price">
                        Rp {{ number_format($shirt->price ?? 450000, 0, ',', '.') }}
                    </div>
                    <p style="font-size: 0.8rem; color: #aaa; margin-top: 5px;">
                        Baru: {{ $shirt->created_at->diffForHumans() }}
                    </p>
                </div>
            </a>
        @endforeach
    </div>

</x-layout>
