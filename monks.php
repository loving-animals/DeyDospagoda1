<?php
require_once 'config/db.php';
require_once 'includes/header.php';
require_once 'includes/sidebar.php';

$page_identity = 'monks.php';
$has_modification_rights = can_modify($page_identity);

// Process Record Deletions
if ($has_modification_rights && isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $del = $pdo->prepare("DELETE FROM monks WHERE id = ?");
    $del->execute([$id]);
    echo "<script>window.location='monks.php';</script>";
}

// Process Records Insertions / Updates
if ($has_modification_rights && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_monk'])) {
    $name = trim($_POST['name']);
    $chhaya = trim($_POST['chhaya']);
    $birthplace = trim($_POST['birthplace']);
    $phone = trim($_POST['phone']);
    $monk_id = $_POST['monk_id'];

    if (!empty($name) && !empty($chhaya)) {
        if (empty($monk_id)) {
            // Record creation pathway
            $ins = $pdo->prepare("INSERT INTO monks (name, chhaya, birthplace, phone) VALUES (?, ?, ?, ?)");
            $ins->execute([$name, $chhaya, $birthplace, $phone]);
        } else {
            // Record update pathway
            $upd = $pdo->prepare("UPDATE monks SET name = ?, chhaya = ?, birthplace = ?, phone = ? WHERE id = ?");
            $upd->execute([$name, $chhaya, $birthplace, $phone, $monk_id]);
        }
        echo "<script>window.location='monks.php';</script>";
    }
}

// Evaluate Search and Filter Criteria
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
if (!empty($search)) {
    $stmt = $pdo->prepare("SELECT * FROM monks WHERE name LIKE ? OR chhaya LIKE ?");
    $stmt->execute(["%$search%", "%$search%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM monks ORDER BY id DESC");
}
$monks = $stmt->fetchAll();
?>

<main id="content">
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <h3 class="text-danger fw-bold m-0"><i class="fa-solid fa-users text-warning"></i> គ្រប់គ្រងចំនួនព្រះសង្ឃ</h3>
        <div>
            <button id="toggleTableBtn" class="btn btn-pagoda btn-sm me-2">បង្ហាញតារាងទិន្នន័យ</button>
            <button onclick="printData()" class="btn btn-dark btn-sm"><i class="fa-solid fa-print"></i> បោះពុម្ព</button>
        </div>
    </div>

    <form method="GET" class="row g-2 mb-4 no-print">
        <div class="col-md-9">
            <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" class="form-control" placeholder="ស្វែងរកតាមព្រះនាម ឬឆាយា...">
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-danger w-100" style="background:#800000;"><i class="fa-solid fa-magnifying-glass"></i> ស្វែងរក</button>
        </div>
    </form>

    <div class="row g-4">
        <?php if($has_modification_rights): ?>
            <div class="col-md-4 no-print">
                <div class="card p-3 bg-white shadow-sm">
                    <h5 class="text-danger fw-bold mb-3" id="formTitle">ចុះឈ្មោះព្រះសង្ឃថ្មី</h5>
                    <form method="POST" id="monkForm">
                        <input type="hidden" name="monk_id" id="monk_id">
                        <div class="mb-2">
                            <label class="small mb-1">ព្រះនាម</label>
                            <input type="text" name="name" id="m_name" class="form-control form-control-sm" required>
                        </div>
                        <div class="mb-2">
                            <label class="small mb-1">ឆាយា / លេខសម្គាល់</label>
                            <input type="text" name="chhaya" id="m_chhaya" class="form-control form-control-sm" required>
                        </div>
                        <div class="mb-2">
                            <label class="small mb-1">លេខទូរស័ព្ទ</label>
                            <input type="text" name="phone" id="m_phone" class="form-control form-control-sm">
                        </div>
                        <div class="mb-2">
                            <label class="small mb-1">ស្រុកកំណើត</label>
                            <textarea name="birthplace" id="m_birthplace" class="form-control form-control-sm" rows="2"></textarea>
                        </div>
                        <button type="submit" name="save_monk" class="btn btn-sm btn-danger w-100 mt-2">រក្សាទុកព័ត៌មាន</button>
                    </form>
                </div>
            </div>
        <?php endif; ?>

        <div class="col">
            <div class="card p-3 bg-white shadow-sm mb-4 no-print">
                <h6 class="text-muted fw-bold">គំនូសតាងស្ថិតិព្រះសង្ឃ (Data Metrics Chart)</h6>
                <div style="height:220px;"><canvas id="monkStatsChart"></canvas></div>
            </div>
        </div>
    </div>

    <div id="tableContainer" class="card p-4 bg-white shadow-sm mt-4">
        <h5 class="text-danger fw-bold mb-3">តារាងបញ្ជីព្រះសង្ឃគង់នៅ</h5>
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle table-sm">
                <thead class="table-dark" style="background:#800000;">
                    <tr>
                        <th>ល.រ</th>
                        <th>ព្រះនាម</th>
                        <th>ឆាយា</th>
                        <th>លេខទូរស័ព្ទ</th>
                        <th>ស្រុកកំណើត</th>
                        <?php if($has_modification_rights): ?><th class="no-print">សកម្មភាព</th><?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php $i=1; foreach($monks as $m): ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td><strong><?php echo htmlspecialchars($m['name']); ?></strong></td>
                            <td><span class="badge bg-secondary"><?php echo htmlspecialchars($m['chhaya']); ?></span></td>
                            <td><?php echo htmlspecialchars($m['phone']); ?></td>
                            <td><?php echo htmlspecialchars($m['birthplace']); ?></td>
                            <?php if($has_modification_rights): ?>
                                <td class="no-print">
                                    <button onclick="editMonk(<?php echo htmlspecialchars(json_encode($m)); ?>)" class="btn btn-xs btn-warning py-0 px-2"><i class="fa-solid fa-pen-to-square"></i></button>
                                    <a href="monks.php?delete=<?php echo $m['id']; ?>" onclick="return confirm('តើអ្នកពិតជាចង់លុបទិន្នន័យនេះមែនទេ?')" class="btn btn-xs btn-danger py-0 px-2"><i class="fa-solid fa-trash"></i></a>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; if(empty($monks)) echo "<tr><td colspan='6' class='text-center text-muted'>គ្មានទិន្នន័យសង្ឃឡើយ</td></tr>"; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<script>
function editMonk(data) {
    document.getElementById('formTitle').textContent = "កែប្រែព័ត៌មានព្រះសង្ឃ";
    document.getElementById('monk_id').value = data.id;
    document.getElementById('m_name').value = data.name;
    document.getElementById('m_chhaya').value = data.chhaya;
    document.getElementById('m_phone').value = data.phone;
    document.getElementById('m_birthplace').value = data.birthplace;
}

// Chart JavaScript rendering
const ctx = document.getElementById('monkStatsChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['ចំនួនសង្ឃគង់នៅបច្ចុប្បន្ន'],
        datasets: [{
            label: 'ចំនួនសរុប (អង្គ)',
            data: [<?php echo count($monks); ?>],
            backgroundColor: '#800000',
            borderColor: '#D4AF37',
            borderWidth: 1
        }]
    },
    options: { responsive: true, maintainAspectRatio: false }
});
</script>

<?php require_once 'includes/footer.php'; ?>