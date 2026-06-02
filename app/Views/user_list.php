<!DOCTYPE html>
<html>
<body>
    <h2>User Gallery</h2>
    <table border="1">
        <tr>
            <th>Username</th>
            <th>Avatar</th>
        </tr>
        <?php foreach ($users as $user): ?>
        <tr>
            <td><?= esc($user['username']) ?></td>
            <td>
                <img src="<?= base_url('uploads/' . $user['avatar_path']) ?>" width="100">
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <div class="pagination">
        <?= $pager->links() ?>
    </div>

    <br>
    <a href="<?= base_url('/') ?>">Upload another</a>
</body>
</html>