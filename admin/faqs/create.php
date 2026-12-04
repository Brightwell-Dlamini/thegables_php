<?php
require_once __DIR__ . '/../_bootstrap.php';
admin_require_login();
require_once __DIR__ . '/_helpers.php';

$errors = [];
$old = ['header' => '', 'content' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $old = [
        'header'  => trim($_POST['header'] ?? ''),
        'content' => trim($_POST['content'] ?? ''),
    ];

    $errors = validate_faq_input($old);

    if (empty($errors)) {
        $sortOrder = next_faq_sort_order($conn);

        $stmt = $conn->prepare("
            INSERT INTO faqs (header, content, sort_order)
            VALUES (?, ?, ?)
        ");
        $stmt->bind_param('ssi', $old['header'], $old['content'], $sortOrder);

        if ($stmt->execute()) {
            $stmt->close();
            redirect(ADMIN_URL . '/faqs/index.php', 'FAQ created.', 'success');
        } else {
            $errors['general'] = 'Database error: ' . $stmt->error;
            $stmt->close();
        }
    }
}

$pageTitle = 'New FAQ';
$activeNav = 'faqs';
require __DIR__ . '/../_layout.php';
?>

<div class="max-w-3xl">

    <div class="mb-6">
        <a href="<?= ADMIN_URL ?>/faqs/index.php"
           class="text-sm text-gray-500 hover:text-gray-900 transition">
            ← Back to FAQs
        </a>
    </div>

    <?php if (!empty($errors['general'])): ?>
        <div class="mb-6 px-4 py-3 rounded-lg bg-red-50 text-red-800 border border-red-200 text-sm">
            <?= e($errors['general']) ?>
        </div>
    <?php endif; ?>

    <form method="POST"
          class="bg-white rounded-xl border border-gray-100 shadow-sm p-8 space-y-6">
        <?= csrf_field() ?>

        <div>
            <label for="header" class="block text-sm font-medium text-gray-700 mb-1.5">
                Question <span class="text-red-500">*</span>
            </label>
            <input type="text" id="header" name="header" required
                   value="<?= e($old['header']) ?>"
                   placeholder="e.g. Is there parking available at the Shopping Centre?"
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-900
                          focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none
                          <?= isset($errors['header']) ? 'border-red-400' : '' ?>">
            <?php if (isset($errors['header'])): ?>
                <p class="mt-1 text-xs text-red-600"><?= e($errors['header']) ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label for="content" class="block text-sm font-medium text-gray-700 mb-1.5">
                Answer <span class="text-red-500">*</span>
            </label>
            <textarea id="content" name="content" rows="6" required
                      class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-900
                             focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none
                             <?= isset($errors['content']) ? 'border-red-400' : '' ?>"
                      placeholder="Provide a clear, helpful answer..."><?= e($old['content']) ?></textarea>
            <?php if (isset($errors['content'])): ?>
                <p class="mt-1 text-xs text-red-600"><?= e($errors['content']) ?></p>
            <?php endif; ?>
            <p class="mt-1 text-xs text-gray-500">
                Keep answers concise and clear. Max 2000 characters.
            </p>
        </div>

        <div class="pt-4 border-t border-gray-100 flex items-center justify-between">
            <a href="<?= ADMIN_URL ?>/faqs/index.php"
               class="text-sm text-gray-500 hover:text-gray-900 transition">
                Cancel
            </a>
            <button type="submit"
                    class="px-6 py-2.5 bg-gradient-to-r from-green-700 to-emerald-600 hover:from-green-800
                           hover:to-emerald-700 text-white font-semibold rounded-lg text-sm
                           shadow-sm hover:shadow-md transition">
                Create FAQ
            </button>
        </div>
    </form>
</div>

<?php require __DIR__ . '/../_layout_end.php'; ?>