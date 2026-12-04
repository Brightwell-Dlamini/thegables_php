<?php
require_once __DIR__ . '/php/db.php';

if (!function_exists('e')) {
    function e($s) {
        return htmlspecialchars($s ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

$errors = [];
$success = false;
$old = [
    'business_name' => '', 'trading_name' => '', 'contact_person' => '',
    'id_number' => '', 'mobile_number' => '', 'alt_number' => '', 'email' => '',
    'business_type' => '', 'traded_before' => 0, 'traded_before_when' => '',
    'date_from' => '', 'date_to' => '', 'trading_hours' => '',
    'req_standard' => 0, 'req_electricity' => 0, 'req_table' => 0,
    'req_chair' => 0, 'req_gazebo' => 0, 'req_other' => '',
    'products' => '', 'facebook' => '', 'instagram' => '', 'tiktok' => '', 'website' => '',
    'emergency_name' => '', 'emergency_relationship' => '', 'emergency_number' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect
    $old = [
        'business_name'   => trim($_POST['business_name'] ?? ''),
        'trading_name'    => trim($_POST['trading_name'] ?? ''),
        'contact_person'  => trim($_POST['contact_person'] ?? ''),
        'id_number'       => trim($_POST['id_number'] ?? ''),
        'mobile_number'   => trim($_POST['mobile_number'] ?? ''),
        'alt_number'      => trim($_POST['alt_number'] ?? ''),
        'email'           => trim($_POST['email'] ?? ''),
        'business_type'   => trim($_POST['business_type'] ?? ''),
        'traded_before'   => isset($_POST['traded_before']) ? 1 : 0,
        'traded_before_when' => trim($_POST['traded_before_when'] ?? ''),
        'date_from'       => trim($_POST['date_from'] ?? ''),
        'date_to'         => trim($_POST['date_to'] ?? ''),
        'trading_hours'   => trim($_POST['trading_hours'] ?? ''),
        'req_standard'    => isset($_POST['req_standard']) ? 1 : 0,
        'req_electricity' => isset($_POST['req_electricity']) ? 1 : 0,
        'req_table'       => isset($_POST['req_table']) ? 1 : 0,
        'req_chair'       => isset($_POST['req_chair']) ? 1 : 0,
        'req_gazebo'      => isset($_POST['req_gazebo']) ? 1 : 0,
        'req_other'       => trim($_POST['req_other'] ?? ''),
        'products'        => trim($_POST['products'] ?? ''),
        'facebook'        => trim($_POST['facebook'] ?? ''),
        'instagram'       => trim($_POST['instagram'] ?? ''),
        'tiktok'          => trim($_POST['tiktok'] ?? ''),
        'website'         => trim($_POST['website'] ?? ''),
        'emergency_name'  => trim($_POST['emergency_name'] ?? ''),
        'emergency_relationship' => trim($_POST['emergency_relationship'] ?? ''),
        'emergency_number'=> trim($_POST['emergency_number'] ?? ''),
    ];

    // Validate
    $required = [
        'business_name' => 'Business name',
        'contact_person' => 'Contact person',
        'id_number' => 'ID/Passport number',
        'mobile_number' => 'Mobile number',
        'email' => 'Email address',
        'business_type' => 'Business type',
        'date_from' => 'Start date',
        'date_to' => 'End date',
        'products' => 'Products description',
        'emergency_name' => 'Emergency contact name',
        'emergency_relationship' => 'Emergency relationship',
        'emergency_number' => 'Emergency number',
    ];
    foreach ($required as $field => $label) {
        if (empty($old[$field])) {
            $errors[$field] = "$label is required.";
        }
    }

    if (!empty($old['email']) && !filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    if (!empty($old['date_from']) && !empty($old['date_to'])) {
        if (strtotime($old['date_to']) < strtotime($old['date_from'])) {
            $errors['date_to'] = 'End date cannot be before start date.';
        }
    }

    if (empty($_POST['terms_checkbox'])) {
        $errors['terms_checkbox'] = 'You must accept the terms and conditions.';
    }

    if (empty($_POST['signature_checkbox'])) {
        $errors['signature_checkbox'] = 'You must confirm your declaration by checking the box.';
    }

    // Save
    if (empty($errors)) {
        $stmt = $conn->prepare("
            INSERT INTO stall_applications
                (business_name, trading_name, contact_person, id_number, mobile_number,
                 alt_number, email, business_type, traded_before, traded_before_when,
                 date_from, date_to, trading_hours, req_standard, req_electricity,
                 req_table, req_chair, req_gazebo, req_other, products,
                 facebook, instagram, tiktok, website,
                 emergency_name, emergency_relationship, emergency_number,
                 terms_accepted, signature_checked, submitted_ip)
            VALUES (?,?,?,?,?, ?,?,?,?,?, ?,?,?,?,?, ?,?,?,?,?, ?,?,?,?, ?,?,?, ?,?,?)
        ");
        $ip = $_SERVER['REMOTE_ADDR'] ?? '';
        $terms_accepted = 1;
        $signature_checked = 1;
        $stmt->bind_param(
            'ssssssssissssiiiissssssssssiis',
            $old['business_name'], $old['trading_name'], $old['contact_person'],
            $old['id_number'], $old['mobile_number'], $old['alt_number'], $old['email'],
            $old['business_type'], $old['traded_before'], $old['traded_before_when'],
            $old['date_from'], $old['date_to'], $old['trading_hours'],
            $old['req_standard'], $old['req_electricity'], $old['req_table'],
            $old['req_chair'], $old['req_gazebo'], $old['req_other'], $old['products'],
            $old['facebook'], $old['instagram'], $old['tiktok'], $old['website'],
            $old['emergency_name'], $old['emergency_relationship'], $old['emergency_number'],
            $terms_accepted, $signature_checked, $ip
        );
        if ($stmt->execute()) {
            $success = true;
            // Reset form
            $old = array_map(fn($v) => is_int($v) ? 0 : '', $old);
            $old['date_from'] = $old['date_to'] = '';
        } else {
            $errors['general'] = 'Could not save application. Please try again.';
        }
        $stmt->close();
    }
}
?>
<?php include_once('./include/head.php'); ?>
<title>Stall Application — The Gables Shopping Center</title>
<meta name="description" content="Apply for a stall at The Gables Shopping Center. Complete the online registration form to trade at Ezulwini's premier shopping destination.">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<?php include_once('./include/nav.php'); ?>

<style>
    .banner {
        position: relative;
        height: 40vh;
        min-height: 320px;
        background-image: url('./img/thegables-entrance.jpg');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
    }
    .banner::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(0,0,0,0.2) 0%, rgba(0,0,0,0.6) 100%);
    }
    .banner__title {
        position: relative;
        z-index: 1;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        text-align: center;
        padding: 0 1.5rem;
    }
    .banner__title h1 {
        font-size: clamp(1.5rem, 4vw, 2.75rem);
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        margin: 0;
    }

    .stall-form {
        max-width: 56rem;
        margin: 0 auto;
        padding: 3rem 1.5rem 5rem;
    }

    .form-section {
        margin-bottom: 2.5rem;
        padding-bottom: 2rem;
        border-bottom: 1px solid #e5e7eb;
    }
    .dark .form-section { border-color: #374151; }

    .form-section:last-of-type {
        border-bottom: none;
    }

    .form-section__title {
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        color: #15803d;
        margin: 0 0 1.25rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .dark .form-section__title { color: #4ade80; }

    .form-section__title::before {
        content: '';
        display: block;
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .field-label {
        display: block;
        font-size: 0.8rem;
        font-weight: 500;
        color: #374151;
        margin-bottom: 0.35rem;
    }
    .dark .field-label { color: #d1d5db; }

    .field-input, .field-textarea, .field-select {
        width: 100%;
        padding: 0.65rem 0.9rem;
        font-size: 0.9rem;
        color: #111827;
        background: #ffffff;
        border: 1px solid #d1d5db;
        border-radius: 0.5rem;
        outline: none;
        transition: border-color 0.15s, box-shadow 0.15s;
    }
    .field-input:focus, .field-textarea:focus, .field-select:focus {
        border-color: #16a34a;
        box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.15);
    }
    .dark .field-input, .dark .field-textarea, .dark .field-select {
        background: #1f2937;
        border-color: #4b5563;
        color: #f3f4f6;
    }
    .dark .field-input:focus, .dark .field-textarea:focus {
        border-color: #22c55e;
        box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.2);
    }

    .field-textarea { resize: vertical; min-height: 90px; }

    .field-error {
        font-size: 0.75rem;
        color: #dc2626;
        margin-top: 0.25rem;
    }
    .dark .field-error { color: #f87171; }

    .field-help {
        font-size: 0.75rem;
        color: #6b7280;
        margin-top: 0.25rem;
    }
    .dark .field-help { color: #9ca3af; }

    .checkbox-row {
        display: flex;
        align-items: flex-start;
        gap: 0.65rem;
        padding: 0.65rem 0;
        cursor: pointer;
    }
    .checkbox-row input[type="checkbox"] {
        width: 1.15rem;
        height: 1.15rem;
        margin-top: 0.1rem;
        accent-color: #16a34a;
        flex-shrink: 0;
        cursor: pointer;
    }
    .checkbox-row span {
        font-size: 0.9rem;
        color: #374151;
        line-height: 1.5;
    }
    .dark .checkbox-row span { color: #d1d5db; }

    .checkbox-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 0.25rem 1rem;
    }

    .submit-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.9rem 2rem;
        font-size: 0.95rem;
        font-weight: 600;
        color: white;
        background: linear-gradient(135deg, #15803d, #16a34a);
        border: none;
        border-radius: 0.5rem;
        cursor: pointer;
        transition: all 0.2s;
        box-shadow: 0 4px 12px rgba(22, 163, 74, 0.2);
    }
    .submit-btn:hover {
        background: linear-gradient(135deg, #166534, #15803d);
        box-shadow: 0 6px 16px rgba(22, 163, 74, 0.3);
        transform: translateY(-1px);
    }

    .terms-list {
        list-style: none;
        padding: 0;
        margin: 0 0 1.25rem;
        display: grid;
        gap: 0.6rem;
    }
    .terms-list li {
        display: flex;
        gap: 0.6rem;
        font-size: 0.875rem;
        line-height: 1.6;
        color: #4b5563;
    }
    .dark .terms-list li { color: #d1d5db; }
    .terms-list li::before {
        content: '✓';
        color: #16a34a;
        font-weight: 700;
        flex-shrink: 0;
    }

    .success-box {
        max-width: 48rem;
        margin: 4rem auto;
        padding: 3rem 1.5rem;
        text-align: center;
    }
    .success-box__icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 4rem;
        height: 4rem;
        background: #dcfce7;
        border-radius: 50%;
        margin-bottom: 1.25rem;
    }
    .dark .success-box__icon { background: rgba(22, 163, 74, 0.15); }
</style>

<!-- Banner -->
<div class="banner">
    <div class="banner__title">
        <h1>Stall Registration</h1>
    </div>
</div>

<?php if ($success): ?>

    <div class="success-box">
        <div class="success-box__icon">
            <svg class="w-8 h-8 text-green-700 dark:text-green-400" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">Application submitted!</h2>
        <p class="text-gray-600 dark:text-gray-400 mb-6 leading-relaxed">
            Thank you for your interest in trading at The Gables Shopping Center.
            Your stall application has been received and is under review.
            Management will contact you using the details you provided.
        </p>
        <div class="flex flex-wrap justify-center gap-3">
            <a href="./stall.php" class="inline-flex items-center gap-2 px-6 py-2.5 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 font-semibold rounded-lg text-sm hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                Submit another application
            </a>
            <a href="./" class="inline-flex items-center gap-2 px-6 py-2.5 bg-gradient-to-r from-green-700 to-emerald-600 hover:from-green-800 hover:to-emerald-700 text-white font-semibold rounded-lg text-sm transition">
                Back to home
            </a>
        </div>
    </div>

<?php else: ?>

    <div class="stall-form">

        <?php if (!empty($errors['general'])): ?>
            <div class="mb-6 px-4 py-3 rounded-lg bg-red-50 dark:bg-red-900/20 text-red-800 dark:text-red-400 border border-red-200 dark:border-red-800 text-sm">
                <?= e($errors['general']) ?>
            </div>
        <?php endif; ?>

        <p class="text-gray-600 dark:text-gray-400 mb-8 leading-relaxed text-sm">
            Thank you for your interest in trading at <strong class="text-gray-900 dark:text-white">The Gables Shopping Center</strong>.
            Please complete this form in full. Submission of this form does not guarantee approval.
            Successful applicants will be contacted by management.
        </p>

        <form method="POST" novalidate>

            <!-- APPLICANT DETAILS -->
            <div class="form-section">
                <h2 class="form-section__title">Applicant Details</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="field-label" for="business_name">Business Name *</label>
                        <input type="text" id="business_name" name="business_name" class="field-input" value="<?= e($old['business_name']) ?>" required>
                        <?php if (isset($errors['business_name'])): ?><p class="field-error"><?= e($errors['business_name']) ?></p><?php endif; ?>
                    </div>
                    <div>
                        <label class="field-label" for="trading_name">Trading Name (if different)</label>
                        <input type="text" id="trading_name" name="trading_name" class="field-input" value="<?= e($old['trading_name']) ?>">
                    </div>
                    <div>
                        <label class="field-label" for="contact_person">Owner / Contact Person *</label>
                        <input type="text" id="contact_person" name="contact_person" class="field-input" value="<?= e($old['contact_person']) ?>" required>
                        <?php if (isset($errors['contact_person'])): ?><p class="field-error"><?= e($errors['contact_person']) ?></p><?php endif; ?>
                    </div>
                    <div>
                        <label class="field-label" for="id_number">ID / Passport Number *</label>
                        <input type="text" id="id_number" name="id_number" class="field-input" value="<?= e($old['id_number']) ?>" required>
                        <?php if (isset($errors['id_number'])): ?><p class="field-error"><?= e($errors['id_number']) ?></p><?php endif; ?>
                    </div>
                    <div>
                        <label class="field-label" for="mobile_number">Mobile Number *</label>
                        <input type="tel" id="mobile_number" name="mobile_number" class="field-input" value="<?= e($old['mobile_number']) ?>" placeholder="+268 7XXX XXXX" required>
                        <?php if (isset($errors['mobile_number'])): ?><p class="field-error"><?= e($errors['mobile_number']) ?></p><?php endif; ?>
                    </div>
                    <div>
                        <label class="field-label" for="alt_number">Alternative Contact Number</label>
                        <input type="tel" id="alt_number" name="alt_number" class="field-input" value="<?= e($old['alt_number']) ?>">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="field-label" for="email">Email Address *</label>
                        <input type="email" id="email" name="email" class="field-input" value="<?= e($old['email']) ?>" required>
                        <?php if (isset($errors['email'])): ?><p class="field-error"><?= e($errors['email']) ?></p><?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- BUSINESS INFORMATION -->
            <div class="form-section">
                <h2 class="form-section__title">Business Information</h2>

                <div class="mb-4">
                    <label class="field-label" for="business_type">Type of Business / Products Sold *</label>
                    <textarea id="business_type" name="business_type" class="field-textarea" required><?= e($old['business_type']) ?></textarea>
                    <?php if (isset($errors['business_type'])): ?><p class="field-error"><?= e($errors['business_type']) ?></p><?php endif; ?>
                </div>

                <label class="checkbox-row">
                    <input type="checkbox" name="traded_before" value="1" <?= $old['traded_before'] ? 'checked' : '' ?>>
                    <span>I have traded at The Gables before</span>
                </label>

                <div class="mt-3">
                    <label class="field-label" for="traded_before_when">If yes, when?</label>
                    <input type="text" id="traded_before_when" name="traded_before_when" class="field-input" value="<?= e($old['traded_before_when']) ?>" placeholder="e.g. Christmas 2024, Easter 2025">
                </div>
            </div>

            <!-- STALL REQUIREMENTS -->
            <div class="form-section">
                <h2 class="form-section__title">Stall Requirements</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="field-label" for="date_from">Preferred Trading — From *</label>
                        <input type="date" id="date_from" name="date_from" class="field-input" value="<?= e($old['date_from']) ?>" required>
                        <?php if (isset($errors['date_from'])): ?><p class="field-error"><?= e($errors['date_from']) ?></p><?php endif; ?>
                    </div>
                    <div>
                        <label class="field-label" for="date_to">Preferred Trading — To *</label>
                        <input type="date" id="date_to" name="date_to" class="field-input" value="<?= e($old['date_to']) ?>" required>
                        <?php if (isset($errors['date_to'])): ?><p class="field-error"><?= e($errors['date_to']) ?></p><?php endif; ?>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="field-label" for="trading_hours">Preferred Trading Hours</label>
                        <input type="text" id="trading_hours" name="trading_hours" class="field-input" value="<?= e($old['trading_hours']) ?>" placeholder="e.g. 9am – 5pm daily">
                    </div>
                </div>

                <p class="field-label mb-2">Stall Requirements</p>
                <div class="checkbox-grid">
                    <label class="checkbox-row">
                        <input type="checkbox" name="req_standard" value="1" <?= $old['req_standard'] ? 'checked' : '' ?>>
                        <span>Standard Stall Space</span>
                    </label>
                    <label class="checkbox-row">
                        <input type="checkbox" name="req_electricity" value="1" <?= $old['req_electricity'] ? 'checked' : '' ?>>
                        <span>Electricity Required</span>
                    </label>
                    <label class="checkbox-row">
                        <input type="checkbox" name="req_table" value="1" <?= $old['req_table'] ? 'checked' : '' ?>>
                        <span>Table Required</span>
                    </label>
                    <label class="checkbox-row">
                        <input type="checkbox" name="req_chair" value="1" <?= $old['req_chair'] ? 'checked' : '' ?>>
                        <span>Chair Required</span>
                    </label>
                    <label class="checkbox-row">
                        <input type="checkbox" name="req_gazebo" value="1" <?= $old['req_gazebo'] ? 'checked' : '' ?>>
                        <span>Gazebo Required <em class="text-gray-500 dark:text-gray-400">(available upon request)</em></span>
                    </label>
                </div>

                <div class="mt-3">
                    <label class="field-label" for="req_other">Other Requirements</label>
                    <textarea id="req_other" name="req_other" class="field-textarea" placeholder="Any special requirements we should know about"><?= e($old['req_other']) ?></textarea>
                </div>
            </div>

            <!-- PRODUCT INFORMATION -->
            <div class="form-section">
                <h2 class="form-section__title">Product Information</h2>

                <label class="field-label" for="products">Please list the products or services you intend to sell *</label>
                <textarea id="products" name="products" class="field-textarea" rows="5" required><?= e($old['products']) ?></textarea>
                <?php if (isset($errors['products'])): ?><p class="field-error"><?= e($errors['products']) ?></p><?php endif; ?>
            </div>

            <!-- SOCIAL MEDIA -->
            <div class="form-section">
                <h2 class="form-section__title">Social Media</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="field-label" for="facebook">Facebook</label>
                        <input type="text" id="facebook" name="facebook" class="field-input" value="<?= e($old['facebook']) ?>" placeholder="Page or handle">
                    </div>
                    <div>
                        <label class="field-label" for="instagram">Instagram</label>
                        <input type="text" id="instagram" name="instagram" class="field-input" value="<?= e($old['instagram']) ?>" placeholder="@handle">
                    </div>
                    <div>
                        <label class="field-label" for="tiktok">TikTok</label>
                        <input type="text" id="tiktok" name="tiktok" class="field-input" value="<?= e($old['tiktok']) ?>" placeholder="@handle">
                    </div>
                    <div>
                        <label class="field-label" for="website">Website</label>
                        <input type="url" id="website" name="website" class="field-input" value="<?= e($old['website']) ?>" placeholder="https://">
                    </div>
                </div>
            </div>

            <!-- EMERGENCY CONTACT -->
            <div class="form-section">
                <h2 class="form-section__title">Emergency Contact</h2>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="field-label" for="emergency_name">Name *</label>
                        <input type="text" id="emergency_name" name="emergency_name" class="field-input" value="<?= e($old['emergency_name']) ?>" required>
                        <?php if (isset($errors['emergency_name'])): ?><p class="field-error"><?= e($errors['emergency_name']) ?></p><?php endif; ?>
                    </div>
                    <div>
                        <label class="field-label" for="emergency_relationship">Relationship *</label>
                        <input type="text" id="emergency_relationship" name="emergency_relationship" class="field-input" value="<?= e($old['emergency_relationship']) ?>" required>
                        <?php if (isset($errors['emergency_relationship'])): ?><p class="field-error"><?= e($errors['emergency_relationship']) ?></p><?php endif; ?>
                    </div>
                    <div>
                        <label class="field-label" for="emergency_number">Contact Number *</label>
                        <input type="tel" id="emergency_number" name="emergency_number" class="field-input" value="<?= e($old['emergency_number']) ?>" required>
                        <?php if (isset($errors['emergency_number'])): ?><p class="field-error"><?= e($errors['emergency_number']) ?></p><?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- TERMS & CONDITIONS -->
            <div class="form-section">
                <h2 class="form-section__title">Terms &amp; Conditions</h2>

                <p class="text-sm text-gray-700 dark:text-gray-300 mb-3 font-medium">By submitting this form, I confirm that:</p>

                <ul class="terms-list">
                    <li>The information provided is true and correct.</li>
                    <li>I agree to comply with all rules and regulations of The Gables Shopping Center.</li>
                    <li>I understand that approval is subject to management's discretion.</li>
                    <li>I will only sell the products declared on this form.</li>
                    <li>I will keep my trading area clean and presentable at all times.</li>
                    <li>I accept responsibility for my stock, equipment, and personal belongings.</li>
                    <li>I understand that <strong>gazebos are available upon request and subject to availability.</strong></li>
                </ul>

                <label class="checkbox-row">
                    <input type="checkbox" name="terms_checkbox" value="1" required <?= !empty($_POST['terms_checkbox']) ? 'checked' : '' ?>>
                    <span>I have read and agree to the terms and conditions above. *</span>
                </label>
                <?php if (isset($errors['terms_checkbox'])): ?><p class="field-error mb-2"><?= e($errors['terms_checkbox']) ?></p><?php endif; ?>

                <label class="checkbox-row">
                    <input type="checkbox" name="signature_checkbox" value="1" required <?= !empty($_POST['signature_checkbox']) ? 'checked' : '' ?>>
                    <span>I confirm this serves as my digital signature. *</span>
                </label>
                <?php if (isset($errors['signature_checkbox'])): ?><p class="field-error mb-2"><?= e($errors['signature_checkbox']) ?></p><?php endif; ?>

                <div class="mt-5">
                    <label class="field-label" for="signature_date">Date</label>
                    <input type="date" id="signature_date" class="field-input" value="<?= date('Y-m-d') ?>" disabled>
                    <p class="field-help">Today's date is automatically recorded.</p>
                </div>
            </div>

            <!-- Submit -->
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-4">
                <p class="text-xs text-gray-500 dark:text-gray-400 text-center sm:text-left">
                    Fields marked with <span class="text-red-500">*</span> are required.
                </p>
                <button type="submit" class="submit-btn">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Submit Application
                </button>
            </div>
        </form>
    </div>

<?php endif; ?>

<?php include_once('./include/footer.php'); ?>
</body>
</html>