<?php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../../core/Controller.php';

class AuthController extends Controller {

    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    // LOGIN
     
    public function login()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
         
            $login    = $_POST['login'] ?? '';
            $password = $_POST['password'] ?? '';

            require_once __DIR__ . '/../models/User.php';
            $userModel = new User();
            $user = $userModel->getUserByNameOrEmail($login);

            if ($user && password_verify($password, $user['password'])) {

                $_SESSION['user_id']   = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_role'] = $user['role'];

                header("Location: index.php?url=ticket/index");
                exit;
            } else {
                $error = "Invalid name/email or password";
            }
        }

        require __DIR__ . '/../views/auth/login.php';
    }




    // REGISTER
    public function register()
    {
        $error = null;
        $success = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $name     = trim($_POST['name'] ?? '');
            $email    = trim($_POST['email'] ?? '');
            $password = trim($_POST['password'] ?? '');

            // Check if email already exists
            if ($this->userModel->findByEmail($email)) {
                $error = "Email already exists";
                $this->view('auth/register', compact('error'));
                return;
            }

            // Create user
            $this->userModel->register($name, $email, $password);
            $success = "Registration successful! You can now log in.";

            $this->view('auth/register', compact('success'));
            return;
        }

        $this->view('auth/register', compact('error', 'success'));
    }

    // LOGOUT
    public function logout() {
        session_destroy();
        $this->redirect('index.php?url=auth/login');
    }
}
