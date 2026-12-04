<?php
require_once __DIR__ . '/../_bootstrap.php';
admin_require_login();
require_once __DIR__ . '/_helpers.php';

$errors = [];
$old = [
    'title'       => '',
    'slug'        => '',
    'excerpt'     => '',
    'content'     => '',
    'category'    => 'Announcement',
    'status'      => 'draft',
    'is_featured' => 0,
    'thumbnail'   => '',
    'published_at'=> '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $old = [
        'title'       => trim($_POST['title'] ?? ''),
        'slug'        => trim($_POST['slug'] ?? ''),
        'excerpt'     => trim($_POST['excerpt'] ?? ''),
        'content'     => trim($_POST['content'] ?? ''),
        'category'    => trim($_POST['category'] ?? 'Announcement'),
        'status'      => $_POST['status'] ?? 'draft',
        'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
        'thumbnail'   => '',
        'published_at'=> trim($_POST['published_at'] ?? ''),
    ];

    $errors = validate_news_input($old);

    // Thumbnail
    try {
        $newThumb = handle_news_thumbnail_upload($_FILES['thumbnail'] ?? null, null);
        $old['thumbnail'] = $newThumb ?? '';
    } catch (Exception $ex) {
        $errors['thumbnail'] = $ex->getMessage();
    }

    // Slug
    $slug = $old['slug'] !== '' ? $old['slug'] : generate_news_slug($conn, $old['title']);
    if ($old['slug'] !== '' && !preg_match('/^[a-z0-9-]+$/', $old['slug'])) {
        $errors['slug'] = 'Slug can only contain lowercase letters, numbers, and hyphens.';
    }
    if (empty($errors['slug'])) {
        $slug = generate_news_slug($conn, $slug);
        $old['slug'] = $slug;
    }

    if (empty($errors)) {
        // Auto-set published_at if status=published and field is empty
        $publishedAt = $old['published_at'] !== '' ? date('Y-m-d H:i:s', strtotime($old['published_at'])) : null;
        if ($old['status'] === 'published' && empty($publishedAt)) {
            $publishedAt = date('Y-m-d H:i:s');
        }

        $adminId = (int)$_SESSION['admin_id'];

        $stmt = $conn->prepare("
            INSERT INTO news
                (title, slug, excerpt, content, thumbnail, category, status, is_featured, published_at, created_by)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param(
            'sssssssisi',
            $old['title'], $slug, $old['excerpt'], $old['content'],
            $old['thumbnail'], $old['category'], $old['status'],
            $old['is_featured'], $publishedAt, $adminId
        );

        if ($stmt->execute()) {
            $stmt->close();
            redirect(ADMIN_URL . '/news/index.php', 'Article "' . $old['title'] . '" created.', 'success');
        } else {
            $errors['general'] = 'Database error: ' . $stmt->error;
            $stmt->close();
        }
    }
}

$pageTitle = 'New Article';
$activeNav = 'news';
require __DIR__ . '/../_layout.php';
?>

<div class="max-w-4xl">
    <div class="mb-6">
        <a href="<?= ADMIN_URL ?>/news/index.php" class="text-sm text-gray-500 hover:text-gray-900 transition">
            ← Back to News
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

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="slug" class="block text-sm font-medium text-gray-700 mb-1.5">
                    URL slug <span class="text-gray-400 font-normal">— auto-generated if blank</span>
                </label>
                <input type="text" id="slug" name="slug" value="<?= e($old['slug']) ?>"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-900
                              focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
            </div>
            <div>
                <label for="category" class="block text-sm font-medium text-gray-700 mb-1.5">Category</label>
                <select id="category" name="category"
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-900 bg-white
                               focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                    <?php foreach (['Announcement', 'Press Release', 'Update', 'Promotion', 'Community'] as $cat): ?>
                        <option value="<?= e($cat) ?>" <?= $old['category'] === $cat ? 'selected' : '' ?>><?= e($cat) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div>
            <label for="excerpt" class="block text-sm font-medium text-gray-700 mb-1.5">
                Short excerpt <span class="text-gray-400 font-normal">— shown on cards (max 500)</span>
            </label>
            <textarea id="excerpt" name="excerpt" rows="2"
                      class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-900
                             focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none
                             <?= isset($errors['excerpt']) ? 'border-red-400' : '' ?>"><?= e($old['excerpt']) ?></textarea>
            <?php if (isset($errors['excerpt'])): ?>
                <p class="mt-1 text-xs text-red-600"><?= e($errors['excerpt']) ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label for="content" class="block text-sm font-medium text-gray-700 mb-1.5">
                Content <span class="text-red-500">*</span>
            </label>
            <textarea id="content" name="content" rows="12" required
                      class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-900
                             focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none
                             <?= isset($errors['content']) ? 'border-red-400' : '' ?>"><?= e($old['content']) ?></textarea>
            <?php if (isset($errors['content'])): ?>
                <p class="mt-1 text-xs text-red-600"><?= e($errors['content']) ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label for="thumbnail" class="block text-sm font-medium text-gray-700 mb-1.5">
                Thumbnail <span class="text-gray-400 font-normal">— optional, max 5MB</span>
            </label>
            <input type="file" id="thumbnail" name="thumbnail" accept="image/*"
                   class="block w-full text-sm text-gray-700 file:mr-4 file:py-2 file:px-4
                          file:rounded-lg file:border-0 file:bg-gray-100 hover:file:bg-gray-200
                          file:text-sm file:font-medium file:text-gray-900 cursor-pointer">
            <?php if (isset($errors['thumbnail'])): ?>
                <p class="mt-1 text-xs text-red-600"><?= e($errors['thumbnail']) ?></p>
            <?php endif; ?>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label for="status" class="block text-sm font-medium text-gray-700 mb-1.5">Status</label>
                <select id="status" name="status"
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-900 bg-white
                               focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                    <option value="draft"     <?= $old['status'] === 'draft' ? 'selected' : '' ?>>Draft</option>
                    <option value="published" <?= $old['status'] === 'published' ? 'selected' : '' ?>>Published</option>
                    <option value="archived"  <?= $old['status'] === 'archived' ? 'selected' : '' ?>>Archived</option>
                </select>
            </div>
            <div>
                <label for="published_at" class="block text-sm font-medium text-gray-700 mb-1.5">
                    Publish date <span class="text-gray-400 font-normal">— auto if blank</span>
                </label>
                <input type="datetime-local" id="published_at" name="published_at"
                       value="<?= e($old['published_at'] ? date('Y-m-d\TH:i', strtotime($old['published_at'])) : '') ?>"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-900
                              focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
            </div>
            <div class="flex items-center pt-6">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1"
                           <?= $old['is_featured'] ? 'checked' : '' ?>
                           class="w-4 h-4 text-green-600 border-gray-300 rounded focus:ring-green-500">
                    <span class="text-sm text-gray-700">Feature on homepage</span>
                </label>
            </div>
        </div>

        <div class="pt-4 border-t border-gray-100 flex items-center justify-between">
            <a href="<?= ADMIN_URL ?>/news/index.php" class="text-sm text-gray-500 hover:text-gray-900 transition">
                Cancel
            </a>
            <button type="submit"
                    class="px-6 py-2.5 bg-gradient-to-r from-green-700 to-emerald-600 hover:from-green-800
                           hover:to-emerald-700 text-white font-semibold rounded-lg text-sm
                           shadow-sm hover:shadow-md transition">
                Create Article
            </button>
        </div>
    </form>
</div>

<?php require __DIR__ . '/../_layout_end.php'; ?>