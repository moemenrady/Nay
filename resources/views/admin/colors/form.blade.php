@extends('layouts.admin')

@section('content')
<style>
    :root {
        --bg-soft: #f6f5f2;
        --text-main: #0f172a;
        --olive-dark: #0f172a; /* تم استخدامه بناء على طلبك */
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
        max-width: 800px;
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
        box-shadow: 0 0 0 3px rgba(15, 23, 42, 0.1);
    }

    .color-picker-wrapper {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    input[type="color"] {
        -webkit-appearance: none;
        border: none;
        width: 50px;
        height: 50px;
        border-radius: 8px;
        cursor: pointer;
        padding: 0;
        background: none;
    }

    input[type="color"]::-webkit-color-swatch-wrapper {
        padding: 0;
    }

    input[type="color"]::-webkit-color-swatch {
        border: 2px solid var(--sage);
        border-radius: 8px;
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

    @media (max-width: 768px) {
        .form-container {
            padding: 20px;
            margin: 20px 15px;
        }
        .form-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="container">
    <div class="form-container">
        <h2 class="page-title">{{ isset($color) ? 'تعديل اللون' : 'إضافة لون جديد' }}</h2>

        <form action="{{ isset($color) ? route('admin.colors.update', $color->id) : route('admin.colors.store') }}" method="POST">
            @csrf
            @if(isset($color))
                @method('PUT')
            @endif

            <div class="form-grid">
                <div class="form-group full-width">
                    <label>اسم اللون (مثل: أسود كلاسيك)</label>
                    <input type="text" name="name" class="form-control" placeholder="أدخل اسم اللون" value="{{ old('name', $color->name ?? '') }}" required>
                </div>

                <div class="form-group full-width">
                    <label>درجة اللون (Hex)</label>
                    <div class="color-picker-wrapper">
                        <input type="color" name="hex" id="hexColorPicker" value="{{ old('hex', $color->hex ?? '#000000') }}" required>
                        <input type="text" id="hexTextInput" class="form-control" style="flex-grow: 1;" placeholder="#000000" value="{{ old('hex', $color->hex ?? '#000000') }}" readonly>
                    </div>
                </div>

                <div class="form-group full-width" style="border-top: 1px solid var(--cream); padding-top: 20px;">
                    <label style="margin-bottom: 15px; display: block;">مواصفات Lab الدقيقة (اختياري)</label>
                    <div class="form-grid">
                        <div class="form-group" style="margin-bottom: 0;">
                            <label>Lab L</label>
                            <input type="number" name="lab_l" class="form-control" step="any" placeholder="0" value="{{ old('lab_l', $color->lab_l ?? '') }}">
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label>Lab A</label>
                            <input type="number" name="lab_a" class="form-control" step="any" placeholder="0" value="{{ old('lab_a', $color->lab_a ?? '') }}">
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label>Lab B</label>
                            <input type="number" name="lab_b" class="form-control" step="any" placeholder="0" value="{{ old('lab_b', $color->lab_b ?? '') }}">
                        </div>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn-submit">{{ isset($color) ? 'حفظ التعديلات' : 'إضافة اللون' }}</button>
        </form>
    </div>
</div>

<script>
    // ربط اختيار اللون البصري بحقل النص للتأكيد البصري للمستخدم
    const colorPicker = document.getElementById('hexColorPicker');
    const textInput = document.getElementById('hexTextInput');

    colorPicker.addEventListener('input', function() {
        textInput.value = this.value;
    });
</script>
@endsection