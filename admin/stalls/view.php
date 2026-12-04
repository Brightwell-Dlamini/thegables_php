<?php
require_once __DIR__ . '/../_bootstrap.php';
admin_require_login();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    redirect(ADMIN_URL . '/stalls/index.php', 'Invalid application ID.', 'error');
}

$stmt = $conn->prepare("SELECT * FROM stall_applications WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$app = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$app) {
    redirect(ADMIN_URL . '/stalls/index.php', 'Application not found.', 'error');
}

$pageTitle = 'Application — ' . $app['business_name'];
$activeNav = 'stalls';
require __DIR__ . '/../_layout.php';

// Helper
function row($label, $value, $isLong = false) {
    echo '<div class="' . ($isLong ? 'sm:col-span-2' : '') . '">';
    echo '<dt class="text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1">' . e($label) . '</dt>';
    echo '<dd class="text-sm text-gray-900 dark:text-gray-100 whitespace-pre-line">' . ($value === '' || $value === null ? '<span class="text-gray-400">—</span>' : e($value)) . '</dd>';
    echo '</div>';
}
?>

<div class="max-w-5xl">

    <div class="mb-6 flex items-center justify-between">
        <a href="<?= ADMIN_URL ?>/stalls/index.php" class="text-sm text-gray-500 hover:text-gray-900 transition">
            ← Back to Applications
        </a>
        <p class="text-xs text-gray-400">Application #<?= (int)$app['id'] ?></p>
    </div>

    <!-- Header -->
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 mb-6">
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 mb-1"><?= e($app['business_name']) ?></h1>
                <?php if (!empty($app['trading_name'])): ?>
                    <p class="text-sm text-gray-500">Trading as "<?= e($app['trading_name']) ?>"</p>
                <?php endif; ?>
                <p class="text-sm text-gray-600 mt-2">
                    Submitted <?= e(date('F j, Y \a\t g:i A', strtotime($app['created_at']))) ?>
                    <?php if (!empty($app['submitted_ip'])): ?>
                        &middot; from IP <?= e($app['submitted_ip']) ?>
                    <?php endif; ?>
                </p>
            </div>
            <div>
                <?php
                $statusStyles = [
                    'pending'  => 'bg-amber-100 text-amber-800 border-amber-200',
                    'approved' => 'bg-green-100 text-green-800 border-green-200',
                    'rejected' => 'bg-red-100 text-red-800 border-red-200',
                    'archived' => 'bg-gray-100 text-gray-700 border-gray-200',
                ];
                $cls = $statusStyles[$app['status']] ?? $statusStyles['pending'];
                ?>
                <span class="inline-flex px-3 py-1 rounded-full text-sm font-semibold border <?= $cls ?>">
                    <?= ucfirst($app['status']) ?>
                </span>
            </div>
        </div>
    </div>

    <!-- Applicant Details -->
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 mb-6">
        <h2 class="text-sm font-bold uppercase tracking-wider text-green-700 dark:text-green-400 mb-4">Applicant Details</h2>
        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <?php row('Contact Person', $app['contact_person']); ?>
            <?php row('ID / Passport Number', $app['id_number']); ?>
            <?php row('Mobile Number', $app['mobile_number']); ?>
            <?php row('Alternative Number', $app['alt_number']); ?>
            <?php row('Email', $app['email']); ?>
        </dl>
    </div>

    <!-- Business Information -->
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 mb-6">
        <h2 class="text-sm font-bold uppercase tracking-wider text-green-700 dark:text-green-400 mb-4">Business Information</h2>
        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1">Type of Business / Products Sold</dt>
                <dd class="text-sm text-gray-900 whitespace-pre-line"><?= e($app['business_type']) ?></dd>
            </div>
            <?php row('Traded at The Gables before', $app['traded_before'] ? 'Yes' : 'No'); ?>
            <?php row('If yes, when', $app['traded_before_when']); ?>
        </dl>
    </div>

    <!-- Stall Requirements -->
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 mb-6">
        <h2 class="text-sm font-bold uppercase tracking-wider text-green-700 dark:text-green-400 mb-4">Stall Requirements</h2>
        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
            <?php row('Trading From', date('F j, Y', strtotime($app['date_from']))); ?>
            <?php row('Trading To', date('F j, Y', strtotime($app['date_to']))); ?>
            <?php row('Trading Hours', $app['trading_hours']); ?>
        </dl>

        <div class="border-t border-gray-100 pt-4">
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-500 mb-2">Requested Items</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-sm">
                <?php
                $reqItems = [
                    'req_standard' => 'Standard Stall Space',
                    'req_electricity' => 'Electricity Required',
                    'req_table' => 'Table Required',
                    'req_chair' => 'Chair Required',
                    'req_gazebo' => 'Gazebo Required',
                ];
                foreach ($reqItems as $key => $label):
                ?>
                    <div class="flex items-center gap-2 <?= $app[$key] ? 'text-gray-900 font-medium' : 'text-gray-400' ?>">
                        <span class="w-4 h-4 inline-flex items-center justify-center <?= $app[$key] ? 'text-green-600' : 'text-gray-300' ?>">
                            <?php if ($app[$key]): ?>
                                <svg fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            <?php else: ?>
                                <span class="block w-3 h-0.5 bg-gray-300"></span>
                            <?php endif; ?>
                        </span>
                        <?= e($label) ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if (!empty($app['req_other'])): ?>
                <div class="mt-3">
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1">Other Requirements</p>
                    <p class="text-sm text-gray-900 whitespace-pre-line"><?= e($app['req_other']) ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Products -->
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 mb-6">
        <h2 class="text-sm font-bold uppercase tracking-wider text-green-700 dark:text-green-400 mb-4">Products / Services</h2>
        <p class="text-sm text-gray-900 whitespace-pre-line"><?= e($app['products']) ?></p>
    </div>

    <!-- Social Media -->
    <?php if ($app['facebook'] || $app['instagram'] || $app['tiktok'] || $app['website']): ?>
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 mb-6">
            <h2 class="text-sm font-bold uppercase tracking-wider text-green-700 dark:text-green-400 mb-4">Social Media</h2>
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <?php if ($app['facebook']): ?><div><dt class="text-xs text-gray-500 mb-1">Facebook</dt><dd class="text-sm text-gray-900"><?= e($app['facebook']) ?></dd></div><?php endif; ?>
                <?php if ($app['instagram']): ?><div><dt class="text-xs text-gray-500 mb-1">Instagram</dt><dd class="text-sm text-gray-900"><?= e($app['instagram']) ?></dd></div><?php endif; ?>
                <?php if ($app['tiktok']): ?><div><dt class="text-xs text-gray-500 mb-1">TikTok</dt><dd class="text-sm text-gray-900"><?= e($app['tiktok']) ?></dd></div><?php endif; ?>
                <?php if ($app['website']): ?><div><dt class="text-xs text-gray-500 mb-1">Website</dt><dd class="text-sm text-gray-900"><?= e($app['website']) ?></dd></div><?php endif; ?>
            </dl>
        </div>
    <?php endif; ?>

    <!-- Emergency Contact -->
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 mb-6">
        <h2 class="text-sm font-bold uppercase tracking-wider text-green-700 dark:text-green-400 mb-4">Emergency Contact</h2>
        <dl class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <?php row('Name', $app['emergency_name']); ?>
            <?php row('Relationship', $app['emergency_relationship']); ?>
            <?php row('Number', $app['emergency_number']); ?>
        </dl>
    </div>

    <!-- Office Use Only -->
    <div class="bg-gradient-to-br from-green-50 to-emerald-50 border border-green-200 rounded-xl p-6 mb-6">
        <h2 class="text-sm font-bold uppercase tracking-wider text-green-800 mb-4 flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
            </svg>
            Office Use Only
        </h2>

        <form method="POST" action="<?= ADMIN_URL ?>/stalls/index.php">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" value="<?= (int)$app['id'] ?>">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1">Status</label>
                    <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white focus:ring-2 focus:ring-green-500 focus:border-green-500">
                        <option value="pending"  <?= $app['status']==='pending'?'selected':'' ?>>Pending</option>
                        <option value="approved" <?= $app['status']==='approved'?'selected':'' ?>>Approved</option>
                        <option value="rejected" <?= $app['status']==='rejected'?'selected':'' ?>>Rejected</option>
                        <option value="archived" <?= $app['status']==='archived'?'selected':'' ?>>Archived</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1">Application Received By</label>
                    <input type="text" name="received_by" value="<?= e($app['received_by']) ?>" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1">Date Received</label>
                    <input type="date" name="date_received" value="<?= e($app['date_received']) ?>" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1">Stall Number</label>
                    <input type="text" name="stall_number" value="<?= e($app['stall_number']) ?>" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="approved" value="1" <?= $app['approved']?'checked':'' ?> class="w-4 h-4 text-green-600 border-gray-300 rounded focus:ring-green-500">
                    <span class="text-sm text-gray-700">Approved</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="gazebo_allocated" value="1" <?= $app['gazebo_allocated']?'checked':'' ?> class="w-4 h-4 text-green-600 border-gray-300 rounded focus:ring-green-500">
                    <span class="text-sm text-gray-700">Gazebo Allocated</span>
                </label>
            </div>

            <div class="mb-4">
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1">Comments</label>
                <textarea name="admin_comments" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500"><?= e($app['admin_comments']) ?></textarea>
            </div>

            <div class="mb-4">
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1">Management Signature (typed name)</label>
                <input type="text" name="management_signature" value="<?= e($app['management_signature']) ?>" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500" placeholder="Type full name as signature">
            </div>

            <div class="flex justify-end">
                <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-green-700 to-emerald-600 hover:from-green-800 hover:to-emerald-700 text-white font-semibold rounded-lg text-sm shadow-sm hover:shadow-md transition">
                    Save Changes
                </button>
            </div>
        </form>
    </div>

</div>

<?php require __DIR__ . '/../_layout_end.php'; ?>