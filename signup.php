<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

handlePostRequest();

$plans = membershipPlanOptions();

renderHeader('signup', [
    'public' => true,
    'title' => 'Create Member Account',
    'description' => 'Register a member profile, choose a membership plan, and automatically generate the first invoice.',
    'hero_image' => 'assets/images/hero-gym.svg',
]);
?>

<section class="page-grid page-grid--sidebar">
    <article class="panel">
        <div class="panel__header">
            <div>
                <p class="eyebrow">Join the gym</p>
                <h3>Create a new member account</h3>
            </div>
        </div>

        <form method="post" class="form-grid">
            <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
            <input type="hidden" name="action" value="register_public_member">
            <input type="hidden" name="redirect_to" value="<?= h(pageUrl('signup')) ?>">

            <label class="field">
                <span>First name</span>
                <input type="text" name="first_name" required>
            </label>
            <label class="field">
                <span>Last name</span>
                <input type="text" name="last_name" required>
            </label>
            <label class="field">
                <span>Email</span>
                <input type="email" name="email" required>
            </label>
            <label class="field">
                <span>Phone</span>
                <input type="text" name="phone" required>
            </label>
            <label class="field">
                <span>Gender</span>
                <select name="gender" required>
                    <option value="">Select gender</option>
                    <?php renderSelectOptions(genderOptions()); ?>
                </select>
            </label>
            <label class="field">
                <span>Date of birth</span>
                <input type="date" name="date_of_birth">
            </label>
            <label class="field field--full">
                <span>Emergency contact</span>
                <input type="text" name="emergency_contact">
            </label>
            <label class="field field--full">
                <span>Profile image path (optional)</span>
                <input type="text" name="profile_image" placeholder="Example: assets/images/member-female-1.svg">
            </label>
            <label class="field field--full">
                <span>Membership plan</span>
                <select name="plan_id" required>
                    <option value="">Select a plan</option>
                    <?php foreach ($plans as $plan): ?>
                        <option value="<?= h((string) $plan['plan_id']) ?>">
                            <?= h($plan['plan_name']) ?> - <?= h(formatCurrency((float) $plan['price'])) ?> for <?= h((string) $plan['duration_weeks']) ?> weeks
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label class="field field--full">
                <span>Preferred start date</span>
                <input type="date" name="start_date" value="<?= h(today()) ?>" required>
            </label>
            <label class="field field--full">
                <span>Notes (optional)</span>
                <textarea name="notes" rows="4" placeholder="Fitness goals, preferred training times, or health notes"></textarea>
            </label>
            <p class="helper-text">The system will create the member record, assign the selected plan, and generate a pending invoice automatically.</p>
            <button class="button" type="submit">Create member account</button>
        </form>
    </article>

    <article class="panel panel--wide">
        <div class="panel__header">
            <div>
                <p class="eyebrow">Why this is professional</p>
                <h3>Extra features included in the project</h3>
            </div>
        </div>

        <ul class="stacked-list">
            <li>
                <div>
                    <strong>Automatic invoice creation</strong>
                    <p>The first invoice is created the moment the member signs up.</p>
                </div>
                <?= renderStatusBadge('Pending') ?>
            </li>
            <li>
                <div>
                    <strong>Profile image support</strong>
                    <p>Each member can store a profile image path for a more polished interface.</p>
                </div>
                <?= renderStatusBadge('Active') ?>
            </li>
            <li>
                <div>
                    <strong>Normalised data model</strong>
                    <p>Member, plan, membership, booking, attendance, payment, and staff data are separated properly.</p>
                </div>
                <?= renderStatusBadge('Advanced') ?>
            </li>
        </ul>

        <div class="card-grid">
            <?php foreach ($plans as $plan): ?>
                <article class="info-card">
                    <h4><?= h($plan['plan_name']) ?></h4>
                    <p class="price-tag"><?= h(formatCurrency((float) $plan['price'])) ?></p>
                    <p><?= h($plan['access_level']) ?></p>
                    <p class="muted-text"><?= h($plan['perks']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </article>
</section>

<?php renderFooter(); ?>
