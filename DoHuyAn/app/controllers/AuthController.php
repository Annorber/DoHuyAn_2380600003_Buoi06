<?php
require_once 'app/config/database.php';
require_once 'app/models/UserModel.php';

class AuthController {
    private $db;
    private $userModel;

    public function __construct() {
        $this->db = (new Database())->getConnection();
        $this->userModel = new UserModel($this->db);
    }

    // Show login form
    public function login() {
        include 'app/views/auth/login.php';
    }

    // Process login submission
    public function doLogin() {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $error = '';
        if ($email && $password) {
            $user = $this->userModel->findByEmail($email);
            if ($user && password_verify($password, $user['password'])) {
                // login success
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_role'] = $user['role'] ?? 'user';
                header('Location: /DoHuyAn/Product/');
                exit();
            } else {
                $error = 'Email hoặc mật khẩu không đúng.';
            }
        } else {
            $error = 'Vui lòng nhập đầy đủ thông tin.';
        }
        // show login with error
        include 'app/views/auth/login.php';
    }

    // Show registration form
    public function register() {
        include 'app/views/auth/register.php';
    }

    // Process registration submission
    public function doRegister() {
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $error = '';
        if ($name && $email && $password) {
            // check if email already exists
            if ($this->userModel->findByEmail($email)) {
                $error = 'Email đã được sử dụng.';
            } else {
                $hash = password_hash($password, PASSWORD_BCRYPT);
                $this->userModel->createUser($name, $email, $hash);
                // auto login after registration
                $user = $this->userModel->findByEmail($email);
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_role'] = $user['role'] ?? 'user';
                header('Location: /DoHuyAn/Product/');
                exit();
            }
        } else {
            $error = 'Vui lòng nhập đầy đủ thông tin.';
        }
        include 'app/views/auth/register.php';
    }

    // Logout user
    public function logout() {
        session_unset();
        session_destroy();
        header('Location: /DoHuyAn/Product/');
        exit();
    }
}
?>
