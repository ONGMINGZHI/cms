<?php
session_start();

$json_string = file_get_contents("http://localhost/cms/backend/index.php?action=getAllPosts");
$posts = [];
$posts = json_decode($json_string, true);

session_destroy();

?>
<!DOCTYPE html>
<html>

<head>
    <title>Simple CMS</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65"
        crossorigin="anonymous" />
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.2/font/bootstrap-icons.css" />
    <style type="text/css">
        body {
            background: #f1f1f1;
        }
    </style>
</head>

<body>
    <div class="container mx-auto my-5" style="max-width: 500px;">
        <h1 class="h1 mb-4 text-center">My Blog</h1>
        <?php foreach ($posts as $post): ?>
            <div class="card mb-2">
                <div class="card-body">
                    <h5 class="card-title"><?= $post['title'] ?></h5>
                    <p class="card-text"><?= $post['subtitle'] ?></p>
                    <div class="text-end">
                        <a href="post.php?id=<?= $post['id'] ?>" class="btn btn-primary btn-sm">Read More</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        <div class="mt-4 d-flex justify-content-center gap-3">
            <a href="login-form.php" class="btn btn-link btn-sm">Login</a>
            <a href="register-form.php" class="btn btn-link btn-sm">Sign Up</a>
        </div>
    </div>

    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4"
        crossorigin="anonymous"></script>

    <script>
        fetch('http://localhost/cms/backend/index.php')
            .then(response => {
                return response.json()
            })
            .then(data => console.log(data))
    </script>
</body>

</html>