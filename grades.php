<?php
session_start();
include '../sql/sql.php';



function h($str)
{
    return htmlspecialchars((string) $str, ENT_QUOTES, 'UTF-8');
}

//Handle form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = (int) ($_POST['student_id'] ?? 0);
    $semester = trim($_POST['semester'] ?? '');
    $grade = trim($_POST['grade'] ?? '');
    $remarks = trim($_POST['remarks'] ?? '');
}

if ("POST") {
    $sql = "INSERT INTO tbl_grades(student_id, semester, grade, remarks) VALUES(?,?,?,?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isss", $student_id, $semester, $grade, $remarks);




    // $stmt = $conn->prepare("INSERT INTO tbl_grades(student_id, semester, grade, remarks) VALUES(?,?,?,?)");
    // $stmt->bind_param("isss", $student_id, $semester, $grade, $remarks);
    // if ($stmt->execute()) {
    //     $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Grade added successfully.'];
    // } else {
    //     $_SESSION['flash'] = ['type' => 'warning', 'msg' => 'Error:' . $conn->error];
    //     $_SESSION['flash'] = ['type' => 'warning', 'msg' => 'All required fields ust be filled.'];
    // }
    // header("Location:" . $_SERVER['PHP_SELF']);
    // exit;
}

//Fetch all students
// $student = $conn->query("SELECT id,fname, mname, lname, course, FROM tbl_enrollment ORDER BY lname, fname")->fetch_all(MYSQLI_ASSOC);
// ?>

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
    <meta name="description"
        content="Tailwise admin is super flexible, powerful, clean & modern responsive tailwind admin template with unlimited possibilities.">
    <meta name="keywords"
        content="admin template, Tailwise Admin Template, dashboard template, flat admin template, responsive admin template, web app">
    <meta name="author" content="LEFT4CODE">
    <title>Tailwise - Grade Dashboard Template</title>
    <!-- BEGIN: CSS Assets-->
    <link rel="stylesheet" href="../dist/css/vendors/tippy.css">
    <link rel="stylesheet" href="../dist/css/vendors/zoom-vanilla.css">
    <link rel="stylesheet" href="../dist/css/vendors/simplebar.css">
    <link rel="stylesheet" href="../dist/css/themes/shuriken.css">
    <link rel="stylesheet" href="../dist/css/app.css"> <!-- END: CSS Assets-->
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
            <div class="content transition-[margin,width] duration-100 px-5 pt-[39px] pb-16 content--compact xl:ml-[275px]
            [&amp;.content--compact]:xl:ml-[91px]">
                <div class="container mt-[65px]">
                    <div class="grid grid-cols-12 gap-x-6 gap-y-10">
                        <div class="col-span-12">
                            <div class="flex flex-col gap-y-3 md:h-10 md:flex-row md:items-center">
                                <div class="text-base font-medium group-[.mode--light]:text-white"></div>
                                Grades
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- add grades form -->

    <!-- Add Grade Modal -->
    <div class="modal fade" id="addGradeModal" tabindex="-1" aria-labelledby="addGradeModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addGradeModalLabel">Add New Grade</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Add Grade Form -->
                    <form id="addGradeForm" action="add_grade.php" method="POST">
                        <!-- Update 'action' to your PHP file if needed -->
                        <div class="mb-3">
                            <label for="studentId" class="form-label">Student ID</label>
                            <input type="number" class="form-control" id="studentId" name="student_id" required min="1"
                                placeholder="e.g., 123">
                            <div class="form-text">Enter a positive integer for the student ID.</div>
                        </div>
                        <div class="mb-3">
                            <label for="subject" class="form-label">Subject</label>
                            <input type="text" class="form-control" id="subject" name="subject" required maxlength="50"
                                placeholder="e.g., Mathematics">
                            <div class="form-text">Subject name (up to 50 characters).</div>
                        </div>
                        <div class="mb-3">
                            <label for="grade" class="form-label">Grade (0-100)</label>
                            <input type="number" step="0.1" class="form-control" id="grade" name="grade" required
                                min="0" max="100" placeholder="e.g., 85.5">
                            <div class="form-text">Enter a numeric grade between 0 and 100.</div>
                        </div>
                        <!-- Optional: Add more fields like Date or Comments -->
                        <div class="mb-3">
                            <label for="comments" class="form-label">Comments (Optional)</label>
                            <textarea class="form-control" id="comments" name="comments" rows="3" maxlength="255"
                                placeholder="Any additional notes..."></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" form="addGradeForm" class="btn btn-success">Add Grade</button>
                </div>
            </div>
        </div>
    </div>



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

    <!-- Bootstrap JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Optional: Custom JavaScript for Enhanced Form Handling (e.g., AJAX Submission) -->
    <script>
        // Handle form submission (AJAX example - prevents page reload)
        document.getElementById('addGradeForm').addEventListener('submit', function (e) {
            e.preventDefault(); // Uncomment if using AJAX; comment out for standard POST

            // Basic client-side validation (Bootstrap handles some, but add custom if needed)
            const studentId = document.getElementById('studentId').value;
            const subject = document.getElementById('subject').value;
            const grade = parseFloat(document.getElementById('grade').value);

            if (!studentId || !subject || isNaN(grade) || grade < 0 || grade > 100) {
                alert('Please fill all required fields correctly. Grade must be 0-100.');
                return;
            }

            // AJAX Submission (replace 'add_grade.php' with your endpoint)
            const formData = new FormData(this);
            const submitBtn = document.querySelector('button[type="submit"]');
            submitBtn.textContent = 'Adding...';
            submitBtn.disabled = true;

            fetch('add_grade.php', { // Update to your PHP file
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Grade added successfully!');
                        this.reset(); // Clear form
                        const modal = bootstrap.Modal.getInstance(document.getElementById('addGradeModal'));
                        modal.hide(); // Close modal
                    } else {
                        alert('Error: ' + (data.message || 'Failed to add grade.'));
                    }
                })
                .catch(error => {
                    alert('Error: ' + error.message);
                    // Fallback: Submit form normally if AJAX fails
                    // this.submit();
                })
                .finally(() => {
                    submitBtn.textContent = 'Add Grade';
                    submitBtn.disabled = false;
                });
        });

        // Optional: Reset form when modal is closed
        document.getElementById('addGradeModal').addEventListener('hidden.bs.modal', function () {
            document.getElementById('addGradeForm').reset();
        });
    </script>
</body>

</html>