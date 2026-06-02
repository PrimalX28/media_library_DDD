<?php

namespace App\Suggestion\Presentation\Controller;

use App\Format\Application\UseCase\FormatService;
use App\Shared\Infrastructure\MailerService;
use App\Shared\Presentation\BaseController;

class SuggestController extends BaseController
{
    // Use PHP 8 constructor property promotion to auto-inject dependencies
    public function __construct(private FormatService $formatService, private MailerService $mailerService)
    {
    }

    public function index(): void
    {
        $this->handle(function () {
            $pageTitle = "Suggest a media item";
            $section = "suggest";
            $hideSearch = true;

            $name = $email = $category = $title = $format = $genre = $year = $details = $address = null;
            $errors = [];

            if ($_SERVER["REQUEST_METHOD"] === "POST") {

                $result = $this->formatService->handleSuggestionForm($_POST);

                if (!$result['success']) {
                    $errors = $result['errors'];
                    extract($result['old']);
                } else {
                    $data = $result['data'];
                    $suggestion = $result['suggestion'];

                    $body = $suggestion->toEmailBody();

                    $mail = $this->mailerService->send(
                        $data['email'],
                        $data['name'],
                        "Library Suggestion from: {$data['name']}",
                        $body
                    );

                    if ($mail === true) {
                        header("Location: index.php?page=suggest&status=thanks");
                        exit;
                    }

                    $errors = ['mailer' => [$mail]];
                }
            }

            $categories = $this->formatService->category_drop_down();
            $formats = $this->formatService->format_array();
            $genres = $this->formatService->genres_array();

            require BASE_PATH . '/view/suggest.php';
        });
    }

    public function buildSuggestionEmailBody(array $data): string
    {
        return "Name: {$data['name']}\nEmail: {$data['email']}\n\n"
            . "Category: {$data['category']}\nTitle: {$data['title']}\n"
            . "Format: {$data['format']}\nGenre: {$data['genre']}\n"
            . "Year: {$data['year']}\nDetails:\n{$data['details']}\n";
    }
}
