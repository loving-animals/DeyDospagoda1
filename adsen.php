<?php
require_once 'config/db.php';
require_once 'includes/header.php';
require_once 'includes/sidebar.php';

$page_identity = 'adsen.php';
$has_modification_rights = can_modify($page_identity);

if ($has_modification_rights && isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $pdo->prepare("DELETE FROM adsen_monk WHERE id = ?")->execute([$id]);
    echo "<script>window.location='adsen.php';</script>";
}

if ($has_modification_rights && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_adsen'])) {
    $name = trim($_POST['name']);
    $qty = intval($_POST['qty']);
    $record_id = $_POST['record_id'];

    if (!empty($name) && $qty > 0) {
        if (empty($record_id)) {
            // Check for an existing record with the same name to automatically increment the quantity
            $chk = $pdo->prepare("SELECT id, qty FROM adsen_monk WHERE name = ?");
            $chk->execute([$name]);
            $existing = $chk->fetch();

            if ($existing) {
                $new_qty = $existing['qty'] + $qty;
                $new_money = $new_qty * 5000;
                $up = $pdo->prepare("UPDATE adsen_monk SET qty = ?, money = ? WHERE id = ?");
                $up->execute([$new_qty, $new_money, $existing['id']]);
            } else {
                $money = $qty * 5000;
                $ins = $pdo->prepare("INSERT INTO adsen_monk (name, qty, money) VALUES (?, ?, ?)");
                $ins->execute([$name, $qty, $money]);
            }
        } else {
            // Update an existing record directly
            $money = $qty * 5000;
            $up = $pdo->prepare("UPDATE adsen_monk SET name = ?, qty = ?, money = ? WHERE id = ?");
            $up->execute([$name, $qty, $money, $record_id]);
        }
        echo "<script>window.location='adsen.php';</script>";
    }
}

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
if (!empty($search)) {
    $stmt = $pdo->prepare("SELECT * FROM adsen_monk WHERE name LIKE ?");
    $stmt->execute(["%$search%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM adsen_monk ORDER BY id DESC");
}
$records = $stmt->fetchAll();
$total_revenue = array_sum(array_column($records, 'money'));
?>

<main id="content">
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <h3 class="text-danger fw-bold m-0"><i class="fa-solid fa-bowl-food text-warning"></i> ព្រះសង្ឃមិនទើងឆាន់ (អវត្តមានឆាន់)</h3>
        <div>
            <button id="toggleTableBtn" class="btn btn-pagoda btn-sm me-2">បង្ហាញតារាងទិន្នន័យ</button>
            <button onclick="printData()" class="btn btn-dark btn-sm"><i class="fa-solid fa-print"></i> បោះពុម្ព</button>
        </div>
    </div>

    <form method="GET" class="row g-2 mb-4 no-print">
        <div class="col-md-9">
            <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" class="form-control" placeholder="ស្វែងរកតាមព្រះនាម...">
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-danger w-100" style="background:#800000;"><i class="fa-solid fa-magnifying-glass"></i> ស្វែងរក</button>
        </div>
    </form>

    <div class="row g-4">
        <?php if($has_modification_rights): ?>
            <div class="col-md-4 no-print">
                <div class="card p-3 bg-white shadow-sm">
                    <h5 class="text-danger fw-bold mb-3" id="formTitle">កត់ត្រាអវត្តមានឆាន់</h5>
                    <form method="POST">
                        <input type="hidden" name="record_id" id="record_id">
                        <div class="mb-2">
                            <label class="small mb-1">ព្រះនាមព្រះសង្ឃ</label>
                            <input type="text" name="name" id="r_name" class="form-control form-control-sm" required>
                        </div>
                        <div class="mb-2">
                            <label class="small mb-1">ចំនួនដង (គិតស្វ័យប្រវត្ត៖ 1ដង = 5000៛)</label>
                            <input type="number" name="qty" id="r_qty" value="1" min="1" class="form-control form-control-sm" required>
                        </div>
                        <button type="submit" name="save_adsen" class="btn btn-sm btn-danger w-100 mt-2">រក្សាទុក</button>
                    </form>
                </div>
            </div>
        <?php endif; ?>

        <div class="col">
            <div id="tableContainer" class="card p-4 bg-white shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h5 class="text-danger fw-bold m-0">បញ្ជីឈ្មោះព្រះសង្ឃខកខានការឆាន់</h5>
                    <span class="badge bg-danger fs-6">ប្រាក់ពិន័យសរុប៖ <?php echo number_format($total_revenue); ?> ៛</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>ល.រ</th>
                                <th>ព្រះនាម</th>
                                <th>អវត្តមានសរុប</th>
                                <th>ប្រាក់ពិន័យត្រូវបង់ (Money)</th>
                                <?php if($has_modification_rights): ?><th class="no-print">សកម្មភាព</th><?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i=1; foreach($records as $r): ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><strong><?php echo htmlspecialchars($r['name']); ?></strong></td>
                                    <td><?php echo $r['qty']; ?> លើក</td>
                                    <td class="text-danger fw-bold"><?php echo number_format($r['money']); ?> ៛</td>
                                    <?php if($has_modification_rights): ?>
                                        <td class="no-print">
                                            <button onclick="editAdsen(<?php echo htmlspecialchars(json_encode($r)); ?>)" class="btn btn-xs btn-warning py-0 px-2"><i class="fa-solid fa-pen-to-square"></i></button>
                                            <a href="adsen.php?delete=<?php echo $r['id']; ?>" onclick="return confirm('លុបទិន្នន័យនេះ?')" class="btn btn-xs btn-danger py-0 px-2"><i class="fa-solid fa-trash"></i></a>
                                        </td>
                                    <?php endif; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
function editAdsen(data) {
    document.getElementById('formTitle').textContent = "កែប្រែទិន្នន័យអវត្តមានឆាន់";
    document.getElementById('record_id').value = data.id;
    document.getElementById('r_name').value = data.name;
    document.getElementById('r_qty').value = data.qty;
}
</script>

<?php require_once 'includes/footer.php'; ?>