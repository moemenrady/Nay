@extends('layouts.app')

@section('style')
    <style>
        :root {
            --olive-dark: #4E5146;
            --sage: #8F957D;
            --bg-soft: #F3F4EF;
            --cream: #E6E1D5;
            --gold-soft: #CBBF9A;
            --text-main: #2B2E26;
        }

        .checkout-wrapper {
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 40px;
            max-width: 1100px;
            margin: 50px auto;
            padding: 0 20px;
        }

        .checkout-form,
        .order-summary {
            background: #fff;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }

        h2 {
            font-family: 'Playfair Display', serif;
            color: var(--olive-dark);
            margin-bottom: 20px;
        }

        input {
            width: 100%;
            padding: 14px;
            margin-bottom: 15px;
            border: 1.5px solid var(--cream);
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        input:focus {
            border-color: var(--sage);
            outline: none;
            box-shadow: 0 0 0 4px rgba(143, 149, 125, 0.1);
        }

        .btn-primary {
            width: 100%;
            padding: 16px;
            background: var(--olive-dark);
            color: var(--cream);
            border: none;
            border-radius: 30px;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.2s, background 0.3s;
        }

        .btn-primary:hover {
            background: var(--sage);
            transform: translateY(-2px);
        }

        .order-item {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
            align-items: center;
        }

        .order-item img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
        }

        .order-item-details {
            flex: 1;
        }

        .order-item-details span {
            display: block;
        }

        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(78, 81, 70, 0.8);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }

        .modal-content {
            background: #fff;
            padding: 40px;
            border-radius: 20px;
            max-width: 400px;
            text-align: center;
        }
    </style>
@endsection

@section('content')
    @if (session()->has('show_modal'))
        <script>
            document.addEventListener("DOMContentLoaded", function() {

                const deposit = "{{ session('deposit') }}";
                const phone = "{{ session('whatsapp') }}";

                const msg = `Hello, I'd like to confirm my order. Deposit amount: LE ${deposit}`;

                const waBtn = document.getElementById('wa-btn');
                const modal = document.getElementById('orderModal');

                if (waBtn && modal) {


                    const text = encodeURIComponent(
                        `Hi, I want to pay the deposit for order #${orderId}  it's (${{ number_format($depositAmount, 2) }} EGP)`
                    );

                    waBtn.href = `https://wa.me/${phone}?text=${text}`;
                    modal.style.display = 'flex';
                }

            });
        </script>
    @endif
    <div class="checkout-wrapper">
        <form id="checkout-form" action="{{ route('checkout.submit') }}" method="POST" class="checkout-form">
            @csrf
            <h2>Shipping Information</h2>
            <input type="text" name="first_name" placeholder="First Name" required>
            <input type="text" name="last_name" placeholder="Last Name" required>
            <input type="text" name="phone" placeholder="Phone Number" required>
            <input type="text" name="address" placeholder="Address" required>
            <input type="text" name="city" placeholder="City" required>
            <input type="text" name="governorate" placeholder="Governorate" required>
            <input type="text" name="apartment" placeholder="Apartment / Flat">
            <input type="text" name="postal_code" placeholder="Postal Code">
            <input type="email" name="email" placeholder="Email (optional)">


            <button type="submit" class="btn-primary">CONFIRM ORDER</button>
        </form>

        <div class="order-summary">
            <h2>Order Summary</h2>
            @foreach ($cart->items as $item)
                <div class="order-item">
                    <img src="{{ $item->product->image_url }}" class="item-img" alt="{{ $item->product->name }}">

                    <div class="order-item-details">
                        <span><strong>{{ $item->product->name }}</strong></span>
                        <span>Price: LE {{ number_format($item->price_snapshot, 2) }}</span>
                        <span>Quantity: {{ $item->quantity }}</span>
                        <span>Total: LE {{ number_format($item->price_snapshot * $item->quantity, 2) }}</span>
                    </div>
                </div>
            @endforeach

            <hr style="border:0; border-top:1px solid var(--cream); margin: 15px 0;">
            <div class="summary-row">Subtotal: <span>LE {{ number_format($cart->total(), 2) }}</span></div>
            <div class="summary-row" style="color: var(--sage);">Deposit (15%): <span>LE
                    {{ number_format($cart->total() * 0.15, 2) }}</span></div>
            <div style="font-size: 1.5rem; font-weight: bold; color: var(--olive-dark);">
                Total: LE {{ number_format($cart->total(), 2) }}
            </div>
        </div>
    </div>

    <div id="orderModal" class="modal-overlay">
        <div class="modal-content">
            <h3>Order Received!</h3>
            <p>Please contact us on WhatsApp to process your 15% deposit.</p>
            <a id="wa-btn" href="#" target="_blank" class="btn-primary"
                style="display:inline-block; text-decoration:none;">Chat on WhatsApp</a>
        </div>
    </div>
@endsection
