<?php
session_start();
include '../sql/sql.php';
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
    <meta name="description"
        content="Tailwise admin is super flexible, powerful, clean & modern responsive tailwind admin template with unlimited possibilities.">
    <meta name="keywords"
        content="admin template, Tailwise Admin Template, dashboard template, flat admin template, responsive admin template, web app">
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
                class="content transition-[margin,width] duration-100 px-5 pt-[39px] pb-16 content--compact xl:ml-[275px] [&amp;.content--compact]:xl:ml-[91px]">
                <div class="container mt-[65px]">
                    <div class="grid grid-cols-12 gap-x-6 gap-y-10">
                        <div class="col-span-12">
                            <div class="flex flex-col gap-y-3 md:h-10 md:flex-row md:items-center">
                                <div class="text-base font-medium group-[.mode--light]:text-white">
                                    List of Enrolled Students
                                </div>
                                <div class="flex flex-col gap-x-3 gap-y-2 sm:flex-row md:ml-auto">
                                    <!-- BEGIN: Modal Toggle -->
                                    <button data-tw-toggle="modal" data-tw-target="#add-enrollment-modal"
                                        class="transition duration-200 border shadow-sm inline-flex items-center justify-center py-2 px-3 rounded-md font-medium cursor-pointer focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus-visible:outline-none dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:hover:not(:disabled)]:bg-opacity-90 [&:hover:not(:disabled)]:border-opacity-90 [&:not(button)]:text-center disabled:opacity-70 disabled:cursor-not-allowed bg-primary border-primary text-white dark:border-primary">
                                        <i data-lucide="user-plus" class="stroke-[1] w-4 h-4 mr-2"></i>
                                        Enroll Student
                                    </button>
                                    <!-- END: Modal Toggle -->
                                </div>
                            </div>
                            <!-- BEGIN: Enrollment Modal -->
                            <div id="add-enrollment-modal"
                                class="modal group bg-gradient-to-b from-theme-1/50 via-theme-2/50 to-black/50 transition-[visibility,opacity] w-screen h-screen fixed left-0 top-0 [&:not(.show)]:duration-[0s,0.2s] [&:not(.show)]:delay-[0.2s,0s] [&:not(.show)]:invisible [&:not(.show)]:opacity-0 [&.show]:visible [&.show]:opacity-100 [&.show]:duration-[0s,0.4s] z-[9999]">
                                <div
                                    class="w-[90%] mx-auto bg-white relative rounded-md shadow-md transition-[margin-top,transform] duration-[0.4s,0.3s] -mt-16 group-[.show]:mt-16 group-[.modal-static]:scale-[1.05] dark:bg-darkmode-600 sm:w-[800px] z-[9999]">
                                    <!-- Modal Header -->
                                    <div
                                        class="flex items-center px-5 py-3 border-b border-slate-200/60 dark:border-darkmode-400 bg-primary/5">
                                        <h2 class="mr-auto text-xl font-medium flex items-center">
                                            <i data-lucide="user-plus" class="w-5 h-5 mr-2 text-primary"></i>
                                            Enroll Student
                                        </h2>
                                        <button class="text-slate-400 hover:text-slate-500 transition duration-200"
                                            data-tw-dismiss="modal">
                                            <i data-lucide="x" class="w-5 h-5"></i>
                                        </button>
                                    </div>

                                    <form action="process-enrollment.php" method="POST" enctype="multipart/form-data"
                                        id="enrollment-form">
                                        <div class="p-5">
                                            <div class="grid grid-cols-12 gap-4">
                                                <!-- Left Column -->
                                                <div class="col-span-12 sm:col-span-6">
                                                    <div class="grid grid-cols-1 gap-4">
                                                        <!-- Personal Information -->
                                                        <div>
                                                            <label for="academic_year"
                                                                class="form-label font-medium">Academic Year</label>
                                                            <input type="text" id="academic_year" name="academic_year"
                                                                placeholder="e.g., 2024-2025" class="disabled:bg-slate-100 disabled:cursor-not-allowed 
               dark:disabled:bg-darkmode-800/50 dark:disabled:border-transparent
               transition duration-200 ease-in-out w-full text-sm border-slate-200 shadow-sm 
               rounded-md placeholder:text-slate-400/90 focus:ring-4 focus:ring-primary 
               focus:ring-opacity-20 focus:border-primary focus:border-opacity-40 
               dark:bg-darkmode-800 dark:border-transparent dark:focus:ring-slate-700 
               dark:focus:ring-opacity-50 dark:placeholder:text-slate-500/80" required>
                                                        </div>

                                                        <div>
                                                            <label for="fname" class="form-label font-medium">First
                                                                Name</label>
                                                            <input type="text" id="fname" name="fname"
                                                                class="disabled:bg-slate-100 disabled:cursor-not-allowed dark:disabled:bg-darkmode-800/50 dark:disabled:border-transparent [&[readonly]]:bg-slate-100 [&[readonly]]:cursor-not-allowed [&[readonly]]:dark:bg-darkmode-800/50 [&[readonly]]:dark:border-transparent transition duration-200 ease-in-out w-full text-sm border-slate-200 shadow-sm rounded-md placeholder:text-slate-400/90 focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus:border-primary focus:border-opacity-40 dark:bg-darkmode-800 dark:border-transparent dark:focus:ring-slate-700 dark:focus:ring-opacity-50 dark:placeholder:text-slate-500/80"
                                                                required>
                                                        </div>
                                                        <div>
                                                            <label for="mname" class="form-label font-medium">Middle
                                                                Name</label>
                                                            <input type="text" id="mname" name="mname"
                                                                class="disabled:bg-slate-100 disabled:cursor-not-allowed dark:disabled:bg-darkmode-800/50 dark:disabled:border-transparent [&[readonly]]:bg-slate-100 [&[readonly]]:cursor-not-allowed [&[readonly]]:dark:bg-darkmode-800/50 [&[readonly]]:dark:border-transparent transition duration-200 ease-in-out w-full text-sm border-slate-200 shadow-sm rounded-md placeholder:text-slate-400/90 focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus:border-primary focus:border-opacity-40 dark:bg-darkmode-800 dark:border-transparent dark:focus:ring-slate-700 dark:focus:ring-opacity-50 dark:placeholder:text-slate-500/80">
                                                        </div>
                                                        <div>
                                                            <label for="lname" class="form-label font-medium">Last
                                                                Name</label>
                                                            <input type="text" id="lname" name="lname"
                                                                class="disabled:bg-slate-100 disabled:cursor-not-allowed dark:disabled:bg-darkmode-800/50 dark:disabled:border-transparent [&[readonly]]:bg-slate-100 [&[readonly]]:cursor-not-allowed [&[readonly]]:dark:bg-darkmode-800/50 [&[readonly]]:dark:border-transparent transition duration-200 ease-in-out w-full text-sm border-slate-200 shadow-sm rounded-md placeholder:text-slate-400/90 focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus:border-primary focus:border-opacity-40 dark:bg-darkmode-800 dark:border-transparent dark:focus:ring-slate-700 dark:focus:ring-opacity-50 dark:placeholder:text-slate-500/80"
                                                                required>
                                                        </div>
                                                        <div>
                                                            <label for="suffix"
                                                                class="form-label font-medium">Suffix</label>
                                                            <input type="text" id="suffix" name="suffix"
                                                                class="disabled:bg-slate-100 disabled:cursor-not-allowed dark:disabled:bg-darkmode-800/50 dark:disabled:border-transparent [&[readonly]]:bg-slate-100 [&[readonly]]:cursor-not-allowed [&[readonly]]:dark:bg-darkmode-800/50 [&[readonly]]:dark:border-transparent transition duration-200 ease-in-out w-full text-sm border-slate-200 shadow-sm rounded-md placeholder:text-slate-400/90 focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus:border-primary focus:border-opacity-40 dark:bg-darkmode-800 dark:border-transparent dark:focus:ring-slate-700 dark:focus:ring-opacity-50 dark:placeholder:text-slate-500/80">
                                                        </div>
                                                        <div>
                                                            <label for="sex" class="form-label font-medium">Sex</label>
                                                            <select id="sex" name="sex"
                                                                class="disabled:bg-slate-100 disabled:cursor-not-allowed dark:disabled:bg-darkmode-800/50 [&[readonly]]:bg-slate-100 [&[readonly]]:cursor-not-allowed [&[readonly]]:dark:bg-darkmode-800/50 [&[readonly]]:dark:border-transparent transition duration-200 ease-in-out w-full text-sm border-slate-200 shadow-sm rounded-md py-2 px-3 pr-8 focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus:border-primary focus:border-opacity-40 dark:bg-darkmode-800 dark:border-transparent dark:focus:ring-slate-700 dark:focus:ring-opacity-50"
                                                                required>
                                                                <option value="">Select Sex</option>
                                                                <option value="Male">Male</option>
                                                                <option value="Female">Female</option>
                                                            </select>
                                                        </div>
                                                        <div>
                                                            <label for="date_of_birth"
                                                                class="form-label font-medium">Date of Birth</label>
                                                            <input type="date" id="date_of_birth" name="date_of_birth"
                                                                class="disabled:bg-slate-100 disabled:cursor-not-allowed dark:disabled:bg-darkmode-800/50 dark:disabled:border-transparent [&[readonly]]:bg-slate-100 [&[readonly]]:cursor-not-allowed [&[readonly]]:dark:bg-darkmode-800/50 [&[readonly]]:dark:border-transparent transition duration-200 ease-in-out w-full text-sm border-slate-200 shadow-sm rounded-md placeholder:text-slate-400/90 focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus:border-primary focus:border-opacity-40 dark:bg-darkmode-800 dark:border-transparent dark:focus:ring-slate-700 dark:focus:ring-opacity-50 dark:placeholder:text-slate-500/80"
                                                                required>
                                                        </div>

                                                    </div>
                                                </div>

                                                <!-- Right Column -->
                                                <div class="col-span-12 sm:col-span-6">
                                                    <div class="grid grid-cols-1 gap-4">
                                                        <!-- Academic & Contact Information -->
                                                        <div>
                                                            <label for="military_science"
                                                                class="form-label font-medium">Military_science</label>
                                                            <select id="military_science" name="military_science"
                                                                class="disabled:bg-slate-100 disabled:cursor-not-allowed dark:disabled:bg-darkmode-800/50 [&[readonly]]:bg-slate-100 [&[readonly]]:cursor-not-allowed [&[readonly]]:dark:bg-darkmode-800/50 [&[readonly]]:dark:border-transparent transition duration-200 ease-in-out w-full text-sm border-slate-200 shadow-sm rounded-md py-2 px-3 pr-8 focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus:border-primary focus:border-opacity-40 dark:bg-darkmode-800 dark:border-transparent dark:focus:ring-slate-700 dark:focus:ring-opacity-50"
                                                                required>
                                                                <option value="">Select</option>
                                                                <option value="Military science 1">Military Science-1
                                                                    (MS1)</option>
                                                                <option value="Military science 2">Military Science-2
                                                                    (MS2)</option>
                                                            </select>
                                                        </div>
                                                        <div>
                                                            <label for="course"
                                                                class="form-label font-medium">Course</label>
                                                            <select id="course" name="course"
                                                                class="disabled:bg-slate-100 disabled:cursor-not-allowed dark:disabled:bg-darkmode-800/50 [&[readonly]]:bg-slate-100 [&[readonly]]:cursor-not-allowed [&[readonly]]:dark:bg-darkmode-800/50 [&[readonly]]:dark:border-transparent transition duration-200 ease-in-out w-full text-sm border-slate-200 shadow-sm rounded-md py-2 px-3 pr-8 focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus:border-primary focus:border-opacity-40 dark:bg-darkmode-800 dark:border-transparent dark:focus:ring-slate-700 dark:focus:ring-opacity-50"
                                                                required>
                                                                <option value="">Select Course</option>
                                                                <option
                                                                    value="Bachelor of Science in Information Technology">
                                                                    Bachelor of Science in Information Technology (BSIT)
                                                                </option>
                                                                <option value="Bachelor in Elementary Education">
                                                                    Bachelor in Elementary Education (BEED)</option>
                                                            </select>
                                                        </div>
                                                        <div>
                                                            <label for="contact_number"
                                                                class="form-label font-medium">Contact Number</label>
                                                            <input type="text" id="contact_number" name="contact_number"
                                                                class="disabled:bg-slate-100 disabled:cursor-not-allowed dark:disabled:bg-darkmode-800/50 dark:disabled:border-transparent [&[readonly]]:bg-slate-100 [&[readonly]]:cursor-not-allowed [&[readonly]]:dark:bg-darkmode-800/50 [&[readonly]]:dark:border-transparent transition duration-200 ease-in-out w-full text-sm border-slate-200 shadow-sm rounded-md placeholder:text-slate-400/90 focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus:border-primary focus:border-opacity-40 dark:bg-darkmode-800 dark:border-transparent dark:focus:ring-slate-700 dark:focus:ring-opacity-50 dark:placeholder:text-slate-500/80"
                                                                required>
                                                        </div>
                                                        <div>
                                                            <label for="email"
                                                                class="form-label font-medium">Email</label>
                                                            <input type="email" id="email" name="email"
                                                                class="disabled:bg-slate-100 disabled:cursor-not-allowed dark:disabled:bg-darkmode-800/50 dark:disabled:border-transparent [&[readonly]]:bg-slate-100 [&[readonly]]:cursor-not-allowed [&[readonly]]:dark:bg-darkmode-800/50 [&[readonly]]:dark:border-transparent transition duration-200 ease-in-out w-full text-sm border-slate-200 shadow-sm rounded-md placeholder:text-slate-400/90 focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus:border-primary focus:border-opacity-40 dark:bg-darkmode-800 dark:border-transparent dark:focus:ring-slate-700 dark:focus:ring-opacity-50 dark:placeholder:text-slate-500/80"
                                                                required>
                                                        </div>
                                                        <div>
                                                            <label for="password"
                                                                class="form-label font-medium">Password</label>
                                                            <input type="password" id="password" name="password"
                                                                class="disabled:bg-slate-100 disabled:cursor-not-allowed dark:disabled:bg-darkmode-800/50 dark:disabled:border-transparent [&[readonly]]:bg-slate-100 [&[readonly]]:cursor-not-allowed [&[readonly]]:dark:bg-darkmode-800/50 [&[readonly]]:dark:border-transparent transition duration-200 ease-in-out w-full text-sm border-slate-200 shadow-sm rounded-md placeholder:text-slate-400/90 focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus:border-primary focus:border-opacity-40 dark:bg-darkmode-800 dark:border-transparent dark:focus:ring-slate-700 dark:focus:ring-opacity-50 dark:placeholder:text-slate-500/80"
                                                                required>
                                                        </div>
                                                        <div>
                                                            <label for="age" class="form-label font-medium">Age</label>
                                                            <input type="number" id="age" name="age"
                                                                class="disabled:bg-slate-100 disabled:cursor-not-allowed dark:disabled:bg-darkmode-800/50 dark:disabled:border-transparent [&[readonly]]:bg-slate-100 [&[readonly]]:cursor-not-allowed [&[readonly]]:dark:bg-darkmode-800/50 [&[readonly]]:dark:border-transparent transition duration-200 ease-in-out w-full text-sm border-slate-200 shadow-sm rounded-md placeholder:text-slate-400/90 focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus:border-primary focus:border-opacity-40 dark:bg-darkmode-800 dark:border-transparent dark:focus:ring-slate-700 dark:focus:ring-opacity-50 dark:placeholder:text-slate-500/80"
                                                                required>
                                                        </div>
                                                        <div>
                                                            <!-- Hidden status field - automatically set to Active -->
                                                            <input type="hidden" name="status" value="Active">
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Full Width Fields -->
                                                <div class="col-span-12">
                                                    <label for="address" class="form-label font-medium">Address</label>
                                                    <textarea id="address" name="address"
                                                        class="disabled:bg-slate-100 disabled:cursor-not-allowed dark:disabled:bg-darkmode-800/50 dark:disabled:border-transparent [&[readonly]]:bg-slate-100 [&[readonly]]:cursor-not-allowed [&[readonly]]:dark:bg-darkmode-800/50 [&[readonly]]:dark:border-transparent transition duration-200 ease-in-out w-full text-sm border-slate-200 shadow-sm rounded-md placeholder:text-slate-400/90 focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus:border-primary focus:border-opacity-40 dark:bg-darkmode-800 dark:border-transparent dark:focus:ring-slate-700 dark:focus:ring-opacity-50 dark:placeholder:text-slate-500/80"
                                                        rows="3" required></textarea>
                                                </div>

                                                <div class="col-span-12">
                                                    <label class="form-label font-medium mb-3 flex items-center">Profile
                                                        Image</label>
                                                    <div
                                                        class="border-2 border-dashed rounded-md pt-4 pb-4 dark:border-darkmode-400">
                                                        <div class="flex items-center justify-center">
                                                            <input type="file" name="profile_image"
                                                                class="w-full px-4 hidden" accept="image/*"
                                                                id="profile_image">
                                                            <label for="profile_image"
                                                                class="cursor-pointer py-2 px-4 bg-primary/10 text-primary rounded-md hover:bg-primary/20 transition-colors">
                                                                <i data-lucide="upload"
                                                                    class="w-4 h-4 mr-2 inline-block"></i>
                                                                Choose File
                                                            </label>
                                                        </div>
                                                        <div class="text-center text-xs mt-2 px-4 text-slate-500"
                                                            id="profile_image_name">No file chosen</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Modal Footer -->
                                        <div
                                            class="mt-7 flex items-center justify-end border-t border-slate-200/60 dark:border-darkmode-400 px-7 py-5">
                                            <button type="button" data-tw-dismiss="modal"
                                                class="transition duration-200 border shadow-sm inline-flex items-center justify-center py-2 px-3 rounded-md font-medium cursor-pointer focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus-visible:outline-none dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:hover:not(:disabled)]:bg-opacity-90 [&:hover:not(:disabled)]:border-opacity-90 [&:not(button)]:text-center disabled:opacity-70 disabled:cursor-not-allowed border-secondary text-slate-500 dark:border-darkmode-100/40 dark:text-slate-300 [&:hover:not(:disabled)]:bg-secondary/20 [&:hover:not(:disabled)]:dark:bg-darkmode-100/10 mr-3">
                                                <i data-lucide="x" class="stroke-[1] w-4 h-4 mr-2"></i>
                                                Cancel
                                            </button>
                                            <button type="submit"
                                                class="transition duration-200 border shadow-sm inline-flex items-center justify-center py-2 px-3 rounded-md font-medium cursor-pointer focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus-visible:outline-none dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:hover:not(:disabled)]:bg-opacity-90 [&:hover:not(:disabled)]:border-opacity-90 [&:not(button)]:text-center disabled:opacity-70 disabled:cursor-not-allowed bg-primary border-primary text-white dark:border-primary">
                                                <i data-lucide="user-plus" class="stroke-[1] w-4 h-4 mr-2"></i>
                                                Enroll Student
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <!-- END: Enrollment Modal -->

                            <!-- BEGIN: Edit Enrollment Modal -->
                            <div id="edit-enrollment-modal"
                                class="modal group bg-gradient-to-b from-theme-1/50 via-theme-2/50 to-black/50 transition-[visibility,opacity] w-screen h-screen fixed left-0 top-0 [&:not(.show)]:duration-[0s,0.2s] [&:not(.show)]:delay-[0.2s,0s] [&:not(.show)]:invisible [&:not(.show)]:opacity-0 [&.show]:visible [&.show]:opacity-100 [&.show]:duration-[0s,0.4s] z-[9999]">
                                <div
                                    class="w-[90%] mx-auto bg-white relative rounded-md shadow-md transition-[margin-top,transform] duration-[0.4s,0.3s] -mt-16 group-[.show]:mt-16 group-[.modal-static]:scale-[1.05] dark:bg-darkmode-600 sm:w-[800px] z-[9999]">
                                    <!-- Modal Header -->
                                    <div
                                        class="flex items-center px-5 py-3 border-b border-slate-200/60 dark:border-darkmode-400 bg-primary/5">
                                        <h2 class="mr-auto text-xl font-medium flex items-center">
                                            <i data-lucide="edit" class="w-5 h-5 mr-2 text-primary"></i>
                                            Edit Student
                                        </h2>
                                        <button class="text-slate-400 hover:text-slate-500 transition duration-200"
                                            data-tw-dismiss="modal">
                                            <i data-lucide="x" class="w-5 h-5"></i>
                                        </button>
                                    </div>

                                    <form id="edit-enrollment-form" action="process-enrollment.php" method="POST"
                                        enctype="multipart/form-data">
                                        <input type="hidden" id="edit_student_id" name="student_id">
                                        <div class="p-5">
                                            <div class="grid grid-cols-12 gap-4">
                                                <!-- Left Column -->
                                                <div class="col-span-12 sm:col-span-6">
                                                    <div class="grid grid-cols-1 gap-4">
                                                        <!-- Personal Information -->
                                                        <div>
                                                            <label for="edit_academic_year"
                                                                class="form-label font-medium">Academic Year</label>
                                                            <input type="text" id="edit_academic_year"
                                                                name="academic_year" placeholder="e.g., 2024-2025"
                                                                class="disabled:bg-slate-100 disabled:cursor-not-allowed 
               dark:disabled:bg-darkmode-800/50 dark:disabled:border-transparent
               transition duration-200 ease-in-out w-full text-sm border-slate-200 shadow-sm 
               rounded-md placeholder:text-slate-400/90 focus:ring-4 focus:ring-primary 
               focus:ring-opacity-20 focus:border-primary focus:border-opacity-40 
               dark:bg-darkmode-800 dark:border-transparent dark:focus:ring-slate-700 
               dark:focus:ring-opacity-50 dark:placeholder:text-slate-500/80" required>
                                                        </div>

                                                        <div>
                                                            <label for="edit_fname" class="form-label font-medium">First
                                                                Name</label>
                                                            <input type="text" id="edit_fname" name="fname"
                                                                class="disabled:bg-slate-100 disabled:cursor-not-allowed dark:disabled:bg-darkmode-800/50 dark:disabled:border-transparent [&[readonly]]:bg-slate-100 [&[readonly]]:cursor-not-allowed [&[readonly]]:dark:bg-darkmode-800/50 [&[readonly]]:dark:border-transparent transition duration-200 ease-in-out w-full text-sm border-slate-200 shadow-sm rounded-md placeholder:text-slate-400/90 focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus:border-primary focus:border-opacity-40 dark:bg-darkmode-800 dark:border-transparent dark:focus:ring-slate-700 dark:focus:ring-opacity-50 dark:placeholder:text-slate-500/80"
                                                                required>
                                                        </div>
                                                        <div>
                                                            <label for="edit_mname"
                                                                class="form-label font-medium">Middle Name</label>
                                                            <input type="text" id="edit_mname" name="mname"
                                                                class="disabled:bg-slate-100 disabled:cursor-not-allowed dark:disabled:bg-darkmode-800/50 dark:disabled:border-transparent [&[readonly]]:bg-slate-100 [&[readonly]]:cursor-not-allowed [&[readonly]]:dark:bg-darkmode-800/50 [&[readonly]]:dark:border-transparent transition duration-200 ease-in-out w-full text-sm border-slate-200 shadow-sm rounded-md placeholder:text-slate-400/90 focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus:border-primary focus:border-opacity-40 dark:bg-darkmode-800 dark:border-transparent dark:focus:ring-slate-700 dark:focus:ring-opacity-50 dark:placeholder:text-slate-500/80">
                                                        </div>
                                                        <div>
                                                            <label for="edit_lname" class="form-label font-medium">Last
                                                                Name</label>
                                                            <input type="text" id="edit_lname" name="lname"
                                                                class="disabled:bg-slate-100 disabled:cursor-not-allowed dark:disabled:bg-darkmode-800/50 dark:disabled:border-transparent [&[readonly]]:bg-slate-100 [&[readonly]]:cursor-not-allowed [&[readonly]]:dark:bg-darkmode-800/50 [&[readonly]]:dark:border-transparent transition duration-200 ease-in-out w-full text-sm border-slate-200 shadow-sm rounded-md placeholder:text-slate-400/90 focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus:border-primary focus:border-opacity-40 dark:bg-darkmode-800 dark:border-transparent dark:focus:ring-slate-700 dark:focus:ring-opacity-50 dark:placeholder:text-slate-500/80"
                                                                required>
                                                        </div>
                                                        <div>
                                                            <label for="edit_suffix"
                                                                class="form-label font-medium">Suffix</label>
                                                            <input type="text" id="edit_suffix" name="suffix"
                                                                class="disabled:bg-slate-100 disabled:cursor-not-allowed dark:disabled:bg-darkmode-800/50 dark:disabled:border-transparent [&[readonly]]:bg-slate-100 [&[readonly]]:cursor-not-allowed [&[readonly]]:dark:bg-darkmode-800/50 [&[readonly]]:dark:border-transparent transition duration-200 ease-in-out w-full text-sm border-slate-200 shadow-sm rounded-md placeholder:text-slate-400/90 focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus:border-primary focus:border-opacity-40 dark:bg-darkmode-800 dark:border-transparent dark:focus:ring-slate-700 dark:focus:ring-opacity-50 dark:placeholder:text-slate-500/80">
                                                        </div>
                                                        <div>
                                                            <label for="edit_sex"
                                                                class="form-label font-medium">Sex</label>
                                                            <select id="edit_sex" name="sex"
                                                                class="disabled:bg-slate-100 disabled:cursor-not-allowed dark:disabled:bg-darkmode-800/50 dark:disabled:border-transparent [&[readonly]]:bg-slate-100 [&[readonly]]:cursor-not-allowed [&[readonly]]:dark:bg-darkmode-800/50 [&[readonly]]:dark:border-transparent transition duration-200 ease-in-out w-full text-sm border-slate-200 shadow-sm rounded-md placeholder:text-slate-400/90 focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus:border-primary focus:border-opacity-40 dark:bg-darkmode-800 dark:border-transparent dark:focus:ring-slate-700 dark:focus:ring-opacity-50 dark:placeholder:text-slate-500/80"
                                                                required>
                                                                <option value="Male">Male</option>
                                                                <option value="Female">Female</option>
                                                            </select>
                                                        </div>
                                                        <div>
                                                            <label for="edit_date_of_birth"
                                                                class="form-label font-medium">Date of Birth</label>
                                                            <input type="date" id="edit_date_of_birth"
                                                                name="date_of_birth"
                                                                class="disabled:bg-slate-100 disabled:cursor-not-allowed dark:disabled:bg-darkmode-800/50 dark:disabled:border-transparent [&[readonly]]:bg-slate-100 [&[readonly]]:cursor-not-allowed [&[readonly]]:dark:bg-darkmode-800/50 [&[readonly]]:dark:border-transparent transition duration-200 ease-in-out w-full text-sm border-slate-200 shadow-sm rounded-md placeholder:text-slate-400/90 focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus:border-primary focus:border-opacity-40 dark:bg-darkmode-800 dark:border-transparent dark:focus:ring-slate-700 dark:focus:ring-opacity-50 dark:placeholder:text-slate-500/80"
                                                                required>
                                                        </div>
                                                        <div>
                                                            <label for="edit_address"
                                                                class="form-label font-medium">Address</label>
                                                            <textarea id="edit_address" name="address"
                                                                class="disabled:bg-slate-100 disabled:cursor-not-allowed dark:disabled:bg-darkmode-800/50 dark:disabled:border-transparent [&[readonly]]:bg-slate-100 [&[readonly]]:cursor-not-allowed [&[readonly]]:dark:bg-darkmode-800/50 [&[readonly]]:dark:border-transparent transition duration-200 ease-in-out w-full text-sm border-slate-200 shadow-sm rounded-md placeholder:text-slate-400/90 focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus:border-primary focus:border-opacity-40 dark:bg-darkmode-800 dark:border-transparent dark:focus:ring-slate-700 dark:focus:ring-opacity-50 dark:placeholder:text-slate-500/80"
                                                                required></textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- Right Column -->
                                                <div class="col-span-12 sm:col-span-6">
                                                    <div class="grid grid-cols-1 gap-4">
                                                        <!-- Academic & Contact Information -->
                                                        <div>
                                                            <label for="edit_military_science"
                                                                class="form-label font-medium">Military Science</label>
                                                            <input type="text" id="edit_military_science"
                                                                name="military_science"
                                                                class="disabled:bg-slate-100 disabled:cursor-not-allowed dark:disabled:bg-darkmode-800/50 dark:disabled:border-transparent [&[readonly]]:bg-slate-100 [&[readonly]]:cursor-not-allowed [&[readonly]]:dark:bg-darkmode-800/50 [&[readonly]]:dark:border-transparent transition duration-200 ease-in-out w-full text-sm border-slate-200 shadow-sm rounded-md placeholder:text-slate-400/90 focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus:border-primary focus:border-opacity-40 dark:bg-darkmode-800 dark:border-transparent dark:focus:ring-slate-700 dark:focus:ring-opacity-50 dark:placeholder:text-slate-500/80">
                                                        </div>
                                                        <div>
                                                            <label for="edit_course"
                                                                class="form-label font-medium">Course</label>
                                                            <input type="text" id="edit_course" name="course"
                                                                class="disabled:bg-slate-100 disabled:cursor-not-allowed dark:disabled:bg-darkmode-800/50 dark:disabled:border-transparent [&[readonly]]:bg-slate-100 [&[readonly]]:cursor-not-allowed [&[readonly]]:dark:bg-darkmode-800/50 [&[readonly]]:dark:border-transparent transition duration-200 ease-in-out w-full text-sm border-slate-200 shadow-sm rounded-md placeholder:text-slate-400/90 focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus:border-primary focus:border-opacity-40 dark:bg-darkmode-800 dark:border-transparent dark:focus:ring-slate-700 dark:focus:ring-opacity-50 dark:placeholder:text-slate-500/80"
                                                                required>
                                                        </div>
                                                        <div>
                                                            <label for="edit_contact_number"
                                                                class="form-label font-medium">Contact Number</label>
                                                            <input type="text" id="edit_contact_number"
                                                                name="contact_number"
                                                                class="disabled:bg-slate-100 disabled:cursor-not-allowed dark:disabled:bg-darkmode-800/50 dark:disabled:border-transparent [&[readonly]]:bg-slate-100 [&[readonly]]:cursor-not-allowed [&[readonly]]:dark:bg-darkmode-800/50 [&[readonly]]:dark:border-transparent transition duration-200 ease-in-out w-full text-sm border-slate-200 shadow-sm rounded-md placeholder:text-slate-400/90 focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus:border-primary focus:border-opacity-40 dark:bg-darkmode-800 dark:border-transparent dark:focus:ring-slate-700 dark:focus:ring-opacity-50 dark:placeholder:text-slate-500/80"
                                                                required>
                                                        </div>
                                                        <div>
                                                            <label for="edit_email"
                                                                class="form-label font-medium">Email</label>
                                                            <input type="email" id="edit_email" name="email"
                                                                class="disabled:bg-slate-100 disabled:cursor-not-allowed dark:disabled:bg-darkmode-800/50 dark:disabled:border-transparent [&[readonly]]:bg-slate-100 [&[readonly]]:cursor-not-allowed [&[readonly]]:dark:bg-darkmode-800/50 [&[readonly]]:dark:border-transparent transition duration-200 ease-in-out w-full text-sm border-slate-200 shadow-sm rounded-md placeholder:text-slate-400/90 focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus:border-primary focus:border-opacity-40 dark:bg-darkmode-800 dark:border-transparent dark:focus:ring-slate-700 dark:focus:ring-opacity-50 dark:placeholder:text-slate-500/80"
                                                                required>
                                                        </div>
                                                        <div>
                                                            <label for="edit_age"
                                                                class="form-label font-medium">Age</label>
                                                            <input type="number" id="edit_age" name="age"
                                                                class="disabled:bg-slate-100 disabled:cursor-not-allowed dark:disabled:bg-darkmode-800/50 dark:disabled:border-transparent [&[readonly]]:bg-slate-100 [&[readonly]]:cursor-not-allowed [&[readonly]]:dark:bg-darkmode-800/50 [&[readonly]]:dark:border-transparent transition duration-200 ease-in-out w-full text-sm border-slate-200 shadow-sm rounded-md placeholder:text-slate-400/90 focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus:border-primary focus:border-opacity-40 dark:bg-darkmode-800 dark:border-transparent dark:focus:ring-slate-700 dark:focus:ring-opacity-50 dark:placeholder:text-slate-500/80"
                                                                required>
                                                        </div>
                                                        <div>
                                                            <label for="edit_status"
                                                                class="form-label font-medium">Status</label>
                                                            <select id="edit_status" name="status"
                                                                class="disabled:bg-slate-100 disabled:cursor-not-allowed dark:disabled:bg-darkmode-800/50 dark:disabled:border-transparent [&[readonly]]:bg-slate-100 [&[readonly]]:cursor-not-allowed [&[readonly]]:dark:bg-darkmode-800/50 [&[readonly]]:dark:border-transparent transition duration-200 ease-in-out w-full text-sm border-slate-200 shadow-sm rounded-md placeholder:text-slate-400/90 focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus:border-primary focus:border-opacity-40 dark:bg-darkmode-800 dark:border-transparent dark:focus:ring-slate-700 dark:focus:ring-opacity-50 dark:placeholder:text-slate-500/80"
                                                                required>
                                                                <option value="Active">Active</option>
                                                                <option value="Inactive">Inactive</option>
                                                            </select>
                                                        </div>
                                                        <div>
                                                            <label for="edit_profile_image"
                                                                class="form-label font-medium">Profile Image</label>
                                                            <div
                                                                class="border-2 border-dashed rounded-md dark:border-darkmode-400">
                                                                <div class="flex flex-wrap px-4 w-full">
                                                                    <div class="w-full px-2 mt-3 mb-3">
                                                                        <input type="file" id="edit_profile_image"
                                                                            name="profile_image" class="w-full"
                                                                            accept="image/*">
                                                                        <div class="text-xs text-slate-500 mt-2"
                                                                            id="edit_profile_image_name">No file chosen
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Modal Footer -->
                                        <div
                                            class="mt-7 flex items-center justify-end border-t border-slate-200/60 dark:border-darkmode-400 px-7 py-5">
                                            <button type="button" data-tw-dismiss="modal"
                                                class="transition duration-200 border shadow-sm inline-flex items-center justify-center py-2 px-3 rounded-md font-medium cursor-pointer focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus-visible:outline-none dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:hover:not(:disabled)]:bg-opacity-90 [&:hover:not(:disabled)]:border-opacity-90 [&:not(button)]:text-center disabled:opacity-70 disabled:cursor-not-allowed border-secondary text-slate-500 dark:border-darkmode-100/40 dark:text-slate-300 [&:hover:not(:disabled)]:bg-secondary/20 [&:hover:not(:disabled)]:dark:bg-darkmode-100/10 mr-3">
                                                <i data-lucide="x" class="stroke-[1] w-4 h-4 mr-2"></i>
                                                Cancel
                                            </button>
                                            <button type="submit"
                                                class="transition duration-200 border shadow-sm inline-flex items-center justify-center py-2 px-3 rounded-md font-medium cursor-pointer focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus-visible:outline-none dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:hover:not(:disabled)]:bg-opacity-90 [&:hover:not(:disabled)]:border-opacity-90 [&:not(button)]:text-center disabled:opacity-70 disabled:cursor-not-allowed bg-primary border-primary text-white dark:border-primary">
                                                <i data-lucide="save" class="stroke-[1] w-4 h-4 mr-2"></i>
                                                Save Changes
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <!-- END: Edit Enrollment Modal -->

                            <!-- BEGIN: View Enrollment Modal -->
                            <div id="view-enrollment-modal"
                                class="modal group bg-gradient-to-b from-theme-1/50 via-theme-2/50 to-black/50 transition-[visibility,opacity] w-screen h-screen fixed left-0 top-0 [&:not(.show)]:duration-[0s,0.2s] [&:not(.show)]:delay-[0.2s,0s] [&:not(.show)]:invisible [&:not(.show)]:opacity-0 [&.show]:visible [&.show]:opacity-100 [&.show]:duration-[0s,0.4s] z-[9999]">
                                <div
                                    class="w-[90%] mx-auto bg-white relative rounded-md shadow-md transition-[margin-top,transform] duration-[0.4s,0.3s] -mt-16 group-[.show]:mt-16 group-[.modal-static]:scale-[1.05] dark:bg-darkmode-600 sm:w-[800px] z-[9999]">
                                    <div class="flex flex-col p-5">
                                        <div
                                            class="flex flex-col gap-y-7 rounded-lg border border-primary/5 bg-primary/[0.03] px-8 py-12 sm:-mx-10 sm:-mt-10 sm:px-10 sm:py-16 md:flex-row">
                                            <div class="flex flex-col justify-center">
                                                <div
                                                    class="flex h-[50px] w-[50px] items-center justify-center rounded-[0.6rem] border border-primary/50">
                                                    <div
                                                        class="flex h-[45px] w-[45px] items-center justify-center rounded-lg bg-gradient-to-r from-theme-1/90 to-theme-2/90">
                                                        <img id="view_profile_image" src="dist/images/profile-1.jpg"
                                                            alt="Student Photo"
                                                            class="w-full h-full object-cover rounded-lg">
                                                    </div>
                                                </div>
                                                <div class="mt-3.5 text-lg font-medium text-slate-600/90"
                                                    id="view_full_name">
                                                    Student Name
                                                </div>
                                            </div>
                                            <div class="md:ml-auto md:text-right">
                                                <div class="-mt-1 text-lg font-medium text-primary">
                                                    STUDENT DETAILS
                                                </div>
                                                <div class="mt-1" id="view_student_id">
                                                    ID: STU/2024/001
                                                </div>
                                                <div class="mt-7 flex flex-col gap-1">
                                                    <div id="view_course"></div>
                                                    <div id="view_military_science"></div>
                                                    <div id="view_status" class="text-success"></div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mt-6 flex flex-col px-8 pt-4 sm:flex-row sm:px-0">
                                            <div>
                                                <div class="text-slate-500">Personal Information:</div>
                                                <div>
                                                    <span class="font-medium">Academic Year:</span>
                                                    <span id="view_academic_year">N/A</span>
                                                </div>
                                                <div class="mt-1.5 flex flex-col gap-1">
                                                    <div class="flex items-center">
                                                        <span class="font-medium mr-2">Sex:</span>
                                                        <span id="view_sex"></span>
                                                    </div>
                                                    <div class="flex items-center">
                                                        <span class="font-medium mr-2">Age:</span>
                                                        <span id="view_age"></span>
                                                    </div>
                                                    <div class="flex items-center">
                                                        <span class="font-medium mr-2">Date of Birth:</span>
                                                        <span id="view_date_of_birth"></span>
                                                    </div>
                                                    <div class="flex items-center">
                                                        <span class="font-medium mr-2">Address:</span>
                                                        <span id="view_address"></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mt-7 flex flex-col gap-4 sm:ml-auto sm:mt-0 sm:text-right">
                                                <div>
                                                    <div class="text-slate-500">Contact Information:</div>
                                                    <div class="mt-1.5 flex flex-col gap-1">
                                                        <div class="flex items-center justify-end">
                                                            <span class="font-medium mr-2">Email:</span>
                                                            <span id="view_email"></span>
                                                        </div>
                                                        <div class="flex items-center justify-end">
                                                            <span class="font-medium mr-2">Contact Number:</span>
                                                            <span id="view_contact_number"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mt-10 -mx-8 border-t border-dashed border-slate-200/80 px-10 pt-6">
                                            <div class="text-base font-medium">
                                                Additional Information
                                            </div>
                                            <div class="mt-1 text-slate-500">
                                                This student's record was last updated on <span
                                                    id="view_updated_at"></span>
                                            </div>
                                            <div class="mt-5 flex justify-end">
                                                <button type="button" data-tw-dismiss="modal"
                                                    class="transition duration-200 border shadow-sm inline-flex items-center justify-center py-2 px-3 rounded-md font-medium cursor-pointer focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus-visible:outline-none dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:hover:not(:disabled)]:bg-opacity-90 [&:hover:not(:disabled)]:border-opacity-90 [&:not(button)]:text-center disabled:opacity-70 disabled:cursor-not-allowed border-secondary text-slate-500 dark:border-darkmode-100/40 dark:text-slate-300 [&:hover:not(:disabled)]:bg-secondary/20 [&:hover:not(:disabled)]:dark:bg-darkmode-100/10">
                                                    <i data-lucide="x" class="stroke-[1] w-4 h-4 mr-2"></i>
                                                    Close
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- END: View Enrollment Modal -->

                            <!-- BEGIN: Delete Confirmation Modal -->
                            <div id="delete-confirmation-modal"
                                class="modal group bg-gradient-to-b from-theme-1/50 via-theme-2/50 to-black/50 transition-[visibility,opacity] w-screen h-screen fixed left-0 top-0 [&:not(.show)]:duration-[0s,0.2s] [&:not(.show)]:delay-[0.2s,0s] [&:not(.show)]:invisible [&:not(.show)]:opacity-0 [&.show]:visible [&.show]:opacity-100 [&.show]:duration-[0s,0.4s] z-[9999]">
                                <div
                                    class="w-[90%] mx-auto bg-white relative rounded-md shadow-md transition-[margin-top,transform] duration-[0.4s,0.3s] -mt-16 group-[.show]:mt-16 group-[.modal-static]:scale-[1.05] dark:bg-darkmode-600 sm:w-[460px] z-[9999]">
                                    <div
                                        class="flex items-center px-5 py-3 border-b border-slate-200/60 dark:border-darkmode-400">
                                        <h2 class="mr-auto text-base font-medium">
                                            Delete Student Record
                                        </h2>
                                    </div>
                                    <div class="p-5">
                                        <div class="text-slate-500 mt-2">
                                            Are you sure you want to delete this student record? This action cannot be
                                            undone.
                                        </div>
                                        <div class="mt-6 text-slate-500">
                                            <div class="flex items-center">
                                                <div class="image-fit zoom-in h-10 w-10">
                                                    <img id="delete_student_image" class="rounded-full"
                                                        src="dist/images/profile-1.jpg">
                                                </div>
                                                <div class="ml-3">
                                                    <div class="font-medium text-slate-600" id="delete_student_name">
                                                    </div>
                                                    <div class="text-xs text-slate-500 mt-0.5"
                                                        id="delete_student_details"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mt-6 text-center">
                                            <button type="button" data-tw-dismiss="modal"
                                                class="transition duration-200 border shadow-sm inline-flex items-center justify-center py-2 px-3 rounded-md font-medium cursor-pointer focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus-visible:outline-none dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:hover:not(:disabled)]:bg-opacity-90 [&:hover:not(:disabled)]:border-opacity-90 [&:not(button)]:text-center disabled:opacity-70 disabled:cursor-not-allowed border-secondary text-slate-500 dark:border-darkmode-100/40 dark:text-slate-300 [&:hover:not(:disabled)]:bg-secondary/20 [&:hover:not(:disabled)]:dark:bg-darkmode-100/10 mr-1">
                                                Cancel
                                            </button>
                                            <button type="button" id="confirm-delete-btn"
                                                class="transition duration-200 border shadow-sm inline-flex items-center justify-center py-2 px-3 rounded-md font-medium cursor-pointer focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus-visible:outline-none dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:hover:not(:disabled)]:bg-opacity-90 [&:hover:not(:disabled)]:border-opacity-90 [&:not(button)]:text-center disabled:opacity-70 disabled:cursor-not-allowed bg-danger border-danger text-white dark:border-danger">
                                                Delete
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- END: Delete Confirmation Modal -->

                            <div class="mt-3.5">
                                <div class="box box--stacked flex flex-col">
                                    <div class="flex flex-col gap-y-2 p-5 sm:flex-row sm:items-center">
                                        <div>
                                            <div class="relative">
                                                <form id="searchForm" method="GET" class="search-form">
                                                    <div class="relative">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                            stroke-width="2" stroke-linecap="round"
                                                            stroke-linejoin="round" data-lucide="search"
                                                            class="lucide lucide-search absolute inset-y-0 left-0 z-10 my-auto ml-3 h-4 w-4 stroke-[1.3] text-slate-500">
                                                            <circle cx="11" cy="11" r="8"></circle>
                                                            <path d="m21 21-4.3-4.3"></path>
                                                        </svg>
                                                        <input type="text" name="search" id="searchInput"
                                                            placeholder="Search students..."
                                                            value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>"
                                                            class="disabled:bg-slate-100 disabled:cursor-not-allowed dark:disabled:bg-darkmode-800/50 dark:disabled:border-transparent [&[readonly]]:bg-slate-100 [&[readonly]]:cursor-not-allowed [&[readonly]]:dark:bg-darkmode-800/50 [&[readonly]]:dark:border-transparent transition duration-200 ease-in-out w-full text-sm border-slate-200 shadow-sm rounded-md placeholder:text-slate-400/90 focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus:border-primary focus:border-opacity-40 dark:bg-darkmode-800 dark:border-transparent dark:focus:ring-slate-700 dark:focus:ring-opacity-50 dark:placeholder:text-slate-500/80 group-[.form-inline]:flex-1 group-[.input-group]:rounded-none group-[.input-group]:[&:not(:first-child)]:border-l-transparent group-[.input-group]:first:rounded-l group-[.input-group]:last:rounded-r group-[.input-group]:z-10 rounded-[0.5rem] pl-9 sm:w-64">
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="overflow-hidden">
                                        <?php
                                        // Pagination settings
                                        $records_per_page = isset($_GET['per_page']) ? (int) $_GET['per_page'] : 10;
                                        $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
                                        $offset = ($page - 1) * $records_per_page;

                                        // Search condition
                                        $search = isset($_GET['search']) ? $_GET['search'] : '';
                                        $search_condition = '';
                                        $params = [];
                                        $param_types = '';

                                        if (!empty($search)) {
                                            $search_condition = " WHERE fname LIKE ? OR lname LIKE ? OR email LIKE ? OR course LIKE ?";
                                            $search_param = "%$search%";
                                            $params = [$search_param, $search_param, $search_param, $search_param];
                                            $param_types = "ssss";
                                        }

                                        // Get total records for pagination
                                        $count_sql = "SELECT COUNT(*) as total FROM tbl_enrollment" . $search_condition;
                                        if (!empty($params)) {
                                            $stmt = $conn->prepare($count_sql);
                                            $stmt->bind_param($param_types, ...$params);
                                            $stmt->execute();
                                            $total_records = $stmt->get_result()->fetch_assoc()['total'];
                                        } else {
                                            $total_records = $conn->query($count_sql)->fetch_assoc()['total'];
                                        }

                                        $total_pages = ceil($total_records / $records_per_page);

                                        // Fetch records with pagination
                                        $sql = "SELECT * FROM tbl_enrollment" . $search_condition . " ORDER BY created_at DESC LIMIT ? OFFSET ?";
                                        if (!empty($params)) {
                                            $stmt = $conn->prepare($sql);
                                            $stmt->bind_param($param_types . "ii", ...[...$params, $records_per_page, $offset]);
                                        } else {
                                            $stmt = $conn->prepare($sql);
                                            $stmt->bind_param("ii", $records_per_page, $offset);
                                        }
                                        $stmt->execute();
                                        $result = $stmt->get_result();
                                        ?>

                                        <div class="-mx-5 grid grid-cols-12 border-y border-dashed px-5">
                                            <?php if ($result && $result->num_rows > 0):
                                                while ($row = $result->fetch_assoc()): ?>
                                                    <div
                                                        class="col-span-12 flex flex-col border-b border-r border-dashed border-slate-300/80 px-5 py-5 sm:col-span-6 xl:col-span-3 [&:nth-child(4n)]:border-r-0 [&:nth-last-child(-n+4)]:border-b-0">
                                                        <div
                                                            class="image-fit h-52 overflow-hidden rounded-lg before:absolute before:left-0 before:top-0 before:z-10 before:block before:h-full before:w-full before:bg-gradient-to-t before:from-slate-900/90 before:to-black/20">
                                                            <?php if ($row['profile_image']): ?>
                                                                <img class="rounded-md"
                                                                    src="../uploads/profile-images/<?php echo $row['profile_image']; ?>"
                                                                    alt="Student Photo">
                                                            <?php else: ?>
                                                                <img class="rounded-md" src="dist/images/profile-1.jpg"
                                                                    alt="Default Photo">
                                                            <?php endif; ?>
                                                            <span
                                                                class="absolute top-0 z-10 m-5 rounded-lg border border-white/20 bg-<?php echo $row['status'] == 'Active' ? 'success' : 'pending'; ?>/80 px-2.5 py-1 text-xs font-medium text-white">
                                                                <?php echo $row['status']; ?>
                                                            </span>
                                                            <div class="absolute bottom-0 z-10 w-full px-5 pb-6 text-white">
                                                                <a class="block truncate text-lg font-medium" href="">
                                                                    <?php echo $row['fname'] . ' ' . $row['mname'] . ' ' . $row['lname'] . ' ' . $row['suffix']; ?>
                                                                </a>
                                                                <span class="mt-3 text-xs text-white/80">
                                                                    <?php echo $row['course']; ?> |
                                                                    <?php echo $row['military_science']; ?>
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <div class="pt-5">
                                                            <div
                                                                class="mb-5 mt-auto flex flex-col gap-3.5 border-b border-dashed border-slate-300/70 pb-5">
                                                                <div class="flex items-center">
                                                                    <div class="text-slate-500">Email:</div>
                                                                    <div class="ml-auto">
                                                                        <div class="flex items-center">
                                                                            <?php echo $row['email']; ?>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="flex items-center">
                                                                    <div class="text-slate-500">Contact:</div>
                                                                    <div class="ml-auto">
                                                                        <div class="flex items-center">
                                                                            <?php echo $row['contact_number']; ?>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="flex items-center">
                                                                    <div class="text-slate-500">Age:</div>
                                                                    <div class="ml-auto">
                                                                        <div class="flex items-center">
                                                                            <?php echo $row['age']; ?>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="flex items-center">
                                                                <a class="mr-auto flex items-center text-primary" href="#"
                                                                    onclick="openViewModal(<?php echo $row['id']; ?>); return false;">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                                        stroke="currentColor" stroke-width="2"
                                                                        stroke-linecap="round" stroke-linejoin="round"
                                                                        data-lucide="eye"
                                                                        class="lucide lucide-eye mr-1.5 h-4 w-4 stroke-[1.3]">
                                                                        <path
                                                                            d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" />
                                                                        <circle cx="12" cy="12" r="3" />
                                                                    </svg>
                                                                    View
                                                                </a>
                                                                <a class="mr-3 flex items-center" href="#"
                                                                    onclick="openEditModal(<?php echo $row['id']; ?>)">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                                        stroke="currentColor" stroke-width="2"
                                                                        stroke-linecap="round" stroke-linejoin="round"
                                                                        data-lucide="check-square"
                                                                        class="lucide lucide-check-square mr-1.5 h-4 w-4 stroke-[1.3]">
                                                                        <polyline points="9 11 12 14 22 4"></polyline>
                                                                        <path
                                                                            d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11">
                                                                        </path>
                                                                    </svg>
                                                                    Edit
                                                                </a>
                                                                <a class="flex items-center text-danger delete-student" href="#"
                                                                    data-student-id="<?php echo $row['id']; ?>">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                                        stroke="currentColor" stroke-width="2"
                                                                        stroke-linecap="round" stroke-linejoin="round"
                                                                        data-lucide="trash2"
                                                                        class="lucide lucide-trash2 mr-1.5 h-4 w-4 stroke-[1.3]">
                                                                        <path d="M3 6h18"></path>
                                                                        <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"></path>
                                                                        <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"></path>
                                                                        <line x1="10" x2="10" y1="11" y2="17"></line>
                                                                        <line x1="14" x2="14" y1="11" y2="17"></line>
                                                                    </svg>
                                                                    Delete
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <?php
                                                endwhile;
                                            else: ?>
                                                <div class="col-span-12 p-5 text-center text-slate-500">
                                                    No students found.
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div
                                        class="flex-reverse flex flex-col-reverse flex-wrap items-center gap-y-2 p-5 sm:flex-row">
                                        <nav class="mr-auto w-full flex-1 sm:w-auto">
                                            <ul class="flex w-full mr-0 sm:mr-auto sm:w-auto">
                                                <?php if ($total_pages > 1): ?>
                                                    <!-- First page -->
                                                    <li class="flex-1 sm:flex-initial">
                                                        <a href="?page=1<?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>&per_page=<?php echo $records_per_page; ?>"
                                                            class="transition duration-200 border items-center justify-center py-2 rounded-md cursor-pointer focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus-visible:outline-none dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:hover:not(:disabled)]:bg-opacity-90 [&:hover:not(:disabled)]:border-opacity-90 [&:not(button)]:text-center disabled:opacity-70 disabled:cursor-not-allowed min-w-0 sm:min-w-[40px] shadow-none font-normal flex border-transparent text-slate-800 sm:mr-2 dark:text-slate-300 px-1 sm:px-3">
                                                            <i data-lucide="chevrons-left" class="stroke-[1] h-4 w-4"></i>
                                                        </a>
                                                    </li>

                                                    <!-- Previous page -->
                                                    <?php if ($page > 1): ?>
                                                        <li class="flex-1 sm:flex-initial">
                                                            <a href="?page=<?php echo $page - 1; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>&per_page=<?php echo $records_per_page; ?>"
                                                                class="transition duration-200 border items-center justify-center py-2 rounded-md cursor-pointer focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus-visible:outline-none dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:hover:not(:disabled)]:bg-opacity-90 [&:hover:not(:disabled)]:border-opacity-90 [&:not(button)]:text-center disabled:opacity-70 disabled:cursor-not-allowed min-w-0 sm:min-w-[40px] shadow-none font-normal flex border-transparent text-slate-800 sm:mr-2 dark:text-slate-300 px-1 sm:px-3">
                                                                <i data-lucide="chevron-left" class="stroke-[1] h-4 w-4"></i>
                                                            </a>
                                                        </li>
                                                    <?php endif; ?>

                                                    <!-- Page numbers -->
                                                    <?php
                                                    $start_page = max(1, min($page - 2, $total_pages - 4));
                                                    $end_page = min($total_pages, max(5, $page + 2));

                                                    for ($i = $start_page; $i <= $end_page; $i++):
                                                        ?>
                                                        <li class="flex-1 sm:flex-initial">
                                                            <a href="?page=<?php echo $i; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>&per_page=<?php echo $records_per_page; ?>"
                                                                class="transition duration-200 border items-center justify-center py-2 rounded-md cursor-pointer focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus-visible:outline-none dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:hover:not(:disabled)]:bg-opacity-90 [&:hover:not(:disabled)]:border-opacity-90 [&:not(button)]:text-center disabled:opacity-70 disabled:cursor-not-allowed min-w-0 sm:min-w-[40px] shadow-none font-normal flex border-transparent text-slate-800 sm:mr-2 dark:text-slate-300 px-1 sm:px-3 <?php echo ($i == $page) ? '!box dark:bg-darkmode-400' : ''; ?>">
                                                                <?php echo $i; ?>
                                                            </a>
                                                        </li>
                                                    <?php endfor; ?>

                                                    <!-- Next page -->
                                                    <?php if ($page < $total_pages): ?>
                                                        <li class="flex-1 sm:flex-initial">
                                                            <a href="?page=<?php echo $page + 1; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>&per_page=<?php echo $records_per_page; ?>"
                                                                class="transition duration-200 border items-center justify-center py-2 rounded-md cursor-pointer focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus-visible:outline-none dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:hover:not(:disabled)]:bg-opacity-90 [&:hover:not(:disabled)]:border-opacity-90 [&:not(button)]:text-center disabled:opacity-70 disabled:cursor-not-allowed min-w-0 sm:min-w-[40px] shadow-none font-normal flex border-transparent text-slate-800 sm:mr-2 dark:text-slate-300 px-1 sm:px-3">
                                                                <i data-lucide="chevron-right" class="stroke-[1] h-4 w-4"></i>
                                                            </a>
                                                        </li>
                                                    <?php endif; ?>

                                                    <!-- Last page -->
                                                    <li class="flex-1 sm:flex-initial">
                                                        <a href="?page=<?php echo $total_pages; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>&per_page=<?php echo $records_per_page; ?>"
                                                            class="transition duration-200 border items-center justify-center py-2 rounded-md cursor-pointer focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus-visible:outline-none dark:focus:ring-slate-700 dark:focus:ring-opacity-50 [&:hover:not(:disabled)]:bg-opacity-90 [&:hover:not(:disabled)]:border-opacity-90 [&:not(button)]:text-center disabled:opacity-70 disabled:cursor-not-allowed min-w-0 sm:min-w-[40px] shadow-none font-normal flex border-transparent text-slate-800 sm:mr-2 dark:text-slate-300 px-1 sm:px-3">
                                                            <i data-lucide="chevrons-right" class="stroke-[1] h-4 w-4"></i>
                                                        </a>
                                                    </li>
                                                <?php endif; ?>
                                            </ul>
                                        </nav>
                                        <select name="per_page"
                                            onchange="window.location.href='?page=1<?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>&per_page=' + this.value"
                                            class="disabled:bg-slate-100 disabled:cursor-not-allowed disabled:dark:bg-darkmode-800/50 [&[readonly]]:bg-slate-100 [&[readonly]]:cursor-not-allowed [&[readonly]]:dark:bg-darkmode-800/50 transition duration-200 ease-in-out w-full text-sm border-slate-200 shadow-sm rounded-md py-2 px-3 pr-8 focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus:border-primary focus:border-opacity-40 dark:bg-darkmode-800 dark:border-transparent dark:focus:ring-slate-700 dark:focus:ring-opacity-50 group-[.form-inline]:flex-1 rounded-[0.5rem] sm:w-20">
                                            <option value="10" <?php echo $records_per_page == 10 ? 'selected' : ''; ?>>10
                                            </option>
                                            <option value="25" <?php echo $records_per_page == 25 ? 'selected' : ''; ?>>25
                                            </option>
                                            <option value="35" <?php echo $records_per_page == 35 ? 'selected' : ''; ?>>35
                                            </option>
                                            <option value="50" <?php echo $records_per_page == 50 ? 'selected' : ''; ?>>50
                                            </option>
                                        </select>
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
    <script src="../dist/js/components/quick-search.js"></script> <!-- END: Vendor JS Assets-->
    <!-- BEGIN: Pages, layouts, components JS Assets-->
    <!-- END: Pages, layouts, components JS Assets-->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // File input change handler
            const profileImage = document.getElementById('profile_image');
            if (profileImage) {
                profileImage.addEventListener('change', function () {
                    const nameDisplay = document.getElementById('profile_image_name');
                    if (nameDisplay) {
                        nameDisplay.textContent = this.files[0] ? this.files[0].name : 'No file chosen';
                    }
                });
            }

            // Date of birth change handler to calculate age
            const dateOfBirth = document.getElementById('date_of_birth');
            const age = document.getElementById('age');
            if (dateOfBirth && age) {
                dateOfBirth.addEventListener('change', function () {
                    const birthDate = new Date(this.value);
                    const today = new Date();
                    let calculatedAge = today.getFullYear() - birthDate.getFullYear();
                    const monthDiff = today.getMonth() - birthDate.getMonth();
                    if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
                        calculatedAge--;
                    }
                    age.value = calculatedAge;
                });
            }
        });

        // Function to open edit modal and populate data
        function openEditModal(studentId) {
            // Fetch student data using AJAX
            fetch(`get-student.php?id=${studentId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.error) {
                        alert(data.error);
                        return;
                    }

                    // Populate form fields
                    document.getElementById('edit_student_id').value = data.id;
                    document.getElementById('edit_academic_year').value = data.academic_year || '';
                    document.getElementById('edit_fname').value = data.fname;
                    document.getElementById('edit_mname').value = data.mname || '';
                    document.getElementById('edit_lname').value = data.lname;
                    document.getElementById('edit_suffix').value = data.suffix || '';
                    document.getElementById('edit_sex').value = data.sex;
                    document.getElementById('edit_date_of_birth').value = data.date_of_birth;
                    document.getElementById('edit_military_science').value = data.military_science || '';
                    document.getElementById('edit_course').value = data.course;
                    document.getElementById('edit_contact_number').value = data.contact_number;
                    document.getElementById('edit_email').value = data.email;
                    document.getElementById('edit_age').value = data.age;
                    document.getElementById('edit_status').value = data.status;
                    document.getElementById('edit_address').value = data.address;

                    // Show the modal using the modal library's method
                    const modal = tailwind.Modal.getInstance(document.getElementById('edit-enrollment-modal'));
                    modal.show();
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error fetching student data. Please try again.');
                });
        }

        // Handle edit form submission
        document.getElementById('edit-enrollment-form').addEventListener('submit', function (e) {
            e.preventDefault();

            const formData = new FormData(this);
            formData.append('action', 'update');

            fetch('process-enrollment.php', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Close modal and refresh page
                        const modal = tailwind.Modal.getInstance(document.getElementById('edit-enrollment-modal'));
                        modal.hide();
                        location.reload();
                    } else {
                        alert('Error updating student: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error updating student. Please try again.');
                });
        });

        // Update file input display for edit form
        document.getElementById('edit_profile_image').addEventListener('change', function () {
            const nameDisplay = document.getElementById('edit_profile_image_name');
            nameDisplay.textContent = this.files[0] ? this.files[0].name : 'No file chosen';
        });

        // Calculate age when date of birth changes in edit form
        document.getElementById('edit_date_of_birth').addEventListener('change', function () {
            const birthDate = new Date(this.value);
            const today = new Date();
            let calculatedAge = today.getFullYear() - birthDate.getFullYear();
            const monthDiff = today.getMonth() - birthDate.getMonth();
            if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
                calculatedAge--;
            }
            document.getElementById('edit_age').value = calculatedAge;
        });

        // Update the view link in the student list to call openViewModal
        function openViewModal(studentId) {
            fetch(`get-student.php?id=${studentId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.error) {
                        alert(data.error);
                        return;
                    }

                    // Update profile image
                    const profileImage = document.getElementById('view_profile_image');
                    if (data.profile_image) {
                        profileImage.src = '../uploads/profile-images/' + data.profile_image;
                    } else {
                        profileImage.src = 'dist/images/profile-1.jpg';
                    }

                    // Format full name
                    const fullName = [
                        data.fname,
                        data.mname,
                        data.lname,
                        data.suffix
                    ].filter(Boolean).join(' ');

                    // Update student information
                    document.getElementById('view_academic_year').textContent = data.academic_year || 'N/A';
                    document.getElementById('view_full_name').textContent = fullName;
                    document.getElementById('view_student_id').textContent = `ID: CDT/${data.id.toString().padStart(4, '0')}`;
                    document.getElementById('view_course').textContent = data.course;
                    document.getElementById('view_military_science').textContent = data.military_science || 'N/A';
                    document.getElementById('view_status').textContent = data.status;
                    document.getElementById('view_status').className = data.status === 'Active' ? 'text-success' : 'text-pending';

                    // Personal Information
                    document.getElementById('view_sex').textContent = data.sex;
                    document.getElementById('view_age').textContent = data.age;
                    document.getElementById('view_date_of_birth').textContent = new Date(data.date_of_birth).toLocaleDateString();
                    document.getElementById('view_address').textContent = data.address;

                    // Contact Information
                    document.getElementById('view_email').textContent = data.email;
                    document.getElementById('view_contact_number').textContent = data.contact_number;

                    // Additional Information
                    const updatedAt = data.updated_at ? new Date(data.updated_at).toLocaleString() : 'N/A';
                    document.getElementById('view_updated_at').textContent = updatedAt;

                    // Show the modal
                    const modal = tailwind.Modal.getInstance(document.getElementById('view-enrollment-modal'));
                    modal.show();
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error fetching student data. Please try again.');
                });
        }

        // Function to handle delete confirmation
        function openDeleteModal(studentId) {
            // Fetch student data using AJAX
            fetch(`get-student.php?id=${studentId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.error) {
                        alert(data.error);
                        return;
                    }

                    // Update modal content with student details
                    const fullName = [data.fname, data.mname, data.lname, data.suffix].filter(Boolean).join(' ');
                    document.getElementById('delete_student_name').textContent = fullName;
                    document.getElementById('delete_student_details').textContent = `${data.course} | ${data.email}`;

                    // Update student image
                    const studentImage = document.getElementById('delete_student_image');
                    if (data.profile_image) {
                        studentImage.src = '../uploads/profile-images/' + data.profile_image;
                    } else {
                        studentImage.src = 'dist/images/profile-1.jpg';
                    }

                    // Set up delete confirmation button
                    const confirmDeleteBtn = document.getElementById('confirm-delete-btn');
                    confirmDeleteBtn.onclick = () => deleteStudent(studentId);

                    // Show the modal
                    const modal = tailwind.Modal.getInstance(document.getElementById('delete-confirmation-modal'));
                    modal.show();
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error fetching student data. Please try again.');
                });
        }

        // Function to handle the actual deletion
        function deleteStudent(studentId) {
            const formData = new FormData();
            formData.append('action', 'delete');
            formData.append('student_id', studentId);

            fetch('process-enrollment.php', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Close the modal
                        const modal = tailwind.Modal.getInstance(document.getElementById('delete-confirmation-modal'));
                        modal.hide();

                        // Show success message and refresh the page
                        alert('Student record deleted successfully');
                        location.reload();
                    } else {
                        alert('Error deleting student: ' + (data.message || 'Unknown error'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error deleting student. Please try again.');
                });
        }

        // Update the delete links in the student list
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.delete-student').forEach(link => {
                link.addEventListener('click', function (e) {
                    e.preventDefault();
                    const studentId = this.dataset.studentId;
                    openDeleteModal(studentId);
                });
            });
        });
    </script>
    <script>
        // ... existing JavaScript code ...

        // Update the search form handler
        document.addEventListener('DOMContentLoaded', function () {
            const searchForm = document.getElementById('searchForm');
            const searchInput = document.getElementById('searchInput');
            const perPageSelect = document.querySelector('select[name="per_page"]');

            // Handle form submission
            searchForm.addEventListener('submit', function (e) {
                e.preventDefault();
                performSearch();
            });

            // Handle input changes (optional - for real-time search)
            searchInput.addEventListener('input', function () {
                // Add a small delay to prevent too many requests
                clearTimeout(this.searchTimeout);
                this.searchTimeout = setTimeout(() => {
                    performSearch();
                }, 500);
            });

            // Function to perform the search
            function performSearch() {
                const searchValue = searchInput.value.trim();
                const perPage = perPageSelect ? perPageSelect.value : '10';
                window.location.href = `?page=1&search=${encodeURIComponent(searchValue)}&per_page=${perPage}`;
            }

            // Make sure the search input is focusable and not disabled
            searchInput.removeAttribute('disabled');
            searchInput.removeAttribute('readonly');
        });

        // Initialize Lucide icons
        document.addEventListener("DOMContentLoaded", function () {
            lucide.createIcons();
        });
    </script>
    <script>
        // ... existing JavaScript code ...

        // Add enrollment form submission handler
        document.addEventListener('DOMContentLoaded', function () {
            const enrollmentForm = document.getElementById('enrollment-form');

            enrollmentForm.addEventListener('submit', function (e) {
                e.preventDefault();

                const formData = new FormData(this);

                fetch('process-enrollment.php', {
                    method: 'POST',
                    body: formData
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Close the modal
                            const modal = tailwind.Modal.getInstance(document.getElementById('add-enrollment-modal'));
                            modal.hide();

                            // Show success message
                            alert(data.message);

                            // Reload the page to show updated list
                            window.location.reload();
                        } else {
                            alert('Error: ' + (data.message || 'Unknown error occurred'));
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error enrolling student. Please try again.');
                    });
            });
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // Handle ADD / UPDATE form submission
            document.getElementById("enrollment-form").addEventListener("submit", function (e) {
                e.preventDefault();

                let formData = new FormData(this);
                formData.append("action", "add");

                fetch("process-enrollment.php", {
                    method: "POST",
                    body: formData
                })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            alert(data.message);
                            location.reload(); // refresh list
                        } else {
                            alert(data.message);
                        }
                    })
                    .catch(err => alert("Error: " + err));
            });

            document.getElementById("edit-enrollment-form").addEventListener("submit", function (e) {
                e.preventDefault();

                let formData = new FormData(this);
                formData.append("action", "update");

                fetch("process-enrollment.php", {
                    method: "POST",
                    body: formData
                })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            alert(data.message);
                            location.reload();
                        } else {
                            alert(data.message);
                        }
                    })
                    .catch(err => alert("Error: " + err));
            });
        });

    </script>

</body>

</html>