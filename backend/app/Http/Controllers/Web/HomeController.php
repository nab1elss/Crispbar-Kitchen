<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\CrispbarCatalogService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(
        private readonly CrispbarCatalogService $catalog
    ) {}

    public function index(): View
    {
        $menuItems = $this->catalog->getMenuItems();
        $combos = array_values(array_filter($menuItems, fn (array $m) => $m['category'] === 'Combos'));

        return view('pages.home', [
            'navLinks' => $this->catalog->getNavLinks(),
            'socialLinks' => $this->catalog->getSocialLinks(),
            'menuItems' => $menuItems,
            'combos' => $combos,
            'spiceLevels' => $this->catalog->getSpiceLevels(),
        ]);
    }
}
