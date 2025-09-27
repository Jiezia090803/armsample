<?php
session_start();
include '../sql/sql.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
error_log("");

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $upload_path = "../uploads/special-orders/";
    
    // Create directory if it doesn't exist
    if (!file_exists($upload_path)) {
        mkdir($upload_path, 0777, true);
    }

    // Initialize file names
    $letters_file = null;
    $serial_numbers_file = null;
    $certificates_template_file = null;
    $at_least_one_file = false;

    // Handle file uploads
    $files = [
        'letters_file' => &$letters_file,
        'serial_numbers_file' => &$serial_numbers_file,
        'certificates_template_file' => &$certificates_template_file
    ];

    foreach ($files as $field_name => &$file_name) {
        if (isset($_FILES[$field_name]) && $_FILES[$field_name]['error'] == 0) {
            $file = $_FILES[$field_name];
            $file_name = basename($file['name']);
            $target_path = $upload_path . $file_name;
            
            // Move uploaded file
            if (!move_uploaded_file($file['tmp_name'], $target_path)) {
                $_SESSION['error'] = "Error uploading file: " . $field_name;
                header("Location: add-special-orders.php");
                exit();
            }
            $at_least_one_file = true;
        }
    }

    // Check if at least one file was uploaded
    if (!$at_least_one_file) {
        $_SESSION['error'] = "Please upload at least one file!";
        header("Location: add-special-orders.php");
        exit();
    }

    // Insert into database
    $status = "active";
    $sql = "INSERT INTO tbl_special_orders (
        letters_file,
        serial_numbers_file,
        certificates_template_file,
        status,
        created_at
    ) VALUES (?, ?, ?, ?, NOW())";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss",
        $letters_file,
        $serial_numbers_file,
        $certificates_template_file,
        $status
    );

    if ($stmt->execute()) {
        $_SESSION['success'] = "Special order files uploaded successfully!";
    } else {
        $_SESSION['error'] = "Error uploading special order: " . $conn->error;
    }

    header("Location: add-special-orders.php");
    exit();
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
    <title>ARMAS</title>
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
            <div class="content transition-[margin,width] duration-100 px-5 pt-[39px] pb-16 xl:ml-[275px] [&amp;.content--compact]:xl:ml-[91px]">
            <div class="container mt-[65px]">
                    <div class="grid grid-cols-12 gap-x-6 gap-y-10">
                        <div class="col-span-12">
                            <div class="flex flex-col gap-y-3 md:h-10 md:flex-row md:items-center">
                                <div class="text-base font-medium group-[.mode--light]:text-white">
                                    Special Orders Management
                                </div>
                                <div class="flex flex-col gap-x-3 gap-y-2 sm:flex-row md:ml-auto">
                                    <!-- BEGIN: Modal Toggle -->
                                    <div class="text-center">
                                        <button data-tw-merge data-tw-toggle="modal" data-tw-target="#add-special-order-modal"
                                            class="transition duration-200 border shadow-sm inline-flex items-center justify-center py-2 px-3 rounded-md font-medium cursor-pointer focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus-visible:outline-none dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:hover:not(:disabled)]:bg-opacity-90 [&:hover:not(:disabled)]:border-opacity-90 [&:not(button)]:text-center disabled:opacity-70 disabled:cursor-not-allowed bg-primary border-primary text-white dark:border-primary">
                                            <i data-lucide="plus" class="stroke-[1] w-4 h-4 mr-2"></i>
                                            Add New Special Order
                                        </button>
                                    </div>
                                    <!-- END: Modal Toggle -->
                                </div>
                            </div>

                            <?php if (isset($_SESSION['success'])): ?>
                            <!-- BEGIN: Success Modal -->
                            <div data-tw-backdrop="" aria-hidden="true" tabindex="-1" id="success-modal-preview" 
                                class="modal group bg-gradient-to-b from-theme-1/50 via-theme-2/50 to-black/50 transition-[visibility,opacity] w-screen h-screen fixed left-0 top-0 [&:not(.show)]:duration-[0s,0.2s] [&:not(.show)]:delay-[0.2s,0s] [&:not(.show)]:invisible [&:not(.show)]:opacity-0 [&.show]:visible [&.show]:opacity-100 [&.show]:duration-[0s,0.4s] z-[9999] show">
                                <div data-tw-merge class="w-[90%] mx-auto bg-white relative rounded-md shadow-md transition-[margin-top,transform] duration-[0.4s,0.3s] -mt-16 group-[.show]:mt-16 group-[.modal-static]:scale-[1.05] dark:bg-darkmode-600 sm:w-[460px] z-[9999]">
                                    <div class="p-5 text-center">
                                        <i data-lucide="check-circle" class="stroke-[1] w-16 h-16 text-success mx-auto mt-3"></i>
                                        <div class="mt-5 text-3xl">Success!</div>
                                        <div class="mt-2 text-slate-500">
                                            <?php echo $_SESSION['success']; ?>
                                        </div>
                                    </div>
                                    <div class="px-5 pb-8 text-center">
                                        <button data-tw-dismiss="modal" type="button" class="transition duration-200 border shadow-sm inline-flex items-center justify-center py-2 px-3 rounded-md font-medium cursor-pointer focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus-visible:outline-none dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:hover:not(:disabled)]:bg-opacity-90 [&:hover:not(:disabled)]:border-opacity-90 [&:not(button)]:text-center disabled:opacity-70 disabled:cursor-not-allowed bg-primary border-primary text-white dark:border-primary w-24">
                                            Ok
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <?php 
                            unset($_SESSION['success']);
                            endif; 
                            ?>

                            <?php if (isset($_SESSION['error'])): ?>
                            <!-- BEGIN: Error Modal -->
                            <div data-tw-backdrop="" aria-hidden="true" tabindex="-1" id="error-modal-preview" 
                                class="modal group bg-gradient-to-b from-theme-1/50 via-theme-2/50 to-black/50 transition-[visibility,opacity] w-screen h-screen fixed left-0 top-0 [&:not(.show)]:duration-[0s,0.2s] [&:not(.show)]:delay-[0.2s,0s] [&:not(.show)]:invisible [&:not(.show)]:opacity-0 [&.show]:visible [&.show]:opacity-100 [&.show]:duration-[0s,0.4s] z-[9999]">
                                <div data-tw-merge class="w-[90%] mx-auto bg-white relative rounded-md shadow-md transition-[margin-top,transform] duration-[0.4s,0.3s] -mt-16 group-[.show]:mt-16 group-[.modal-static]:scale-[1.05] dark:bg-darkmode-600 sm:w-[460px] z-[9999]">
                                    <div class="p-5 text-center">
                                        <i data-lucide="x-circle" class="stroke-[1] w-16 h-16 text-danger mx-auto mt-3"></i>
                                        <div class="mt-5 text-3xl">Oops...</div>
                                        <div class="mt-2 text-slate-500">
                                            <?php echo $_SESSION['error']; ?>
                                        </div>
                                    </div>
                                    <div class="px-5 pb-8 text-center">
                                        <button data-tw-dismiss="modal" type="button" class="transition duration-200 border shadow-sm inline-flex items-center justify-center py-2 px-3 rounded-md font-medium cursor-pointer focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus-visible:outline-none dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:hover:not(:disabled)]:bg-opacity-90 [&:hover:not(:disabled)]:border-opacity-90 [&:not(button)]:text-center disabled:opacity-70 disabled:cursor-not-allowed bg-danger border-danger text-white dark:border-danger w-24">
                                            Ok
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <?php 
                            unset($_SESSION['error']);
                            endif; 
                            ?>

                            <!-- BEGIN: Add Special Order Modal -->
                            <div data-tw-backdrop="" aria-hidden="true" tabindex="-1" id="add-special-order-modal"
                                class="modal group bg-gradient-to-b from-theme-1/50 via-theme-2/50 to-black/50 transition-[visibility,opacity] w-screen h-screen fixed left-0 top-0 [&:not(.show)]:duration-[0s,0.2s] [&:not(.show)]:delay-[0.2s,0s] [&:not(.show)]:invisible [&:not(.show)]:opacity-0 [&.show]:visible [&.show]:opacity-100 [&.show]:duration-[0s,0.4s] z-[9999]">
                                <div data-tw-merge class="w-[90%] mx-auto bg-white relative rounded-md shadow-md transition-[margin-top,transform] duration-[0.4s,0.3s] -mt-16 group-[.show]:mt-16 group-[.modal-static]:scale-[1.05] dark:bg-darkmode-600 sm:w-[800px] z-[9999]">
                                    <!-- Modal Header -->
                                    <div class="flex items-center px-5 py-3 border-b border-slate-200/60 dark:border-darkmode-400 bg-primary/5">
                                        <h2 class="mr-auto text-xl font-medium flex items-center">
                                            <i data-lucide="file-plus" class="w-5 h-5 mr-2 text-primary"></i>
                                            Add Special Order
                                        </h2>
                                        <button class="text-slate-400 hover:text-slate-500 transition duration-200" data-tw-dismiss="modal">
                                            <i data-lucide="x" class="w-5 h-5"></i>
                                        </button>
                                    </div>

                                    <!-- Modal Body -->
                                    <div class="p-5">
                                        <form action="" method="POST" enctype="multipart/form-data">
                                            <div class="grid grid-cols-12 gap-4">
                                                <!-- Letters -->
                                                <div class="col-span-12">
                                                    <div class="border rounded-lg p-5 border-slate-200/60 dark:border-darkmode-400">
                                                        <label class="form-label font-medium mb-3 flex items-center">
                                                            <i data-lucide="file-text" class="w-4 h-4 mr-2 text-primary"></i>
                                                            Letters
                                                        </label>
                                                        <div class="border-2 border-dashed rounded-md pt-4 pb-4 dark:border-darkmode-400">
                                                            <div class="flex items-center justify-center">
                                                                <input type="file" name="letters_file" class="w-full px-4 hidden" accept=".pdf,.doc,.docx" id="letters_file">
                                                                <label for="letters_file" class="cursor-pointer py-2 px-4 bg-primary/10 text-primary rounded-md hover:bg-primary/20 transition-colors">
                                                                    <i data-lucide="upload" class="w-4 h-4 mr-2 inline-block"></i>
                                                                    Choose File
                                                                </label>
                                                            </div>
                                                            <div class="text-center text-xs mt-2 px-4 text-slate-500" id="letters_file_name">No file chosen</div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Serial Numbers -->
                                                <div class="col-span-12">
                                                    <div class="border rounded-lg p-5 border-slate-200/60 dark:border-darkmode-400">
                                                        <label class="form-label font-medium mb-3 flex items-center">
                                                            <i data-lucide="file-text" class="w-4 h-4 mr-2 text-primary"></i>
                                                            Serial Numbers
                                                        </label>
                                                        <div class="border-2 border-dashed rounded-md pt-4 pb-4 dark:border-darkmode-400">
                                                            <div class="flex items-center justify-center">
                                                                <input type="file" name="serial_numbers_file" class="w-full px-4 hidden" accept=".pdf,.doc,.docx" id="serial_numbers_file">
                                                                <label for="serial_numbers_file" class="cursor-pointer py-2 px-4 bg-primary/10 text-primary rounded-md hover:bg-primary/20 transition-colors">
                                                                    <i data-lucide="upload" class="w-4 h-4 mr-2 inline-block"></i>
                                                                    Choose File
                                                                </label>
                                                            </div>
                                                            <div class="text-center text-xs mt-2 px-4 text-slate-500" id="serial_numbers_file_name">No file chosen</div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Certificates Template -->
                                                <div class="col-span-12">
                                                    <div class="border rounded-lg p-5 border-slate-200/60 dark:border-darkmode-400">
                                                        <label class="form-label font-medium mb-3 flex items-center">
                                                            <i data-lucide="file-text" class="w-4 h-4 mr-2 text-primary"></i>
                                                            Certificates Template
                                                        </label>
                                                        <div class="border-2 border-dashed rounded-md pt-4 pb-4 dark:border-darkmode-400">
                                                            <div class="flex items-center justify-center">
                                                                <input type="file" name="certificates_template_file" class="w-full px-4 hidden" accept=".pdf,.doc,.docx" id="certificates_template_file">
                                                                <label for="certificates_template_file" class="cursor-pointer py-2 px-4 bg-primary/10 text-primary rounded-md hover:bg-primary/20 transition-colors">
                                                                    <i data-lucide="upload" class="w-4 h-4 mr-2 inline-block"></i>
                                                                    Choose File
                                                                </label>
                                                            </div>
                                                            <div class="text-center text-xs mt-2 px-4 text-slate-500" id="certificates_template_file_name">No file chosen</div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Modal Footer -->
                                            <div class="mt-7 flex items-center justify-end border-t border-slate-200/60 dark:border-darkmode-400 px-7 py-5">
                                                <div class="flex items-center">
                                                    <button type="button" data-tw-dismiss="modal" class="transition duration-200 border shadow-sm inline-flex items-center justify-center py-2 px-3 rounded-md font-medium cursor-pointer focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus-visible:outline-none dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:hover:not(:disabled)]:bg-opacity-90 [&:hover:not(:disabled)]:border-opacity-90 [&:not(button)]:text-center disabled:opacity-70 disabled:cursor-not-allowed border-secondary text-slate-500 dark:border-darkmode-100/40 dark:text-slate-300 [&:hover:not(:disabled)]:bg-secondary/20 [&:hover:not(:disabled)]:dark:bg-darkmode-100/10 mr-3">
                                                        <i data-lucide="x" class="stroke-[1] w-4 h-4 mr-2"></i>
                                                        Cancel
                                                    </button>
                                                    <button type="submit" class="transition duration-200 border shadow-sm inline-flex items-center justify-center py-2 px-3 rounded-md font-medium cursor-pointer focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus-visible:outline-none dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:hover:not(:disabled)]:bg-opacity-90 [&:hover:not(:disabled)]:border-opacity-90 [&:not(button)]:text-center disabled:opacity-70 disabled:cursor-not-allowed bg-primary border-primary text-white dark:border-primary">
                                                        <i data-lucide="upload-cloud" class="stroke-[1] w-4 h-4 mr-2"></i>
                                                        Upload Files
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <!-- END: Add Special Order Modal -->

                            <!-- BEGIN: Edit Modal Content -->
                            <div data-tw-backdrop="" aria-hidden="true" tabindex="-1" id="edit-file-modal" 
                                class="modal group bg-gradient-to-b from-theme-1/50 via-theme-2/50 to-black/50 transition-[visibility,opacity] w-screen h-screen fixed left-0 top-0 [&:not(.show)]:duration-[0s,0.2s] [&:not(.show)]:delay-[0.2s,0s] [&:not(.show)]:invisible [&:not(.show)]:opacity-0 [&.show]:visible [&.show]:opacity-100 [&.show]:duration-[0s,0.4s] z-[9999]">
                                <div data-tw-merge class="w-[90%] mx-auto bg-white relative rounded-md shadow-md transition-[margin-top,transform] duration-[0.4s,0.3s] -mt-16 group-[.show]:mt-16 group-[.modal-static]:scale-[1.05] dark:bg-darkmode-600 sm:w-[460px] z-[9999]">
                                    <div class="flex items-center px-5 py-3 border-b border-slate-200/60 dark:border-darkmode-400">
                                        <h2 class="mr-auto text-base font-medium">
                                            <i data-lucide="file-text" class="w-4 h-4 mr-2 text-primary inline-block"></i>
                                            Update Special Order File
                                        </h2>
                                        <button class="text-slate-400 hover:text-slate-500" data-tw-dismiss="modal">
                                            <i data-lucide="x" class="w-5 h-5"></i>
                                        </button>
                                    </div>
                                    <form action="update-special-order.php" method="POST" enctype="multipart/form-data">
                                        <div class="p-5">
                                            <input type="hidden" name="module_id" id="edit_module_id">
                                            <input type="hidden" name="file_type" id="edit_file_type">
                                            
                                            <div class="mt-3">
                                                <label id="edit_file_label" class="form-label font-medium mb-3 flex items-center">
                                                    <i data-lucide="file-text" class="w-4 h-4 mr-2 text-primary"></i>
                                                    Replace File
                                                </label>
                                                <div class="border-2 border-dashed rounded-md pt-4 pb-4 dark:border-darkmode-400">
                                                    <div class="flex items-center justify-center">
                                                        <input type="file" name="new_file" class="w-full px-4 hidden" accept=".pdf,.doc,.docx" id="update_file" required>
                                                        <label for="update_file" class="cursor-pointer py-2 px-4 bg-primary/10 text-primary rounded-md hover:bg-primary/20 transition-colors">
                                                            <i data-lucide="upload" class="w-4 h-4 mr-2 inline-block"></i>
                                                            Choose File
                                                        </label>
                                                    </div>
                                                    <div class="text-center text-xs mt-2 px-4 text-slate-500" id="update_file_name">No file chosen</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="px-5 py-3 text-right border-t border-slate-200/60 dark:border-darkmode-400">
                                            <button type="button" data-tw-dismiss="modal" class="transition duration-200 border shadow-sm inline-flex items-center justify-center py-2 px-3 rounded-md font-medium cursor-pointer focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus-visible:outline-none dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:hover:not(:disabled)]:bg-opacity-90 [&:hover:not(:disabled)]:border-opacity-90 [&:not(button)]:text-center disabled:opacity-70 disabled:cursor-not-allowed border-secondary text-slate-500 dark:border-darkmode-100/40 dark:text-slate-300 [&:hover:not(:disabled)]:bg-secondary/20 [&:hover:not(:disabled)]:dark:bg-darkmode-100/10 mr-1 w-20">
                                                <i data-lucide="x" class="stroke-[1] w-4 h-4 mr-2"></i>
                                                Cancel
                                            </button>
                                            <button type="submit" class="transition duration-200 border shadow-sm inline-flex items-center justify-center py-2 px-3 rounded-md font-medium cursor-pointer focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus-visible:outline-none dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:hover:not(:disabled)]:bg-opacity-90 [&:hover:not(:disabled)]:border-opacity-90 [&:not(button)]:text-center disabled:opacity-70 disabled:cursor-not-allowed bg-primary border-primary text-white dark:border-primary w-20">
                                                <i data-lucide="upload-cloud" class="stroke-[1] w-4 h-4 mr-2"></i>
                                                Update
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <!-- END: Edit Modal Content -->

                            <!-- BEGIN: Delete Modal Content -->
                            <div data-tw-backdrop="" aria-hidden="true" tabindex="-1" id="delete-modal-preview" 
                                class="modal group bg-gradient-to-b from-theme-1/50 via-theme-2/50 to-black/50 transition-[visibility,opacity] w-screen h-screen fixed left-0 top-0 [&:not(.show)]:duration-[0s,0.2s] [&:not(.show)]:delay-[0.2s,0s] [&:not(.show)]:invisible [&:not(.show)]:opacity-0 [&.show]:visible [&.show]:opacity-100 [&.show]:duration-[0s,0.4s] z-[9999]">
                                <div data-tw-merge class="w-[90%] mx-auto bg-white relative rounded-md shadow-md transition-[margin-top,transform] duration-[0.4s,0.3s] -mt-16 group-[.show]:mt-16 group-[.modal-static]:scale-[1.05] dark:bg-darkmode-600 sm:w-[460px] z-[9999]">
                                    <div class="p-5 text-center">
                                        <i data-lucide="x-circle" class="stroke-[1] w-16 h-16 text-danger mx-auto mt-3"></i>
                                        <div class="mt-5 text-3xl">Are you sure?</div>
                                        <div class="mt-2 text-slate-500">
                                            Do you really want to delete this file? <br>
                                            This process cannot be undone.
                                        </div>
                                    </div>
                                    <div class="px-5 pb-8 text-center">
                                        <form id="deleteForm" action="delete-special-order.php" method="POST" style="display: inline;">
                                            <input type="hidden" name="module_id" id="delete_module_id">
                                            <input type="hidden" name="file_type" id="delete_file_type">
                                            <button type="button" data-tw-dismiss="modal" class="transition duration-200 border shadow-sm inline-flex items-center justify-center py-2 px-3 rounded-md font-medium cursor-pointer focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus-visible:outline-none dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:hover:not(:disabled)]:bg-opacity-90 [&:hover:not(:disabled)]:border-opacity-90 [&:not(button)]:text-center disabled:opacity-70 disabled:cursor-not-allowed border-secondary text-slate-500 dark:border-darkmode-100/40 dark:text-slate-300 [&:hover:not(:disabled)]:bg-secondary/20 [&:hover:not(:disabled)]:dark:bg-darkmode-100/10 mr-1 w-24">
                                                Cancel
                                            </button>
                                            <button type="submit" class="transition duration-200 border shadow-sm inline-flex items-center justify-center py-2 px-3 rounded-md font-medium cursor-pointer focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus-visible:outline-none dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:hover:not(:disabled)]:bg-opacity-90 [&:hover:not(:disabled)]:border-opacity-90 [&:not(button)]:text-center disabled:opacity-70 disabled:cursor-not-allowed bg-danger border-danger text-white dark:border-danger w-24">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <!-- END: Delete Modal Content -->

                            <div class="mt-3.5 flex flex-col gap-8">
                                <div class="box box--stacked flex flex-col p-5">
                                    <div class="grid grid-cols-4 gap-5">
                                        <?php
                                        // Get file counts
                                        $counts = array();
                                        $file_queries = array(
                                            'Letters' => 'SELECT COUNT(*) as count FROM tbl_special_orders WHERE letters_file IS NOT NULL',
                                            'Serial Numbers' => 'SELECT COUNT(*) as count FROM tbl_special_orders WHERE serial_numbers_file IS NOT NULL',
                                            'Certificates Template' => 'SELECT COUNT(*) as count FROM tbl_special_orders WHERE certificates_template_file IS NOT NULL',
                                            'Total Files' => 'SELECT 
                                                (COUNT(letters_file) + 
                                                COUNT(serial_numbers_file) + 
                                                COUNT(certificates_template_file)) as count 
                                                FROM tbl_special_orders'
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
                                            'Letters' => 'mail',
                                            'Serial Numbers' => 'hash',
                                            'Certificates Template' => 'award',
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
                                        // Display Total Files last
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
                                <div class="box box--stacked flex flex-col">
                                    <div class="flex flex-col gap-y-2 p-5 sm:flex-row sm:items-center">
                                        <div>
                                            <div class="relative">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="search" class="lucide lucide-search absolute inset-y-0 left-0 z-10 my-auto ml-3 h-4 w-4 stroke-[1.3] text-slate-500">
                                                    <circle cx="11" cy="11" r="8"></circle>
                                                    <path d="m21 21-4.3-4.3"></path>
                                                </svg>
                                                <input type="text" id="searchInput" placeholder="Search Special Orders..." onkeyup="searchModules()" class="disabled:bg-slate-100 disabled:cursor-not-allowed dark:disabled:bg-darkmode-800/50 dark:disabled:border-transparent [&[readonly]]:bg-slate-100 [&[readonly]]:cursor-not-allowed [&[readonly]]:dark:bg-darkmode-800/50 [&[readonly]]:dark:border-transparent transition duration-200 ease-in-out w-full text-sm border-slate-200 shadow-sm placeholder:text-slate-400/90 focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus:border-primary focus:border-opacity-40 dark:bg-darkmode-800 dark:border-transparent dark:focus:ring-slate-700 dark:focus:ring-opacity-50 dark:placeholder:text-slate-500/80 [&[type='file']]:border file:mr-4 file:py-2 file:px-4 file:rounded-l-md file:border-0 file:border-r-[1px] file:border-slate-100/10 file:text-sm file:font-semibold file:bg-slate-100 file:text-slate-500/70 hover:file:bg-200 group-[.form-inline]:flex-1 group-[.input-group]:rounded-none group-[.input-group]:[&:not(:first-child)]:border-l-transparent group-[.input-group]:first:rounded-l group-[.input-group]:last:rounded-r group-[.input-group]:z-10 rounded-[0.5rem] pl-9 sm:w-64">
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
                                                    <td class="px-5 border-b dark:border-darkmode-300 border-t border-slate-200/60 bg-slate-50 py-4 font-medium text-slate-500 text-center">
                                                        Status
                                                    </td>
                                                    <td class="px-5 border-b dark:border-darkmode-300 w-20 border-t border-slate-200/60 bg-slate-50 py-4 text-center font-medium text-slate-500">
                                                        Action
                                                    </td>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                // Fetch special orders
                                                $sql = "SELECT * FROM tbl_special_orders ORDER BY created_at DESC";
                                                $result = $conn->query($sql);

                                                if ($result && $result->num_rows > 0) {
                                                    while ($row = $result->fetch_assoc()) {
                                                        // Define the mapping of database columns to display names
                                                        $file_mappings = [
                                                            'letters_file' => 'Letters',
                                                            'serial_numbers_file' => 'Serial Numbers',
                                                            'certificates_template_file' => 'Certificates Template'
                                                        ];

                                                        // Loop through each file field
                                                        foreach ($file_mappings as $field_name => $display_name) {
                                                            if (!empty($row[$field_name])) {
                                                                $file = $row[$field_name];
                                                ?>
                                                <tr class="[&_td]:last:border-b-0">
                                                    <td class="px-5 border-b dark:border-darkmode-300 border-dashed py-4 dark:bg-darkmode-600">
                                                        <div class="flex items-center">
                                                            <div class="ml-3.5">
                                                                                <a class="whitespace-nowrap font-medium" href="../uploads/special-orders/<?php echo htmlspecialchars($file); ?>" target="_blank">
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
                                                                            <a href="../uploads/special-orders/<?php echo htmlspecialchars($file); ?>" target="_blank" class="hover:text-primary/70">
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
                                                        <div class="flex items-center justify-center space-x-2">
                                                                            <a href="../uploads/special-orders/<?php echo htmlspecialchars($file); ?>" target="_blank"
                                                               class="cursor-pointer flex items-center justify-center h-8 w-8 rounded-full text-primary hover:bg-primary/20 transition-colors duration-200">
                                                                <i data-lucide="eye" class="stroke-[1] w-4 h-4"></i>
                                                            </a>
                                                            <a href="javascript:;" onclick="editFile(<?php echo $row['id']; ?>, '<?php echo $field_name; ?>', '<?php echo htmlspecialchars($display_name); ?>')" 
                                                               class="cursor-pointer flex items-center justify-center h-8 w-8 rounded-full text-success hover:bg-success/20 transition-colors duration-200">
                                                                <i data-lucide="edit-2" class="stroke-[1] w-4 h-4"></i>
                                                            </a>
                                                            <a href="javascript:;" onclick="showDeleteModal(<?php echo $row['id']; ?>, '<?php echo $field_name; ?>', '<?php echo htmlspecialchars($file); ?>')" 
                                                               class="cursor-pointer flex items-center justify-center h-8 w-8 rounded-full text-danger hover:bg-danger/20 transition-colors duration-200">
                                                                <i data-lucide="trash-2" class="stroke-[1] w-4 h-4"></i>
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
                                                            No special orders found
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
    <script src="../dist/js/vendors/modal.js"></script>
    <script src="../dist/js/vendors/image-zoom.js"></script>
    <script src="../dist/js/vendors/simplebar.js"></script>
    <script src="../dist/js/vendors/transition.js"></script>
    <script src="../dist/js/components/base/theme-color.js"></script>
    <script src="../dist/js/components/base/lucide.js"></script>
    <script src="../dist/js/components/base/tippy.js"></script>
    <script src="../dist/js/themes/shuriken.js"></script>
    <script src="../dist/js/components/quick-search.js"></script>
    <!-- END: Vendor JS Assets-->

    <script>
    document.addEventListener('DOMContentLoaded', function() {
            // Update file name display for add modal file inputs
            const fileInputs = [
                'letters_file',
                'serial_numbers_file',
                'certificates_template_file',
                'update_file' // Add the edit modal file input
            ];

            fileInputs.forEach(inputId => {
                const fileInput = document.getElementById(inputId);
                if (fileInput) {
                    fileInput.addEventListener('change', function() {
                        const nameDisplay = document.getElementById(inputId + '_name');
                if (nameDisplay) {
                    nameDisplay.textContent = this.files[0] ? this.files[0].name : 'No file chosen';
                        }
                    });
                }
        });

        // Initialize all dropdowns
        const dropdownButtons = document.querySelectorAll('[data-tw-toggle="dropdown"]');
        dropdownButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                const dropdown = this.nextElementSibling;
                const allDropdowns = document.querySelectorAll('.dropdown-menu');
                
                // Close all other dropdowns
                allDropdowns.forEach(d => {
                    if (d !== dropdown) {
                        d.classList.add('hidden');
                    }
                });
                
                // Toggle current dropdown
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

    // Function to handle file editing
    function editFile(moduleId, fileType, displayName) {
        // Set the values in the edit modal
        document.getElementById('edit_module_id').value = moduleId;
        document.getElementById('edit_file_type').value = fileType;
        document.getElementById('edit_file_label').textContent = 'Replace ' + displayName;

            // Reset the file input and filename display
            const updateFileInput = document.getElementById('update_file');
            if (updateFileInput) {
                updateFileInput.value = '';
                document.getElementById('update_file_name').textContent = 'No file chosen';
            }
        
        // Show the modal using the modal API
        const modal = document.querySelector("#edit-file-modal");
        modal.classList.add('show');
    }

        // Function to show delete confirmation modal
    function showDeleteModal(moduleId, fileType, fileName) {
        // Set the values in the delete form
        document.getElementById('delete_module_id').value = moduleId;
        document.getElementById('delete_file_type').value = fileType;
        
        // Show the modal using the modal API
        const modal = document.querySelector("#delete-modal-preview");
        modal.classList.add('show');
    }

    // Close modal when clicking outside or on close button
    document.addEventListener('click', function(e) {
            if (e.target.hasAttribute('data-tw-dismiss')) {
                const modal = e.target.closest('.modal');
                if (modal) {
            modal.classList.remove('show');
                }
            }
        });

        // Search functionality
    function searchModules() {
        let input = document.getElementById('searchInput');
        let filter = input.value.toUpperCase();
        let table = document.querySelector('table');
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
</body>

</html>