@extends('layouts.admin')

@section('content')
    <style>
        :root {
            --bg-soft: #f6f5f2;
            --text-main: #0f172a;
            --olive-dark: #0f172a;
            --sage: #8a9a86;
            --cream: #e6e4df;
            --error-muted: #d9534f;
        }

        body {
            background-color: var(--bg-soft);
            color: var(--text-main);
            font-family: sans-serif;
        }

        .form-container {
            background: #fff;
            padding: 40px;
            max-width: 1000px;
            margin: 40px auto;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }

        .page-title {
            color: var(--olive-dark);
            font-size: 2rem;
            margin-bottom: 30px;
            text-align: center;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-bottom: 20px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-group label {
            font-weight: bold;
            color: var(--olive-dark);
            font-size: 0.95rem;
        }

        .form-control {
            padding: 14px;
            border: 1px solid var(--sage);
            border-radius: 8px;
            background: var(--bg-soft);
            color: var(--text-main);
            font-size: 1rem;
            transition: 0.3s;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--olive-dark);
            box-shadow: 0 0 0 3px rgba(53, 125, 115, 0.1);
        }

        /* تنسيق رفع الصور */
        input[type="file"] {
            padding: 10px;
            background: #fff;
            cursor: pointer;
        }

        .main-img-preview {
            margin-top: 15px;
            width: 150px;
            height: 150px;
            border-radius: 8px;
            object-fit: cover;
            border: 2px dashed var(--sage);
            display: none;
            /* يظهر فقط عند اختيار صورة */
        }

        /* شبكة معاينة الصور المتعددة */
        .gallery-preview-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }

        .gallery-card {
            background: var(--bg-soft);
            padding: 10px;
            border-radius: 8px;
            border: 1px solid var(--cream);
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .gallery-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 6px;
        }

        .gallery-card select {
            width: 100%;
            padding: 8px;
            border: 1px solid var(--sage);
            border-radius: 6px;
            background: #fff;
            color: var(--olive-dark);
            font-weight: bold;
            cursor: pointer;
        }

        .btn-submit {
            background: var(--olive-dark);
            color: white;
            border: none;
            padding: 16px 30px;
            font-size: 1.1rem;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
            width: 100%;
            margin-top: 20px;
            text-transform: uppercase;
        }

        .btn-submit:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }

        /* Responsive Mobile */
        @media (max-width: 768px) {
            .form-container {
                padding: 20px;
                margin: 20px 15px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .gallery-preview-grid {
                grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
            }
        }
    </style>
    <div class="container">
        <div class="form-container">
            <h2 class="page-title">إضافة منتج جديد</h2>

            @if (session('success'))
                <div
                    style="background: var(--sage); color: #fff; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center;">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div
                    style="background: var(--error-muted); color: #fff; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center;">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div
                    style="background: #fde8e8; color: #9b1c1c; border: 1px solid #f8b4b4; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                    <ul style="margin: 0; padding-inline-start: 20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-grid">
                    <div class="form-group">
                        <label>اسم المنتج</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="أدخل اسم المنتج" required>
                    </div>

                    <div class="form-group">
                        <label>السعر (ج.م)</label>
                        <input type="number" name="price" class="form-control" value="{{ old('price') }}" placeholder="0.00" step="0.01"
                            required>
                    </div>

                    <div class="form-group full-width">
                        <label>المجموعة (Collection)</label>
                        @php($selectedCollection = old('collection_id', request('collection_id')))
                        <select name="collection_id" class="form-control" required>
                            <option value="" disabled {{ $selectedCollection ? '' : 'selected' }}>-- اختر المجموعة --</option>
                            @foreach ($collections as $collection)
                                <option value="{{ $collection->id }}" {{ (string) $selectedCollection === (string) $collection->id ? 'selected' : '' }}>
                                    {{ $collection->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group full-width" style="border-top: 1px solid var(--cream); padding-top: 20px;">
                        <label>الصورة الأساسية للمنتج</label>
                        <input type="file" name="image" class="form-control" accept="image/*" id="mainImageInput"
                            required>
                        <img id="mainImagePreview" class="main-img-preview" alt="Preview">
                    </div>

                    <div class="form-group full-width" style="border-top: 1px solid var(--cream); padding-top: 20px;">
                        <label>صور المنتج (متعددة) - اختر الصور لتعيين لون لكل منها</label>
                        <input type="file" name="images[]" class="form-control" multiple accept="image/*"
                            id="galleryImagesInput">

                        <div id="galleryPreviewContainer" class="gallery-preview-grid"></div>
                    </div>
                </div>

                <button type="submit" class="btn-submit">حفظ المنتج</button>
            </form>
        </div>
    </div>

    <script>
        // --- 1. معاينة الصورة الرئيسية ---
        document.getElementById('mainImageInput').addEventListener('change', function(event) {
            const file = event.target.files[0];
            const preview = document.getElementById('mainImagePreview');

            if (file) {
                preview.src = URL.createObjectURL(file);
                preview.style.display = 'block';
            } else {
                preview.style.display = 'none';
                preview.src = '';
            }
        });

        // --- 2. معاينة الصور المتعددة وتوليد حقول إدخال النص للون ---
        document.getElementById('galleryImagesInput').addEventListener('change', function(event) {
            const container = document.getElementById('galleryPreviewContainer');
            container.innerHTML = ''; // تفريغ الحاوية في كل مرة يتم فيها اختيار صور جديدة
            const files = event.target.files;

            Array.from(files).forEach((file, index) => {
                // إنشاء كارت (Card) لكل صورة
                const card = document.createElement('div');
                card.className = 'gallery-card';

                // إنشاء عنصر الصورة (Preview)
                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);

                // إنشاء حقل إدخال نصي (Input Text) بدلاً من القائمة المنسدلة
                const colorInput = document.createElement('input');
                colorInput.type = 'text';
                colorInput.name = `image_colors[${index}]`;
                colorInput.className = 'form-control'; // استخدام نفس كلاس التنسيق الخاص بك
                colorInput.placeholder = 'اكتب اسم اللون (مثال: أحمر، Red)';
                colorInput.style.padding = '8px'; // تعديل بسيط ليناسب الكارت
                colorInput.required = true; // إجبار الإدمن على كتابة لون لكل صورة

                // تجميع العناصر داخل الكارت
                card.appendChild(img);
                card.appendChild(colorInput);

                // إضافة الكارت للحاوية
                container.appendChild(card);
            });
        });
    </script>
@endsection
