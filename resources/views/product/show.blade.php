@extends('layouts.app')

@section('title', $product->name)

@section('style')
    <style>
        :root {
            --bg-soft: #f6f5f2;
            --text-main: #2f3e2f;
            --olive-dark: #2f3e2f;
            --sage: #8a9a86;
            --cream: #e6e4df;
            --error-muted: #d9534f;
        }

        body {
            background-color: var(--bg-soft);
            color: var(--text-main);
            font-family: sans-serif;
        }

        .product-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            padding: 40px;
            max-width: 1200px;
            margin: auto;
        }

        /* Nav */
        .back-nav {
            max-width: 1200px;
            margin: 20px auto 0;
            padding: 0 40px;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            color: var(--olive-dark);
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-back:hover {
            opacity: 0.7;
        }

        /* Product Gallery */
        .product-gallery {
            display: flex;
            gap: 15px;
            height: 500px;
        }

        .thumbnail-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
            overflow-y: auto;
            padding-right: 5px;
        }

        .thumbnail-list::-webkit-scrollbar {
            width: 5px;
            height: 5px;
        }

        .thumbnail-list::-webkit-scrollbar-thumb {
            background: var(--cream);
            border-radius: 5px;
        }

        .thumbnail-list img {
            width: 70px;
            height: 90px;
            object-fit: cover;
            cursor: pointer;
            border: 2px solid transparent;
            transition: 0.3s;
            flex-shrink: 0;
        }

        .thumbnail-list img.active {
            border-color: var(--olive-dark);
            opacity: 1;
        }

        .thumbnail-list img:not(.active) {
            opacity: 0.7;
        }

        .thumbnail-list img:hover {
            opacity: 1;
        }

        .main-image-container {
            flex-grow: 1;
            position: relative;
            overflow: hidden;
            background: #fff;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--cream);
        }

        .main-image-container img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            transition: transform 0.3s ease;
            cursor: zoom-in;
        }

        /* Product Details */
        .product-details {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .product-details h1 {
            font-size: 2.5rem;
            color: var(--olive-dark);
            margin: 0;
        }

        .price-section {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--sage);
        }

        /* --- تنسيق عرض اللون --- */
        .color-display {
            font-size: 1.1rem;
            color: var(--text-main);
            background: #fff;
            padding: 10px 15px;
            border: 1px solid var(--cream);
            border-radius: 8px;
            display: inline-block;
            width: fit-content;
        }

        .color-display span {
            font-weight: bold;
            color: var(--olive-dark);
        }

        .quantity-wrapper {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-top: 10px;
        }

        .qty-btn {
            background: var(--olive-dark);
            color: white;
            border: none;
            width: 35px;
            height: 35px;
            cursor: pointer;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        #quantity {
            width: 50px;
            text-align: center;
            border: 1px solid var(--sage);
            background: transparent;
            font-weight: bold;
            height: 35px;
        }

        .btn-action {
            padding: 15px;
            border: none;
            cursor: pointer;
            font-weight: bold;
            text-transform: uppercase;
            transition: 0.3s;
        }

        .btn-add {
            background: var(--cream);
            color: var(--olive-dark);
            border: 1px solid var(--olive-dark);
        }

        .btn-buy {
            background: var(--olive-dark);
            color: white;
        }

        .btn-action:hover {
            opacity: 0.8;
        }

        /* Modal Styling */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            padding: 30px;
            background-color: #fff;
            border-radius: 12px;
            max-width: 400px;
            margin: auto;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            position: relative;
            top: 50%;
            transform: translateY(-50%);
        }

        .modal-title {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 15px;
            color: var(--olive-dark);
        }

        .modal-text {
            font-size: 16px;
            margin-bottom: 20px;
            color: #666;
        }

        .modal-content input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid var(--sage);
            border-radius: 5px;
            box-sizing: border-box;
        }

        /* Responsive Mobile */
        @media (max-width: 768px) {
            .product-container {
                grid-template-columns: 1fr;
                padding: 15px;
                gap: 20px;
            }

            .back-nav {
                padding: 0 15px;
            }

            .product-gallery {
                flex-direction: column-reverse;
                height: auto;
            }

            .thumbnail-list {
                flex-direction: row;
                overflow-x: auto;
                overflow-y: hidden;
                padding-right: 0;
                padding-bottom: 5px;
            }

            .main-image-container {
                height: 350px;
            }
        }
    </style>
@endsection

@section('content')
    <div class="back-nav">
        <a href="javascript:history.back()" class="btn-back">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
            Back
        </a>
    </div>

    <div class="product-container">

        <div class="product-gallery">
            <div class="thumbnail-list">
                <img src="{{ asset('products/' . $product->image) }}" onclick="changeMainImage(this)" class="active"
                    data-color="Main / الأساسي">

                @if ($product->images)
                    @foreach ($product->images as $img)
                        <img src="{{ asset('products/' . $img->image) }}" onclick="changeMainImage(this)"
                            data-color="{{ $img->color_name ?? 'بدون لون' }}">
                    @endforeach
                @endif
            </div>

            <div class="main-image-container" id="zoom-container">
                <img id="main-product-img" src="{{ asset('products/' . $product->image) }}" alt="{{ $product->name }}">
            </div>
        </div>

        <div class="product-details">
            <h1>{{ $product->name }}</h1>

            <div class="price-section">
                LE <span id="totalPrice">{{ number_format($product->price, 2) }}</span>
            </div>

            <div class="color-display">
                Color: <span id="currentColorText">Main / الأساسي</span>
            </div>

            @if ($product->description)
                <div style="color: #666; line-height: 1.6;">
                    {{ $product->description }}
                </div>
            @endif

            <div class="quantity-wrapper">
                <button class="qty-btn" onclick="updateQty(-1)">-</button>
                <input type="number" id="quantity" value="1" readonly>
                <button class="qty-btn" onclick="updateQty(1)">+</button>
            </div>

            <button class="btn-action btn-add" onclick="openModal('cart')">Add To Cart</button>
            <button class="btn-action btn-buy" onclick="openModal('buy')">Buy It Now</button>
        </div>
    </div>

    <div id="sizeModal" class="modal">
        <div class="modal-content">
            <h3 class="modal-title">Measurement Details</h3>
            <p class="modal-text">Please enter your height and weight to continue</p>

            <input type="number" id="height" placeholder="Height (cm)" required>
            <input type="number" id="weight" placeholder="Weight (kg)" required>
            <input type="hidden" id="productId" value="{{ $product->id }}">

            <button class="btn-action btn-buy" style="width:100%; margin-top: 15px;" id="modalConfirmBtn">Confirm</button>
            <button onclick="closeModal()"
                style="margin-top:15px; border:none; background:none; cursor:pointer; color:var(--error-muted); font-weight: bold;">Cancel</button>
        </div>
    </div>

    <script>
        const basePrice = {{ $product->price }};
        let currentAction = '';

        // Zoom Logic
        const container = document.getElementById('zoom-container');
        const img = document.getElementById('main-product-img');

        container.addEventListener('mousemove', (e) => {
            const x = e.clientX - container.getBoundingClientRect().left;
            const y = e.clientY - container.getBoundingClientRect().top;
            img.style.transformOrigin = `${x}px ${y}px`;
            img.style.transform = "scale(2)";
        });

        container.addEventListener('mouseleave', () => {
            img.style.transform = "scale(1)";
        });

        // Gallery & Color Logic
        function changeMainImage(element) {
            // تغيير الصورة الرئيسية
            img.src = element.src;

            // تغيير نص اللون المعروض بناءً على data-color
            const colorName = element.getAttribute('data-color');
            document.getElementById('currentColorText').textContent = colorName;

            // تحديث الكلاس active للصورة المحددة
            document.querySelectorAll('.thumbnail-list img').forEach(i => i.classList.remove('active'));
            element.classList.add('active');
        }

        // Modal Logic
        function openModal(action) {
            currentAction = action;
            document.getElementById('sizeModal').style.display = 'flex'; // Use flex to match your align-items center
        }

        function closeModal() {
            document.getElementById('sizeModal').style.display = 'none';
        }

        // Quantity Logic
        function updateQty(val) {
            const qtyInput = document.getElementById('quantity');
            const priceEl = document.getElementById('totalPrice');

            let qty = parseInt(qtyInput.value);
            qty = Math.max(1, qty + val);
            qtyInput.value = qty;

            const total = basePrice * qty;
            priceEl.textContent = total.toFixed(2);
        }

        // API Submission
        document.getElementById('modalConfirmBtn').onclick = function() {
            const height = document.getElementById('height').value;
            const weight = document.getElementById('weight').value;
            const qty = document.getElementById('quantity').value;
            const productId = document.getElementById('productId').value;
            // يمكنك أيضاً إرسال اللون المختار إذا أردت مع الطلب
            const selectedColor = document.getElementById('currentColorText').textContent;

            if (!height || !weight) return alert("Please enter your height and weight");

            const payload = {
                product_id: productId,
                quantity: qty,
                options: {
                    height: height,
                    weight: weight,
                    color: selectedColor // تم إضافة اللون المختار للطلب
                }
            };

            const url = currentAction === 'buy' ? '/cart/buy-product' : '/cart/api-add';

            const confirmBtn = document.getElementById('modalConfirmBtn');
            const originalText = confirmBtn.innerText;
            confirmBtn.innerText = "Processing...";
            confirmBtn.disabled = true;

            fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(payload)
                })
                .then(res => currentAction === 'buy' ? window.location.href = "/checkout" : res.json())
                .then(data => {
                    if (currentAction === 'cart') {
                        if (data && data.meta_event && typeof window.metaTrack === 'function') {
                            window.metaTrack('AddToCart', {
                                content_ids: data.meta_event.content_ids,
                                content_type: data.meta_event.content_type,
                                content_name: data.meta_event.content_name,
                                value: data.meta_event.value,
                                currency: data.meta_event.currency,
                                num_items: data.meta_event.num_items
                            }, data.meta_event.event_id);
                        }
                        setTimeout(function() {
                            window.location.href = "{{ route('cart.index') }}";
                        }, 150);
                    }
                })
                .catch(err => {
                    console.error(err);
                    alert("حدث خطأ أثناء العملية");
                })
                .finally(() => {
                    confirmBtn.innerText = originalText;
                    confirmBtn.disabled = false;
                });
        };

        @if(!empty($metaViewContent))
            if (typeof window.metaTrack === 'function') {
                window.metaTrack('ViewContent', {
                    content_ids: @json($metaViewContent['content_ids']),
                    content_type: @json($metaViewContent['content_type']),
                    content_name: @json($metaViewContent['content_name']),
                    value: @json($metaViewContent['value']),
                    currency: @json($metaViewContent['currency'])
                }, @json($metaViewContent['event_id']));
            }
        @endif
    </script>
@endsection
