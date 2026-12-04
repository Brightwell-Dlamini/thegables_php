<?php
require_once __DIR__ . '/../_bootstrap.php';
admin_require_login();
require_once __DIR__ . '/_helpers.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    redirect(ADMIN_URL . '/team/index.php', 'Invalid member ID.', 'error');
}

$stmt = $conn->prepare("SELECT * FROM team_members WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$member = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$member) {
    redirect(ADMIN_URL . '/team/index.php', 'Member not found.', 'error');
}

$errors = [];
$old = $member;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $old = [
        'id'        => $id,
        'name'      => trim($_POST['name'] ?? ''),
        'role'      => trim($_POST['role'] ?? ''),
        'email'     => trim($_POST['email'] ?? ''),
        'phone'     => trim($_POST['phone'] ?? ''),
        'bio'       => trim($_POST['bio'] ?? ''),
        'is_active' => isset($_POST['is_active']) ? 1 : 0,
        'photo'     => $member['photo'],
    ];

    $errors = validate_team_input($old);

    try {
        $newPhoto = handle_team_photo_upload($_FILES['photo'] ?? null, $member['photo']);
        $old['photo'] = $newPhoto;
    } catch (Exception $ex) {
        $errors['photo'] = $ex->getMessage();
    }

    if (!empty($_POST['remove_photo']) && empty($_FILES['photo']['name'])) {
        delete_team_photo($member['photo']);
        $old['photo'] = null;
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("
            UPDATE team_members
            SET name = ?, role = ?, email = ?, phone = ?, photo = ?, bio = ?, is_active = ?
            WHERE id = ?
        ");
        $photo = $old['photo'] ?: '';
        $stmt->bind_param(
            'ssssssii',
            $old['name'], $old['role'], $old['email'], $old['phone'],
            $photo, $old['bio'], $old['is_active'], $id
        );

        if ($stmt->execute()) {
            $stmt->close();
            redirect(ADMIN_URL . '/team/index.php', 'Member updated.', 'success');
        } else {
            $errors['general'] = 'Database error: ' . $stmt->error;
            $stmt->close();
        }
    }
}

$pageTitle = 'Edit Team Member';
$activeNav = 'team';
require __DIR__ . '/../_layout.php';
?>

<div class="max-w-3xl">
    <div class="mb-6 flex items-center justify-between">
        <a href="<?= ADMIN_URL ?>/team/index.php" class="text-sm text-gray-500 hover:text-gray-900 transition">
            ← Back to Team
        </a>
        <p class="text-xs text-gray-400">ID <?= (int)$member['id'] ?></p>
    </div>

    <?php if (!empty($errors['general'])): ?>
        <div class="mb-6 px-4 py-3 rounded-lg bg-red-50 text-red-800 border border-red-200 text-sm">
            <?= e($errors['general']) ?>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data"
          class="bg-white rounded-xl border border-gray-100 shadow-sm p-8 space-y-6">
        <?= csrf_field() ?>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1.5">
                    Full name <span class="text-red-500">*</span>
                </label>
                <input type="text" id="name" name="name" required
                       value="<?= e($old['name']) ?>"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-900
                              focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none
                              <?= isset($errors['name']) ? 'border-red-400' : '' ?>">
                <?php if (isset($errors['name'])): ?>
                    <p class="mt-1 text-xs text-red-600"><?= e($errors['name']) ?></p>
                <?php endif; ?>
            </div>
            <div>
                <label for="role" class="block text-sm font-medium text-gray-700 mb-1.5">
                    Role / position <span class="text-red-500">*</span>
                </label>
                <input type="text" id="role" name="role" required
                       value="<?= e($old['role']) ?>"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-900
                              focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none
                              <?= isset($errors['role']) ? 'border-red-400' : '' ?>">
                <?php if (isset($errors['role'])): ?>
                    <p class="mt-1 text-xs text-red-600"><?= e($errors['role']) ?></p>
                <?php endif; ?>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
                <input type="email" id="email" name="email"
                       value="<?= e($old['email']) ?>"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-900
                              focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none
                              <?= isset($errors['email']) ? 'border-red-400' : '' ?>">
                <?php if (isset($errors['email'])): ?>
                    <p class="mt-1 text-xs text-red-600"><?= e($errors['email']) ?></p>
                <?php endif; ?>
            </div>
            <div>
                <label for="phone" class="block text-sm font-medium text-gray-700 mb-1.5">Phone</label>
                <input type="text" id="phone" name="phone"
                       value="<?= e($old['phone']) ?>"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-900
                              focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
            </div>
        </div>

        <div>
            <label for="bio" class="block text-sm font-medium text-gray-700 mb-1.5">Short bio</label>
            <textarea id="bio" name="bio" rows="3"
                      class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-900
                             focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none"><?= e($old['bio']) ?></textarea>
        </div>

        <?php if (!empty($member['photo'])): ?>
            <div>
                <p class="block text-sm font-medium text-gray-700 mb-2">Current photo</p>
                <div class="flex items-start gap-4 p-4 bg-gray-50 rounded-lg border border-gray-200">
                    <img src="/img/team/<?= e($member['photo']) ?>" alt=""
                         class="w-24 h-24 rounded-full object-cover bg-gray-100 flex-shrink-0">
                    <div class="flex-1">
                        <p class="text-xs text-gray-500 mb-2 font-mono"><?= e($member['photo']) ?></p>
                        <p class="text-sm text-gray-600 mb-2">Upload a new photo below, or:</p>
                        <label class="inline-flex items-center gap-2 text-sm text-red-600 hover:text-red-800 cursor-pointer">
                            <input type="checkbox" name="remove_photo" value="1"
                                   class="w-4 h-4 text-red-600 border-gray-300 rounded focus:ring-red-500">
                            Remove current photo
                        </label>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <div>
            <label for="photo" class="block text-sm font-medium text-gray-700 mb-1.5">
                <?= empty($member['photo']) ? 'Upload photo' : 'Replace photo' ?>
                <span class="text-gray-400 font-normal">— optional, max 3MB</span>
            </label>
            <input type="file" id="photo" name="photo" accept="image/*"
                   class="block w-full text-sm text-gray-700 file:mr-4 file:py-2 file:px-4
                          file:rounded-lg file:border-0 file:bg-gray-100 hover:file:bg-gray-200
                          file:text-sm file:font-medium file:text-gray-900 cursor-pointer">
            <?php if (isset($errors['photo'])): ?>
                <p class="mt-1 text-xs text-red-600"><?= e($errors['photo']) ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="is_active" value="1"
                       <?= $old['is_active'] ? 'checked' : '' ?>
                       class="w-4 h-4 text-green-600 border-gray-300 rounded focus:ring-green-500">
                <span class="text-sm text-gray-700">Active — show on public About page</span>
            </label>
        </div>

        <div class="pt-4 border-t border-gray-100 flex items-center justify-between">
            <a href="<?= ADMIN_URL ?>/team/index.php" class="text-sm text-gray-500 hover:text-gray-900 transition">
                Cancel
            </a>
            <button type="submit"
                    class="px-6 py-2.5 bg-gradient-to-r from-green-700 to-emerald-600 hover:from-green-800
                           hover:to-emerald-700 text-white font-semibold rounded-lg text-sm
                           shadow-sm hover:shadow-md transition">
                Save Changes
            </button>
        </div>
    </form>
</div>

<?php require __DIR__ . '/../_layout_end.php'; ?>