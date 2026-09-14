<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Sistem Informasi Pesantren')</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body,
        button,
        input,
        select,
        textarea {
            font-family: 'Inter', sans-serif;
        }

        body {
            margin: 0;
            background: #f8fafc;
        }

        .brand-icon {
            width: 34px;
            height: 34px;
            background: #2FA084;
            color: white;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .brand-text {
            letter-spacing: 0.5px;
        }

        .wrapper {
            display: flex;
            min-height: 100vh;
            background: #f8fafc;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 280px;
            height: 100vh;
            background: #ffffff;
            box-sizing: border-box;
            overflow: hidden;
            z-index: 1000;
            scrollbar-width: none;
            -ms-overflow-style: none;
            display: flex;
            flex-direction: column;
            border-right: 1px solid #e5e7eb;
            box-shadow: 4px 0 18px rgba(15, 23, 42, 0.04);
        }

        .sidebar::-webkit-scrollbar {
            display: none;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 22px 24px 18px;
            margin-bottom: 10px;
            border-bottom: 1px solid #e5e7eb;
        }

        .sidebar-brand-logo {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: #ecfdf5;
            border: 1px solid #99f6e4;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            flex: 0 0 42px;
        }

        .sidebar-brand-logo img {
            width: 34px;
            height: 34px;
            object-fit: contain;
            display: block;
        }

        .sidebar-brand-text strong {
            display: block;
            color: #111827;
            font-size: 15px;
            line-height: 1.2;
            font-weight: 800;
            letter-spacing: 0.3px;
        }

        .sidebar-brand-text span {
            display: block;
            color: #6b7280;
            font-size: 11px;
            line-height: 1.25;
            margin-top: 2px;
        }

        .sidebar-menu {
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
            padding: 0 18px 16px;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        .sidebar-menu::-webkit-scrollbar {
            display: none;
        }

        .sidebar-user {
            flex-shrink: 0;
            margin-top: 0;
            padding: 16px 18px 18px;
            border-top: 1px solid #e5e7eb;
            background: #ffffff;
        }

        .sidebar-title,
        .menu-title {
            font-size: 12px;
            color: #94a3b8;
            margin: 20px 0 8px;
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 0.4px;
        }

        .sidebar-title:first-child,
        .menu-title:first-child {
            margin-top: 0;
        }

        .sidebar a,
        .menu-parent {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #334155;
            text-decoration: none;
            padding: 10px 11px;
            margin-bottom: 4px;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 600;
        }

        .sidebar a>i,
        .sidebar a .menu-icon {
            width: 18px;
            min-width: 18px;
            display: inline-flex;
            justify-content: center;
            color: #1F6F5F;
            font-size: 15px;
        }

        .sidebar a:hover {
            background: #ecfdf5;
            color: #1F6F5F;
        }

        .sidebar a.active,
        .sidebar a.active:hover {
            background: #d1fae5;
            color: #065f46;
            font-weight: 700;
        }

        .sidebar a.active i,
        .sidebar a.active .menu-icon {
            color: #065f46;
        }

        .sidebar-user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
        }

        .sidebar-user-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #ecfdf5;
            color: #1F6F5F;
            border: 1px solid #99f6e4;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 14px;
        }

        .sidebar-user-info strong {
            display: block;
            color: #111827;
            font-size: 13px;
            line-height: 1.2;
        }

        .sidebar-user-info span {
            display: block;
            color: #64748b;
            font-size: 12px;
            margin-top: 2px;
        }

        .sidebar-logout {
            width: 100%;
            border: 1px solid #e5e7eb;
            background: #f8fafc;
            color: #334155;
            padding: 9px 10px;
            border-radius: 9px;
            text-align: left;
            font-size: 13px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .sidebar-logout:hover {
            background: #fee2e2;
            color: #991b1b;
            border-color: #fecaca;
        }

        .menu-parent {
            cursor: default;
            color: #334155;
        }

        .menu-icon {
            width: 18px;
            min-width: 18px;
            display: inline-flex;
            justify-content: center;
            color: #1F6F5F;
            font-size: 15px;
        }

        .submenu {
            display: block !important;
            padding: 7px 10px 7px 38px !important;
            margin-bottom: 3px !important;
            color: #475569 !important;
            font-size: 13px !important;
            font-weight: 500 !important;
        }

        .sidebar .menu-group,
        .menu-section {
            margin-top: 18px;
        }

        .dropdown-menu {
            margin-bottom: 4px;
        }

        .dropdown-toggle {
            width: 100%;
            border: none;
            background: transparent;
            font-family: inherit;
            cursor: pointer;
            justify-content: space-between;
        }

        .dropdown-toggle>span:first-child {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .dropdown-arrow {
            color: #9ca3af;
            font-size: 13px;
            transition: transform 0.2s ease;
        }

        .dropdown-content {
            display: none;
            margin-top: 2px;
        }

        .dropdown-menu.open .dropdown-content {
            display: block;
        }

        .dropdown-menu.open .dropdown-arrow {
            transform: rotate(180deg);
        }

        .content {
            flex: 1;
            padding: 24px;
            margin-left: 280px;
            min-width: 0;
            background: #f8fafc;
        }

        .card {
            background: white;
            border-radius: 14px;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06);
            border: 1px solid #eef2f7;
        }

        h1 {
            margin-top: 0;
            margin-bottom: 18px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            background: white;
        }

        table th,
        table td {
            border: 1px solid #ddd;
            padding: 9px;
            text-align: left;
            vertical-align: middle;
        }

        table th {
            background: #f3f4f6;
        }

        /* Khusus tabel Data Santri */
        .table-santri th,
        .table-santri td {
            white-space: normal;
        }

        .table-wrapper {
            width: 100%;
            max-width: 100%;
            overflow-x: auto;
            overflow-y: visible;
        }

        .table-wrapper table {
            width: 100%;
        }

        .table-santri {
            font-size: 13px;
        }

        .table-santri th,
        .table-santri td {
            padding: 7px 8px;
        }

        .table-santri .col-no {
            width: 48px;
        }

        .table-santri .col-nis {
            width: 80px;
        }

        .table-santri .col-nama {
            min-width: 170px;
        }

        .table-santri .col-kelas {
            width: 70px;
            text-align: center;
        }

        .table-santri .col-asrama {
            width: 70px;
            text-align: center;
        }

        .table-santri .col-grade {
            width: 70px;
            text-align: center;
        }

        .table-santri .col-muhafizh,
        .table-santri .col-musyrif {
            min-width: 210px;
            max-width: 210px;
            width: 210px;
            white-space: normal;
        }

        .table-santri .col-status {
            width: 80px;
            text-align: center;
        }

        .table-santri .col-juz {
            width: 70px;
            text-align: center;
        }

        .table-santri .col-aksi {
            width: 60px;
            text-align: center;
        }

        .col-no {
            width: 55px;
            text-align: center;
        }

        .col-nis {
            width: 90px;
        }

        .col-nama {
            min-width: 220px;
        }

        .col-kelas {
            width: 90px;
            text-align: center;
        }

        .col-halaqah {
            width: 160px;
        }

        .col-grade {
            width: 80px;
            text-align: center;
        }

        .col-muhafizh {
            width: 150px;
        }

        .col-muhafizh,
        .col-musyrif {
            min-width: 170px;
            max-width: 190px;
            white-space: normal;
        }

        .col-aksi {
            width: 160px;
            text-align: center;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .detail-item {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 12px;
        }

        .detail-item strong {
            display: block;
            color: #6b7280;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .detail-item span {
            color: #111827;
            font-size: 15px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 38px;
            padding: 9px 15px;
            border: 1px solid #0f766e;
            border-radius: 9px;
            background: #0f766e;
            color: #ffffff;
            font-size: 14px;
            font-weight: 430;
            line-height: 1;
            text-decoration: none;
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(15, 118, 110, 0.18);
            transition: all 0.18s ease;
        }

        .btn:hover {
            background: #115e59;
            border-color: #115e59;
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 6px 14px rgba(15, 118, 110, 0.22);
        }

        .btn:active {
            transform: translateY(0);
            box-shadow: 0 2px 6px rgba(15, 118, 110, 0.16);
        }

        .btn-secondary {
            background: #f8fafc;
            color: #334155;
            border: 1px solid #cbd5e1;
            box-shadow: none;
        }

        .btn-secondary:hover {
            background: #f1f5f9;
            color: #0f172a;
            border-color: #94a3b8;
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(15, 23, 42, 0.08);
        }

        .btn-warning {
            background: #f59e0b;
        }

        .btn-danger {
            background: #dc2626;
            color: #ffffff;
            border: 1px solid #dc2626;
            box-shadow: 0 2px 6px rgba(220, 38, 38, 0.18);
        }

        .btn-danger:hover {
            background: #b91c1c;
            border-color: #b91c1c;
            color: #ffffff;
            box-shadow: 0 6px 14px rgba(220, 38, 38, 0.22);
        }

        .btn-sm {
            min-height: 30px;
            padding: 6px 10px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
        }

        input,
        select,
        textarea {
            padding: 8px;
            width: 100%;
            max-width: 420px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        textarea {
            min-height: 80px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-inline {
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
        }

        .form-inline input {
            width: 260px;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 16px;
        }

        .form-validation-alert {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-left: 5px solid #dc2626;
            color: #991b1b;
            border-radius: 10px;
            padding: 12px 14px;
            margin-bottom: 16px;
            font-size: 14px;
            line-height: 1.45;
        }

        .form-validation-alert strong {
            display: block;
            font-size: 14px;
            font-weight: 800;
            margin-bottom: 4px;
        }

        .form-validation-alert span {
            display: block;
            color: #7f1d1d;
        }

        .field-invalid {
            border-color: #dc2626 !important;
            background-color: #ffffff !important;
            box-shadow: 0 0 0 2px rgba(220, 38, 38, 0.10) !important;
        }

        .field-invalid:focus {
            border-color: #dc2626 !important;
            background-color: #ffffff !important;
            box-shadow: 0 0 0 2px rgba(220, 38, 38, 0.16) !important;
        }

        select.field-invalid,
        textarea.field-invalid,
        input.field-invalid {
            background-color: #ffffff !important;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .action-form {
            margin: 0;
        }

        /* =========================================================
   GLOBAL MODAL
   ========================================================= */

        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 2000;

            background: rgba(15, 23, 42, 0.46);
            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(5px);

            align-items: flex-start;
            justify-content: center;

            padding: 56px 20px 40px;
            overflow-y: auto;
        }

        .modal-overlay.show {
            display: flex;
        }

        .modal-overlay.show .modal-box {
            animation: modalFadeIn 0.2s ease-out;
        }

        @keyframes modalFadeIn {
            from {
                opacity: 0;
                transform: translateY(8px) scale(0.985);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }


        /* MODAL CONTAINER */

        .modal-box {
            width: 100%;
            max-width: 620px;
            max-height: calc(100vh - 96px);

            padding: 26px;

            background: #ffffff;
            border: 1px solid #e9eef5;
            border-radius: 16px;

            box-shadow:
                0 24px 60px rgba(15, 23, 42, 0.16),
                0 4px 16px rgba(15, 23, 42, 0.06);

            overflow-y: auto;
        }


        /* MODAL HEADER */

        .modal-header,
        .modal-header-full {
            width: 100%;
            max-width: none;

            margin: 0 0 24px;
            padding: 0;

            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .modal-header h2,
        .modal-header-full h2 {
            margin: 0;

            color: #0f172a;
            font-size: 20px;
            font-weight: 700;
            line-height: 1.3;
            letter-spacing: -0.2px;
        }


        /* CLOSE BUTTON */

        .modal-close {
            width: 36px;
            height: 36px;
            min-width: 36px;

            padding: 0;

            display: inline-flex;
            align-items: center;
            justify-content: center;

            background: transparent;
            border: none;
            border-radius: 9px;

            color: #64748b;
            font-size: 18px;
            font-weight: 500;

            cursor: pointer;

            transition:
                background-color 0.18s ease,
                color 0.18s ease,
                transform 0.18s ease;
        }

        .modal-close:hover {
            background: #f1f5f9;
            color: #0f172a;
        }

        .modal-close:active {
            transform: scale(0.92);
        }


        /* MODAL FORM */

        .modal-form {
            width: 100%;
            max-width: 520px;
            margin: 0 auto;
        }

        .modal-form .form-group {
            width: 100%;
            margin-bottom: 17px;
        }

        .modal-form label {
            display: block;

            margin-bottom: 7px;

            color: #334155;
            font-size: 13px;
            font-weight: 600;
            line-height: 1.4;
        }


        /* INPUT, SELECT, TEXTAREA */

        .modal-form input,
        .modal-form select,
        .modal-form textarea {
            width: 100%;
            max-width: 100%;

            min-height: 42px;

            padding: 9px 12px;

            background: #ffffff;
            color: #0f172a;

            border: 1px solid #d7dee8;
            border-radius: 9px;

            font-size: 14px;

            outline: none;

            transition:
                border-color 0.18s ease,
                box-shadow 0.18s ease,
                background-color 0.18s ease;
        }

        .modal-form input:hover,
        .modal-form select:hover,
        .modal-form textarea:hover {
            border-color: #b8c4d1;
        }

        .modal-form input:focus,
        .modal-form select:focus,
        .modal-form textarea:focus {
            border-color: #0f766e;

            box-shadow:
                0 0 0 3px rgba(15, 118, 110, 0.10);
        }

        .modal-form textarea {
            min-height: 90px;
            resize: vertical;
            line-height: 1.5;
        }


        /* READONLY & DISABLED */

        .modal-form input[readonly],
        .modal-form input:disabled,
        .modal-form select:disabled,
        .modal-form textarea:disabled,
        .readonly-field {
            background: #f8fafc;
            color: #64748b;
            border-color: #e2e8f0;
            cursor: default;
        }


        /* HELPER TEXT */

        .modal-form small {
            display: block;

            margin-top: 6px;

            color: #64748b;
            font-size: 12px;
            line-height: 1.45;
        }


        /* MODAL ACTION BUTTONS */

        .modal-actions {
            margin-top: 24px;

            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
        }

        .modal-actions .btn {
            min-height: 40px;
            padding: 9px 17px;
        }


        /* FORM GRID */

        .modal-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .modal-form-grid .form-group {
            margin-bottom: 0;
        }

        .modal-form-grid .form-group-full {
            grid-column: 1 / -1;
        }


        /* DETAIL MODAL */

        .modal-box .detail-grid {
            gap: 12px;
        }

        .modal-box .detail-item {
            padding: 13px 14px;

            background: #f8fafc;
            border: 1px solid #e9eef5;
            border-radius: 10px;
        }

        .modal-box .detail-item strong {
            margin-bottom: 5px;

            color: #64748b;
            font-size: 12px;
            font-weight: 600;
        }

        .modal-box .detail-item span {
            color: #0f172a;
            font-size: 14px;
            line-height: 1.45;
        }


        /* MOBILE */

        @media screen and (max-width: 640px) {

            .modal-overlay {
                padding: 16px 12px;
                align-items: flex-start;
            }

            .modal-box {
                width: 100%;
                max-width: 100%;

                max-height: calc(100vh - 32px);

                padding: 20px;

                border-radius: 14px;
            }

            .modal-header,
            .modal-header-full {
                margin-bottom: 20px;
            }

            .modal-header h2,
            .modal-header-full h2 {
                font-size: 18px;
            }

            .modal-form-grid {
                grid-template-columns: 1fr;
            }

            .modal-actions {
                flex-wrap: wrap;
            }
        }

        .action-icon-buttons {
            justify-content: center;
        }

        .btn-icon {
            width: 34px;
            height: 34px;
            border: none;
            border-radius: 7px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: white;
            font-size: 16px;
        }

        .btn-icon-detail {
            background: #6b7280;
        }

        .btn-icon-edit {
            background: #f59e0b;
        }

        .btn-icon-delete {
            background: #dc2626;
        }

        .btn-icon:hover {
            opacity: 0.9;
        }

        .col-aksi {
            width: 70px;
            text-align: center;
        }

        .action-dropdown {
            position: relative;
            display: inline-block;
        }

        .btn-action-menu {
            width: 32px;
            height: 32px;
            border: 1px solid #e5e7eb;
            border-radius: 9px;
            background: #ffffff;
            color: #475569;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            transition: all 0.18s ease;
        }

        .btn-action-menu:hover {
            background: #f8fafc;
            color: #0f766e;
            border-color: #99f6e4;
            box-shadow: 0 4px 10px rgba(15, 23, 42, 0.08);
        }

        .action-menu {
            display: none;
            position: absolute;
            right: 0;
            top: 36px;
            min-width: 130px;
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
            z-index: 50;
            overflow: hidden;
        }

        .action-menu.show {
            display: block;
        }

        .action-menu button {
            width: 100%;
            border: none;
            background: white;
            padding: 9px 12px;
            text-align: left;
            cursor: pointer;
            font-size: 14px;
            color: #374151;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .action-menu a {
            width: 100%;
            background: white;
            padding: 9px 12px;
            text-align: left;
            cursor: pointer;
            font-size: 14px;
            color: #374151;
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .action-menu a:hover {
            background: #f3f4f6;
        }

        .action-menu button:hover {
            background: #f3f4f6;
        }

        .action-menu button.danger {
            color: #dc2626;
        }

        .action-menu form {
            margin: 0;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 14px;
            color: white;
            font-size: 20px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .brand-logo {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            flex-shrink: 0;
        }

        .brand-logo img {
            width: 34px;
            height: 34px;
            object-fit: contain;
            display: block;
        }

        .sidebar-badge {
            min-width: 22px;
            height: 22px;
            padding: 0 7px;
            border-radius: 999px;
            background: #dc2626;
            color: #ffffff;
            font-size: 12px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-left: auto;
        }

        .menu-left {
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        /* RESPONSIVE GLOBAL */

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f8fafc;
            overflow-x: hidden;
        }

        .content {
            width: 100%;
            max-width: 100%;
        }

        .card,
        .content .card {
            width: 100%;
            max-width: 100%;
            overflow-x: visible;
        }

        table {
            width: 100%;
        }

        .card.card-dashboard-transparent {
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
            padding: 0 !important;
        }

        /* Tablet */
        @media screen and (max-width: 1024px) {

            .dashboard-grid,
            .dashboard-shortcut-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .summary-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .filter-row,
            .page-toolbar,
            .absensi-filter {
                flex-wrap: wrap;
            }

            .filter-row input,
            .filter-row select,
            .filter-row .btn,
            .filter-row .btn-secondary,
            .absensi-filter input,
            .absensi-filter select,
            .absensi-filter .btn,
            .absensi-filter .btn-secondary {
                width: auto;
                max-width: 100%;
            }
        }

        /* HP */
        @media screen and (max-width: 768px) {
            .content {
                padding: 14px;
            }

            .content .card {
                padding: 16px;
                border-radius: 12px;
            }

            h1 {
                font-size: 28px;
                line-height: 1.2;
            }

            .page-toolbar,
            .filter-row,
            .filter-group,
            .absensi-filter {
                flex-direction: column;
                align-items: stretch;
                gap: 10px;
            }

            .filter-row input,
            .filter-row select,
            .filter-row .btn,
            .filter-row .btn-secondary,
            .filter-group input,
            .filter-group select,
            .filter-group .btn,
            .filter-group .btn-secondary,
            .absensi-filter input,
            .absensi-filter select,
            .absensi-filter .btn,
            .absensi-filter .btn-secondary {
                width: 100% !important;
                max-width: 100% !important;
            }

            .toolbar-actions {
                width: 100%;
                justify-content: stretch;
            }

            .toolbar-actions .btn {
                width: 100%;
            }

            .dashboard-grid,
            .dashboard-shortcut-grid,
            .dashboard-activity-grid,
            .summary-grid {
                grid-template-columns: 1fr;
            }

            .summary-grid {
                display: grid;
            }

            .summary-card {
                width: 100%;
            }

            .modal-box {
                width: calc(100% - 24px);
                max-width: calc(100% - 24px);
                margin: 12px;
            }

            .modal-form-grid {
                grid-template-columns: 1fr;
            }

            table {
                min-width: 720px;
            }

            .table-responsive,
            .table-wrapper {
                width: 100%;
                overflow-x: auto;
            }
        }

        /* NOTIF */
        .toast-container {
            position: fixed;
            top: 24px;
            right: 24px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .toast-alert {
            min-width: 280px;
            max-width: 420px;
            padding: 14px 16px;
            border-radius: 12px;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            box-shadow: 0 16px 36px rgba(15, 23, 42, 0.16);
            display: flex;
            align-items: flex-start;
            gap: 10px;
            animation: toastSlideIn 0.25s ease forwards;
        }

        .toast-alert.hide {
            animation: toastSlideOut 0.25s ease forwards;
        }

        .toast-icon {
            width: 28px;
            height: 28px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 28px;
            font-size: 15px;
        }

        .toast-content strong {
            display: block;
            font-size: 14px;
            font-weight: 800;
            margin-bottom: 3px;
            color: #111827;
        }

        .toast-content span {
            display: block;
            font-size: 13px;
            line-height: 1.4;
            color: #475569;
        }

        .toast-success {
            border-color: #bbf7d0;
        }

        .toast-success .toast-icon {
            background: #dcfce7;
            color: #166534;
        }

        .toast-error {
            border-color: #fecaca;
        }

        .toast-error .toast-icon {
            background: #fee2e2;
            color: #b91c1c;
        }

        .toast-warning {
            border-color: #fde68a;
        }

        .toast-warning .toast-icon {
            background: #fef3c7;
            color: #92400e;
        }

        @keyframes toastSlideIn {
            from {
                opacity: 0;
                transform: translateY(-8px) translateX(12px);
            }

            to {
                opacity: 1;
                transform: translateY(0) translateX(0);
            }
        }

        @keyframes toastSlideOut {
            from {
                opacity: 1;
                transform: translateY(0) translateX(0);
            }

            to {
                opacity: 0;
                transform: translateY(-8px) translateX(12px);
            }
        }

        @media screen and (max-width: 640px) {
            .toast-container {
                top: 16px;
                right: 14px;
                left: 14px;
            }

            .toast-alert {
                width: 100%;
                min-width: 0;
                max-width: none;
            }
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <aside class="sidebar">
            <div class="sidebar-brand">
                <div class="sidebar-brand-logo">
                    <img src="{{ asset('images/logo-pesantren.png') }}" alt="Logo Pesantren">
                </div>

                <div class="sidebar-brand-text">
                    <strong>PESANTRENMQ</strong>
                    <span>Sistem Informasi Pesantren</span>
                </div>
            </div>

            @php
            $user = auth()->user();
            $role = $user->role ?? null;

            $isPengasuhan = $role === 'pengasuhan';
            $isKepala = $role === 'kepala';
            $isMusyrif = $role === 'musyrif';
            $isMuhafizh = $role === 'muhafizh';
            $isWakaTahfizh = $role === 'waka_tahfizh';
            $isKetuaRayon = $role === 'ketua_rayon';

            $roleLabels = [
            'pengasuhan' => 'Bag. Pengasuhan',
            'kepala' => 'Kepala Kepesantrenan',
            'musyrif' => 'Musyrif',
            'muhafizh' => 'Muhafizh',
            'waka_tahfizh' => 'Waka Tahfizh',
            'ketua_rayon' => 'Ketua Rayon',
            ];

            $roleLabel = $roleLabels[$role] ?? ucfirst(str_replace('_', ' ', $role));

            $jumlahPendingPerizinan = 0;

            $periodeAktif = \App\Models\PeriodeAkademik::where('status', 'Aktif')->first();

            if ($periodeAktif && $isKetuaRayon) {
            $jumlahPendingPerizinan = \App\Models\PerizinanSantri::where('status_izin', 'Diajukan')
            ->whereBetween('tanggal_mulai', [$periodeAktif->tanggal_mulai, $periodeAktif->tanggal_selesai])
            ->count();
            }

            if ($periodeAktif && $isPengasuhan) {
            $jumlahPendingPerizinan = \App\Models\PerizinanSantri::where('status_izin', 'Divalidasi Ketua Rayon')
            ->whereBetween('tanggal_mulai', [$periodeAktif->tanggal_mulai, $periodeAktif->tanggal_selesai])
            ->count();
            }
            @endphp

            <div class="sidebar-menu">
                <div class="menu-title">MENU UTAMA</div>

                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    Dashboard
                </a>

                @if ($isPengasuhan)
                <div class="menu-title">DATA PESANTREN</div>

                <a href="{{ route('santri.index') }}" class="{{ request()->routeIs('santri.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i>
                    Data Santri
                </a>

                <a href="{{ route('asrama.index') }}" class="{{ request()->routeIs('asrama.*') ? 'active' : '' }}">
                    <i class="bi bi-house-door"></i>
                    Data Asrama
                </a>

                <a
                    href="{{ route('muhafizh.index') }}"
                    class="{{ request()->routeIs('muhafizh.*') ? 'active' : '' }}">

                    <i class="bi bi-person-badge"></i>
                    Data Muhafizh
                </a>

                <a
                    href="{{ route('halaqah.index') }}"
                    class="{{ request()->routeIs('halaqah.*') ? 'active' : '' }}">

                    <i class="bi bi-diagram-3"></i>
                    Data Halaqah
                </a>

                <a
                    href="{{ route('musyrif.index') }}"
                    class="{{ request()->routeIs('musyrif.*') ? 'active' : '' }}">

                    <i class="bi bi-person-workspace"></i>
                    Data Musyrif
                </a>

                <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <i class="bi bi-person-gear"></i>
                    Data User
                </a>

                <a
                    href="{{ route('periode-akademik.index') }}"
                    class="{{ request()->routeIs('periode-akademik.*') ? 'active' : '' }}">

                    <i class="bi bi-calendar3"></i>
                    Periode Semester
                </a>
                @endif

                @if ($isKepala)
                <div class="menu-title">DATA PESANTREN</div>

                <a href="{{ route('santri.index') }}" class="{{ request()->routeIs('santri.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i>
                    Data Santri
                </a>

                <a href="{{ route('muhafizh.index') }}" class="{{ request()->routeIs('muhafizh.*') ? 'active' : '' }}">
                    <i class="bi bi-person-badge"></i>
                    Data Muhafizh
                </a>

                <a href="{{ route('musyrif.index') }}" class="{{ request()->routeIs('musyrif.*') ? 'active' : '' }}">
                    <i class="bi bi-person-workspace"></i>
                    Data Musyrif
                </a>

                <a
                    href="{{ route('periode-akademik.index') }}"
                    class="{{ request()->routeIs('periode-akademik.*') ? 'active' : '' }}">

                    <i class="bi bi-calendar3"></i>
                    Periode Semester
                </a>
                @endif

                @if ($isKetuaRayon)
                <div class="menu-title">DATA PESANTREN</div>

                <a
                    href="{{ route('musyrif.index') }}"
                    class="{{ request()->routeIs('musyrif.*') ? 'active' : '' }}">

                    <i class="bi bi-person-workspace"></i>
                    Data Musyrif
                </a>

                <a
                    href="{{ route('asrama.index') }}"
                    class="{{ request()->routeIs('asrama.*') ? 'active' : '' }}">

                    <i class="bi bi-house-door"></i>
                    Data Asrama
                </a>
                @endif

                @if ($isMusyrif || $isMuhafizh)
                <div class="menu-title">DATA SANTRI</div>

                <a href="{{ route('santri.index') }}" class="{{ request()->routeIs('santri.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i>
                    Data Santri Binaan
                </a>
                @endif

                @if ($isWakaTahfizh)
                <div class="menu-title">DATA TAHFIZH</div>

                <a
                    href="{{ route('muhafizh.index') }}"
                    class="{{ request()->routeIs('muhafizh.*') ? 'active' : '' }}">

                    <i class="bi bi-person-badge"></i>

                    <span>
                        Data Muhafizh
                    </span>
                </a>

                <a
                    href="{{ route('halaqah.index') }}"
                    class="{{ request()->routeIs('halaqah.*') ? 'active' : '' }}">

                    <i class="bi bi-diagram-3"></i>

                    <span>
                        Data Halaqah
                    </span>
                </a>
                @endif

                @if ($isMuhafizh || $isWakaTahfizh)
                <div class="menu-title">TAHFIZH</div>

                <a href="{{ route('setoran-tahfizh.index') }}" class="{{ request()->routeIs('setoran-tahfizh.*') ? 'active' : '' }}">
                    <span class="menu-icon"><i class="bi bi-journal-check"></i></span>
                    Setoran Tahfizh
                </a>

                <a href="{{ route('absensi-tahfizh.index') }}" class="{{ request()->routeIs('absensi-tahfizh.index') ? 'active' : '' }}">
                    <span class="menu-icon"><i class="bi bi-calendar-check"></i></span>
                    Absensi Tahfizh
                </a>

                <a href="{{ route('absensi-tahfizh.riwayat') }}" class="{{ request()->routeIs('absensi-tahfizh.riwayat*') ? 'active' : '' }}">
                    <span class="menu-icon"><i class="bi bi-clock-history"></i></span>
                    Riwayat Absensi
                </a>

                @if (
                strtolower(
                auth()->user()->role ?? ''
                ) === 'muhafizh'
                )
                <a
                    href="{{ route(
            'ujian-tahfizh-semester.index'
        ) }}"
                    class="
            menu-item
            {{ request()->routeIs(
                'ujian-tahfizh-semester.*'
            )
                ? 'active'
                : '' }}
        ">

                    <i class="bi bi-journal-check"></i>

                    <span>
                        Ujian Tahfizh
                    </span>
                </a>
                @endif

                @if ($isWakaTahfizh)
                <a
                    href="{{ route(
            'validasi-evaluasi-grade.index'
        ) }}"
                    class="
            {{ request()->routeIs(
                'validasi-evaluasi-grade.*'
            )
                ? 'active'
                : '' }}
        ">

                    <i class="bi bi-clipboard-check"></i>
                    <span>Evaluasi Grade</span>
                </a>

                <a
                    href="{{ route('pindah-grade.index') }}"
                    class="
            {{ request()->routeIs(
                'pindah-grade.*'
            )
                ? 'active'
                : '' }}
        ">

                    <i class="bi bi-arrow-left-right"></i>
                    <span>Riwayat Pindah Grade</span>
                </a>
                @if (
                strtolower(
                auth()->user()->role ?? ''
                ) === 'waka_tahfizh'
                )
                <a
                    href="{{ route(
            'validasi-ujian-tahfizh-semester.index'
        ) }}"
                    class="
            {{ request()->routeIs(
                'validasi-ujian-tahfizh-semester.*'
            )
                ? 'active'
                : '' }}
        ">

                    <i class="bi bi-journal-check"></i>

                    <span>
                        Hasil Ujian Tahfizh
                    </span>
                </a>
                @endif


                @endif

                @endif

                @if ($isPengasuhan || $isMusyrif)
                <div class="menu-title">KEDISIPLINAN</div>

                @if ($isMusyrif)
                <a
                    href="{{ route('prestasi-santri.index') }}"
                    class="{{ request()->routeIs('prestasi-santri.*') ? 'active' : '' }}">
                    <i class="bi bi-trophy"></i>
                    Prestasi
                </a>

                <a
                    href="{{ route('pelanggaran-santri.index') }}"
                    class="{{ request()->routeIs('pelanggaran-santri.*') ? 'active' : '' }}">
                    <i class="bi bi-exclamation-triangle"></i>
                    Pelanggaran
                </a>
                @endif

                @if ($isPengasuhan)
                <a
                    href="{{ route('jenis-pelanggaran.index') }}"
                    class="{{ request()->routeIs('jenis-pelanggaran.*') ? 'active' : '' }}">
                    <i class="bi bi-list-check"></i>
                    Jenis Pelanggaran
                </a>

                <a
                    href="{{ route('jenis-prestasi.index') }}"
                    class="{{ request()->routeIs('jenis-prestasi.*') ? 'active' : '' }}">
                    <i class="bi bi-award"></i>
                    Jenis Prestasi
                </a>
                @endif

                <a
                    href="{{ route('rekap-kedisiplinan.index') }}"
                    class="{{ request()->routeIs('rekap-kedisiplinan.*') ? 'active' : '' }}">
                    <i class="bi bi-clipboard-data"></i>
                    Rekap Kedisiplinan
                </a>
                @endif

                @if ($isPengasuhan || $isMusyrif || $isKetuaRayon)
                <div class="menu-title">PERIZINAN</div>

                <a href="{{ route('perizinan.index') }}" class="{{ request()->routeIs('perizinan.*') ? 'active' : '' }}">
                    <span class="menu-left">
                        <span class="menu-icon"><i class="bi bi-envelope-paper"></i></span>
                        <span>Perizinan</span>
                    </span>

                    @if ($jumlahPendingPerizinan > 0)
                    <span class="sidebar-badge">{{ $jumlahPendingPerizinan }}</span>
                    @endif
                </a>
                @endif

                @if ($isPengasuhan || $isKepala)
                <div class="menu-title">LAPORAN</div>

                <a href="{{ route('laporan-akhir-semester.index') }}" class="{{ request()->routeIs('laporan-akhir-semester.*') ? 'active' : '' }}">
                    <span class="menu-icon"><i class="bi bi-file-earmark-text"></i></span>
                    Laporan Akhir Semester
                </a>
                @endif

            </div>

            @if (auth()->check())
            <div class="sidebar-user">
                <div class="sidebar-user-info">
                    <div class="sidebar-user-avatar">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>

                    <div>
                        <strong>{{ auth()->user()->name }}</strong>
                        <span>{{ $roleLabel }}</span>
                    </div>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="sidebar-logout">
                        <i class="bi bi-box-arrow-right"></i>
                        Logout
                    </button>
                </form>
            </div>
            @endif
        </aside>

        <main class="content">
            <div class="card {{ request()->routeIs('dashboard') ? 'card-dashboard-transparent' : '' }}">
                @yield('content')
            </div>
        </main>

        <div class="toast-container">
            @if (session('success'))
            <div class="toast-alert toast-success">
                <div class="toast-icon">
                    <i class="bi bi-check-lg"></i>
                </div>
                <div class="toast-content">
                    <strong>Berhasil</strong>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
            @endif

            @if (session('error'))
            <div class="toast-alert toast-error">
                <div class="toast-icon">
                    <i class="bi bi-x-lg"></i>
                </div>
                <div class="toast-content">
                    <strong>Gagal</strong>
                    <span>{{ session('error') }}</span>
                </div>
            </div>
            @endif

            @if (session('warning'))
            <div class="toast-alert toast-warning">
                <div class="toast-icon">
                    <i class="bi bi-exclamation-lg"></i>
                </div>
                <div class="toast-content">
                    <strong>Perhatian</strong>
                    <span>{{ session('warning') }}</span>
                </div>
            </div>
            @endif
        </div>
    </div>


    <script>
        function openModal(id) {
            const modal = document.getElementById(id);

            if (modal) {
                resetModalValidationState(modal);
                modal.classList.add('show');
            }
        }

        function closeModal(id) {
            const modal = document.getElementById(id);

            if (modal) {
                resetModalValidationState(modal);
                modal.classList.remove('show');
            }
        }

        function closeCurrentModal(button) {
            const modal = button.closest('.modal-overlay');

            if (!modal) {
                return;
            }

            resetModalValidationState(modal);
            modal.classList.remove('show');
        }

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                document.querySelectorAll('.modal-overlay.show').forEach(function(modal) {
                    modal.classList.remove('show');
                });
            }
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const dropdownButtons = document.querySelectorAll('.dropdown-toggle');

            dropdownButtons.forEach(function(button) {
                button.addEventListener('click', function() {
                    const dropdown = button.closest('.dropdown-menu');
                    dropdown.classList.toggle('open');
                });
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarMenu = document.querySelector('.sidebar-menu');

            if (!sidebarMenu) {
                return;
            }

            const savedSidebarScroll = localStorage.getItem('sidebarScrollTop');

            if (savedSidebarScroll !== null) {
                sidebarMenu.scrollTop = parseInt(savedSidebarScroll, 10);
            }

            sidebarMenu.addEventListener('scroll', function() {
                localStorage.setItem('sidebarScrollTop', sidebarMenu.scrollTop);
            });

            sidebarMenu.querySelectorAll('a').forEach(function(link) {
                link.addEventListener('click', function() {
                    localStorage.setItem('sidebarScrollTop', sidebarMenu.scrollTop);
                });
            });
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toastAlerts = document.querySelectorAll('.toast-alert');

            toastAlerts.forEach(function(toast) {
                setTimeout(function() {
                    toast.classList.add('hide');

                    setTimeout(function() {
                        toast.remove();
                    }, 250);
                }, 3000);
            });
        });
    </script>

    <script>
        function getReadableFieldName(field) {
            const formGroup = field.closest('.form-group');
            const label = formGroup ? formGroup.querySelector('label') : null;

            if (label && label.textContent.trim()) {
                return label.textContent.trim();
            }

            const nameMap = {
                santri_id: 'Santri',
                santri_label: 'Santri',
                jenis_setoran: 'Jenis Setoran',
                juz: 'Juz',
                surah_id: 'Surah',
                ayat_awal: 'Ayat Awal',
                ayat_akhir: 'Ayat Akhir',
                tanggal_setoran: 'Tanggal Setoran',
                nilai: 'Nilai',
                jenis_prestasi_id: 'Jenis Prestasi',
                jenis_pelanggaran_id: 'Jenis Pelanggaran',
                kode_kategori_pelanggaran: 'Kategori Pelanggaran',
                tanggal: 'Tanggal',
                status_penyelesaian: 'Status Penyelesaian',
                nis: 'NIS',
                nama_santri: 'Nama Santri',
                kelas_id: 'Kelas',
                halaqah_id: 'Halaqah',
                asrama_id: 'Asrama',
                muhafizh_id: 'Muhafizh',
                status: 'Status',
                jenis_izin: 'Jenis Izin',
                klasifikasi_izin: 'Klasifikasi Izin',
                tanggal_mulai: 'Tanggal Mulai',
                tanggal_kembali: 'Tanggal Kembali',
                alasan_penolakan: 'Alasan Penolakan'
            };

            return nameMap[field.name] || field.name || 'Field wajib';
        }

        function showClientToast(type, title, message) {
            const container = document.querySelector('.toast-container');

            if (!container) {
                return;
            }

            const toast = document.createElement('div');
            toast.className = 'toast-alert toast-' + type;

            const iconClass = type === 'success' ? 'bi-check-lg' : (type === 'warning' ? 'bi-exclamation-lg' : 'bi-x-lg');

            toast.innerHTML = `
            <div class="toast-icon">
                <i class="bi ${iconClass}"></i>
            </div>
            <div class="toast-content">
                <strong>${title}</strong>
                <span>${message}</span>
            </div>
        `;

            container.appendChild(toast);

            setTimeout(function() {
                toast.classList.add('hide');

                setTimeout(function() {
                    toast.remove();
                }, 250);
            }, 3200);
        }

        function ensureValidationAlert(form) {
            let alertBox = form.querySelector('[data-form-validation-alert]');

            if (alertBox) {
                return alertBox;
            }

            alertBox = document.createElement('div');
            alertBox.className = 'form-validation-alert';
            alertBox.setAttribute('data-form-validation-alert', 'true');
            alertBox.style.display = 'none';

            const title = document.createElement('strong');
            title.setAttribute('data-form-validation-title', 'true');

            const message = document.createElement('span');
            message.setAttribute('data-form-validation-message', 'true');

            alertBox.appendChild(title);
            alertBox.appendChild(message);

            const csrfInput = form.querySelector('input[name="_token"]');
            const firstVisibleChild = Array.from(form.children).find(function(child) {
                return child.offsetParent !== null && child.tagName !== 'INPUT';
            });

            if (firstVisibleChild) {
                form.insertBefore(alertBox, firstVisibleChild);
            } else if (csrfInput && csrfInput.nextSibling) {
                form.insertBefore(alertBox, csrfInput.nextSibling);
            } else {
                form.prepend(alertBox);
            }

            return alertBox;
        }

        function isRequiredFieldEmpty(field) {
            if (!field.required) {
                return false;
            }

            if (field.disabled || field.readOnly) {
                return false;
            }

            const type = (field.type || '').toLowerCase();

            if (['hidden', 'button', 'submit', 'reset'].includes(type)) {
                return false;
            }

            if (type === 'file') {
                return field.files.length === 0;
            }

            if (type === 'checkbox' || type === 'radio') {
                const group = field.form.querySelectorAll(`[name="${field.name}"]`);
                return !Array.from(group).some(function(item) {
                    return item.checked;
                });
            }

            return String(field.value || '').trim() === '';
        }

        function resetFormValidationState(form) {
            form.querySelectorAll('.field-invalid').forEach(function(field) {
                field.classList.remove('field-invalid');
            });

            const alertBox = form.querySelector('[data-form-validation-alert]');

            if (alertBox) {
                alertBox.style.display = 'none';
            }
        }

        function resetModalValidationState(modal) {
            if (!modal) {
                return;
            }

            modal.querySelectorAll('form.modal-form').forEach(function(form) {
                resetFormValidationState(form);
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('form.modal-form').forEach(function(form) {
                form.setAttribute('novalidate', 'novalidate');

                form.addEventListener('input', function(event) {
                    if (event.target.classList.contains('field-invalid')) {
                        event.target.classList.remove('field-invalid');
                    }
                });

                form.addEventListener('change', function(event) {
                    if (event.target.classList.contains('field-invalid')) {
                        event.target.classList.remove('field-invalid');
                    }
                });

                form.addEventListener('submit', function(event) {
                    resetFormValidationState(form);

                    const requiredFields = Array.from(form.querySelectorAll('[required]'));
                    const emptyFields = requiredFields.filter(isRequiredFieldEmpty);

                    if (emptyFields.length === 0) {
                        return;
                    }

                    event.preventDefault();

                    emptyFields.forEach(function(field) {
                        field.classList.add('field-invalid');
                    });

                    const fieldNames = emptyFields.map(getReadableFieldName);
                    const uniqueNames = [...new Set(fieldNames)];

                    const title = form.dataset.validationTitle || 'Data belum lengkap';

                    const defaultMessage = uniqueNames.length <= 3 ?
                        'Lengkapi field ' + uniqueNames.join(', ') + ' sebelum menyimpan.' :
                        'Lengkapi semua field wajib yang masih kosong sebelum menyimpan.';

                    const message = form.dataset.validationMessage || defaultMessage;

                    const alertBox = ensureValidationAlert(form);
                    const alertTitle = alertBox.querySelector('[data-form-validation-title]');
                    const alertMessage = alertBox.querySelector('[data-form-validation-message]');

                    alertTitle.textContent = title;
                    alertMessage.textContent = message;
                    alertBox.style.display = 'block';

                    alertBox.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });

                    const firstEmptyField = emptyFields[0];

                    setTimeout(function() {
                        firstEmptyField.focus({
                            preventScroll: true
                        });
                    }, 250);

                });
            });

            document.addEventListener('click', function(event) {
                const closeButton = event.target.closest('.modal-close, .modal-actions .btn-secondary');

                if (!closeButton) {
                    return;
                }

                const modal = closeButton.closest('.modal-overlay');

                if (modal) {
                    resetModalValidationState(modal);
                }
            });
        });
    </script>
    @stack('scripts')
</body>

</html>