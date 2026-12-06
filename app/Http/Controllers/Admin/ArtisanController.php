<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\ArtisanRequest;
use App\Models\Artisan;
use Illuminate\Http\RedirectResponse;

class ArtisanController extends AdminController
{
    public function index()
    {
        return view('admin.artisans.index', [
            'artisans' => Artisan::withCount('products')->orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.artisans.create', [
            'artisan' => new Artisan(['is_verified' => false, 'years_experience' => 1]),
        ]);
    }

    public function store(ArtisanRequest $request): RedirectResponse
    {
        $artisan = Artisan::create($this->payload($request));

        return redirect()
            ->route('admin.artisans.index')
            ->with('success', 'Artisan "'.$artisan->name.'" was added.');
    }

    public function edit(Artisan $artisan)
    {
        return view('admin.artisans.edit', ['artisan' => $artisan]);
    }

    public function update(ArtisanRequest $request, Artisan $artisan): RedirectResponse
    {
        $artisan->update($this->payload($request));

        return $this->done('Artisan "'.$artisan->name.'" was updated.');
    }

    public function destroy(Artisan $artisan): RedirectResponse
    {
        if ($artisan->products()->exists()) {
            return $this->failed('This artisan still has '.$artisan->products()->count().' product(s). Reassign them before deleting.');
        }

        $artisan->delete();

        return $this->done('Artisan "'.$artisan->name.'" was removed.');
    }

    public function toggleVerification(Artisan $artisan): RedirectResponse
    {
        $artisan->update(['is_verified' => ! $artisan->is_verified]);

        return $this->done($artisan->name.' is now '.($artisan->is_verified ? 'verified.' : 'unverified.'));
    }

    private function payload(ArtisanRequest $request): array
    {
        $data = $request->validated();
        $data['is_verified'] = $request->boolean('is_verified');

        return $data;
    }
}
