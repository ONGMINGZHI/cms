<?php
session_start();
$db = new PDO("mysql:host=localhost;dbname=b18_cms", "root", "");

header('Content-Type: application/json; charset=utf-8');

$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : null;

switch ($action) {
    case 'getAllPosts':
        $query = "SELECT * FROM posts ORDER BY id DESC";
        $stmt = $db->prepare($query);
        $stmt->execute([]);
        $posts = $stmt->fetchAll();
        echo json_encode($posts);
        break;

    case 'getAllUsers':
        $query = "SELECT * FROM users WHERE deleted_at IS NULL ORDER BY id DESC";
        $stmt = $db->prepare($query);
        $stmt->execute([]);
        $posts = $stmt->fetchAll();
        echo json_encode($posts);
        break;
    
    case 'addNewUser':
        $query = "INSERT INTO users (username, email, password, role) VALUES (:username, :email, :password, :role)";
        $username = isset($_POST['username']) ? $_POST['username'] : null;
        $email = isset($_POST['email']) ? $_POST['email'] : null;
        $password = isset($_POST['password']) ? $_POST['password'] : null;
        $confirm_password = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : null;
        $role = isset($_POST['role']) ? $_POST['role'] : null;
        if ($password == $confirm_password) {
            $stmt = $db->prepare($query);
            $stmt->execute([
                ":username" => $username,
                ":email" => $email,
                ":password" => password_hash($password, PASSWORD_BCRYPT),
                ":role" => $role
            ]);
            echo json_encode(["status" => "Success"]);
            // header("Location: manage-users.php");
        }
        break;

    case 'changePassword':
        $password = isset($_POST['password']) ? $_POST['password'] : null;
        $confirm_password = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : null;
        $id = isset($_POST['id']) ? $_POST['id'] : null;

        if ($password == $confirm_password) {
            $updateQuery = "UPDATE users SET password=:password WHERE id=:id";
            $stmt = $db->prepare($updateQuery);
            $stmt->execute([
                ":password" => password_hash($password, PASSWORD_BCRYPT),
                ":id" => $id
            ]);
            echo json_encode(["status" => "Success"]);
            exit;
        }
        break;

    case 'getOneUser':
        $id = isset($_REQUEST['id']) ? $_REQUEST['id'] : null;
        $query = "SELECT * FROM users WHERE deleted_at IS NULL AND id=:id ORDER BY id DESC";
        $stmt = $db->prepare($query);
        $stmt->execute([':id' => $id]);
        $user = $stmt->fetch();
        echo json_encode($user);
        break;

    case "updateUser":
        $username = isset($_POST['username']) ? $_POST['username'] : null;
        $email = isset($_POST['email']) ? $_POST['email'] : null;
        $role = isset($_POST['role']) ? $_POST['role'] : null;
        $id = isset($_POST['id']) ? $_POST['id'] : null;

        $updateQuery = "UPDATE users SET username=:username, email=:email, role=:role WHERE id=:id";
        $stmt = $db->prepare($updateQuery);
        $stmt->execute([
            ':username' => $username,
            ':email' => $email,
            ':role' => $role,
            ':id' => $id
        ]);
        echo json_encode(["status" => "Success"]);
        break;

    case 'deleteUser':
        $deleteQuery = "UPDATE users SET deleted_at=:deleted_at WHERE id=:id";
        $id = isset($_POST['id']) ? $_POST['id'] : null;
        $stmt = $db->prepare($deleteQuery);
        $stmt->execute([
            ':deleted_at' => date("Y-m-d H:i:s"),
            ':id' => $id
        ]);
        echo json_encode(["status" => "Success"]);
        break;
}