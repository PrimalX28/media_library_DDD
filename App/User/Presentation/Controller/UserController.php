<?php

namespace App\User\Presentation\Controller;

use App\User\Application\UseCase\UserService;
use App\User\Application\DTO\UserDTO;
use App\Shared\Presentation\BaseController;

class UserController extends BaseController
{
    public function __construct(
        private UserService $service
    ) {}

    public function showLogin(): void
    {
        $this->handle(function () {
            $this->view('auth/login', [
                'errors' => $this->message('errors'),
                'success' => $this->message('success'),
                'info' => $this->message('info')
            ]);
        });
    }

    public function showRegister(): void
    {
        $this->handle(function () {
            $this->view('auth/register', [
                'errors' => $this->message('errors'),
                'info' => $this->message('info')
            ]);
        });
    }

    public function login(): void
    {
        $this->handle(function () {
            $result = $this->service->login(
                new UserDTO(
                    email: $_POST['email'] ?? '',
                    password: $_POST['password'] ?? ''
                )
            );

            if (isset($result['errors'])) {
                $this->view('auth/login', [
                    'errors' => $result['errors'],
                    'info' => $this->message('info')
                ]);
                return;
            }

            $this->redirect('catalog');
        });
    }

    public function register(): void
    {
        $this->handle(function () {
            $result = $this->service->register(
                new UserDTO(
                    name: $_POST['name'] ?? '',
                    email: $_POST['email'] ?? '',
                    password: $_POST['password'] ?? ''
                )
            );

            if (isset($result['errors'])) {
                $this->view('auth/register', [
                    'errors' => $result['errors']
                ]);
                return;
            }

            $_SESSION['success'] = 'Register successfully';

            $this->redirect('login');
        });
    }

    public function logout(): void
    {
        $this->handle(function () {
            $this->service->logout();

            $this->redirect('login');
        });
    }
}
