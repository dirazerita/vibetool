<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\License;
use App\Models\LicenseDevice;
use App\Models\Order;
use App\Models\Product;
use App\Services\OrderPaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class LicenseController extends Controller
{
    public function index()
    {
        $products = Product::where('product_type', 'software')
            ->withCount([
                'licenses as total_licenses',
                'licenses as available_licenses' => function ($q) {
                    $q->available();
                },
                'orders as paid_orders' => function ($q) {
                    $q->where('status', 'paid');
                },
                'orders as waiting_orders' => function ($q) {
                    $q->where('status', 'paid')->whereDoesntHave('license');
                },
            ])
            ->orderBy('title')
            ->paginate(20);

        return view('admin.licenses.index', compact('products'));
    }

    public function show(Product $product)
    {
        abort_unless($product->isSoftware(), 404);

        $licenses = $product->licenses()
            ->with(['user', 'order', 'devices' => function ($q) {
                $q->orderBy('first_seen_at');
            }])
            ->withCount('devices')
            ->orderByRaw('assigned_at IS NULL DESC')
            ->orderBy('assigned_at', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(30);
        $licenses->getCollection()->each->setRelation('product', $product);

        $pendingOrders = Order::where('product_id', $product->id)
            ->where('status', 'paid')
            ->whereDoesntHave('license')
            ->with('user')
            ->orderBy('created_at')
            ->get();

        $availableCount = $product->licenses()->available()->count();

        $durations = License::DURATIONS;
        $buyerDuration = $product->packages()->where('is_active', true)->exists()
            ? 'Sesuai paket yang dibeli'
            : ($durations[$product->license_duration] ?? 'Lifetime');

        return view('admin.licenses.show', compact('product', 'licenses', 'pendingOrders', 'availableCount', 'durations', 'buyerDuration'));
    }

    /** Kuncinya dibuat otomatis, kecuali admin menempel kuncinya sendiri. Langsung bisa dipakai di software. */
    public function store(Request $request, Product $product)
    {
        abort_unless($product->isSoftware(), 404);

        $data = $request->validate([
            'count' => 'required_without:keys|integer|min:1|max:100',
            'device_limit' => 'required|integer|min:1|max:100',
            'duration' => ['required', Rule::in(array_keys(License::DURATIONS))],
            'owner_name' => 'nullable|string|max:100',
            'keys' => 'nullable|string',
        ]);

        $own = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $data['keys'] ?? '')), 'strlen'));
        if (array_filter($own, fn ($key) => mb_strlen($key) > 255)) {
            return back()->withErrors(['keys' => 'Ada baris yang terlalu panjang. Tulis satu kunci per baris.'])->withInput();
        }

        $created = DB::transaction(function () use ($product, $own, $data) {
            $created = [];
            foreach ($own ?: range(1, $data['count']) as $line) {
                $key = $own ? $line : License::newKey($product->id);
                if ($own && $product->licenses()->where('key', $key)->exists()) {
                    continue;
                }
                $created[] = $product->licenses()->create([
                    'key' => $key,
                    'owner_name' => $data['owner_name'] ?? null,
                    'max_devices' => $data['device_limit'],
                    'duration' => $data['duration'],
                ])->key;
            }

            return $created;
        });

        if (! $created) {
            return back()->withErrors(['keys' => 'Semua kunci itu sudah ada di produk ini.'])->withInput();
        }

        $page = redirect()->route('admin.licenses.show', $product);
        if (! $own) {
            return $page->with('new_keys', $created);
        }
        $skipped = count($own) - count($created);

        return $page->with('success', count($created).' lisensi dibuat.'.($skipped ? " {$skipped} kunci dilewati karena sudah ada." : ''));
    }

    /** Jumlah PC (perangkat) yang boleh memakai satu kunci pembeli. Kunci buatan admin punya angkanya sendiri. */
    public function updateMaxDevices(Request $request, Product $product)
    {
        abort_unless($product->isSoftware(), 404);

        $product->update($request->validate(['max_devices' => 'required|integer|min:1|max:100']));

        return back()->with('success', "Satu kunci pembeli {$product->title} sekarang bisa dipakai di {$product->max_devices} PC.");
    }

    public function update(Request $request, License $license)
    {
        $data = $request->validate([
            'max_devices' => 'nullable|integer|min:1|max:100',
            'duration_preset' => ['nullable', Rule::in([...array_keys(License::DURATIONS), 'custom'])],
            'expires_at' => 'nullable|required_if:duration_preset,custom|date|before:2038-01-01',
            'owner_name' => 'nullable|string|max:100',
        ]);

        $made = $license->duration !== null; // dibuat admin, bukan dari pesanan

        if (isset($data['max_devices'])) {
            // Kunci pembeli yang angkanya sama dengan produknya tetap mengikuti pengaturan produk.
            $limit = (int) $data['max_devices'];
            $license->max_devices = ! $made && $limit === $license->product->max_devices ? null : $limit;
        }
        if ($made && array_key_exists('owner_name', $data)) {
            $license->owner_name = $data['owner_name'];
        }

        $preset = $data['duration_preset'] ?? null;
        if ($preset === 'custom') {
            $license->expires_at = $data['expires_at'];
        } elseif ($preset && $license->isWaiting()) {
            $license->fill(['duration' => $preset, 'expires_at' => null]);
        } elseif ($preset) {
            $license->expires_at = License::expiryFor($preset, $license->assigned_at ?? $license->created_at);
        }
        $license->save();

        return redirect()->route('admin.licenses.show', $license->product_id)->with('success', 'Lisensi berhasil diperbarui.');
    }

    public function destroy(License $license)
    {
        $productId = $license->product_id;
        $license->delete();

        return redirect()->route('admin.licenses.show', $productId)->with('success', 'Lisensi berhasil dihapus.');
    }

    public function resetDevices(License $license)
    {
        $deleted = $license->devices()->delete();

        return redirect()
            ->route('admin.licenses.show', $license->product_id)
            ->with('success', "{$deleted} perangkat dilepas dari lisensi {$license->key}.");
    }

    public function deleteDevice(License $license, LicenseDevice $device)
    {
        abort_unless((int) $device->license_id === (int) $license->id, 404);
        $device->delete();

        return redirect()
            ->route('admin.licenses.show', $license->product_id)
            ->with('success', "Perangkat dilepas dari lisensi {$license->key}.");
    }

    public function assignOrder(Order $order, OrderPaymentService $service)
    {
        if ($order->status !== 'paid') {
            return back()->withErrors(['order' => 'Order belum dibayar.']);
        }

        if ($order->license) {
            return back()->withErrors(['order' => 'Order sudah memiliki lisensi.']);
        }

        $product = $order->product;
        if (! $product || ! $product->isSoftware()) {
            return back()->withErrors(['order' => 'Produk bukan software.']);
        }

        $service->assignLicense($order);

        return back()->with('success', 'Lisensi berhasil di-generate dan dialokasikan ke order #'.$order->id.'.');
    }
}
