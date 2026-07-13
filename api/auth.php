<?php
require_once 'db.php';
header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['action'])) {
    $data = json_decode(file_get_contents("php://input"), true);
    
    // handle login authentication
    if ($action === 'login') {
        $username = trim($data['username'] ?? '');
        $password = $data['password'] ?? '';
        $loginType = $data['loginType'] ?? 'customer';
        
        if ($loginType === 'staff') {
            $stmt = $pdo->prepare("SELECT id, name, username, role, password, image FROM users WHERE username = ?");
            $stmt->execute([$username]);
            $user = $stmt->fetch();
            
            if ($user && $user['password'] === $password) {
                unset($user['password']); 
                $_SESSION['user'] = $user;
                echo json_encode(['success' => true, 'user' => $user]);
            } else {
                echo json_encode(['success' => false, 'error' => 'Invalid staff username or password']);
            }
        } else {
            $stmtC = $pdo->prepare("SELECT id, name, username, phone, email, password FROM customers WHERE username = ?");
            $stmtC->execute([$username]);
            $customer = $stmtC->fetch();
            
            if ($customer && $customer['password'] === $password) {
                unset($customer['password']);
                $customer['role'] = 'customer';
                $_SESSION['user'] = $customer;
                echo json_encode(['success' => true, 'user' => $customer]);
            } else {
                echo json_encode(['success' => false, 'error' => 'Invalid customer username or password']);
            }
        }
    } 
    // handle user registration
    elseif ($action === 'register') {
        $name = trim($data['name'] ?? '');
        $username = trim($data['username'] ?? '');
        $email = trim($data['email'] ?? '');
        $password = $data['password'] ?? '';
        $phone = trim($data['phone'] ?? ''); 
        $regType = $data['regType'] ?? 'customer';
        $role = $data['role'] ?? 'admin';
        
        if (!$name || !$username || !$password) {
            echo json_encode(['success' => false, 'error' => 'Please fill all required fields']);
            exit;
        }
        
        try {
            if ($regType === 'staff') {
                $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
            } else {
                $stmt = $pdo->prepare("SELECT id FROM customers WHERE email = ?");
            }
            $stmt->execute([$username]);
            if ($stmt->fetch()) {
                echo json_encode(['success' => false, 'error' => 'Email address already registered.']);
                exit;
            }
              
            $otp = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            
            $_SESSION['pending_reg'] = [
                'name' => $name,
                'username' => $username,
                'email' => $email,
                'password' => $password,
                'role' => $role,
                'phone' => $phone,
                'regType' => $regType,
                'otp' => $otp,
                'expires' => time() + 600
            ];
            
            // send OTP mail
            require_once 'mailer.php';
            if (!sendOTP($email, $otp, $name)) {
                echo json_encode(['success' => false, 'error' => 'Failed to send OTP email. Admin: Configure SMTP in api/mailer.php']);
                exit;
            }
    
            echo json_encode(['success' => true, 'require_otp' => true]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
        }
    }
    // handle forgot password
    elseif ($action === 'forgot_password') {
        $username = trim($data['username'] ?? '');
        $loginType = $data['loginType'] ?? 'customer';
        
        if (!$username) {
            echo json_encode(['success' => false, 'error' => 'Please enter your email or username']);
            exit;
        }

        try {
            if ($loginType === 'staff') {
                $stmt = $pdo->prepare("SELECT id, name, username, email, image FROM users WHERE username = ? OR email = ?");
            } else {
                $stmt = $pdo->prepare("SELECT id, name, username, email FROM customers WHERE username = ? OR email = ?");
            }
            $stmt->execute([$username, $username]);
            $user = $stmt->fetch();

            if (!$user) {
                echo json_encode(['success' => true]);
                exit;
            }

            $email = $user['email'] ?? $username;

            $otp = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            
            $_SESSION['reset_meta'] = [
                'user_id' => $user['id'],
                'name' => $user['name'],
                'email' => $email,
                'loginType' => $loginType,
                'otp' => $otp,
                'expires' => time() + 600
            ];
            
            // send OTP mail
            require_once 'mailer.php';
            if (!sendOTP($email, $otp, $user['name'], 'reset')) {
                echo json_encode(['success' => false, 'error' => 'Failed to send OTP email.']);
                exit;
            }
    
            echo json_encode(['success' => true]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
        }
    }
    // handle password reset
    elseif ($action === 'reset_password') {
        $otp = trim($data['otp'] ?? '');
        $password = $data['password'] ?? '';
        
        if (!isset($_SESSION['reset_meta'])) {
            echo json_encode(['success' => false, 'error' => 'Reset session expired. Please request a new code.']);
            exit;
        }
        
        $pending = $_SESSION['reset_meta'];
        
        if (time() > $pending['expires']) {
            unset($_SESSION['reset_meta']);
            echo json_encode(['success' => false, 'error' => 'OTP has expired. Please request a new code.']);
            exit;
        }
        
        if ($otp !== $pending['otp']) {
            echo json_encode(['success' => false, 'error' => 'Invalid OTP code. Try again.']);
            exit;
        }

        if (strlen($password) < 4) {
            echo json_encode(['success' => false, 'error' => 'Password too short.']);
            exit;
        }
        
        try {
            if ($pending['loginType'] === 'staff') {
                $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                $stmt->execute([$password, $pending['user_id']]);
                
                $stmt = $pdo->prepare("SELECT id, name, username, role, phone, image FROM users WHERE id = ?");
                $stmt->execute([$pending['user_id']]);
                $user = $stmt->fetch();
            } else {
                $stmt = $pdo->prepare("UPDATE customers SET password = ? WHERE id = ?");
                $stmt->execute([$password, $pending['user_id']]);
                
                $stmt = $pdo->prepare("SELECT id, name, username, phone, email FROM customers WHERE id = ?");
                $stmt->execute([$pending['user_id']]);
                $user = $stmt->fetch();
                $user['role'] = 'customer';
            }
            
            unset($_SESSION['reset_meta']);
            $_SESSION['user'] = $user;
            
            echo json_encode(['success' => true, 'user' => $user]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
        }
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'verify_otp') {
    // verify OTP
    $otp = trim($_POST['otp'] ?? '');
    
    if (!isset($_SESSION['pending_reg'])) {
        echo json_encode(['success' => false, 'error' => 'Registration expired. Please register again.']);
        exit;
    }
    
    $pending = $_SESSION['pending_reg'];
    
    if (time() > $pending['expires']) {
        unset($_SESSION['pending_reg']);
        echo json_encode(['success' => false, 'error' => 'OTP has expired. Please register again.']);
        exit;
    }
    
    if ($otp !== $pending['otp']) {
        echo json_encode(['success' => false, 'error' => 'Invalid OTP code. Try again.']);
        exit;
    }
    
    try {
        if ($pending['regType'] === 'staff') {
            $stmt = $pdo->prepare("INSERT INTO users (name, username, password, role, phone) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$pending['name'], $pending['username'], $pending['password'], $pending['role'], $pending['phone']]);
            $stmt = $pdo->prepare("SELECT id, name, username, role, phone, image FROM users WHERE id = ?");
            $stmt->execute([$pdo->lastInsertId()]);
            $user = $stmt->fetch();
        } else {
            $stmt = $pdo->prepare("INSERT INTO customers (name, username, email, password, phone) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$pending['name'], $pending['username'], $pending['email'], $pending['password'], $pending['phone']]);
            $stmt = $pdo->prepare("SELECT id, name, username, phone, email FROM customers WHERE id = ?");
            $stmt->execute([$pdo->lastInsertId()]);
            $user = $stmt->fetch();
            $user['role'] = 'customer';
        }
        
        unset($_SESSION['pending_reg']);
        $_SESSION['user'] = $user;
        
        echo json_encode(['success' => true, 'user' => $user]);
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            echo json_encode(['success' => false, 'error' => 'Email already registered.']);
        } else {
            echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
        }
    }
    exit;
}
elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // check user session
    if ($action === 'session') {
        if (isset($_SESSION['user'])) {
            echo json_encode(['success' => true, 'user' => $_SESSION['user']]);
        } else {
            echo json_encode(['success' => false]);
        }
    } 
    // handle user logout
    elseif ($action === 'logout') {
        session_destroy();
        echo json_encode(['success' => true]);
    }
}
?>
