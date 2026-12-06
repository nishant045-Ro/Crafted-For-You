<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\BoxStyleRequest;
use App\Models\BoxStyle;
use Illuminate\Http\RedirectResponse;

class BoxStyleController extends AdminController
{
    public function index()
    {
        return view('admin.box-styles.index', [
            'boxStyles' => BoxStyle::withCount('cartItems')->orderBy('sort_order')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.box-styles.create', [
            'boxStyle' => new BoxStyle(['is_active' => true, 'sort_order' => 0, 'price_adjustment' => 0]),
        ]);
    }

    public function store(BoxStyleRequest $request): RedirectResponse
    {
        $boxStyle = BoxStyle::create($this->payload($request));

        return redirect()
            ->route('admin.box-styles.index')
            ->with('success', 'Box style "'.$boxStyle->name.'" was created.');
    }

    public function edit(BoxStyle $boxStyle)
    {
        return view('admin.box-styles.edit', ['boxStyle' => $boxStyle]);
    }

    public function update(BoxStyleRequest $request, BoxStyle $boxStyle): RedirectResponse
    {
        $boxStyle->update($this->payload($request));

        return $this->done('Box style "'.$boxStyle->name.'" was updated.');
    }

    public function destroy(BoxStyle $boxStyle): RedirectResponse
    {
        if ($boxStyle->cartItems()->exists()) {
            return $this->failed('Customers have already chosen this box style, so it cannot be deleted. Hide it instead.');
        }

        $boxStyle->delete();

        return $this->done('Box style "'.$boxStyle->name.'" was deleted.');
    }

    public function toggle(BoxStyle $boxStyle): RedirectResponse
    {
        $boxStyle->update(['is_active' => ! $boxStyle->is_active]);

        return $this->done($boxStyle->name.' is now '.($boxStyle->is_active ? 'available in the builder.' : 'hidden from the builder.'));
    }

    private function payload(BoxStyleRequest $request): array
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
