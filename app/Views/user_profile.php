<!DOCTYPE html>
<html>
<head>
    <title>Upload Avatar</title>
</head>
<body>
    <h2>Upload your Avatar</h2>
    <form action="<?= base_url('user/upload') ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="text" name="username" placeholder="Enter username" required>
        <input type="file" name="avatar" required>
        <button type="submit">Upload</button>
    </form>
</body>
</html>