<?php 
function active($page) {
    $current_page = basename($_SERVER['PHP_SELF']);
    return $current_page === $page ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <aside>
            <div class="top">

                <div class="logo">
                    <span class="material-icons-sharp">school</span>
                    <h2>PRESENCE<span class="danger">.TOGGLE</span></h2>
                </div>

                <div class="close" id="close-btn">
                    <span class="material-icons-sharp">close</span>
                </div>
            </div>

            <div class="sidebar">
                <a href="dashboard.php"  class="<?php echo active('dashboard.php'); ?>">
                    <span class="material-icons-sharp">grid_view</span>
                    <h3>Dashboard</h3>
                </a>
                <a href="#">
                    <span class="material-icons-sharp">person_outline</span>
                    <h3>Students</h3>
                </a>
                <a href="#">
                    <span class="material-icons-sharp">assignment_ind</span>
                    <h3>Change profile</h3>
                </a>
                <a href="#analytics">
                    <span class="material-icons-sharp">insights</span>
                    <h3>Analytics</h3>
                </a>
                <a href="#">
                    <span class="material-icons-sharp">mail_outline</span>
                    <h3>Messages</h3>
                    <span class="message-count">26</span>
                </a>
                <a href="list_seance.php" class="<?php echo active('list_seance.php'); ?>">
                    <span class="material-icons-sharp">inventory</span>
                    <h3>seances list</h3>
                </a>
                <a href="#">
                    <span class="material-icons-sharp">report_gmailerrorred</span>
                    <h3>Report</h3>
                </a>
                <a href="#">
                    <span class="material-icons-sharp">settings</span>
                    <h3>Settings</h3>
                </a>
                <a href="create_seance.php" class="<?php echo active('create_seance.php'); ?>">
                    <span class="material-icons-sharp">add</span>
                    <h3>Create seance</h3>
                </a>
                <a href="../logout.php">
                    <span class="material-icons-sharp">logout</span>
                    <h3>Logout</h3>
                </a>
            </div>
        </aside>
</body>
</html>