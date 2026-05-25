<?php
require("header.php");

if(!isset($_GET['id'])){
    header("Location: manage-users.php");
    exit;
}

$id = $_GET['id'];

if(isset($_POST['password']) && isset($_POST['confirm_password']) && isset($_POST['id'])){

    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $id = $_POST['id'];

    // Check if passwords match
    if($password == $confirm_password){
        $updateQuery = "UPDATE users SET password=:password WHERE id=:id";
        $stmt = $db->prepare($updatequery);
        $stmt->execute([
            ":password" => password_hash($password, PASSWORD_BCRYPT),
            ":id" => $id
        ]);
        header("Location: manage-users.php");
        exit;    
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Change Password</title>

    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
</head>

<body>

<div class="container mx-auto my-5" style="max-width:700px;">

    <h1 class="mb-4">Change Password</h1>

    <div class="card p-4">

        <form method="POST" id=changePasswordForm>

            <div class="mb-3">
                <label class="form-label">New Password</label>

                <input
                    type="password"
                    class="form-control"
                    id="password"
                    name="password"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Confirm Password</label>

                <input
                    type="password"
                    class="form-control"
                    id="confirm_password"
                    name="confirm_password"
                    required
                >
            </div>

            <input type="hidden" name="id" value="<?= $id ?>">

            <div class="d-grid">
                <button type="submit" class="btn btn-primary">
                    Change Password
                </button>
            </div>

        </form>

    </div>

</div>
<script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4"
        crossorigin="anonymous"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <script>
        // Form Validation
        /*
            1. Required Input Fields
            2.Front-end Validation
              2a. Symbol?
              2b. Upper-case letter?
              2c. Length?
              2d. Numbers?
              2e. Lower case letters?
              2f. Alphanumeric?
              2g. Password & Comfirm Password Matching
            3.Back-end Validation
              3a. Symbol?
              3b. Upper-case letter?
              3c. Length?
              3d. Numbers?
              3e. Lower case letters?
              3f. Alphanumeric?
              3g. Password & Comfirm Password Matching
        */

        // $ in java script means jquery which is the library of js ~~
        $('#changePasswordForm').on('submit', (function(event) {
            event.preventDefault();
            console.log("Form submitted");
            let password = $('#password').val();
            let confirmPassword = $('#confirm_password').val();
            if (password == confirmPassword){
            $.ajax({
                url: "http://localhost/cms/backend/index.php",
                type: "POST",
                data: {
                    action: "changePassword",
                    password: password,
                    confirm_password: confirm_password,
                    id: <?= $id ?>

                },
                success: function(response){
                    console.log(response);
                    alert("Successfully Change Password!")
                    window.location.href = "http://localhost/cms/manage-users.php";

                },
                error: function(xhr, status, error){
                    console.log("Error: ", error)
                }
            })
                }else{
                    alert("Password and Comfirm Password must match!")
                }
        }))
    </script>

</body>
</html>