<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAddressRequest;
use App\Models\Address;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class AddressController extends Controller
{
    public function store(StoreAddressRequest $request): RedirectResponse
    {
        $user = $request->user();
        $isFirst = $user->addresses()->count() === 0;

        DB::transaction(function () use ($user, $request, $isFirst) {
            if ($request->boolean('is_default') || $isFirst) {
                $user->addresses()->update(['is_default' => false]);
            }

            $user->addresses()->create($request->validated() + [
                'is_default' => $request->boolean('is_default') || $isFirst,
            ]);
        });

        return back()->with('success', 'Delivery address saved.');
    }

    public function destroy(Address $address): RedirectResponse
    {
        abort_unless($address->user_id === auth()->id(), 403);

        if ($address->is_default && $address->user->addresses()->count() > 1) {
            $address->user->addresses()
                ->where('id', '!=', $address->id)
                ->orderByDesc('is_default')
                ->first()
                ?->update(['is_default' => true]);
        }

        $address->delete();

        return back()->with('success', 'Address removed.');
    }

    public function setDefault(Address $address): RedirectResponse
    {
        abort_unless($address->user_id === auth()->id(), 403);

        auth()->user()->addresses()->update(['is_default' => false]);
        $address->update(['is_default' => true]);

        return back()->with('success', 'Default delivery address updated.');
    }
}
