<?php

namespace App\Catalog\Presentation\Controller;

use App\Catalog\Application\UseCase\CatalogService;
use App\Shared\Presentation\BaseController;

/**
 * Thin Controller:
 * Only handles HTTP request → passes to service → loads view
 */
class CatalogController extends BaseController
{
    private CatalogService $catalogService;

    public function __construct(CatalogService $catalogService)
    {
        $this->catalogService = $catalogService;
    }

    /**
     * Homepage
     */
    public function home(): void
    {
        $this->handle(function () {
            $data = $this->catalogService->getHomePageData();
            extract($data);
            require BASE_PATH . '/view/home.php';
        });
    }

    /**
     * Catalog page (FULL LOGIC MOVED TO SERVICE)
     */
    public function index(): void
    {
        $this->handle(function () {
            $data = $this->catalogService->getCatalogPage($_GET);
            extract($data);
            require BASE_PATH . '/view/catalog.php';
        });
    }
}
