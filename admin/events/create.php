<?php
require_once __DIR__ . '/../_bootstrap.php';
admin_require_login();
require_once __DIR__ . '/_helpers.php';

$errors = [];
$old = [
    'title'       => '',
    'slug'        => '',
    'excerpt'     => '',
    'description' => '',
    'start_date'  => '',
    'end_date'    => '',
    'location'    => '',
    'is_featured' => 0,
    'status'      => 'draft',
    'image_url'   => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $old = [
        'title'       => trim($_POST['title'] ?? ''),
        'slug'        => trim($_POST['slug'] ?? ''),
        'excerpt'     => trim($_POST['excerpt'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'start_date'  => trim($_POST['start_date'] ?? ''),
        'end_date'    => trim($_POST['end_date'] ?? ''),
        'location'    => trim($_POST['location'] ?? ''),
        'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
        'status'      => $_POST['status'] ?? 'draft',
        'image_url'   => '',
    ];

    $errors = validate_event_input($old);

    // Handle image
    $newImage = null;
    try {
        $newImage = handle_event_image_upload($_FILES['image'] ?? null, null);
        $old['image_url'] = $newImage ?? '';
    } catch (Exception $ex) {
        $errors['image'] = $ex->getMessage();
    }

    // Slug
    $slug = $old['slug'] !== '' ? $old['slug'] : generate_slug($conn, $old['title']);
    if ($old['slug'] !== '' && !preg_match('/^[a-z0-9-]+$/', $old['slug'])) {
        $errors['slug'] = 'Slug can only contain lowercase letters, numbers, and hyphens.';
    }
    if (empty($errors['slug'])) {
        $slug = generate_slug($conn, $slug);
        $old['slug'] = $slug;
    }

    if (empty($errors)) {
        $start = date('Y-m-d H:i:s', strtotime($old['start_date']));
        $end   = $old['end_date'] ? date('Y-m-d H:i:s', strtotime($old['end_date'])) : null;
        $adminId = (int)$_SESSION['admin_id'];

        $stmt = $conn->prepare("
            INSERT INTO events
                (title, slug, excerpt, description, start_date, end_date,
                 location, image_url, is_featured, status, created_by)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param(
            'ssssssssisi',
            $old['title'], $slug, $old['excerpt'], $old['description'],
            $start, $end, $old['location'], $newImage,
            $old['is_featured'], $old['status'], $adminId
        );

        if ($stmt->execute()) {
            $stmt->close();
            redirect(
                ADMIN_URL . '/events/index.php',
                'Event "' . $old['title'] . '" created successfully.',
                'success'
            );
        } else {
            $errors['general'] = 'Database error: ' . $stmt->error;
            $stmt->close();
        }
    }
}

$pageTitle = 'New Event';
$activeNav = 'events';
require __DIR__ . '/../_layout.php';
?>

<div class="max-w-4xl">

    <div class="mb-6">
        <a href="<?= ADMIN_URL ?>/events/index.php"
           class="text-sm text-gray-500 hover:text-gray-900 transition">
            ← Back to Events
        </a>
    </div>

    <?php if (!empty($errors['general'])): ?>
        <div class="mb-6 px-4 py-3 rounded-lg bg-red-50 text-red-800 border border-red-200 text-sm">
            <?= e($errors['general']) ?>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data"
          class="bg-white rounded-xl border border-gray-100 shadow-sm p-8 space-y-6">
        <?= csrf_field() ?>

        <!-- Title -->
        <div>
            <label for="title" class="block text-sm font-medium text-gray-700 mb-1.5">
                Title <span class="text-red-500">*</span>
            </label>
            <input type="text" id="title" name="title" required
                   value="<?= e($old['title']) ?>"
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-900
                          focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none
                          <?= isset($errors['title']) ? 'border-red-400' : '' ?>">
            <?php if (isset($errors['title'])): ?>
                <p class="mt-1 text-xs text-red-600"><?= e($errors['title']) ?></p>
            <?php endif; ?>
        </div>

        <!-- Slug -->
        <div>
            <label for="slug" class="block text-sm font-medium text-gray-700 mb-1.5">
                URL slug
                <span class="text-gray-400 font-normal">— leave blank to auto-generate</span>
            </label>
            <input type="text" id="slug" name="slug"
                   value="<?= e($old['slug']) ?>"
                   placeholder="auto-generated-from-title"
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-900
                          focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none
                          <?= isset($errors['slug']) ? 'border-red-400' : '' ?>">
            <?php if (isset($errors['slug'])): ?>
                <p class="mt-1 text-xs text-red-600"><?= e($errors['slug']) ?></p>
            <?php endif; ?>
        </div>

        <!-- Dates row -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="start_date" class="block text-sm font-medium text-gray-700 mb-1.5">
                    Start date &amp; time <span class="text-red-500">*</span>
                </label>
                <input type="datetime-local" id="start_date" name="start_date" required
                       value="<?= e($old['start_date'] ? date('Y-m-d\TH:i', strtotime($old['start_date'])) : '') ?>"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-900
                              focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none
                              <?= isset($errors['start_date']) ? 'border-red-400' : '' ?>">
                <?php if (isset($errors['start_date'])): ?>
                    <p class="mt-1 text-xs text-red-600"><?= e($errors['start_date']) ?></p>
                <?php endif; ?>
            </div>
            <div>
                <label for="end_date" class="block text-sm font-medium text-gray-700 mb-1.5">
                    End date &amp; time <span class="text-gray-400 font-normal">— optional</span>
                </label>
                <input type="datetime-local" id="end_date" name="end_date"
                       value="<?= e($old['end_date'] ? date('Y-m-d\TH:i', strtotime($old['end_date'])) : '') ?>"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-900
                              focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none
                              <?= isset($errors['end_date']) ? 'border-red-400' : '' ?>">
                <?php if (isset($errors['end_date'])): ?>
                    <p class="mt-1 text-xs text-red-600"><?= e($errors['end_date']) ?></p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Location -->
        <div>
            <label for="location" class="block text-sm font-medium text-gray-700 mb-1.5">Location</label>
            <input type="text" id="location" name="location"
                   value="<?= e($old['location']) ?>"
                   placeholder="e.g. Main Court, The Gables"
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-900
                          focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
        </div>

        <!-- Excerpt -->
        <div>
            <label for="excerpt" class="block text-sm font-medium text-gray-700 mb-1.5">
                Short excerpt
                <span class="text-gray-400 font-normal">— shown on cards (max 500 chars)</span>
            </label>
            <textarea id="excerpt" name="excerpt" rows="2"
                      class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-900
                             focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none
                             <?= isset($errors['excerpt']) ? 'border-red-400' : '' ?>"><?= e($old['excerpt']) ?></textarea>
            <?php if (isset($errors['excerpt'])): ?>
                <p class="mt-1 text-xs text-red-600"><?= e($errors['excerpt']) ?></p>
            <?php endif; ?>
        </div>

        <!-- Description -->
        <div>
            <label for="description" class="block text-sm font-medium text-gray-700 mb-1.5">
                Full description <span class="text-red-500">*</span>
            </label>
            <textarea id="description" name="description" rows="10" required
                      class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-900
                             focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none
                             <?= isset($errors['description']) ? 'border-red-400' : '' ?>"><?= e($old['description']) ?></textarea>
            <?php if (isset($errors['description'])): ?>
                <p class="mt-1 text-xs text-red-600"><?= e($errors['description']) ?></p>
            <?php endif; ?>
        </div>

        <!-- Image -->
        <div>
            <label for="image" class="block text-sm font-medium text-gray-700 mb-1.5">
                Featured image
                <span class="text-gray-400 font-normal">— optional, max 5MB</span>
            </label>
            <input type="file" id="image" name="image" accept="image/*"
                   class="block w-full text-sm text-gray-700 file:mr-4 file:py-2 file:px-4
                          file:rounded-lg file:border-0 file:bg-gray-100 hover:file:bg-gray-200
                          file:text-sm file:font-medium file:text-gray-900 cursor-pointer
                          <?= isset($errors['image']) ? 'border border-red-400 rounded-lg p-2' : '' ?>">
            <?php if (isset($errors['image'])): ?>
                <p class="mt-1 text-xs text-red-600"><?= e($errors['image']) ?></p>
            <?php endif; ?>
            <p class="mt-1 text-xs text-gray-500">JPG, PNG, GIF, or WebP.</p>
        </div>

        <!-- Status + Featured -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="status" class="block text-sm font-medium text-gray-700 mb-1.5">Status</label>
                <select id="status" name="status"
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-900 bg-white
                               focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                    <option value="draft"     <?= $old['status'] === 'draft' ? 'selected' : '' ?>>Draft — hidden from site</option>
                    <option value="published" <?= $old['status'] === 'published' ? 'selected' : '' ?>>Published — visible on site</option>
                    <option value="archived"  <?= $old['status'] === 'archived' ? 'selected' : '' ?>>Archived</option>
                </select>
            </div>
            <div class="flex items-center pt-6">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1"
                           <?= $old['is_featured'] ? 'checked' : '' ?>
                           class="w-4 h-4 text-green-600 border-gray-300 rounded focus:ring-green-500">
                    <span class="text-sm text-gray-700">Feature this event</span>
                </label>
            </div>
        </div>

        <!-- Actions -->
        <div class="pt-4 border-t border-gray-100 flex items-center justify-between">
            <a href="<?= ADMIN_URL ?>/events/index.php"
               class="text-sm text-gray-500 hover:text-gray-900 transition">
                Cancel
            </a>
            <button type="submit"
                    class="px-6 py-2.5 bg-gradient-to-r from-green-700 to-emerald-600 hover:from-green-800
                           hover:to-emerald-700 text-white font-semibold rounded-lg text-sm
                           shadow-sm hover:shadow-md transition">
                Create Event
            </button>
        </div>
    </form>
</div>

<?php require __DIR__ . '/../_layout_end.php'; ?>