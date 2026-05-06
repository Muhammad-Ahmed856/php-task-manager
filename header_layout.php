<?php
// ============================================================
// header_layout.php — Top of Every Page
// Contains all CSS styles, HTML head, and the navbar
// Include this at the TOP of every page
// ============================================================
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $pageTitle; ?> — TaskFlow</title>

    <!-- Bootstrap Icons — only used for icons, not for layout or colors -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>

        /* ======================================================
           COLOR VARIABLES
           We define all colors here at the top so they are
           easy to find and change in one place.

           Color Scheme: Deep Navy + Teal + Warm White
           This is a professional palette used in modern apps.
           ====================================================== */

        :root {
            /* Main brand colors */
            --navy:       #1a2340;  /* Deep navy — used for navbar and headings */
            --navy-light: #253054;  /* Slightly lighter navy — used for navbar hover */
            --teal:       #2ec4b6;  /* Teal accent — used for buttons and highlights */
            --teal-dark:  #21a99d;  /* Darker teal — used for button hover states */

            /* Background colors */
            --bg-page:    #f0f4f8;  /* Very light blue-grey — page background */
            --bg-white:   #ffffff;  /* Pure white — cards and inputs */
            --bg-light:   #f7f9fc;  /* Off-white — alternating table rows, card footers */

            /* Text colors */
            --text-dark:  #1a2340;  /* Very dark navy — main headings */
            --text-body:  #3d4f6b;  /* Dark grey-blue — body text */
            --text-muted: #8595a8;  /* Medium grey — secondary text, placeholders */

            /* Border color */
            --border:     #dde3ec;  /* Light grey-blue — borders and dividers */

            /* Status colors */
            --green:      #27ae60;  /* Green — completed tasks */
            --green-bg:   #e8f8f0;  /* Light green — completed badge background */
            --yellow:     #f39c12;  /* Amber — pending tasks */
            --yellow-bg:  #fef9e7;  /* Light yellow — pending badge background */
            --red:        #e74c3c;  /* Red — due today */
            --red-bg:     #fdedec;  /* Light red — due today badge background */
            --dark-badge: #5d6d7e;  /* Grey — not completed (overdue) */
            --dark-bg:    #eaecee;  /* Light grey — overdue badge background */

            /* Shadow used on cards */
            --shadow: 0 2px 12px rgba(26, 35, 64, 0.10);
        }

        /* ======================================================
           RESET & BASE STYLES
           Remove default browser styles and set a clean base
           ====================================================== */

        /* Apply to every element on the page */
        * {
            margin: 0;              /* Remove default outside spacing */
            padding: 0;             /* Remove default inside spacing */
            box-sizing: border-box; /* Width includes padding and border */
        }

        /* Base page style */
        body {
            font-family: Arial, sans-serif;  /* Clean readable font */
            background-color: var(--bg-page); /* Light blue-grey page background */
            color: var(--text-body);          /* Default text color */
            font-size: 15px;                  /* Comfortable reading size */
            line-height: 1.6;                 /* Space between lines for readability */
        }

        /* Remove underline and set color for all links */
        a {
            text-decoration: none; /* No underline by default */
            color: var(--teal);    /* Teal color for links */
        }

        /* Underline links on hover */
        a:hover {
            text-decoration: underline; /* Show underline on hover */
        }

        /* ======================================================
           NAVBAR
           The dark bar at the top of every page
           ====================================================== */

        /* Outer navbar container — full width dark strip */
        .navbar {
            background-color: var(--navy);           /* Deep navy background */
            padding: 0;                              /* No padding on the outer bar */
            box-shadow: 0 3px 10px rgba(0,0,0,0.2); /* Shadow below the navbar */
        }

        /* Inner row — holds logo and links, centered on the page */
        .navbar-inner {
            max-width: 1150px;              /* Max width so it does not stretch too wide */
            margin: 0 auto;                 /* Center on the page */
            padding: 0 24px;               /* Left and right spacing */
            display: flex;                  /* Side by side layout */
            justify-content: space-between; /* Logo on left, links on right */
            align-items: center;            /* Vertically center everything */
            height: 62px;                  /* Fixed navbar height */
        }

        /* App logo text on the left */
        .navbar-brand {
            color: white;           /* White text */
            font-size: 20px;        /* Larger than body text */
            font-weight: bold;      /* Bold */
            text-decoration: none;  /* No underline */
            display: flex;          /* Side by side icon and text */
            align-items: center;    /* Vertically center */
            gap: 8px;               /* Space between icon and text */
            letter-spacing: 0.5px;  /* Slight spacing between letters */
        }

        /* Teal dot accent after the brand name */
        .navbar-brand span {
            color: var(--teal); /* Teal accent color on the dot */
        }

        /* The icon in the brand */
        .navbar-brand i {
            color: var(--teal); /* Teal icon color */
            font-size: 22px;    /* Slightly larger icon */
        }

        /* Container for the right-side nav links */
        .navbar-links {
            display: flex;       /* Side by side */
            align-items: center; /* Vertically center */
            gap: 4px;            /* Small gap between items */
            list-style: none;    /* Remove bullet points */
        }

        /* Each regular nav link */
        .navbar-links a {
            color: rgba(255,255,255,0.80); /* Slightly faded white */
            text-decoration: none;         /* No underline */
            padding: 8px 14px;             /* Comfortable click area */
            border-radius: 6px;            /* Rounded corners */
            font-size: 14px;               /* Slightly smaller */
            display: flex;                 /* Icon + text side by side */
            align-items: center;           /* Vertically center */
            gap: 6px;                      /* Space between icon and text */
            transition: background-color 0.2s; /* Smooth hover effect */
        }

        /* Nav link hover */
        .navbar-links a:hover {
            background-color: var(--navy-light); /* Lighter navy on hover */
            color: white;                        /* Full white on hover */
            text-decoration: none;               /* No underline on hover */
        }

        /* The user name text shown in the navbar */
        .navbar-user {
            color: rgba(255,255,255,0.70); /* Faded white */
            font-size: 14px;               /* Same size as links */
            padding: 8px 14px;             /* Same padding as links */
            display: flex;                 /* Icon + name side by side */
            align-items: center;           /* Vertically center */
            gap: 6px;                      /* Space between icon and name */
        }

        /* Admin badge next to the user name */
        .badge-admin {
            background-color: var(--teal); /* Teal background */
            color: white;                  /* White text */
            font-size: 10px;               /* Very small text */
            padding: 2px 8px;              /* Small padding */
            border-radius: 20px;           /* Pill shape */
            font-weight: bold;             /* Bold */
            letter-spacing: 0.5px;         /* Slight letter spacing */
        }

        /* Vertical divider line between navbar sections */
        .navbar-divider {
            width: 1px;                             /* Thin line */
            height: 28px;                           /* Same height as nav items */
            background-color: rgba(255,255,255,0.15); /* Faint white line */
            margin: 0 6px;                          /* Space on left and right */
        }

        /* The logout button */
        .btn-logout {
            background-color: transparent;           /* No fill */
            border: 1px solid rgba(255,255,255,0.3); /* Faint white border */
            color: rgba(255,255,255,0.85);           /* Almost white text */
            padding: 7px 14px;                       /* Comfortable padding */
            border-radius: 6px;                      /* Rounded corners */
            font-size: 14px;                         /* Readable size */
            cursor: pointer;                         /* Hand cursor */
            text-decoration: none;                   /* No underline */
            display: flex;                           /* Icon + text side by side */
            align-items: center;                     /* Vertically center */
            gap: 6px;                                /* Space between icon and text */
            transition: all 0.2s;                    /* Smooth hover */
        }

        /* Logout button hover */
        .btn-logout:hover {
            background-color: rgba(255,255,255,0.12); /* Light white fill */
            border-color: rgba(255,255,255,0.5);      /* Brighter border */
            color: white;                             /* Full white */
            text-decoration: none;                    /* No underline */
        }

        /* ======================================================
           MAIN CONTENT AREA
           ====================================================== */

        /* Wrapper that holds all page content below the navbar */
        .main-content {
            max-width: 1150px; /* Match navbar max width */
            margin: 32px auto; /* 32px top/bottom, centered horizontally */
            padding: 0 24px;   /* Left and right padding */
        }

        /* ======================================================
           ALERT MESSAGES
           Success and error messages shown at the top of pages
           ====================================================== */

        /* Base alert style */
        .alert {
            padding: 14px 18px;  /* Space inside */
            border-radius: 8px;  /* Rounded corners */
            margin-bottom: 24px; /* Space below */
            font-size: 14px;     /* Slightly smaller text */
            display: flex;       /* Icon + text side by side */
            align-items: center; /* Vertically center */
            gap: 10px;           /* Space between icon and text */
            border-left: 4px solid; /* Thick left accent border */
        }

        /* Green success alert */
        .alert-success {
            background-color: var(--green-bg); /* Light green background */
            color: #1e8449;                    /* Dark green text */
            border-color: var(--green);        /* Green left border */
        }

        /* Red error alert */
        .alert-error {
            background-color: var(--red-bg); /* Light red background */
            color: #c0392b;                  /* Dark red text */
            border-color: var(--red);        /* Red left border */
        }

        /* ======================================================
           CARD
           White rounded box used to wrap all content sections
           ====================================================== */

        /* Card outer container */
        .card {
            background-color: var(--bg-white); /* White background */
            border-radius: 10px;               /* Nicely rounded corners */
            box-shadow: var(--shadow);         /* Soft shadow around card */
            overflow: hidden;                  /* Clip content to rounded corners */
            margin-bottom: 24px;               /* Space below each card */
            border: 1px solid var(--border);   /* Subtle border */
        }

        /* Colored header strip at the top of a card */
        .card-header {
            padding: 16px 22px; /* Space inside */
            font-size: 16px;    /* Readable text */
            font-weight: bold;  /* Bold */
            display: flex;      /* Icon + text side by side */
            align-items: center; /* Vertically center */
            gap: 10px;          /* Space between icon and text */
        }

        /* Navy card header */
        .card-header-navy {
            background-color: var(--navy); /* Deep navy background */
            color: white;                  /* White text */
        }

        /* Teal card header */
        .card-header-teal {
            background-color: var(--teal); /* Teal background */
            color: white;                  /* White text */
        }

        /* Amber/yellow card header (edit pages) */
        .card-header-amber {
            background-color: #e67e22; /* Warm amber/orange */
            color: white;              /* White text */
        }

        /* Green card header (register) */
        .card-header-green {
            background-color: var(--green); /* Green background */
            color: white;                   /* White text */
        }

        /* Card body — the main content area inside a card */
        .card-body {
            padding: 28px; /* Generous space inside */
        }

        /* Card footer — small strip at the bottom */
        .card-footer {
            padding: 14px 22px;           /* Space inside */
            background-color: var(--bg-light); /* Very light background */
            text-align: center;           /* Centered text */
            font-size: 13px;              /* Small text */
            color: var(--text-muted);     /* Muted grey text */
            border-top: 1px solid var(--border); /* Thin line at top */
        }

        /* Link inside a card footer */
        .card-footer a {
            color: var(--teal);  /* Teal link */
            font-weight: bold;   /* Bold */
        }

        /* ======================================================
           FORM ELEMENTS
           ====================================================== */

        /* Space below each label + input pair */
        .form-group {
            margin-bottom: 20px; /* Space below each group */
        }

        /* Form field labels */
        .form-group label {
            display: block;               /* Label on its own line */
            margin-bottom: 7px;           /* Space below label */
            font-weight: bold;            /* Bold */
            font-size: 14px;              /* Readable size */
            color: var(--text-dark);      /* Dark navy text */
        }

        /* All text inputs and textareas */
        .form-group input,
        .form-group textarea {
            width: 100%;                      /* Full width */
            padding: 10px 14px;               /* Space inside */
            border: 1.5px solid var(--border); /* Light border */
            border-radius: 7px;               /* Rounded corners */
            font-size: 14px;                  /* Readable size */
            color: var(--text-body);          /* Dark text */
            background-color: var(--bg-white); /* White background */
            transition: border-color 0.2s;    /* Smooth border change on focus */
        }

        /* Input focus style */
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;                              /* Remove default outline */
            border-color: var(--teal);                 /* Teal border on focus */
            box-shadow: 0 0 0 3px rgba(46,196,182,0.18); /* Soft teal glow */
        }

        /* Textarea — allow vertical resize only */
        .form-group textarea {
            resize: vertical;  /* Only allow resizing height */
            min-height: 110px; /* Minimum height */
        }

        /* Red asterisk for required fields */
        .required {
            color: var(--red); /* Red */
            margin-left: 3px;  /* Tiny space */
        }

        /* Small hint text beside label (e.g. "optional") */
        .optional-hint {
            color: var(--text-muted); /* Muted grey */
            font-weight: normal;      /* Not bold */
            font-size: 12px;          /* Smaller */
            margin-left: 4px;         /* Small space */
        }

        /* ======================================================
           BUTTONS
           ====================================================== */

        /* Base button style — shared by all buttons */
        .btn {
            display: inline-flex;    /* Side by side icon + text */
            align-items: center;     /* Vertically center */
            gap: 7px;                /* Space between icon and text */
            padding: 10px 20px;      /* Comfortable click area */
            border-radius: 7px;      /* Rounded corners */
            font-size: 14px;         /* Readable size */
            font-weight: bold;       /* Bold text */
            cursor: pointer;         /* Hand cursor */
            border: none;            /* No border by default */
            text-decoration: none;   /* No underline */
            transition: all 0.2s;    /* Smooth hover effect */
        }

        /* Teal primary button */
        .btn-primary {
            background-color: var(--teal); /* Teal background */
            color: white;                  /* White text */
        }

        /* Teal button hover */
        .btn-primary:hover {
            background-color: var(--teal-dark); /* Darker teal on hover */
            color: white;                       /* Keep white text */
            text-decoration: none;
        }

        /* Navy button */
        .btn-navy {
            background-color: var(--navy); /* Navy background */
            color: white;                  /* White text */
        }

        .btn-navy:hover {
            background-color: var(--navy-light); /* Lighter navy on hover */
            color: white;
            text-decoration: none;
        }

        /* Green button */
        .btn-success {
            background-color: var(--green); /* Green background */
            color: white;                   /* White text */
        }

        .btn-success:hover {
            background-color: #219a52; /* Darker green on hover */
            color: white;
            text-decoration: none;
        }

        /* Amber button (edit/update) */
        .btn-warning {
            background-color: #e67e22; /* Amber background */
            color: white;              /* White text */
        }

        .btn-warning:hover {
            background-color: #ca6f1e; /* Darker amber on hover */
            color: white;
            text-decoration: none;
        }

        /* Outlined grey button (cancel) */
        .btn-outline {
            background-color: transparent;      /* No fill */
            border: 1.5px solid var(--border);  /* Light border */
            color: var(--text-muted);           /* Grey text */
        }

        .btn-outline:hover {
            background-color: var(--bg-light); /* Light fill on hover */
            border-color: var(--text-muted);   /* Darker border */
            color: var(--text-body);           /* Darker text */
            text-decoration: none;
        }

        /* Full width button */
        .btn-block {
            display: flex;      /* Flex to allow icon + text centered */
            width: 100%;        /* Full width */
            justify-content: center; /* Center content */
        }

        /* Row of buttons side by side */
        .btn-row {
            display: flex; /* Side by side */
            gap: 10px;     /* Space between buttons */
        }

        /* ======================================================
           SMALL ACTION BUTTONS (used inside the table)
           ====================================================== */

        /* Base small button */
        .btn-sm {
            display: inline-flex; /* Icon only, centered */
            align-items: center;
            justify-content: center;
            width: 32px;          /* Fixed square size */
            height: 32px;         /* Fixed square size */
            border-radius: 7px;   /* Rounded corners */
            font-size: 15px;      /* Icon size */
            border: 1.5px solid;  /* Border — color set per variant */
            cursor: pointer;      /* Hand cursor */
            text-decoration: none; /* No underline */
            transition: all 0.2s; /* Smooth hover */
        }

        /* Green toggle button */
        .btn-sm-green {
            color: var(--green);         /* Green icon */
            border-color: var(--green);  /* Green border */
            background-color: var(--green-bg); /* Light green background */
        }

        .btn-sm-green:hover {
            background-color: var(--green); /* Fill green on hover */
            color: white;                   /* White icon on hover */
            text-decoration: none;
        }

        /* Teal edit button */
        .btn-sm-blue {
            color: var(--teal);         /* Teal icon */
            border-color: var(--teal);  /* Teal border */
            background-color: #e8faf9; /* Light teal background */
        }

        .btn-sm-blue:hover {
            background-color: var(--teal); /* Fill teal on hover */
            color: white;                  /* White icon */
            text-decoration: none;
        }

        /* Red delete button */
        .btn-sm-red {
            color: var(--red);          /* Red icon */
            border-color: var(--red);   /* Red border */
            background-color: var(--red-bg); /* Light red background */
        }

        .btn-sm-red:hover {
            background-color: var(--red); /* Fill red on hover */
            color: white;                 /* White icon */
            text-decoration: none;
        }

        /* Grey undo button */
        .btn-sm-grey {
            color: var(--dark-badge);         /* Grey icon */
            border-color: var(--dark-badge);  /* Grey border */
            background-color: var(--dark-bg); /* Light grey background */
        }

        .btn-sm-grey:hover {
            background-color: var(--dark-badge); /* Fill grey on hover */
            color: white;                        /* White icon */
            text-decoration: none;
        }

        /* ======================================================
           PAGE HEADER ROW
           Title on left, action button on right
           ====================================================== */

        .page-header {
            display: flex;                  /* Side by side */
            justify-content: space-between; /* Title left, button right */
            align-items: center;            /* Vertically center */
            margin-bottom: 22px;            /* Space below */
        }

        /* Page title text */
        .page-title {
            font-size: 24px;          /* Large title */
            font-weight: bold;        /* Bold */
            color: var(--text-dark);  /* Dark navy */
            display: flex;            /* Icon + text side by side */
            align-items: center;      /* Vertically center */
            gap: 10px;                /* Space between icon and text */
        }

        /* Icon inside the page title */
        .page-title i {
            color: var(--teal); /* Teal icon */
            font-size: 26px;    /* Slightly larger */
        }

        /* ======================================================
           SEARCH BOX
           ====================================================== */

        /* Search form container */
        .search-box {
            background-color: var(--bg-white); /* White background */
            border-radius: 10px;               /* Rounded corners */
            box-shadow: var(--shadow);         /* Soft shadow */
            padding: 18px 22px;               /* Space inside */
            margin-bottom: 20px;              /* Space below */
            border: 1px solid var(--border);  /* Subtle border */
        }

        /* Row holding the inputs and buttons */
        .search-row {
            display: flex;         /* Side by side */
            gap: 14px;             /* Space between items */
            align-items: flex-end; /* Align bottoms */
            flex-wrap: wrap;       /* Wrap on small screens */
        }

        /* Each label + input group inside search */
        .search-group {
            display: flex;          /* Stack label above input */
            flex-direction: column; /* Vertical layout */
            flex: 1;                /* Grow to fill space */
            min-width: 180px;       /* Minimum width */
        }

        /* Search input labels */
        .search-group label {
            font-size: 13px;          /* Small label */
            font-weight: bold;        /* Bold */
            margin-bottom: 6px;       /* Space below label */
            color: var(--text-body);  /* Dark text */
            display: flex;            /* Icon + text side by side */
            align-items: center;      /* Vertically center */
            gap: 5px;                 /* Space between icon and label */
        }

        /* Search inputs */
        .search-group input {
            padding: 9px 12px;              /* Space inside */
            border: 1.5px solid var(--border); /* Light border */
            border-radius: 7px;             /* Rounded corners */
            font-size: 14px;                /* Readable size */
            width: 100%;                    /* Full width */
            color: var(--text-body);        /* Dark text */
            background-color: var(--bg-white);
            transition: border-color 0.2s;  /* Smooth focus */
        }

        .search-group input:focus {
            outline: none;
            border-color: var(--teal);
            box-shadow: 0 0 0 3px rgba(46,196,182,0.18);
        }

        /* Search and Clear button group */
        .search-buttons {
            display: flex;         /* Side by side */
            gap: 8px;              /* Space between */
            align-items: flex-end; /* Align to bottom */
        }

        /* Hint text below the search bar when filter is active */
        .search-hint {
            margin-top: 10px;        /* Space above */
            font-size: 13px;         /* Small text */
            color: var(--text-muted); /* Muted grey */
            display: flex;           /* Icon + text side by side */
            align-items: center;     /* Vertically center */
            gap: 6px;                /* Space between icon and text */
        }

        /* ======================================================
           BADGE COLOR LEGEND
           ====================================================== */

        /* Legend container */
        .legend {
            display: flex;       /* Side by side */
            gap: 10px;           /* Space between badges */
            flex-wrap: wrap;     /* Wrap on small screens */
            margin-bottom: 18px; /* Space below */
        }

        /* ======================================================
           STATUS BADGES
           ====================================================== */

        /* Base badge style */
        .badge {
            display: inline-flex;  /* Icon + text side by side */
            align-items: center;   /* Vertically center */
            gap: 5px;              /* Space between icon and text */
            padding: 4px 12px;     /* Space inside */
            border-radius: 20px;   /* Pill shape */
            font-size: 12px;       /* Small text */
            font-weight: bold;     /* Bold */
        }

        /* Green — Completed */
        .badge-green {
            background-color: var(--green-bg); /* Light green */
            color: var(--green);               /* Dark green text */
        }

        /* Yellow — Pending */
        .badge-yellow {
            background-color: var(--yellow-bg); /* Light yellow */
            color: var(--yellow);               /* Amber text */
        }

        /* Red — Due Today */
        .badge-red {
            background-color: var(--red-bg); /* Light red */
            color: var(--red);               /* Red text */
        }

        /* Grey — Not Completed (overdue) */
        .badge-dark {
            background-color: var(--dark-bg);    /* Light grey */
            color: var(--dark-badge);            /* Grey text */
        }

        /* ======================================================
           TABLE
           ====================================================== */

        /* Card that wraps the table */
        .table-card {
            background-color: var(--bg-white); /* White */
            border-radius: 10px;               /* Rounded corners */
            box-shadow: var(--shadow);         /* Soft shadow */
            overflow: hidden;                  /* Clip to corners */
            border: 1px solid var(--border);   /* Subtle border */
        }

        /* The actual table */
        table {
            width: 100%;               /* Full width */
            border-collapse: collapse; /* No gaps between cells */
            font-size: 14px;           /* Readable size */
        }

        /* Header row */
        thead tr {
            background-color: var(--navy); /* Deep navy header */
            color: white;                  /* White text */
        }

        /* All header and data cells */
        th, td {
            padding: 13px 16px;           /* Space inside cells */
            text-align: left;             /* Left-align text */
            border-bottom: 1px solid var(--border); /* Line between rows */
        }

        /* Header cells */
        th {
            font-size: 13px;     /* Slightly smaller than body */
            letter-spacing: 0.3px; /* Slight letter spacing */
            font-weight: bold;   /* Bold */
        }

        /* Center text in actions column */
        .text-center { text-align: center; }

        /* Every other row gets a light background */
        tbody tr:nth-child(even) {
            background-color: var(--bg-light); /* Very light grey */
        }

        /* Row highlight on hover */
        tbody tr:hover {
            background-color: #edf7f6; /* Very light teal on hover */
        }

        /* Red row for overdue tasks */
        .row-overdue {
            background-color: #fdf0ef !important; /* Light red — overrides nth-child */
        }

        /* Yellow row for due-today tasks */
        .row-due-today {
            background-color: #fefae8 !important; /* Light yellow */
        }

        /* Strikethrough for completed task title */
        .strikethrough {
            text-decoration: line-through; /* Line through the text */
            color: var(--text-muted);      /* Grey color */
        }

        /* Muted grey text */
        .text-muted { color: var(--text-muted); }

        /* Action buttons in table — spaced out */
        .action-buttons {
            display: flex;          /* Side by side */
            gap: 6px;               /* Space between buttons */
            justify-content: center; /* Center them */
        }

        /* ======================================================
           EMPTY STATE
           Shown when no tasks are found
           ====================================================== */

        .empty-state {
            text-align: center;  /* Center everything */
            padding: 70px 20px;  /* Lots of vertical space */
            color: var(--text-muted); /* Muted grey */
        }

        /* Large icon */
        .empty-icon {
            font-size: 70px;     /* Very large */
            margin-bottom: 18px; /* Space below */
            display: block;      /* Own line */
            color: var(--border); /* Light grey icon */
        }

        /* Message text */
        .empty-state p {
            font-size: 16px;     /* Slightly larger */
            margin-bottom: 22px; /* Space below */
            color: var(--text-muted); /* Grey */
        }

        /* Button group in empty state */
        .empty-buttons {
            display: flex;           /* Side by side */
            gap: 10px;               /* Space between */
            justify-content: center; /* Center */
        }

        /* ======================================================
           CENTER WRAPPER
           Centers forms like login and register on the page
           ====================================================== */

        /* Outer centering wrapper */
        .center-wrapper {
            display: flex;           /* Flex layout */
            justify-content: center; /* Horizontal center */
        }

        /* Login card width */
        .center-card {
            width: 100%;
            max-width: 460px; /* Limit width */
        }

        /* Register card width */
        .center-card-wide {
            width: 100%;
            max-width: 540px;
        }

        /* Create/edit task card width */
        .center-card-medium {
            width: 100%;
            max-width: 640px;
        }

    </style>
</head>
<body>


<!-- ============================================================
     NAVIGATION BAR
     ============================================================ -->
<nav class="navbar">
    <div class="navbar-inner">

        <!-- App logo on the left -->
        <a href="tasks.php" class="navbar-brand">
            <i class="bi bi-check2-all"></i>
            Task<span>Flow</span> <!-- "Flow" in teal color via the span -->
        </a>

        <!-- Links on the right -->
        <ul class="navbar-links">

            <?php if (isLoggedIn()): ?>
            <!-- Show when user IS logged in -->

                <!-- User name + admin badge -->
                <li>
                    <span class="navbar-user">
                        <i class="bi bi-person-circle"></i>
                        <?php echo htmlspecialchars(userName()); ?>
                        <?php if (isAdmin()): ?>
                            <span class="badge-admin">ADMIN</span>
                        <?php endif; ?>
                    </span>
                </li>

                <!-- Vertical divider line -->
                <li><div class="navbar-divider"></div></li>

                <!-- New Task link -->
                <li>
                    <a href="task_create.php">
                        <i class="bi bi-plus-circle"></i> New Task
                    </a>
                </li>

                <!-- Logout button -->
                <li>
                    <a href="logout.php" class="btn-logout">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </li>

            <?php else: ?>
            <!-- Show when user is NOT logged in -->

                <li><a href="login.php"><i class="bi bi-box-arrow-in-right"></i> Login</a></li>
                <li><a href="register.php"><i class="bi bi-person-plus"></i> Register</a></li>

            <?php endif; ?>

        </ul>
    </div>
</nav>
<!-- End Navbar -->


<!-- Main content starts here -->
<div class="main-content">

    <!-- Success flash message -->
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success">
            <i class="bi bi-check-circle-fill"></i>
            <?php echo htmlspecialchars($_SESSION['success']); ?>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <!-- Error flash message -->
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-error">
            <i class="bi bi-exclamation-circle-fill"></i>
            <?php echo htmlspecialchars($_SESSION['error']); ?>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>
