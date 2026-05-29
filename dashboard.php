<?php
require_once 'config/db.php';
require_once 'includes/header.php';
require_once 'includes/sidebar.php';

// Fetch aggregate counts for dashboard cards
$total_monks = $pdo->query("SELECT COUNT(*) FROM monks")->fetchColumn();
$total_adsen = $pdo->query("SELECT SUM(qty) FROM adsen_monk")->fetchColumn() ?? 0;
$total_car_revenue = $pdo->query("SELECT SUM(money) FROM car_monk")->fetchColumn() ?? 0;
$total_absentees = $pdo->query("SELECT SUM(qty) FROM study_monk")->fetchColumn() ?? 0;

// Execute operations restricted to Admin users
if ($_SESSION['user_role'] === 'Admin' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_role'])) {
        $u_id = $_POST['user_id'];
        $u_role = $_POST['role'];
        $u_page = !empty($_POST['assigned_page']) ? $_POST['assigned_page'] : null;

        $up_stmt = $pdo->prepare("UPDATE users SET role = ?, assigned_page = ? WHERE id = ?");
        $up_stmt->execute([$u_role, $u_page, $u_id]);
        echo "<script>alert('ធ្វើបច្ចុប្បន្នភាពសិទ្ធិរួចរាល់!'); window.location='dashboard.php';</script>";
    }
    
    if (isset($_POST['add_news'])) {
        $title = trim($_POST['title']);
        $content = trim($_POST['content']);
        $ins_news = $pdo->prepare("INSERT INTO news (title, content) VALUES (?, ?)");
        $ins_news->execute([$title, $content]);
        echo "<script>alert('បង្ហោះព័ត៌មានបុណ្យរួចរាល់!'); window.location='dashboard.php';</script>";
    }
}

// Fetch all site users for the admin management view
$all_users = $pdo->query("SELECT * FROM users")->fetchAll();
// Fetch latest announcements
$all_news = $pdo->query("SELECT * FROM news ORDER BY id DESC LIMIT 3")->fetchAll();
?>

<main id="content">
    <div class="bg-white p-4 rounded shadow-sm mb-4 border-start border-4 border-danger">
        <h2 class="text-danger fw-bold m-0">សូមស្វាគមន៍មកកាន់ គណនីគ្រប់គ្រងវត្តដីដុះ</h2>
        <p class="text-muted mb-0">ប្រព័ន្ធគ្រប់គ្រងស្ថិតិ ព្រះសង្ឃ ថវិកាចំណាយ ចំណូល និងកិច្ចការវត្តអារាមទូទៅ</p>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card card-dashboard p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted">ចំនួនព្រះសង្ឃសរុប</h6>
                        <h3 class="fw-bold text-danger"><?php echo $total_monks; ?> អង្គ</h3>
                    </div>
                    <i class="fa-solid fa-users text-warning fs-1"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-dashboard p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted">អវត្តមានឆាន់ (ដង)</h6>
                        <h3 class="fw-bold text-danger"><?php echo $total_adsen; ?> លើក</h3>
                    </div>
                    <i class="fa-solid fa-bowl-food text-warning fs-1"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-dashboard p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted">ថវិកាឡានសរុប</h6>
                        <h3 class="fw-bold text-danger"><?php echo number_format($total_car_revenue); ?> ៛</h3>
                    </div>
                    <i class="fa-solid fa-money-bill-wave text-warning fs-1"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-dashboard p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted">អវត្តមានរៀនសរុប</h6>
                        <h3 class="fw-bold text-danger"><?php echo $total_absentees; ?> លើក</h3>
                    </div>
                    <i class="fa-solid fa-graduation-cap text-warning fs-1"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card shadow-sm p-4 bg-white mb-4">
                <h4 class="text-danger fw-bold border-bottom pb-2"><i class="fa-solid fa-bullhorn text-warning"></i> ព័ត៌មានបុណ្យ និងកម្មវិធីផ្សេងៗ</h4>
                
                <?php if($_SESSION['user_role'] === 'Admin'): ?>
                    <form method="POST" class="mb-4 bg-light p-3 rounded">
                        <h6><strong>ការផ្សាយព័ត៌មានថ្មី (សម្រាប់ Admin)</strong></h6>
                        <div class="mb-2">
                            <input type="text" name="title" class="form-control form-control-sm" placeholder="ចំណងជើងកម្មវិធីបុណ្យ" required>
                        </div>
                        <div class="mb-2">
                            <textarea name="content" class="form-control form-control-sm" rows="2" placeholder="ខ្លឹមសារកម្មវិធីលម្អិត..." required></textarea>
                        </div>
                        <button type="submit" name="add_news" class="btn btn-sm btn-danger">បង្ហោះផ្សាយ</button>
                    </form>
                <?php endif; ?>

                <div class="news-feed">
                    <?php foreach($all_news as $news): ?>
                        <div class="p-3 border rounded mb-2 bg-white">
                            <h6 class="fw-bold text-primary"><?php echo htmlspecialchars($news['title']); ?></h6>
                            <p class="small text-muted mb-1"><?php echo htmlspecialchars($news['content']); ?></p>
                            <small class="text-muted fs-7"><i class="fa-regular fa-clock"></i> <?php echo $news['created_at']; ?></small>
                        </div>
                    <?php endforeach; if(empty($all_news)) echo "<p class='text-muted'>មិនទាន់មានព័ត៌មាននៅឡើយទេ។</p>"; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <?php if($_SESSION['user_role'] === 'Admin'): ?>
                <div class="card shadow-sm p-4 bg-white">
                    <h4 class="text-danger fw-bold border-bottom pb-2"><i class="fa-solid fa-user-gear text-warning"></i> គ្រប់គ្រងសិទ្ធិអ្នកប្រើប្រាស់ (Permissions)</h4>
                    <div class="table-responsive" style="max-height: 400px;">
                        <table class="table table-sm table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>ឈ្មោះ</th>
                                    <th>សិទ្ធិ</th>
                                    <th>ទំព័រអនុញ្ញាត</th>
                                    <th>សកម្មភាព</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($all_users as $u): ?>
                                    <tr>
                                        <form method="POST">
                                            <input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
                                            <td><small class="fw-bold"><?php echo htmlspecialchars($u['name']); ?></small></td>
                                            <td>
                                                <select name="role" class="form-select form-select-sm px-1">
                                                    <option value="Admin" <?php if($u['role']=='Admin') echo 'selected'; ?>>Admin</option>
                                                    <option value="Permission User" <?php if($u['role']=='Permission User') echo 'selected'; ?>>Permission User</option>
                                                    <option value="Normal User" <?php if($u['role']=='Normal User') echo 'selected'; ?>>Normal User</option>
                                                </select>
                                            </td>
                                            <td>
                                                <select name="assigned_page" class="form-select form-select-sm px-1">
                                                    <option value="">None</option>
                                                    <option value="monks.php" <?php if($u['assigned_page']=='monks.php') echo 'selected'; ?>>ចំនួនព្រះសង្ឃ</option>
                                                    <option value="adsen.php" <?php if($u['assigned_page']=='adsen.php') echo 'selected'; ?>>អវត្តមានឆាន់</option>
                                                    <option value="car_payment.php" <?php if($u['assigned_page']=='car_payment.php') echo 'selected'; ?>>បង់ថ្លៃឡាន</option>
                                                    <option value="absent.php" <?php if($u['assigned_page']=='absent.php') echo 'selected'; ?>>អវត្តមានរៀន</option>
                                                </select>
                                            </td>
                                            <td>
                                                <button type="submit" name="update_role" class="btn btn-sm btn-success py-0 px-2"><i class="fa-solid fa-floppy-disk"></i></button>
                                            </td>
                                        </form>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php else: ?>
                <div class="card shadow-sm p-4 bg-white text-center">
                    <i class="fa-solid fa-shield text-muted display-4 mb-3"></i>
                    <h5>ស្ថានភាពសិទ្ធិគណនីរបស់អ្នក</h5>
                    <p class="badge bg-primary text-wrap px-3 py-2 fs-6 mt-2"><?php echo $_SESSION['user_role']; ?></p>
                    <?php if($_SESSION['user_role'] === 'Permission User'): ?>
                        <p class="text-muted mt-2">ទំព័រដែលអ្នកអាចកែប្រែបានគឺ៖ <br><strong class="text-danger"><?php echo $_SESSION['assigned_page']; ?></strong></p>
                    <?php else: ?>
                        <p class="text-muted mt-2 text-start small">ចំណាំ៖ ក្នុងនាមជា Normal User អ្នកអាចមើលឃើញទិន្នន័យទាំងអស់នៅលើប្រព័ន្ធ ប៉ុន្តែមិនអាចបន្ថែម កែប្រែ ឬលុបទិន្នន័យបានឡើយ។</p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php require_once 'includes/footer.php'; ?>