@extends('layouts.admin')

@section('content')

    {{-- HEADER --}}
    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('admin.products.index') }}"
            class="p-2 bg-white rounded-xl border border-gray-200 shadow-sm hover:bg-gray-50 transition">
            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-black text-gray-800">✏️ Edit Produk</h1>
            <p class="text-gray-500 text-sm">Ubah data produk <span class="font-semibold">{{ $product->name }}</span></p>
        </div>
    </div>

    {{-- Error Message --}}
    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 p-4 mb-6 rounded-xl">
            <ul class="list-disc pl-5 text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM INPUT --}}
    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data"
        class="max-w-2xl">
        @csrf
        @method('PUT')

        <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 space-y-6">

            {{-- Nama Produk --}}
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Nama Produk</label>
                <input type="text" name="name"
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition"
                    placeholder="Contoh: Kopi Susu Aren" value="{{ old('name', $product->name) }}" required>
            </div>

            {{-- Harga --}}
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Harga Jual (Rp)</label>
                <div class="relative">
                    <span class="absolute left-4 top-3.5 text-gray-400 font-medium">Rp</span>
                    <input type="number" name="price"
                        class="w-full border border-gray-200 rounded-xl pl-12 pr-4 py-3 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition"
                        placeholder="25000" value="{{ old('price', $product->price) }}" required>
                </div>
            </div>

            {{-- Stok --}}
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Stok Produk (pcs)</label>
                <input type="number" name="stock" min="0"
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition"
                    placeholder="100" value="{{ old('stock', $product->stock) }}" required>
            </div>

            {{-- Kategori --}}
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Kategori</label>
                <select name="category_id"
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 bg-white focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition">
                    <option value="">-- Tanpa Kategori --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->icon }} {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Foto --}}
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Foto Produk</label>
                @if($product->image)
                    <div class="mb-3 relative">
                        <img src="{{ asset('storage/' . $product->image) }}"
                            class="w-full h-32 object-cover rounded-xl border border-gray-200">
                        <span class="absolute top-2 left-2 bg-black/50 text-white text-xs px-2 py-1 rounded-lg">Foto
                            saat ini</span>
                    </div>
                @endif
                <input type="file" name="image" accept="image/*"
                    class="w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-amber-50 file:text-amber-700 hover:file:bg-amber-100 cursor-pointer border border-gray-200 rounded-xl">
                <p class="text-xs text-gray-400 mt-2">Format: JPG, PNG. Max: 2MB. Kosongkan jika tidak ingin mengubah.</p>
            </div>

            {{-- Tombol Submit --}}
            <div class="flex gap-3 pt-4">
                <button type="submit"
                    class="flex-1 bg-amber-500 hover:bg-amber-600 text-white font-bold py-3 px-6 rounded-xl transition">
                    ✨ Update Produk
                </button>
                <a href="{{ route('admin.products.index') }}"
                    class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold py-3 px-6 rounded-xl transition text-center">
                    Batal
                </a>
            </div>
        </div>
    </form>

@endsection