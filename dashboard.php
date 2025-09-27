<?php
session_start();
include '../sql/sql.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
error_log("");

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

// Check database connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

?>

<!DOCTYPE html><!--
Template Name: Tailwise - Admin Dashboard Template
Author: Left4code
Website: http://www.left4code.com/
Contact: muhammadrizki@left4code.com
Purchase: https://themeforest.net/user/left4code/portfolio
Renew Support: https://themeforest.net/user/left4code/portfolio
License: You must have a valid license purchased only from themeforest(the above link) in order to legally use the theme for your project.
-->
<html xmlns="http://www.w3.org/1999/xhtml" class="opacity-0" lang="en"><!-- BEGIN: Head -->

<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="lGySnvnRREog5OmnfEcNX9WYK2csVwKZ9B7vW5y9">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Tailwise admin is super flexible, powerful, clean & modern responsive tailwind admin template with unlimited possibilities.">
    <meta name="keywords" content="admin template, Tailwise Admin Template, dashboard template, flat admin template, responsive admin template, web app">
    <meta name="author" content="LEFT4CODE">
    <title>Tailwise - Admin Dashboard Template</title>
    <!-- BEGIN: CSS Assets-->
    <link rel="stylesheet" href="../dist/css/vendors/tippy.css">
    <link rel="stylesheet" href="../dist/css/vendors/zoom-vanilla.css">
    <link rel="stylesheet" href="../dist/css/vendors/simplebar.css">
    <link rel="stylesheet" href="../dist/css/themes/shuriken.css">
    <link rel="stylesheet" href="../dist/css/app.css"> <!-- END: CSS Assets-->
</head>
<!-- END: Head -->

<body>
    
    <div class="shuriken before:content-[''] before:z-[-1] before:w-screen before:bg-slate-50 before:top-0 before:h-screen before:fixed before:bg-texture-black before:bg-contain before:bg-fixed before:bg-[center_-20rem] before:bg-no-repeat">
        <div class="h-screen relative loading-page loading-page--before-hide [&.loading-page--before-hide]:before:block [&.loading-page--hide]:before:opacity-0 before:content-[''] before:transition-opacity before:duration-300 before:hidden before:inset-0 before:h-screen before:w-screen before:fixed before:bg-gradient-to-b before:from-theme-1 before:to-theme-2 before:z-[60] [&.loading-page--before-hide]:after:block [&.loading-page--hide]:after:opacity-0 after:content-[''] after:transition-opacity after:duration-300 after:hidden after:h-16 after:w-16 after:animate-pulse after:fixed after:opacity-50 after:inset-0 after:m-auto after:bg-loading-puff after:bg-cover after:z-[61]">
            <div class="xl:ml-0 shadow-xl transition-[margin,padding] duration-300 xl:shadow-none fixed top-0 left-0 z-50 side-menu group after:content-[''] after:fixed after:inset-0 after:bg-black/80 after:xl:hidden side-menu--collapsed [&.side-menu--mobile-menu-open]:ml-0 [&.side-menu--mobile-menu-open]:after:block -ml-[275px] after:hidden">
                <div class="close-mobile-menu fixed ml-[275px] w-10 h-10 items-center justify-center xl:hidden z-50 [&.close-mobile-menu--mobile-menu-open]:flex hidden">
                    <a class="mt-5 ml-5" href="">
                        <i data-tw-merge="" data-lucide="x" class="stroke-[1] w-8 h-8 text-white"></i>
                    </a>
                </div>
                <?php include 'sidemenu.php'; ?>
                <?php include 'topbar.php'; ?>
            </div>
            <div class="content transition-[margin,width] duration-100 px-5 pt-[39px] pb-16 content--compact xl:ml-[275px] [&amp;.content--compact]:xl:ml-[91px]">
                <div class="container mt-[65px]">
                    <div class="grid grid-cols-12 gap-x-6 gap-y-10">
                        <div class="col-span-12">
                        <div class="flex flex-col gap-y-3 md:h-10 md:flex-row md:items-center">
                                <div class="text-base font-medium group-[.mode--light]:text-white">
                                    DASHBOARD
                                </div>
                            </div>
                            <div class="mt-3.5 grid grid-cols-12 gap-5">
                                <!-- Special Orders Card -->
                                <div class="box box--stacked col-span-12 flex flex-col p-5 md:col-span-6 2xl:col-span-3">
                                    <div class="flex items-center">
                                        <div class="flex h-12 w-12 items-center justify-center rounded-full border border-warning/10 bg-warning/10">
                                            <i data-lucide="file-text" class="stroke-[1] h-6 w-6 fill-warning/10 text-warning"></i>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-base font-medium">
                                                <?php
                                                $sql = "SELECT 
                                                    (COUNT(letters_file) + 
                                                    COUNT(serial_numbers_file) + 
                                                    COUNT(certificates_template_file)) as total 
                                                    FROM tbl_special_orders";
                                                $result = $conn->query($sql);
                                                $row = $result->fetch_assoc();
                                                echo $row['total'];
                                                ?> Total Special Orders
                                            </div>
                                            <div class="mt-0.5 text-slate-500">
                                                <div class="flex items-center rounded-full bg-warning/20 px-3 py-1 text-xs font-medium text-warning">
                                                    Special Orders Files
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Training Modules Card -->
                                <div class="box box--stacked col-span-12 flex flex-col p-5 md:col-span-6 2xl:col-span-3">
                                    <div class="flex items-center">
                                        <div class="flex h-12 w-12 items-center justify-center rounded-full border border-success/10 bg-success/10">
                                            <i data-lucide="book" class="stroke-[1] h-6 w-6 fill-success/10 text-success"></i>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-base font-medium">
                                                <?php
                                                $sql = "SELECT 
                                                    (COUNT(ms1_handbook) + 
                                                    COUNT(ms2_handbook) + 
                                                    COUNT(manual_on_drills_and_ceremonies) + 
                                                    COUNT(basic_raid_manual) + 
                                                    COUNT(patrolling_manual) + 
                                                    COUNT(arms_and_hand_signal) + 
                                                    COUNT(patrol_base_manual) + 
                                                    COUNT(iad_manual)) as total 
                                                    FROM tbl_training_modules";
                                                $result = $conn->query($sql);
                                                $row = $result->fetch_assoc();
                                                echo $row['total'];
                                                ?> Total Training Modules
                                            </div>
                                            <div class="mt-0.5 text-slate-500">
                                                <div class="flex items-center rounded-full bg-success/20 px-3 py-1 text-xs font-medium text-success">
                                                    Training Module Files
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-span-12">
                            <div class="box box--stacked">
                                <div class="flex flex-col gap-y-3 md:h-10 md:flex-row md:items-center px-5 py-5">
                                    <div class="text-base font-medium">Recent Files Overview</div>
                                </div>
                                <div class="flex justify-center items-center">
                                    <?php
                                    // Get data for pie chart - file types distribution
                                    $sql_pie = "SELECT 
                                        'Special Orders' as type,
                                        COUNT(*) as count 
                                        FROM (
                                            SELECT letters_file as file FROM tbl_special_orders WHERE letters_file IS NOT NULL
                                            UNION ALL
                                            SELECT serial_numbers_file FROM tbl_special_orders WHERE serial_numbers_file IS NOT NULL
                                            UNION ALL
                                            SELECT certificates_template_file FROM tbl_special_orders WHERE certificates_template_file IS NOT NULL
                                        ) as special_orders
                                        UNION ALL
                                        SELECT 
                                        'Training Modules' as type,
                                        COUNT(*) as count 
                                        FROM (
                                            SELECT ms1_handbook as file FROM tbl_training_modules WHERE ms1_handbook IS NOT NULL
                                            UNION ALL
                                            SELECT ms2_handbook FROM tbl_training_modules WHERE ms2_handbook IS NOT NULL
                                            UNION ALL
                                            SELECT manual_on_drills_and_ceremonies FROM tbl_training_modules WHERE manual_on_drills_and_ceremonies IS NOT NULL
                                            UNION ALL
                                            SELECT basic_raid_manual FROM tbl_training_modules WHERE basic_raid_manual IS NOT NULL
                                            UNION ALL
                                            SELECT patrolling_manual FROM tbl_training_modules WHERE patrolling_manual IS NOT NULL
                                            UNION ALL
                                            SELECT arms_and_hand_signal FROM tbl_training_modules WHERE arms_and_hand_signal IS NOT NULL
                                            UNION ALL
                                            SELECT patrol_base_manual FROM tbl_training_modules WHERE patrol_base_manual IS NOT NULL
                                            UNION ALL
                                            SELECT iad_manual FROM tbl_training_modules WHERE iad_manual IS NOT NULL
                                        ) as training_modules";
                                    
                                    $result_pie = $conn->query($sql_pie);
                                    
                                    $labels = [];
                                    $data = [];
                                    $colors = [
                                        '#FF6384', // Red
                                        '#36A2EB', // Blue
                                    ];
                                    
                                    $backgroundColor = [];
                                    $i = 0;
                                    
                                    while($row = $result_pie->fetch_assoc()) {
                                        $labels[] = $row['type'];
                                        $data[] = $row['count'];
                                        $backgroundColor[] = $colors[$i % count($colors)];
                                        $i++;
                                    }
                                    ?>
                                    <div class="w-auto h-[400px]">
                                        <canvas class="chart donut-chart donut-chart"></canvas>
                                    </div>
                                    
                                    <script>
                                        document.addEventListener('DOMContentLoaded', function() {
                                            const ctx = document.querySelector('.donut-chart').getContext('2d');
                                            
                                            new Chart(ctx, {
                                                type: 'doughnut',
                                                data: {
                                                    labels: <?php echo json_encode($labels); ?>,
                                                    datasets: [{
                                                        data: <?php echo json_encode($data); ?>,
                                                        backgroundColor: <?php echo json_encode($backgroundColor); ?>,
                                                        borderWidth: 0,
                                                        cutout: '80%'
                                                    }]
                                                },
                                                options: {
                                                    responsive: true,
                                                    maintainAspectRatio: false,
                                                    plugins: {
                                                        legend: {
                                                            position: 'bottom',
                                                            labels: {
                                                                padding: 20,
                                                                font: {
                                                                    size: 14
                                                                },
                                                                usePointStyle: true
                                                            }
                                                        },
                                                       
                                                        tooltip: {
                                                            callbacks: {
                                                                label: function(context) {
                                                                    const label = context.label || '';
                                                                    const value = context.raw || 0;
                                                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                                                    const percentage = ((value / total) * 100).toFixed(1);
                                                                    return `${label}: ${value} (${percentage}%)`;
                                                                }
                                                            }
                                                        }
                                                    }
                                                }
                                            });
                                        });
                                    </script>
                                </div>
                            </div>
                        </div>
                        <div class="col-span-12">
                            <div class="flex flex-col gap-y-3 md:h-10 md:flex-row md:items-center">
                                <div class="text-base font-medium">Recent Training Modules</div>
                                <div class="flex flex-col gap-x-3 gap-y-2 sm:flex-row md:ml-auto">
                                    <div class="relative">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="search" class="lucide lucide-search absolute inset-y-0 left-0 z-10 my-auto ml-3 h-4 w-4 stroke-[1.3] text-slate-500"><circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.3-4.3"></path></svg>
                                        <input type="text" id="searchInput" placeholder="Search modules..." onkeyup="searchModules()" class="disabled:bg-slate-100 disabled:cursor-not-allowed dark:disabled:bg-darkmode-800/50 dark:disabled:border-transparent [&[readonly]]:bg-slate-100 [&[readonly]]:cursor-not-allowed [&[readonly]]:dark:bg-darkmode-800/50 [&[readonly]]:dark:border-transparent transition duration-200 ease-in-out w-full text-sm border-slate-200 shadow-sm placeholder:text-slate-400/90 focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus:border-primary focus:border-opacity-40 dark:bg-darkmode-800 dark:border-transparent dark:focus:ring-slate-700 dark:focus:ring-opacity-50 dark:placeholder:text-slate-500/80 rounded-[0.5rem] pl-9 sm:w-64">
                                    </div>
                                </div>
                            </div>
                            <div class="mt-2 overflow-auto xl:overflow-visible">
                                <table class="w-full text-left border-separate border-spacing-y-[10px]">
                                    <thead>
                                        <tr>
                                            <th class="px-5 py-3 font-medium">Module Name</th>
                                            <th class="px-5 py-3 font-medium">File</th>
                                            <th class="px-5 py-3 font-medium">Status</th>
                                            <th class="px-5 py-3 font-medium">Date Added</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                        // Number of records per page
                                        $records_per_page = isset($_GET['per_page']) ? (int)$_GET['per_page'] : 10;
                                        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                                        $offset = ($page - 1) * $records_per_page;

                                        // Get total records count for pagination
                                        $total_query = "SELECT COUNT(*) as total FROM (
                                            SELECT id FROM tbl_training_modules WHERE ms1_handbook IS NOT NULL
                                            UNION ALL
                                            SELECT id FROM tbl_training_modules WHERE ms2_handbook IS NOT NULL
                                            UNION ALL
                                            SELECT id FROM tbl_training_modules WHERE manual_on_drills_and_ceremonies IS NOT NULL
                                            UNION ALL
                                            SELECT id FROM tbl_training_modules WHERE basic_raid_manual IS NOT NULL
                                            UNION ALL
                                            SELECT id FROM tbl_training_modules WHERE patrolling_manual IS NOT NULL
                                            UNION ALL
                                            SELECT id FROM tbl_training_modules WHERE arms_and_hand_signal IS NOT NULL
                                            UNION ALL
                                            SELECT id FROM tbl_training_modules WHERE patrol_base_manual IS NOT NULL
                                            UNION ALL
                                            SELECT id FROM tbl_training_modules WHERE iad_manual IS NOT NULL
                                        ) as total_files";
                                        
                                        $total_result = $conn->query($total_query);
                                        $total_row = $total_result->fetch_assoc();
                                        $total_records = $total_row['total'];
                                        $total_pages = ceil($total_records / $records_per_page);

                                        // Fetch training modules with pagination
                                        $query = "SELECT * FROM tbl_training_modules ORDER BY created_at DESC LIMIT $offset, $records_per_page";
                                        $result = $conn->query($query);

                                        if ($result && $result->num_rows > 0) {
                                            while($row = $result->fetch_assoc()) {
                                                $module_types = [
                                                    'ms1_handbook' => 'MS1 Handbook',
                                                    'ms2_handbook' => 'MS2 Handbook',
                                                    'manual_on_drills_and_ceremonies' => 'Manual on Drills',
                                                    'basic_raid_manual' => 'Basic Raid Manual',
                                                    'patrolling_manual' => 'Patrolling Manual',
                                                    'arms_and_hand_signal' => 'Arms and Hand Signal',
                                                    'patrol_base_manual' => 'Patrol Base Manual',
                                                    'iad_manual' => 'IAD Manual'
                                                ];

                                                foreach ($module_types as $field => $display_name) {
                                                    if (!empty($row[$field])) {
                                                        $status_color = $row['status'] == 'active' ? 'text-success' : 'text-danger';
                                                        $status_icon = $row['status'] == 'active' ? 'check-circle' : 'x-circle';
                                    ?>
                                        <tr class="[&_td]:last:border-b-0">
                                            <td class="px-5 border-b dark:border-darkmode-300 box rounded-l-none rounded-r-none border-x-0 shadow-[5px_3px_5px_#00000005] first:rounded-l-[0.6rem] first:border-l last:rounded-r-[0.6rem] last:border-r dark:bg-darkmode-600">
                                                <div class="flex items-center">
                                                    <i data-lucide="file-text" class="stroke-[1] w-5 h-5 text-primary"></i>
                                                    <div class="ml-3.5">
                                                        <a class="whitespace-nowrap font-medium" href="../uploads/training-modules/<?php echo htmlspecialchars($row[$field]); ?>" target="_blank">
                                                            <?php echo $display_name; ?>
                                                        </a>
                                                        <div class="mt-0.5 whitespace-nowrap text-xs text-slate-500">
                                                            Training Module
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-5 border-b dark:border-darkmode-300 box rounded-l-none rounded-r-none border-x-0 shadow-[5px_3px_5px_#00000005] first:rounded-l-[0.6rem] first:border-l last:rounded-r-[0.6rem] last:border-r dark:bg-darkmode-600">
                                                <div class="flex items-center text-primary">
                                                    <i data-lucide="file" class="stroke-[1] w-4 h-4 mr-2"></i>
                                                    <?php echo htmlspecialchars($row[$field]); ?>
                                                </div>
                                            </td>
                                            <td class="px-5 border-b dark:border-darkmode-300 box rounded-l-none rounded-r-none border-x-0 shadow-[5px_3px_5px_#00000005] first:rounded-l-[0.6rem] first:border-l last:rounded-r-[0.6rem] last:border-r dark:bg-darkmode-600">
                                                <div class="flex items-center <?php echo $status_color; ?>">
                                                    <i data-lucide="<?php echo $status_icon; ?>" class="stroke-[1] w-4 h-4 mr-2"></i>
                                                    <?php echo ucfirst($row['status']); ?>
                                    </div>
                                            </td>
                                            <td class="px-5 border-b dark:border-darkmode-300 box rounded-l-none rounded-r-none border-x-0 shadow-[5px_3px_5px_#00000005] first:rounded-l-[0.6rem] first:border-l last:rounded-r-[0.6rem] last:border-r dark:bg-darkmode-600">
                                                <?php echo date('M d, Y', strtotime($row['created_at'])); ?>
                                            </td>
                                            
                                        </tr>
                                    <?php
                                                    }
                                                }
                                            }
                                        } else {
                                    ?>
                                        <tr>
                                            <td colspan="5" class="px-5 py-4 text-center text-slate-500">
                                                No training modules found
                                            </td>
                                        </tr>
                                    <?php
                                        }
                                    ?>
                                    </tbody>
                                </table>
                                
                                <!-- Pagination -->
                                <?php if($total_pages > 1): ?>
                                <div class="flex flex-wrap items-center justify-between mt-5">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <select class="disabled:bg-slate-100 disabled:cursor-not-allowed dark:disabled:bg-darkmode-800/50 [&[readonly]]:bg-slate-100 [&[readonly]]:cursor-not-allowed [&[readonly]]:dark:bg-darkmode-800/50 transition duration-200 ease-in-out w-full text-sm border-slate-200 shadow-sm rounded-[0.5rem] py-2 px-3 pr-8 focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus:border-primary focus:border-opacity-40 dark:bg-darkmode-800 dark:border-transparent dark:focus:ring-slate-700 dark:focus:ring-opacity-50 group-[.form-inline]:flex-1 group-[.input-group]:rounded-none group-[.input-group]:[&:not(:first-child)]:border-l-transparent group-[.input-group]:first:rounded-l group-[.input-group]:last:rounded-r group-[.input-group]:z-10 sm:w-20" onchange="window.location.href='?page=1&per_page=' + this.value">
                                            <option value="10" <?php echo $records_per_page == 10 ? 'selected' : ''; ?>>10</option>
                                            <option value="25" <?php echo $records_per_page == 25 ? 'selected' : ''; ?>>25</option>
                                            <option value="35" <?php echo $records_per_page == 35 ? 'selected' : ''; ?>>35</option>
                                            <option value="50" <?php echo $records_per_page == 50 ? 'selected' : ''; ?>>50</option>
                                        </select>
                                        <span class="text-slate-600">entries per page</span>
                                    </div>
                                    
                                    <nav class="flex items-center gap-1">
                                        <a href="?page=1&per_page=<?php echo $records_per_page; ?>" class="transition duration-200 border shadow-sm inline-flex items-center justify-center py-2 px-3 rounded-md font-medium cursor-pointer focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus-visible:outline-none dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:hover:not(:disabled)]:bg-opacity-90 [&:hover:not(:disabled)]:border-opacity-90 [&:not(button)]:text-center disabled:opacity-70 disabled:cursor-not-allowed border-secondary text-slate-500 dark:border-darkmode-100/40 dark:text-slate-300 [&:hover:not(:disabled)]:bg-secondary/20 [&:hover:not(:disabled)]:dark:bg-darkmode-100/10">
                                            <i data-lucide="chevrons-left" class="stroke-[1] h-4 w-4"></i>
                                        </a>
                                        <a href="?page=<?php echo max($page - 1, 1); ?>&per_page=<?php echo $records_per_page; ?>" class="transition duration-200 border shadow-sm inline-flex items-center justify-center py-2 px-3 rounded-md font-medium cursor-pointer focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus-visible:outline-none dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:hover:not(:disabled)]:bg-opacity-90 [&:hover:not(:disabled)]:border-opacity-90 [&:not(button)]:text-center disabled:opacity-70 disabled:cursor-not-allowed border-secondary text-slate-500 dark:border-darkmode-100/40 dark:text-slate-300 [&:hover:not(:disabled)]:bg-secondary/20 [&:hover:not(:disabled)]:dark:bg-darkmode-100/10">
                                            <i data-lucide="chevron-left" class="stroke-[1] h-4 w-4"></i>
                                        </a>
                                        
                                        <?php
                                        $start_page = max(1, min($page - 2, $total_pages - 4));
                                        $end_page = min($total_pages, max(5, $page + 2));
                                        
                                        for($i = $start_page; $i <= $end_page; $i++):
                                        ?>
                                        <a href="?page=<?php echo $i; ?>&per_page=<?php echo $records_per_page; ?>" 
                                           class="transition duration-200 border shadow-sm inline-flex items-center justify-center py-2 px-3 rounded-md font-medium cursor-pointer focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus-visible:outline-none dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:hover:not(:disabled)]:bg-opacity-90 [&:hover:not(:disabled)]:border-opacity-90 [&:not(button)]:text-center disabled:opacity-70 disabled:cursor-not-allowed min-w-[40px] <?php echo ($i == $page) ? 'bg-primary border-primary text-white dark:border-primary' : 'border-secondary text-slate-500 dark:border-darkmode-100/40 dark:text-slate-300 [&:hover:not(:disabled)]:bg-secondary/20 [&:hover:not(:disabled)]:dark:bg-darkmode-100/10'; ?>">
                                            <?php echo $i; ?>
                                        </a>
                                        <?php endfor; ?>
                                        
                                        <a href="?page=<?php echo min($page + 1, $total_pages); ?>&per_page=<?php echo $records_per_page; ?>" class="transition duration-200 border shadow-sm inline-flex items-center justify-center py-2 px-3 rounded-md font-medium cursor-pointer focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus-visible:outline-none dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:hover:not(:disabled)]:bg-opacity-90 [&:hover:not(:disabled)]:border-opacity-90 [&:not(button)]:text-center disabled:opacity-70 disabled:cursor-not-allowed border-secondary text-slate-500 dark:border-darkmode-100/40 dark:text-slate-300 [&:hover:not(:disabled)]:bg-secondary/20 [&:hover:not(:disabled)]:dark:bg-darkmode-100/10">
                                            <i data-lucide="chevron-right" class="stroke-[1] h-4 w-4"></i>
                                        </a>
                                        <a href="?page=<?php echo $total_pages; ?>&per_page=<?php echo $records_per_page; ?>" class="transition duration-200 border shadow-sm inline-flex items-center justify-center py-2 px-3 rounded-md font-medium cursor-pointer focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus-visible:outline-none dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:hover:not(:disabled)]:bg-opacity-90 [&:hover:not(:disabled)]:border-opacity-90 [&:not(button)]:text-center disabled:opacity-70 disabled:cursor-not-allowed border-secondary text-slate-500 dark:border-darkmode-100/40 dark:text-slate-300 [&:hover:not(:disabled)]:bg-secondary/20 [&:hover:not(:disabled)]:dark:bg-darkmode-100/10">
                                            <i data-lucide="chevrons-right" class="stroke-[1] h-4 w-4"></i>
                                        </a>
                                    </nav>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-span-12">
                            <div class="flex flex-col gap-y-3 md:h-10 md:flex-row md:items-center">
                                <div class="text-base font-medium">Recent Special Orders</div>
                                <div class="flex flex-col gap-x-3 gap-y-2 sm:flex-row md:ml-auto">
                                    <div class="relative">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="search" class="lucide lucide-search absolute inset-y-0 left-0 z-10 my-auto ml-3 h-4 w-4 stroke-[1.3] text-slate-500"><circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.3-4.3"></path></svg>
                                        <input type="text" id="searchSpecialOrders" placeholder="Search special orders..." onkeyup="searchSpecialOrders()" class="disabled:bg-slate-100 disabled:cursor-not-allowed dark:disabled:bg-darkmode-800/50 dark:disabled:border-transparent [&[readonly]]:bg-slate-100 [&[readonly]]:cursor-not-allowed [&[readonly]]:dark:bg-darkmode-800/50 [&[readonly]]:dark:border-transparent transition duration-200 ease-in-out w-full text-sm border-slate-200 shadow-sm placeholder:text-slate-400/90 focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus:border-primary focus:border-opacity-40 dark:bg-darkmode-800 dark:border-transparent dark:focus:ring-slate-700 dark:focus:ring-opacity-50 dark:placeholder:text-slate-500/80 rounded-[0.5rem] pl-9 sm:w-64">
                                    </div>
                                </div>
                            </div>
                            <div class="mt-2 overflow-auto xl:overflow-visible">
                                <table class="w-full text-left border-separate border-spacing-y-[10px]">
                                    <thead>
                                        <tr>
                                            <th class="px-5 py-3 font-medium">Document Type</th>
                                            <th class="px-5 py-3 font-medium">File</th>
                                            <th class="px-5 py-3 font-medium">Status</th>
                                            <th class="px-5 py-3 font-medium">Date Added</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                        // Number of records per page for special orders
                                        $so_records_per_page = isset($_GET['so_per_page']) ? (int)$_GET['so_per_page'] : 10;
                                        $so_page = isset($_GET['so_page']) ? (int)$_GET['so_page'] : 1;
                                        $so_offset = ($so_page - 1) * $so_records_per_page;

                                        // Get total records count for pagination
                                        $so_total_query = "SELECT COUNT(*) as total FROM (
                                            SELECT id FROM tbl_special_orders WHERE letters_file IS NOT NULL
                                            UNION ALL
                                            SELECT id FROM tbl_special_orders WHERE serial_numbers_file IS NOT NULL
                                            UNION ALL
                                            SELECT id FROM tbl_special_orders WHERE certificates_template_file IS NOT NULL
                                        ) as total_files";
                                        
                                        $so_total_result = $conn->query($so_total_query);
                                        $so_total_row = $so_total_result->fetch_assoc();
                                        $so_total_records = $so_total_row['total'];
                                        $so_total_pages = ceil($so_total_records / $so_records_per_page);

                                        // Fetch special orders with pagination
                                        $so_query = "SELECT * FROM tbl_special_orders ORDER BY created_at DESC LIMIT $so_offset, $so_records_per_page";
                                        $so_result = $conn->query($so_query);

                                        if ($so_result && $so_result->num_rows > 0) {
                                            while($row = $so_result->fetch_assoc()) {
                                                $document_types = [
                                                    'letters_file' => 'Letters',
                                                    'serial_numbers_file' => 'Serial Numbers',
                                                    'certificates_template_file' => 'Certificates Template'
                                                ];

                                                foreach ($document_types as $field => $display_name) {
                                                    if (!empty($row[$field])) {
                                                        $status_color = $row['status'] == 'active' ? 'text-success' : 'text-danger';
                                                        $status_icon = $row['status'] == 'active' ? 'check-circle' : 'x-circle';
                                    ?>
                                        <tr class="[&_td]:last:border-b-0">
                                            <td class="px-5 border-b dark:border-darkmode-300 box rounded-l-none rounded-r-none border-x-0 shadow-[5px_3px_5px_#00000005] first:rounded-l-[0.6rem] first:border-l last:rounded-r-[0.6rem] last:border-r dark:bg-darkmode-600">
                                                <div class="flex items-center">
                                                    <i data-lucide="file-text" class="stroke-[1] w-5 h-5 text-primary"></i>
                                                    <div class="ml-3.5">
                                                        <a class="whitespace-nowrap font-medium" href="../uploads/special-orders/<?php echo htmlspecialchars($row[$field]); ?>" target="_blank">
                                                            <?php echo $display_name; ?>
                                                        </a>
                                                        <div class="mt-0.5 whitespace-nowrap text-xs text-slate-500">
                                                            Special Order
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-5 border-b dark:border-darkmode-300 box rounded-l-none rounded-r-none border-x-0 shadow-[5px_3px_5px_#00000005] first:rounded-l-[0.6rem] first:border-l last:rounded-r-[0.6rem] last:border-r dark:bg-darkmode-600">
                                                        <div class="flex items-center text-primary">
                                                    <i data-lucide="file" class="stroke-[1] w-4 h-4 mr-2"></i>
                                                    <?php echo htmlspecialchars($row[$field]); ?>
                                                </div>
                                            </td>
                                            <td class="px-5 border-b dark:border-darkmode-300 box rounded-l-none rounded-r-none border-x-0 shadow-[5px_3px_5px_#00000005] first:rounded-l-[0.6rem] first:border-l last:rounded-r-[0.6rem] last:border-r dark:bg-darkmode-600">
                                                <div class="flex items-center <?php echo $status_color; ?>">
                                                    <i data-lucide="<?php echo $status_icon; ?>" class="stroke-[1] w-4 h-4 mr-2"></i>
                                                    <?php echo ucfirst($row['status']); ?>
                                                </div>
                                            </td>
                                            <td class="px-5 border-b dark:border-darkmode-300 box rounded-l-none rounded-r-none border-x-0 shadow-[5px_3px_5px_#00000005] first:rounded-l-[0.6rem] first:border-l last:rounded-r-[0.6rem] last:border-r dark:bg-darkmode-600">
                                                            <?php echo date('M d, Y', strtotime($row['created_at'])); ?>
                                                    </td>
                                                </tr>
                                    <?php
                                                    }
                                                }
                                            }
                                        } else {
                                    ?>
                                        <tr>
                                            <td colspan="4" class="px-5 py-4 text-center text-slate-500">
                                                No special orders found
                                            </td>
                                        </tr>
                                    <?php
                                        }
                                    ?>
                                    </tbody>
                                </table>
                                
                                <!-- Pagination for Special Orders -->
                                <?php if($so_total_pages > 1): ?>
                                <div class="flex flex-wrap items-center justify-between mt-5">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <select class="disabled:bg-slate-100 disabled:cursor-not-allowed dark:disabled:bg-darkmode-800/50 [&[readonly]]:bg-slate-100 [&[readonly]]:cursor-not-allowed [&[readonly]]:dark:bg-darkmode-800/50 transition duration-200 ease-in-out w-full text-sm border-slate-200 shadow-sm rounded-[0.5rem] py-2 px-3 pr-8 focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus:border-primary focus:border-opacity-40 dark:bg-darkmode-800 dark:border-transparent dark:focus:ring-slate-700 dark:focus:ring-opacity-50 group-[.form-inline]:flex-1 group-[.input-group]:rounded-none group-[.input-group]:[&:not(:first-child)]:border-l-transparent group-[.input-group]:first:rounded-l group-[.input-group]:last:rounded-r group-[.input-group]:z-10 sm:w-20" onchange="window.location.href='?so_page=1&so_per_page=' + this.value">
                                            <option value="10" <?php echo $so_records_per_page == 10 ? 'selected' : ''; ?>>10</option>
                                            <option value="25" <?php echo $so_records_per_page == 25 ? 'selected' : ''; ?>>25</option>
                                            <option value="35" <?php echo $so_records_per_page == 35 ? 'selected' : ''; ?>>35</option>
                                            <option value="50" <?php echo $so_records_per_page == 50 ? 'selected' : ''; ?>>50</option>
                                        </select>
                                        <span class="text-slate-600">entries per page</span>
                            </div>
                                    
                                    <nav class="flex items-center gap-1">
                                        <a href="?so_page=1&so_per_page=<?php echo $so_records_per_page; ?>" class="transition duration-200 border shadow-sm inline-flex items-center justify-center py-2 px-3 rounded-md font-medium cursor-pointer focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus-visible:outline-none dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:hover:not(:disabled)]:bg-opacity-90 [&:hover:not(:disabled)]:border-opacity-90 [&:not(button)]:text-center disabled:opacity-70 disabled:cursor-not-allowed border-secondary text-slate-500 dark:border-darkmode-100/40 dark:text-slate-300 [&:hover:not(:disabled)]:bg-secondary/20 [&:hover:not(:disabled)]:dark:bg-darkmode-100/10">
                                            <i data-lucide="chevrons-left" class="stroke-[1] h-4 w-4"></i>
                                        </a>
                                        <a href="?so_page=<?php echo max($so_page - 1, 1); ?>&so_per_page=<?php echo $so_records_per_page; ?>" class="transition duration-200 border shadow-sm inline-flex items-center justify-center py-2 px-3 rounded-md font-medium cursor-pointer focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus-visible:outline-none dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:hover:not(:disabled)]:bg-opacity-90 [&:hover:not(:disabled)]:border-opacity-90 [&:not(button)]:text-center disabled:opacity-70 disabled:cursor-not-allowed border-secondary text-slate-500 dark:border-darkmode-100/40 dark:text-slate-300 [&:hover:not(:disabled)]:bg-secondary/20 [&:hover:not(:disabled)]:dark:bg-darkmode-100/10">
                                            <i data-lucide="chevron-left" class="stroke-[1] h-4 w-4"></i>
                                        </a>
                                        
                                            <?php
                                        $so_start_page = max(1, min($so_page - 2, $so_total_pages - 4));
                                        $so_end_page = min($so_total_pages, max(5, $so_page + 2));
                                        
                                        for($i = $so_start_page; $i <= $so_end_page; $i++):
                                        ?>
                                        <a href="?so_page=<?php echo $i; ?>&so_per_page=<?php echo $so_records_per_page; ?>" 
                                           class="transition duration-200 border shadow-sm inline-flex items-center justify-center py-2 px-3 rounded-md font-medium cursor-pointer focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus-visible:outline-none dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:hover:not(:disabled)]:bg-opacity-90 [&:hover:not(:disabled)]:border-opacity-90 [&:not(button)]:text-center disabled:opacity-70 disabled:cursor-not-allowed min-w-[40px] <?php echo ($i == $so_page) ? 'bg-primary border-primary text-white dark:border-primary' : 'border-secondary text-slate-500 dark:border-darkmode-100/40 dark:text-slate-300 [&:hover:not(:disabled)]:bg-secondary/20 [&:hover:not(:disabled)]:dark:bg-darkmode-100/10'; ?>">
                                            <?php echo $i; ?>
                                        </a>
                                            <?php endfor; ?>

                                        <a href="?so_page=<?php echo min($so_page + 1, $so_total_pages); ?>&so_per_page=<?php echo $so_records_per_page; ?>" class="transition duration-200 border shadow-sm inline-flex items-center justify-center py-2 px-3 rounded-md font-medium cursor-pointer focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus-visible:outline-none dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:hover:not(:disabled)]:bg-opacity-90 [&:hover:not(:disabled)]:border-opacity-90 [&:not(button)]:text-center disabled:opacity-70 disabled:cursor-not-allowed border-secondary text-slate-500 dark:border-darkmode-100/40 dark:text-slate-300 [&:hover:not(:disabled)]:bg-secondary/20 [&:hover:not(:disabled)]:dark:bg-darkmode-100/10">
                                            <i data-lucide="chevron-right" class="stroke-[1] h-4 w-4"></i>
                                        </a>
                                        <a href="?so_page=<?php echo $so_total_pages; ?>&so_per_page=<?php echo $so_records_per_page; ?>" class="transition duration-200 border shadow-sm inline-flex items-center justify-center py-2 px-3 rounded-md font-medium cursor-pointer focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus-visible:outline-none dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:hover:not(:disabled)]:bg-opacity-90 [&:hover:not(:disabled)]:border-opacity-90 [&:not(button)]:text-center disabled:opacity-70 disabled:cursor-not-allowed border-secondary text-slate-500 dark:border-darkmode-100/40 dark:text-slate-300 [&:hover:not(:disabled)]:bg-secondary/20 [&:hover:not(:disabled)]:dark:bg-darkmode-100/10">
                                            <i data-lucide="chevrons-right" class="stroke-[1] h-4 w-4"></i>
                                        </a>
                                    </nav>
                                </div>
                                        <?php endif; ?>
                            </div>
                        </div>
                        
                        <!-- Add search function for special orders -->
                        <script>
                        function searchSpecialOrders() {
                            let input = document.getElementById('searchSpecialOrders');
                            let filter = input.value.toUpperCase();
                            let table = input.closest('.col-span-12').querySelector('table');
                            let tr = table.getElementsByTagName('tr');

                            for (let i = 1; i < tr.length; i++) {
                                let found = false;
                                let tds = tr[i].getElementsByTagName('td');
                                
                                for (let j = 0; j < tds.length; j++) {
                                    let td = tds[j];
                                    if (td) {
                                        let txtValue = td.textContent || td.innerText;
                                        if (txtValue.toUpperCase().indexOf(filter) > -1) {
                                            found = true;
                                            break;
                                        }
                                    }
                                }
                                
                                tr[i].style.display = found ? '' : 'none';
                            }
                        }
                        </script>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- BEGIN: Vendor JS Assets-->
    <script src="../dist/js/vendors/dom.js"></script>
    <script src="../dist/js/vendors/tailwind-merge.js"></script>
    <script src="../dist/js/vendors/lucide.js"></script>
    <script src="../dist/js/vendors/tab.js"></script>
    <script src="../dist/js/vendors/tippy.js"></script>
    <script src="../dist/js/vendors/popper.js"></script>
    <script src="../dist/js/vendors/dropdown.js"></script>
    <script src="../dist/js/vendors/image-zoom.js"></script>
    <script src="../dist/js/vendors/simplebar.js"></script>
    <script src="../dist/js/vendors/transition.js"></script>
    <script src="../dist/js/vendors/modal.js"></script>
    <script src="../dist/js/components/base/theme-color.js"></script>
    <script src="../dist/js/components/base/lucide.js"></script>
    <script src="../dist/js/components/base/tippy.js"></script>
    <script src="../dist/js/themes/shuriken.js"></script>
    <script src="../dist/js/components/quick-search.js"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- END: Vendor JS Assets-->
    <!-- BEGIN: Pages, layouts, components JS Assets-->
    <!-- END: Pages, layouts, components JS Assets-->

    
    <script>
        // Function to handle module editing
        function editFile(moduleId, fieldName, displayName) {
            document.getElementById('edit_module_id').value = moduleId;
            document.getElementById('edit_field_name').value = fieldName;
            document.getElementById('edit_module_label').textContent = 'Replace ' + displayName;
            
            // Show edit modal
            const editModal = tailwind.Modal.getInstance(document.querySelector('#edit-modal'));
            editModal.show();
        }

        // Function to handle module deletion
        function deleteFile(moduleId, fieldName, fileName) {
            document.getElementById('delete_module_id').value = moduleId;
            document.getElementById('delete_field_name').value = fieldName;
            
            // Show delete modal
            const deleteModal = tailwind.Modal.getInstance(document.querySelector('#delete-modal'));
            deleteModal.show();
        }

        // Function to handle module search
        function searchModules() {
            const input = document.getElementById('searchInput');
            const filter = input.value.toUpperCase();
            const table = document.querySelector('table');
            const tr = table.getElementsByTagName('tr');

            for (let i = 1; i < tr.length; i++) {
                const td = tr[i].getElementsByTagName('td');
                let txtValue = '';
                let found = false;

                for (let j = 0; j < td.length; j++) {
                    if (td[j]) {
                        txtValue = td[j].textContent || td[j].innerText;
                        if (txtValue.toUpperCase().indexOf(filter) > -1) {
                            found = true;
                            break;
                        }
                    }
                }

                tr[i].style.display = found ? '' : 'none';
            }
        }
    </script>
</body>

</html>