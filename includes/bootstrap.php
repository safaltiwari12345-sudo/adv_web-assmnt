<?php

declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

const BASE_PATH = __DIR__ . '/..';
const DB_HOST = '127.0.0.1';
const DB_PORT = 3306;
const DB_NAME = 'pulsefit_gym';
const DB_USER = 'pulsefit';
const DB_PASS = 'pulsefit123';
const SCHEMA_PATH = BASE_PATH . '/database/schema.sql';
const APP_NAME = 'PulseFit Gym Management System';
const DEFAULT_STAFF_PASSWORD = 'Admin123!';

date_default_timezone_set('Australia/Perth');

ensureDatabase();

if (! isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function mysqlDsn(?string $database = DB_NAME): string
{
    $dsn = 'mysql:host=' . databaseHost() . ';port=' . databasePort() . ';charset=utf8mb4';

    if ($database !== null) {
        $dsn .= ';dbname=' . $database;
    }

    return $dsn;
}

function createPdoConnection(?string $database = DB_NAME): PDO
{
    $pdo = new PDO(mysqlDsn($database), databaseUser(), databasePassword());
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec("SET time_zone = '+08:00'");

    return $pdo;
}

function envValue(string $key, string $default): string
{
    $value = getenv($key);

    if ($value === false || $value === '') {
        return $default;
    }

    return $value;
}

function databaseHost(): string
{
    return envValue('PULSEFIT_DB_HOST', DB_HOST);
}

function databasePort(): int
{
    return (int) envValue('PULSEFIT_DB_PORT', (string) DB_PORT);
}

function databaseName(): string
{
    return envValue('PULSEFIT_DB_NAME', DB_NAME);
}

function databaseUser(): string
{
    return envValue('PULSEFIT_DB_USER', DB_USER);
}

function databasePassword(): string
{
    return envValue('PULSEFIT_DB_PASS', DB_PASS);
}

function ensureDatabase(): void
{
    $pdo = createPdoConnection(null);
    $pdo->exec(
        'CREATE DATABASE IF NOT EXISTS `' . databaseName() . '` 
         CHARACTER SET utf8mb4 
         COLLATE utf8mb4_unicode_ci'
    );

    $schemaPdo = createPdoConnection();
    $schemaVersion = fetchSchemaVersion();
    $currentVersion = fetchCurrentSchemaVersion($schemaPdo);

    if ($currentVersion !== $schemaVersion || ! databaseTableExists($schemaPdo, 'system_settings')) {
        $sql = file_get_contents(SCHEMA_PATH);

        if ($sql === false) {
            throw new RuntimeException('The database SQL file could not be loaded.');
        }

        executeSqlBatch($schemaPdo, $sql);
    }
}

function db(): PDO
{
    static $pdo = null;

    if (! $pdo instanceof PDO) {
        $pdo = createPdoConnection();
    }

    return $pdo;
}

function fetchSchemaVersion(): int
{
    $sql = file_get_contents(SCHEMA_PATH);

    if ($sql === false) {
        throw new RuntimeException('The database SQL file could not be loaded.');
    }

    if (! preg_match('/INSERT INTO schema_metadata \(metadata_id, schema_version\)\s+VALUES\s*\(\s*1\s*,\s*(\d+)\s*\)/i', $sql, $matches)) {
        throw new RuntimeException('The schema version marker was not found in database/schema.sql.');
    }

    return (int) $matches[1];
}

function fetchCurrentSchemaVersion(PDO $pdo): int
{
    try {
        $value = $pdo->query('SELECT schema_version FROM schema_metadata WHERE metadata_id = 1')
            ->fetchColumn();
    } catch (PDOException) {
        return 0;
    }

    return $value === false ? 0 : (int) $value;
}

function databaseTableExists(PDO $pdo, string $table): bool
{
    $statement = $pdo->prepare(
        'SELECT COUNT(*) 
         FROM information_schema.tables 
         WHERE table_schema = :schema_name
           AND table_name = :table_name'
    );
    $statement->execute([
        'schema_name' => databaseName(),
        'table_name' => $table,
    ]);

    return (int) $statement->fetchColumn() > 0;
}

function executeSqlBatch(PDO $pdo, string $sql): void
{
    $statements = [];
    $buffer = '';
    $inSingleQuote = false;
    $inDoubleQuote = false;
    $length = strlen($sql);

    for ($index = 0; $index < $length; $index++) {
        $character = $sql[$index];
        $previous = $index > 0 ? $sql[$index - 1] : '';

        if ($character === "'" && $previous !== '\\' && ! $inDoubleQuote) {
            $inSingleQuote = ! $inSingleQuote;
        } elseif ($character === '"' && $previous !== '\\' && ! $inSingleQuote) {
            $inDoubleQuote = ! $inDoubleQuote;
        }

        if ($character === ';' && ! $inSingleQuote && ! $inDoubleQuote) {
            $statement = trim($buffer);

            if ($statement !== '') {
                $statements[] = $statement;
            }

            $buffer = '';
            continue;
        }

        $buffer .= $character;
    }

    $tail = trim($buffer);

    if ($tail !== '') {
        $statements[] = $tail;
    }

    foreach ($statements as $statement) {
        $pdo->exec($statement);
    }
}

function fetchAllRows(string $sql, array $params = []): array
{
    $statement = db()->prepare($sql);
    $statement->execute($params);

    return $statement->fetchAll();
}

function fetchRow(string $sql, array $params = []): ?array
{
    $statement = db()->prepare($sql);
    $statement->execute($params);
    $row = $statement->fetch();

    return $row === false ? null : $row;
}

function fetchValue(string $sql, array $params = []): mixed
{
    $statement = db()->prepare($sql);
    $statement->execute($params);

    return $statement->fetchColumn();
}

function executeStatement(string $sql, array $params = []): int
{
    $statement = db()->prepare($sql);
    $statement->execute($params);

    return $statement->rowCount();
}

function runInTransaction(callable $callback): mixed
{
    $pdo = db();
    $pdo->beginTransaction();

    try {
        $result = $callback();
        $pdo->commit();

        return $result;
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        throw $exception;
    }
}

function h(null|bool|int|float|string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function setFlash(string $type, string $message): void
{
    $_SESSION['flashes'][] = [
        'type' => $type,
        'message' => $message,
    ];
}

function getFlashes(): array
{
    $flashes = $_SESSION['flashes'] ?? [];
    unset($_SESSION['flashes']);

    return $flashes;
}

function csrfToken(): string
{
    return (string) $_SESSION['csrf_token'];
}

function requireCsrfToken(): void
{
    $token = (string) ($_POST['csrf_token'] ?? '');

    if (! hash_equals(csrfToken(), $token)) {
        throw new RuntimeException('Your session expired. Please refresh the page and try again.');
    }
}

function requestString(string $key, ?array $source = null): ?string
{
    $source ??= $_POST;
    $value = trim((string) ($source[$key] ?? ''));

    return $value === '' ? null : $value;
}

function requestInt(string $key, ?array $source = null): ?int
{
    $value = requestString($key, $source);

    if ($value === null || ! preg_match('/^\d+$/', $value)) {
        return null;
    }

    return (int) $value;
}

function requiredString(string $key, string $label): string
{
    $value = requestString($key);

    if ($value === null) {
        throw new RuntimeException($label . ' is required.');
    }

    return $value;
}

function requiredInt(string $key, string $label): int
{
    $value = requestInt($key);

    if ($value === null || $value < 1) {
        throw new RuntimeException($label . ' must be selected.');
    }

    return $value;
}

function optionalDate(string $key): ?string
{
    $value = requestString($key);

    if ($value === null) {
        return null;
    }

    return validateDateString($value, $key);
}

function requiredDate(string $key, string $label): string
{
    $value = requiredString($key, $label);

    return validateDateString($value, $label);
}

function validateDateString(string $value, string $label): string
{
    $date = DateTimeImmutable::createFromFormat('Y-m-d', $value);

    if (! $date instanceof DateTimeImmutable || $date->format('Y-m-d') !== $value) {
        throw new RuntimeException($label . ' must be a valid date.');
    }

    return $value;
}

function requiredTime(string $key, string $label): string
{
    $value = requiredString($key, $label);
    $time = DateTimeImmutable::createFromFormat('H:i', $value);

    if (! $time instanceof DateTimeImmutable || $time->format('H:i') !== $value) {
        throw new RuntimeException($label . ' must be a valid time.');
    }

    return $value;
}

function requiredNumber(string $key, string $label): float
{
    $value = requestString($key);

    if ($value === null || ! is_numeric($value)) {
        throw new RuntimeException($label . ' must be a valid number.');
    }

    return (float) $value;
}

function requiredEmail(string $key, string $label): string
{
    $email = strtolower(requiredString($key, $label));

    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        throw new RuntimeException($label . ' must be a valid email address.');
    }

    return $email;
}

function requiredOption(string $key, string $label, array $options): string
{
    $value = requiredString($key, $label);

    if (! in_array($value, $options, true)) {
        throw new RuntimeException($label . ' is invalid.');
    }

    return $value;
}

function formatCurrency(float $amount): string
{
    return currencySymbol() . number_format($amount, 2);
}

function formatDate(?string $date): string
{
    if ($date === null || $date === '') {
        return 'Not set';
    }

    return (new DateTimeImmutable($date))->format('d M Y');
}

function formatDateTime(?string $value): string
{
    if ($value === null || $value === '') {
        return 'Not set';
    }

    return (new DateTimeImmutable($value))->format('d M Y, h:i A');
}

function today(): string
{
    return (new DateTimeImmutable())->format('Y-m-d');
}

function appSettings(bool $refresh = false): array
{
    static $settings = null;

    if ($settings === null || $refresh) {
        $settings = fetchRow('SELECT * FROM system_settings WHERE settings_id = 1') ?? [
            'gym_name' => APP_NAME,
            'support_email' => 'support@example.com',
            'support_phone' => 'N/A',
            'address' => 'N/A',
            'receipt_prefix' => 'RCT',
            'announcement' => '',
            'currency_symbol' => '$',
        ];
    }

    return $settings;
}

function currencySymbol(): string
{
    return (string) appSettings()['currency_symbol'];
}

function allStaffRoles(): array
{
    return ['Admin', 'Manager', 'Front Desk'];
}

function genderOptions(): array
{
    return ['Female', 'Male', 'Non-binary', 'Prefer not to say'];
}

function memberStatusOptions(): array
{
    return ['Active', 'Frozen', 'Inactive'];
}

function trainerStatusOptions(): array
{
    return ['Active', 'On Leave'];
}

function membershipStatusOptions(): array
{
    return ['Active', 'Pending Renewal', 'Expired', 'Cancelled'];
}

function classLevelOptions(): array
{
    return ['Beginner', 'Intermediate', 'Advanced'];
}

function bookingStatusOptions(): array
{
    return ['Booked', 'Attended', 'Cancelled', 'No Show'];
}

function paymentStatusOptions(): array
{
    return ['Completed', 'Pending', 'Refunded'];
}

function paymentMethodOptions(): array
{
    return ['Card', 'Cash', 'Bank Transfer'];
}

function attendanceTypeOptions(): array
{
    return ['Gym Check-in', 'Class Attendance'];
}

function attendanceStatusOptions(): array
{
    return ['Present', 'Late', 'Absent'];
}

function staffRoleOptions(): array
{
    return allStaffRoles();
}

function pageDetails(): array
{
    return [
        'home' => [
            'title' => 'Home',
            'description' => 'A professional gym management platform for memberships, bookings, attendance, payments, and reporting.',
            'public' => true,
            'nav' => false,
        ],
        'signup' => [
            'title' => 'Create Member Account',
            'description' => 'Register a new member profile and create the first membership invoice in one step.',
            'public' => true,
            'nav' => false,
        ],
        'login' => [
            'title' => 'Staff Login',
            'description' => 'Secure login for front desk, manager, and administrator accounts.',
            'public' => true,
            'nav' => false,
        ],
        'dashboard' => [
            'title' => 'Dashboard',
            'description' => 'Monitor active members, monthly income, class occupancy, and membership renewals.',
            'roles' => allStaffRoles(),
            'nav' => true,
        ],
        'members' => [
            'title' => 'Members',
            'description' => 'Add, search, and update member records, profile pictures, contact information, and status.',
            'roles' => allStaffRoles(),
            'nav' => true,
        ],
        'memberships' => [
            'title' => 'Memberships',
            'description' => 'Build membership plans and assign them to members with automated end dates.',
            'roles' => allStaffRoles(),
            'nav' => true,
        ],
        'trainers' => [
            'title' => 'Trainers',
            'description' => 'Maintain trainer profiles, specialties, profile images, and availability.',
            'roles' => ['Admin', 'Manager'],
            'nav' => true,
        ],
        'classes' => [
            'title' => 'Classes',
            'description' => 'Schedule weekly classes with trainers, capacity, room allocation, and promotional images.',
            'roles' => allStaffRoles(),
            'nav' => true,
        ],
        'bookings' => [
            'title' => 'Bookings',
            'description' => 'Book members into future classes while checking membership validity and seat capacity.',
            'roles' => allStaffRoles(),
            'nav' => true,
        ],
        'attendance' => [
            'title' => 'Attendance',
            'description' => 'Record daily attendance for gym visits and group classes and review member history.',
            'roles' => allStaffRoles(),
            'nav' => true,
        ],
        'payments' => [
            'title' => 'Payments',
            'description' => 'Track invoices, due dates, payment methods, overdue fees, and generated receipts.',
            'roles' => allStaffRoles(),
            'nav' => true,
        ],
        'reports' => [
            'title' => 'Reports',
            'description' => 'Analyse revenue, inactivity, plan mix, class performance, and renewals with advanced SQL.',
            'roles' => ['Admin', 'Manager'],
            'nav' => true,
        ],
        'staff' => [
            'title' => 'Staff',
            'description' => 'Create staff accounts and manage role-based access for administrators, managers, and front desk staff.',
            'roles' => ['Admin'],
            'nav' => true,
        ],
        'settings' => [
            'title' => 'Settings',
            'description' => 'Update gym information, receipt details, and dashboard announcements.',
            'roles' => ['Admin'],
            'nav' => true,
        ],
        'receipt' => [
            'title' => 'Receipt',
            'description' => 'Printable receipt and invoice summary for completed or pending payments.',
            'roles' => allStaffRoles(),
            'nav' => false,
        ],
    ];
}

function pageMeta(string $slug): array
{
    $pages = pageDetails();

    return $pages[$slug] ?? $pages['home'];
}

function pageUrl(string $slug, array $query = []): string
{
    $url = $slug . '.php';

    if ($query !== []) {
        $url .= '?' . http_build_query($query);
    }

    return $url;
}

function currentUser(): ?array
{
    $user = $_SESSION['staff_user'] ?? null;

    return is_array($user) ? $user : null;
}

function isLoggedIn(): bool
{
    return currentUser() !== null;
}

function hasRole(array|string $roles): bool
{
    $user = currentUser();

    if ($user === null) {
        return false;
    }

    $roles = is_array($roles) ? $roles : [$roles];

    return in_array($user['role'], $roles, true);
}

function canAccessPage(string $slug): bool
{
    $meta = pageMeta($slug);

    if (($meta['public'] ?? false) === true) {
        return true;
    }

    return hasRole($meta['roles'] ?? []);
}

function navigationPages(): array
{
    $items = [];

    foreach (pageDetails() as $slug => $meta) {
        if (($meta['nav'] ?? false) !== true) {
            continue;
        }

        if (! canAccessPage($slug)) {
            continue;
        }

        $items[$slug] = $meta;
    }

    return $items;
}

function sanitizeRedirectTarget(?string $target, string $default): string
{
    if ($target === null || $target === '') {
        return $default;
    }

    if (str_contains($target, '://') || str_starts_with($target, '//')) {
        return $default;
    }

    return ltrim($target, '/');
}

function redirect(string $target): never
{
    header('Location: ' . $target);
    exit;
}

function requireLogin(): void
{
    if (! isLoggedIn()) {
        setFlash('error', 'Please sign in to continue.');
        redirect(pageUrl('login'));
    }
}

function requireRole(array|string $roles): void
{
    requireLogin();

    if (! hasRole($roles)) {
        setFlash('error', 'Your staff role does not have permission to access that page.');
        redirect(pageUrl('dashboard'));
    }
}

function logoutCurrentUser(): never
{
    unset($_SESSION['staff_user']);
    setFlash('success', 'You have been signed out successfully.');
    redirect(pageUrl('login'));
}

function handlePostRequest(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return;
    }

    requireCsrfToken();

    $action = (string) ($_POST['action'] ?? '');
    $defaultRedirect = isLoggedIn() ? pageUrl('dashboard') : pageUrl('home');
    $redirectTarget = sanitizeRedirectTarget((string) ($_POST['redirect_to'] ?? ''), $defaultRedirect);

    try {
        switch ($action) {
            case 'login_staff':
                loginStaff();
                $redirectTarget = pageUrl('dashboard');
                break;

            case 'register_public_member':
                registerPublicMember();
                $redirectTarget = pageUrl('signup');
                break;

            case 'create_member':
                requireRole(allStaffRoles());
                createMember();
                break;

            case 'update_member':
                requireRole(allStaffRoles());
                updateMember();
                break;

            case 'create_trainer':
                requireRole(['Admin', 'Manager']);
                createTrainer();
                break;

            case 'create_plan':
                requireRole(['Admin', 'Manager']);
                createMembershipPlan();
                break;

            case 'create_membership':
                requireRole(allStaffRoles());
                createMembership();
                break;

            case 'create_class':
                requireRole(['Admin', 'Manager']);
                createClassSession();
                break;

            case 'create_booking':
                requireRole(allStaffRoles());
                createBooking();
                break;

            case 'create_attendance':
                requireRole(allStaffRoles());
                createAttendanceRecord();
                break;

            case 'create_payment':
                requireRole(allStaffRoles());
                createPayment();
                break;

            case 'create_staff':
                requireRole('Admin');
                createStaffAccount();
                break;

            case 'update_settings':
                requireRole('Admin');
                updateSystemSettings();
                appSettings(true);
                break;

            default:
                throw new RuntimeException('Unknown form action submitted.');
        }
    } catch (PDOException $exception) {
        setFlash('error', friendlyDatabaseMessage($exception));
    } catch (Throwable $exception) {
        setFlash('error', $exception->getMessage());
    }

    redirect($redirectTarget);
}

function friendlyDatabaseMessage(PDOException $exception): string
{
    $message = strtolower($exception->getMessage());

    if (str_contains($message, 'members.email')) {
        return 'A member with that email already exists.';
    }

    if (str_contains($message, 'trainers.email')) {
        return 'A trainer with that email already exists.';
    }

    if (str_contains($message, 'staff_accounts.email')) {
        return 'A staff account with that email already exists.';
    }

    if (str_contains($message, 'membership_plans.plan_name')) {
        return 'A membership plan with that name already exists.';
    }

    if (str_contains($message, 'bookings.member_id, bookings.class_id')) {
        return 'That member is already booked into the selected class.';
    }

    if (str_contains($message, 'payments.reference_code')) {
        return 'That payment reference is already in use.';
    }

    if (str_contains($message, 'payments.invoice_number')) {
        return 'That invoice number is already in use.';
    }

    return 'The database rejected that change. Please review the entered data and try again.';
}

function loginStaff(): void
{
    $email = requiredEmail('email', 'Email');
    $password = requiredString('password', 'Password');
    $staff = fetchRow(
        'SELECT staff_id, full_name, email, role, password_hash, is_active
         FROM staff_accounts
         WHERE email = :email',
        ['email' => $email]
    );

    if ($staff === null || ! password_verify($password, (string) $staff['password_hash'])) {
        throw new RuntimeException('Invalid login details. Please try again.');
    }

    if ((int) $staff['is_active'] !== 1) {
        throw new RuntimeException('That staff account is inactive.');
    }

    $_SESSION['staff_user'] = [
        'staff_id' => (int) $staff['staff_id'],
        'full_name' => $staff['full_name'],
        'email' => $staff['email'],
        'role' => $staff['role'],
    ];

    executeStatement(
        'UPDATE staff_accounts SET last_login_at = CURRENT_TIMESTAMP WHERE staff_id = :staff_id',
        ['staff_id' => (int) $staff['staff_id']]
    );

    setFlash('success', 'Welcome back, ' . $staff['full_name'] . '.');
}

function defaultMemberImage(string $gender): string
{
    return match ($gender) {
        'Female' => 'assets/images/member-female-1.svg',
        'Male' => 'assets/images/member-male-1.svg',
        default => 'assets/images/member-neutral.svg',
    };
}

function defaultTrainerImage(): string
{
    return 'assets/images/trainer-generic.svg';
}

function inferClassImage(string $title): string
{
    $title = strtolower($title);

    return match (true) {
        str_contains($title, 'yoga') => 'assets/images/class-yoga.svg',
        str_contains($title, 'boxing') => 'assets/images/class-boxing.svg',
        str_contains($title, 'hiit') => 'assets/images/class-hiit.svg',
        str_contains($title, 'mobility') => 'assets/images/class-mobility.svg',
        default => 'assets/images/class-strength.svg',
    };
}

function insertMemberRecord(array $data): int
{
    executeStatement(
        'INSERT INTO members (
            first_name,
            last_name,
            email,
            phone,
            gender,
            date_of_birth,
            emergency_contact,
            profile_image,
            join_date,
            status,
            notes
        ) VALUES (
            :first_name,
            :last_name,
            :email,
            :phone,
            :gender,
            :date_of_birth,
            :emergency_contact,
            :profile_image,
            :join_date,
            :status,
            :notes
        )',
        $data
    );

    return (int) db()->lastInsertId();
}

function createMemberPayload(bool $publicRegistration = false): array
{
    $gender = requiredOption('gender', 'Gender', genderOptions());
    $profileImage = requestString('profile_image') ?? defaultMemberImage($gender);

    return [
        'first_name' => requiredString('first_name', 'First name'),
        'last_name' => requiredString('last_name', 'Last name'),
        'email' => requiredEmail('email', 'Email'),
        'phone' => requiredString('phone', 'Phone'),
        'gender' => $gender,
        'date_of_birth' => optionalDate('date_of_birth'),
        'emergency_contact' => requestString('emergency_contact'),
        'profile_image' => $profileImage,
        'join_date' => $publicRegistration ? today() : requiredDate('join_date', 'Join date'),
        'status' => $publicRegistration
            ? 'Active'
            : requiredOption('status', 'Status', memberStatusOptions()),
        'notes' => requestString('notes'),
    ];
}

function createMember(): void
{
    insertMemberRecord(createMemberPayload());
    setFlash('success', 'Member profile created successfully.');
}

function updateMember(): void
{
    $memberId = requiredInt('member_id', 'Member');
    $member = fetchRow('SELECT member_id FROM members WHERE member_id = :member_id', ['member_id' => $memberId]);

    if ($member === null) {
        throw new RuntimeException('The selected member could not be found.');
    }

    $payload = createMemberPayload();
    $payload['member_id'] = $memberId;

    executeStatement(
        'UPDATE members
         SET first_name = :first_name,
             last_name = :last_name,
             email = :email,
             phone = :phone,
             gender = :gender,
             date_of_birth = :date_of_birth,
             emergency_contact = :emergency_contact,
             profile_image = :profile_image,
             join_date = :join_date,
             status = :status,
             notes = :notes
         WHERE member_id = :member_id',
        $payload
    );

    setFlash('success', 'Member details updated successfully.');
}

function registerPublicMember(): void
{
    $planId = requiredInt('plan_id', 'Membership plan');
    $startDate = requiredDate('start_date', 'Preferred start date');

    runInTransaction(static function () use ($planId, $startDate): void {
        $memberId = insertMemberRecord(createMemberPayload(true));
        $plan = fetchRow(
            'SELECT plan_id, plan_name, duration_weeks, price
             FROM membership_plans
             WHERE plan_id = :plan_id',
            ['plan_id' => $planId]
        );

        if ($plan === null) {
            throw new RuntimeException('The selected membership plan could not be found.');
        }

        $endDate = calculateEndDate($startDate, (int) $plan['duration_weeks']);
        executeStatement(
            'INSERT INTO memberships (member_id, plan_id, start_date, end_date, status)
             VALUES (:member_id, :plan_id, :start_date, :end_date, :status)',
            [
                'member_id' => $memberId,
                'plan_id' => $planId,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'status' => 'Active',
            ]
        );

        $membershipId = (int) db()->lastInsertId();
        $invoiceNumber = generateUniqueCode('payments', 'invoice_number', 'INV');
        $referenceCode = generateUniqueCode('payments', 'reference_code', 'PAY');
        executeStatement(
            'INSERT INTO payments (
                member_id,
                membership_id,
                amount,
                payment_method,
                payment_date,
                due_date,
                reference_code,
                status,
                receipt_number,
                invoice_number,
                notes
            ) VALUES (
                :member_id,
                :membership_id,
                :amount,
                :payment_method,
                :payment_date,
                :due_date,
                :reference_code,
                :status,
                :receipt_number,
                :invoice_number,
                :notes
            )',
            [
                'member_id' => $memberId,
                'membership_id' => $membershipId,
                'amount' => (float) $plan['price'],
                'payment_method' => 'Card',
                'payment_date' => $startDate,
                'due_date' => $startDate,
                'reference_code' => $referenceCode,
                'status' => 'Pending',
                'receipt_number' => null,
                'invoice_number' => $invoiceNumber,
                'notes' => 'Automatically generated online sign-up invoice for ' . $plan['plan_name'] . '.',
            ]
        );

        setFlash(
            'success',
            'Your member account has been created. The first invoice was generated as ' . $invoiceNumber . '.'
        );
    });
}

function createTrainer(): void
{
    executeStatement(
        'INSERT INTO trainers (full_name, specialty, email, phone, profile_image, status)
         VALUES (:full_name, :specialty, :email, :phone, :profile_image, :status)',
        [
            'full_name' => requiredString('full_name', 'Trainer name'),
            'specialty' => requiredString('specialty', 'Specialty'),
            'email' => requiredEmail('email', 'Email'),
            'phone' => requiredString('phone', 'Phone'),
            'profile_image' => requestString('profile_image') ?? defaultTrainerImage(),
            'status' => requiredOption('status', 'Status', trainerStatusOptions()),
        ]
    );

    setFlash('success', 'Trainer profile created successfully.');
}

function createMembershipPlan(): void
{
    $price = requiredNumber('price', 'Price');

    if ($price < 0) {
        throw new RuntimeException('Price cannot be negative.');
    }

    executeStatement(
        'INSERT INTO membership_plans (plan_name, duration_weeks, price, access_level, perks, description)
         VALUES (:plan_name, :duration_weeks, :price, :access_level, :perks, :description)',
        [
            'plan_name' => requiredString('plan_name', 'Plan name'),
            'duration_weeks' => requiredInt('duration_weeks', 'Duration in weeks'),
            'price' => $price,
            'access_level' => requiredString('access_level', 'Access level'),
            'perks' => requiredString('perks', 'Plan perks'),
            'description' => requiredString('description', 'Description'),
        ]
    );

    setFlash('success', 'Membership plan created successfully.');
}

function calculateEndDate(string $startDate, int $durationWeeks): string
{
    return (new DateTimeImmutable($startDate))->modify('+' . $durationWeeks . ' weeks')->format('Y-m-d');
}

function createMembership(): void
{
    $memberId = requiredInt('member_id', 'Member');
    $planId = requiredInt('plan_id', 'Plan');
    $startDate = requiredDate('start_date', 'Start date');
    $status = requiredOption('status', 'Status', membershipStatusOptions());
    $plan = fetchRow(
        'SELECT plan_id, duration_weeks
         FROM membership_plans
         WHERE plan_id = :plan_id',
        ['plan_id' => $planId]
    );

    if ($plan === null) {
        throw new RuntimeException('The selected membership plan could not be found.');
    }

    executeStatement(
        'INSERT INTO memberships (member_id, plan_id, start_date, end_date, status)
         VALUES (:member_id, :plan_id, :start_date, :end_date, :status)',
        [
            'member_id' => $memberId,
            'plan_id' => $planId,
            'start_date' => $startDate,
            'end_date' => calculateEndDate($startDate, (int) $plan['duration_weeks']),
            'status' => $status,
        ]
    );

    setFlash('success', 'Membership assigned successfully.');
}

function createClassSession(): void
{
    $title = requiredString('title', 'Class title');
    $imageUrl = requestString('image_url') ?? inferClassImage($title);

    executeStatement(
        'INSERT INTO class_sessions (
            title,
            class_date,
            start_time,
            duration_minutes,
            room_name,
            capacity,
            level,
            trainer_id,
            image_url,
            description
        ) VALUES (
            :title,
            :class_date,
            :start_time,
            :duration_minutes,
            :room_name,
            :capacity,
            :level,
            :trainer_id,
            :image_url,
            :description
        )',
        [
            'title' => $title,
            'class_date' => requiredDate('class_date', 'Class date'),
            'start_time' => requiredTime('start_time', 'Start time'),
            'duration_minutes' => requiredInt('duration_minutes', 'Duration'),
            'room_name' => requiredString('room_name', 'Room'),
            'capacity' => requiredInt('capacity', 'Capacity'),
            'level' => requiredOption('level', 'Level', classLevelOptions()),
            'trainer_id' => requiredInt('trainer_id', 'Trainer'),
            'image_url' => $imageUrl,
            'description' => requiredString('description', 'Description'),
        ]
    );

    setFlash('success', 'Class session scheduled successfully.');
}

function createBooking(): void
{
    $memberId = requiredInt('member_id', 'Member');
    $classId = requiredInt('class_id', 'Class');
    $class = fetchRow(
        'SELECT cs.class_id,
                cs.title,
                cs.class_date,
                cs.start_time,
                cs.capacity,
                COUNT(b.booking_id) AS booked_places
         FROM class_sessions cs
         LEFT JOIN bookings b ON b.class_id = cs.class_id
         WHERE cs.class_id = :class_id
         GROUP BY cs.class_id',
        ['class_id' => $classId]
    );

    if ($class === null) {
        throw new RuntimeException('The selected class could not be found.');
    }

    if (new DateTimeImmutable($class['class_date'] . ' ' . $class['start_time']) < new DateTimeImmutable()) {
        throw new RuntimeException('Bookings can only be created for future classes.');
    }

    if ((int) $class['booked_places'] >= (int) $class['capacity']) {
        throw new RuntimeException('That class is already full.');
    }

    $activeMembership = fetchValue(
        "SELECT membership_id
         FROM memberships
         WHERE member_id = :member_id
           AND status IN ('Active', 'Pending Renewal')
           AND CURDATE() BETWEEN start_date AND end_date
         LIMIT 1",
        ['member_id' => $memberId]
    );

    if ($activeMembership === false || $activeMembership === null) {
        throw new RuntimeException('The selected member does not have a currently active membership.');
    }

    executeStatement(
        'INSERT INTO bookings (member_id, class_id, booking_date, attendance_status, notes)
         VALUES (:member_id, :class_id, :booking_date, :attendance_status, :notes)',
        [
            'member_id' => $memberId,
            'class_id' => $classId,
            'booking_date' => today(),
            'attendance_status' => 'Booked',
            'notes' => requestString('notes'),
        ]
    );

    setFlash('success', 'Class booking created successfully.');
}

function createAttendanceRecord(): void
{
    $memberId = requiredInt('member_id', 'Member');
    $classId = requestInt('class_id');
    $attendanceType = requiredOption('attendance_type', 'Attendance type', attendanceTypeOptions());
    $status = requiredOption('status', 'Status', attendanceStatusOptions());
    $staff = currentUser();

    if ($staff === null) {
        throw new RuntimeException('You must be signed in to record attendance.');
    }

    executeStatement(
        'INSERT INTO attendance_records (
            member_id,
            class_id,
            attendance_date,
            attendance_type,
            status,
            recorded_by,
            notes
        ) VALUES (
            :member_id,
            :class_id,
            :attendance_date,
            :attendance_type,
            :status,
            :recorded_by,
            :notes
        )',
        [
            'member_id' => $memberId,
            'class_id' => $classId,
            'attendance_date' => requiredDate('attendance_date', 'Attendance date'),
            'attendance_type' => $attendanceType,
            'status' => $status,
            'recorded_by' => (int) $staff['staff_id'],
            'notes' => requestString('notes'),
        ]
    );

    if ($classId !== null) {
        $bookingStatus = match ($status) {
            'Present', 'Late' => 'Attended',
            default => 'No Show',
        };

        executeStatement(
            'UPDATE bookings
             SET attendance_status = :attendance_status
             WHERE member_id = :member_id
               AND class_id = :class_id',
            [
                'attendance_status' => $bookingStatus,
                'member_id' => $memberId,
                'class_id' => $classId,
            ]
        );
    }

    setFlash('success', 'Attendance recorded successfully.');
}

function generateUniqueCode(string $table, string $column, string $prefix): string
{
    $allowedTables = ['payments'];
    $allowedColumns = ['reference_code', 'invoice_number', 'receipt_number'];

    if (! in_array($table, $allowedTables, true) || ! in_array($column, $allowedColumns, true)) {
        throw new RuntimeException('Code generation target is invalid.');
    }

    do {
        $value = strtoupper($prefix) . '-' . str_pad((string) random_int(1000, 999999), 6, '0', STR_PAD_LEFT);
        $exists = (int) fetchValue(
            "SELECT COUNT(*) FROM {$table} WHERE {$column} = :value",
            ['value' => $value]
        );
    } while ($exists > 0);

    return $value;
}

function createPayment(): void
{
    $amount = requiredNumber('amount', 'Amount');

    if ($amount <= 0) {
        throw new RuntimeException('Payment amount must be greater than zero.');
    }

    $status = requiredOption('status', 'Status', paymentStatusOptions());
    $receiptNumber = $status === 'Completed'
        ? (requestString('receipt_number') ?? generateUniqueCode('payments', 'receipt_number', (string) appSettings()['receipt_prefix']))
        : null;

    executeStatement(
        'INSERT INTO payments (
            member_id,
            membership_id,
            amount,
            payment_method,
            payment_date,
            due_date,
            reference_code,
            status,
            receipt_number,
            invoice_number,
            notes
        ) VALUES (
            :member_id,
            :membership_id,
            :amount,
            :payment_method,
            :payment_date,
            :due_date,
            :reference_code,
            :status,
            :receipt_number,
            :invoice_number,
            :notes
        )',
        [
            'member_id' => requiredInt('member_id', 'Member'),
            'membership_id' => requestInt('membership_id'),
            'amount' => $amount,
            'payment_method' => requiredOption('payment_method', 'Payment method', paymentMethodOptions()),
            'payment_date' => requiredDate('payment_date', 'Payment date'),
            'due_date' => requiredDate('due_date', 'Due date'),
            'reference_code' => requestString('reference_code') ?? generateUniqueCode('payments', 'reference_code', 'PAY'),
            'status' => $status,
            'receipt_number' => $receiptNumber,
            'invoice_number' => requestString('invoice_number') ?? generateUniqueCode('payments', 'invoice_number', 'INV'),
            'notes' => requestString('notes'),
        ]
    );

    setFlash('success', 'Payment recorded successfully.');
}

function createStaffAccount(): void
{
    $password = requestString('password') ?? DEFAULT_STAFF_PASSWORD;

    executeStatement(
        'INSERT INTO staff_accounts (full_name, email, phone, role, password_hash, is_active)
         VALUES (:full_name, :email, :phone, :role, :password_hash, :is_active)',
        [
            'full_name' => requiredString('full_name', 'Full name'),
            'email' => requiredEmail('email', 'Email'),
            'phone' => requiredString('phone', 'Phone'),
            'role' => requiredOption('role', 'Role', staffRoleOptions()),
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'is_active' => requestString('is_active') === '0' ? 0 : 1,
        ]
    );

    setFlash('success', 'Staff account created successfully.');
}

function updateSystemSettings(): void
{
    executeStatement(
        'UPDATE system_settings
         SET gym_name = :gym_name,
             support_email = :support_email,
             support_phone = :support_phone,
             address = :address,
             receipt_prefix = :receipt_prefix,
             announcement = :announcement,
             currency_symbol = :currency_symbol
         WHERE settings_id = 1',
        [
            'gym_name' => requiredString('gym_name', 'Gym name'),
            'support_email' => requiredEmail('support_email', 'Support email'),
            'support_phone' => requiredString('support_phone', 'Support phone'),
            'address' => requiredString('address', 'Address'),
            'receipt_prefix' => strtoupper(requiredString('receipt_prefix', 'Receipt prefix')),
            'announcement' => requiredString('announcement', 'Announcement'),
            'currency_symbol' => requiredString('currency_symbol', 'Currency symbol'),
        ]
    );

    setFlash('success', 'System settings updated successfully.');
}

function memberOptions(): array
{
    return fetchAllRows(
        "SELECT member_id,
                CONCAT(first_name, ' ', last_name, ' (', status, ')') AS label
         FROM members
         ORDER BY first_name ASC, last_name ASC"
    );
}

function membershipPlanOptions(): array
{
    return fetchAllRows(
        'SELECT plan_id, plan_name, duration_weeks, price, access_level, perks, description
         FROM membership_plans
         ORDER BY price ASC'
    );
}

function trainerOptions(): array
{
    return fetchAllRows(
        "SELECT trainer_id,
                CONCAT(full_name, ' (', status, ')') AS label
         FROM trainers
         ORDER BY full_name ASC"
    );
}

function classOptions(bool $futureOnly = false): array
{
    $where = $futureOnly
        ? "WHERE TIMESTAMP(class_date, start_time) >= NOW()"
        : '';

    return fetchAllRows(
        "SELECT class_id,
                CONCAT(title, ' - ', class_date, ' ', start_time) AS label
         FROM class_sessions
         {$where}
         ORDER BY class_date ASC, start_time ASC"
    );
}

function membershipOptions(): array
{
    return fetchAllRows(
        "SELECT ms.membership_id,
                CONCAT(m.first_name, ' ', m.last_name, ' - ', mp.plan_name, ' (', ms.status, ')') AS label
         FROM memberships ms
         JOIN members m ON m.member_id = ms.member_id
         JOIN membership_plans mp ON mp.plan_id = ms.plan_id
         ORDER BY ms.end_date DESC"
    );
}

function staffOptions(): array
{
    return fetchAllRows(
        "SELECT staff_id,
                CONCAT(full_name, ' - ', role) AS label
         FROM staff_accounts
         WHERE is_active = 1
         ORDER BY full_name ASC"
    );
}
