<?php
/**
 * @var array<int, array<string, mixed>> $users
 * @var array<string, mixed>|null $adminUser
 */
?>
<div class="admin-page-head">
    <div>
        <p class="eyebrow">System</p>
        <h1>Users</h1>
        <p class="page-desc">Accounts that can sign in to the administration panel.</p>
    </div>
    <div class="head-actions">
        <a class="btn btn-primary" href="<?= e(url('admin/users/create')) ?>">New user</a>
    </div>
</div>

<div class="table-wrap">
    <table class="data-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Last sign-in</th>
                <th>Created</th>
                <th class="th-actions">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
                <?php $isSelf = (int) $user['id'] === (int) ($adminUser['id'] ?? 0); ?>
                <tr>
                    <td>
                        <a class="table-title" href="<?= e(url('admin/users/' . (int) $user['id'] . '/edit')) ?>"><?= e((string) $user['name']) ?></a>
                        <?php if ($isSelf): ?><span class="badge badge-type">You</span><?php endif; ?>
                    </td>
                    <td><?= e((string) $user['email']) ?></td>
                    <td><span class="badge badge-type"><?= e(ucfirst((string) $user['role'])) ?></span></td>
                    <td class="nowrap"><?= e(format_date($user['last_login_at'] ?? null, 'M j, Y H:i')) ?: 'Never' ?></td>
                    <td class="nowrap"><?= e(format_date($user['created_at'] ?? null, 'M j, Y')) ?></td>
                    <td>
                        <div class="row-actions">
                            <a href="<?= e(url('admin/users/' . (int) $user['id'] . '/edit')) ?>">Edit</a>
                            <?php if (!$isSelf): ?>
                                <form method="post" action="<?= e(url('admin/users/' . (int) $user['id'] . '/delete')) ?>" data-confirm="Delete the user “<?= e((string) $user['name']) ?>” (<?= e((string) $user['email']) ?>)?">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="link-danger">Delete</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
