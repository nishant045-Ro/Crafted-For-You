<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\BoxSizeRequest;
use App\Models\BoxSize;
use Illuminate\Http\RedirectResponse;

class BoxSizeController extends AdminController
{
    public function index()
    {
        return view('admin.box-sizes.index', [
            'boxSizes' => BoxSize::withCount('cartItems')->orderBy('capacity')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.box-sizes.create', [
            'boxSize' => new BoxSize(['is_active' => true, 'sort_order' => 0, 'base_price' => 450, 'capacity' => 3]),
        ]);
    }

    public function store(BoxSizeRequest $request): RedirectResponse
    {
        $boxSize = BoxSize::create($this->payload($request));

        return redirect()
            ->route('admin.box-sizes.index')
            ->with('success', 'Box size "'.$boxSize->name.'" was created.');
    }

    public function edit(BoxSize $boxSize)
    {
        return view('admin.box-sizes.edit', ['boxSize' => $boxSize]);
    }

    public function update(BoxSizeRequest $request, BoxSize $boxSize): RedirectResponse
    {
        $boxSize->update($this->payload($request));

        return $this->done('Box size "'.$boxSize->name.'" was updated.');
    }

    public function destroy(BoxSize $boxSize): RedirectResponse
    {
        if ($boxSize->cartItems()->exists()) {
            return $this->failed('Customers have already used this box size, so it cannot be deleted. Hide it instead.');
        }

        $boxSize->delete();

        return $this->done('Box size "'.$boxSize->name.'" was deleted.');
    }

    public function toggle(BoxSize $boxSize): RedirectResponse
    {
        $boxSize->update(['is_active' => ! $boxSize->is_active]);

        return $this->done($boxSize->name.' is now '.($boxSize->is_active ? 'available in the builder.' : 'hidden from the builder.'));
    }

    private function payload(BoxSizeRequest $request): array
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
