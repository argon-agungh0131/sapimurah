<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class StorefrontController extends Controller
{
    /**
     * Display the Sapi Murah storefront and cattle catalog.
     */
    public function index(Request $request): View
    {
        $catalog = collect(config('qurban.cattle', []));
        $breeds = $catalog->pluck('breed')->unique()->values();

        $selectedBreed = $request->string('jenis')->toString();
        $selectedSort = $request->string('urut')->toString();
        $searchQuery = trim($request->string('cari')->toString());

        $filtered = $this->filterCattle($catalog, $selectedBreed, $searchQuery, $selectedSort);

        return view('storefront.home', [
            'store' => config('qurban.store'),
            'allCattle' => $catalog->values(),
            'cattle' => $filtered->values(),
            'breeds' => $breeds,
            'deliveryZones' => config('qurban.delivery_zones', []),
            'shariaChecks' => config('qurban.sharia_checks', []),
            'faqs' => config('qurban.faqs', []),
            'selectedBreed' => $selectedBreed,
            'selectedSort' => $selectedSort,
            'searchQuery' => $searchQuery,
        ]);
    }

    /**
     * Display the detail page for a specific cattle entry.
     */
    public function show(string $slug): View
    {
        $catalog = collect(config('qurban.cattle', []));
        $cow = $catalog->firstWhere('slug', $slug);

        abort_if($cow === null, 404);

        $alternatives = $catalog
            ->reject(fn (array $item): bool => $item['slug'] === $slug)
            ->sortBy(fn (array $item): int => abs($item['price'] - $cow['price']))
            ->take(3)
            ->values();

        return view('storefront.detail', [
            'store' => config('qurban.store'),
            'cow' => $cow,
            'alternatives' => $alternatives,
            'deliveryZones' => config('qurban.delivery_zones', []),
            'shariaChecks' => config('qurban.sharia_checks', []),
        ]);
    }

    /**
     * Display the Idul Adha sharia eligibility, delivery schedule, and static order terms page.
     */
    public function syarat(): View
    {
        return view('storefront.syarat', [
            'store' => config('qurban.store'),
            'deliveryZones' => config('qurban.delivery_zones', []),
            'shariaChecks' => config('qurban.sharia_checks', []),
            'faqs' => config('qurban.faqs', []),
        ]);
    }

    /**
     * Validate and build an order summary receipt without requiring a database.
     */
    public function previewOrder(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'min:3', 'max:100'],
            'customer_phone' => ['required', 'string', 'regex:/^[0-9+\-\s]{9,18}$/'],
            'delivery_zone' => ['required', 'string', 'max:150'],
            'delivery_slot' => ['required', 'in:H-3 Idul Adha,H-2 Idul Adha,H-1 Idul Adha,Hari Tasyrik (H+1)'],
            'delivery_address' => ['required', 'string', 'min:10', 'max:300'],
            'shahibul_names' => ['nullable', 'string', 'max:400'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id' => ['required', 'string'],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:20'],
        ], [
            'customer_name.required' => 'Nama pemesan wajib diisi.',
            'customer_name.min' => 'Nama pemesan minimal 3 karakter.',
            'customer_phone.required' => 'Nomor WhatsApp pemesan wajib diisi.',
            'customer_phone.regex' => 'Format nomor WhatsApp tidak valid (gunakan 9 sampai 18 digit angka).',
            'delivery_zone.required' => 'Zona pengantaran wajib dipilih.',
            'delivery_slot.required' => 'Jadwal kirim wajib dipilih.',
            'delivery_address.required' => 'Alamat lengkap pengiriman wajib diisi.',
            'delivery_address.min' => 'Alamat pengiriman minimal 10 karakter agar armada mudah menemukan lokasi.',
            'items.required' => 'Pilih minimal 1 ekor sapi terlebih dahulu sebelum membuat ringkasan pesanan.',
        ]);

        $catalogById = collect(config('qurban.cattle', []))->keyBy('id');
        $zonesByName = collect(config('qurban.delivery_zones', []))->keyBy('zone');

        $lineItems = [];
        $subtotal = 0;

        foreach ($validated['items'] as $requestedItem) {
            $cow = $catalogById->get($requestedItem['id']);
            if ($cow === null) {
                continue;
            }
            $qty = (int) $requestedItem['qty'];
            $lineTotal = $cow['price'] * $qty;
            $subtotal += $lineTotal;

            $lineItems[] = [
                'id' => $cow['id'],
                'name' => $cow['name'],
                'weight_range' => "{$cow['weight_min']}-{$cow['weight_max']} kg",
                'unit_price' => $cow['price'],
                'qty' => $qty,
                'line_total' => $lineTotal,
            ];
        }

        if ($lineItems === []) {
            $message = 'Item sapi yang dipilih tidak ditemukan di katalog.';
            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 422);
            }

            return back()->withErrors(['items' => $message])->withInput();
        }

        $zone = $zonesByName->get($validated['delivery_zone']);
        $shippingFee = $zone['fee'] ?? 0;
        $grandTotal = $subtotal + $shippingFee;
        $reference = 'SM-' . date('Y') . '-' . strtoupper(Str::random(5));

        $receipt = [
            'reference' => $reference,
            'created_at' => now()->format('d M Y, H:i') . ' WIB',
            'customer_name' => $validated['customer_name'],
            'customer_phone' => $validated['customer_phone'],
            'delivery_zone' => $validated['delivery_zone'],
            'delivery_slot' => $validated['delivery_slot'],
            'delivery_address' => $validated['delivery_address'],
            'shahibul_names' => trim((string) ($validated['shahibul_names'] ?? '')),
            'items' => $lineItems,
            'subtotal' => $subtotal,
            'shipping_fee' => $shippingFee,
            'grand_total' => $grandTotal,
            'whatsapp_url' => $this->buildWhatsAppUrl($reference, $validated, $lineItems, $grandTotal),
        ];

        $request->session()->put('last_order', $receipt);

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'ok',
                'receipt' => $receipt,
            ]);
        }

        return redirect()->route('home')->with('order_receipt', $receipt);
    }

    /**
     * Filter and sort cattle entries using the same rules as the client-side filter.
     */
    private function filterCattle($catalog, string $breed, string $search, string $sort)
    {
        $filtered = $catalog;

        if ($breed !== '' && $breed !== 'Semua') {
            $filtered = $filtered->filter(
                fn (array $item): bool => mb_strtolower($item['breed']) === mb_strtolower($breed)
            );
        }

        if ($search !== '') {
            $needle = mb_strtolower($search);
            $filtered = $filtered->filter(function (array $item) use ($needle): bool {
                $haystack = mb_strtolower("{$item['name']} {$item['breed']} {$item['category']} {$item['summary']}");
                return str_contains($haystack, $needle);
            });
        }

        return match ($sort) {
            'termurah' => $filtered->sortBy('price'),
            'terberat' => $filtered->sortByDesc('weight_max'),
            'terkecil' => $filtered->sortBy('weight_min'),
            default => $filtered,
        };
    }

    /**
     * Build a prefilled WhatsApp message link for confirming stock with the farm admin.
     */
    private function buildWhatsAppUrl(string $reference, array $customer, array $items, int $grandTotal): string
    {
        $waNumber = config('qurban.store.whatsapp', '6281200000000');
        $lines = [
            "Assalamualaikum admin Sapi Murah, saya ingin konfirmasi pemesanan qurban ({$reference}):",
            "Pemesan: {$customer['customer_name']} ({$customer['customer_phone']})",
            "Jadwal antar: {$customer['delivery_slot']} - {$customer['delivery_zone']}",
            "Alamat: {$customer['delivery_address']}",
            '',
            'Daftar Sapi:',
        ];

        foreach ($items as $item) {
            $formattedLine = number_format($item['line_total'], 0, ',', '.');
            $lines[] = "- {$item['name']} ({$item['weight_range']}) x{$item['qty']} = Rp {$formattedLine}";
        }

        if (! empty($customer['shahibul_names'])) {
            $lines[] = '';
            $lines[] = "Atas nama shahibul qurban: {$customer['shahibul_names']}";
        }

        $lines[] = '';
        $lines[] = 'Estimasi Total: Rp ' . number_format($grandTotal, 0, ',', '.');

        return 'https://wa.me/' . $waNumber . '?text=' . rawurlencode(implode("\n", $lines));
    }
}
