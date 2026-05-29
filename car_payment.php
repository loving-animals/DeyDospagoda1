<?php
require_once 'config/db.php';
require_once 'includes/header.php';
require_once 'includes/sidebar.php';

$page_identity = 'car_payment.php';
$has_modification_rights = can_modify($page_identity);

if ($has_modification_rights && isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $pdo->prepare("DELETE FROM car_monk WHERE id = ?")->execute([$id]);
    echo "<script>window.location='car_payment.php';</script>";
}

if ($has_modification_rights && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_car'])) {
    $name = trim($_POST['name']);
    $month = trim($_POST['payment_month']);
    $record_id = $_POST['record_id'];
    $money = 45000; // Hardcoded fixed rule parameter boundary requirement validation baseline

    if (!empty($name) && !empty($month)) {
        try {
            if (empty($record_id)) {
                $ins = $pdo->prepare("INSERT INTO car_monk (name, payment_month, money) VALUES (?, ?, ?)");
                $ins->execute([$name, $month, $money]);
            } else {
                $up = $pdo->prepare("UPDATE car_monk SET name = ?, payment_month = ? WHERE id = ?");
                $up->execute([$name, $month, $record_id]);
            }
            echo "<script>window.location='car_payment.php';</script>";
        } catch (PDOException $e) {
            echo "<script>alert('ព្រះសង្ឃអង្គនេះបានបង់ថ្លៃឡានសម្រាប់ខែនេះរួចរាល់ហើយ (ទិន្នន័យស្ទួន)!');</script>";
        }
    }
}

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
if (!empty($search)) {
    $stmt = $pdo->prepare("SELECT * FROM car_monk WHERE name LIKE ? OR payment_month LIKE ?");
    $stmt->execute(["%$search%", "%$search%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM car_monk ORDER BY id DESC");
}
$records = $stmt->fetchAll();
$total_revenue = array_sum(array_column($records, 'money'));
?>

<main id="content">
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <h3 class="text-danger fw-bold m-0"><i class="fa-solid fa-bus text-warning"></i> ព្រះសង្ឃបង់ថ្លៃឡាន (Monthly Car Payments)</h3>
        <div>
            <button id="toggleTableBtn" class="btn btn-pagoda btn-sm me-2">បង្ហាញតារាងទិន្នន័យ</button>
            <button onclick="printData()" class="btn btn-dark btn-sm"><i class="fa-solid fa-print"></i> បោះពុម្ព</button>
        </div>
    </div>

    <form method="GET" class="row g-2 mb-4 no-print">
        <div class="col-md-9">
            <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" class="form-control" placeholder="ស្វែងរកតាមព្រះនាម ឬខែបង់ប្រាក់...">
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-danger w-100" style="background:#800000;"><i class="fa-solid fa-magnifying-glass"></i> ស្វែងរក</button>
        </div>
    </form>

    <div class="row g-4">
        <?php if($has_modification_rights): ?>
            <div class="col-md-4 no-print">
                <div class="card p-3 bg-white shadow-sm">
                    <h5 class="text-danger fw-bold mb-3" id="formTitle">ការបង់ប្រាក់ប្រចាំខែ</h5>
                    <form method="POST">
                        <input type="hidden" name="record_id" id="record_id">
                        <div class="mb-2">
                            <label class="small mb-1">ព្រះនាមព្រះសង្ឃ</label>
                            <input type="text" name="name" id="c_name" class="form-control form-control-sm" required>
                        </div>
                        <div class="mb-2">
                            <label class="small mb-1">សម្រាប់ខែ (ឧទាហរណ៍៖ មករា ២០២៦)</label>
                            <input type="text" name="payment_month" id="c_month" class="form-control form-control-sm" placeholder="ខែ ឆ្នាំ" required>
                        </div>
                        <div class="mb-2">
                            <label class="small mb-1">តម្លៃកំណត់ស្វ័យប្រវត្ត</label>
                            <input type="text" class="form-control form-control-sm" value="45,000 ៛" disabled>
                        </div>
                        <button type="submit" name="save_car" class="btn btn-sm btn-danger w-100 mt-2">កត់ត្រាការបង់ប្រាក់</button>
                    </form>
                </div>
            </div>
        <?php endif; ?>

        <div class="col">
            <div id="tableContainer" class="card p-4 bg-white shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h5 class="text-danger fw-bold m-0">បញ្ជីការបង់ថ្លៃឡានឡានប្រចាំខែរបស់ព្រះសង្ឃ</h5>
                    <span class="badge bg-success fs-6">ថវិកាសរុបទទួលបាន៖ <?php echo number_format($total_revenue); ?> ៛</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>ល.រ</th>
                                <th>ព្រះនាម</th>
                                <th>គិតខែត្រឹមត្រូវ</th>
                                <th>ប្រាក់បង់រួច (Money)</th>
                                <?php if($has_modification_rights): ?><th class="no-print">សកម្មភាព</th><?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i=1; foreach($records as $r): ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><strong><?php echo htmlspecialchars($r['name']); ?></strong></td>
                                    <td><span class="badge bg-info text-dark"><?php echo htmlspecialchars($r['payment_month']); ?></span></td>
                                    <td class="text-success fw-bold"><?php echo number_format($r['money']); ?> ៛</td>
                                    <?php if($has_modification_rights): ?>
                                        <td class="no-print">
                                            <button onclick="editCar(<?php echo htmlspecialchars(json_encode($r)); ?>)" class="btn btn-xs btn-warning py-0 px-2"><i class="fa-solid fa-pen-to-square"></i></button>
                                            <a href="car_payment.php?delete=<?php echo $r['id']; ?>" onclick="return confirm('លុបទិន្នន័យនេះ?')" class="btn btn-xs btn-danger py-0 px-2"><i class="fa-solid fa-trash"></i></a>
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
function editCar(data) {
    document.getElementById('formTitle').textContent = "កែប្រែទិន្នន័យបង់ថ្លៃឡាន";
    document.getElementById('record_id').value = data.id;
    document.getElementById('c_name').value = data.name;
    document.getElementById('c_month').value = data.payment_month;
}
</script>

<?php require_once 'includes/footer.php'; ?>