<?php

namespace App\Services;

class CrispbarCatalogService
{
    public function getNavLinks(): array
    {
        return [
            ['label' => 'Home', 'href' => '#home', 'section' => 'home'],
            ['label' => 'About', 'href' => '#kitchen', 'section' => 'kitchen'],
            ['label' => 'Orders', 'href' => '#menu', 'section' => 'menu'],
            ['label' => 'Combo', 'href' => '#combos', 'section' => 'combos'],
            ['label' => 'Contact', 'href' => '#contact', 'section' => 'contact'],
        ];
    }

    public function getSocialLinks(): array
    {
        return [
            ['name' => 'Instagram', 'url' => 'https://www.instagram.com/', 'icon' => 'ri-instagram-line'],
            ['name' => 'TikTok', 'url' => 'https://www.tiktok.com/', 'icon' => 'ri-tiktok-line'],
            ['name' => 'Twitter', 'url' => 'https://twitter.com/', 'icon' => 'ri-twitter-x-line'],
        ];
    }

    public function getMenuItems(): array
    {
        return [
            [
                'id' => 'double-crunch-2pc',
                'category' => 'Signature',
                'tag' => 'Bestseller',
                'name' => 'Double Crunch 2-Pc Box',
                'price' => 38000,
                'spice' => 'Mild – Banyumas Fire',
                'image' => 'assets/img/hero-chicken.jpg',
                'description' => '24-hour buttermilk-brined chicken fried to golden shatter-crisp perfection, served with smoked garlic dip.',
            ],
            [
                'id' => 'honey-paprika-wings',
                'category' => 'Wings',
                'tag' => '6 Pieces',
                'name' => 'Smoked Paprika Honey Wings',
                'price' => 42000,
                'spice' => 'Sweet & Smoky',
                'image' => 'assets/img/wings.jpg',
                'description' => 'Glazed crispy chicken wings tossed in roasted paprika oil, wildflower honey, and toasted sesame.',
            ],
            [
                'id' => 'nashville-brioche',
                'category' => 'Burgers',
                'tag' => 'Signature',
                'name' => 'Crispbar Brioche Stack',
                'price' => 45000,
                'spice' => 'Medium Heat',
                'image' => 'assets/img/burger.jpg',
                'description' => 'Thick crispy thigh fillet layered with house pickles, apple slaw, and cayenne mayo on toasted brioche.',
            ],
            [
                'id' => 'truffle-skin-fries',
                'category' => 'Sides',
                'tag' => 'Shareable',
                'name' => 'Seasoned Skin-On Fries',
                'price' => 24000,
                'spice' => 'Savory Herb',
                'image' => 'assets/img/fries.jpg',
                'description' => 'Twice-fried crispy potato fries dusted with smoked sea salt, rosemary, and parmesan crema.',
            ],
            [
                'id' => 'party-platter-8pc',
                'category' => 'Combos',
                'tag' => 'For 3–4',
                'name' => 'Purwokerto Crunch Platter',
                'price' => 129000,
                'spice' => 'Mix 2 Glazes',
                'image' => 'assets/img/platter.jpg',
                'description' => '8 pcs signature crispy chicken, 2 large seasoned fries, coleslaw bowls, and 4 house dipping sauces.',
            ],
            [
                'id' => 'duo-feast-box',
                'category' => 'Combos',
                'tag' => 'Best Value',
                'name' => 'Duo Brioche & Wings Box',
                'price' => 89000,
                'spice' => 'Customizable',
                'image' => 'assets/img/wings.jpg',
                'description' => '2 Crispbar Brioche Stacks, 4 glazed wings, 1 shareable fries, and 2 iced lemon teas.',
            ],
        ];
    }

    public function getSpiceLevels(): array
    {
        return [
            ['level' => '01', 'name' => 'Buttermilk Original', 'note' => 'Pure golden crunch with sea salt & cracked pepper.'],
            ['level' => '02', 'name' => 'Honey Paprika', 'note' => 'Sweet smoky glaze balanced with gentle warmth.'],
            ['level' => '03', 'name' => 'Banyumas Fire', 'note' => 'Bold bird-eye chili & roasted garlic spice oil.'],
        ];
    }
}
