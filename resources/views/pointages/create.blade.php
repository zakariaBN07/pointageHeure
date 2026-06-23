<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouveau Pointage Ingénieur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">

    <style>
        /* ============================================================
               ROOT VARIABLES & RESET
            ============================================================ */
        :root {
            --primary: #4f46e5;
            --primary-light: #818cf8;
            --primary-dark: #3730a3;
            --primary-gradient: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            --success: #10b981;
            --success-light: #d1fae5;
            --warning: #f59e0b;
            --danger: #ef4444;
            --gray-50: #f8fafc;
            --gray-100: #f1f5f9;
            --gray-200: #e2e8f0;
            --gray-300: #cbd5e1;
            --gray-400: #94a3b8;
            --gray-500: #64748b;
            --gray-600: #475569;
            --gray-700: #334155;
            --gray-800: #1e293b;
            --gray-900: #0f172a;
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow: 0 1px 3px 0 rgb(0 0 0 / 0.08), 0 1px 2px -1px rgb(0 0 0 / 0.06);
            --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.07), 0 2px 4px -2px rgb(0 0 0 / 0.05);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.08), 0 4px 6px -4px rgb(0 0 0 / 0.04);
            --shadow-xl: 0 20px 25px -5px rgb(0 0 0 / 0.08), 0 8px 10px -6px rgb(0 0 0 / 0.04);
            --radius: 12px;
            --radius-sm: 8px;
            --radius-lg: 16px;
            --radius-xl: 20px;
            --transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            box-sizing: border-box;
        }

        body {
            background: #f1f5f9;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            color: var(--gray-800);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            min-height: 100vh;
        }

        /* ============================================================
               LAYOUT
            ============================================================ */
        .detail-wrapper {
            padding: 32px 0 64px;
        }

        .container-custom {
            max-width: 1120px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* ============================================================
               HEADER / PAGE TITLE
            ============================================================ */
        .page-header {
            background: #fff;
            border-radius: var(--radius-lg);
            padding: 20px 28px;
            margin-bottom: 28px;
            box-shadow: var(--shadow);
            border: 1px solid rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(4px);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }

        .page-header-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .page-header-icon {
            width: 44px;
            height: 44px;
            background: var(--primary-gradient);
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 1.2rem;
            box-shadow: 0 4px 10px rgba(79, 70, 229, 0.3);
            flex-shrink: 0;
        }

        .page-title-group {
            display: flex;
            flex-direction: column;
        }

        .page-title-label {
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--gray-500);
        }

        .page-title {
            font-size: 1.35rem;
            font-weight: 700;
            color: var(--gray-900);
            letter-spacing: -0.025em;
            margin: 0;
            line-height: 1.3;
        }

        .page-header-badge {
            background: var(--gray-100);
            color: var(--gray-600);
            font-size: 0.75rem;
            font-weight: 500;
            padding: 6px 14px;
            border-radius: 20px;
            border: 1px solid var(--gray-200);
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .page-header-badge i {
            color: var(--primary);
        }

        /* ============================================================
               CARDS
            ============================================================ */
        .main-card {
            background: #ffffff;
            border-radius: var(--radius-lg);
            border: 1px solid rgba(226, 232, 240, 0.6);
            box-shadow: var(--shadow);
            padding: 28px 32px;
            margin-bottom: 24px;
            transition: var(--transition);
        }

        .main-card:hover {
            box-shadow: var(--shadow-md);
        }

        .main-card.border-accent {
            border-left: 4px solid var(--primary);
        }

        .main-card.border-success {
            border-left: 4px solid var(--success);
        }

        .card-title {
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-title i {
            color: var(--primary);
            font-size: 1.1rem;
        }

        .card-title .badge-optional {
            font-size: 0.65rem;
            font-weight: 400;
            background: var(--gray-100);
            color: var(--gray-500);
            padding: 2px 10px;
            border-radius: 12px;
            margin-left: 4px;
        }

        /* ============================================================
               FORM ELEMENTS
            ============================================================ */
        .form-floating-custom {
            position: relative;
            margin-bottom: 4px;
        }

        .form-floating-custom .form-control,
        .form-floating-custom .form-select {
            border-radius: var(--radius-sm);
            border: 1.5px solid var(--gray-200);
            padding: 12px 16px;
            font-size: 0.9rem;
            color: var(--gray-800);
            background: #fff;
            transition: var(--transition);
            height: auto;
            line-height: 1.5;
            width: 100%;
            appearance: none;
            -webkit-appearance: none;
        }

        .form-floating-custom .form-control:focus,
        .form-floating-custom .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
            outline: none;
        }

        .form-floating-custom .form-control.is-invalid,
        .form-floating-custom .form-select.is-invalid {
            border-color: var(--danger);
            box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.08);
        }

        .form-floating-custom .form-control.is-invalid:focus,
        .form-floating-custom .form-select.is-invalid:focus {
            box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.15);
        }

        .form-floating-custom label {
            display: block;
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--gray-500);
            margin-bottom: 6px;
        }

        .form-floating-custom label .required-star {
            color: var(--danger);
            margin-left: 2px;
        }

        .form-floating-custom .form-select {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%2394a3b8' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
            padding-right: 40px;
        }

        .form-floating-custom .form-select option {
            padding: 6px;
        }

        .form-hint {
            font-size: 0.7rem;
            color: var(--gray-400);
            margin-top: 4px;
        }

        /* ============================================================
               BUTTONS
            ============================================================ */
        .btn {
            font-weight: 600;
            border-radius: var(--radius-sm);
            padding: 10px 24px;
            font-size: 0.875rem;
            transition: var(--transition);
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
        }

        .btn i {
            font-size: 0.9rem;
        }

        .btn-primary {
            background: var(--primary-gradient);
            color: #fff;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(79, 70, 229, 0.35);
            color: #fff;
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .btn-success {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: #fff;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }

        .btn-success:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.35);
            color: #fff;
        }

        .btn-outline-secondary {
            background: transparent;
            color: var(--gray-600);
            border: 1.5px solid var(--gray-300);
        }

        .btn-outline-secondary:hover {
            background: var(--gray-100);
            border-color: var(--gray-400);
            color: var(--gray-800);
        }

        .btn-dark {
            background: var(--gray-900);
            color: #fff;
            box-shadow: var(--shadow-sm);
        }

        .btn-dark:hover {
            background: var(--gray-800);
            transform: translateY(-1px);
            box-shadow: var(--shadow-md);
            color: #fff;
        }

        .btn-outline-danger {
            background: transparent;
            color: var(--danger);
            border: 1.5px solid #fca5a5;
        }

        .btn-outline-danger:hover {
            background: #fef2f2;
            border-color: var(--danger);
            color: var(--danger);
        }

        .btn-light-border {
            background: #fff;
            color: var(--gray-700);
            border: 1.5px solid var(--gray-200);
        }

        .btn-light-border:hover {
            background: var(--gray-50);
            border-color: var(--gray-300);
        }

        .btn-sm-custom {
            padding: 6px 14px;
            font-size: 0.8rem;
        }

        /* ============================================================
               STEP INDICATOR
            ============================================================ */
        .step-indicator {
            display: flex;
            align-items: center;
            gap: 0;
            margin-bottom: 28px;
            background: #fff;
            border-radius: var(--radius-lg);
            padding: 16px 24px;
            box-shadow: var(--shadow);
            border: 1px solid rgba(226, 232, 240, 0.6);
            flex-wrap: wrap;
        }

        .step-dot {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .step-dot .circle {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 700;
            flex-shrink: 0;
            transition: var(--transition);
        }

        .step-dot .circle.active {
            background: var(--primary-gradient);
            color: #fff;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.35);
        }

        .step-dot .circle.inactive {
            background: var(--gray-200);
            color: var(--gray-500);
        }

        .step-dot .circle.done {
            background: var(--success);
            color: #fff;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }

        .step-dot .step-label {
            font-size: 0.8rem;
            font-weight: 500;
            color: var(--gray-600);
            white-space: nowrap;
        }

        .step-dot .step-label.active-label {
            color: var(--gray-900);
            font-weight: 600;
        }

        .step-connector {
            flex: 1;
            height: 2px;
            background: var(--gray-200);
            margin: 0 8px;
            min-width: 20px;
            position: relative;
        }

        .step-connector.done {
            background: var(--success);
        }

        /* ============================================================
               STEP SECTIONS
            ============================================================ */
        .step-section {
            display: none;
            animation: fadeSlideUp 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .step-section.active {
            display: block;
        }

        @keyframes fadeSlideUp {
            from {
                opacity: 0;
                transform: translateY(16px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ============================================================
               RECAP BOX
            ============================================================ */
        .recap-box {
            background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 100%);
            border: 1px solid #a7f3d0;
            border-radius: var(--radius);
            padding: 20px 24px;
            transition: var(--transition);
        }

        .recap-box:hover {
            box-shadow: var(--shadow-sm);
        }

        .recap-item {
            display: flex;
            flex-direction: column;
        }

        .recap-item .label {
            font-size: 0.6rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--gray-500);
        }

        .recap-item .value {
            font-weight: 600;
            font-size: 0.95rem;
            color: var(--gray-900);
            margin-top: 2px;
        }

        .recap-item .value .badge-type {
            background: var(--gray-800);
            color: #fff;
            font-size: 0.7rem;
            padding: 3px 12px;
            border-radius: 12px;
            font-weight: 500;
        }

        .recap-item .value .badge-affaire {
            background: var(--gray-100);
            color: var(--gray-700);
            font-size: 0.8rem;
            padding: 4px 12px;
            border-radius: 6px;
            border: 1px solid var(--gray-200);
            font-weight: 500;
        }

        .recap-item .value .heures-number {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary);
            letter-spacing: -0.02em;
        }

        /* ============================================================
               TABLE STYLING
            ============================================================ */
        .table-wrapper {
            background: #fff;
            border: 1px solid var(--gray-200);
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
        }

        .table-wrapper:hover {
            box-shadow: var(--shadow-md);
        }

        .table-header-bar {
            padding: 12px 18px;
            background: var(--gray-50);
            border-bottom: 1px solid var(--gray-200);
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--gray-600);
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .table-header-bar i {
            color: var(--primary);
            font-size: 0.85rem;
        }

        .table-custom {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.85rem;
        }

        .table-custom thead th {
            background: var(--gray-50);
            color: var(--gray-600);
            font-weight: 600;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 12px 16px;
            border-bottom: 1.5px solid var(--gray-200);
            text-align: left;
        }

        .table-custom tbody td {
            padding: 12px 16px;
            border-bottom: 1px solid var(--gray-100);
            color: var(--gray-700);
            vertical-align: middle;
        }

        .table-custom tbody tr:last-child td {
            border-bottom: none;
        }

        .table-custom tbody tr {
            transition: var(--transition);
        }

        .table-custom tbody tr:hover {
            background: var(--gray-50);
        }

        .table-custom .badge-table {
            font-size: 0.7rem;
            font-weight: 500;
            padding: 4px 10px;
            border-radius: 6px;
            background: var(--gray-100);
            color: var(--gray-700);
            border: 1px solid var(--gray-200);
            display: inline-block;
        }

        .table-custom .badge-table.success-badge {
            background: var(--success-light);
            color: #065f46;
            border-color: #a7f3d0;
        }

        .table-custom .badge-table.primary-badge {
            background: #eef2ff;
            color: var(--primary-dark);
            border-color: #c7d2fe;
        }

        .table-custom .text-muted-small {
            font-size: 0.75rem;
            color: var(--gray-400);
        }

        /* ============================================================
               COLLAPSIBLE HEADER
            ============================================================ */
        .collapse-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 18px;
            background: #fff;
            border: 1px solid var(--gray-200);
            border-radius: var(--radius-sm);
            cursor: pointer;
            transition: var(--transition);
            margin-top: 8px;
            box-shadow: var(--shadow-sm);
        }

        .collapse-header:hover {
            background: var(--gray-50);
            border-color: var(--gray-300);
        }

        .collapse-header .left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .collapse-header .left i {
            color: var(--gray-400);
            font-size: 0.75rem;
            transition: var(--transition);
        }

        .collapse-header .left .month-label {
            font-weight: 600;
            font-size: 0.85rem;
            color: var(--gray-800);
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .collapse-header .right {
            font-size: 0.7rem;
            color: var(--gray-400);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .collapse-header .right i {
            font-size: 0.7rem;
        }

        .collapse-header[aria-expanded="true"] .left i {
            transform: rotate(180deg);
        }

        .collapse-body {
            margin-top: 4px;
        }

        /* ============================================================
               FILTER SECTION
            ============================================================ */
        .filter-section {
            background: #fff;
            border: 1px solid var(--gray-200);
            border-radius: var(--radius);
            padding: 18px 22px;
            box-shadow: var(--shadow-sm);
            margin-bottom: 24px;
            display: flex;
            align-items: flex-end;
            gap: 16px;
            flex-wrap: wrap;
        }

        .filter-section .filter-label {
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--gray-500);
            margin-bottom: 4px;
            display: block;
        }

        .filter-section .input-group-custom {
            display: flex;
            align-items: center;
            background: #fff;
            border: 1.5px solid var(--gray-200);
            border-radius: var(--radius-sm);
            transition: var(--transition);
            overflow: hidden;
        }

        .filter-section .input-group-custom:focus-within {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.08);
        }

        .filter-section .input-group-custom .input-group-text {
            background: transparent;
            border: none;
            color: var(--gray-400);
            padding: 0 0 0 14px;
            font-size: 0.85rem;
        }

        .filter-section .input-group-custom .form-control {
            border: none;
            padding: 10px 14px 10px 8px;
            font-size: 0.85rem;
            background: transparent;
            color: var(--gray-800);
            outline: none;
            width: 100%;
            min-width: 180px;
        }

        .filter-section .input-group-custom .form-control::placeholder {
            color: var(--gray-400);
        }

        .filter-actions {
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
        }

        /* ============================================================
               ALERT / SUCCESS
            ============================================================ */
        .alert-custom {
            background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
            border: 1px solid #a7f3d0;
            border-radius: var(--radius);
            padding: 16px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            box-shadow: var(--shadow-sm);
            margin-bottom: 24px;
        }

        .alert-custom .alert-content {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .alert-custom .alert-content i {
            color: var(--success);
            font-size: 1.2rem;
        }

        .alert-custom .alert-content .alert-text {
            font-weight: 500;
            color: #065f46;
            font-size: 0.9rem;
        }

        /* ============================================================
               EMPTY STATE
            ============================================================ */
        .empty-state {
            padding: 40px 20px;
            text-align: center;
            color: var(--gray-500);
        }

        .empty-state i {
            font-size: 2.5rem;
            color: var(--gray-300);
            margin-bottom: 12px;
            display: block;
        }

        .empty-state .empty-title {
            font-weight: 600;
            color: var(--gray-600);
            font-size: 0.95rem;
        }

        .empty-state .empty-sub {
            font-size: 0.8rem;
            color: var(--gray-400);
            margin-top: 4px;
        }

        /* ============================================================
               RESPONSIVE
            ============================================================ */
        @media (max-width: 992px) {
            .main-card {
                padding: 20px;
            }
            .page-header {
                padding: 16px 20px;
            }
            .page-title {
                font-size: 1.15rem;
            }
        }

        @media (max-width: 768px) {
            .detail-wrapper {
                padding: 16px 0 40px;
            }
            .container-custom {
                padding: 0 12px;
            }
            .main-card {
                padding: 16px;
                border-radius: var(--radius);
            }
            .page-header {
                flex-direction: column;
                align-items: flex-start;
                padding: 16px;
            }
            .page-header-left {
                width: 100%;
            }
            .page-header-badge {
                align-self: flex-start;
            }
            .step-indicator {
                padding: 12px 16px;
                gap: 4px;
            }
            .step-dot .step-label {
                display: none;
            }
            .step-connector {
                min-width: 12px;
            }
            .recap-box .row {
                gap: 8px;
            }
            .filter-section {
                flex-direction: column;
                align-items: stretch;
            }
            .filter-section .input-group-custom .form-control {
                min-width: unset;
            }
            .filter-actions {
                width: 100%;
            }
            .filter-actions .btn {
                flex: 1;
            }
            .table-custom {
                font-size: 0.78rem;
            }
            .table-custom thead th,
            .table-custom tbody td {
                padding: 8px 10px;
            }
            .table-header-bar {
                font-size: 0.7rem;
                padding: 10px 12px;
            }
            .collapse-header {
                padding: 10px 14px;
            }
            .collapse-header .left .month-label {
                font-size: 0.75rem;
            }
            .page-header-icon {
                width: 36px;
                height: 36px;
                font-size: 1rem;
            }
        }

        @media (max-width: 480px) {
            .main-card {
                padding: 12px;
            }
            .btn {
                padding: 8px 16px;
                font-size: 0.8rem;
            }
            .page-title {
                font-size: 1rem;
            }
            .recap-item .value .heures-number {
                font-size: 1.2rem;
            }
        }

        /* ============================================================
               UTILITY HELPERS
            ============================================================ */
        .text-truncate-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .gap-2 {
            gap: 8px;
        }
        .gap-3 {
            gap: 12px;
        }

        .fw-500 {
            font-weight: 500;
        }
        .fw-600 {
            font-weight: 600;
        }
        .fw-700 {
            font-weight: 700;
        }

        .text-muted-light {
            color: var(--gray-400);
        }

        .border-dash {
            border: 1px dashed var(--gray-300);
        }

        .bg-soft-primary {
            background: #eef2ff;
        }
        .bg-soft-success {
            background: #ecfdf5;
        }
        .bg-soft-warning {
            background: #fffbeb;
        }

        /* small fix for flatpickr */
        .flatpickr-calendar {
            font-family: 'Inter', system-ui, sans-serif !important;
            border-radius: var(--radius) !important;
            box-shadow: var(--shadow-lg) !important;
            border: 1px solid var(--gray-200) !important;
        }

        .flatpickr-day.selected {
            background: var(--primary) !important;
            border-color: var(--primary) !important;
        }

        .flatpickr-day.selected:hover {
            background: var(--primary-dark) !important;
            border-color: var(--primary-dark) !important;
        }

        .flatpickr-day.rangeEnd,
        .flatpickr-day.rangeStart {
            background: var(--primary) !important;
            border-color: var(--primary) !important;
        }

        .flatpickr-day.inRange {
            background: #eef2ff !important;
            border-color: #eef2ff !important;
            color: var(--gray-800) !important;
        }
    </style>
</head>
<body>

    <div class="detail-wrapper">
        <div class="container-custom">

            <!-- ============================================================
            PAGE HEADER
            ============================================================ -->
            <div class="page-header">
                <div class="page-header-left">
                    <div class="page-header-icon">
                        <i class="fas fa-pen-to-square"></i>
                    </div>
                    <div class="page-title-group">
                        <span class="page-title-label">Gestion des pointages</span>
                        <h1 class="page-title">Nouveau Pointage Ingénieur</h1>
                    </div>
                </div>
                <div class="page-header-badge">
                    <i class="fas fa-clock"></i>
                    <span>Saisie en cours</span>
                </div>
            </div>

            <!-- ============================================================
            SUCCESS ALERT
            ============================================================ -->
            @if(session('success'))
                <div class="alert-custom" id="alert-success">
                    <div class="alert-content">
                        <i class="fas fa-check-circle"></i>
                        <span class="alert-text">{{ session('success') }}</span>
                    </div>
                    <button type="button" class="btn btn-light-border btn-sm-custom" id="btn-nouveau-pointage">
                        <i class="fas fa-plus"></i> Nouveau Pointage
                    </button>
                </div>
            @endif

            <!-- ============================================================
            STEP INDICATOR
            ============================================================ -->
            <div class="step-indicator" id="stepIndicator">
                <div class="step-dot">
                    <span class="circle active" id="circleStep1">1</span>
                    <span class="step-label active-label" id="labelStep1">Informations</span>
                </div>
                <div class="step-connector" id="connector1"></div>
                <div class="step-dot">
                    <span class="circle inactive" id="circleStep2">2</span>
                    <span class="step-label" id="labelStep2">Récap &amp; Historique</span>
                </div>
            </div>

            <!-- ============================================================
            FORM
            ============================================================ -->
            <form action="{{ route('pointages.store') }}" method="POST" id="pointageForm">
                @csrf

                <!-- ==========================================================
                STEP 1
                ========================================================== -->
                <div class="step-section active" id="step1">
                    <div class="main-card border-accent">
                        <div class="card-title">
                            <i class="fas fa-user-cog"></i>
                            Informations &amp; Affectation
                            <span class="badge-optional">Étape 1/2</span>
                        </div>

                        <div class="row g-4">
                            <!-- Nom ingénieur -->
                            <div class="col-md-4">
                                <div class="form-floating-custom">
                                    <label for="ingenieur_name">
                                        <i class="fas fa-user me-1 text-primary" style="font-size:0.7rem;"></i>
                                        Nom de l'ingénieur
                                        <span class="required-star">*</span>
                                    </label>
                                    <input type="text" name="ingenieur_name" id="ingenieur_name"
                                    class="form-control" placeholder="Ex: Mohamed Amine"
                                    required autocomplete="off">
                                    <div class="form-hint">Nom complet de l'ingénieur</div>
                                </div>
                            </div>

                            <!-- Type ingénieur -->
                            <div class="col-md-4">
                                <div class="form-floating-custom">
                                    <label for="type_ingenieur">
                                        <i class="fas fa-briefcase me-1 text-primary" style="font-size:0.7rem;"></i>
                                        Type / Lieu
                                        <span class="required-star">*</span>
                                    </label>
                                    <select name="type_ingenieur" id="type_ingenieur" class="form-select" required>
                                        <option value="" selected disabled>Choisir un type…</option>
                                        <option value="BE">Bureau d'Études (BE)</option>
                                        <option value="chantier">Chantier</option>
                                        <option value="atelier">Atelier</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Spécialité BE (cachée par défaut) -->
                            <div class="col-md-4" id="be_specialty_container" style="display: none;">
                                <div class="form-floating-custom">
                                    <label for="specialite_be">
                                        <i class="fas fa-microchip me-1 text-primary" style="font-size:0.7rem;"></i>
                                        Spécialité BE
                                        <span class="required-star">*</span>
                                    </label>
                                    <select name="specialite_be" id="specialite_be" class="form-select">
                                        <option value="" selected disabled>Choisir la spécialité…</option>
                                        <option value="BE elect">BE Électrique</option>
                                        <option value="BE auto">BE Automatisme</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Affaire -->
                            <div class="col-md-4">
                                <div class="form-floating-custom">
                                    <label for="affaire_id">
                                        <i class="fas fa-folder-open me-1 text-primary" style="font-size:0.7rem;"></i>
                                        Affaire / Projet
                                        <span class="required-star">*</span>
                                    </label>
                                    <select name="affaire_id" id="affaire_id" class="form-select" required>
                                        <option value="" selected disabled>Sélectionner l'affaire…</option>
                                        @foreach($affaires as $affaire)
                                            <option value="{{ $affaire->id }}">{{ $affaire->code }} – {{ $affaire->nom }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Heures -->
                            <div class="col-md-4">
                                <div class="form-floating-custom">
                                    <label for="heures">
                                        <i class="fas fa-clock me-1 text-primary" style="font-size:0.7rem;"></i>
                                        Heures travaillées
                                        <span class="required-star">*</span>
                                    </label>
                                    <input type="number" name="heures" id="heures"
                                    class="form-control" min="0.5" step="0.5"
                                    placeholder="Ex: 8" required>
                                    <div class="form-hint">Pas de 0,5 h minimum</div>
                                </div>
                            </div>

                            <!-- Date -->
                            <div class="col-md-4">
                                <div class="form-floating-custom">
                                    <label for="date_pointage">
                                        <i class="fas fa-calendar-day me-1 text-primary" style="font-size:0.7rem;"></i>
                                        Date du pointage
                                        <span style="font-weight:400;text-transform:none;color:var(--gray-400);font-size:0.6rem;">(optionnel)</span>
                                    </label>
                                    <input type="date" name="date_pointage" id="date_pointage"
                                    class="form-control">
                                </div>
                            </div>
                        </div>

                        <div class="text-end mt-4 pt-2">
                            <button type="button" class="btn btn-primary px-5 py-2" id="btn-continuer">
                                Continuer <i class="fas fa-arrow-right ms-1"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- ==========================================================
                STEP 2
                ========================================================== -->
                <div class="step-section" id="step2">

                    <!-- Récapitulatif -->
                    <div class="main-card border-success">
                        <div class="card-title text-success">
                            <i class="fas fa-check-circle"></i>
                            Récapitulatif
                            <span class="badge-optional">Étape 2/2</span>
                        </div>

                        <div class="recap-box">
                            <div class="row g-3 align-items-center">
                                <div class="col-md-3">
                                    <div class="recap-item">
                                        <span class="label"><i class="fas fa-user me-1"></i> Ingénieur</span>
                                        <span class="value" id="recap-name">—</span>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="recap-item">
                                        <span class="label"><i class="fas fa-tag me-1"></i> Affectation</span>
                                        <span class="value"><span class="badge-type" id="recap-type">—</span></span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="recap-item">
                                        <span class="label"><i class="fas fa-folder me-1"></i> Affaire</span>
                                        <span class="value"><span class="badge-affaire" id="recap-affaire">—</span></span>
                                    </div>
                                </div>
                                <div class="col-md-2 text-md-end">
                                    <div class="recap-item">
                                        <span class="label"><i class="fas fa-hourglass-half me-1"></i> Heures</span>
                                        <span class="value"><span class="heures-number" id="recap-heures">0 h</span></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-4 pt-2 flex-wrap gap-3">
                            <button type="button" class="btn btn-outline-secondary px-4" id="btn-retour">
                                <i class="fas fa-arrow-left me-1"></i> Modifier
                            </button>
                            <button type="submit" class="btn btn-success px-5 py-2 shadow-sm">
                                <i class="fas fa-save me-1"></i> Confirmer &amp; Enregistrer
                            </button>
                        </div>
                    </div>

                    <!-- ==========================================================
                    FILTRE PÉRIODE
                    ========================================================== -->
                    <div class="filter-section">
                        <div style="flex:1;min-width:200px;">
                            <span class="filter-label"><i class="fas fa-calendar-alt me-1"></i> Filtrer par période</span>
                            <div class="input-group-custom">
                                <span class="input-group-text"><i class="fas fa-calendar-day"></i></span>
                                <input type="text" id="date_range_picker"
                                class="form-control"
                                placeholder="Du → Au"
                                readonly>
                            </div>
                            <input type="hidden" name="date_debut" id="filter_debut" value="{{ $dateDebut ?? '' }}">
                            <input type="hidden" name="date_fin" id="filter_fin" value="{{ $dateFin ?? '' }}">
                        </div>
                        <div class="filter-actions">
                            <button type="button" class="btn btn-dark" id="btn-filtrer">
                                <i class="fas fa-filter"></i> Appliquer
                            </button>
                            @if(isset($dateDebut) && $dateDebut || isset($dateFin) && $dateFin)
                                <button type="button" class="btn btn-outline-danger" id="btn-reset-filter" title="Réinitialiser">
                                    <i class="fas fa-times"></i>
                                </button>
                            @endif
                        </div>
                    </div>

                    <!-- ==========================================================
                    HISTORIQUE
                    ========================================================== -->
                    <div class="d-flex align-items-center mt-4 mb-3">
                        <h5 class="fw-bold mb-0 text-dark" style="font-size:0.95rem;">
                            <i class="fas fa-history me-2 text-secondary"></i>Historique des pointages
                        </h5>
                        <div class="flex-grow-1 ms-3">
                            <hr class="border-secondary-subtle opacity-25 my-0">
                        </div>
                    </div>

                    @if(empty($historiqueFinal))
                        <div class="main-card empty-state">
                            <i class="fas fa-inbox"></i>
                            <div class="empty-title">Aucun pointage trouvé</div>
                            <div class="empty-sub">Aucune saisie ne correspond à cet ingénieur pour le moment.</div>
                        </div>
                    @endif

                    @foreach($historiqueFinal as $bloc)
                        <!-- Bloc collapse -->
                        <div class="collapse-header" data-bs-toggle="collapse"
                        data-bs-target="#{{ $bloc['id_bloc'] }}"
                        aria-expanded="{{ $bloc['type'] == 'detail' ? 'true' : 'false' }}">
                        <div class="left">
                            <i class="fas fa-chevron-down"></i>
                            <span class="month-label">{{ $bloc['month_name'] }}</span>
                            @if($bloc['type'] == 'summary')
                                <span class="badge-table" style="font-size:0.6rem;background:#eef2ff;color:var(--primary-dark);border-color:#c7d2fe;">
                                    <i class="fas fa-layer-group me-1"></i> Résumé
                                </span>
                            @endif
                        </div>
                        <div class="right">
                            <i class="fas fa-eye"></i>
                            <span>{{ $bloc['type'] == 'summary' ? 'Cliquer pour étendre' : 'Détails' }}</span>
                        </div>
                    </div>

                    <div class="collapse {{ $bloc['type'] == 'detail' ? 'show' : '' }}"
                    id="{{ $bloc['id_bloc'] }}">
                    <div class="collapse-body">

                        <!-- Tableau résumé -->
                        <div class="table-wrapper mb-3">
                            <div class="table-header-bar">
                                <i class="fas fa-chart-pie"></i>
                                Résumé des heures cumulées ce mois
                            </div>
                            <table class="table-custom">
                                <thead>
                                    <tr>
                                        <th style="width:48px;">#</th>
                                        <th>Ingénieur</th>
                                        <th>Dernier rôle</th>
                                        <th class="text-center">Total heures</th>
                                        <th class="text-center">Dernière activité</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $countSummary = 1; @endphp
                                    @foreach($bloc['summary'] as $summary)
                                        <tr>
                                            <td class="text-muted">{{ $countSummary++ }}</td>
                                            <td class="fw-600 text-dark">{{ $summary['ingenieur_name'] }}</td>
                                            <td><span class="badge-table">{{ $summary['type_ingenieur'] }}</span></td>
                                            <td class="text-center fw-700 text-success">
                                                {{ number_format($summary['total_heures'], 2) }} h
                                            </td>
                                            <td class="text-center text-muted-small">
                                                {{ $summary['derniere_saisie'] }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Tableau détails -->
                        <div class="table-wrapper">
                            <div class="table-header-bar">
                                <i class="fas fa-list-ul"></i>
                                Détails des saisies
                            </div>
                            <table class="table-custom">
                                <thead>
                                    <tr>
                                        <th style="width:48px;">#</th>
                                        <th>Ingénieur</th>
                                        <th>Prestation</th>
                                        <th>Affaire</th>
                                        <th class="text-center">Heures</th>
                                        <th class="text-center">Date affectée</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($bloc['details'] as $index => $hist)
                                        <tr>
                                            <td class="text-muted">{{ $index + 1 }}</td>
                                            <td class="fw-500 text-dark">{{ $hist->ingenieur_name }}</td>
                                            <td>
                                                <span class="badge-table primary-badge">
                                                    {{ $hist->specialite_be ?? $hist->type_ingenieur }}
                                                </span>
                                            </td>
                                            <td><span class="badge-table">{{ $hist->affaire_code }}</span></td>
                                            <td class="text-center fw-700 text-primary">{{ $hist->heures }} h</td>
                                            <td class="text-center text-muted-small">
                                                {{ \Carbon\Carbon::parse($hist->date_pointage)->format('d/m/Y') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            @endforeach
        </div>
    </form>
</div>
</div>

<!-- ============================================================
SCRIPTS
============================================================ -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js">
</script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr">
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        // ---- ÉLÉMENTS ----
        const typeSelect = document.getElementById('type_ingenieur');
        const beContainer = document.getElementById('be_specialty_container');
        const specialiteBe = document.getElementById('specialite_be');

        const step1 = document.getElementById('step1');
        const step2 = document.getElementById('step2');
        const btnContinuer = document.getElementById('btn-continuer');
        const btnRetour = document.getElementById('btn-retour');

        const circle1 = document.getElementById('circleStep1');
        const circle2 = document.getElementById('circleStep2');
        const label1 = document.getElementById('labelStep1');
        const label2 = document.getElementById('labelStep2');
        const connector1 = document.getElementById('connector1');

        const recapName = document.getElementById('recap-name');
        const recapType = document.getElementById('recap-type');
        const recapAffaire = document.getElementById('recap-affaire');
        const recapHeures = document.getElementById('recap-heures');

        const form = document.getElementById('pointageForm');

        // ---- URL params + auto-open step2 si filtre ou success ----
        const urlParams = new URLSearchParams(window.location.search);
        const hasSuccess = @json(session()->has('last_pointage_id'));

        if (urlParams.has('date_debut') || urlParams.has('date_fin') || hasSuccess) {
            goToStep2(false);
        }

        // ---- Bouton "Nouveau Pointage" (reset) ----
        const btnNouveau = document.getElementById('btn-nouveau-pointage');
        if (btnNouveau) {
            btnNouveau.addEventListener('click', function() {
                form.reset();
                beContainer.style.display = 'none';
                specialiteBe.removeAttribute('required');
                specialiteBe.value = '';

                // reset date range picker
                if (rangePicker) {
                    rangePicker.clear();
                }
                document.getElementById('filter_debut').value = '';
                document.getElementById('filter_fin').value = '';

                goToStep1();

                const alertBox = btnNouveau.closest('.alert-custom');
                if (alertBox) alertBox.style.display = 'none';
            });
        }

        // ---- Affichage BE ----
        typeSelect.addEventListener('change', function() {
            if (this.value === 'BE') {
                beContainer.style.display = 'block';
                specialiteBe.setAttribute('required', 'required');
            } else {
                beContainer.style.display = 'none';
                specialiteBe.removeAttribute('required');
                specialiteBe.value = '';
            }
        });

        // ---- Continuer (Step1 → Step2) ----
        btnContinuer.addEventListener('click', function() {
            const inputs = step1.querySelectorAll('input[required], select[required]');
            let valid = true;
            inputs.forEach(input => {
                if (!input.value) {
                    input.classList.add('is-invalid');
                    valid = false;
                } else {
                    input.classList.remove('is-invalid');
                }
            });

            if (!valid) {
                // petite alerte douce
                const firstInvalid = step1.querySelector('.is-invalid');
                if (firstInvalid) firstInvalid.focus();
                return;
            }

            // Remplir le récap
            recapName.textContent = document.getElementById('ingenieur_name').value;

            const typeVal = typeSelect.value;
            let typeDisplay = typeVal;
            if (typeVal === 'BE') {
                const spec = specialiteBe.value || 'Spécialité non définie';
                typeDisplay = 'BE – ' + spec;
            }
            recapType.textContent = typeDisplay;

            const selectAff = document.getElementById('affaire_id');
            recapAffaire.textContent = selectAff.options[selectAff.selectedIndex]?.text || '—';

            const heuresVal = document.getElementById('heures').value || '0';
            recapHeures.textContent = heuresVal + ' h';

            goToStep2(true);
        });

        // ---- Retour (Step2 → Step1) ----
        btnRetour.addEventListener('click', function() {
            goToStep1();
        });

        // ---- Fonctions de navigation ----
        function goToStep1() {
            step1.classList.add('active');
            step2.classList.remove('active');
            circle1.className = 'circle active';
            circle2.className = 'circle inactive';
            label1.className = 'step-label active-label';
            label2.className = 'step-label';
            connector1.className = 'step-connector';
            // scroll en haut
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function goToStep2(animate = true) {
            step1.classList.remove('active');
            step2.classList.add('active');
            circle1.className = 'circle done';
            circle2.className = 'circle active';
            label1.className = 'step-label';
            label2.className = 'step-label active-label';
            connector1.className = 'step-connector done';
            if (animate) {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        }

        // ---- FLATPICKR (range) ----
        const debutInput = document.getElementById('filter_debut');
        const finInput = document.getElementById('filter_fin');
        let defaultDates = [];
        if (debutInput.value && finInput.value) {
            defaultDates = [debutInput.value, finInput.value];
        }

        const rangePicker = flatpickr("#date_range_picker", {
            mode: "range",
            dateFormat: "Y-m-d",
            altInput: true,
            altFormat: "d/m/Y",
            defaultDate: defaultDates,
            onChange: function(selectedDates, dateStr, instance) {
                if (selectedDates.length === 2) {
                    debutInput.value = instance.formatDate(selectedDates[0], "Y-m-d");
                    finInput.value = instance.formatDate(selectedDates[1], "Y-m-d");
                }
            }
        });

        // ---- Filtrer ----
        document.getElementById('btn-filtrer').addEventListener('click', function() {
            const debut = debutInput.value;
            const fin = finInput.value;
            if (!debut || !fin) {
                alert('Veuillez sélectionner une plage de dates complète (Du → Au).');
                return;
            }
            const currentUrl = new URL(window.location.href);
            currentUrl.searchParams.set('date_debut', debut);
            currentUrl.searchParams.set('date_fin', fin);
            window.location.href = currentUrl.toString();
        });

        // ---- Reset filtre ----
        const btnReset = document.getElementById('btn-reset-filter');
        if (btnReset) {
            btnReset.addEventListener('click', function() {
                window.location.href = window.location.pathname;
            });
        }

        // ---- Auto-focus sur premier champ invalide ----
        document.querySelectorAll('.form-control, .form-select').forEach(el => {
            el.addEventListener('blur', function() {
                if (this.hasAttribute('required') && !this.value) {
                    this.classList.add('is-invalid');
                } else {
                    this.classList.remove('is-invalid');
                }
            });
            el.addEventListener('input', function() {
                if (this.value) {
                    this.classList.remove('is-invalid');
                }
            });
            el.addEventListener('change', function() {
                if (this.value) {
                    this.classList.remove('is-invalid');
                }
            });
        });

    });
</script>

</body>
</html>