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
// === Add this on top after DB connection check ===
function h($str)
{
    return htmlspecialchars((string) $str, ENT_QUOTES, 'UTF-8');
}

// Handle Export
if (isset($_GET['export']) && isset($_GET['academic_year'])) {
    $year = $conn->real_escape_string($_GET['academic_year']);
    $res = $conn->query("SELECT * FROM tbl_enrollment WHERE academic_year = '$year' ORDER BY lname, fname");

    header("Content-Type: text/csv");
    header("Content-Disposition: attachment; filename=students_$year.csv");

    $out = fopen("php://output", "w");
    fputcsv($out, ["ID", "First Name", "Middle Name", "Last Name", "Suffix", "Sex", "Course", "Academic Year", "Date of Birth", "Age", "Address", "Contact Number", "Email", "Status"]);

    while ($row = $res->fetch_assoc()) {
        fputcsv($out, [
            $row['id'],
            $row['fname'],
            $row['mname'],
            $row['lname'],
            $row['suffix'],
            $row['sex'],
            $row['course'],
            $row['academic_year'],
            $row['date_of_birth'],
            $row['age'],
            $row['address'],
            $row['contact_number'],
            $row['email'],
            $row['status']
        ]);
    }
    fclose($out);
    exit;
}

// Fetch available academic years
$years = [];
$res = $conn->query("SELECT DISTINCT academic_year FROM tbl_enrollment ORDER BY academic_year DESC");
while ($r = $res->fetch_assoc()) {
    $years[] = $r['academic_year'];
}

// Get selected academic year
$selected_year = $_GET['academic_year'] ?? '';
?>


?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" class="opacity-0" lang="en">

<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="lGySnvnRREog5OmnfEcNX9WYK2csVwKZ9B7vW5y9">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Student Enrollment Report">
    <meta name="keywords"
        content="admin template, Tailwise Admin Template, dashboard template, flat admin template, responsive admin template, web app">
    <meta name="author" content="LEFT4CODE">
    <title>Student Enrollment Report - ARMAS</title>
    <link rel="stylesheet" href="../dist/css/vendors/tippy.css">
    <link rel="stylesheet" href="../dist/css/vendors/zoom-vanilla.css">
    <link rel="stylesheet" href="../dist/css/vendors/simplebar.css">
    <link rel="stylesheet" href="../dist/css/themes/shuriken.css">
    <link rel="stylesheet" href="../dist/css/app.css">
</head>

<body>

    <div
        class="shuriken before:content-[''] before:z-[-1] before:w-screen before:bg-slate-50 before:top-0 before:h-screen before:fixed before:bg-texture-black before:bg-contain before:bg-fixed before:bg-[center_-20rem] before:bg-no-repeat">
        <div
            class="h-screen relative loading-page loading-page--before-hide [&.loading-page--before-hide]:before:block [&.loading-page--hide]:before:opacity-0 before:content-[''] before:transition-opacity before:duration-300 before:hidden before:inset-0 before:h-screen before:w-screen before:fixed before:bg-gradient-to-b before:from-theme-1 before:to-theme-2 before:z-[60] [&.loading-page--before-hide]:after:block [&.loading-page--hide]:after:opacity-0 after:content-[''] after:transition-opacity after:duration-300 after:hidden after:h-16 after:w-16 after:animate-pulse after:fixed after:opacity-50 after:inset-0 after:m-auto after:bg-loading-puff after:bg-cover after:z-[61]">
            <div
                class="xl:ml-0 shadow-xl transition-[margin,padding] duration-300 xl:shadow-none fixed top-0 left-0 z-50 side-menu group after:content-[''] after:fixed after:inset-0 after:bg-black/80 after:xl:hidden side-menu--collapsed [&.side-menu--mobile-menu-open]:ml-0 [&.side-menu--mobile-menu-open]:after:block -ml-[275px] after:hidden">
                <div
                    class="close-mobile-menu fixed ml-[275px] w-10 h-10 items-center justify-center xl:hidden z-50 [&.close-mobile-menu--mobile-menu-open]:flex hidden">
                    <a class="mt-5 ml-5" href="">
                        <i data-tw-merge="" data-lucide="x" class="stroke-[1] w-8 h-8 text-white"></i>
                    </a>
                </div>
                <?php include 'sidemenu.php'; ?>
                <?php include 'topbar.php'; ?>
            </div>
            <div
                class="content transition-[margin,width] duration-100 px-5 pt-[39px] pb-16 xl:ml-[275px] [&amp;.content--compact]:xl:ml-[91px]">
                <div class="container mt-[65px]">
                    <div class="grid grid-cols-12 gap-x-6 gap-y-10">
                        <div class="col-span-12">
                            <div class="flex flex-col gap-y-3 md:h-10 md:flex-row md:items-center">
                                <div class="text-base font-medium">
                                    Student Enrollment Report
                                </div>
                            </div>

                            <div class="mt-3.5 flex flex-col gap-8">
                                <!-- Statistics Grid -->
                                <div class="box box--stacked flex flex-col p-5">
                                    <div class="grid grid-cols-4 gap-5">
                                        <?php
                                        // Get enrollment statistics
                                        $stats_queries = array(
                                            'Total Students' => 'SELECT COUNT(*) as count FROM tbl_enrollment',
                                            'Active Students' => 'SELECT COUNT(*) as count FROM tbl_enrollment WHERE status = "Active"',
                                            'Inactive Students' => 'SELECT COUNT(*) as count FROM tbl_enrollment WHERE status = "Inactive"',
                                            'Military Science' => 'SELECT COUNT(*) as count FROM tbl_enrollment WHERE military_science IS NOT NULL'

                                        );

                                        $icons = [
                                            'Total Students' => 'users',
                                            'Active Students' => 'user-check',
                                            'Inactive Students' => 'user-minus',
                                            'Military Science' => 'shield'
                                        ];

                                        foreach ($stats_queries as $name => $query) {
                                            $result = $conn->query($query);
                                            $count = ($result && $row = $result->fetch_assoc()) ? $row['count'] : 0;
                                            ?>
                                            <div
                                                class="box col-span-4 rounded-[0.6rem] border border-dashed border-slate-300/80 p-5 shadow-sm md:col-span-2 xl:col-span-1">
                                                <div class="text-base text-slate-500"><?php echo $name; ?></div>
                                                <div class="mt-1.5 text-2xl font-medium"><?php echo $count; ?></div>
                                                <div class="absolute inset-y-0 right-0 mr-5 flex flex-col justify-center">
                                                    <div
                                                        class="flex items-center rounded-full border border-primary/10 bg-primary/10 py-[2px] pl-[7px] pr-1 text-xs font-medium text-primary">
                                                        <i data-lucide="<?php echo $icons[$name]; ?>" class="w-4 h-4"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php
                                        }
                                        ?>
                                    </div>
                                </div>

                                <!-- Enrollment Table -->
                                <div class="box box--stacked flex flex-col">
                                    <div class="flex flex-col gap-y-2 p-5 sm:flex-row sm:items-center">
                                        <div>
                                            <div class="relative">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    data-lucide="search"
                                                    class="lucide lucide-search absolute inset-y-0 left-0 z-10 my-auto ml-3 h-4 w-4 stroke-[1.3] text-slate-500">
                                                    <circle cx="11" cy="11" r="8"></circle>
                                                    <path d="m21 21-4.3-4.3"></path>
                                                </svg>
                                                <input type="text" id="searchInput" placeholder="Search students..."
                                                    onkeyup="searchStudents()"
                                                    class="disabled:bg-slate-100 disabled:cursor-not-allowed dark:disabled:bg-darkmode-800/50 dark:disabled:border-transparent [&[readonly]]:bg-slate-100 [&[readonly]]:cursor-not-allowed [&[readonly]]:dark:bg-darkmode-800/50 [&[readonly]]:dark:border-transparent transition duration-200 ease-in-out w-full text-sm border-slate-200 shadow-sm placeholder:text-slate-400/90 focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus:border-primary focus:border-opacity-40 dark:bg-darkmode-800 dark:border-transparent dark:focus:ring-slate-700 dark:focus:ring-opacity-50 dark:placeholder:text-slate-500/80 rounded-[0.5rem] pl-9 sm:w-64">
                                            </div>
                                        </div>
                                        <div class="flex flex-col gap-y-2 p-5 sm:flex-row sm:items-center">
                                            <form method="get" class="flex gap-x-2 items-center">
                                                <label class="text-slate-600 font-medium">Academic Year:</label>
                                                <select name="academic_year" class="form-select"
                                                    onchange="this.form.submit()">
                                                    <option value=""> All</option>
                                                    <?php foreach ($years as $y): ?>
                                                        <option value="<?= h($y) ?>" <?= $selected_year == $y ? 'selected' : '' ?>>
                                                            <?= h($y) ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </form>

                                            <?php if ($selected_year): ?>
                                                <a href="?academic_year=<?= h($selected_year) ?>&export=1"
                                                    class="ml-auto btn btn-success text-black px-4 py-2 rounded-md">
                                                    <i data-lucide="download" class="w-4 h-4 inline-block mr-1"></i> Export
                                                    CSV
                                                </a>
                                            <?php endif; ?>
                                        </div>

                                        <div class="flex flex-col gap-x-3 gap-y-2 sm:ml-auto sm:flex-row">
                                            <div data-tw-placement="bottom-end" class="dropdown relative">
                                                <button data-tw-toggle="dropdown" aria-expanded="false"
                                                    class="transition duration-200 border shadow-sm inline-flex items-center justify-center py-2 px-3 rounded-md font-medium cursor-pointer focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus-visible:outline-none dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:hover:not(:disabled)]:bg-opacity-90 [&:hover:not(:disabled)]:border-opacity-90 [&:not(button)]:text-center disabled:opacity-70 disabled:cursor-not-allowed border-secondary text-slate-500 dark:border-darkmode-100/40 dark:text-slate-300 [&:hover:not(:disabled)]:bg-secondary/20 [&:hover:not(:disabled)]:dark:bg-darkmode-100/10 w-full sm:w-auto">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                        data-lucide="download"
                                                        class="lucide lucide-download mr-2 h-4 w-4 stroke-[1.3]">
                                                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                                        <polyline points="7 10 12 15 17 10"></polyline>
                                                        <line x1="12" x2="12" y1="15" y2="3"></line>
                                                    </svg>
                                                    Export
                                                </button>
                                                <div data-transition="" data-selector=".show"
                                                    data-enter="transition-all ease-linear duration-150"
                                                    data-enter-from="absolute !mt-5 invisible opacity-0 translate-y-1"
                                                    data-enter-to="!mt-1 visible opacity-100 translate-y-0"
                                                    data-leave="transition-all ease-linear duration-150"
                                                    data-leave-from="!mt-1 visible opacity-100 translate-y-0"
                                                    data-leave-to="absolute !mt-5 invisible opacity-0 translate-y-1"
                                                    class="dropdown-menu absolute z-[9999] hidden">
                                                    <div
                                                        class="dropdown-content rounded-md border-transparent bg-white p-2 shadow-[0px_3px_10px_#00000017] dark:border-transparent dark:bg-darkmode-600 w-40">
                                                        <a href="export-student-report.php?type=pdf"
                                                            class="cursor-pointer flex items-center p-2 transition duration-300 ease-in-out rounded-md hover:bg-slate-200/60 dark:bg-darkmode-600 dark:hover:bg-darkmode-400 dropdown-item">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                                height="24" viewBox="0 0 24 24" fill="none"
                                                                stroke="currentColor" stroke-width="2"
                                                                stroke-linecap="round" stroke-linejoin="round"
                                                                data-lucide="file-text"
                                                                class="lucide lucide-file-text stroke-[1] mr-2 h-4 w-4">
                                                                <path
                                                                    d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z">
                                                                </path>
                                                                <polyline points="14 2 14 8 20 8"></polyline>
                                                                <line x1="16" y1="13" x2="8" y2="13"></line>
                                                                <line x1="16" y1="17" x2="8" y2="17"></line>
                                                                <line x1="10" y1="9" x2="8" y2="9"></line>
                                                            </svg>
                                                            Export as PDF
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="overflow-auto xl:overflow-visible">
                                        <table class="w-full text-left border-b border-slate-200/60">
                                            <thead>
                                                <tr>
                                                    <td
                                                        class="px-5 border-b dark:border-darkmode-300 border-t border-slate-200/60 bg-slate-50 py-4 font-medium text-slate-500">
                                                        Student Name
                                                    </td>
                                                    <td
                                                        class="px-5 border-b dark:border-darkmode-300 border-t border-slate-200/60 bg-slate-50 py-4 font-medium text-slate-500">
                                                        Course
                                                    </td>
                                                    <td
                                                        class="px-5 border-b dark:border-darkmode-300 border-t border-slate-200/60 bg-slate-50 py-4 font-medium text-slate-500">
                                                        Contact Info
                                                    </td>
                                                    <td
                                                        class="px-5 border-b dark:border-darkmode-300 border-t border-slate-200/60 bg-slate-50 py-4 font-medium text-slate-500">
                                                        Military Science
                                                    </td>
                                                    <td
                                                        class="px-5 border-b dark:border-darkmode-300 border-t border-slate-200/60 bg-slate-50 py-4 font-medium text-slate-500 text-center">
                                                        Status
                                                    </td>
                                                    <td
                                                        class="px-5 border-b dark:border-darkmode-300 w-20 border-t border-slate-200/60 bg-slate-50 py-4 text-center font-medium text-slate-500">
                                                        Action
                                                    </td>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                // Fetch enrollment data
                                                
                                                if ($selected_year) {
                                                    $sql = "SELECT * FROM tbl_enrollment WHERE academic_year = '" . $conn->real_escape_string($selected_year) . "' ORDER BY created_at DESC";
                                                } else {
                                                    $sql = "SELECT * FROM tbl_enrollment ORDER BY created_at DESC";
                                                }


                                                $result = $conn->query($sql);

                                                if ($result && $result->num_rows > 0) {
                                                    while ($row = $result->fetch_assoc()) {
                                                        $full_name = $row['fname'] . ' ' .
                                                            ($row['mname'] ? $row['mname'] . ' ' : '') .
                                                            $row['lname'] .
                                                            ($row['suffix'] ? ' ' . $row['suffix'] : '');
                                                        ?>
                                                        <tr class="[&_td]:last:border-b-0">
                                                            <td
                                                                class="px-5 border-b dark:border-darkmode-300 border-dashed py-4 dark:bg-darkmode-600">
                                                                <div class="flex items-center">
                                                                    <?php if ($row['profile_image']): ?>
                                                                        <div class="image-fit h-9 w-9">
                                                                            <img src="../uploads/profile-images/<?php echo htmlspecialchars($row['profile_image']); ?>"
                                                                                class="rounded-full" alt="Profile Image">
                                                                        </div>
                                                                    <?php else: ?>
                                                                        <div
                                                                            class="h-9 w-9 rounded-full bg-slate-200 flex items-center justify-center">
                                                                            <i data-lucide="user"
                                                                                class="w-4 h-4 text-slate-500"></i>
                                                                        </div>
                                                                    <?php endif; ?>
                                                                    <div class="ml-3.5">
                                                                        <a class="whitespace-nowrap font-medium" href="#">
                                                                            <?php echo htmlspecialchars($full_name); ?>
                                                                        </a>
                                                                        <div
                                                                            class="mt-0.5 whitespace-nowrap text-xs text-slate-500">
                                                                            Age: <?php echo htmlspecialchars($row['age']); ?>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td
                                                                class="px-5 border-b dark:border-darkmode-300 border-dashed py-4 dark:bg-darkmode-600">
                                                                <?php echo htmlspecialchars($row['course']); ?>
                                                            </td>
                                                            <td
                                                                class="px-5 border-b dark:border-darkmode-300 border-dashed py-4 dark:bg-darkmode-600">
                                                                <div class="flex flex-col">
                                                                    <span class="text-slate-500">
                                                                        <i data-lucide="phone"
                                                                            class="w-3.5 h-3.5 inline-block mr-1"></i>
                                                                        <?php echo htmlspecialchars($row['contact_number']); ?>
                                                                    </span>
                                                                    <span class="text-slate-500">
                                                                        <i data-lucide="mail"
                                                                            class="w-3.5 h-3.5 inline-block mr-1"></i>
                                                                        <?php echo htmlspecialchars($row['email']); ?>
                                                                    </span>
                                                                </div>
                                                            </td>
                                                            <td
                                                                class="px-5 border-b dark:border-darkmode-300 border-dashed py-4 dark:bg-darkmode-600">
                                                                <?php echo htmlspecialchars($row['military_science'] ?: 'N/A'); ?>
                                                            </td>
                                                            <td
                                                                class="px-5 border-b dark:border-darkmode-300 border-dashed py-4 dark:bg-darkmode-600 text-center">
                                                                <div class="flex items-center justify-center">
                                                                    <div
                                                                        class="flex items-center whitespace-nowrap <?php echo $row['status'] == 'Active' ? 'text-success' : 'text-danger'; ?>">
                                                                        <i data-lucide="<?php echo $row['status'] == 'Active' ? 'check-circle' : 'x-circle'; ?>"
                                                                            class="w-4 h-4 mr-1"></i>
                                                                        <?php echo htmlspecialchars($row['status']); ?>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td
                                                                class="px-5 border-b dark:border-darkmode-300 relative border-dashed py-4 dark:bg-darkmode-600">
                                                                <div class="flex items-center justify-center">
                                                                    <button
                                                                        onclick="viewStudentDetails(<?php echo $row['id']; ?>)"
                                                                        class="cursor-pointer flex items-center justify-center px-3 py-2 rounded-md text-primary hover:bg-primary/20 transition-colors duration-200">
                                                                        <i data-lucide="eye"
                                                                            class="stroke-[1] w-4 h-4 mr-1"></i>
                                                                        View Details
                                                                    </button>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <?php
                                                    }
                                                } else {
                                                    ?>
                                                    <tr>
                                                        <td colspan="6"
                                                            class="px-5 border-b dark:border-darkmode-300 border-dashed py-4 dark:bg-darkmode-600 text-center text-slate-500">
                                                            No students found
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

    <!-- Student Details Modal -->
    <div id="studentDetailsModal"
        class="modal group bg-gradient-to-b from-theme-1/50 via-theme-2/50 to-black/50 transition-[visibility,opacity] w-screen h-screen fixed left-0 top-0 [&:not(.show)]:duration-[0s,0.2s] [&:not(.show)]:delay-[0.2s,0s] [&:not(.show)]:invisible [&:not(.show)]:opacity-0 [&.show]:visible [&.show]:opacity-100 [&.show]:duration-[0s,0.4s] z-[9999]">
        <div
            class="w-[90%] mx-auto bg-white relative rounded-md shadow-md transition-[margin-top,transform] duration-[0.4s,0.3s] -mt-16 group-[.show]:mt-16 group-[.modal-static]:scale-[1.05] dark:bg-darkmode-600 sm:w-[800px] z-[9999]">
            <div class="box box--stacked flex flex-col p-5 sm:p-14">

                <!-- Header Section with Logo and Student ID -->
                <div
                    class="flex flex-col gap-y-7 rounded-lg border border-primary/5 bg-primary/[0.03] px-8 py-12 sm:-mx-10 sm:-mt-10 sm:px-10 sm:py-16 md:flex-row">
                    <div class="flex flex-col justify-center">
                        <div
                            class="flex h-[50px] w-[50px] items-center justify-center rounded-[0.6rem] border border-primary/50">
                            <div
                                class="flex h-[45px] w-[45px] items-center justify-center rounded-lg bg-gradient-to-r from-theme-1/90 to-theme-2/90">
                                <i data-lucide="user" class="w-6 h-6 text-white"></i>
                            </div>
                        </div>
                        <div class="mt-3.5 text-lg font-medium text-slate-600/90">
                            ARMAS Student Profile
                        </div>
                    </div>
                    <div class="md:ml m-auto md:text-left items-justify-left">
                        <button class="text-slate-400 hover:text-slate-500 transition duration-200"
                            data-tw-dismiss="modal">
                            <i data-lucide="x" class="w-5 h-5"></i>
                        </button>
                    </div>
                    <div class="md:ml-auto md:text-right">
                        <div class="-mt-1 text-lg font-medium text-primary">
                            STUDENT ID
                        </div>
                        <div class="mt-1" id="modalStudentId">
                            <!-- Student ID will be populated here -->
                        </div>
                        <div class="mt-7 flex flex-col gap-1">
                            <div id="modalCourse"></div>
                            <div id="modalMilitaryScience"></div>
                            <div id="modalStatus" class="font-medium"></div>
                        </div>
                    </div>
                </div>

                <!-- Student Information Section -->
                <div class="mt-6 flex flex-col px-8 pt-4 sm:flex-row sm:px-0">
                    <div>
                        <div class="text-slate-500">Student Information:</div>
                        <div class="mt-1.5 text-base font-medium text-primary" id="modalFullName"></div>
                        <div class="mt-1.5 flex flex-col gap-1">
                            <div id="modalAddress"></div>
                            <div id="modalSex"></div>
                            <div id="modalAge"></div>
                        </div>
                    </div>
                    <div class="mt-7 flex flex-col gap-4 sm:ml-auto sm:mt-0 sm:text-right">
                        <div>
                            <div class="text-slate-500">Date of Birth:</div>
                            <div class="mt-1.5 font-medium text-slate-600" id="modalDateOfBirth"></div>
                        </div>
                        <div>
                            <div class="text-slate-500">Contact Information:</div>
                            <div class="mt-1.5 font-medium text-slate-600" id="modalEmail"></div>
                            <div class="mt-1.5 font-medium text-slate-600" id="modalContactNumber"></div>
                        </div>
                    </div>
                </div>

                <!-- Profile Image Section -->
                <div class="mt-10 rounded-[0.6rem] border border-slate-200/80 p-5">
                    <div class="flex items-center">
                        <div class="mr-4">
                            <img id="modalProfileImage"
                                class="w-24 h-24 rounded-full object-cover border-4 border-slate-200/70" src=""
                                alt="Profile Image">
                        </div>
                        <div>
                            <h3 class="text-lg font-medium">Profile Picture</h3>
                            <p class="text-slate-500 text-sm">Student's official photograph</p>
                        </div>
                    </div>
                </div>

                <!-- Footer Section -->
                <div class="-mx-8 mt-10 border-t border-dashed border-slate-200/80 px-10 pt-6">
                    <div class="text-base font-medium">
                        Student Record Information
                    </div>
                    <div class="mt-1 text-slate-500">
                        This is an official student record maintained by ARMAS.
                    </div>
                    <div class="mt-5 flex justify-end gap-2">
                        <button type="button" onclick="closeStudentModal()"
                            class="transition duration-200 border shadow-sm inline-flex items-center justify-center py-2 px-3 rounded-md font-medium cursor-pointer focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus-visible:outline-none dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:hover:not(:disabled)]:bg-opacity-90 [&:hover:not(:disabled)]:border-opacity-90 [&:not(button)]:text-center disabled:opacity-70 disabled:cursor-not-allowed border-secondary text-slate-500 dark:border-darkmode-100/40 dark:text-slate-300 [&:hover:not(:disabled)]:bg-secondary/20 [&:hover:not(:disabled)]:dark:bg-darkmode-100/10">
                            <i data-lucide="x" class="stroke-[1] w-4 h-4 mr-2"></i>
                            Close
                        </button>
                        <button type="button" onclick="printStudentDetails()"
                            class="transition duration-200 border shadow-sm inline-flex items-center justify-center py-2 px-3 rounded-md font-medium cursor-pointer focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus-visible:outline-none dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:hover:not(:disabled)]:bg-opacity-90 [&:hover:not(:disabled)]:border-opacity-90 [&:not(button)]:text-center disabled:opacity-70 disabled:cursor-not-allowed bg-primary border-primary text-white dark:border-primary [&:hover:not(:disabled)]:bg-primary/90 [&:hover:not(:disabled)]:border-primary/90">
                            <i data-lucide="printer" class="stroke-[1] w-4 h-4 mr-2"></i>
                            Print Details
                        </button>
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
        function searchStudents() {
            var input, filter, table, tr, td, i, txtValue;
            input = document.getElementById("searchInput");
            filter = input.value.toUpperCase();
            table = document.querySelector("table");
            tr = table.getElementsByTagName("tr");

            for (i = 0; i < tr.length; i++) {
                // Skip header row
                if (i === 0) continue;

                let found = false;
                // Search through all columns except the last one (actions)
                for (let j = 0; j < tr[i].getElementsByTagName("td").length - 1; j++) {
                    td = tr[i].getElementsByTagName("td")[j];
                    if (td) {
                        txtValue = td.textContent || td.innerText;
                        if (txtValue.toUpperCase().indexOf(filter) > -1) {
                            found = true;
                            break;
                        }
                    }
                }
                tr[i].style.display = found ? "" : "none";
            }
        }

        // Initialize dropdowns
        document.addEventListener('DOMContentLoaded', function () {
            const dropdownButtons = document.querySelectorAll('[data-tw-toggle="dropdown"]');
            dropdownButtons.forEach(button => {
                button.addEventListener('click', function () {
                    const dropdownMenu = this.nextElementSibling;
                    if (dropdownMenu.classList.contains('show')) {
                        dropdownMenu.classList.remove('show');
                        dropdownMenu.classList.add('hidden');
                    } else {
                        // Hide all other dropdowns first
                        document.querySelectorAll('.dropdown-menu.show').forEach(menu => {
                            menu.classList.remove('show');
                            menu.classList.add('hidden');
                        });
                        // Show this dropdown
                        dropdownMenu.classList.remove('hidden');
                        dropdownMenu.classList.add('show');
                    }
                });
            });

            // Close dropdowns when clicking outside
            document.addEventListener('click', function (e) {
                if (!e.target.closest('[data-tw-toggle="dropdown"]')) {
                    document.querySelectorAll('.dropdown-menu.show').forEach(menu => {
                        menu.classList.remove('show');
                        menu.classList.add('hidden');
                    });
                }
            });
        });

        // Student Details Modal Functions
        function viewStudentDetails(studentId) {
            fetch(`get-student.php?id=${studentId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.error) {
                        alert(data.error);
                        return;
                    }

                    // Format full name
                    const fullName = [
                        data.fname,
                        data.mname,
                        data.lname,
                        data.suffix
                    ].filter(Boolean).join(' ');

                    // Update modal content
                    document.getElementById('modalStudentId').textContent = `STD${String(data.id).padStart(6, '0')}`;
                    document.getElementById('modalFullName').textContent = fullName;
                    document.getElementById('modalSex').textContent = `Sex: ${data.sex}`;
                    document.getElementById('modalDateOfBirth').textContent = new Date(data.date_of_birth).toLocaleDateString();
                    document.getElementById('modalAge').textContent = `Age: ${data.age}`;
                    document.getElementById('modalAddress').textContent = data.address;
                    document.getElementById('modalCourse').textContent = data.course;
                    document.getElementById('modalMilitaryScience').textContent = data.military_science || 'No Military Science';
                    document.getElementById('modalStatus').innerHTML = `
                    <span class="flex items-center gap-1">
                        <i data-lucide="${data.status === 'Active' ? 'check-circle' : 'x-circle'}" 
                           class="w-4 h-4"></i>
                        ${data.status}
                    </span>`;
                    document.getElementById('modalEmail').textContent = data.email;
                    document.getElementById('modalContactNumber').textContent = data.contact_number;

                    // Update profile image
                    const profileImage = document.getElementById('modalProfileImage');
                    if (data.profile_image) {
                        profileImage.src = '../uploads/profile-images/' + data.profile_image;
                    } else {
                        profileImage.src = '../dist/images/profile-1.jpg';
                    }

                    // Add status color
                    const statusElement = document.getElementById('modalStatus');
                    statusElement.className = data.status === 'Active'
                        ? 'text-success font-medium flex items-center justify-end'
                        : 'text-danger font-medium flex items-center justify-end';

                    // Show modal
                    const modal = document.getElementById('studentDetailsModal');
                    modal.classList.remove('hidden');
                    modal.classList.add('show');

                    // Initialize Lucide icons for the new content
                    if (window.lucide) {
                        lucide.createIcons();
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error fetching student data. Please try again.');
                });
        }

        function closeStudentModal() {
            const modal = document.getElementById('studentDetailsModal');
            modal.classList.remove('show');
            modal.classList.add('hidden');
        }

        function printStudentDetails() {
            window.print();
        }

        // Close modal when clicking outside
        document.getElementById('studentDetailsModal').addEventListener('click', function (e) {
            if (e.target === this) {
                closeStudentModal();
            }
        });
    </script>
    <!-- END: Pages, layouts, components JS Assets-->
</body>

</html>