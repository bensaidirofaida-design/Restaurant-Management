<?php

class App
{
    public $host = HOST;
    public $dbname = DBNAME;
    public $user = USER;
    public $pass = PASS;
    public $link;

    public function __construct()
    {
        $this->connect();
    }

    public function connect()
    {
        $this->link = new PDO(
            "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4",
            $this->user,
            $this->pass,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
    }

    public function selectAll($query, $params = [])
    {
        $statement = $this->link->prepare($query);
        $statement->execute($params);

        return $statement->fetchAll(PDO::FETCH_OBJ);
    }

    public function selectOne($query, $params = [])
    {
        $statement = $this->link->prepare($query);
        $statement->execute($params);
        $row = $statement->fetch(PDO::FETCH_OBJ);

        return $row ?: false;
    }

    public function validateCart($query, $params = [])
    {
        $statement = $this->link->prepare($query);
        $statement->execute($params);

        return $statement->rowCount();
    }

    public function insert($query, $params, $path = null)
    {
        $statement = $this->link->prepare($query);
        $statement->execute($params);

        return $this->link->lastInsertId();
    }

    public function update($query, $params, $path)
    {
        $statement = $this->link->prepare($query);
        $statement->execute($params);
        header("Location: {$path}");
        exit;
    }

    public function delete($query, $path, $params = [])
    {
        $statement = $this->link->prepare($query);
        $statement->execute($params);
        header("Location: {$path}");
        exit;
    }

    public function register($query, $params, $path)
    {
        $statement = $this->link->prepare($query);
        $statement->execute($params);
        header("Location: {$path}");
        exit;
    }

    public function login($query, $data, $path, $isAdmin = false)
    {
        $statement = $this->link->prepare($query);
        $statement->execute(['email' => $data['email']]);
        $user = $statement->fetch(PDO::FETCH_ASSOC);

        if (!$user || !password_verify($data['password'], $user['password'])) {
            return false;
        }

        session_regenerate_id(true);
        if ($isAdmin) {
            $_SESSION['admin_id'] = $user['id'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['username'] = $user['adminname'];
            unset($_SESSION['user_id']);
        } else {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['username'] = $user['username'];
            unset($_SESSION['admin_id']);
        }

        header("Location: {$path}");
        exit;
    }

    public function startingSession()
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            $secure = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
            session_set_cookie_params([
                'httponly' => true,
                'secure' => $secure,
                'samesite' => 'Lax',
            ]);
            session_start();
        }
    }

    public function csrfToken()
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    public function validateCsrfToken($token)
    {
        return is_string($token) && isset($_SESSION['csrf_token'])
            && hash_equals($_SESSION['csrf_token'], $token);
    }

    public function validateSession()
    {
        if (isset($_SESSION['user_id'])) {
            header('Location: ' . APPURL);
            exit;
        }
    }

    public function validateSessionAdmin()
    {
        if (isset($_SESSION['admin_id'])) {
            header('Location: ' . ADMINURL . '/index.php');
            exit;
        }
    }

    public function validateSessionAdminInside()
    {
        if (!isset($_SESSION['admin_id'])) {
            header('Location: ' . ADMINURL . '/admins/login-admins.php');
            exit;
        }
    }

    public function requireUser()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . APPURL . '/auth/login.php');
            exit;
        }
    }
}
