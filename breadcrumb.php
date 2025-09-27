<?php

function generateBreadcrumb($current_page) {
    // Define menu structure based on sidemenu.php
    $menu_structure = [
        'dashboard.php' => [
            'title' => 'Home',
            'parent' => 'Dashboards'
        ],
        'add-training-modules.php' => [
            'title' => 'Training Modules',
            'parent' => 'Dashboards'
        ],
        'add-special-orders.php' => [
            'title' => 'Special Orders',
            'parent' => 'Dashboards'
        ],
        'add-enrollment.php' => [
            'title' => 'Enrollment',
            'parent' => 'Dashboards'
        ],
        'generate-special-orders-report.php' => [
            'title' => 'Special Orders',
            'parent' => 'Reports'
        ],
        'generate-student-report.php' => [
            'title' => 'Student',
            'parent' => 'Reports'
        ],
        'generate-training-modules-report.php' => [
            'title' => 'Training Modules',
            'parent' => 'Reports'
        ]
    ];

    // Check if the current page exists in our structure
    if (!isset($menu_structure[$current_page])) {
        return '<nav aria-label="breadcrumb" class="flex flex-1 hidden xl:block">
                    <ol class="flex items-center text-theme-1 dark:text-slate-300">
                        <li class="">
                            <a href="dashboard.php">App</a>
                        </li>
                    </ol>
                </nav>';
    }

    $page_info = $menu_structure[$current_page];
    
    // Build breadcrumb HTML
    $breadcrumb = '<nav aria-label="breadcrumb" class="flex flex-1 hidden xl:block">
                    <ol class="flex items-center text-theme-1 dark:text-slate-300">
                        <li class="">
                            <a href="dashboard.php">App</a>
                        </li>
                        <li class="relative ml-5 pl-0.5 before:content-[\'\'] before:w-[14px] before:h-[14px] before:bg-chevron-black before:transform before:rotate-[-90deg] before:bg-[length:100%] before:-ml-[1.125rem] before:absolute before:my-auto before:inset-y-0 dark:before:bg-chevron-white">
                            <a href="javascript:;">' . $page_info['parent'] . '</a>
                        </li>
                        <li class="relative ml-5 pl-0.5 before:content-[\'\'] before:w-[14px] before:h-[14px] before:bg-chevron-black before:transform before:rotate-[-90deg] before:bg-[length:100%] before:-ml-[1.125rem] before:absolute before:my-auto before:inset-y-0 dark:before:bg-chevron-white text-slate-600 cursor-text dark:text-slate-400">
                            <a href="javascript:;">' . $page_info['title'] . '</a>
                        </li>
                    </ol>
                </nav>';

    return $breadcrumb;
}

// Function to get the current page name
function getCurrentPage() {
    return basename($_SERVER['PHP_SELF']);
}
?> 