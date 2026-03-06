<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'POS'],
    ]" />

    <div class="space-y-4">
        <h1 class="text-3xl font-bold text-slate-900">Point of Sale (POS)</h1>

        <div class="grid grid-cols-1 gap-4 xl:grid-cols-5">
            <section class="xl:col-span-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="grid grid-cols-1 gap-3 md:grid-cols-4">
                    <select id="posBrand" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option value="">Select Brand</option>
                        @foreach($brands as $brand)
                            <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                        @endforeach
                    </select>

                    <select id="posCategory" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>

                    <div class="md:col-span-2 flex">
                        <input id="posSearch" type="text" placeholder="Search by product name" class="w-full rounded-l-lg border border-slate-300 px-3 py-2 text-sm" />
                        <button type="button" id="posSearchBtn" class="rounded-r-lg border border-l-0 border-slate-300 px-4 text-slate-600">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </button>
                    </div>
                </div>

                <div id="productGrid" class="mt-4 grid grid-cols-1 gap-3 md:grid-cols-2"></div>

                <div class="mt-4 flex items-center justify-between text-sm">
                    <button id="prevPageBtn" class="rounded border border-slate-300 px-3 py-1 text-slate-600">Prev</button>
                    <span id="pageInfo" class="text-slate-600">Page 1</span>
                    <button id="nextPageBtn" class="rounded border border-slate-300 px-3 py-1 text-slate-600">Next</button>
                </div>
            </section>

            <section class="xl:col-span-2 rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex gap-2">
                    <div class="relative flex-1">
                        <input id="customerSearch" type="text" placeholder="Enter customer name or phone number" class="w-full rounded-lg border border-slate-300 py-2 pl-10 pr-3 text-sm" autocomplete="off" />
                        <i class="fas fa-user-circle absolute left-3 top-1/2 -translate-y-1/2 text-slate-500"></i>
                        <div id="customerDropdown" class="absolute z-20 mt-1 hidden w-full rounded-lg border border-slate-200 bg-white shadow"></div>
                    </div>
                    <button id="openCustomerModal" class="rounded-lg bg-pink-600 px-4 py-2 text-sm font-semibold text-white hover:bg-pink-700">Customer</button>
                </div>

                <div id="selectedCustomer" class="mt-2 rounded-lg bg-slate-50 px-3 py-2 text-xs text-slate-600">No customer selected</div>
                <div class="mt-2">
                    <label for="customerAddressSelect" class="mb-1 block text-xs font-semibold text-slate-600">Delivery Address (Optional)</label>
                    <select id="customerAddressSelect" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option value="">No address selected</option>
                    </select>
                </div>

                <div id="cartItems" class="mt-4 min-h-[300px] space-y-3 rounded-lg bg-slate-50 p-3"></div>

                <div class="mt-4 space-y-1 text-sm">
                    <div class="flex justify-between"><span>Sub Total</span><span id="subTotal">$0.00</span></div>
                    <div class="flex justify-between"><span>Discount Amount</span><span id="discountText">- $0.00</span></div>
                    <div class="flex justify-between"><span>Promo Discount</span><span id="promoDiscountText">- $0.00</span></div>
                    <div class="rounded bg-slate-100 p-2 text-xs font-semibold text-slate-700">VAT &amp; Taxes Summary</div>
                    <div id="taxLines" class="space-y-1"></div>
                    <div class="flex justify-between border-t border-slate-200 pt-1 font-semibold"><span>Total Tax Amount</span><span id="taxTotal">$0.00</span></div>
                </div>

                <div class="mt-3 flex gap-2">
                    <input id="promoCodeInput" type="text" placeholder="Promo code" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm uppercase" />
                    <button id="applyPromoBtn" type="button" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Apply</button>
                </div>
                <div id="promoStatus" class="mt-1 text-xs text-slate-500">No promo code applied</div>

                <div class="mt-3 flex gap-2">
                    <input id="discountInput" type="number" min="0" step="0.01" placeholder="Add discount" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" />
                    <select id="paymentMethod" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option value="Cash">Cash</option>
                        <option value="Card">Card</option>
                        <option value="Bank Transfer">Bank Transfer</option>
                    </select>
                </div>

                <div class="mt-4 grid grid-cols-3 gap-2">
                    <button id="saveDraftBtn" class="col-span-1 rounded-lg bg-amber-100 px-4 py-3 text-sm font-semibold text-amber-700">Draft</button>
                    <button id="confirmOrderBtn" class="col-span-2 rounded-lg bg-pink-600 px-4 py-3 text-sm font-semibold text-white hover:bg-pink-700">
                        Grand Total <span id="grandTotal">$0.00</span> <i class="fas fa-arrow-right ml-1"></i>
                    </button>
                </div>
            </section>
        </div>
    </div>

    <div id="productModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
        <div class="w-full max-w-4xl rounded-xl bg-white p-6">
            <div class="mb-4 flex items-start justify-between">
                <h2 class="text-3xl font-bold text-slate-800">Product Details</h2>
                <button type="button" class="close-product-modal rounded-full bg-slate-100 px-3 py-1 text-2xl text-slate-500">&times;</button>
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <div>
                    <img id="modalProductImage" src="" alt="" class="h-72 w-full rounded-lg object-contain bg-slate-50" />
                </div>
                <div>
                    <h3 id="modalProductName" class="text-4xl font-bold text-slate-700"></h3>
                    <div class="mt-2 flex items-center gap-3">
                        <span id="modalProductPrice" class="text-4xl font-extrabold text-blue-600"></span>
                        <span id="modalRegularPrice" class="text-3xl text-slate-500 line-through"></span>
                        <span id="modalDiscountBadge" class="rounded-full bg-rose-500 px-3 py-1 text-xl font-bold text-white"></span>
                    </div>

                    <div class="mt-10 flex items-center justify-between rounded-xl border border-slate-200 p-1">
                        <button id="decQtyBtn" class="rounded-lg bg-slate-100 px-6 py-3 text-2xl">-</button>
                        <span id="modalQty" class="text-3xl font-semibold">1</span>
                        <button id="incQtyBtn" class="rounded-lg bg-slate-100 px-6 py-3 text-2xl">+</button>
                    </div>

                    <div class="mt-6 space-y-4">
                        <div>
                            <p class="mb-2 text-sm font-semibold text-slate-700">Size</p>
                            <div id="modalSizesWrap" class="flex flex-wrap gap-2"></div>
                        </div>
                        <div>
                            <p class="mb-2 text-sm font-semibold text-slate-700">Color</p>
                            <div id="modalColorsWrap" class="flex flex-wrap gap-2"></div>
                        </div>
                    </div>

                    <button id="confirmAddToCartBtn" class="mt-10 w-full rounded-lg bg-pink-600 px-4 py-4 text-2xl font-semibold text-white hover:bg-pink-700">Confirm</button>
                </div>
            </div>
        </div>
    </div>

    <div id="customerModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
        <div class="w-full max-w-5xl rounded-xl bg-white p-8">
            <div class="mb-6 flex items-center justify-between">
                <h2 class="text-5xl font-bold text-slate-800">Add New Customer</h2>
                <button type="button" class="close-customer-modal rounded-full bg-slate-100 px-3 py-1 text-2xl text-slate-500">&times;</button>
            </div>

            <form id="customerForm" class="space-y-5">
                @csrf
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-sm font-semibold text-slate-700">First Name <span class="text-red-500">*</span></label>
                        <input name="first_name" required class="w-full rounded-lg border border-slate-300 px-4 py-3 text-lg" placeholder="First Name" />
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-semibold text-slate-700">Last Name</label>
                        <input name="last_name" class="w-full rounded-lg border border-slate-300 px-4 py-3 text-lg" placeholder="Enter Name" />
                    </div>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-semibold text-slate-700">Phone Number <span class="text-red-500">*</span></label>
                    <input name="phone" required class="w-full rounded-lg border border-slate-300 px-4 py-3 text-lg" placeholder="Enter phone number" />
                </div>

                <div>
                    <label class="mb-1 block text-sm font-semibold text-slate-700">Gender</label>
                    <select name="gender" class="w-full rounded-lg border border-slate-300 px-4 py-3 text-lg">
                        <option value="1">Male</option>
                        <option value="2">Female</option>
                        <option value="3">Other</option>
                    </select>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-semibold text-slate-700">Email</label>
                    <input name="email" type="email" class="w-full rounded-lg border border-slate-300 px-4 py-3 text-lg" placeholder="Enter Email Address" />
                </div>

                <div class="grid grid-cols-2 gap-4 pt-3">
                    <button type="button" class="close-customer-modal rounded-lg bg-slate-500 px-4 py-4 text-2xl font-semibold text-white">Close</button>
                    <button type="submit" class="rounded-lg bg-pink-600 px-4 py-4 text-2xl font-semibold text-white">Confirm</button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        (function () {
            const posConfig = @json($posConfig ?? []);
            const initialTaxes = Array.isArray(posConfig.taxes) ? posConfig.taxes : [];
            const initialCurrency = posConfig.currency && typeof posConfig.currency === 'object' ? posConfig.currency : {};
            const state = {
                currentPage: 1,
                lastPage: 1,
                products: [],
                cart: [],
                activeProduct: null,
                activeQty: 1,
                activeColorId: null,
                activeSizeId: null,
                customer: null,
                taxes: initialTaxes,
                currencyCode: initialCurrency.code || 'USD',
                currencySymbol: initialCurrency.symbol || '$',
                currencyPosition: initialCurrency.position === 'suffix' ? 'suffix' : 'prefix',
                customersMap: {},
                appliedPromo: null,
            };

            const fmt = (n) => {
                const amount = Number(n || 0).toFixed(2);
                return state.currencyPosition === 'suffix'
                    ? `${amount}${state.currencySymbol}`
                    : `${state.currencySymbol}${amount}`;
            };

            function notify(message) {
                alert(message);
            }

            async function fetchProducts(page = 1) {
                const params = new URLSearchParams({ page: String(page) });
                const brand = document.getElementById('posBrand').value;
                const category = document.getElementById('posCategory').value;
                const search = document.getElementById('posSearch').value.trim();

                if (brand) params.set('brand_id', brand);
                if (category) params.set('category_id', category);
                if (search) params.set('search', search);

                const res = await fetch(`{{ route('admin.pos.products') }}?${params.toString()}`);
                const data = await res.json();

                state.products = data.data || [];
                state.currentPage = data.current_page || 1;
                state.lastPage = data.last_page || 1;

                renderProducts();
            }

            function renderProducts() {
                const wrap = document.getElementById('productGrid');
                if (!state.products.length) {
                    wrap.innerHTML = '<div class="col-span-2 rounded-lg border border-dashed border-slate-300 p-8 text-center text-slate-500">No products found.</div>';
                } else {
                    wrap.innerHTML = state.products.map((p) => `
                        <button type="button" data-product-id="${p.id}" class="text-left rounded-lg border border-slate-200 p-3 hover:border-pink-300 hover:bg-pink-50 transition">
                            <div class="flex gap-3">
                                <img src="${p.image || 'https://placehold.co/100x100?text=No+Image'}" class="h-24 w-24 rounded object-cover bg-slate-50" alt="${p.name}">
                                <div class="min-w-0 flex-1">
                                    <p class="truncate font-semibold text-slate-800">${p.name}</p>
                                    <div class="mt-1 flex items-center gap-2">
                                        <span class="text-3xl font-bold text-blue-600">${fmt(p.price)}</span>
                                        ${p.regular_price > p.price ? `<span class="text-lg line-through text-slate-500">${fmt(p.regular_price)}</span>` : ''}
                                        ${p.discount_percent > 0 ? `<span class="rounded-full bg-rose-500 px-2 py-0.5 text-xs font-bold text-white">${p.discount_percent}% OFF</span>` : ''}
                                    </div>
                                    <div class="mt-1 flex justify-between text-xs text-slate-500">
                                        <span>${p.sold || 0} Sold</span>
                                        <span>${p.quantity} Left</span>
                                    </div>
                                </div>
                            </div>
                        </button>
                    `).join('');
                }

                document.getElementById('pageInfo').textContent = `Page ${state.currentPage} of ${state.lastPage}`;
                document.getElementById('prevPageBtn').disabled = state.currentPage <= 1;
                document.getElementById('nextPageBtn').disabled = state.currentPage >= state.lastPage;

                wrap.querySelectorAll('[data-product-id]').forEach((btn) => {
                    btn.addEventListener('click', () => openProductModal(Number(btn.dataset.productId)));
                });
            }

            function openProductModal(productId) {
                const product = state.products.find((p) => p.id === productId);
                if (!product) return;

                state.activeProduct = product;
                state.activeQty = 1;

                document.getElementById('modalProductImage').src = product.image || 'https://placehold.co/400x400?text=No+Image';
                document.getElementById('modalProductName').textContent = product.name;
                document.getElementById('modalProductPrice').textContent = fmt(product.price);
                document.getElementById('modalRegularPrice').textContent = product.regular_price > product.price ? fmt(product.regular_price) : '';
                document.getElementById('modalDiscountBadge').textContent = product.discount_percent > 0 ? `${product.discount_percent}% OFF` : '';
                document.getElementById('modalQty').textContent = String(state.activeQty);
                renderVariantOptions(product);

                document.getElementById('productModal').classList.remove('hidden');
                document.getElementById('productModal').classList.add('flex');
            }

            function renderVariantOptions(product) {
                const colorsWrap = document.getElementById('modalColorsWrap');
                const sizesWrap = document.getElementById('modalSizesWrap');
                const colors = product.colors || [];
                const sizes = product.sizes || [];

                if (colors.length) {
                    const hasActiveColor = state.activeColorId && colors.some((c) => c.id === state.activeColorId);
                    state.activeColorId = hasActiveColor ? state.activeColorId : colors[0].id;
                } else {
                    state.activeColorId = null;
                }

                if (sizes.length) {
                    const hasActiveSize = state.activeSizeId && sizes.some((s) => s.id === state.activeSizeId);
                    state.activeSizeId = hasActiveSize ? state.activeSizeId : sizes[0].id;
                } else {
                    state.activeSizeId = null;
                }

                if (sizes.length) {
                    sizesWrap.innerHTML = sizes.map((s) => `
                        <button type="button" data-size-id="${s.id}" class="variant-size-btn rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold ${s.id === state.activeSizeId ? 'border-indigo-500 bg-indigo-50 text-indigo-700' : 'text-slate-700'}">${s.name}${Number(s.extra_price || 0) > 0 ? ` (+${fmt(s.extra_price)})` : ''}</button>
                    `).join('');
                } else {
                    sizesWrap.innerHTML = '<span class="text-sm text-slate-400">No sizes</span>';
                }

                if (colors.length) {
                    colorsWrap.innerHTML = colors.map((c) => `
                        <button type="button" data-color-id="${c.id}" class="variant-color-btn rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold ${c.id === state.activeColorId ? 'border-indigo-500 bg-indigo-50 text-indigo-700' : 'text-slate-700'}">${c.name}${Number(c.extra_price || 0) > 0 ? ` (+${fmt(c.extra_price)})` : ''}</button>
                    `).join('');
                } else {
                    colorsWrap.innerHTML = '<span class="text-sm text-slate-400">No colors</span>';
                }

                sizesWrap.querySelectorAll('[data-size-id]').forEach((btn) => {
                    btn.addEventListener('click', () => {
                        state.activeSizeId = Number(btn.dataset.sizeId);
                        renderVariantOptions(state.activeProduct);
                    });
                });

                colorsWrap.querySelectorAll('[data-color-id]').forEach((btn) => {
                    btn.addEventListener('click', () => {
                        state.activeColorId = Number(btn.dataset.colorId);
                        renderVariantOptions(state.activeProduct);
                    });
                });

                const selectedColor = colors.find((c) => c.id === state.activeColorId);
                const selectedSize = sizes.find((s) => s.id === state.activeSizeId);
                const modalPrice = Number(product.price || 0) + Number(selectedColor?.extra_price || 0) + Number(selectedSize?.extra_price || 0);
                const modalRegularPrice = Number(product.regular_price || 0) + Number(selectedColor?.extra_price || 0) + Number(selectedSize?.extra_price || 0);

                document.getElementById('modalProductPrice').textContent = fmt(modalPrice);
                document.getElementById('modalRegularPrice').textContent = modalRegularPrice > modalPrice ? fmt(modalRegularPrice) : '';
            }

            function closeProductModal() {
                document.getElementById('productModal').classList.add('hidden');
                document.getElementById('productModal').classList.remove('flex');
                state.activeProduct = null;
                state.activeQty = 1;
                state.activeColorId = null;
                state.activeSizeId = null;
            }

            function addToCart() {
                if (!state.activeProduct) return;

                const existing = state.cart.find((item) =>
                    item.product_id === state.activeProduct.id &&
                    (item.color_id || null) === (state.activeColorId || null) &&
                    (item.size_id || null) === (state.activeSizeId || null)
                );

                const selectedColor = (state.activeProduct.colors || []).find((x) => x.id === state.activeColorId) || null;
                const selectedSize = (state.activeProduct.sizes || []).find((x) => x.id === state.activeSizeId) || null;
                const colorExtra = Number(selectedColor?.extra_price || 0);
                const sizeExtra = Number(selectedSize?.extra_price || 0);
                const finalPrice = Number(state.activeProduct.price) + colorExtra + sizeExtra;

                if (existing) {
                    existing.quantity += state.activeQty;
                } else {
                    state.cart.push({
                        product_id: state.activeProduct.id,
                        seller_id: state.activeProduct.seller_id || null,
                        color_id: state.activeColorId,
                        size_id: state.activeSizeId,
                        name: state.activeProduct.name,
                        color_name: selectedColor ? selectedColor.name : null,
                        size_name: selectedSize ? selectedSize.name : null,
                        sku: state.activeProduct.sku || '',
                        price: finalPrice,
                        regular_price: Number(state.activeProduct.regular_price),
                        image: state.activeProduct.image,
                        quantity: state.activeQty,
                    });
                }

                clearAppliedPromo();
                renderCart();
                closeProductModal();
            }

            function renderCart() {
                const wrap = document.getElementById('cartItems');
                if (!state.cart.length) {
                    wrap.innerHTML = '<div class="rounded-lg border border-dashed border-slate-300 bg-white p-6 text-center text-slate-500">Cart is empty.</div>';
                } else {
                    wrap.innerHTML = state.cart.map((item) => `
                        <div class="rounded-lg border border-slate-200 bg-white p-3">
                            <div class="flex gap-3">
                                <img src="${item.image || 'https://placehold.co/80x80?text=No+Image'}" class="h-16 w-16 rounded object-cover bg-slate-50" alt="${item.name}">
                                <div class="min-w-0 flex-1">
                                    <p class="truncate font-semibold text-slate-800">${item.name}</p>
                                    <p class="text-xs text-slate-500">${item.color_name || '-'} | ${item.size_name || '-'}</p>
                                    <p class="text-sm text-blue-700">${fmt(item.price)} ${item.regular_price > item.price ? `<span class="text-slate-400 line-through">${fmt(item.regular_price)}</span>` : ''}</p>
                                    <div class="mt-2 flex items-center gap-2">
                                        <button type="button" data-action="dec" data-id="${item.product_id}" class="rounded bg-slate-100 px-2">-</button>
                                        <span class="w-6 text-center text-sm">${item.quantity}</span>
                                        <button type="button" data-action="inc" data-id="${item.product_id}" class="rounded bg-slate-100 px-2">+</button>
                                        <button type="button" data-action="remove" data-id="${item.product_id}" class="ml-auto text-rose-600"><i class="fas fa-trash"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `).join('');
                }

                wrap.querySelectorAll('[data-action]').forEach((btn) => {
                    btn.addEventListener('click', () => {
                        const id = Number(btn.dataset.id);
                        const item = state.cart.find((x) => x.product_id === id);
                        if (!item) return;

                        if (btn.dataset.action === 'inc') item.quantity += 1;
                        if (btn.dataset.action === 'dec') item.quantity = Math.max(1, item.quantity - 1);
                        if (btn.dataset.action === 'remove') state.cart = state.cart.filter((x) => x.product_id !== id);

                        clearAppliedPromo();
                        renderCart();
                    });
                });

                renderSummary();
            }

            function renderSummary() {
                const subtotal = state.cart.reduce((acc, item) => acc + (item.price * item.quantity), 0);
                const manualDiscount = Math.min(Number(document.getElementById('discountInput').value || 0), subtotal);
                const promoDiscount = Math.min(Number(state.appliedPromo?.discount || 0), Math.max(subtotal - manualDiscount, 0));
                const taxable = Math.max(subtotal - manualDiscount - promoDiscount, 0);
                const taxEntries = (state.taxes || []).map((tax) => {
                    const rate = Number(tax.percentage || 0);
                    const amount = taxable * (rate / 100);
                    return {
                        name: tax.name || 'Tax',
                        rate,
                        amount,
                    };
                });
                const taxTotal = taxEntries.reduce((acc, item) => acc + item.amount, 0);
                const grandTotal = taxable + taxTotal;
                const taxLinesWrap = document.getElementById('taxLines');
                taxLinesWrap.innerHTML = taxEntries.length
                    ? taxEntries.map((tax) => `<div class="flex justify-between text-xs"><span>${tax.name} (${tax.rate}%)</span><span>${fmt(tax.amount)}</span></div>`).join('')
                    : '<div class="flex justify-between text-xs"><span>No active taxes</span><span>-</span></div>';

                document.getElementById('subTotal').textContent = fmt(subtotal);
                document.getElementById('discountText').textContent = `- ${fmt(manualDiscount)}`;
                document.getElementById('promoDiscountText').textContent = `- ${fmt(promoDiscount)}`;
                document.getElementById('taxTotal').textContent = fmt(taxTotal);
                document.getElementById('grandTotal').textContent = fmt(grandTotal);
            }

            function renderCustomerAddresses(customer) {
                const select = document.getElementById('customerAddressSelect');
                if (!select) return;

                const addresses = Array.isArray(customer?.addresses) ? customer.addresses : [];
                select.innerHTML = '<option value=\"\">No address selected</option>';

                addresses.forEach((address) => {
                    const option = document.createElement('option');
                    option.value = String(address.id);
                    const parts = [
                        address.type ? address.type.toUpperCase() : null,
                        address.address || null,
                        address.area || null,
                        address.post_code || null,
                    ].filter(Boolean);
                    option.textContent = parts.join(' | ');
                    select.appendChild(option);
                });
            }

            async function fetchCustomers() {
                const term = document.getElementById('customerSearch').value.trim();
                const res = await fetch(`{{ route('admin.pos.customers') }}?search=${encodeURIComponent(term)}`);
                const customers = await res.json();

                const dropdown = document.getElementById('customerDropdown');
                if (!customers.length || term === '') {
                    dropdown.classList.add('hidden');
                    dropdown.innerHTML = '';
                    return;
                }

                dropdown.innerHTML = customers.map((c) => `
                    <button type="button" data-customer-id="${c.id}" class="block w-full px-3 py-2 text-left text-sm hover:bg-sky-50">
                        ${c.name} (${c.phone || c.userid || 'N/A'})
                    </button>
                `).join('');
                dropdown.classList.remove('hidden');
                state.customersMap = {};
                customers.forEach((c) => { state.customersMap[c.id] = c; });

                dropdown.querySelectorAll('[data-customer-id]').forEach((btn) => {
                    btn.addEventListener('click', () => {
                        state.customer = state.customersMap[btn.dataset.customerId];
                        document.getElementById('customerSearch').value = state.customer.name;
                        document.getElementById('selectedCustomer').textContent = `Selected: ${state.customer.name} (${state.customer.phone || state.customer.userid || 'N/A'})`;
                        renderCustomerAddresses(state.customer);
                        clearAppliedPromo();
                        dropdown.classList.add('hidden');
                    });
                });
            }

            function toggleCustomerModal(show) {
                const modal = document.getElementById('customerModal');
                if (show) {
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                } else {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                    document.getElementById('customerForm').reset();
                }
            }

            async function submitCustomerForm(e) {
                e.preventDefault();

                const form = e.target;
                const formData = new FormData(form);

                const res = await fetch(`{{ route('admin.pos.customers.store') }}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                    },
                    body: formData,
                });

                if (!res.ok) {
                    const error = await res.json();
                    notify(error.message || 'Failed to create customer.');
                    return;
                }

                const customer = await res.json();
                state.customer = customer;
                document.getElementById('customerSearch').value = customer.name;
                document.getElementById('selectedCustomer').textContent = `Selected: ${customer.name} (${customer.phone || customer.userid || 'N/A'})`;
                renderCustomerAddresses(state.customer);
                clearAppliedPromo();
                toggleCustomerModal(false);
            }

            function clearAppliedPromo() {
                state.appliedPromo = null;
                const promoStatusEl = document.getElementById('promoStatus');
                promoStatusEl.textContent = 'No promo code applied';
                promoStatusEl.classList.remove('text-red-600');
                promoStatusEl.classList.add('text-slate-500');
            }

            async function applyPromo() {
                const code = document.getElementById('promoCodeInput').value.trim();
                if (!code) {
                    notify('Enter promo code first.');
                    return;
                }

                if (!state.customer) {
                    notify('Please select a customer first.');
                    return;
                }

                const subtotal = state.cart.reduce((acc, item) => acc + (item.price * item.quantity), 0);
                const sellerIds = [...new Set(state.cart.map((item) => Number(item.seller_id)).filter(Boolean))];

                const res = await fetch(`{{ route('admin.pos.apply_promo') }}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        customer_id: state.customer.id,
                        promo_code: code,
                        sub_total: subtotal,
                        seller_ids: sellerIds,
                    }),
                });

                const data = await res.json();
                if (!res.ok || !data.success) {
                    const message = data?.errors?.promo_code?.[0] || data?.message || 'Failed to apply promo code.';
                    clearAppliedPromo();
                    const promoStatusEl = document.getElementById('promoStatus');
                    promoStatusEl.textContent = message;
                    promoStatusEl.classList.remove('text-slate-500');
                    promoStatusEl.classList.add('text-red-600');
                    notify(message);
                    return;
                }

                state.appliedPromo = {
                    code: data.code,
                    discount: Number(data.discount || 0),
                };
                document.getElementById('promoCodeInput').value = data.code || code.toUpperCase();
                const promoStatusEl = document.getElementById('promoStatus');
                promoStatusEl.textContent = `Applied: ${state.appliedPromo.code} (-${fmt(state.appliedPromo.discount)})`;
                promoStatusEl.classList.remove('text-red-600');
                promoStatusEl.classList.add('text-slate-500');
                renderSummary();
            }

            async function confirmOrder(isDraft = false) {
                if (!state.customer) {
                    notify('Please select a customer first.');
                    return;
                }

                if (!state.cart.length) {
                    notify('Please add at least one product to cart.');
                    return;
                }

                const payload = {
                    customer_id: state.customer.id,
                    customer_address_id: document.getElementById('customerAddressSelect').value || null,
                    payment_method: document.getElementById('paymentMethod').value,
                    currency: state.currencyCode,
                    discount_amount: Number(document.getElementById('discountInput').value || 0),
                    promo_code: (state.appliedPromo?.code || document.getElementById('promoCodeInput').value || '').trim(),
                    notes: isDraft ? 'Created as draft from POS' : 'Confirmed from POS',
                    items: state.cart.map((item) => ({
                        product_id: item.product_id,
                        color_id: item.color_id,
                        size_id: item.size_id,
                        quantity: item.quantity
                    })),
                };

                const res = await fetch(`{{ route('admin.pos.confirm') }}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify(payload),
                });

                const data = await res.json();
                if (!res.ok || !data.success) {
                    notify(data.message || 'Failed to confirm order.');
                    return;
                }

                window.location.href = data.redirect;
            }

            document.getElementById('posBrand').addEventListener('change', () => fetchProducts(1));
            document.getElementById('posCategory').addEventListener('change', () => fetchProducts(1));
            document.getElementById('posSearchBtn').addEventListener('click', () => fetchProducts(1));
            document.getElementById('posSearch').addEventListener('keydown', (e) => { if (e.key === 'Enter') { e.preventDefault(); fetchProducts(1); } });
            document.getElementById('prevPageBtn').addEventListener('click', () => { if (state.currentPage > 1) fetchProducts(state.currentPage - 1); });
            document.getElementById('nextPageBtn').addEventListener('click', () => { if (state.currentPage < state.lastPage) fetchProducts(state.currentPage + 1); });

            document.querySelectorAll('.close-product-modal').forEach((btn) => btn.addEventListener('click', closeProductModal));
            document.getElementById('decQtyBtn').addEventListener('click', () => {
                state.activeQty = Math.max(1, state.activeQty - 1);
                document.getElementById('modalQty').textContent = String(state.activeQty);
            });
            document.getElementById('incQtyBtn').addEventListener('click', () => {
                state.activeQty += 1;
                document.getElementById('modalQty').textContent = String(state.activeQty);
            });
            document.getElementById('confirmAddToCartBtn').addEventListener('click', addToCart);

            document.getElementById('customerSearch').addEventListener('input', fetchCustomers);
            document.getElementById('openCustomerModal').addEventListener('click', () => toggleCustomerModal(true));
            document.querySelectorAll('.close-customer-modal').forEach((btn) => btn.addEventListener('click', () => toggleCustomerModal(false)));
            document.getElementById('customerForm').addEventListener('submit', submitCustomerForm);

            document.getElementById('discountInput').addEventListener('input', renderSummary);
            document.getElementById('applyPromoBtn').addEventListener('click', applyPromo);
            document.getElementById('saveDraftBtn').addEventListener('click', () => confirmOrder(true));
            document.getElementById('confirmOrderBtn').addEventListener('click', () => confirmOrder(false));

            fetchProducts(1);
            renderCart();
        })();
    </script>
    @endpush
</x-admin-layout>
