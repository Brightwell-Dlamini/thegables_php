<?php
require_once __DIR__ . '/../_bootstrap.php';
admin_require_login();
require_once __DIR__ . '/_helpers.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    redirect(ADMIN_URL . '/tenants/index.php', 'Invalid tenant ID.', 'error');
}

$stmt = $conn->prepare("SELECT * FROM tenants WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$tenant = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$tenant) {
    redirect(ADMIN_URL . '/tenants/index.php', 'Tenant not found.', 'error');
}

$errors = [];
$old = $tenant;
$categories = get_categories($conn);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $old = [
        'id'           => $id,
        'tenant_name'  => trim($_POST['tenant_name'] ?? ''),
        'logo'         => $tenant['logo'],
        'store_number' => trim($_POST['store_number'] ?? ''),
        'category'     => trim($_POST['category'] ?? ''),
        'contact'      => trim($_POST['contact'] ?? ''),
        'email'        => trim($_POST['email'] ?? ''),
    ];

    $errors = validate_tenant_input($old);

    // Handle logo upload
    try {
        $newLogo = handle_tenant_logo_upload($_FILES['logo'] ?? null, $tenant['logo']);
        $old['logo'] = $newLogo;
    } catch (Exception $ex) {
        $errors['logo'] = $ex->getMessage();
    }

    // Handle remove-logo checkbox
    if (!empty($_POST['remove_logo']) && empty($_FILES['logo']['name'])) {
        delete_tenant_logo($tenant['logo']);
        $old['logo'] = null;
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("
            UPDATE tenants
            SET tenant_name = ?, logo = ?, store_number = ?, category = ?, contact = ?, email = ?
            WHERE id = ?
        ");
        $logo = $old['logo'] ?: '';
        $stmt->bind_param(
            'ssssssi',
            $old['tenant_name'], $logo, $old['store_number'],
            $old['category'], $old['contact'], $old['email'], $id
        );

        if ($stmt->execute()) {
            $stmt->close();
            redirect(
                ADMIN_URL . '/tenants/index.php',
                'Tenant "' . $old['tenant_name'] . '" updated.',
                'success'
            );
        } else {
            $errors['general'] = 'Database error: ' . $stmt->error;
            $stmt->close();
        }
    }
}

$pageTitle = 'Edit Tenant';
$activeNav = 'tenants';
require __DIR__ . '/../_layout.php';
?>

<div class="max-w-4xl">

    <div class="mb-6 flex items-center justify-between">
        <a href="<?= ADMIN_URL ?>/tenants/index.php"
           class="text-sm text-gray-500 hover:text-gray-900 transition">
            ← Back to Tenants
        </a>
        <p class="text-xs text-gray-400">ID <?= (int)$tenant['id'] ?></p>
    </div>

    <?php if (!empty($errors['general'])): ?>
        <div class="mb-6 px-4 py-3 rounded-lg bg-red-50 text-red-800 border border-red-200 text-sm">
            <?= e($errors['general']) ?>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data"
          class="bg-white rounded-xl border border-gray-100 shadow-sm p-8 space-y-6">
        <?= csrf_field() ?>

        <div>
            <label for="tenant_name" class="block text-sm font-medium text-gray-700 mb-1.5">
                Store name <span class="text-red-500">*</span>
            </label>
            <input type="text" id="tenant_name" name="tenant_name" required
                   value="<?= e($old['tenant_name']) ?>"
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-900
                          focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none
                          <?= isset($errors['tenant_name']) ? 'border-red-400' : '' ?>">
            <?php if (isset($errors['tenant_name'])): ?>
                <p class="mt-1 text-xs text-red-600"><?= e($errors['tenant_name']) ?></p>
            <?php endif; ?>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="category" class="block text-sm font-medium text-gray-700 mb-1.5">
                    Category <span class="text-red-500">*</span>
                </label>
                <select id="category" name="category" required
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-900 bg-white
                               focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none
                               <?= isset($errors['category']) ? 'border-red-400' : '' ?>">
                    <option value="">— Select a category —</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= (int)$cat['id'] ?>" <?= $old['category'] === (string)$cat['id'] ? 'selected' : '' ?>>
                            <?= e($cat['category_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label for="store_number" class="block text-sm font-medium text-gray-700 mb-1.5">Store number</label>
                <input type="text" id="store_number" name="store_number"
                       value="<?= e($old['store_number']) ?>"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-900
                              focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="contact" class="block text-sm font-medium text-gray-700 mb-1.5">Contact number</label>
                <input type="text" id="contact" name="contact"
                       value="<?= e($old['contact']) ?>"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-900
                              focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
            </div>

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
        </div>

        <!-- Current logo -->
        <?php if (!empty($tenant['logo'])): ?>
            <div>
                <p class="block text-sm font-medium text-gray-700 mb-2">Current logo</p>
                <div class="flex items-start gap-4 p-4 bg-gray-50 rounded-lg border border-gray-200">
                    <div class="w-32 h-24 bg-white rounded border border-gray-200 flex items-center justify-center flex-shrink-0">
                        <img src="/img/logos/<?= e($tenant['logo']) ?>" alt=""
                             class="max-w-full max-h-full object-contain">
                    </div>
                    <div class="flex-1">
                        <p class="text-xs text-gray-500 mb-1 font-mono"><?= e($tenant['logo']) ?></p>
                        <p class="text-sm text-gray-600 mb-2">Upload a new logo below, or:</p>
                        <label class="inline-flex items-center gap-2 text-sm text-red-600 hover:text-red-800 cursor-pointer">
                            <input type="checkbox" name="remove_logo" value="1"
                                   class="w-4 h-4 text-red-600 border-gray-300 rounded focus:ring-red-500">
                            Remove current logo
                        </label>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <div>
            <label for="logo" class="block text-sm font-medium text-gray-700 mb-1.5">
                <?= empty($tenant['logo']) ? 'Upload logo' : 'Replace logo' ?>
                <span class="text-gray-400 font-normal">— optional, max 3MB</span>
            </label>
            <input type="file" id="logo" name="logo" accept="image/*"
                   class="block w-full text-sm text-gray-700 file:mr-4 file:py-2 file:px-4
                          file:rounded-lg file:border-0 file:bg-gray-100 hover:file:bg-gray-200
                          file:text-sm file:font-medium file:text-gray-900 cursor-pointer
                          <?= isset($errors['logo']) ? 'border border-red-400 rounded-lg p-2' : '' ?>">
            <?php if (isset($errors['logo'])): ?>
                <p class="mt-1 text-xs text-red-600"><?= e($errors['logo']) ?></p>
            <?php endif; ?>
        </div>

        <div class="pt-4 border-t border-gray-100 flex items-center justify-between">
            <a href="<?= ADMIN_URL ?>/tenants/index.php"
               class="text-sm text-gray-500 hover:text-gray-900 transition">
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