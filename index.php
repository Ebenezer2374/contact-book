<?php
require_once 'config/database.php';
include 'includes/header.php';

// Fetch all contacts
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category = isset($_GET['category']) ? $_GET['category'] : '';

$query = "SELECT * FROM contacts WHERE 1=1";
$params = [];

if ($search) {
    $query .= " AND (name LIKE ? OR phone LIKE ? OR email LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($category) {
    $query .= " AND category = ?";
    $params[] = $category;
}

$query .= " ORDER BY name ASC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$contacts = $stmt->fetchAll();

// Stats
$total      = $pdo->query("SELECT COUNT(*) FROM contacts")->fetchColumn();
$friends    = $pdo->query("SELECT COUNT(*) FROM contacts WHERE category='Friend'")->fetchColumn();
$family     = $pdo->query("SELECT COUNT(*) FROM contacts WHERE category='Family'")->fetchColumn();
$work       = $pdo->query("SELECT COUNT(*) FROM contacts WHERE category='Work'")->fetchColumn();

// Success message
$message = isset($_GET['msg']) ? $_GET['msg'] : '';
?>

<?php if ($message): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="fas fa-check-circle me-2"></i><?php echo htmlspecialchars($message); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<!-- Stats Row -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #4f46e5, #7c3aed);">
            <h3><?php echo $total; ?></h3>
            <p><i class="fas fa-users me-1"></i>Total Contacts</p>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #2563eb, #3b82f6);">
            <h3><?php echo $friends; ?></h3>
            <p><i class="fas fa-user-friends me-1"></i>Friends</p>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #16a34a, #22c55e);">
            <h3><?php echo $family; ?></h3>
            <p><i class="fas fa-home me-1"></i>Family</p>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #d97706, #f59e0b);">
            <h3><?php echo $work; ?></h3>
            <p><i class="fas fa-briefcase me-1"></i>Work</p>
        </div>
    </div>
</div>

<!-- Search and Filter -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="index.php" class="row g-3 align-items-end">
            <div class="col-md-6">
                <label class="form-label">Search Contacts</label>
                <input type="text" name="search" class="form-control search-box"
                    placeholder="Search by name, phone or email..."
                    value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Filter by Category</label>
                <select name="category" class="form-select">
                    <option value="">All Categories</option>
                    <option value="Friend"  <?php echo $category == 'Friend'  ? 'selected' : ''; ?>>Friend</option>
                    <option value="Family"  <?php echo $category == 'Family'  ? 'selected' : ''; ?>>Family</option>
                    <option value="Work"    <?php echo $category == 'Work'    ? 'selected' : ''; ?>>Work</option>
                    <option value="Other"   <?php echo $category == 'Other'   ? 'selected' : ''; ?>>Other</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-search me-1"></i>Search
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Contacts List -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="page-title">All Contacts</h5>
        <p class="page-subtitle"><?php echo count($contacts); ?> contact(s) found</p>
    </div>
    <a href="add.php" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i>Add Contact
    </a>
</div>

<?php if (empty($contacts)): ?>
<div class="card">
    <div class="empty-state">
        <i class="fas fa-address-book d-block"></i>
        <h5>No contacts found</h5>
        <p>Try a different search or <a href="add.php">add a new contact</a>.</p>
    </div>
</div>
<?php else: ?>
<div class="row g-3">
    <?php foreach ($contacts as $contact):
        $initials = strtoupper(substr($contact['name'], 0, 1));
        $cat      = strtolower($contact['category'] ?? 'other');
    ?>
    <div class="col-md-6 col-lg-4">
        <div class="card contact-card h-100">
            <div class="card-body">
                <div class="d-flex align-items-start gap-3">
                    <div class="contact-avatar"><?php echo $initials; ?></div>
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between align-items-start">
                            <p class="contact-name"><?php echo htmlspecialchars($contact['name']); ?></p>
                            <span class="badge-category category-<?php echo $cat; ?>">
                                <?php echo htmlspecialchars($contact['category'] ?? 'Other'); ?>
                            </span>
                        </div>
                        <p class="contact-info">
                            <i class="fas fa-phone"></i><?php echo htmlspecialchars($contact['phone']); ?>
                        </p>
                        <?php if ($contact['email']): ?>
                        <p class="contact-info">
                            <i class="fas fa-envelope"></i><?php echo htmlspecialchars($contact['email']); ?>
                        </p>
                        <?php endif; ?>
                        <?php if ($contact['address']): ?>
                        <p class="contact-info">
                            <i class="fas fa-map-marker-alt"></i><?php echo htmlspecialchars($contact['address']); ?>
                        </p>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="d-flex gap-2 mt-3 justify-content-end">
                    <a href="edit.php?id=<?php echo $contact['id']; ?>" class="btn-action btn-edit" title="Edit">
                        <i class="fas fa-edit"></i>
                    </a>
                    <button onclick="confirmDelete(<?php echo $contact['id']; ?>)" class="btn-action btn-delete" title="Delete">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>