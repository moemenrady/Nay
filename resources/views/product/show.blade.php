@extends('layouts.app')

@section('title', $product->name)

@section('style')

    <style>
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

        /* مراجعة الصور */
        .product-gallery {
            display: flex;
            gap: 15px;
        }

        .thumbnail-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .thumbnail-list img {
            width: 70px;
            height: 90px;
            object-fit: cover;
            cursor: pointer;
            border: 2px solid transparent;
            transition: 0.3s;
        }

        .thumbnail-list img.active {
            border-color: var(--olive-dark);
        }

        .main-image-container {
            flex-grow: 1;
            position: relative;
            overflow: hidden;
            background: #fff;
            height: 500px;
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

        /* تفاصيل المنتج */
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
        }

        #quantity {
            width: 50px;
            text-align: center;
            border: 1px solid var(--sage);
            background: transparent;
            font-weight: bold;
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

        /* المودال */
        .modal-content {
            padding: 30px;
            background-color: #fff;
            border-radius: 12px;
            max-width: 400px;
            margin: auto;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        /* العنوان */
        .modal-title {
            font-size: 28px;
            /* كبير وواضح */
            font-weight: 700;
            /* بولد */
            margin-bottom: 15px;
        }

        /* النصوص */
        .modal-text {
            font-size: 18px;
            /* أكبر قليلاً */
            margin-bottom: 20px;
        }

        .modal-content input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid var(--sage);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .product-container {
                grid-template-columns: 1fr;
                padding: 15px;
            }

            .product-gallery {
                flex-direction: column-reverse;
            }

            .thumbnail-list {
                flex-direction: row;
                overflow-x: auto;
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
                @foreach ($product->images as $img)
                    <img src="{{ $img->image }}" onclick="changeMainImage(this)"
                        class="{{ $loop->first ? 'active' : '' }}">
                @endforeach
            </div>
            <div class="main-image-container" id="zoom-container">
                <img id="main-product-img" src="{{ $product->image }}" alt="{{ $product->name }}">
            </div>
        </div>

        <div class="product-details">
            <h1>{{ $product->name }}</h1>

            <div class="price-section">
                LE <span id="totalPrice">{{ number_format($product->price, 2) }}</span>
            </div>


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

            <input type="number" id="height" placeholder="Height (cm)">
            <input type="number" id="weight" placeholder="Weight (kg)">
            <input type="hidden" id="productId" value="{{ $product->id }}">
            <input type="hidden" id="quantityInput" value="1"> <!-- هذه للـ JS -->

            <button class="btn-action btn-buy" style="width:100%" id="modalConfirmBtn">Confirm</button>
            <button onclick="closeModal()"
                style="margin-top:10px; border:none; background:none; cursor:pointer; color:var(--error-muted)">Cancel</button>
        </div>
    </div>



    <script>
        const basePrice = {{ $product->price }};
        let currentAction = ''; // 'cart' أو 'buy'

        // Zoom Logic
        const container = document.getElementById('zoom-container');
        const img = document.getElementById('main-product-img');

        container.addEventListener('mousemove', (e) => {
            const x = e.clientX - container.offsetLeft;
            const y = e.clientY - container.offsetTop;
            img.style.transformOrigin = `${x}px ${y}px`;
            img.style.transform = "scale(2)";
        });

        container.addEventListener('mouseleave', () => {
            img.style.transform = "scale(1)";
        });

        // Gallery Logic
        function changeMainImage(element) {
            img.src = element.src;
            document.querySelectorAll('.thumbnail-list img').forEach(i => i.classList.remove('active'));
            element.classList.add('active');
        }

        function openModal(action) {
            currentAction = action;
            document.getElementById('sizeModal').style.display = 'block';
        }

        function closeModal() {
            document.getElementById('sizeModal').style.display = 'none';
        }

        function updateQty(val) {
            const qtyInput = document.getElementById('quantity');
            const priceEl = document.getElementById('totalPrice');

            let qty = parseInt(qtyInput.value);
            qty = Math.max(1, qty + val);
            qtyInput.value = qty;

            const total = basePrice * qty;
            priceEl.textContent = total.toFixed(2);
        }


        document.getElementById('modalConfirmBtn').onclick = function() {
            const height = document.getElementById('height').value;
            const weight = document.getElementById('weight').value;
            const qty = document.getElementById('quantity').value;
            const productId = document.getElementById('productId').value;

            if (!height || !weight) return alert("please enter your height and weight");

            const payload = {
                product_id: productId,
                quantity: qty,
                options: {
                    height: height,
                    weight: weight
                }
            };

            const url = currentAction === 'buy' ? '/cart/buy-product' : '/cart/api-add';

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
                        window.location.href = "{{ route('cart.index') }}";
                    }
                })

                .catch(err => {
                    console.error(err);
                    alert("حدث خطأ أثناء العملية");
                });
        };
    </script>
@endsection
