<?php
require_once __DIR__ . '/../_bootstrap.php';
admin_require_login();
require_once __DIR__ . '/_helpers.php';

// ---------- Handle save ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'save') {
    csrf_verify();

    $conn->begin_transaction();
    try {
        $keys = $_POST['settings'] ?? [];
        foreach ($keys as $key => $value) {
            save_setting($conn, $key, trim((string)$value));
        }
        $conn->commit();
        redirect(ADMIN_URL . '/settings/index.php', 'Settings saved successfully.', 'success');
    } catch (Exception $ex) {
        $conn->rollback();
        redirect(ADMIN_URL . '/settings/index.php', 'Failed to save: ' . $ex->getMessage(), 'error');
    }
}

// ---------- Load settings ----------
$groups = load_settings_grouped($conn);

$pageTitle = 'Site Settings';
$activeNav = 'settings';
require __DIR__ . '/../_layout.php';
?>

<form method="POST">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="save">

    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <p class="text-sm text-gray-500">
                These values are used across the entire site — header, footer, contact page, and about page.
            </p>
        </div>
        <button type="submit"
                class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-green-700 to-emerald-600
                       hover:from-green-800 hover:to-emerald-700 text-white font-semibold rounded-lg text-sm
                       shadow-sm hover:shadow-md transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
            Save All Settings
        </button>
    </div>

    <div class="space-y-6">

        <?php foreach ($groups as $groupKey => $items): ?>
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">

                <!-- Group header -->
                <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-green-50 text-green-700 flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="<?= e(setting_group_icon($groupKey)) ?>"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-base font-semibold text-gray-900"><?= e(setting_group_label($groupKey)) ?></h2>
                        <p class="text-xs text-gray-500">
                            <?= count($items) ?> field<?= count($items) === 1 ? '' : 's' ?>
                        </p>
                    </div>
                </div>

                <!-- Fields -->
                <div class="p-6 space-y-5">
                    <?php foreach ($items as $item): ?>
                        <?php
                        $key = $item['setting_key'];
                        $value = $item['setting_value'];
                        $label = $item['label'] ?: $key;
                        $type = $item['field_type'] ?: 'text';
                        $fieldName = 'settings[' . $key . ']';
                        $inputId = 'field_' . preg_replace('/[^a-z0-9_]/i', '_', $key);
                        ?>

                        <div>
                            <label for="<?= e($inputId) ?>" class="block text-sm font-medium text-gray-700 mb-1.5">
                                <?= e($label) ?>
                                <span class="text-gray-400 font-normal text-xs ml-2">(<?= e($key) ?>)</span>
                            </label>

                            <?php if ($type === 'textarea'): ?>
                                <textarea id="<?= e($inputId) ?>" name="<?= e($fieldName) ?>" rows="3"
                                          class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-900
                                                 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none"><?= e($value) ?></textarea>

                            <?php elseif ($type === 'email'): ?>
                                <input type="email" id="<?= e($inputId) ?>" name="<?= e($fieldName) ?>"
                                       value="<?= e($value) ?>"
                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-900
                                              focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">

                            <?php elseif ($type === 'url'): ?>
                                <input type="url" id="<?= e($inputId) ?>" name="<?= e($fieldName) ?>"
                                       value="<?= e($value) ?>" placeholder="https://"
                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-900
                                              focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">

                            <?php elseif ($type === 'tel'): ?>
                                <input type="tel" id="<?= e($inputId) ?>" name="<?= e($fieldName) ?>"
                                       value="<?= e($value) ?>" placeholder="+268 XXXX XXXX"
                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-900
                                              focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">

                            <?php elseif ($type === 'number'): ?>
                                <input type="number" id="<?= e($inputId) ?>" name="<?= e($fieldName) ?>"
                                       value="<?= e($value) ?>"
                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-900
                                              focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">

                            <?php elseif ($type === 'time'): ?>
                                <input type="time" id="<?= e($inputId) ?>" name="<?= e($fieldName) ?>"
                                       value="<?= e($value) ?>"
                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-900
                                              focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">

                            <?php else: ?>
                                <input type="text" id="<?= e($inputId) ?>" name="<?= e($fieldName) ?>"
                                       value="<?= e($value) ?>"
                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-900
                                              focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>

    </div>

    <!-- Sticky save bar -->
    <div class="sticky bottom-4 mt-6">
        <div class="bg-gray-900 text-white rounded-xl shadow-lg px-6 py-4 flex items-center justify-between">
            <p class="text-sm text-gray-300">
                Changes take effect on the public site immediately.
            </p>
            <button type="submit"
                    class="inline-flex items-center gap-2 px-5 py-2.5 bg-white text-gray-900
                           hover:bg-gray-100 font-semibold rounded-lg text-sm
                           transition shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
                Save All Settings
            </button>
        </div>
    </div>

</form>

<?php require __DIR__ . '/../_layout_end.php'; ?>