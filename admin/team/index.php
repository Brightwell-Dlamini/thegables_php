<?php
require_once __DIR__ . '/../_bootstrap.php';
admin_require_login();
require_once __DIR__ . '/_helpers.php';

// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    csrf_verify();
    $id = (int)($_POST['id'] ?? 0);

    $stmt = $conn->prepare("SELECT photo, name FROM team_members WHERE id = ? LIMIT 1");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($row) {
        delete_team_photo($row['photo']);
        $stmt = $conn->prepare("DELETE FROM team_members WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $stmt->close();
        redirect(ADMIN_URL . '/team/index.php', 'Team member deleted.', 'success');
    } else {
        redirect(ADMIN_URL . '/team/index.php', 'Team member not found.', 'error');
    }
}

// Handle reorder (AJAX)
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
        $stmt = $conn->prepare("UPDATE team_members SET sort_order = ? WHERE id = ?");
        foreach ($order as $index => $memberId) {
            $memberId = (int)$memberId;
            $position = $index + 1;
            $stmt->bind_param('ii', $position, $memberId);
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

// Fetch all members
$members = [];
$result = $conn->query("
    SELECT id, name, role, email, phone, photo, sort_order, is_active
    FROM team_members
    ORDER BY sort_order ASC, id ASC
");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $members[] = $row;
    }
}

$pageTitle = 'Team Members';
$activeNav = 'team';
require __DIR__ . '/../_layout.php';
?>

<div class="mb-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
    <div>
        <p class="text-sm text-gray-500">
            <?= count($members) ?> member<?= count($members) === 1 ? '' : 's' ?> &middot; drag rows to reorder
        </p>
    </div>
    <a href="<?= ADMIN_URL ?>/team/create.php"
       class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-gradient-to-r from-green-700 to-emerald-600
              hover:from-green-800 hover:to-emerald-700 text-white rounded-lg text-sm font-semibold
              shadow-sm hover:shadow-md transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
        </svg>
        Add Team Member
    </a>
</div>

<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
    <?php if (empty($members)): ?>
        <div class="p-12 text-center">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-100 mb-4">
                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-1">No team members yet</h3>
            <p class="text-sm text-gray-500 mb-6">Add your first team member to display on the About page.</p>
            <a href="<?= ADMIN_URL ?>/team/create.php"
               class="inline-flex items-center gap-2 px-5 py-2.5 bg-green-700 hover:bg-green-800
                      text-white rounded-lg text-sm font-semibold transition">
                + Add Member
            </a>
        </div>
    <?php else: ?>
        <ul id="team-list" class="divide-y divide-gray-100">
            <?php foreach ($members as $index => $member): ?>
                <li data-id="<?= (int)$member['id'] ?>"
                    class="team-row flex items-center gap-4 px-6 py-4 hover:bg-gray-50 transition cursor-move
                           <?= $member['is_active'] ? '' : 'opacity-60' ?>">

                    <div class="flex items-center flex-shrink-0 text-gray-300 hover:text-gray-500">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 8h16M4 16h16"/>
                        </svg>
                    </div>

                    <div class="flex-shrink-0">
                        <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-green-50 text-green-700 font-semibold text-xs">
                            <?= $index + 1 ?>
                        </span>
                    </div>

                    <?php if (!empty($member['photo'])): ?>
                        <img src="/img/team/<?= e($member['photo']) ?>" alt=""
                             class="w-12 h-12 rounded-full object-cover bg-gray-100 flex-shrink-0">
                    <?php else: ?>
                        <div class="w-12 h-12 rounded-full bg-gray-100 flex items-center justify-center flex-shrink-0">
                            <span class="text-gray-400 font-semibold text-sm">
                                <?= e(strtoupper(substr($member['name'], 0, 1))) ?>
                            </span>
                        </div>
                    <?php endif; ?>

                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900 mb-0.5"><?= e($member['name']) ?></p>
                        <p class="text-xs text-gray-500"><?= e($member['role']) ?></p>
                        <?php if (!empty($member['email'])): ?>
                            <p class="text-xs text-gray-400 truncate mt-0.5"><?= e($member['email']) ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="flex-shrink-0">
                        <?php if ($member['is_active']): ?>
                            <span class="inline-flex px-2 py-0.5 rounded-full bg-green-100 text-green-800 text-xs font-medium">Active</span>
                        <?php else: ?>
                            <span class="inline-flex px-2 py-0.5 rounded-full bg-gray-100 text-gray-600 text-xs font-medium">Inactive</span>
                        <?php endif; ?>
                    </div>

                    <div class="flex items-center gap-2 flex-shrink-0">
                        <a href="<?= ADMIN_URL ?>/team/edit.php?id=<?= (int)$member['id'] ?>"
                           class="px-3 py-1.5 text-xs text-blue-600 hover:text-blue-800 hover:bg-blue-50 rounded font-medium transition">
                            Edit
                        </a>
                        <button type="button"
                                onclick="confirmDelete(<?= (int)$member['id'] ?>, <?= json_encode($member['name']) ?>)"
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

<form id="delete-form" method="POST" class="hidden">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="delete">
    <input type="hidden" name="id" id="delete-id">
</form>

<form id="reorder-form" method="POST" class="hidden">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="reorder">
    <input type="hidden" name="order" id="reorder-data">
</form>

<script>
function confirmDelete(id, name) {
    if (!confirm('Delete "' + name + '"?\n\nThis also removes their photo. This cannot be undone.')) return;
    document.getElementById('delete-id').value = id;
    document.getElementById('delete-form').submit();
}

(function () {
    const list = document.getElementById('team-list');
    if (!list) return;

    let draggedItem = null;

    list.querySelectorAll('.team-row').forEach(row => {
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
        const order = Array.from(list.querySelectorAll('.team-row')).map(row => row.dataset.id);
        document.getElementById('reorder-data').value = JSON.stringify(order);

        fetch('<?= ADMIN_URL ?>/team/index.php', {
            method: 'POST',
            body: new FormData(document.getElementById('reorder-form'))
        })
        .then(res => res.json())
        .then(data => {
            if (data.ok) {
                list.querySelectorAll('.team-row').forEach((row, i) => {
                    const badge = row.querySelector('span.bg-green-50');
                    if (badge) badge.textContent = i + 1;
                });
            }
        })
        .catch(() => alert('Could not save order. Please refresh.'));
    }
})();
</script>

<?php require __DIR__ . '/../_layout_end.php'; ?>