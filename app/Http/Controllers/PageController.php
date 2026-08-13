<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    private function getProducts()
    {
        return [
            [
                'id' => 1,
                'name' => 'The Royal Heirloom Oak Box',
                'category' => 'Wooden Boxes',
                'description' => 'A masterfully carved solid oak jewelry box lined with premium royal maroon velvet. Designed to protect and display your family’s most precious heirlooms for generations.',
                'price' => 4500,
                'rating' => 4.9,
                'reviews_count' => 124,
                'image' => 'https://images.unsplash.com/photo-1584622650111-993a426fbf0a?auto=format&fit=crop&q=80&w=800',
                'images' => [
                    'https://images.unsplash.com/photo-1584622650111-993a426fbf0a?auto=format&fit=crop&q=80&w=800',
                    'https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?auto=format&fit=crop&q=80&w=800',
                    'https://images.unsplash.com/photo-1590548784585-645d8b7f487e?auto=format&fit=crop&q=80&w=800'
                ],
                'material' => 'Oak Wood',
                'size' => 'Large',
                'occasion' => 'Anniversaries',
                'dimensions' => '30cm x 20cm x 15cm',
                'compartments' => '12 ring rolls, 6 individual drawers, 1 necklace tray',
                'best_seller' => true,
                'featured' => true,
            ],
            [
                'id' => 2,
                'name' => 'Velvet Treasure Chest',
                'category' => 'Velvet-Lined Boxes',
                'description' => 'Indulgently soft velvet lining inside a sleek, modern exterior. Features dual-level storage drawers and a built-in makeup mirror on the underside of the lid.',
                'price' => 2200,
                'rating' => 4.7,
                'reviews_count' => 86,
                'image' => 'https://images.unsplash.com/photo-1601121141461-9d6647bca1ed?auto=format&fit=crop&q=80&w=800',
                'images' => [
                    'https://images.unsplash.com/photo-1601121141461-9d6647bca1ed?auto=format&fit=crop&q=80&w=800',
                    'https://images.unsplash.com/photo-1596568300846-f2c921e427d1?auto=format&fit=crop&q=80&w=800'
                ],
                'material' => 'Velvet Suede',
                'size' => 'Medium',
                'occasion' => 'Gifting',
                'dimensions' => '22cm x 16cm x 10cm',
                'compartments' => '8 ring slots, 4 open compartments, large lid mirror',
                'best_seller' => true,
                'featured' => false,
            ],
            [
                'id' => 3,
                'name' => 'Wanderlust Travel Roll',
                'category' => 'Travel Cases',
                'description' => 'Lightweight, durable, and exceptionally organized. Made with premium water-resistant faux leather, it keeps necklaces detangled and rings safe on any adventure.',
                'price' => 850,
                'rating' => 4.5,
                'reviews_count' => 210,
                'image' => 'https://images.unsplash.com/photo-1522337360788-8b13edd793be?auto=format&fit=crop&q=80&w=800',
                'images' => [
                    'https://images.unsplash.com/photo-1522337360788-8b13edd793be?auto=format&fit=crop&q=80&w=800'
                ],
                'material' => 'Faux Leather',
                'size' => 'Small',
                'occasion' => 'Gifting',
                'dimensions' => '20cm x 8cm (rolled)',
                'compartments' => '3 zippered pockets, 1 earring band, 1 ring bar',
                'best_seller' => false,
                'featured' => false,
            ],
            [
                'id' => 4,
                'name' => 'Monogrammed Walnut Box',
                'category' => 'Personalized Boxes',
                'description' => 'Crafted from premium dark American Walnut and customized with custom brass engraving. The ultimate personalized gift for weddings, milestone birthdays, or anniversaries.',
                'price' => 3500,
                'rating' => 4.9,
                'reviews_count' => 64,
                'image' => 'https://images.unsplash.com/photo-1512207724213-74d528f5f8b4?auto=format&fit=crop&q=80&w=800',
                'images' => [
                    'https://images.unsplash.com/photo-1512207724213-74d528f5f8b4?auto=format&fit=crop&q=80&w=800',
                    'https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?auto=format&fit=crop&q=80&w=800'
                ],
                'material' => 'Walnut Wood',
                'size' => 'Medium',
                'occasion' => 'Wedding Favors',
                'dimensions' => '25cm x 18cm x 12cm',
                'compartments' => 'Removable top tray with 6 dividers, spacious lower open deck',
                'best_seller' => false,
                'featured' => true,
            ],
            [
                'id' => 5,
                'name' => 'Gilded Blossom Music Box',
                'category' => 'Kids\' Boxes',
                'description' => 'A sweet wind-up musical box that plays a gentle lullaby. Lined with a soft blush pink felt and featuring a spinning ballerina, it is the perfect spot for her first treasures.',
                'price' => 1200,
                'rating' => 4.8,
                'reviews_count' => 45,
                'image' => 'https://images.unsplash.com/photo-1513519245088-0e12902e5a38?auto=format&fit=crop&q=80&w=800',
                'images' => [
                    'https://images.unsplash.com/photo-1513519245088-0e12902e5a38?auto=format&fit=crop&q=80&w=800'
                ],
                'material' => 'Velvet Suede',
                'size' => 'Small',
                'occasion' => 'Kids Gifting',
                'dimensions' => '15cm x 12cm x 9cm',
                'compartments' => 'Single open tray, ring slots, musical mechanism compartment',
                'best_seller' => false,
                'featured' => false,
            ],
            [
                'id' => 6,
                'name' => 'The Parisian Dresser Companion',
                'category' => 'Luxury Boxes',
                'description' => 'The peak of jewelry storage. A luxury three-tiered cabinet clad in premium leather with gold-accented handles, secret document compartments, and automatic soft-close drawers.',
                'price' => 4999,
                'rating' => 5.0,
                'reviews_count' => 38,
                'image' => 'https://images.unsplash.com/photo-1606744824163-985d376605aa?auto=format&fit=crop&q=80&w=800',
                'images' => [
                    'https://images.unsplash.com/photo-1606744824163-985d376605aa?auto=format&fit=crop&q=80&w=800',
                    'https://images.unsplash.com/photo-1584622650111-993a426fbf0a?auto=format&fit=crop&q=80&w=800'
                ],
                'material' => 'Teak Wood',
                'size' => 'Large',
                'occasion' => 'Home Decor',
                'dimensions' => '35cm x 24cm x 22cm',
                'compartments' => '20+ dedicated earring slots, 3 pull-out drawers, necklace hooks with anti-tangle pocket',
                'best_seller' => true,
                'featured' => true,
            ],
            [
                'id' => 7,
                'name' => 'Classic Blush Zip Case',
                'category' => 'Travel Cases',
                'description' => 'A compact travel companion featuring a gold zipper closure and structured compartments. Fits effortlessly in hand luggage to keep your daily wear safe.',
                'price' => 750,
                'rating' => 4.6,
                'reviews_count' => 77,
                'image' => 'https://images.unsplash.com/photo-1544816155-12df9643f363?auto=format&fit=crop&q=80&w=800',
                'images' => [
                    'https://images.unsplash.com/photo-1544816155-12df9643f363?auto=format&fit=crop&q=80&w=800'
                ],
                'material' => 'Faux Leather',
                'size' => 'Small',
                'occasion' => 'Gifting',
                'dimensions' => '10cm x 10cm x 5cm',
                'compartments' => '4 compartments, 6 ring rolls, elastic pocket',
                'best_seller' => false,
                'featured' => false,
            ],
            [
                'id' => 8,
                'name' => 'The Heritage Teak Chest',
                'category' => 'Wooden Boxes',
                'description' => 'Solid handcrafted Teak Wood jewelry box with delicate traditional brass inlay work. Represents rich South Asian craftsmanship and timeless warmth.',
                'price' => 3800,
                'rating' => 4.8,
                'reviews_count' => 52,
                'image' => 'https://images.unsplash.com/photo-1590548784585-645d8b7f487e?auto=format&fit=crop&q=80&w=800',
                'images' => [
                    'https://images.unsplash.com/photo-1590548784585-645d8b7f487e?auto=format&fit=crop&q=80&w=800',
                    'https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?auto=format&fit=crop&q=80&w=800'
                ],
                'material' => 'Teak Wood',
                'size' => 'Medium',
                'occasion' => 'Wedding Favors',
                'dimensions' => '24cm x 15cm x 11cm',
                'compartments' => '8 ring slots, 4 medium jewelry spaces, velvet cushions',
                'best_seller' => false,
                'featured' => false,
            ]
        ];
    }

    private function getBlogs()
    {
        return [
            [
                'id' => 1,
                'title' => 'How to Care for and Clean Heirloom Jewelry',
                'excerpt' => 'Heirloom jewelry holds deep sentimental value. Learn how to clean and safely store your gold, gemstones, and silver in velvet-lined storage box organizers.',
                'content' => 'To protect your treasures, ensure they are stored in dry, dust-free containers. Solid wood boxes lined with anti-tarnish velvet, such as our Royal Heirloom Oak Box, provide the best physical and atmospheric insulation against tarnishing and scratches. Always keep pearl necklaces lying flat in separate compartments so the string doesn\'t stretch.

                Additionally, make it a habit to wipe your jewelry with a soft microfibre cloth after each wear to remove any oils, perfume residue, or perspiration. This simple step prevents gradual discoloration and maintains the initial brilliance of precious metals like gold and platinum.',
                'author' => 'Anya Sharma',
                'date' => 'July 15, 2026',
                'category' => 'Jewelry Care',
                'image' => 'https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?auto=format&fit=crop&q=80&w=800'
            ],
            [
                'id' => 2,
                'title' => 'Perfect Wedding Favors: Why Jewelry Boxes Stand Out',
                'excerpt' => 'When looking for a wedding return gift, you want something that guests will treasure forever. Discover why personalized jewelry boxes make the ultimate gift.',
                'content' => 'A jewelry box is an emotional anchor. By custom-engraving your wedding date or a personal monogram on a dark walnut or teak chest, you give guests a lasting accessory for their vanity table. It is both highly functional and beautifully decorative.

                Unlike items like sweets or candles which are quickly consumed, a handcrafted wooden box remains a keepsake. It carries the memory of your special day, and guests will be reminded of the beautiful union every time they take off their accessories at night.',
                'author' => 'Rohit Mehta',
                'date' => 'June 28, 2026',
                'category' => 'Gifting Guide',
                'image' => 'https://images.unsplash.com/photo-1512207724213-74d528f5f8b4?auto=format&fit=crop&q=80&w=800'
            ],
            [
                'id' => 3,
                'title' => 'A Mother\'s Tradition: Gifting Her First Jewelry Box',
                'excerpt' => 'Gifting a young girl her first musical jewelry box is a milestone tradition. Let\'s explore the sentimental stories behind these charming keepsakes.',
                'content' => 'There is something magical about winding up a musical box, seeing the spinning ballerina, and storing tiny plastic rings and shell bracelets inside. It is a stepping stone to appreciating craftsmanship and caring for precious belongings. Our Gilded Blossom Music Box is built exactly for these heartwarming memories.

                This simple gift teaches children the value of order, respect for heirloom-like objects, and gives them their own private space for memories. When they grow older, looking back at their first jewelry box invokes a wave of sweet nostalgia.',
                'author' => 'Meera Roy',
                'date' => 'May 10, 2026',
                'category' => 'Traditions',
                'image' => 'https://images.unsplash.com/photo-1513519245088-0e12902e5a38?auto=format&fit=crop&q=80&w=800'
            ]
        ];
    }

    public function home()
    {
        $products = collect($this->getProducts());
        $featured = $products->where('featured', true)->take(3);
        $bestSellers = $products->where('best_seller', true)->take(4);
        $testimonials = [
            [
                'quote' => 'I gifted the Personalized Monogrammed Walnut Box to my sister for her wedding. She literally cried when she read the custom engraving. It is now the center piece of her vanity.',
                'author' => 'Priya Patel',
                'location' => 'Mumbai',
                'role' => 'Sister & Gift Buyer'
            ],
            [
                'quote' => 'My daughter stores her first necklace in the Gilded Blossom music box. The wind-up ballerina is beautiful, and the blush pink lining is very high-quality. Worth every rupee.',
                'author' => 'Kavita Rao',
                'location' => 'Bangalore',
                'role' => 'Mother of two'
            ],
            [
                'quote' => 'The Parisian Dresser cabinet is an absolute masterpiece. The teak wood smells amazing and all my long neckpieces stay completely detangled. Highly recommend the luxury collection.',
                'author' => 'Shreya Ghoshal',
                'location' => 'Delhi',
                'role' => 'Home Decor Enthusiast'
            ]
        ];

        return view('home', compact('featured', 'bestSellers', 'testimonials'));
    }

    public function shop(Request $request)
    {
        $products = collect($this->getProducts());

        // Apply Search
        if ($request->filled('q')) {
            $query = strtolower($request->q);
            $products = $products->filter(function ($p) use ($query) {
                return str_contains(strtolower($p['name']), $query) || str_contains(strtolower($p['description']), $query);
            });
        }

        // Apply Category Filter
        if ($request->filled('category')) {
            $categories = (array) $request->category;
            $products = $products->whereIn('category', $categories);
        }

        // Apply Material Filter
        if ($request->filled('material')) {
            $materials = (array) $request->material;
            $products = $products->whereIn('material', $materials);
        }

        // Apply Size Filter
        if ($request->filled('size')) {
            $sizes = (array) $request->size;
            $products = $products->whereIn('size', $sizes);
        }

        // Apply Occasion Filter
        if ($request->filled('occasion')) {
            $occasions = (array) $request->occasion;
            $products = $products->whereIn('occasion', $occasions);
        }

        // Apply Price Filter
        if ($request->filled('price_max')) {
            $products = $products->where('price', '<=', (int) $request->price_max);
        }

        // Apply Sorting
        if ($request->filled('sort')) {
            if ($request->sort === 'price_asc') {
                $products = $products->sortBy('price');
            } elseif ($request->sort === 'price_desc') {
                $products = $products->sortByDesc('price');
            } elseif ($request->sort === 'rating') {
                $products = $products->sortByDesc('rating');
            }
        }

        $allCategories = collect($this->getProducts())->pluck('category')->unique();
        $allMaterials = collect($this->getProducts())->pluck('material')->unique();
        $allSizes = collect($this->getProducts())->pluck('size')->unique();
        $allOccasions = collect($this->getProducts())->pluck('occasion')->unique();

        return view('shop', [
            'products' => $products,
            'allCategories' => $allCategories,
            'allMaterials' => $allMaterials,
            'allSizes' => $allSizes,
            'allOccasions' => $allOccasions,
            'filters' => $request->all()
        ]);
    }

    public function product($id)
    {
        $products = collect($this->getProducts());
        $product = $products->where('id', $id)->first();

        if (!$product) {
            abort(404);
        }

        // Get related products (same category or general)
        $related = $products->where('id', '!=', $id)->take(4);

        $reviews = [
            [
                'author' => 'Ananya S.',
                'rating' => 5,
                'date' => 'June 12, 2026',
                'title' => 'Stunning quality, absolutely premium!',
                'comment' => 'The wood finish is incredibly smooth and the velvet inside is extremely soft. The brass locks feel secure. Highly recommend for gifting.',
                'verified' => true
            ],
            [
                'author' => 'Vikram R.',
                'rating' => 4,
                'date' => 'May 20, 2026',
                'title' => 'Very beautiful anniversary gift',
                'comment' => 'Lined perfectly and looks spectacular on my wife\'s dresser. The engraving was exactly as requested. Took a day longer to arrive, but worth it.',
                'verified' => true
            ],
            [
                'author' => 'Sneha K.',
                'rating' => 5,
                'date' => 'April 14, 2026',
                'title' => 'Elegant and spacious',
                'comment' => 'Fits all my statement earrings and heavy necklaces easily. The custom dividers make it extremely tidy. Will buy another one for my mom.',
                'verified' => true
            ]
        ];

        return view('product', compact('product', 'related', 'reviews'));
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }

    public function cart()
    {
        return view('cart');
    }

    public function checkout()
    {
        return view('checkout');
    }

    public function blog()
    {
        $blogs = $this->getBlogs();
        return view('blog.index', compact('blogs'));
    }

    public function blogPost($id)
    {
        $blogs = collect($this->getBlogs());
        $post = $blogs->where('id', $id)->first();

        if (!$post) {
            abort(404);
        }

        $recentPosts = $blogs->where('id', '!=', $id)->take(3);

        return view('blog.show', compact('post', 'recentPosts'));
    }
}
