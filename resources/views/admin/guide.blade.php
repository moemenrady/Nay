@extends('layouts.admin')

@section('title', 'دليل استخدام المنصة')

@section('content')
<style>
    .guide-wrap {
        direction: rtl;
        text-align: right;
        font-family: 'Cairo', 'Segoe UI', Tahoma, sans-serif;
    }
    .guide-hero {
        background: linear-gradient(135deg, #2f3e2e 0%, #556b2f 100%);
        color: #fff;
        border-radius: 16px;
        padding: 28px 32px;
        margin-bottom: 24px;
        box-shadow: 0 10px 25px rgba(47, 62, 46, 0.18);
    }
    .guide-hero h2 {
        font-weight: 700;
        margin-bottom: 8px;
    }
    .guide-hero p {
        opacity: 0.92;
        margin-bottom: 0;
        font-size: 1rem;
    }
    .cap-card {
        background: #fff;
        border: 1px solid #e9ecef;
        border-radius: 14px;
        padding: 20px;
        height: 100%;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .cap-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
    }
    .cap-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: #f1f5ec;
        color: #3d5228;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        margin-bottom: 12px;
    }
    .qa-item {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        margin-bottom: 12px;
        overflow: hidden;
    }
    .qa-question {
        width: 100%;
        background: #fff;
        border: none;
        padding: 16px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        text-align: right;
        font-weight: 600;
        font-size: 1rem;
        color: #1f2937;
        cursor: pointer;
        transition: background 0.2s ease;
    }
    .qa-question:hover {
        background: #f9fafb;
    }
    .qa-question .qa-arrow {
        transition: transform 0.25s ease;
        color: #556b2f;
        margin-right: 12px;
    }
    .qa-item.active .qa-question {
        background: #f5f8f2;
        color: #2f3e2e;
    }
    .qa-item.active .qa-arrow {
        transform: rotate(180deg);
    }
    .qa-answer {
        display: none;
        padding: 0 20px 18px 20px;
        color: #374151;
        line-height: 1.8;
        border-top: 1px solid #f0f0f0;
    }
    .qa-item.active .qa-answer {
        display: block;
    }
    .qa-badge {
        font-size: 0.75rem;
        padding: 3px 10px;
        border-radius: 999px;
        background: #eef3e8;
        color: #3d5228;
        margin-left: 8px;
        font-weight: 600;
    }
    .quick-links .btn {
        border-radius: 10px;
        margin-left: 8px;
        margin-bottom: 8px;
    }
    .code-pill {
        direction: ltr;
        display: inline-block;
        background: #f3f4f6;
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        padding: 2px 8px;
        font-family: monospace;
        font-size: 0.88rem;
        color: #111827;
    }
</style>

<div class="container-fluid guide-wrap py-2">
    {{-- Hero Banner --}}
    <div class="guide-hero">
        <h2>دليل استخدام منصة NAY Brand</h2>
        <p>مرحبًا بك في الدليل الشامل لإدارة متجر ناي. هنا ستجد شرحًا واضحًا لكل قدرات الموقع وإجابات سريعة بنظام سؤال وجواب لإدارة المنتجات، الأقسام، الألوان، الطلبات، وإعلانات Meta بكل سهولة.</p>
    </div>

    {{-- Quick Links --}}
    <div class="quick-links mb-4">
        <a href="{{ route('admin.collections.create') }}" class="btn btn-outline-success btn-sm"><i class="fa fa-layer-group ms-1"></i> الأقسام</a>
        <a href="{{ route('admin.products.create') }}" class="btn btn-outline-success btn-sm"><i class="fa fa-box ms-1"></i> المنتجات</a>
        <a href="{{ route('admin.colors.index') }}" class="btn btn-outline-success btn-sm"><i class="fa fa-palette ms-1"></i> الألوان</a>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-success btn-sm"><i class="fa fa-cart-shopping ms-1"></i> الطلبات</a>
        <a href="{{ route('admin.hero.edit') }}" class="btn btn-outline-success btn-sm"><i class="fa fa-image ms-1"></i> صورة الغلاف</a>
        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-success btn-sm"><i class="fa fa-users ms-1"></i> المستخدمون</a>
    </div>

    {{-- Platform Capabilities Section --}}
    <div class="mb-4">
        <h4 class="fw-bold mb-3" style="color:#2f3e2e;"><i class="fa fa-star ms-2"></i>قدرات المنصة وكيف تعمل؟</h4>
        <div class="row g-3">
            <div class="col-md-4 col-sm-6">
                <div class="cap-card">
                    <div class="cap-icon"><i class="fa fa-store"></i></div>
                    <h6 class="fw-bold">واجهة متجر متكاملة</h6>
                    <p class="text-muted small mb-0">تصفح سريع ومتجاوب مع الموبايل والكمبيوتر، بحث فوري عن المنتجات، عرض الأقسام، وصفحة منتج متكاملة بالصور والمقاسات.</p>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="cap-card">
                    <div class="cap-icon"><i class="fa fa-bag-shopping"></i></div>
                    <h6 class="fw-bold">سلة شراء ذكية + واتساب</h6>
                    <p class="text-muted small mb-0">يعمل المتجر للزائر بدون تسجيل دخول (Guest Cart) أو بحساب، مع حساب تلقائي للإجمالي والديبوزيت (25%) وزر تأكيد مباشر على واتساب.</p>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="cap-card">
                    <div class="cap-icon"><i class="fa fa-boxes-stacked"></i></div>
                    <h6 class="fw-bold">إدارة كاملة للمحتوى</h6>
                    <p class="text-muted small mb-0">إضافة وتعديل وحذف المنتجات والأقسام والألوان، وتحديث صورة الغلاف الرئيسية (نسخة ديسكتوب ونسخة موبايل) من لوحة التحكم بدون كود.</p>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="cap-card">
                    <div class="cap-icon"><i class="fa fa-clipboard-check"></i></div>
                    <h6 class="fw-bold">إدارة الطلبات والعملاء</h6>
                    <p class="text-muted small mb-0">استعراض كل الطلبات مع بيانات العميل والعنوان والمقاسات، وتغيير حالة الطلب بضغطة زر، بالإضافة لقائمة المستخدمين المسجلين.</p>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="cap-card">
                    <div class="cap-icon"><i class="fa fa-chart-line"></i></div>
                    <h6 class="fw-bold">Meta Pixel + Conversions API</h6>
                    <p class="text-muted small mb-0">ربط احترافي مزدوج (متصفح + سيرفر) مع Deduplication لتتبع: PageView, ViewContent, AddToCart, InitiateCheckout, Purchase بدقة عالية.</p>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="cap-card">
                    <div class="cap-icon"><i class="fa fa-table"></i></div>
                    <h6 class="fw-bold">ربط الكتالوج تلقائيًا</h6>
                    <p class="text-muted small mb-0">يوفر الموقع رابط Feed جاهز لـ Meta Commerce Manager يتحدث تلقائيًا بكل المنتجات والأسعار وحالة التوفر.</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Interactive Q&A Section --}}
    <div class="mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <h4 class="fw-bold mb-0" style="color:#2f3e2e;"><i class="fa fa-circle-question ms-2"></i>الأسئلة الشائعة (اضغط على السؤال لعرض الإجابة)</h4>
            <div>
                <button type="button" class="btn btn-sm btn-light border" onclick="toggleAllQA(true)">فتح الكل</button>
                <button type="button" class="btn btn-sm btn-light border" onclick="toggleAllQA(false)">إغلاق الكل</button>
            </div>
        </div>

        <div id="qaAccordion">
            {{-- 1 --}}
            <div class="qa-item">
                <button type="button" class="qa-question">
                    <span><span class="qa-badge">المنتجات</span> إزاي أضيف منتج جديد على الموقع؟</span>
                    <i class="fa fa-chevron-down qa-arrow"></i>
                </button>
                <div class="qa-answer">
                    <ol class="mb-0 mt-2">
                        <li>من القائمة الجانبية اضغط على <strong>Products / إضافة منتج</strong>.</li>
                        <li>اكتب اسم المنتج، السعر، واختر القسم (Collection) المناسب.</li>
                        <li>ارفع الصورة الأساسية للمنتج وصورة الـ Hover (الصورة التي تظهر عند مرور الماوس أو التصفح) وأي صور إضافية.</li>
                        <li>حدد إذا كان المنتج متاحًا أو <strong>Sold Out (نفد من المخزون)</strong>.</li>
                        <li>اضغط حفظ، وسيظهر المنتج فورًا في الموقع وفي رابط كتالوج Meta تلقائيًا.</li>
                    </ol>
                </div>
            </div>

            {{-- 2 --}}
            <div class="qa-item">
                <button type="button" class="qa-question">
                    <span><span class="qa-badge">المنتجات</span> إزاي أعدّل سعر منتج أو صوره أو أوقفه مؤقتًا (Sold Out)؟</span>
                    <i class="fa fa-chevron-down qa-arrow"></i>
                </button>
                <div class="qa-answer">
                    <ol class="mb-0 mt-2">
                        <li>افتح القسم الذي يحتوي على المنتج من <strong>Collections</strong> ثم اختر عرض منتجات القسم.</li>
                        <li>اضغط على زر <strong>تعديل (Edit)</strong> بجانب المنتج.</li>
                        <li>عدّل السعر أو الاسم أو الصور، أو فعّل خيار <strong>Sold Out</strong> لإيقاف بيعه دون حذفه.</li>
                        <li>اضغط حفظ لتطبيق التعديلات فورًا.</li>
                    </ol>
                </div>
            </div>

            {{-- 3 --}}
            <div class="qa-item">
                <button type="button" class="qa-question">
                    <span><span class="qa-badge">الأقسام</span> إزاي أضيف قسم (Collection) جديد أو أحذفه؟</span>
                    <i class="fa fa-chevron-down qa-arrow"></i>
                </button>
                <div class="qa-answer">
                    <ol class="mb-0 mt-2">
                        <li>من القائمة الجانبية ادخل على <strong>Collections</strong>.</li>
                        <li>أدخل اسم القسم وصورته واضغط إنشاء ليظهر في الصفحة الرئيسية والقوائم.</li>
                        <li>للحذف، اضغط زر الحذف بجانب القسم (تأكد أولًا أنك لا تحتاج المنتجات المرتبطة به).</li>
                    </ol>
                </div>
            </div>

            {{-- 4 --}}
            <div class="qa-item">
                <button type="button" class="qa-question">
                    <span><span class="qa-badge">الألوان</span> إزاي أضيف أو أعدّل ألوان المنتجات؟</span>
                    <i class="fa fa-chevron-down qa-arrow"></i>
                </button>
                <div class="qa-answer">
                    <ol class="mb-0 mt-2">
                        <li>من القائمة الجانبية اضغط على <strong>Colors</strong>.</li>
                        <li>اضغط <strong>Add Color</strong> وأدخل اسم اللون وكوده.</li>
                        <li>يمكنك تعديل أو حذف أي لون في أي وقت من نفس الصفحة.</li>
                    </ol>
                </div>
            </div>

            {{-- 5 --}}
            <div class="qa-item">
                <button type="button" class="qa-question">
                    <span><span class="qa-badge">الطلبات</span> إزاي أتابع الطلبات الجديدة وأغيّر حالتها؟</span>
                    <i class="fa fa-chevron-down qa-arrow"></i>
                </button>
                <div class="qa-answer">
                    <ol class="mb-0 mt-2">
                        <li>ادخل على <strong>Orders</strong> من القائمة الجانبية.</li>
                        <li>اضغط على أي طلب لعرض التفاصيل الكاملة: اسم العميل، الهاتف، العنوان، المحافظة، المنتجات، المقاسات (الطول/الوزن)، والإجمالي.</li>
                        <li>من صفحة تفاصيل الطلب يمكنك تغيير حالة الطلب (مثلاً: قيد المراجعة / تم التأكيد / تم الشحن / مكتمل / ملغي) وحفظ التغيير.</li>
                        <li>ملاحظة: الموقع يحسب تلقائيًا مبلغ الـ Deposit (25% من الإجمالي) ويظهر للعميل زر <strong>CONFIRM ON WHATSAPP</strong> لإتمام الدفع بسرعة.</li>
                    </ol>
                </div>
            </div>

            {{-- 6 --}}
            <div class="qa-item">
                <button type="button" class="qa-question">
                    <span><span class="qa-badge">التصميم</span> إزاي أغيّر صورة الغلاف الرئيسية (Banner / Hero Image)؟</span>
                    <i class="fa fa-chevron-down qa-arrow"></i>
                </button>
                <div class="qa-answer">
                    <ol class="mb-0 mt-2">
                        <li>من القائمة الجانبية اضغط على <strong>Site Cover Image</strong>.</li>
                        <li>ستجد خيارين: صورة لـ <strong>الديسكتوب (Desktop)</strong> وصورة لـ <strong>الموبايل (Mobile)</strong> حتى يظهر الموقع بأفضل شكل على كل الشاشات.</li>
                        <li>ارفع الصورة الجديدة واضغط حفظ وستتحدث الواجهة فورًا.</li>
                    </ol>
                </div>
            </div>

            {{-- 7 --}}
            <div class="qa-item">
                <button type="button" class="qa-question">
                    <span><span class="qa-badge">المستخدمون</span> إزاي أستعرض أو أحذف حسابات المستخدمين؟</span>
                    <i class="fa fa-chevron-down qa-arrow"></i>
                </button>
                <div class="qa-answer">
                    <p class="mb-0 mt-2">
                        من القائمة الجانبية أو زر <strong>المستخدمون</strong> أعلاه، يمكنك استعراض جميع الحسابات المسجلة على الموقع مع إمكانية حذف أي حساب غير مرغوب فيه.
                    </p>
                </div>
            </div>

            {{-- 8 --}}
            <div class="qa-item">
                <button type="button" class="qa-question">
                    <span><span class="qa-badge">Meta Ads</span> إزاي شغال Meta Pixel و Conversions API وإيه الأحداث المتتبعة؟</span>
                    <i class="fa fa-chevron-down qa-arrow"></i>
                </button>
                <div class="qa-answer">
                    <p class="mt-2 mb-2">الموقع مربوط بـ Meta Pixel (من المتصفح) + Conversions API (من السيرفر) مع منع التكرار (Deduplication) لتسجيل هذه الأحداث بدقة:</p>
                    <ul class="mb-0">
                        <li><span class="code-pill">PageView</span> — كل زيارة لأي صفحة في الموقع.</li>
                        <li><span class="code-pill">ViewContent</span> — عند فتح صفحة أي منتج (مع رقم المنتج وسعره).</li>
                        <li><span class="code-pill">AddToCart</span> — عند إضافة منتج إلى السلة.</li>
                        <li><span class="code-pill">InitiateCheckout</span> — عند دخول العميل لصفحة إتمام الطلب.</li>
                        <li><span class="code-pill">Purchase</span> — عند إرسال الطلب بنجاح (مع بيانات العميل مشفّرة SHA-256 وقيمة الطلب).</li>
                    </ul>
                </div>
            </div>

            {{-- 9 --}}
            <div class="qa-item">
                <button type="button" class="qa-question">
                    <span><span class="qa-badge">Meta Catalog</span> إزاي أربط الكتالوج بإعلانات فيسبوك وإنستجرام؟</span>
                    <i class="fa fa-chevron-down qa-arrow"></i>
                </button>
                <div class="qa-answer">
                    <ol class="mb-0 mt-2">
                        <li>افتح <strong>Meta Commerce Manager</strong> وادخل على الـ Catalog الخاص بالبراند.</li>
                        <li>اختر <strong>Data Sources &rarr; Data Feed &rarr; Scheduled Feed</strong>.</li>
                        <li>ضع رابط التغذية التالي:<br>
                            <span class="code-pill mt-1">{{ url('/meta-catalog.csv') }}</span>
                        </li>
                        <li>اختر التحديث التلقائي (يومي أو كل ساعة)، وكده أي منتج تضيفه أو تعدّل سعره في الموقع هيسمّع في الكتالوج تلقائيًا وبنفس رقم الـ ID المرتبط بالـ Pixel.</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.qa-question').forEach(function (btn) {
        btn.addEventListener('click', function () {
            btn.closest('.qa-item').classList.toggle('active');
        });
    });

    function toggleAllQA(open) {
        document.querySelectorAll('.qa-item').forEach(function (item) {
            if (open) {
                item.classList.add('active');
            } else {
                item.classList.remove('active');
            }
        });
    }
</script>
@endsection
