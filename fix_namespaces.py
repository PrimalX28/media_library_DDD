from pathlib import Path
import re

root = Path(r"c:\xampp\htdocs\PHP_OOP_DDD_MVC_SOLID")
app_root = root / 'App'

# Map incorrect generated namespaces to their corrected parent namespaces.
replacements = {
    'namespace App\Shared\Infrastructure\Database;': 'namespace App\Shared\Infrastructure;',
    'namespace App\Shared\Infrastructure\ErrorHandler;': 'namespace App\Shared\Infrastructure;',
    'namespace App\Shared\Infrastructure\HttpException;': 'namespace App\Shared\Infrastructure;',
    'namespace App\Shared\Infrastructure\Auth;': 'namespace App\Shared\Infrastructure;',
    'namespace App\Shared\Infrastructure\MailerService;': 'namespace App\Shared\Infrastructure;',
    'namespace App\Shared\Infrastructure\CustomPath;': 'namespace App\Shared\Infrastructure;',
    'namespace App\Shared\Infrastructure\Persistence\BaseRepository;': 'namespace App\Shared\Infrastructure\Persistence;',
    'namespace App\Shared\Presentation\BaseController;': 'namespace App\Shared\Presentation;',
    'namespace App\Shared\Mapping\UserMapper;': 'namespace App\Shared\Mapping;',
    'namespace App\User\Domain\Entity\User;': 'namespace App\User\Domain\Entity;',
    'namespace App\User\Domain\ValueObject\Email;': 'namespace App\User\Domain\ValueObject;',
    'namespace App\User\Domain\ValueObject\Name;': 'namespace App\User\Domain\ValueObject;',
    'namespace App\User\Domain\ValueObject\Password;': 'namespace App\User\Domain\ValueObject;',
    'namespace App\User\Domain\Repository\UserRepositoryInterface;': 'namespace App\User\Domain\Repository;',
    'namespace App\Catalog\Domain\Entity\CatalogItem;': 'namespace App\Catalog\Domain\Entity;',
    'namespace App\Catalog\Domain\Filter\CatalogFilter;': 'namespace App\Catalog\Domain\Filter;',
    'namespace App\Catalog\Domain\Repository\CatalogRepositoryInterface;': 'namespace App\Catalog\Domain\Repository;',
    'namespace App\Format\Domain\Repository\FormatRepositoryInterface;': 'namespace App\Format\Domain\Repository;',
    'namespace App\Suggestion\Domain\Entity\Suggestion;': 'namespace App\Suggestion\Domain\Entity;',
    'namespace App\User\Application\DTO\UserDTO;': 'namespace App\User\Application\DTO;',
    'namespace App\User\Application\Validator\RegisterRequest;': 'namespace App\User\Application\Validator;',
    'namespace App\User\Application\Validator\LoginRequest;': 'namespace App\User\Application\Validator;',
    'namespace App\Shared\Application\Validator\Validator;': 'namespace App\Shared\Application\Validator;',
    'namespace App\User\Application\UseCase\UserService;': 'namespace App\User\Application\UseCase;',
    'namespace App\Catalog\Application\UseCase\CatalogService;': 'namespace App\Catalog\Application\UseCase;',
    'namespace App\Format\Application\UseCase\FormatService;': 'namespace App\Format\Application\UseCase;',
    'namespace App\Shared\Infrastructure\Persistence\BaseRepository;': 'namespace App\Shared\Infrastructure\Persistence;',
    'namespace App\User\Infrastructure\Persistence\UserRepository;': 'namespace App\User\Infrastructure\Persistence;',
    'namespace App\Catalog\Infrastructure\Persistence\CatalogRepository;': 'namespace App\Catalog\Infrastructure\Persistence;',
    'namespace App\Format\Infrastructure\Persistence\FormatRepository;': 'namespace App\Format\Infrastructure\Persistence;',
    'namespace App\User\Infrastructure\Persistence\UserModel;': 'namespace App\User\Infrastructure\Persistence;',
    'namespace App\User\Presentation\Controller\UserController;': 'namespace App\User\Presentation\Controller;',
    'namespace App\User\Presentation\Controller\ApiUserController;': 'namespace App\User\Presentation\Controller;',
    'namespace App\Catalog\Presentation\Controller\CatalogController;': 'namespace App\Catalog\Presentation\Controller;',
    'namespace App\Catalog\Presentation\Controller\ApiCatalogController;': 'namespace App\Catalog\Presentation\Controller;',
    'namespace App\Catalog\Presentation\Controller\DetailsController;': 'namespace App\Catalog\Presentation\Controller;',
    'namespace App\Catalog\Presentation\Controller\ApiDetailsController;': 'namespace App\Catalog\Presentation\Controller;',
    'namespace App\Suggestion\Presentation\Controller\SuggestController;': 'namespace App\Suggestion\Presentation\Controller;',
}

for php_file in app_root.rglob('*.php'):
    text = php_file.read_text(encoding='utf-8')
    if 'namespace ' in text:
        for old_ns, new_ns in replacements.items():
            text = text.replace(old_ns, new_ns)
    else:
        ns = 'App.' + '.'.join(php_file.parent.relative_to(app_root).parts)
        ns = ns.replace('.', '\\')
        text = re.sub(r'(<\?php\s*)', lambda match, ns=ns: match.group(1) + f'namespace {ns};\n\n', text, count=1)
    if php_file.match('**/Shared/Infrastructure/Database.php'):
        text = re.sub(r'namespace\s+[^;]+;', 'namespace App\\Shared\\Infrastructure;', text, count=1)
        # Remove BASE_PATH and BASE_URL definitions that no longer belong here
        text = re.sub(r'// System path \(for PHP file includes\)[\s\S]*?use PDO;', 'use PDO;', text, count=1)
    if php_file.match('**/Shared/Infrastructure/CustomPath.php'):
        text = re.sub(r'namespace\s+[^;]+;', 'namespace App\\Shared\\Infrastructure;', text, count=1)
    if php_file.match('**/Shared/Infrastructure/ErrorHandler.php'):
        text = re.sub(r'namespace\s+[^;]+;', 'namespace App\\Shared\\Infrastructure;', text, count=1)
    if php_file.match('**/Shared/Infrastructure/HttpException.php'):
        text = re.sub(r'namespace\s+[^;]+;', 'namespace App\\Shared\\Infrastructure;', text, count=1)
    if php_file.match('**/Shared/Infrastructure/Auth.php'):
        text = re.sub(r'namespace\s+[^;]+;', 'namespace App\\Shared\\Infrastructure;', text, count=1)
    if php_file.match('**/Shared/Infrastructure/MailerService.php'):
        text = re.sub(r'namespace\s+[^;]+;', 'namespace App\\Shared\\Infrastructure;', text, count=1)
    if php_file.match('**/Shared/Presentation/BaseController.php'):
        text = re.sub(r'namespace\s+[^;]+;', 'namespace App\\Shared\\Presentation;', text, count=1)
    if php_file.match('**/Shared/Mapping/UserMapper.php'):
        text = re.sub(r'namespace\s+[^;]+;', 'namespace App\\Shared\\Mapping;', text, count=1)
    if php_file.match('**/Shared/Infrastructure/Persistence/BaseRepository.php'):
        text = re.sub(r'namespace\s+[^;]+;', 'namespace App\\Shared\\Infrastructure\\Persistence;', text, count=1)
    if php_file.match('**/User/Infrastructure/Persistence/UserModel.php'):
        text = re.sub(r'namespace\s+[^;]+;', 'namespace App\\User\\Infrastructure\\Persistence;', text, count=1)
    php_file.write_text(text, encoding='utf-8')

public_index = root / 'Public' / 'index.php'
if public_index.exists():
    text = public_index.read_text(encoding='utf-8')
    text = text.replace('use App\\Controller\\ApiCatalogController;', 'use App\\Catalog\\Presentation\\Controller\\ApiCatalogController;')
    text = text.replace('use App\\Controller\\ApiDetailsController;', 'use App\\Catalog\\Presentation\\Controller\\ApiDetailsController;')
    text = text.replace('use App\\Controller\\ApiUserController;', 'use App\\User\\Presentation\\Controller\\ApiUserController;')
    text = text.replace('use App\\Controller\\CatalogController;', 'use App\\Catalog\\Presentation\\Controller\\CatalogController;')
    text = text.replace('use App\\Controller\\DetailsController;', 'use App\\Catalog\\Presentation\\Controller\\DetailsController;')
    text = text.replace('use App\\Controller\\SuggestController;', 'use App\\Suggestion\\Presentation\\Controller\\SuggestController;')
    text = text.replace('use App\\Controller\\UserController;', 'use App\\User\\Presentation\\Controller\\UserController;')
    text = text.replace('use App\\Repository\\UserRepository;', 'use App\\User\\Infrastructure\\Persistence\\UserRepository;')
    text = text.replace('use App\\Repository\\CatalogRepository;', 'use App\\Catalog\\Infrastructure\\Persistence\\CatalogRepository;')
    text = text.replace('use App\\Repository\\FormatRepository;', 'use App\\Format\\Infrastructure\\Persistence\\FormatRepository;')
    text = text.replace('use App\\Service\\UserService;', 'use App\\User\\Application\\UseCase\\UserService;')
    text = text.replace('use App\\Service\\CatalogService;', 'use App\\Catalog\\Application\\UseCase\\CatalogService;')
    text = text.replace('use App\\Service\\FormatService;', 'use App\\Format\\Application\\UseCase\\FormatService;')
    text = text.replace('use App\\Service\\MailerService;', 'use App\\Shared\\Infrastructure\\MailerService;')
    text = text.replace('use App\\Validation\\Validator;', 'use App\\Shared\\Application\\Validator\\Validator;')
    text = text.replace('use App\\Shared\\Infrastructure\\Database;', 'use App\\Shared\\Infrastructure\\Database;')
    text = text.replace('use App\\Shared\\Infrastructure\\CustomPath;', 'use App\\Shared\\Infrastructure\\CustomPath;')
    text = text.replace('use App\\Shared\\Infrastructure\\Auth;', 'use App\\Shared\\Infrastructure\\Auth;')
    text = text.replace('use App\\Shared\\Infrastructure\\ErrorHandler;', 'use App\\Shared\\Infrastructure\\ErrorHandler;')
    text = text.replace('require_once BASE_PATH . \'/App/Shared/Infrastructure/Database.php\';', 'require_once BASE_PATH . \'/App/Shared/Infrastructure/Database.php\';')
    text = text.replace('require_once BASE_PATH . \'/App/Shared/Infrastructure/CustomPath.php\';', 'require_once BASE_PATH . \'/App/Shared/Infrastructure/CustomPath.php\';')
    public_index.write_text(text, encoding='utf-8')
