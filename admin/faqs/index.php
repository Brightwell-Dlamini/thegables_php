<?php
require_once __DIR__ . '/../_bootstrap.php';
admin_require_login();
require_once __DIR__ . '/_helpers.php';

// ---------- Handle delete ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    csrf_verify();
    $id = (int)($_POST['id'] ?? 0);

    $stmt = $conn->prepare("SELECT header FROM faqs WHERE id = ? LIMIT 1");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($row) {
        $stmt = $conn->prepare("DELETE FROM faqs WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $stmt->close();
        redirect(ADMIN_URL . '/faqs/index.php', 'FAQ deleted.', 'success');
    } else {
        redirect(ADMIN_URL . '/faqs/index.php', 'FAQ not found.', 'error');
    }
}

// ---------- Handle AJAX reorder ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'reorder') {
    csrf_verify();
    $order = json_decode($_POST['order'] ?? '[]', true);

    if (!is_array($order)) {
        http_response_code(400);
        echo json_encode(['ok' => false]);
        exit;
    }

    $conn->begin_transaction();
    try {
        $stmt = $conn->prepare("UPDATE faqs SET sort_order = ? WHERE id = ?");
        foreach ($order as $index => $faqId) {
            $faqId = (int)$faqId;
            $position = $index + 1;
            $stmt->bind_param('ii', $position, $faqId);
            $stmt->execute();
        }
        $stmt->close();
        $conn->commit();
        echo json_encode(['ok' => true]);
    } catch (Exception $e) {
        $conn->rollback();
        http_response_code(500);
        echo json_encode(['ok' => false]);
    }
    exit;
}

// ---------- Fetch all FAQs ----------
$faqs = [];
$result = $conn->query("
    SELECT id, header, content, sort_order
    FROM faqs
    ORDER BY sort_order ASC, id ASC
");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $faqs[] = $row;
    }
}

$pageTitle = 'FAQs';
$activeNav = 'faqs';
require __DIR__ . '/../_layout.php';
?>

<!-- Header -->
<div class="mb-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
    <div>
        <p class="text-sm text-gray-500">
            <?= count($faqs) ?> FAQ<?= count($faqs) === 1 ? '' : 's' ?>
            &middot; drag rows to reorder
        </p>
    </div>
    <a href="<?= ADMIN_URL ?>/faqs/create.php"
       class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-gradient-to-r from-green-700 to-emerald-600
              hover:from-green-800 hover:to-emerald-700 text-white rounded-lg text-sm font-semibold
              shadow-sm hover:shadow-md transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
        </svg>
        New FAQ
    </a>
</div>

<!-- FAQ list -->
<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
    <?php if (empty($faqs)): ?>
        <div class="p-12 text-center">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-100 mb-4">
                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-1">No FAQs yet</h3>
            <p class="text-sm text-gray-500 mb-6">Add your first FAQ to get started.</p>
            <a href="<?= ADMIN_URL ?>/faqs/create.php"
               class="inline-flex items-center gap-2 px-5 py-2.5 bg-green-700 hover:bg-green-800
                      text-white rounded-lg text-sm font-semibold transition">
                + Add FAQ
            </a>
        </div>
    <?php else: ?>
        <ul id="faq-list" class="divide-y divide-gray-100">
            <?php foreach ($faqs as $index => $faq): ?>
                <li data-id="<?= (int)$faq['id'] ?>"
                    class="faq-row flex items-start gap-4 px-6 py-4 hover:bg-gray-50 transition cursor-move">

                    <!-- Drag handle -->
                    <div class="flex items-center flex-shrink-0 pt-1 text-gray-300 hover:text-gray-500">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 8h16M4 16h16"/>
                        </svg>
                    </div>

                    <!-- Number -->
                    <div class="flex items-center flex-shrink-0 pt-1">
                        <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-green-50 text-green-700 font-semibold text-xs">
                            <?= $index + 1 ?>
                        </span>
                    </div>

                    <!-- Content -->
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900 mb-1">
                            <?= e($faq['header']) ?>
                        </p>
                        <p class="text-xs text-gray-500 line-clamp-2">
                            <?= e($faq['content']) ?>
                        </p>
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center gap-2 flex-shrink-0">
                        <a href="<?= ADMIN_URL ?>/faqs/edit.php?id=<?= (int)$faq['id'] ?>"
                           class="px-3 py-1.5 text-xs text-blue-600 hover:text-blue-800 hover:bg-blue-50 rounded font-medium transition">
                            Edit
                        </a>
                        <button type="button"
                                onclick="confirmDelete(<?= (int)$faq['id'] ?>, <?= json_encode($faq['header']) ?>)"
                                class="px-3 py-1.5 text-xs text-red-600 hover:text-red-800 hover:bg-red-50 rounded font-medium transition">
                            Delete
                        </button>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>

        <div class="px-6 py-3 bg-gray-50 border-t border-gray-100 text-xs text-gray-500 flex items-center gap-2">
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            Drag the ☰ handle to reorder. Changes save automatically.
        </div>
    <?php endif; ?>
</div>

<!-- Hidden delete form -->
<form id="delete-form" method="POST" class="hidden">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="delete">
    <input type="hidden" name="id" id="delete-id">
</form>

<!-- Hidden reorder form -->
<form id="reorder-form" method="POST" class="hidden">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="reorder">
    <input type="hidden" name="order" id="reorder-data">
</form>

<script>
function confirmDelete(id, header) {
    if (!confirm('Delete this FAQ?\n\n"' + header + '"\n\nThis cannot be undone.')) return;
    document.getElementById('delete-id').value = id;
    document.getElementById('delete-form').submit();
}

/* ---------- Simple HTML5 drag-to-reorder ---------- */
(function () {
    const list = document.getElementById('faq-list');
    if (!list) return;

    let draggedItem = null;

    list.querySelectorAll('.faq-row').forEach(row => {
        row.setAttribute('draggable', 'true');

        row.addEventListener('dragstart', function (e) {
            draggedItem = this;
            this.style.opacity = '0.4';
            e.dataTransfer.effectAllowed = 'move';
        });

        row.addEventListener('dragend', function () {
            this.style.opacity = '';
            draggedItem = null;
        });

        row.addEventListener('dragover', function (e) {
            e.preventDefault();
            e.dataTransfer.dropEffect = 'move';
            if (this === draggedItem) return;

            const rect = this.getBoundingClientRect();
            const midpoint = rect.top + rect.height / 2;

            if (e.clientY < midpoint) {
                list.insertBefore(draggedItem, this);
            } else {
                list.insertBefore(draggedItem, this.nextSibling);
            }
        });

        row.addEventListener('drop', function (e) {
            e.preventDefault();
            saveOrder();
        });
    });

    function saveOrder() {
        const order = Array.from(list.querySelectorAll('.faq-row')).map(row => row.dataset.id);
        document.getElementById('reorder-data').value = JSON.stringify(order);

        // Use fetch for smooth AJAX save
        const formData = new FormData(document.getElementById('reorder-form'));

        fetch('<?= ADMIN_URL ?>/faqs/index.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (!data.ok) {
                console.error('Reorder failed');
                alert('Could not save new order. Please refresh and try again.');
            } else {
                // Update the visible numbering
                list.querySelectorAll('.faq-row').forEach((row, i) => {
                    const badge = row.querySelector('.bg-green-50 span, span.bg-green-50');
                    if (badge) badge.textContent = i + 1;
                });
            }
        })
        .catch(err => {
            console.error(err);
            alert('Could not save new order. Please refresh and try again.');
        });
    }
})();
</script>

<?php require __DIR__ . '/../_layout_end.php'; ?>