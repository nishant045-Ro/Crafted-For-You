<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGiftBoxRequest;
use App\Models\BoxSize;
use App\Models\BoxStyle;
use App\Models\Cart;
use App\Models\Category;
use App\Models\PersonalizationOption;
use App\Services\GiftBoxService;
use Illuminate\Http\Request;

class GiftBoxController extends Controller
{
    public function __construct(private readonly GiftBoxService $giftBoxes) {}

    public function create(Request $request)
    {
        $boxSizes = BoxSize::active()->orderBy('capacity')->get();

        $selectedSizeId = $request->integer('size') ?: $boxSizes->first()?->id;
        $selectedStyleId = $request->integer('style') ?: BoxStyle::active()->first()?->id;

        $summary = $this->giftBoxes->build(
            (int) $selectedSizeId,
            $selectedStyleId ? (int) $selectedStyleId : null,
            $request->integer('personalization') ?: null,
            $request->input('contents', []),
        );

        return view('giftbox.builder', [
            'boxSizes' => $boxSizes,
            'boxStyles' => BoxStyle::active()->orderBy('sort_order')->get(),
            'personalizations' => PersonalizationOption::active()->orderBy('sort_order')->get(),
            'categories' => Category::active()->orderBy('sort_order')->get(),
            'products' => \App\Models\Product::active()->inStock()->with('category')->orderBy('name')->get(),
            'selectedSizeId' => $selectedSizeId,
            'selectedStyleId' => $selectedStyleId,
            'selectedPersonalizationId' => $request->integer('personalization') ?: null,
            'contents' => $request->input('contents', []),
            'summary' => $summary,
        ]);
    }

    public function store(StoreGiftBoxRequest $request)
    {
        $cart = Cart::current();

        $item = $this->giftBoxes->addToCart(
            cart: $cart,
            boxSizeId: (int) $request->input('box_size_id'),
            boxStyleId: $request->input('box_style_id') ? (int) $request->input('box_style_id') : null,
            personalizationId: $request->input('personalization_id') ? (int) $request->input('personalization_id') : null,
            contents: $request->input('contents', []),
            quantity: (int) $request->input('quantity'),
            personalizationText: $request->input('personalization_text'),
            recipientName: $request->input('recipient_name'),
            giftMessage: $request->input('gift_message'),
            notes: $request->input('notes'),
        );

        return redirect()
            ->route('cart.index')
            ->with('success', $item->display_name.' has been added to your cart.');
    }
}
