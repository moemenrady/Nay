@extends('layouts.app')

@section('content')
    <div class="py-12" dir="ltr"> {{-- تم تغيير الاتجاه هنا --}}
        <div class="back-nav px-4 sm:px-6 lg:px-8 mb-4">
            <a href="{{ route('home') }}" class="btn-back">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                Back to Home
            </a>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Header Section --}}
            <div class="flex flex-col md:flex-row items-center justify-between mb-8 gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-20 h-20 rounded-full flex items-center justify-center text-white text-3xl font-bold shadow-lg"
                        style="background: var(--sage)">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-olive">Welcome, {{ Auth::user()->name }}</h1>
                        <p class="text-gray-500 text-sm">Member since {{ Auth::user()->created_at->format('M Y') }}</p>
                    </div>
                </div>

                <div class="flex gap-3 items-center">
                    @if (Auth::user()->role === 'admin')
                        <a href="{{ route('admin.orders.index') }}"
                            class="px-6 py-2 rounded-full text-sm font-bold shadow-md"
                            style="background: var(--gold-soft); color: var(--olive-dark)">
                            Dashboard
                        </a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="px-6 py-2 rounded-full border-2 border-gray-300 font-medium hover:bg-red-50 hover:text-red-600 transition-all">
                            Logout
                        </button>
                    </form>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                {{-- Left Column: Profile Info --}}
                <div class="lg:col-span-1 space-y-6">
                    <div class="card-nay p-6">
                        <h3 class="font-bold text-lg mb-4 text-olive border-b pb-2">Account Information</h3>
                        <div class="space-y-4 text-sm">
                            <div>
                                <span class="block text-gray-400">Email Address</span>
                                <span class="font-medium">{{ Auth::user()->email }}</span>
                            </div>
                            <div>
                                <span class="block text-gray-400">Account Type</span>
                                <span class="inline-block px-3 py-1 rounded-full text-xs"
                                    style="background: var(--cream); color: var(--olive-dark)">
                                    {{ Auth::user()->role === 'admin' ? 'Store Administrator' : 'Premium Customer' }}
                                </span>
                            </div>
                        </div>

                        <a href="{{ route('profile.edit') }}"
                            class="block mt-6 text-center btn-olive py-2 rounded-xl text-sm font-semibold">
                            Edit Profile
                        </a>
                    </div>

                    <div class="card-nay p-6 text-white text-center" style="background: var(--olive-dark)">
                        <p class="text-sm opacity-80 mb-3">Need help with your order?</p>
                        <a href="#" class="text-sm font-bold underline" style="color: var(--gold-soft)">
                            Contact Support
                        </a>
                    </div>
                </div>

                {{-- Right Column: Stats and Orders --}}
                {{-- Right Column: Stats and Orders --}}
                @if (Auth::user()->role === 'user')
                    <div class="lg:col-span-2 space-y-6">

                        {{-- Stats Grid --}}
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">

                            <a href="{{ route('orders.index') }}"
                                class="card-nay p-4 text-center block hover:shadow-md transition-all group">
                                {{-- عرض عدد عناصر السلة الحقيقي --}}
                                <span
                                    class="block text-2xl font-bold text-olive group-hover:scale-110 transition-transform">
                                    {{ $activeOrdersCount ?? 0 }}
                                </span>
                                <span class="text-xs text-gray-500 uppercase tracking-wider group-hover:text-olive">
                                    Active Orders
                                </span>
                            </a>

                            <a href="{{ route('cart.index') }}"
                                class="card-nay p-4 text-center block hover:shadow-md transition-all group">
                                {{-- عرض عدد عناصر السلة الحقيقي --}}
                                <span
                                    class="block text-2xl font-bold text-olive group-hover:scale-110 transition-transform">
                                    {{ $cartItemsCount }}
                                </span>
                                <span class="text-xs text-gray-500 uppercase tracking-wider group-hover:text-olive">
                                    Cart Items
                                </span>
                            </a>
                        </div>


                        {{-- Empty Orders State --}}
                        <div class="card-nay p-8 min-h-[300px] flex flex-col items-center justify-center text-center">
                            <div class="w-16 h-16 mb-4 opacity-20 text-gray-400">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                </svg>
                            </div>
                            <h3 class="text-lg font-medium text-gray-400">No previous orders yet</h3>
                            <a href="/" class="mt-4 text-sm font-bold text-olive hover:underline">Start Shopping
                                Now</a>
                        </div>

                    </div>
                @endif

            </div>
        </div>
    </div>
@endsection
