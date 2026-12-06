<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\PersonalizationOptionRequest;
use App\Models\PersonalizationOption;
use Illuminate\Http\RedirectResponse;

class PersonalizationOptionController extends AdminController
{
    public function index()
    {
        return view('admin.personalizations.index', [
            'options' => PersonalizationOption::withCount('cartItems')->orderBy('sort_order')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.personalizations.create', [
            'option' => new PersonalizationOption([
                'is_active' => true,
                'sort_order' => 0,
                'price' => 50,
                'type' => 'message',
            ]),
        ]);
    }

    public function store(PersonalizationOptionRequest $request): RedirectResponse
    {
        $option = PersonalizationOption::create($this->payload($request));

        return redirect()
            ->route('admin.personalizations.index')
            ->with('success', 'Personalization option "'.$option->name.'" was created.');
    }

    public function edit(PersonalizationOption $personalization_option)
    {
        return view('admin.personalizations.edit', ['option' => $personalization_option]);
    }

    public function update(PersonalizationOptionRequest $request, PersonalizationOption $personalization_option): RedirectResponse
    {
        $personalization_option->update($this->payload($request));

        return $this->done('Personalization option "'.$personalization_option->name.'" was updated.');
    }

    public function destroy(PersonalizationOption $personalization_option): RedirectResponse
    {
        if ($personalization_option->cartItems()->exists()) {
            return $this->failed('Customers have already used this option, so it cannot be deleted. Hide it instead.');
        }

        $personalization_option->delete();

        return $this->done('Personalization option "'.$personalization_option->name.'" was deleted.');
    }

    public function toggle(PersonalizationOption $personalization_option): RedirectResponse
    {
        $personalization_option->update(['is_active' => ! $personalization_option->is_active]);

        return $this->done($personalization_option->name.' is now '.($personalization_option->is_active ? 'available in the builder.' : 'hidden from the builder.'));
    }

    private function payload(PersonalizationOptionRequest $request): array
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $data['max_length'] = $request->input('max_length') ?: null;

        return $data;
    }
}
