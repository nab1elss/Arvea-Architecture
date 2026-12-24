<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\ArchitectureCatalogService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(
        private readonly ArchitectureCatalogService $catalog
    ) {}

    public function index(): View
    {
        $projects = $this->catalog->getProjects();
        $heroProjects = array_values(array_filter($projects, fn (array $p) => $p['featured']));

        return view('pages.home', [
            'navLinks' => $this->catalog->getNavLinks(),
            'socialLinks' => $this->catalog->getSocialLinks(),
            'studioStats' => $this->catalog->getStudioStats(),
            'heroProjects' => $heroProjects,
            'projects' => $projects,
            'news' => $this->catalog->getNews(),
            'storeItems' => $this->catalog->getStoreItems(),
        ]);
    }
}
