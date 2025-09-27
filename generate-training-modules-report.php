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

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" class="opacity-0" lang="en">
<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="lGySnvnRREog5OmnfEcNX9WYK2csVwKZ9B7vW5y9">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Tailwise admin is super flexible, powerful, clean & modern responsive tailwind admin template with unlimited possibilities.">
    <meta name="keywords" content="admin template, Tailwise Admin Template, dashboard template, flat admin template, responsive admin template, web app">
    <meta name="author" content="LEFT4CODE">
    <title>Training Modules Report - ARMAS</title>
    <link rel="stylesheet" href="../dist/css/vendors/tippy.css">
    <link rel="stylesheet" href="../dist/css/vendors/zoom-vanilla.css">
    <link rel="stylesheet" href="../dist/css/vendors/simplebar.css">
    <link rel="stylesheet" href="../dist/css/themes/shuriken.css">
    <link rel="stylesheet" href="../dist/css/app.css">
</head>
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
            <div class="content transition-[margin,width] duration-100 px-5 pt-[39px] pb-16 xl:ml-[275px] [&amp;.content--compact]:xl:ml-[91px]">
                <div class="container mt-[65px]">
                    <div class="grid grid-cols-12 gap-x-6 gap-y-10">
                        <div class="col-span-12">
                            <div class="flex flex-col gap-y-3 md:h-10 md:flex-row md:items-center">
                                <div class="text-base font-medium">
                                    Training Modules Report
                                </div>
                            </div>

                            <div class="mt-3.5 flex flex-col gap-8">
                                <!-- Statistics Grid -->
                                <div class="box box--stacked flex flex-col p-5">
                                    <div class="grid grid-cols-4 gap-5">
                                        <?php
                                        // Get file counts
                                        $counts = array();
                                        $file_queries = array(
                                            'MS1 Handbook' => 'SELECT COUNT(*) as count FROM tbl_training_modules WHERE ms1_handbook IS NOT NULL',
                                            'MS2 Handbook' => 'SELECT COUNT(*) as count FROM tbl_training_modules WHERE ms2_handbook IS NOT NULL',
                                            'Manual on Drills' => 'SELECT COUNT(*) as count FROM tbl_training_modules WHERE manual_on_drills_and_ceremonies IS NOT NULL',
                                            'Basic Raid Manual' => 'SELECT COUNT(*) as count FROM tbl_training_modules WHERE basic_raid_manual IS NOT NULL',
                                            'Patrolling Manual' => 'SELECT COUNT(*) as count FROM tbl_training_modules WHERE patrolling_manual IS NOT NULL',
                                            'Arms and Hand Signal' => 'SELECT COUNT(*) as count FROM tbl_training_modules WHERE arms_and_hand_signal IS NOT NULL',
                                            'Patrol Base Manual' => 'SELECT COUNT(*) as count FROM tbl_training_modules WHERE patrol_base_manual IS NOT NULL',
                                            'IAD Manual' => 'SELECT COUNT(*) as count FROM tbl_training_modules WHERE iad_manual IS NOT NULL',
                                            'Total Files' => 'SELECT 
                                                (COUNT(ms1_handbook) + 
                                                COUNT(ms2_handbook) + 
                                                COUNT(manual_on_drills_and_ceremonies) + 
                                                COUNT(basic_raid_manual) + 
                                                COUNT(patrolling_manual) + 
                                                COUNT(arms_and_hand_signal) + 
                                                COUNT(patrol_base_manual) + 
                                                COUNT(iad_manual)) as count 
                                                FROM tbl_training_modules'
                                        );

                                        foreach ($file_queries as $name => $query) {
                                            $result = $conn->query($query);
                                            if ($result && $row = $result->fetch_assoc()) {
                                                $counts[$name] = $row['count'];
                                            } else {
                                                $counts[$name] = 0;
                                            }
                                        }
                                        
                                        // Define icons for each type
                                        $icons = [
                                            'MS1 Handbook' => 'book',
                                            'MS2 Handbook' => 'book',
                                            'Manual on Drills' => 'file-text',
                                            'Basic Raid Manual' => 'file-text',
                                            'Patrolling Manual' => 'file-text',
                                            'Arms and Hand Signal' => 'file-text',
                                            'Patrol Base Manual' => 'file-text',
                                            'IAD Manual' => 'file-text',
                                            'Total Files' => 'files'
                                        ];

                                        // Display all file type counts
                                        foreach ($counts as $name => $count):
                                            if ($name != 'Total Files'): // Display Total Files last
                                        ?>
                                        <div class="box col-span-4 rounded-[0.6rem] border border-dashed border-slate-300/80 p-5 shadow-sm md:col-span-2 xl:col-span-1">
                                            <div class="text-base text-slate-500"><?php echo $name; ?></div>
                                            <div class="mt-1.5 text-2xl font-medium"><?php echo $count; ?></div>
                                            <div class="absolute inset-y-0 right-0 mr-5 flex flex-col justify-center">
                                                <div class="flex items-center rounded-full border border-primary/10 bg-primary/10 py-[2px] pl-[7px] pr-1 text-xs font-medium text-primary">
                                                    <i data-lucide="<?php echo $icons[$name]; ?>" class="w-4 h-4"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <?php 
                                            endif;
                                        endforeach;
                                        ?>
                                        <div class="box col-span-4 rounded-[0.6rem] border border-dashed border-slate-300/80 p-5 shadow-sm md:col-span-2 xl:col-span-1">
                                            <div class="text-base text-slate-500">Total Files</div>
                                            <div class="mt-1.5 text-2xl font-medium"><?php echo $counts['Total Files']; ?></div>
                                            <div class="absolute inset-y-0 right-0 mr-5 flex flex-col justify-center">
                                                <div class="flex items-center rounded-full border border-primary/10 bg-primary/10 py-[2px] pl-[7px] pr-1 text-xs font-medium text-primary">
                                                    <i data-lucide="files" class="w-4 h-4"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Training Modules Table -->
                                <div class="box box--stacked flex flex-col">
                                    <div class="flex flex-col gap-y-2 p-5 sm:flex-row sm:items-center">
                                        <div>
                                            <div class="relative">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="search" class="lucide lucide-search absolute inset-y-0 left-0 z-10 my-auto ml-3 h-4 w-4 stroke-[1.3] text-slate-500"><circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.3-4.3"></path></svg>
                                                <input type="text" id="searchInput" placeholder="Search modules..." onkeyup="searchModules()" class="disabled:bg-slate-100 disabled:cursor-not-allowed dark:disabled:bg-darkmode-800/50 dark:disabled:border-transparent [&[readonly]]:bg-slate-100 [&[readonly]]:cursor-not-allowed [&[readonly]]:dark:bg-darkmode-800/50 [&[readonly]]:dark:border-transparent transition duration-200 ease-in-out w-full text-sm border-slate-200 shadow-sm placeholder:text-slate-400/90 focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus:border-primary focus:border-opacity-40 dark:bg-darkmode-800 dark:border-transparent dark:focus:ring-slate-700 dark:focus:ring-opacity-50 dark:placeholder:text-slate-500/80 rounded-[0.5rem] pl-9 sm:w-64">
                                            </div>
                                        </div>
                                        <div class="flex flex-col gap-x-3 gap-y-2 sm:ml-auto sm:flex-row">
                                            <div data-tw-placement="bottom-end" class="dropdown relative">
                                                <button data-tw-toggle="dropdown" aria-expanded="false" class="transition duration-200 border shadow-sm inline-flex items-center justify-center py-2 px-3 rounded-md font-medium cursor-pointer focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus-visible:outline-none dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:hover:not(:disabled)]:bg-opacity-90 [&:hover:not(:disabled)]:border-opacity-90 [&:not(button)]:text-center disabled:opacity-70 disabled:cursor-not-allowed border-secondary text-slate-500 dark:border-darkmode-100/40 dark:text-slate-300 [&:hover:not(:disabled)]:bg-secondary/20 [&:hover:not(:disabled)]:dark:bg-darkmode-100/10 w-full sm:w-auto">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="download" class="lucide lucide-download mr-2 h-4 w-4 stroke-[1.3]"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" x2="12" y1="15" y2="3"></line></svg>
                                                    Export
                                                </button>
                                                <div class="dropdown-menu absolute z-[9999] hidden">
                                                    <div class="dropdown-content rounded-md border-transparent bg-white p-2 shadow-[0px_3px_10px_#00000017] dark:border-transparent dark:bg-darkmode-600 w-40">
                                                        <a href="export-modules.php?type=pdf" class="cursor-pointer flex items-center p-2 transition duration-300 ease-in-out rounded-md hover:bg-slate-200/60 dark:bg-darkmode-600 dark:hover:bg-darkmode-400 dropdown-item">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="file-text" class="lucide lucide-file-text stroke-[1] mr-2 h-4 w-4"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><line x1="10" y1="9" x2="8" y2="9"></line></svg>
                                                            Export as PDF
                                                        </a>
                                                        <!-- <a href="export-modules.php?type=excel" class="cursor-pointer flex items-center p-2 transition duration-300 ease-in-out rounded-md hover:bg-slate-200/60 dark:bg-darkmode-600 dark:hover:bg-darkmode-400 dropdown-item">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="file-spreadsheet" class="lucide lucide-file-spreadsheet stroke-[1] mr-2 h-4 w-4"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"></path><polyline points="14 2 14 8 20 8"></polyline><path d="M8 13h2"></path><path d="M8 17h2"></path><path d="M14 13h2"></path><path d="M14 17h2"></path></svg>
                                                            Export as Excel
                                                        </a> -->
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="overflow-auto xl:overflow-visible">
                                        <table class="w-full text-left border-b border-slate-200/60">
                                            <thead>
                                                <tr>
                                                    <td class="px-5 border-b dark:border-darkmode-300 border-t border-slate-200/60 bg-slate-50 py-4 font-medium text-slate-500">
                                                        Name
                                                    </td>
                                                    <td class="px-5 border-b dark:border-darkmode-300 border-t border-slate-200/60 bg-slate-50 py-4 font-medium text-slate-500">
                                                        File
                                                    </td>
                                                    <td class="px-5 border-b dark:border-darkmode-300 border-t border-slate-200/60 bg-slate-50 py-4 font-medium text-slate-500">
                                                        Upload Date
                                                    </td>
                                                    <td class="px-5 border-b dark:border-darkmode-300 border-t border-slate-200/60 bg-slate-50 py-4 text-center font-medium text-slate-500">
                                                        Status
                                                    </td>
                                                    <td class="px-5 border-b dark:border-darkmode-300 w-20 border-t border-slate-200/60 bg-slate-50 py-4 text-center font-medium text-slate-500">
                                                        Action
                                                    </td>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                // Fetch training modules
                                                $sql = "SELECT * FROM tbl_training_modules ORDER BY created_at DESC";
                                                $result = $conn->query($sql);

                                                if ($result && $result->num_rows > 0) {
                                                    while($row = $result->fetch_assoc()) {
                                                        // Define the mapping of database columns to display names
                                                        $file_mappings = [
                                                            'ms1_handbook' => 'MS1 Handbook',
                                                            'ms2_handbook' => 'MS2 Handbook',
                                                            'manual_on_drills_and_ceremonies' => 'Manual on Drills and Ceremonies',
                                                            'basic_raid_manual' => 'Basic Raid Manual',
                                                            'patrolling_manual' => 'Patrolling Manual',
                                                            'arms_and_hand_signal' => 'Arms and Hand Signal',
                                                            'patrol_base_manual' => 'Patrol Base Manual',
                                                            'iad_manual' => 'IAD Manual'
                                                        ];

                                                        // Loop through each file field
                                                        foreach($file_mappings as $field_name => $display_name) {
                                                            if (!empty($row[$field_name])) {
                                                                $file = $row[$field_name];
                                                ?>
                                                <tr class="[&_td]:last:border-b-0">
                                                    <td class="px-5 border-b dark:border-darkmode-300 border-dashed py-4 dark:bg-darkmode-600">
                                                        <div class="flex items-center">
                                                            <div class="ml-3.5">
                                                                <a class="whitespace-nowrap font-medium" href="../uploads/training-modules/<?php echo htmlspecialchars($file); ?>" target="_blank">
                                                                    <?php echo htmlspecialchars($display_name); ?>
                                                                </a>
                                                                <div class="mt-0.5 whitespace-nowrap text-xs text-slate-500">
                                                                    Created: <?php echo date('M d, Y', strtotime($row['created_at'])); ?>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="px-5 border-b dark:border-darkmode-300 border-dashed py-4 dark:bg-darkmode-600">
                                                        <div class="flex items-center text-primary">
                                                            <i data-lucide="file-text" class="w-4 h-4 mr-2"></i>
                                                            <a href="../uploads/training-modules/<?php echo htmlspecialchars($file); ?>" target="_blank" class="hover:text-primary/70">
                                                                <?php echo htmlspecialchars($file); ?>
                                                            </a>
                                                        </div>
                                                    </td>
                                                    <td class="px-5 border-b dark:border-darkmode-300 border-dashed py-4 dark:bg-darkmode-600">
                                                        <?php echo date('M d, Y', strtotime($row['created_at'])); ?>
                                                    </td>
                                                    <td class="px-5 border-b dark:border-darkmode-300 border-dashed py-4 dark:bg-darkmode-600 text-center">
                                                        <div class="flex items-center justify-center <?php echo $row['status'] == 'active' ? 'text-success' : 'text-danger'; ?>">
                                                            <i data-lucide="database" class="w-4 h-4 mr-2"></i>
                                                            <?php echo ucfirst($row['status']); ?>
                                                        </div>
                                                    </td>
                                                    <td class="px-5 border-b dark:border-darkmode-300 relative border-dashed py-4 dark:bg-darkmode-600">
                                                        <div class="flex items-center justify-center">
                                                            <a href="../uploads/training-modules/<?php echo htmlspecialchars($file); ?>" target="_blank" 
                                                               class="cursor-pointer flex items-center justify-center h-8 w-8 rounded-full text-primary hover:bg-primary/20 transition-colors duration-200">
                                                                <i data-lucide="eye" class="stroke-[1] w-4 h-4"></i>
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <?php 
                                                            }
                                                        }
                                                    }
                                                } else {
                                                ?>
                                                <tr>
                                                    <td colspan="5" class="px-5 border-b dark:border-darkmode-300 border-dashed py-4 dark:bg-darkmode-600 text-center text-slate-500">
                                                        No training modules found
                                                    </td>
                                                </tr>
                                                <?php
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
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

    <script>
    function searchModules() {
        let input = document.getElementById('searchInput');
        let filter = input.value.toUpperCase();
        let table = document.querySelector('table');
        let tr = table.getElementsByTagName('tr');

        // Loop through all table rows
        for (let i = 1; i < tr.length; i++) { // Start from 1 to skip header row
            let found = false;
            let tds = tr[i].getElementsByTagName('td');
            
            // Loop through all table cells in the row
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
            
            // Show/hide row based on search match
            if (found) {
                tr[i].style.display = '';
            } else {
                tr[i].style.display = 'none';
            }
        }
    }

    // Initialize dropdowns
    document.addEventListener('DOMContentLoaded', function() {
        const dropdownButtons = document.querySelectorAll('[data-tw-toggle="dropdown"]');
        dropdownButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const dropdown = this.nextElementSibling;
                dropdown.classList.toggle('hidden');
            });
        });

        // Close dropdowns when clicking outside
        document.addEventListener('click', function(e) {
            const dropdowns = document.querySelectorAll('.dropdown-menu');
            dropdowns.forEach(dropdown => {
                if (!dropdown.contains(e.target) && !e.target.hasAttribute('data-tw-toggle')) {
                    dropdown.classList.add('hidden');
                }
            });
        });
    });
    </script>
</body>
</html>