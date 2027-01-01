@extends('layouts.admin')

@section('content')
    <div class="product-edit-page">

        @if (session('success'))
            <div class="alert-success-custom">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger" style="border-radius: 10px; margin-bottom: 15px;">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger" style="border-radius: 10px; margin-bottom: 15px;">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card-product">

            <div class="page-header">
                <h2>تعديل المنتج</h2>
                <span>#{{ $product->id }}</span>
            </div>

            <form id="productForm" action="{{ route('admin.products.update', $product->id) }}" method="POST"
                enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="grid">

                    <div class="field">
                        <label>اسم المنتج</label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}" required>
                    </div>

                    <div class="field">
                        <label>السعر</label>
                        <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}"
                            required>
                    </div>

                    <div class="field">
                        <label>الكوليكشن</label>
                        <select name="collection_id">
                            @foreach ($collections as $collection)
                                <option value="{{ $collection->id }}"
                                    {{ $collection->id == $product->collection_id ? 'selected' : '' }}>
                                    {{ $collection->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field checkbox-field" style="justify-content: center;">
                        <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                            <input type="checkbox" name="sold_out" value="1" {{ $product->sold_out ? 'checked' : '' }}
                                style="width: 20px; height: 20px;">
                            المنتج غير متوفر
                        </label>
                    </div>

                </div>

                {{-- الصورة الرئيسية --}}
                <div class="section-card">
                    <h4>الصورة الرئيسية</h4>
                    <div class="main-image-wrapper">
                        <img id="mainPreview" src="{{ asset('products/' . $product->image) }}" alt="main image">
                    </div>

                    <input type="file" name="image" id="mainImageInput" accept="image/*">
                </div>

                {{-- الصور الحالية --}}
                <div class="section-card">
                    <h4>صور المنتج الحالية</h4>

                    <div class="gallery">
                        @forelse($product->images as $image)
                            <div class="gallery-item">
                                <img src="{{ asset('products/' . $image->image) }}" alt="product image">

                                <div class="color-display">
                                    اللون: <strong>{{ $image->color_name ?? 'غير محدد' }}</strong>
                                </div>

                                <label class="delete-label">
                                    <input type="checkbox" name="deleted_images[]" value="{{ $image->id }}">
                                    حذف الصورة
                                </label>
                            </div>
                        @empty
                            <div class="empty-state">
                                لا يوجد صور إضافية
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- إضافة صور جديدة --}}
                <div class="section-card">
                    <h4>إضافة صور جديدة</h4>
                    <p style="font-size: 13px; color: #666; margin-bottom: 15px;">اختر الصور واكتب اسم اللون لكل صورة جديدة.
                    </p>
                    <input type="file" name="images[]" id="galleryInput" multiple accept="image/*">

                    <div id="previewContainer" class="gallery preview-gallery" style="margin-top: 15px;"></div>
                </div>

                <button type="submit" class="save-btn">
                    حفظ التعديلات
                </button>

            </form>

        </div>

    </div>

    <div id="loadingOverlay">
        <div class="loader"></div>
        <p>جاري حفظ التعديلات...</p>
    </div>

    <style>
        .product-edit-page {
            max-width: 1200px;
            margin: auto;
            padding: 20px;
        }

        .card-product {
            background: #fff;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .08);
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
        }

        .field {
            display: flex;
            flex-direction: column;
        }

        .field label {
            margin-bottom: 8px;
            font-weight: 600;
        }

        .field input[type="text"],
        .field input[type="number"],
        .field select {
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 10px;
        }

        .section-card {
            margin-top: 25px;
            padding: 20px;
            border: 1px solid #eee;
            border-radius: 15px;
        }

        .main-image-wrapper {
            margin-bottom: 15px;
        }

        .main-image-wrapper img {
            width: 220px;
            height: 220px;
            object-fit: cover;
            border-radius: 15px;
        }

        .gallery {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 15px;
        }

        .gallery-item {
            border: 1px solid #eee;
            border-radius: 15px;
            overflow: hidden;
            background: #fafafa;
            display: flex;
            flex-direction: column;
        }

        .gallery-item img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .color-display {
            text-align: center;
            padding: 10px;
            font-size: 14px;
            background: #f3f4ef;
            border-bottom: 1px solid #ddd;
            color: #333;
        }

        .delete-label {
            display: block;
            padding: 10px;
            text-align: center;
            cursor: pointer;
            color: #d9534f;
            font-weight: bold;
        }

        .new-color-input {
            width: 90%;
            margin: 10px auto;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 8px;
            text-align: center;
        }

        .save-btn {
            margin-top: 25px;
            width: 100%;
            border: none;
            padding: 14px;
            border-radius: 12px;
            cursor: pointer;
            background: #111827;
            color: white;
            font-size: 16px;
            font-weight: bold;
        }

        .alert-success-custom {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 15px;
        }

        #loadingOverlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .6);
            display: none;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            z-index: 99999;
        }

        .loader {
            width: 55px;
            height: 55px;
            border: 4px solid rgba(255, 255, 255, .2);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        #loadingOverlay p {
            color: white;
            margin-top: 15px;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        @media(max-width:768px) {
            .main-image-wrapper img {
                width: 100%;
                height: auto;
            }

            .gallery {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>

    <script>
        document.getElementById('productForm').addEventListener('submit', function() {
            document.getElementById('loadingOverlay').style.display = 'flex';
        });

        document.getElementById('mainImageInput').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                document.getElementById('mainPreview').src = URL.createObjectURL(file);
            }
        });

        // تحديث الجافاسكريبت لإنشاء حقل لون لكل صورة جديدة يتم اختيارها
        document.getElementById('galleryInput').addEventListener('change', function(e) {
            const container = document.getElementById('previewContainer');
            container.innerHTML = '';

            Array.from(e.target.files).forEach((file, index) => {
                // إنشاء حاوية للصورة
                const wrapper = document.createElement('div');
                wrapper.className = 'gallery-item';

                // إنشاء الصورة
                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);

                // إنشاء حقل إدخال اللون
                const colorInput = document.createElement('input');
                colorInput.type = 'text';
                colorInput.name = `image_colors[${index}]`; // ربط الإندكس بالباك إند
                colorInput.className = 'new-color-input';
                colorInput.placeholder = 'اسم اللون...';
                colorInput.required = true;

                // دمج العناصر في الحاوية
                wrapper.appendChild(img);
                wrapper.appendChild(colorInput);
                container.appendChild(wrapper);
            });
        });
    </script>
@endsection
