<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();

use App\Shared\Infrastructure\Auth;
use App\Shared\Infrastructure\ErrorHandler;
use App\Shared\Infrastructure\Database;

define('BASE_PATH', dirname(__DIR__)); //project directory name(path)(until MVC)

// load application classes before using ErrorHandler
require_once BASE_PATH . '/vendor/autoload.php';
require_once BASE_PATH . '/App/Shared/Infrastructure/Database.php';
require_once BASE_PATH . '/App/Shared/Infrastructure/CustomPath.php';

// ensure logs directory exists and register global error handler
ErrorHandler::register();

use App\Catalog\Presentation\Controller\ApiCatalogController;
use App\Catalog\Presentation\Controller\ApiDetailsController;
use App\User\Presentation\Controller\ApiUserController;
use App\Catalog\Presentation\Controller\CatalogController;
use App\Catalog\Presentation\Controller\DetailsController;
use App\Suggestion\Presentation\Controller\SuggestController;
use App\User\Infrastructure\Persistence\UserRepository;
use App\User\Application\UseCase\UserService;
use App\User\Presentation\Controller\UserController;

use App\Catalog\Infrastructure\Persistence\CatalogRepository;
use App\Format\Infrastructure\Persistence\FormatRepository;

use App\Catalog\Application\UseCase\CatalogService;
use App\Format\Application\UseCase\FormatService;
use App\Shared\Infrastructure\MailerService;
use App\Shared\Application\Validator\Validator;

//loading environment variables for .env
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(dirname(__DIR__));
$dotenv->load();

/*BUILD SHARED OBJECTS*/

$db = Database::getConnection();

/* Repositories */
$catalogRepo = new CatalogRepository($db);
$formatRepo  = new FormatRepository($db);

/* Services */
$catalogService = new CatalogService($catalogRepo);
$formatService  = new FormatService($formatRepo);
$mailerService  = new MailerService();

$catalogController = new CatalogController($catalogService);
$detailsController = new DetailsController($catalogService);
$suggestController = new SuggestController($formatService, $mailerService);

//Api
$apiCatalogController = new ApiCatalogController($catalogService);
$apiDetailsController = new ApiDetailsController($catalogService);

/* USER SYSTEM */
$userRepo = new UserRepository($db);

$validator = new Validator($db);
$userService = new UserService($userRepo, $validator);
$userController = new UserController($userService);
$apiUserController = new ApiUserController($userService);

/* ROUTING */

// Default route
$page = $_GET['page'] ?? 'login';

/*
|--------------------------------------------------------------------------
| Protected Pages
|--------------------------------------------------------------------------
*/
$protectedPages = [
    'catalog',
    'details',
    'suggest',
    'logout'
];

if (in_array($page, $protectedPages, true)) {
    Auth::requireLogin();
}

/*
|--------------------------------------------------------------------------
| Route Dispatching
|--------------------------------------------------------------------------
*/
switch ($page) {

    /* ==========================
       WEB ROUTES
    ========================== */

    case 'login':
        $userController->showLogin();
        break;

    case 'register':
        $userController->showRegister();
        break;

    case 'login-submit':
        $userController->login();
        break;

    case 'register-submit':
        $userController->register();
        break;

    case 'logout':
        $userController->logout();
        break;

    case 'catalog':
        $catalogController->index();
        break;

    case 'details':
        $detailsController->show();
        break;

    case 'suggest':
        $suggestController->index();
        break;

    /* ==========================
       API ROUTES
    ========================== */

    case 'api-catalog':
        $apiCatalogController->index();
        break;

    case 'api-details':
        $apiDetailsController->show();
        break;

    case 'api-login':
        $apiUserController->login();
        break;

    case 'api-register':
        $apiUserController->register();
        break;

    case 'api-logout':
        $apiUserController->logout();
        break;

    /* ==========================
       404
    ========================== */

    default:
        http_response_code(404);

        echo "
        <h1>404 Page Not Found</h1>
        <p>The requested page could not be served.</p>
        <p><a href='?page=login'>Go to Login</a></p>
        ";

        exit;
}
