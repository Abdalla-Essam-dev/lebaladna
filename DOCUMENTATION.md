# Lebaladna API & Developer Documentation

## Table of Contents
1. [Core Models](#core-models)
2. [Controllers](#controllers)
3. [Database Functions](#database-functions)
4. [Helper Functions](#helper-functions)
5. [Security Functions](#security-functions)
6. [Response Format](#response-format)
7. [Error Handling](#error-handling)
8. [Best Practices](#best-practices)

---

## Core Models

### Survey Model

The `Survey` class manages survey operations.

**Location:** `models/Survey.php`

#### Methods

##### `create(array $data): int`
Creates a new survey and returns the survey ID.

```php
$surveyId = Survey::create([
    'title'       => 'Community Feedback',
    'description' => 'Your feedback is valuable',
    'status'      => 'draft',
    'created_by'  => $userId,
    'open_date'   => '2024-06-15 10:00:00',
    'close_date'  => '2024-06-30 17:00:00'
]);
```

**Parameters:**
- `title` (string, required) - Survey title
- `description` (string, optional) - Survey description
- `status` (string, optional) - Draft, active, closed, or scheduled
- `created_by` (int, required) - User ID of creator
- `open_date` (datetime, optional) - Survey open date
- `close_date` (datetime, optional) - Survey close date

**Returns:** Integer - Survey ID

##### `find(int $id): ?array`
Retrieves a single survey by ID.

```php
$survey = Survey::find($surveyId);
if ($survey) {
    echo $survey['title'];
}
```

**Parameters:**
- `id` (int, required) - Survey ID

**Returns:** Array or null

##### `all(array $filters = [], int $page = 1, int $perPage = 10): array`
Retrieves surveys with optional filtering and pagination.

```php
$surveys = Survey::all([
    'status'     => 'active',
    'search'     => 'feedback',
    'created_by' => $userId
], $page = 1, $perPage = 10);
```

**Parameters:**
- `filters` (array, optional) - Filter options:
  - `status` - Filter by status
  - `search` - Search in title/description
  - `created_by` - Filter by creator
- `page` (int, optional) - Page number for pagination
- `perPage` (int, optional) - Items per page

**Returns:** Array with paginated results

### Response Model

The `Response` class manages survey responses.

**Location:** `models/Response.php`

#### Methods

##### `getOrCreate(int $surveyId, int $userId): array`
Gets existing response or creates new one.

```php
$response = Response::getOrCreate($surveyId, $userId);
$responseId = $response['id'];
```

**Parameters:**
- `surveyId` (int, required) - Survey ID
- `userId` (int, required) - User ID

**Returns:** Array - Response data

##### `saveAnswers(int $responseId, array $answers): void`
Saves or updates answers for a response.

```php
$answers = [
    1 => 'Text answer',
    2 => ['Option 1', 'Option 2'],
    3 => 5
];

Response::saveAnswers($responseId, $answers);
```

**Parameters:**
- `responseId` (int, required) - Response ID
- `answers` (array, required) - Answer data keyed by question ID

**Returns:** void

---

## Controllers

### AuthController

Handles all authentication-related operations.

**Location:** `controllers/AuthController.php`

#### Methods

##### `login(): void`
Handles user login process with validation and security checks.

**Features:**
- CSRF token validation
- Email and password validation
- User activation check
- Session regeneration
- Login timestamp tracking
- Activity logging

**Flow:**
1. Check if already logged in (redirect by role)
2. Validate CSRF token
3. Sanitize email input
4. Query user from database
5. Verify password with hash
6. Regenerate session
7. Set session variables
8. Update last login
9. Log activity
10. Redirect by role

**Session Variables Set:**
```php
$_SESSION['user_id']   // User ID
$_SESSION['user_role'] // User role
$_SESSION['user_name'] // User name
```

---

## Database Functions

### Database Class

Singleton pattern for PDO database connection.

**Location:** `config/database.php`

#### Methods

##### `getInstance(): PDO`
Gets the database connection singleton.

```php
$db = Database::getInstance();
```

**Returns:** PDO instance

##### `query(string $sql, array $params = []): PDOStatement`
Executes a prepared SQL query.

```php
$stmt = Database::query(
    'SELECT * FROM users WHERE email = ? AND is_active = 1',
    [$email]
);
$user = $stmt->fetch();
```

**Parameters:**
- `sql` (string, required) - SQL query with placeholders
- `params` (array, optional) - Query parameters

**Returns:** PDOStatement

##### `lastInsertId(): string`
Gets the last inserted ID.

```php
$userId = Database::lastInsertId();
```

**Returns:** String - Last insert ID

---

## Helper Functions

### Security Functions

#### `sanitize(string $input): string`
Sanitizes user input to prevent XSS and injection attacks.

```php
$email = sanitize($_POST['email']);
```

**Sanitization Steps:**
- Strip HTML/PHP tags
- Trim whitespace
- Encode HTML entities with ENT_QUOTES
- Use UTF-8 encoding

#### `sanitizeInt($val): int`
Sanitizes input to integer value.

```php
$userId = sanitizeInt($_GET['user_id']);
```

#### `csrfToken(): string`
Gets or generates a CSRF token.

```php
$token = csrfToken();
```

**Features:**
- Generates token if not exists
- Uses random_bytes for security
- Stores in session

#### `verifyCsrf(string $token): bool`
Verifies CSRF token validity.

```php
if (!verifyCsrf($_POST['csrf_token'])) {
    die('CSRF token invalid');
}
```

#### `csrfField(): string`
Returns HTML hidden input field with CSRF token.

```php
<?= csrfField() ?>
```

**Output:**
```html
<input type="hidden" name="csrf_token" value="...">
```

### Authentication Functions

#### `isLoggedIn(): bool`
Checks if user is currently logged in.

```php
if (isLoggedIn()) {
    echo "Welcome, " . $_SESSION['user_name'];
}
```

#### `requireLogin(): void`
Redirects to login if user is not logged in.

```php
requireLogin();
```

#### `hasRole(string $role): bool`
Checks if user has specific role.

```php
if (hasRole('admin')) {
    // Admin only code
}
```

#### `requireRole(string $role): void`
Redirects to 403 if user doesn't have role.

```php
requireRole('admin');
```

### Utility Functions

#### `url(string $path): string`
Generates application URL.

```php
$url = url('/admin/dashboard.php');
// Returns: http://localhost/lebaladna/admin/dashboard.php
```

#### `redirect(string $path): void`
Redirects to specified path.

```php
redirect('/login.php');
```

#### `logActivity(string $action, string $description): void`
Logs user activity for audit trail.

```php
logActivity('survey_created', 'User created survey: Community Feedback');
```

#### `getPaginationInfo(int $page, int $perPage, int $total): array`
Calculates pagination information.

```php
$pagination = getPaginationInfo(1, 10, 150);
// Returns: ['total' => 150, 'pages' => 15, 'current' => 1]
```

---

## Response Format

### Success Response

```json
{
  "success": true,
  "message": "Operation completed successfully",
  "data": {
    "id": 1,
    "name": "Example"
  }
}
```

### Error Response

```json
{
  "success": false,
  "message": "Error description",
  "error_code": "VALIDATION_ERROR"
}
```

### Paginated Response

```json
{
  "success": true,
  "data": [
    {"id": 1, "name": "Item 1"},
    {"id": 2, "name": "Item 2"}
  ],
  "pagination": {
    "current_page": 1,
    "per_page": 10,
    "total": 150,
    "total_pages": 15
  }
}
```

---

## Error Handling

### Exception Handling

```php
try {
    $stmt = Database::query($sql, $params);
} catch (PDOException $e) {
    error_log('DB Error: ' . $e->getMessage());
    echo json_encode(['error' => 'Database error']);
}
```

### Validation Error Response

```php
if (!$email || !$password) {
    $_SESSION['error'] = 'Please fill in all fields';
    redirect('/login.php');
}
```

### Database Error Handling

```php
try {
    self::$instance = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
} catch (PDOException $e) {
    error_log('DB Connection Error: ' . $e->getMessage());
    die(json_encode(['error' => 'Database connection failed']));
}
```

---

## Best Practices

### 1. Always Sanitize Input

```php
// ✓ Good
$email = sanitize($_POST['email']);

// ✗ Bad
$email = $_POST['email'];
```

### 2. Use Prepared Statements

```php
// ✓ Good
Database::query('SELECT * FROM users WHERE id = ?', [$userId]);

// ✗ Bad
Database::query("SELECT * FROM users WHERE id = $userId");
```

### 3. Validate CSRF Tokens

```php
// ✓ Good
if (!verifyCsrf($_POST['csrf_token'])) {
    die('CSRF token invalid');
}

// ✗ Bad
// Skipping CSRF validation
```

### 4. Check User Roles

```php
// ✓ Good
if (hasRole('admin')) {
    // Admin operations
}

// ✗ Bad
// Skipping role checks
```

### 5. Log Important Actions

```php
// ✓ Good
logActivity('user_login', 'User ' . $user['email'] . ' logged in');

// ✗ Bad
// No logging
```

### 6. Use Proper Error Codes

```php
// ✓ Good
if ($user['is_active'] === 0) {
    $error = 'Account is inactive';
}

// ✗ Bad
if (!$user) {
    $error = 'Invalid credentials'; // Too generic
}
```

### 7. Hash Passwords Properly

```php
// ✓ Good
$hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

// ✗ Bad
$hash = md5($password);
```

### 8. Regenerate Sessions Regularly

```php
// ✓ Good (already in bootstrap.php)
if (!isset($_SESSION['last_regen']) || time() - $_SESSION['last_regen'] > 300) {
    session_regenerate_id(true);
    $_SESSION['last_regen'] = time();
}

// ✗ Bad
// Never regenerating sessions
```

### 9. Use Transactions for Multi-Step Operations

```php
// ✓ Good
try {
    $db->beginTransaction();
    // Multiple queries
    $db->commit();
} catch (Exception $e) {
    $db->rollBack();
    throw $e;
}
```

### 10. Implement Proper Timezone Handling

```php
// ✓ Good
date_default_timezone_set('Africa/Cairo');
$timestamp = date('Y-m-d H:i:s');

// ✗ Bad
// Not setting timezone
```

---

## Code Examples

### Creating a Survey with Questions

```php
require_once 'models/Survey.php';

// Create survey
$surveyId = Survey::create([
    'title' => 'Customer Satisfaction',
    'description' => 'Please rate your experience',
    'created_by' => $_SESSION['user_id'],
    'status' => 'draft'
]);

// Add questions
$questions = [
    [
        'text' => 'How satisfied are you?',
        'type' => 'multiple_choice',
        'required' => true,
        'options' => json_encode(['Very Satisfied', 'Satisfied', 'Neutral', 'Unsatisfied'])
    ],
    [
        'text' => 'Additional comments',
        'type' => 'paragraph',
        'required' => false
    ]
];

foreach ($questions as $index => $q) {
    Database::query(
        'INSERT INTO questions (survey_id, question_text, type, is_required, sort_order, options)
         VALUES (?, ?, ?, ?, ?, ?)',
        [$surveyId, $q['text'], $q['type'], $q['required'] ? 1 : 0, $index, $q['options'] ?? null]
    );
}
```

### Collecting Responses

```php
require_once 'models/Response.php';

// Get or create response
$response = Response::getOrCreate($surveyId, $_SESSION['user_id']);

// Save answers
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $answers = [];
    foreach ($_POST as $key => $value) {
        if (strpos($key, 'question_') === 0) {
            $questionId = (int)str_replace('question_', '', $key);
            $answers[$questionId] = $value;
        }
    }
    
    Response::saveAnswers($response['id'], $answers);
    redirect('/member/surveys.php?success=1');
}
```

---

## Troubleshooting Guide

### Database Connection Issues
- Check credentials in `config/config.php`
- Verify MySQL is running
- Check database exists
- Check user permissions

### Session Issues
- Clear browser cookies
- Check session directory permissions
- Verify PHP session settings
- Check CSRF token generation

### File Upload Issues
- Check directory permissions (755)
- Verify file size limits
- Check PHP upload limits in php.ini
- Verify MIME type validation

---

## Version Information

- **Created:** June 2024
- **Last Updated:** June 2024
- **Version:** 1.0.0
- **PHP Version:** 8.0+
- **MySQL Version:** 8.0+

---

## Contributing

For documentation contributions, please:
1. Keep examples clear and practical
2. Include error handling
3. Add security notes where applicable
4. Test code examples before submitting

---

## Need Help?

- Check the [README.md](README.md)
- Review [INSTALL.md](INSTALL.md)
- Check [SECURITY.md](SECURITY.md)
- Report issues on GitHub
