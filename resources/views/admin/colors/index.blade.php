@extends('layouts.admin')

@section('content')
    <style>
        /* نفس متغيرات الألوان السابقة */
        :root {
            --bg-soft: #f6f5f2;
            --text-main: #0f172a;
            --olive-dark: #0f172a;
            --sage: #8a9a86;
            --cream: #e6e4df;
            --error-muted: #d9534f;
        }

        .list-container {
            background: #fff;
            padding: 40px;
            max-width: 1000px;
            margin: 40px auto;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }

        .header-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .page-title {
            color: var(--olive-dark);
            font-size: 2rem;
            margin: 0;
        }

        .btn-add {
            background: var(--sage);
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-add:hover {
            background: var(--olive-dark);
        }

        /* Table Styles */
        .table-responsive {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 15px;
            text-align: right;
            border-bottom: 1px solid var(--cream);
        }

        th {
            color: var(--sage);
            font-weight: bold;
        }

        .color-preview {
            display: inline-block;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            border: 1px solid var(--cream);
            vertical-align: middle;
            margin-left: 10px;
        }

        .action-btns {
            display: flex;
            gap: 10px;
        }

        .btn-edit {
            color: var(--olive-dark);
            text-decoration: none;
            font-weight: bold;
        }

        .btn-delete {
            color: var(--error-muted);
            background: none;
            border: none;
            cursor: pointer;
            font-weight: bold;
            padding: 0;
        }

        @media (max-width: 768px) {
            .list-container {
                padding: 20px;
                margin: 20px 15px;
            }

            .header-actions {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }
        }
    </style>

    <div class="container">
        <div class="list-container">
            @if (session('success'))
                <div
                    style="background: var(--sage); color: #fff; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center;">
                    {{ session('success') }}
                </div>
            @endif

            <div class="header-actions">
                <h2 class="page-title">إدارة الألوان</h2>
                <a href="{{ route('admin.colors.create') }}" class="btn-add">+ إضافة لون جديد</a>
            </div>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>اللون</th>
                            <th>الاسم</th>
                            <th>كود Hex</th>
                            <th>Lab (L, a, b)</th>
                            <th>إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($colors as $color)
                            <tr>
                                <td>
                                    <span class="color-preview" style="background-color: {{ $color->hex }}"></span>
                                </td>
                                <td>{{ $color->name }}</td>
                                <td dir="ltr" style="text-align: right;">{{ $color->hex }}</td>
                                <td dir="ltr" style="text-align: right;">
                                    {{ $color->lab_l ?? '-' }}, {{ $color->lab_a ?? '-' }}, {{ $color->lab_b ?? '-' }}
                                </td>
                                <td>
                                    <div class="action-btns">
                                        <a href="{{ route('admin.colors.edit', $color->id) }}" class="btn-edit">تعديل</a>
                                        <form action="{{ route('admin.colors.destroy', $color->id) }}" method="POST"
                                            onsubmit="return confirm('هل أنت متأكد من الحذف؟');" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-delete">حذف</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align: center; color: var(--sage);">لا توجد ألوان مضافة حتى
                                    الآن.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
