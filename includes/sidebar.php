<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<nav id="sidebar">
    <div class="sidebar-header">
        <i class="fa-solid fa-user-shield fs-3 text-warning"></i>
        <h6 class="mt-2 mb-0"><?php echo htmlspecialchars($_SESSION['user_name']); ?></h6>
        <small class="text-warning"><?php echo htmlspecialchars($_SESSION['user_role']); ?></small>
    </div>

    <ul class="list-unstyled components">
        <li class="<?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
            <a href="dashboard.php"><i class="fa-solid fa-gauge me-2"></i> ទំព័រដើម (Dashboard)</a>
        </li>
        <li class="<?php echo $current_page == 'monks.php' ? 'active' : ''; ?>">
            <a href="monks.php"><i class="fa-solid fa-users me-2"></i> ចំនួនព្រះសង្ឃ</a>
        </li>
        <li class="<?php echo $current_page == 'adsen.php' ? 'active' : ''; ?>">
            <a href="adsen.php"><i class="fa-solid fa-bowl-food me-2"></i> ព្រះសង្ឃមិនទើងឆាន់</a>
        </li>
        <li class="<?php echo $current_page == 'car_payment.php' ? 'active' : ''; ?>">
            <a href="car_payment.php"><i class="fa-solid fa-bus me-2"></i> ព្រះសង្ឃបង់ថ្លៃឡាន</a>
        </li>
        <li class="<?php echo $current_page == 'absent.php' ? 'active' : ''; ?>">
            <a href="absent.php"><i class="fa-solid fa-graduation-cap me-2"></i> ព្រះសង្ឃអវត្តមានរៀន</a>
        </li>
        <hr class="bg-light my-2 mx-3">
        <li>
            <a href="logout.php" class="text-danger"><i class="fa-solid fa-right-from-bracket me-2"></i> ចាកចេញ</a>
        </li>
    </ul>
</nav>