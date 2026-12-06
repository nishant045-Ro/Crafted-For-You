<?php

namespace Database\Seeders;

use App\Models\Artisan;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::pluck('id', 'slug');
        $artisans = Artisan::pluck('id', 'slug');

        $products = [
            // Scented candles
            ['slug' => 'sandalwood-soy-candle', 'name' => 'Sandalwood Soy Candle', 'category' => 'candles', 'artisan' => 'maya-lama', 'price' => 1250, 'sale_price' => 990, 'stock' => 24, 'weight_grams' => 320, 'dimensions' => '9 x 9 x 10 cm', 'lead_time_days' => 2, 'featured' => true,
                'short_description' => 'A slow-burning soy candle scented with warm sandalwood and a hint of cedar.',
                'description' => "Hand-poured in small batches from 100% soy wax, this candle is scented with pure sandalwood and cedarwood essential oils. It gives off a gentle, long-lasting scent that suits bedrooms and living rooms.\n\nThe glass jar is reusable and the wick is lead-free cotton. Burn time is approximately 45 hours."],
            ['slug' => 'beeswax-taper-candles', 'name' => 'Hand-Dipped Beeswax Tapers', 'category' => 'candles', 'artisan' => 'sita-gurung', 'price' => 720, 'stock' => 30, 'weight_grams' => 240, 'dimensions' => '25 x 8 x 8 cm', 'lead_time_days' => 3,
                'short_description' => 'Six naturally scented beeswax tapers, hand-dipped fourteen times.',
                'description' => "Made by hand-dipping cotton string into melted beeswax fourteen times so each taper is even and slow burning. The wax is sourced from apiaries in the Kathmandu valley and left completely unscented, giving a clean honey scent.\n\nSold as a set of six. Each taper burns for roughly seven hours."],
            ['slug' => 'rose-soy-candle', 'name' => 'Rose & Vanilla Soy Candle', 'category' => 'candles', 'artisan' => 'maya-lama', 'price' => 1350, 'stock' => 18, 'weight_grams' => 340, 'dimensions' => '9 x 9 x 10 cm', 'lead_time_days' => 2, 'featured' => true,
                'short_description' => 'Soft rose and warm vanilla, poured into a reusable amber glass jar.',
                'description' => 'A romantic blend of rose and vanilla absolute oils in a soy wax base. The amber glass jar filters the light so the candle glows warmly on a shelf or table.\n\nBurn time is approximately 45 hours.'],

            // Clay & pottery
            ['slug' => 'terracotta-mug', 'name' => 'Terracotta Coffee Mug', 'category' => 'pottery', 'artisan' => 'maya-lama', 'price' => 950, 'stock' => 20, 'weight_grams' => 420, 'dimensions' => '12 x 9 x 10 cm', 'lead_time_days' => 3, 'featured' => true,
                'short_description' => 'A wheel-thrown terracotta mug that keeps drinks warm and is dishwasher friendly.',
                'description' => "Thrown on a manual wheel from locally sourced clay and fired in a traditional kiln. Unglazed inside, so your tea or coffee stays warm longer, while the outer surface is finished with a food-safe terracotta slip.\n\nEach mug is approximately 350ml. Small variations in colour and shape are part of the handmade process."],
            ['slug' => 'stoneware-planter', 'name' => 'Glazed Stoneware Planter', 'category' => 'pottery', 'artisan' => 'maya-lama', 'price' => 1650, 'stock' => 12, 'weight_grams' => 1100, 'dimensions' => '16 x 16 x 17 cm', 'lead_time_days' => 4,
                'short_description' => 'A stoneware planter with a drainage hole and a soft sage mineral glaze.',
                'description' => 'Made from high-fired stoneware, this planter is built to survive outdoor use and indoor watering without cracking. It comes with a matching drainage tray.\n\nThe glaze is mixed from minerals collected around the valley and fired at 1180 degrees, giving a soft, slightly speckled finish.'],
            ['slug' => 'kurkure-vase', 'name' => 'Kurkure Water Vase', 'category' => 'pottery', 'artisan' => 'maya-lama', 'price' => 2250, 'stock' => 6, 'weight_grams' => 1600, 'dimensions' => '20 x 20 x 28 cm', 'lead_time_days' => 5,
                'short_description' => 'A tall decorative vase with traditional carved kurkure patterning.',
                'description' => "Carved by hand with a traditional kurkure pattern before firing, so the design catches the light from every angle. Holds fresh or dried flowers and looks good empty on a shelf.\n\nWater-tight glaze inside. About 28cm tall."],

            // Textiles
            ['slug' => 'block-print-scarf', 'name' => 'Block Print Cotton Scarf', 'category' => 'textiles', 'artisan' => 'sita-gurung', 'price' => 1150, 'sale_price' => 890, 'stock' => 22, 'weight_grams' => 180, 'dimensions' => '180 x 70 cm', 'lead_time_days' => 2, 'featured' => true,
                'short_description' => 'Hand block-printed pure cotton scarf dyed with natural madder root.',
                'description' => "Printed by hand using carved wooden blocks and dyed with madder root, a dye sourced from local plants. The cotton is soft, breathable and light enough for all seasons.\n\nEvery scarf is printed by hand, so the pattern varies slightly. That variation is the signature of the craft, not a flaw."],
            ['slug' => 'handloom-table-runner', 'name' => 'Handloom Table Runner', 'category' => 'textiles', 'artisan' => 'sita-gurung', 'price' => 1850, 'stock' => 14, 'weight_grams' => 260, 'dimensions' => '180 x 40 cm', 'lead_time_days' => 3,
                'short_description' => 'A pit-loom woven cotton runner with traditional geometric borders.',
                'description' => 'Woven on a traditional pit loom in Bhaktapur using locally spun cotton. The border pattern is drawn from classic Newari geometric motifs.\n\nMachine washable on a gentle cycle. Unfinished edges are fringed by hand.'],
            ['slug' => 'felt-coaster-set', 'name' => 'Wool Felt Coaster Set', 'category' => 'textiles', 'artisan' => 'sita-gurung', 'price' => 780, 'stock' => 28, 'weight_grams' => 90, 'dimensions' => '10 x 10 cm each', 'lead_time_days' => 2,
                'short_description' => 'Four hand-felted wool coasters, each one a different colour.',
                'description' => 'Needled and wet-felted by hand from undyed and naturally dyed sheep wool. Each coaster is a slightly different shade and none are exactly the same shape.\n\nSet of four. Absorbs condensation well and can be wiped clean.'],

            // Woodwork
            ['slug' => 'engraved-wood-plaque', 'name' => 'Engraved Wood Plaque', 'category' => 'woodwork', 'artisan' => 'bikash-thapa', 'price' => 2400, 'stock' => 10, 'weight_grams' => 700, 'dimensions' => '30 x 22 x 2 cm', 'lead_time_days' => 5, 'featured' => true,
                'short_description' => 'A walnut plaque engraved with your own message, name or date.',
                'description' => "Carved from locally grown walnut and finished with natural linseed oil. Add the gift box builder's name engraving option and we will carve your text by hand.\n\nBecause it is carved rather than printed, the engraving lasts for the life of the wood. Each plaque takes about three days."],
            ['slug' => 'walnut-serving-board', 'name' => 'Walnut Serving Board', 'category' => 'woodwork', 'artisan' => 'bikash-thapa', 'price' => 3200, 'stock' => 7, 'weight_grams' => 1250, 'dimensions' => '45 x 25 x 2 cm', 'lead_time_days' => 5,
                'short_description' => 'A solid walnut serving board with a carved handle and leather loop.',
                'description' => 'Cut from a single piece of walnut so the grain runs continuously across the board. A carved handle and stitched leather loop make it easy to carry to the table.\n\nHand wash with soap and water, then dry immediately. Never soak.'],
            ['slug' => 'wooden-key-ring', 'name' => 'Carved Wooden Key Ring', 'category' => 'woodwork', 'artisan' => 'bikash-thapa', 'price' => 450, 'stock' => 45, 'weight_grams' => 40, 'dimensions' => '6 x 3 cm', 'lead_time_days' => 1,
                'short_description' => 'A small carved sal wood key tag on a brass ring.',
                'description' => 'A small carved key tag made from light sal wood, finished with natural oil and attached to a sturdy brass ring.\n\nA simple, useful little handmade gift.'],

            // Wellness
            ['slug' => 'neem-soap-bar', 'name' => 'Neem & Tulsi Soap Bar', 'category' => 'wellness', 'artisan' => 'anita-rai', 'price' => 380, 'stock' => 60, 'weight_grams' => 100, 'dimensions' => '7 x 5 x 2.5 cm', 'lead_time_days' => 1, 'featured' => true,
                'short_description' => 'A cold-process soap bar with neem and tulsi for everyday skin care.',
                'description' => "Made using the cold process method, which keeps the natural glycerin in the bar. Blended with neem leaf, tulsi and coconut oil, it lathers well and suits normal to oily skin.\n\nCured for six weeks before sale. No synthetic fragrance, colour or preservatives."],
            ['slug' => 'lavender-soap-stack', 'name' => 'Lavender Soap Stack', 'category' => 'wellness', 'artisan' => 'anita-rai', 'price' => 1150, 'stock' => 16, 'weight_grams' => 500, 'dimensions' => '16 x 11 x 7 cm', 'lead_time_days' => 2,
                'short_description' => 'Four cold-process bars in lavender, honey, rose and neem.',
                'description' => 'Four cold-process bars scented with real essential oils and tied with natural jute twine. Presented in a recycled kraft tray, ready to gift.\n\nEach bar weighs about 100g. A popular choice for gift boxes.'],
            ['slug' => 'himalayan-salt-soap', 'name' => 'Himalayan Salt Soap', 'category' => 'wellness', 'artisan' => 'anita-rai', 'price' => 420, 'sale_price' => 350, 'stock' => 34, 'weight_grams' => 100, 'dimensions' => '7 x 5 x 2.5 cm', 'lead_time_days' => 1,
                'short_description' => 'A mineral-rich exfoliating bar made with pink Himalayan salt.',
                'description' => 'Pink Himalayan salt from the eastern hills is blended into an olive and coconut oil base for gentle exfoliation. Suitable for hands and body.\n\nBecause the salt is coarse, store the bar on a draining dish.'],

            // Tea & pantry
            ['slug' => 'golden-chamomile-tea', 'name' => 'Golden Chamomile Tea', 'category' => 'pantry', 'artisan' => 'raj-sherpa', 'price' => 650, 'stock' => 40, 'weight_grams' => 100, 'dimensions' => '18 x 11 x 7 cm', 'lead_time_days' => 1,
                'short_description' => 'Whole dried chamomile flowers blended with a little turmeric.',
                'description' => 'Whole chamomile flowers gathered in the Mustang hills, blended with a pinch of turmeric for colour and warmth.\n\nPackaged in a resealable kraft pouch. About 35 cups per 100g. Caffeine free.'],
            ['slug' => 'masala-chai-blend', 'name' => 'Kashmiri Masala Chai', 'category' => 'pantry', 'artisan' => 'raj-sherpa', 'price' => 580, 'stock' => 50, 'weight_grams' => 120, 'dimensions' => '18 x 11 x 7 cm', 'lead_time_days' => 1, 'featured' => true,
                'short_description' => 'A whole spice chai blend ground in small batches, never powdered.',
                'description' => "Blended from green cardamom, cinnamon, clove, black pepper and ginger, then coarsely ground so the aroma stays strong. Traditionally boiled with milk and sugar.\n\nOne pouch makes roughly 20 cups. Store airtight away from sunlight."],
            ['slug' => 'wild-honey-jar', 'name' => 'Wild Forest Honey', 'category' => 'pantry', 'artisan' => 'raj-sherpa', 'price' => 950, 'stock' => 20, 'weight_grams' => 500, 'dimensions' => '12 x 8 x 8 cm', 'lead_time_days' => 2,
                'short_description' => 'Raw unfiltered honey from wild hives in the Gorkha foothills.',
                'description' => 'Raw honey harvested from hives placed in the wild, without feeding the colonies. It is strained but never heated, so it keeps its natural pollen and flavour.\n\nIt will slowly crystallise over time, which is a good sign of quality. Warm gently in water to liquefy again.'],

            // Jewelry
            ['slug' => 'terracotta-beads', 'name' => 'Terracotta Bead Bracelet', 'category' => 'jewelry', 'artisan' => 'dipak-magar', 'price' => 690, 'stock' => 25, 'weight_grams' => 50, 'dimensions' => '18 cm wrist', 'lead_time_days' => 2,
                'short_description' => 'Hand-rolled terracotta beads on a cotton cord, adjustable.',
                'description' => 'Each bead is rolled and fired by hand, then strung on a waxed cotton cord with a sliding knot so the bracelet fits most wrists.\n\nThe earthy terracotta finish is left unglazed. Every strand has a slightly different tone.'],
            ['slug' => 'pearl-drop-earrings', 'name' => 'River Pearl Earrings', 'category' => 'jewelry', 'artisan' => 'dipak-magar', 'price' => 1450, 'stock' => 12, 'weight_grams' => 30, 'dimensions' => '4 x 2 cm', 'lead_time_days' => 3,
                'short_description' => 'Simple freshwater pearl drops on hand-drawn copper hooks.',
                'description' => 'Freshwater pearls from a Bagmati river farm, set on ear wires shaped by hand from copper wire. Light enough to wear all day.\n\nComes in a small recycled paper pouch.'],

            // Stationery
            ['slug' => 'lokta-paper-journal', 'name' => 'Lokta Paper Journal', 'category' => 'stationery', 'artisan' => 'sita-gurung', 'price' => 890, 'stock' => 26, 'weight_grams' => 280, 'dimensions' => '21 x 15 x 2 cm', 'lead_time_days' => 2, 'featured' => true,
                'short_description' => 'A thread-bound journal on genuine handmade lokta paper.',
                'description' => "Made from lokta paper, which is hand-pressed from the inner bark of Himalayan paper mulberry. Thread binding lets the journal open completely flat.\n\n120 unruled pages. The paper is naturally cream coloured and takes ink well."],
            ['slug' => 'pressed-flower-cards', 'name' => 'Pressed Flower Card Set', 'category' => 'stationery', 'artisan' => 'sita-gurung', 'price' => 640, 'stock' => 32, 'weight_grams' => 120, 'dimensions' => '15 x 11 cm each', 'lead_time_days' => 2,
                'short_description' => 'Six blank cards decorated with real pressed mountain flowers.',
                'description' => 'Six folded cards on thick recycled card, each decorated with real flowers pressed at home between the monsoon months.\n\nBlank inside, so you can write your own message. Envelopes included.'],
            ['slug' => 'handmade-notebook', 'name' => 'Stitched Handmade Notebook', 'category' => 'stationery', 'artisan' => 'sita-gurung', 'price' => 520, 'stock' => 38, 'weight_grams' => 200, 'dimensions' => '19 x 13 x 1.5 cm', 'lead_time_days' => 1,
                'short_description' => 'A saddle-stitched notebook with a hand-stitched spine.',
                'description' => 'Folded sections of handmade paper, saddle stitched by hand so the notebook opens perfectly flat and lies flat on a desk.\n\n80 pages. Available with ruled or blank paper.'],

            // Home decor
            ['slug' => 'woven-gift-basket', 'name' => 'Woven Gift Basket', 'category' => 'home-decor', 'artisan' => 'sita-gurung', 'price' => 1250, 'stock' => 15, 'weight_grams' => 380, 'dimensions' => '30 x 30 x 16 cm', 'lead_time_days' => 4,
                'short_description' => 'A sturdy woven basket made from Himalayan cane, with handles.',
                'description' => 'Woven by hand from locally harvested cane in a tight over-under pattern, with two wrapped handles and a firm base.\n\nUseful as storage, as a gift basket, or as a market stall. Holds up to 8kg.'],
            ['slug' => 'macrame-plant-holder', 'name' => 'Macrame Plant Holder', 'category' => 'home-decor', 'artisan' => 'sita-gurung', 'price' => 980, 'stock' => 18, 'weight_grams' => 200, 'dimensions' => 'Base 12 cm, drop 90 cm', 'lead_time_days' => 3,
                'short_description' => 'A knotted cotton cord hanger that holds up to 8kg of plant.',
                'description' => 'Hand-knotted from braided cotton cord in a simple macrame pattern. The spreader bar is made from turned hardwood.\n\nTested to hold 8kg, so it suits most houseplants. Cotton is undyed.'],
            ['slug' => 'resin-coaster', 'name' => 'Resin Art Coaster', 'category' => 'home-decor', 'artisan' => 'bikash-thapa', 'price' => 750, 'stock' => 20, 'weight_grams' => 150, 'dimensions' => '12 x 12 x 1 cm', 'lead_time_days' => 3,
                'short_description' => 'A set of four resin coasters with swirling natural pigment.',
                'description' => 'Cast in a single pour so each coaster keeps a unique swirl of pigment. Sealed with a clear, food-safe resin finish and a soft cork underside.\n\nSet of four, each one different. Wipe clean with a damp cloth.'],
        ];

        foreach ($products as $index => $data) {
            $slug = $data['slug'];

            Product::updateOrCreate(['slug' => $slug], [
                'category_id' => $categories[$data['category']],
                'artisan_id' => $artisans[$data['artisan']] ?? null,
                'name' => $data['name'],
                'sku' => 'CFY-'.strtoupper(Str::substr($slug, 0, 3)).'-'.str_pad((string) (1000 + $index), 4, '0', STR_PAD_LEFT),
                'short_description' => $data['short_description'],
                'description' => $data['description'],
                'price' => $data['price'],
                'sale_price' => $data['sale_price'] ?? null,
                'stock' => $data['stock'],
                'weight_grams' => $data['weight_grams'],
                'dimensions' => $data['dimensions'],
                'lead_time_days' => $data['lead_time_days'],
                'image' => 'images/products/'.$slug.'.jpg',
                'rating_avg' => round(mt_rand(38, 50) / 10, 1),
                'rating_count' => mt_rand(4, 46),
                'is_active' => true,
                'is_featured' => $data['featured'] ?? false,
            ]);
        }
    }
}
