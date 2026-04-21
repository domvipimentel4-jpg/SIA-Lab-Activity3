<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight" style="color: #f59e0b;">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-8 min-h-screen" style="background-color: #3b82f6;">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Success Message --}}
            @if(session('success'))
                <div class="mb-6 bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded-lg font-semibold">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Error Message --}}
            @if(session('error'))
                <div class="mb-6 bg-red-100 border border-red-400 text-red-800 px-4 py-3 rounded-lg font-semibold">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Welcome --}}
            <div class="rounded-xl shadow p-6 mb-6 flex items-center justify-between" style="background-color: #f59e0b;">
                <div class="flex items-center gap-4">
                    <img src="{{ Auth::user()->getAvatarUrl() }}"
                         alt="Avatar"
                         class="w-14 h-14 rounded-full object-cover border-2 border-red-200">
                    <div>
                        <h1 class="text-2xl font-bold text-white">Welcome, {{ Auth::user()->name }}! 👋</h1>
                        <p class="text-white mt-1">What would you like to order today?</p>
                    </div>
                </div>
                <div class="text-right text-sm text-white" id="datetime"></div>
            </div>

            <div class="flex flex-col lg:flex-row gap-6">

                {{-- LEFT: Menu --}}
                <div class="flex-1">

                    {{-- Category Filter --}}
                    <div class="flex gap-2 mb-4 flex-wrap">
                        @foreach(['All', ...$categories->toArray()] as $cat)
                            <a href="{{ route('dashboard', ['category' => $cat]) }}"
                               class="px-4 py-1.5 rounded-full text-sm font-semibold border transition
                                      {{ $category === $cat
                                          ? 'bg-red-500 text-white border-red-500'
                                          : 'bg-white text-gray-600 border-gray-300 hover:border-red-400 hover:text-red-500' }}">
                                {{ $cat }}
                            </a>
                        @endforeach
                    </div>

                    {{-- Menu Grid --}}
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        @forelse($menuItems as $item)
                            <div class="rounded-xl shadow hover:shadow-md transition p-4 flex flex-col" style="background-color: #f59e0b;">
                                <div class="w-full h-28 rounded-lg mb-3 flex items-center justify-center text-4xl
                                            {{ $item->category === 'Drinks' ? 'bg-blue-50' : ($item->category === 'Snacks' ? 'bg-yellow-50' : 'bg-orange-50') }}">
                                    @if($item->image)
                                        <img src="{{ asset('storage/' . $item->image) }}" class="h-full w-full object-cover rounded-lg">
                                    @else
                                        {{ $item->category === 'Drinks' ? '🥤' : ($item->category === 'Snacks' ? '🍿' : '🍽️') }}
                                    @endif
                                </div>
                                <h3 class="font-bold text-white text-sm">{{ $item->name }}</h3>
                                <p class="text-white text-xs mt-0.5 flex-1">{{ $item->description }}</p>
                                <div class="flex items-center justify-between mt-3">
                                    <span class="text-red-500 font-bold text-sm">₱{{ number_format($item->price, 2) }}</span>
                                    <button type="button"
                                            onclick="addToCart({{ $item->id }}, '{{ $item->name }}', {{ $item->price }})"
                                            class="bg-red-500 hover:bg-red-600 text-white text-xs font-bold px-3 py-1.5 rounded-lg transition">
                                        + Add
                                    </button>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-3 text-center text-gray-400 py-12">
                                No menu items available.
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- RIGHT: Cart --}}
                <div class="w-full lg:w-80">
                    <div class="rounded-xl shadow p-5 sticky top-6" style="background-color: #f59e0b;">
                        <h2 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                            🛒 My Cart
                            <span id="cart-count" class="bg-red-500 text-white text-xs rounded-full px-2 py-0.5">0</span>
                        </h2>

                        <div id="cart-items" class="space-y-3 min-h-[80px]">
                            <p class="text-gray-400 text-sm text-center py-6">Your cart is empty.</p>
                        </div>

                        <div class="border-t mt-4 pt-3">
                            <div class="flex justify-between font-bold text-white mb-4">
                                <span>Total</span>
                                <span class="text-red-500">₱<span id="cart-total">0.00</span></span>
                            </div>

                            <form id="order-form" action="{{ route('orders.store') }}" method="POST">
                                @csrf
                                <div id="cart-inputs"></div>

                                {{-- Payment Method --}}
                                <div class="mb-3">
                                    <label class="block text-sm font-semibold text-white mb-2">Payment Method</label>
                                    <div class="flex gap-2">
                                        <label class="flex-1 cursor-pointer">
                                            <input type="radio" name="payment_method" value="cash" class="hidden peer" checked>
                                            <div class="peer-checked:bg-red-500 peer-checked:text-white peer-checked:border-red-500
                                                        border-2 border-gray-200 rounded-lg p-2 text-center text-sm font-semibold
                                                        text-gray-600 transition hover:border-red-300">
                                                💵 Cash
                                            </div>
                                        </label>
                                        <label class="flex-1 cursor-pointer">
                                            <input type="radio" name="payment_method" value="gcash" class="hidden peer">
                                            <div class="peer-checked:bg-blue-500 peer-checked:text-white peer-checked:border-blue-500
                                                        border-2 border-gray-200 rounded-lg p-2 text-center text-sm font-semibold
                                                        text-gray-600 transition hover:border-blue-300">
                                                📱 GCash
                                            </div>
                                        </label>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <textarea name="notes" placeholder="Special instructions (optional)..."
                                              class="w-full border border-gray-200 rounded-lg p-2 text-sm text-gray-600 resize-none focus:outline-none focus:border-red-400"
                                              rows="2"></textarea>
                                </div>

                                <button type="submit" id="place-order-btn"
                                        class="w-full bg-red-500 hover:bg-red-600 text-white font-bold py-2.5 rounded-lg transition disabled:opacity-50 disabled:cursor-not-allowed"
                                        disabled>
                                    Place Order 🍽️
                                </button>
                            </form>
                        </div>
                    </div>

                    {{-- Recent Orders --}}
                    @if($myOrders->count() > 0)
                    <div class="bg-white rounded-xl shadow p-5 mt-4">
                        <h2 class="text-base font-bold text-gray-800 mb-3">📋 Recent Orders</h2>
                        <div class="space-y-3">
                            @foreach($myOrders as $order)
                                <div class="border rounded-lg p-3">
                                    <div class="flex justify-between items-center">
                                        <span class="text-xs font-semibold text-gray-500">Order #{{ $order->id }}</span>
                                    </div>
                                    <p class="text-xs text-gray-400 mt-1">
                                        {{ $order->orderItems->map(fn($i) => $i->menuItem->name)->join(', ') }}
                                    </p>
                                    <div class="flex items-center justify-between mt-1">
                                        <p class="text-sm font-bold text-red-500">₱{{ number_format($order->total_amount, 2) }}</p>
                                        <div class="flex items-center gap-1">
                                            <span class="text-xs text-gray-400">
                                                {{ $order->payment_method === 'gcash' ? '📱 GCash' : '💵 Cash' }}
                                            </span>
                                            <span class="text-xs px-2 py-0.5 rounded-full font-semibold bg-green-100 text-green-700">
                                                ✓ Paid
                                            </span>
                                        </div>
                                    </div>

                                    {{-- Cancel button only for pending orders --}}
                                    @if($order->status === 'pending')
                                        <form action="{{ route('orders.destroy', $order) }}" method="POST"
                                              onsubmit="return confirm('Cancel this order?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="mt-2 w-full text-xs text-red-500 border border-red-300 rounded-lg py-1 hover:bg-red-50 transition">
                                                ✕ Cancel Order
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                </div>
            </div>
        </div>
    </div>

    <script>
        // DateTime
        function updateDateTime() {
            const now = new Date();
            document.getElementById("datetime").innerHTML = now.toLocaleString();
        }
        setInterval(updateDateTime, 1000);
        updateDateTime();

        // Cart
        let cart = {};

        function addToCart(id, name, price) {
            if (cart[id]) {
                cart[id].quantity++;
            } else {
                cart[id] = { name, price: parseFloat(price), quantity: 1 };
            }
            renderCart();
        }

        function removeFromCart(id) {
            delete cart[id];
            renderCart();
        }

        function changeQty(id, delta) {
            cart[id].quantity += delta;
            if (cart[id].quantity <= 0) delete cart[id];
            renderCart();
        }

        function renderCart() {
            const container = document.getElementById('cart-items');
            const inputs = document.getElementById('cart-inputs');
            const btn = document.getElementById('place-order-btn');
            const countBadge = document.getElementById('cart-count');

            const keys = Object.keys(cart);
            let total = 0;
            let count = 0;
            let html = '';
            let inputHtml = '';

            if (keys.length === 0) {
                container.innerHTML = '<p class="text-gray-400 text-sm text-center py-6">Your cart is empty.</p>';
                inputs.innerHTML = '';
                document.getElementById('cart-total').textContent = '0.00';
                countBadge.textContent = '0';
                btn.disabled = true;
                return;
            }

            keys.forEach((id, index) => {
                const item = cart[id];
                const subtotal = item.price * item.quantity;
                total += subtotal;
                count += item.quantity;

                html += `
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-gray-700 truncate">${item.name}</p>
                            <p class="text-xs text-red-500">₱${subtotal.toFixed(2)}</p>
                        </div>
                        <div class="flex items-center gap-1">
                            <button type="button" onclick="changeQty(${id}, -1)" class="w-6 h-6 rounded bg-gray-100 hover:bg-gray-200 text-sm font-bold">−</button>
                            <span class="text-sm font-bold w-5 text-center">${item.quantity}</span>
                            <button type="button" onclick="changeQty(${id}, 1)" class="w-6 h-6 rounded bg-gray-100 hover:bg-gray-200 text-sm font-bold">+</button>
                            <button type="button" onclick="removeFromCart(${id})" class="w-6 h-6 rounded bg-red-100 hover:bg-red-200 text-red-500 text-xs font-bold">✕</button>
                        </div>
                    </div>`;

                inputHtml += `<input type="hidden" name="items[${index}][menu_item_id]" value="${id}">`;
                inputHtml += `<input type="hidden" name="items[${index}][quantity]" value="${item.quantity}">`;
            });

            container.innerHTML = html;
            inputs.innerHTML = inputHtml;
            document.getElementById('cart-total').textContent = total.toFixed(2);
            countBadge.textContent = count;
            btn.disabled = false;
        }
    </script>
</x-app-layout>