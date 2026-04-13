<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

handlePostRequest();
requireRole(pageMeta('settings')['roles']);

$settings = appSettings(true);

renderHeader('settings', [
    'hero_image' => null,
    'hero_chips' => [
        'Branding and contact controls',
        'Receipt numbering settings',
        'Administrator-only configuration',
    ],
]);
?>

<section class="page-grid">
    <article class="panel">
        <div class="panel__header">
            <div>
                <p class="eyebrow">System configuration</p>
                <h3>Update gym settings</h3>
            </div>
        </div>

        <form method="post" class="form-grid">
            <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
            <input type="hidden" name="action" value="update_settings">
            <input type="hidden" name="redirect_to" value="<?= h(pageUrl('settings')) ?>">

            <label class="field field--full">
                <span>Gym name</span>
                <input type="text" name="gym_name" value="<?= h((string) $settings['gym_name']) ?>" required>
            </label>
            <label class="field">
                <span>Support email</span>
                <input type="email" name="support_email" value="<?= h((string) $settings['support_email']) ?>" required>
            </label>
            <label class="field">
                <span>Support phone</span>
                <input type="text" name="support_phone" value="<?= h((string) $settings['support_phone']) ?>" required>
            </label>
            <label class="field field--full">
                <span>Address</span>
                <input type="text" name="address" value="<?= h((string) $settings['address']) ?>" required>
            </label>
            <label class="field">
                <span>Receipt prefix</span>
                <input type="text" name="receipt_prefix" value="<?= h((string) $settings['receipt_prefix']) ?>" required>
            </label>
            <label class="field">
                <span>Currency symbol</span>
                <input type="text" name="currency_symbol" value="<?= h((string) $settings['currency_symbol']) ?>" required>
            </label>
            <label class="field field--full">
                <span>Dashboard announcement</span>
                <textarea name="announcement" rows="4" required><?= h((string) $settings['announcement']) ?></textarea>
            </label>
            <button class="button" type="submit">Save settings</button>
        </form>
    </article>

    <article class="panel">
        <div class="panel__header">
            <div>
                <p class="eyebrow">Current configuration</p>
                <h3>System summary</h3>
            </div>
        </div>

        <ul class="stacked-list">
            <li>
                <div>
                    <strong>Gym name</strong>
                    <p><?= h((string) $settings['gym_name']) ?></p>
                </div>
            </li>
            <li>
                <div>
                    <strong>Receipt prefix</strong>
                    <p><?= h((string) $settings['receipt_prefix']) ?></p>
                </div>
            </li>
            <li>
                <div>
                    <strong>Currency symbol</strong>
                    <p><?= h((string) $settings['currency_symbol']) ?></p>
                </div>
            </li>
            <li>
                <div>
                    <strong>Support contact</strong>
                    <p><?= h((string) $settings['support_email']) ?> &bull; <?= h((string) $settings['support_phone']) ?></p>
                </div>
            </li>
        </ul>
    </article>
</section>

<?php renderFooter(); ?>
