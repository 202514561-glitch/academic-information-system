
<?php

class UserController extends \BaseController
{
    private \User $userModel;

    public function __construct()
    {
        $this->userModel = new \User();
    }

    // Display all users
public function index(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Generate CSRF token
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    $users = $this->userModel->getAll();

    $this->view('users.index', [
        'title' => 'User Management',
        'users' => $users,
        'csrfToken' => $_SESSION['csrf_token']
    ]);
}


    // Display create user form

public function create(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Generate CSRF token
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    $roles = $this->userModel->getRoles();

    $this->view('users.create', [
        'title' => 'Add New User',
        'roles' => $roles,
        'csrfToken' => $_SESSION['csrf_token']
    ]);
}
    // Save new user
    public function store(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Validate CSRF token
$submittedToken = $_POST['csrf_token'] ?? '';
$sessionToken = $_SESSION['csrf_token'] ?? '';

if (
    !is_string($submittedToken) ||
    !is_string($sessionToken) ||
    $sessionToken === '' ||
    !hash_equals($sessionToken, $submittedToken)
) {
    http_response_code(403);
    exit('Invalid security token. Please refresh the page and try again.');
}

        // Accept POST requests only
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method Not Allowed');
        }

        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $roleId = (int) ($_POST['role_id'] ?? 0);
        $accountStatus = $_POST['account_status'] ?? 'active';

        // Basic validation
        if (
            $username === '' ||
            $password === '' ||
            $roleId <= 0 ||
            !in_array($accountStatus, ['active', 'inactive', 'locked'], true)
        ) {
            http_response_code(422);
            exit('Please provide valid user information.');
        }

        if (strlen($username) > 100 || strlen($password) < 8) {
            http_response_code(422);
            exit('Username or password does not meet the requirements.');
        }

        if ($email !== '' && (
            strlen($email) > 150 ||
            !filter_var($email, FILTER_VALIDATE_EMAIL)
        )) {
            http_response_code(422);
            exit('Please provide a valid email address.');
        }

        try {
            $db = \Database::connect();

            // Verify selected role exists
            $roleStmt = $db->prepare(
                "SELECT role_id FROM roles WHERE role_id = :role_id"
            );
            $roleStmt->execute(['role_id' => $roleId]);

            if (!$roleStmt->fetch()) {
                http_response_code(422);
                exit('Selected role does not exist.');
            }

            // Check duplicate username
            $check = $db->prepare(
                "SELECT user_id FROM users WHERE username = :username"
            );
            $check->execute(['username' => $username]);

            if ($check->fetch()) {
                http_response_code(409);
                exit('Username is already taken.');
            }

            // Check duplicate email when provided
            if ($email !== '') {
                $check = $db->prepare(
                    "SELECT user_id FROM users WHERE email = :email"
                );
                $check->execute(['email' => $email]);

                if ($check->fetch()) {
                    http_response_code(409);
                    exit('Email address is already registered.');
                }
            }

            // Hash password securely
            $hashedPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            // Insert user
            $stmt = $db->prepare("
                INSERT INTO users (
                    role_id,
                    username,
                    email,
                    password,
                    account_status
                ) VALUES (
                    :role_id,
                    :username,
                    :email,
                    :password,
                    :account_status
                )
            ");

            $stmt->execute([
                'role_id' => $roleId,
                'username' => $username,
                'email' => $email !== '' ? $email : null,
                'password' => $hashedPassword,
                'account_status' => $accountStatus
            ]);

            header('Location: /AIS/users');
            exit;

        } catch (PDOException $e) {
            error_log($e->getMessage());

            http_response_code(500);
            exit('Unable to create user. Please try again.');
        }
    }  
public function edit(int $id): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Generate CSRF token
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    $user = $this->userModel->find($id);

    if (!$user) {
        http_response_code(404);
        echo 'User not found.';
        return;
    }

    $roles = $this->userModel->getRoles();

    $this->view('users.edit', [
        'title' => 'Edit User',
        'user' => $user,
        'roles' => $roles,
        'csrfToken' => $_SESSION['csrf_token']
    ]);
}

public function update(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Validate request method
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Method Not Allowed');
    }

    // Validate CSRF token
    $submittedToken = $_POST['csrf_token'] ?? '';
    $sessionToken = $_SESSION['csrf_token'] ?? '';

    if (
        !is_string($submittedToken) ||
        !is_string($sessionToken) ||
        $sessionToken === '' ||
        !hash_equals($sessionToken, $submittedToken)
    ) {
        http_response_code(403);
        exit('Invalid security token. Please refresh the page.');
    }

    // Get submitted values
    $userId = (int) ($_POST['user_id'] ?? 0);
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $roleId = (int) ($_POST['role_id'] ?? 0);
    $accountStatus = $_POST['account_status'] ?? '';

    // Basic validation
    if (
        $userId <= 0 ||
        $username === '' ||
        $roleId <= 0 ||
        !in_array($accountStatus, ['active', 'inactive', 'locked'], true)
    ) {
        http_response_code(422);
        exit('Please provide valid user information.');
    }

    if (strlen($username) > 100) {
        http_response_code(422);
        exit('Username must not exceed 100 characters.');
    }

    if ($password !== '' && strlen($password) < 8) {
        http_response_code(422);
        exit('Password must contain at least 8 characters.');
    }

    if ($email !== '' && (
        strlen($email) > 150 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL)
    )) {
        http_response_code(422);
        exit('Please provide a valid email address.');
    }

    // Prevent changing your own administrator access
    if ($userId === (int) $_SESSION['user_id']) {
        $currentUser = $this->userModel->find($userId);

        if (
            !$currentUser ||
            $roleId !== (int) $currentUser['role_id'] ||
            $accountStatus !== $currentUser['account_status']
        ) {
            http_response_code(403);
            exit('You cannot change your own role or account status.');
        }
    }

    try {
        $db = \Database::connect();

        // Check if user exists
        $checkUser = $db->prepare(
            "SELECT user_id FROM users WHERE user_id = :user_id"
        );
        $checkUser->execute(['user_id' => $userId]);

        if (!$checkUser->fetch()) {
            http_response_code(404);
            exit('User not found.');
        }

        // Check selected role
        $checkRole = $db->prepare(
            "SELECT role_id FROM roles WHERE role_id = :role_id"
        );
        $checkRole->execute(['role_id' => $roleId]);

        if (!$checkRole->fetch()) {
            http_response_code(422);
            exit('Selected role does not exist.');
        }

        // Check duplicate username
        $checkUsername = $db->prepare("
            SELECT user_id
            FROM users
            WHERE username = :username
            AND user_id != :user_id
        ");
        $checkUsername->execute([
            'username' => $username,
            'user_id' => $userId
        ]);

        if ($checkUsername->fetch()) {
            http_response_code(409);
            exit('Username is already taken.');
        }

        // Check duplicate email
        if ($email !== '') {
            $checkEmail = $db->prepare("
                SELECT user_id
                FROM users
                WHERE email = :email
                AND user_id != :user_id
            ");
            $checkEmail->execute([
                'email' => $email,
                'user_id' => $userId
            ]);

            if ($checkEmail->fetch()) {
                http_response_code(409);
                exit('Email address is already registered.');
            }
        }

        // Update with or without password
        if ($password !== '') {
            $hashedPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $sql = "
                UPDATE users
                SET
                    username = :username,
                    email = :email,
                    password = :password,
                    role_id = :role_id,
                    account_status = :account_status
                WHERE user_id = :user_id
            ";

            $stmt = $db->prepare($sql);

            $stmt->execute([
                'username' => $username,
                'email' => $email !== '' ? $email : null,
                'password' => $hashedPassword,
                'role_id' => $roleId,
                'account_status' => $accountStatus,
                'user_id' => $userId
            ]);

        } else {
            $sql = "
                UPDATE users
                SET
                    username = :username,
                    email = :email,
                    role_id = :role_id,
                    account_status = :account_status
                WHERE user_id = :user_id
            ";

            $stmt = $db->prepare($sql);

            $stmt->execute([
                'username' => $username,
                'email' => $email !== '' ? $email : null,
                'role_id' => $roleId,
                'account_status' => $accountStatus,
                'user_id' => $userId
            ]);
        }

        header('Location: /AIS/users');
        exit;

    } catch (PDOException $e) {
        error_log($e->getMessage());
        http_response_code(500);
        exit('Unable to update user. Please try again.');
    }
}

public function deactivate(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Allow POST requests only
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Method Not Allowed');
    }

    // Validate CSRF token
    $submittedToken = $_POST['csrf_token'] ?? '';
    $sessionToken = $_SESSION['csrf_token'] ?? '';

    if (
        !is_string($submittedToken) ||
        !is_string($sessionToken) ||
        $sessionToken === '' ||
        !hash_equals($sessionToken, $submittedToken)
    ) {
        http_response_code(403);
        exit('Invalid security token. Please refresh the page.');
    }

    $userId = (int) ($_POST['user_id'] ?? 0);

    if ($userId <= 0) {
        http_response_code(400);
        exit('Invalid user ID.');
    }

    // Prevent deactivating your own account
    if ($userId === (int) $_SESSION['user_id']) {
        http_response_code(403);
        exit('You cannot deactivate your own account.');
    }

    try {
        $db = \Database::connect();

        // Check if account exists
        $stmt = $db->prepare("
            SELECT user_id, role_id, account_status
            FROM users
            WHERE user_id = :user_id
            LIMIT 1
        ");

        $stmt->execute(['user_id' => $userId]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            http_response_code(404);
            exit('User not found.');
        }

        // Prevent deactivating the last active Super Administrator
        if (
            (int) $user['role_id'] === 1 &&
            $user['account_status'] === 'active'
        ) {
            $adminCheck = $db->query("
                SELECT COUNT(*)
                FROM users
                WHERE role_id = 1
                AND account_status = 'active'
            ");

            if ((int) $adminCheck->fetchColumn() <= 1) {
                http_response_code(409);
                exit('Cannot deactivate the last active Super Administrator.');
            }
        }

        // Deactivate account
        $update = $db->prepare("
            UPDATE users
            SET account_status = 'inactive'
            WHERE user_id = :user_id
        ");

        $update->execute(['user_id' => $userId]);

        header('Location: /AIS/users');
        exit;

    } catch (PDOException $e) {
        error_log($e->getMessage());
        http_response_code(500);
        exit('Unable to deactivate user. Please try again.');
    }
}


}
