<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\PromoCode;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;

class PosController extends Controller
{
    public function index()
    {
        return view('admin.pos.index', [
            'brands' => Brand::query()->orderBy('name')->get(['id', 'name']),
            'categories' => Category::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function products(Request $request)
    {
        $products = Product::query()
            ->active()
            ->when(Schema::hasColumn('products', 'approval_status'), function ($q) {
                $q->where('approval_status', 'approved');
            })
            ->with(['brand:id,name', 'category:id,name', 'colors:id,name', 'sizes:id,name', 'color:id,name', 'size:id,name'])
            ->when($request->filled('brand_id'), fn($q) => $q->where('brand_id', $request->integer('brand_id')))
            ->when($request->filled('category_id'), fn($q) => $q->where('category_id', $request->integer('category_id')))
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = trim((string) $request->string('search'));
                $q->where(function ($inner) use ($search) {
                    $inner->where('name', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(20);

        $payload = $products->through(function ($product) {
            $price = (float) ($product->discount_price ?: $product->price);
            $regularPrice = (float) $product->price;
            $discountPercent = $regularPrice > 0 && $price < $regularPrice
                ? round((($regularPrice - $price) / $regularPrice) * 100, 2)
                : 0;

            return [
                'id' => $product->id,
                'name' => $product->name,
                'sku' => $product->sku,
                'seller_id' => $product->seller_id,
                'price' => $price,
                'regular_price' => $regularPrice,
                'discount_percent' => $discountPercent,
                'quantity' => (int) $product->quantity,
                'sold' => 0,
                'image' => $product->thumbnail ?: $product->image_url,
                'brand' => $product->brand?->name,
                'category' => $product->category?->name,
                'colors' => $product->colors->count()
                    ? $product->colors->map(fn($c) => [
                        'id' => $c->id,
                        'name' => $c->name,
                        'extra_price' => (float) ($c->pivot->extra_price ?? 0),
                    ])->values()->all()
                    : ($product->color ? [[
                        'id' => $product->color->id,
                        'name' => $product->color->name,
                        'extra_price' => 0,
                    ]] : []),
                'sizes' => $product->sizes->count()
                    ? $product->sizes->map(fn($s) => [
                        'id' => $s->id,
                        'name' => $s->name,
                        'extra_price' => (float) ($s->pivot->extra_price ?? 0),
                    ])->values()->all()
                    : ($product->size ? [[
                        'id' => $product->size->id,
                        'name' => $product->size->name,
                        'extra_price' => 0,
                    ]] : []),
            ];
        });

        return response()->json($payload);
    }

    public function customers(Request $request)
    {
        $term = trim((string) $request->string('search'));

        $customers = User::query()
            ->with(['addresses:id,user_id,type,address,area,post_code'])
            ->where(function ($query) use ($term) {
                if ($term !== '') {
                    $query->where('name', 'like', "%{$term}%")
                        ->orWhere('phone', 'like', "%{$term}%")
                        ->orWhere('userid', 'like', "%{$term}%");
                }
            })
            ->whereHas('roles', function ($q) {
                $q->where('name', 'customer');
            })
            ->where('can_access_admin_panel', false)
            ->orderBy('name')
            ->limit(15)
            ->get(['id', 'name', 'phone', 'userid', 'email']);

        return response()->json(
            $customers->map(function ($customer) {
                return [
                    'id' => $customer->id,
                    'name' => $customer->name,
                    'phone' => $customer->phone,
                    'userid' => $customer->userid,
                    'email' => $customer->email,
                    'addresses' => $customer->addresses->map(fn($address) => [
                        'id' => $address->id,
                        'type' => $address->type,
                        'address' => $address->address,
                        'area' => $address->area,
                        'post_code' => $address->post_code,
                    ])->values(),
                ];
            })->values()
        );
    }

    public function storeCustomer(Request $request)
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['nullable', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:60', 'unique:users,phone'],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email'],
            'gender' => ['nullable', 'in:1,2,3'],
        ]);

        $fullName = trim($validated['first_name'] . ' ' . ($validated['last_name'] ?? ''));
        $userId = preg_replace('/\D+/', '', $validated['phone']) ?: ('CUST' . random_int(10000, 99999));

        while (User::query()->where('userid', $userId)->exists()) {
            $userId = 'CUST' . random_int(100000, 999999);
        }

        $user = new User();
        $user->name = $fullName;
        $user->userid = $userId;
        $user->phone = $validated['phone'];
        $user->email = $validated['email'] ?? null;
        $user->gender = isset($validated['gender']) ? (int) $validated['gender'] : null;
        $user->is_active = true;
        $user->can_access_admin_panel = false;
        $user->password = Hash::make(Str::password(12));
        $user->save();
        Role::findOrCreate('customer', 'web');
        $user->syncRoles(['customer']);

        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'phone' => $user->phone,
            'userid' => $user->userid,
            'email' => $user->email,
            'addresses' => [],
        ]);
    }

    public function confirmOrder(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'exists:users,id'],
            'customer_address_id' => ['nullable', 'exists:customer_addresses,id'],
            'payment_method' => ['required', 'string', 'max:100'],
            'currency' => ['required', 'string', 'size:3'],
            'discount_amount' => ['nullable', 'numeric', 'min:0'],
            'promo_code' => ['nullable', 'string', 'max:100'],
            'vat_rate' => ['nullable', 'numeric', 'min:0'],
            'gst_rate' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.color_id' => ['nullable', 'exists:colors,id'],
            'items.*.size_id' => ['nullable', 'exists:sizes,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        $order = DB::transaction(function () use ($validated) {
            if (!empty($validated['customer_address_id'])) {
                $addressBelongsToCustomer = DB::table('customer_addresses')
                    ->where('id', (int) $validated['customer_address_id'])
                    ->where('user_id', (int) $validated['customer_id'])
                    ->exists();

                if (!$addressBelongsToCustomer) {
                    throw ValidationException::withMessages([
                        'customer_address_id' => ['Selected address does not belong to this customer.'],
                    ]);
                }
            }

            $products = Product::query()
                ->with(['colors:id,name', 'sizes:id,name', 'color:id,name', 'size:id,name'])
                ->whereIn('id', collect($validated['items'])->pluck('product_id')->all())
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $items = [];
            $subTotal = 0;
            $sellerSubTotals = [];

            foreach ($validated['items'] as $item) {
                $product = $products->get((int) $item['product_id']);
                if (! $product || ! $product->is_active) {
                    throw ValidationException::withMessages([
                        'items' => ['One of the selected products is unavailable.'],
                    ]);
                }

                $qty = (int) $item['quantity'];
                $colorId = isset($item['color_id']) ? (int) $item['color_id'] : null;
                $sizeId = isset($item['size_id']) ? (int) $item['size_id'] : null;

                if ($colorId && ! $product->colors()->where('colors.id', $colorId)->exists() && $product->color_id !== $colorId) {
                    throw ValidationException::withMessages([
                        'items' => ["Selected color is not valid for {$product->name}."],
                    ]);
                }

                if ($sizeId && ! $product->sizes()->where('sizes.id', $sizeId)->exists() && $product->size_id !== $sizeId) {
                    throw ValidationException::withMessages([
                        'items' => ["Selected size is not valid for {$product->name}."],
                    ]);
                }

                $selectedColor = $colorId
                    ? ($product->colors->firstWhere('id', $colorId) ?: ($product->color && $product->color->id === $colorId ? $product->color : null))
                    : null;

                $selectedSize = $sizeId
                    ? ($product->sizes->firstWhere('id', $sizeId) ?: ($product->size && $product->size->id === $sizeId ? $product->size : null))
                    : null;

                $colorExtra = (float) ($selectedColor?->pivot?->extra_price ?? 0);
                $sizeExtra = (float) ($selectedSize?->pivot?->extra_price ?? 0);

                if ($product->quantity < $qty) {
                    throw ValidationException::withMessages([
                        'items' => ["Insufficient stock for {$product->name}."],
                    ]);
                }

                $unitPrice = (float) ($product->discount_price ?: $product->price) + $colorExtra + $sizeExtra;
                $lineTotal = $unitPrice * $qty;
                $subTotal += $lineTotal;

                $items[] = [
                    'product' => $product,
                    'qty' => $qty,
                    'seller_id' => $product->seller_id,
                    'color_id' => $selectedColor?->id,
                    'size_id' => $selectedSize?->id,
                    'color_name' => $selectedColor?->name,
                    'size_name' => $selectedSize?->name,
                    'unit_price' => $unitPrice,
                    'line_total' => $lineTotal,
                ];

                if ($product->seller_id) {
                    $sellerSubTotals[$product->seller_id] = ($sellerSubTotals[$product->seller_id] ?? 0) + $lineTotal;
                }
            }

            $manualDiscount = min((float) ($validated['discount_amount'] ?? 0), $subTotal);
            $promoResult = $this->resolvePromoDiscount(
                $validated['promo_code'] ?? null,
                (int) $validated['customer_id'],
                $subTotal,
                array_keys($sellerSubTotals),
                $sellerSubTotals
            );
            $promoDiscount = min($promoResult['discount'], max($subTotal - $manualDiscount, 0));
            $taxableAmount = max($subTotal - $manualDiscount - $promoDiscount, 0);
            $vatRate = (float) ($validated['vat_rate'] ?? 2);
            $gstRate = (float) ($validated['gst_rate'] ?? 3);
            $vatAmount = round(($taxableAmount * $vatRate) / 100, 2);
            $gstAmount = round(($taxableAmount * $gstRate) / 100, 2);
            $taxTotal = $vatAmount + $gstAmount;
            $grandTotal = round($taxableAmount + $taxTotal, 2);

            $order = Order::create([
                'user_id' => (int) $validated['customer_id'],
                'customer_address_id' => !empty($validated['customer_address_id']) ? (int) $validated['customer_address_id'] : null,
                'promo_code_id' => $promoResult['promo']?->id,
                'order_number' => Order::generateOrderNumber(),
                'status' => 'pending',
                'sub_total' => round($subTotal, 2),
                'total_amount' => $grandTotal,
                'currency' => strtoupper($validated['currency']),
                'payment_method' => $validated['payment_method'],
                'promo_code' => $promoResult['promo']?->code,
                'manual_discount_amount' => round($manualDiscount, 2),
                'promo_discount_amount' => round($promoDiscount, 2),
                'tax_amount' => round($taxTotal, 2),
                'notes' => $validated['notes'] ?? null,
            ]);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'previous_status' => null,
                'new_status' => $order->status,
                'changed_by' => auth()->id(),
                'note' => 'Order created from POS by ' . (auth()->user()->name ?? 'System'),
            ]);

            foreach ($items as $item) {
                $item['product']->decrement('quantity', $item['qty']);

                $order->items()->create([
                    'product_id' => $item['product']->id,
                    'color_id' => $item['color_id'],
                    'size_id' => $item['size_id'],
                    'product_name' => $item['product']->name,
                    'sku' => $item['product']->sku,
                    'color_name' => $item['color_name'],
                    'size_name' => $item['size_name'],
                    'quantity' => $item['qty'],
                    'unit_price' => $item['unit_price'],
                    'line_discount' => 0,
                    'line_tax' => 0,
                    'line_total' => round($item['line_total'], 2),
                ]);
            }

            return [
                'order' => $order,
                'summary' => [
                    'sub_total' => round($subTotal, 2),
                    'manual_discount' => round($manualDiscount, 2),
                    'promo_code' => $promoResult['promo']?->code,
                    'promo_discount' => round($promoDiscount, 2),
                    'discount' => round($manualDiscount + $promoDiscount, 2),
                    'vat_amount' => $vatAmount,
                    'gst_amount' => $gstAmount,
                    'tax_total' => round($taxTotal, 2),
                    'grand_total' => $grandTotal,
                ],
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Order confirmed successfully.',
            'order_id' => $order['order']->id,
            'order_number' => $order['order']->order_number,
            'summary' => $order['summary'],
            'redirect' => route('admin.orders.show', $order['order']),
        ]);
    }

    public function applyPromo(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'exists:users,id'],
            'promo_code' => ['required', 'string', 'max:100'],
            'sub_total' => ['required', 'numeric', 'min:0'],
            'seller_ids' => ['nullable', 'array'],
            'seller_ids.*' => ['integer'],
        ]);

        try {
            $result = $this->resolvePromoDiscount(
                $validated['promo_code'],
                (int) $validated['customer_id'],
                (float) $validated['sub_total'],
                $validated['seller_ids'] ?? []
            );

            return response()->json([
                'success' => true,
                'code' => $result['promo']?->code,
                'discount' => round($result['discount'], 2),
                'discount_type' => $result['promo']?->discount_type,
                'message' => 'Promo code applied successfully.',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->validator->errors()->first('promo_code') ?: 'Promo code is invalid.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to apply promo code. ' . $e->getMessage(),
            ], 500);
        }
    }

    private function resolvePromoDiscount(
        ?string $promoCode,
        int $customerId,
        float $subTotal,
        array $sellerIds = [],
        array $sellerSubTotals = []
    ): array {
        $code = strtoupper(trim((string) $promoCode));
        if ($code === '') {
            return ['promo' => null, 'discount' => 0.0];
        }

        $promo = PromoCode::query()
            ->with('sellers:id')
            ->where('code', $code)
            ->where('is_active', true)
            ->first();

        if (! $promo) {
            throw ValidationException::withMessages([
                'promo_code' => ['Promo code is invalid or inactive.'],
            ]);
        }

        $now = now();
        if ($promo->starts_at && $now->lt($promo->starts_at)) {
            throw ValidationException::withMessages([
                'promo_code' => ['Promo code is not active yet.'],
            ]);
        }

        if ($promo->ends_at && $now->gt($promo->ends_at)) {
            throw ValidationException::withMessages([
                'promo_code' => ['Promo code has expired.'],
            ]);
        }

        if ($promo->per_user_limit) {
            $usedCount = Order::query()
                ->where('user_id', $customerId)
                ->where('promo_code_id', $promo->id)
                ->where('status', '!=', 'cancelled')
                ->count();

            if ($usedCount >= (int) $promo->per_user_limit) {
                throw ValidationException::withMessages([
                    'promo_code' => ['Promo code usage limit reached for this customer.'],
                ]);
            }
        }

        $applicableSellerIds = $promo->sellers->pluck('id')->map(fn($id) => (int) $id)->all();
        if (! empty($applicableSellerIds) && ! array_intersect($applicableSellerIds, array_map('intval', $sellerIds))) {
            throw ValidationException::withMessages([
                'promo_code' => ['Promo code is not applicable to selected shop products.'],
            ]);
        }

        $eligibleSubTotal = $subTotal;
        if (! empty($applicableSellerIds) && ! empty($sellerSubTotals)) {
            $eligibleSubTotal = 0;
            foreach ($applicableSellerIds as $sellerId) {
                $eligibleSubTotal += (float) ($sellerSubTotals[$sellerId] ?? 0);
            }
        }

        if ($eligibleSubTotal < (float) $promo->min_order_amount) {
            throw ValidationException::withMessages([
                'promo_code' => ['Minimum order amount not reached for this promo code.'],
            ]);
        }

        $discount = 0.0;
        if ($promo->discount_type === PromoCode::TYPE_PERCENTAGE) {
            $discount = ($eligibleSubTotal * (float) $promo->discount_value) / 100;
        } else {
            $discount = (float) $promo->discount_value;
        }

        if ($promo->max_discount_amount !== null) {
            $discount = min($discount, (float) $promo->max_discount_amount);
        }

        $discount = min($discount, $eligibleSubTotal);

        return [
            'promo' => $promo,
            'discount' => round($discount, 2),
        ];
    }
}

