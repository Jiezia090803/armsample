<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Debug session data
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($conn)) {
    include_once '../sql/sql.php';
}

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_type'])) {
    header("Location: ../index.php");
    exit();
}

// Get user details for display
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $user_query = "SELECT fname, lname, profile_image, user_type FROM tbl_accounts WHERE id = ?";
    $user_stmt = mysqli_prepare($conn, $user_query);

    if ($user_stmt) {
        mysqli_stmt_bind_param($user_stmt, "i", $user_id);
        mysqli_stmt_execute($user_stmt);
        $user_result = mysqli_stmt_get_result($user_stmt);
        $user_data = mysqli_fetch_assoc($user_result);

        $full_name = $user_data['fname'] . ' ' . $user_data['lname'];
        $user_type = $user_data['user_type'];

        // Set default profile picture path
        $profile_picture = "../dist/images/users/user8-50x50.jpg";

        // Check if user has a profile image
        if (!empty($user_data['profile_image'])) {
            $profile_path = "../" . $user_data['profile_image'];
            if (file_exists($profile_path)) {
                $profile_picture = $profile_path;
            }
        }

        mysqli_stmt_close($user_stmt);
    } else {
        $profile_picture = "../dist/images/users/user8-50x50.jpg";
        $full_name = "User";
        $user_type = $_SESSION['user_type'];
    }
} else {
    header("Location: ../index.php");
    exit();
}

include 'functions/breadcrumb.php';
?>

<div
    class="fixed h-[65px] transition-[margin] duration-100 xl:ml-[275px] group-[.side-menu--collapsed]:xl:ml-[90px] mt-2 inset-x-0 top-0 before:content-[''] before:mx-5 before:absolute before:top-0 before:inset-x-0 before:-mt-[15px] before:h-[20px] before:backdrop-blur">
    <div class="top-bar absolute inset-x-0 h-full mx-5 group">
        <div
            class="box group-[.top-bar--active]:box container flex h-full w-full items-center border-transparent bg-transparent shadow-none transition-[padding,background-color,border-color] duration-300 ease-in-out group-[.top-bar--active]:px-5">
            <div class="flex items-center gap-1 xl:hidden">
                <a class="p-2 rounded-full open-mobile-menu hover:bg-slate-100" href="">
                    <i data-tw-merge="" data-lucide="align-justify" class="stroke-[1] h-[18px] w-[18px]"></i>
                </a>
                <a class="p-2 rounded-full hover:bg-slate-100" data-tw-toggle="modal" data-tw-target="#quick-search"
                    href="javascript:;">
                    <i data-tw-merge="" data-lucide="search" class="stroke-[1] h-[18px] w-[18px]"></i>
                </a>
            </div>
            <!-- BEGIN: Breadcrumb -->
            <?php echo generateBreadcrumb(getCurrentPage()); ?>
            <!-- END: Breadcrumb -->
            <!-- BEGIN: Search -->

            <div id="quick-search" aria-hidden="true" tabindex="-1"
                class="modal group bg-gradient-to-b from-theme-1/50 via-theme-2/50 to-black/50 transition-[visibility,opacity] w-screen h-screen fixed left-0 top-0 overflow-y-hidden z-[60] [&:not(.show)]:duration-[0s,0.2s] [&:not(.show)]:delay-[0.2s,0s] [&:not(.show)]:invisible [&:not(.show)]:opacity-0 [&.show]:visible [&.show]:opacity-100 [&.show]:duration-[0s,0.1s]">
                <div
                    class="relative mx-auto my-2 w-[95%] scale-95 transition-transform group-[.show]:scale-100 sm:mt-40 sm:w-[600px] lg:w-[700px]">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex w-12 items-center justify-center">
                            <i data-tw-merge="" data-lucide="search"
                                class="stroke-[1] w-5 h-5 -mr-1.5 text-slate-500"></i>
                        </div>
                        <input data-tw-merge="" type="text" placeholder="Quick search..."
                            class="disabled:bg-slate-100 disabled:cursor-not-allowed dark:disabled:bg-darkmode-800/50 dark:disabled:border-transparent [&[readonly]]:bg-slate-100 [&[readonly]]:cursor-not-allowed [&[readonly]]:dark:bg-darkmode-800/50 [&[readonly]]:dark:border-transparent transition duration-200 ease-in-out w-full border-slate-200 placeholder:text-slate-400/90 focus:ring-primary focus:ring-opacity-20 focus:border-primary focus:border-opacity-40 dark:bg-darkmode-800 dark:border-transparent dark:focus:ring-slate-700 dark:focus:ring-opacity-50 dark:placeholder:text-slate-500/80 [&[type='file']]:border file:mr-4 file:py-2 file:px-4 file:rounded-l-md file:border-0 file:border-r-[1px] file:border-slate-100/10 file:text-sm file:font-semibold file:bg-slate-100 file:text-slate-500/70 hover:file:bg-200 group-[.form-inline]:flex-1 group-[.input-group]:rounded-none group-[.input-group]:[&:not(:first-child)]:border-l-transparent group-[.input-group]:first:rounded-l group-[.input-group]:last:rounded-r group-[.input-group]:z-10 rounded-lg border-0 py-3.5 pl-12 pr-14 text-base shadow-lg focus:ring-0">
                        <div class="absolute inset-y-0 right-0 flex w-14 items-center">
                            <div
                                class="mr-auto rounded-[0.4rem] border bg-slate-100 px-2 py-1 text-xs text-slate-500/80">
                                ESC
                            </div>
                        </div>
                    </div>
                    <div
                        class="global-search global-search--show-result group relative z-10 mt-1 max-h-[468px] overflow-y-auto rounded-lg bg-white pb-1 shadow-lg sm:max-h-[615px]">
                        <div
                            class="flex flex-col items-center justify-center pb-28 pt-20 group-[.global-search--show-result]:hidden">
                            <i data-tw-merge="" data-lucide="search-x"
                                class="h-20 w-20 fill-theme-1/5 stroke-[0.5] text-theme-1/20"></i>
                            <div class="mt-5 text-xl font-medium">
                                No result found
                            </div>
                            <div class="mt-3 w-2/3 text-center leading-relaxed text-slate-500">
                                No results found for
                                <span class="global-search__keyword font-medium italic"></span>
                                . Please try a different search term or check your
                                spelling.
                            </div>
                        </div>
                        <div class="hidden group-[.global-search--show-result]:block">
                            <div class="px-5 py-4">
                                <div class="flex items-center">
                                    <div class="text-xs uppercase text-slate-500">
                                        Start your search here...
                                    </div>
                                </div>
                                <div class="mt-3.5 flex flex-wrap gap-2">
                                    <a class="flex items-center gap-x-1.5 rounded-full border border-slate-300/70 px-3 py-0.5 hover:bg-slate-50"
                                        href="">
                                        <i data-tw-merge="" data-lucide="users2" class="h-4 w-4 stroke-[1.3]"></i>
                                        Users
                                    </a>
                                    <a class="flex items-center gap-x-1.5 rounded-full border border-slate-300/70 px-3 py-0.5 hover:bg-slate-50"
                                        href="">
                                        <i data-tw-merge="" data-lucide="building2" class="h-4 w-4 stroke-[1.3]"></i>
                                        Departments
                                    </a>
                                    <a class="flex items-center gap-x-1.5 rounded-full border border-slate-300/70 px-3 py-0.5 hover:bg-slate-50"
                                        href="">
                                        <i data-tw-merge="" data-lucide="kanban-square"
                                            class="h-4 w-4 stroke-[1.3]"></i>
                                        Products
                                    </a>
                                    <a class="flex items-center gap-x-1.5 rounded-full border border-slate-300/70 px-3 py-0.5 hover:bg-slate-50"
                                        href="">
                                        <i data-tw-merge="" data-lucide="mail-check" class="h-4 w-4 stroke-[1.3]"></i>
                                        Mails
                                    </a>
                                    <div data-tw-merge="" data-tw-placement="bottom-end" class="dropdown relative"><a
                                            data-tw-toggle="dropdown" aria-expanded="false" href="javascript:;"
                                            class="cursor-pointer flex items-center gap-x-1.5 rounded-full border border-slate-300/70 px-3 py-0.5 hover:bg-slate-50">More
                                            <i data-tw-merge="" data-lucide="chevron-down"
                                                class="-ml-0.5 h-4 w-4 stroke-[1.3]"></i>
                                        </a>
                                        <div data-transition="" data-selector=".show"
                                            data-enter="transition-all ease-linear duration-150"
                                            data-enter-from="absolute !mt-5 invisible opacity-0 translate-y-1"
                                            data-enter-to="!mt-1 visible opacity-100 translate-y-0"
                                            data-leave="transition-all ease-linear duration-150"
                                            data-leave-from="!mt-1 visible opacity-100 translate-y-0"
                                            data-leave-to="absolute !mt-5 invisible opacity-0 translate-y-1"
                                            class="dropdown-menu absolute z-[9999] hidden">
                                            <div data-tw-merge=""
                                                class="dropdown-content rounded-md border-transparent bg-white p-2 shadow-[0px_3px_10px_#00000017] dark:border-transparent dark:bg-darkmode-600 w-40">
                                                <a
                                                    class="cursor-pointer flex items-center p-2 transition duration-300 ease-in-out rounded-md hover:bg-slate-200/60 dark:bg-darkmode-600 dark:hover:bg-darkmode-400 dropdown-item"><i
                                                        data-tw-merge="" data-lucide="map"
                                                        class="stroke-[1] mr-2 h-4 w-4"></i>
                                                    Locations</a>
                                                <a
                                                    class="cursor-pointer flex items-center p-2 transition duration-300 ease-in-out rounded-md hover:bg-slate-200/60 dark:bg-darkmode-600 dark:hover:bg-darkmode-400 dropdown-item"><i
                                                        data-tw-merge="" data-lucide="file-check"
                                                        class="stroke-[1] mr-2 h-4 w-4"></i>
                                                    Projects</a>
                                                <a
                                                    class="cursor-pointer flex items-center p-2 transition duration-300 ease-in-out rounded-md hover:bg-slate-200/60 dark:bg-darkmode-600 dark:hover:bg-darkmode-400 dropdown-item"><i
                                                        data-tw-merge="" data-lucide="printer"
                                                        class="stroke-[1] mr-2 h-4 w-4"></i>
                                                    Devices</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <!-- END: Search -->
            <!-- BEGIN: Notification & User Menu -->
            <div class="flex items-center flex-1">
                <div class="flex items-center gap-1 ml-auto">
                    <!-- <a class="rounded-full p-2 hover:bg-slate-200/50 group-[.top-bar--active]:hover:bg-slate-50" data-tw-toggle="modal" data-tw-target="#activities-panel" href="javascript:;">
                                        <i data-tw-merge="" data-lucide="layout-grid" class="stroke-[1] h-[18px] w-[18px]"></i>
                                    </a> -->
                    <a class="request-full-screen rounded-full p-2 hover:bg-slate-200/50 group-[.top-bar--active]:hover:bg-slate-50"
                        href="javascript:;">
                        <i data-tw-merge="" data-lucide="expand" class="stroke-[1] h-[18px] w-[18px]"></i>
                    </a>
                    <!-- <a class="rounded-full p-2 hover:bg-slate-200/50 group-[.top-bar--active]:hover:bg-slate-50" data-tw-toggle="modal" data-tw-target="#notifications-panel" href="javascript:;">
                                        <i data-tw-merge="" data-lucide="bell" class="stroke-[1] h-[18px] w-[18px]"></i>
                                    </a> -->
                </div>
                <div data-tw-merge="" data-tw-placement="bottom-end" class="dropdown relative ml-5">
                    <button data-tw-toggle="dropdown" aria-expanded="false"
                        class="cursor-pointer image-fit h-[36px] w-[36px] overflow-hidden rounded-full border-[3px] border-slate-200/70">
                        <img src="<?php echo htmlspecialchars($profile_picture); ?>" alt="User Profile"
                            onerror="this.src='../dist/images/users/user8-50x50.jpg'"
                            class="object-cover w-full h-full">
                    </button>
                    <div data-transition="" data-selector=".show" data-enter="transition-all ease-linear duration-150"
                        data-enter-from="absolute !mt-5 invisible opacity-0 translate-y-1"
                        data-enter-to="!mt-1 visible opacity-100 translate-y-0"
                        data-leave="transition-all ease-linear duration-150"
                        data-leave-from="!mt-1 visible opacity-100 translate-y-0"
                        data-leave-to="absolute !mt-5 invisible opacity-0 translate-y-1"
                        class="dropdown-menu absolute z-[9999] hidden">
                        <div data-tw-merge=""
                            class="dropdown-content rounded-md border-transparent bg-white p-2 shadow-[0px_3px_10px_#00000017] dark:border-transparent dark:bg-darkmode-600 w-56 mt-1">
                            <div class="p-2">
                                <div class="font-medium"><?php echo htmlspecialchars($full_name); ?></div>
                                <div class="text-xs text-slate-500 mt-0.5">
                                    <?php echo htmlspecialchars($user_type); ?>
                                </div>
                            </div>
                            <hr class="my-2 border-slate-200/60">
                            <a href="profile.php"
                                class="cursor-pointer flex items-center p-2 transition duration-300 ease-in-out rounded-md hover:bg-slate-200/60 dark:bg-darkmode-600 dark:hover:bg-darkmode-400 dropdown-item">
                                <i data-tw-merge="" data-lucide="users" class="stroke-[1] w-4 h-4 mr-2"></i>
                                Profile Info
                            </a>
                            <a href="../logout.php"
                                class="cursor-pointer flex items-center p-2 transition duration-300 ease-in-out rounded-md hover:bg-slate-200/60 dark:bg-darkmode-600 dark:hover:bg-darkmode-400 dropdown-item">
                                <i data-tw-merge="" data-lucide="power" class="stroke-[1] w-4 h-4 mr-2"></i>
                                Logout
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    // Make sure Lucide icons are initialized
    document.addEventListener("DOMContentLoaded", function () {
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    });
</script>