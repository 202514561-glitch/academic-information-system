
<?php

require_once __DIR__ . '/../Core/BaseController.php';
require_once __DIR__ . '/../Core/Database.php';

class AuthController extends \BaseController
{
    public function login(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Display login page
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $this->view('auth/login', [
                'title' => 'Login - AIS'
            ]);

            return;
        }

        // Get login credentials
        $identifier = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        // Check empty fields
        if ($identifier === '' || $password === '') {
            $this->view('auth/login', [
                'title' => 'Login - AIS',
                'error' => 'Please enter your username/email and password.'
            ]);

            return;
        }

        try {
            $db = \Database::connect();

            // Find user by username or email
            $sql = "SELECT user_id, role_id, username, email,
                           password, account_status
                    FROM users
                    WHERE username = :username
                       OR email = :email
                    LIMIT 1";

            $stmt = $db->prepare($sql);
            $stmt->execute([
                ':username' => $identifier,
                ':email' => $identifier
            ]);

            $user = $stmt->fetch();

            // Verify account and password
            if (
                !$user ||
                !password_verify($password, $user['password'])
            ) {
                $this->view('auth/login', [
                    'title' => 'Login - AIS',
                    'error' => 'Invalid username/email or password.'
                ]);

                return;
            }

            // Check account status
            if ($user['account_status'] !== 'active') {
                $this->view('auth/login', [
                    'title' => 'Login - AIS',
                    'error' => 'Your account is not active.'
                ]);

                return;
            }

            // Create secure session
            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['role_id'] = $user['role_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];

            // Redirect after successful login
            header('Location: /AIS/dashboard');
            exit;

        } catch (PDOException $e) {
            error_log($e->getMessage());

            $this->view('auth/login', [
                'title' => 'Login - AIS',
                'error' => 'Something went wrong. Please try again.'
            ]);
        }
    }
   
    public function logout(): void
    {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Clear all session data
    $_SESSION = [];

    // Remove session cookie
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    // Destroy the session
    session_destroy();

    // Redirect to Login page
    header('Location: /AIS/login');
    exit;
   }
}
