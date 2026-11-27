<?php

namespace Modules\CustomerModule\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Modules\CustomerModule\Models\Address;
use Modules\CustomerModule\Requests\StoreAddressRequest;
use Modules\CustomerModule\Requests\UpdateAddressRequest;

class AddressController extends Controller
{
    public function index(Request $request): JsonResponse|View
    {
        $addresses = $request->user()->addresses()->orderByDesc('is_default')->latest()->get();

        return $request->expectsJson()
            ? response()->json($addresses)
            : view('addresses.index', compact('addresses'));
    }

    public function store(StoreAddressRequest $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();

        $address = DB::transaction(function () use ($request, $validated): Address {
            if ($validated['is_default'] ?? false) {
                $request->user()->addresses()->update(['is_default' => false]);
            }

            return $request->user()->addresses()->create($validated);
        });

        return $request->expectsJson()
            ? response()->json($address, 201)
            : redirect()->route('addresses.index')->with('success', 'Alamat berhasil ditambahkan.');
    }

    public function update(UpdateAddressRequest $request, Address $address): JsonResponse|RedirectResponse
    {
        $address = $request->user()->addresses()->findOrFail($address->id);
        $validated = $request->validated();

        DB::transaction(function () use ($address, $validated): void {
            if ($validated['is_default'] ?? false) {
                $address->user->addresses()->where('id', '!=', $address->id)->update(['is_default' => false]);
            }

            $address->update($validated);
        });

        return $request->expectsJson()
            ? response()->json($address->fresh())
            : redirect()->route('addresses.index')->with('success', 'Alamat berhasil diperbarui.');
    }

    public function destroy(Request $request, Address $address): JsonResponse|RedirectResponse
    {
        $request->user()->addresses()->findOrFail($address->id)->delete();

        return $request->expectsJson()
            ? response()->json(status: 204)
            : redirect()->route('addresses.index')->with('success', 'Alamat berhasil dihapus.');
    }
}
