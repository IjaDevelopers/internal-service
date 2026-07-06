<?php
// This file contains the complete frontend HTML/CSS/JS.
// Output by the shortcode.
?>
<!-- ================================================================ -->
<!--  ICT SERVICE REQUEST PORTAL – Password-based Authentication      -->
<!-- ================================================================ -->

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
<link href="https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js">
</script>

<style>
    /* ===== ROOT VARIABLES (scoped to .ict-app) ===== */
    .ict-app {
        --primary: #6C9448;
        --primary-light: #8ab36a;
        --primary-dark: #4f6f34;
        --secondary: #f79220;
        --secondary-light: #f9a94a;
        --secondary-dark: #d67a0e;
        --bg: #f4f7f9;
        --card-bg: #ffffff;
        --text: #1a202c;
        --text-light: #4a5568;
        --text-muted: #a0aec0;
        --border: #e2e8f0;
        --shadow: 0 4px 24px rgba(0, 0, 0, 0.06);
        --radius: 16px;
        --radius-sm: 10px;
        --transition: 0.25s ease;
        --sidebar-width: 260px;
        --header-height: 70px;
        display: flex;
        min-height: 100vh;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        background: var(--bg);
        color: var(--text);
        overflow-x: hidden;
        position: relative;
    }

    /* ===== RESET & BASE ===== */
    .ict-app *,
    .ict-app *::before,
    .ict-app *::after {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }
    .ict-app ::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }
    .ict-app ::-webkit-scrollbar-track {
        background: var(--bg);
    }
    .ict-app ::-webkit-scrollbar-thumb {
        background: var(--primary-light);
        border-radius: 10px;
    }
    .ict-app ::-webkit-scrollbar-thumb:hover {
        background: var(--primary);
    }

    /* ===== LOGIN OVERLAY ===== */
    .ict-app .login-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(8px);
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1rem;
    }
    .ict-app .login-overlay.hidden {
        display: none;
    }
    .ict-app .login-box {
        background: white;
        max-width: 400px;
        width: 100%;
        padding: 2rem;
        border-radius: var(--radius);
        box-shadow: 0 20px 60px rgba(0,0,0,0.2);
    }
    .ict-app .login-box h2 {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        color: var(--text);
    }
    .ict-app .login-box p {
        color: var(--text-light);
        font-size: 0.9rem;
        margin-bottom: 1.5rem;
    }
    .ict-app .login-box .form-group {
        margin-bottom: 1rem;
    }
    .ict-app .login-box .btn {
        width: 100%;
        justify-content: center;
    }
    .ict-app .login-box .toggle-mode {
        text-align: center;
        margin-top: 1rem;
        font-size: 0.85rem;
        color: var(--text-light);
    }
    .ict-app .login-box .toggle-mode a {
        color: var(--primary);
        cursor: pointer;
        font-weight: 600;
    }
    .ict-app .login-box .toggle-mode a:hover {
        text-decoration: underline;
    }

    /* ===== SIDEBAR ===== */
    .ict-app .sidebar {
        width: var(--sidebar-width);
        height: 100vh;
        position: sticky;
        top: 0;
        flex-shrink: 0;
        background: var(--card-bg);
        border-right: 1px solid var(--border);
        display: flex;
        flex-direction: column;
        z-index: 1000;
        overflow-y: auto;
        padding-bottom: 20px;
        transition: transform var(--transition);
    }
    @media (max-width: 768px) {
        .ict-app .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            transform: translateX(-100%);
        }
        .ict-app .sidebar.open {
            transform: translateX(0);
        }
        .ict-app .main-content {
            margin-left: 0 !important;
        }
        .ict-app .top-header .left .menu-toggle {
            display: block !important;
        }
    }

    .ict-app .sidebar-brand {
        padding: 24px 24px 20px;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        gap: 14px;
        flex-shrink: 0;
    }
    .ict-app .sidebar-brand .logo-icon {
        width: 44px;
        height: 44px;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        border-radius: var(--radius-sm);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 22px;
        font-weight: 800;
        letter-spacing: -0.5px;
    }
    .ict-app .sidebar-brand .brand-text {
        display: flex;
        flex-direction: column;
    }
    .ict-app .sidebar-brand .brand-text .name {
        font-size: 18px;
        font-weight: 700;
        color: var(--text);
        line-height: 1.2;
    }
    .ict-app .sidebar-brand .brand-text .name span {
        color: var(--secondary);
    }
    .ict-app .sidebar-brand .brand-text .sub {
        font-size: 11px;
        font-weight: 500;
        color: var(--text-muted);
        letter-spacing: 0.3px;
        text-transform: uppercase;
    }

    .ict-app .sidebar-nav {
        padding: 16px 12px;
        flex: 1;
    }
    .ict-app .sidebar-nav .nav-label {
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--text-muted);
        padding: 0 12px 8px;
    }
    .ict-app .sidebar-nav a {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 12px 16px;
        border-radius: var(--radius-sm);
        color: var(--text-light);
        text-decoration: none;
        font-weight: 500;
        font-size: 14px;
        transition: all var(--transition);
        cursor: pointer;
        margin-bottom: 2px;
        position: relative;
    }
    .ict-app .sidebar-nav a i {
        width: 20px;
        font-size: 16px;
        text-align: center;
        color: var(--text-muted);
        transition: color var(--transition);
    }
    .ict-app .sidebar-nav a:hover {
        background: var(--bg);
        color: var(--text);
    }
    .ict-app .sidebar-nav a:hover i {
        color: var(--primary);
    }
    .ict-app .sidebar-nav a.active {
        background: var(--primary);
        color: #fff;
        box-shadow: 0 4px 12px rgba(108, 148, 72, 0.3);
    }
    .ict-app .sidebar-nav a.active i {
        color: #fff;
    }
    .ict-app .sidebar-nav a .badge {
        margin-left: auto;
        background: var(--secondary);
        color: #fff;
        font-size: 11px;
        font-weight: 600;
        padding: 2px 10px;
        border-radius: 20px;
    }

    .ict-app .sidebar-footer {
        padding: 16px 24px;
        border-top: 1px solid var(--border);
        font-size: 12px;
        color: var(--text-muted);
        text-align: center;
        flex-shrink: 0;
    }
    .ict-app .sidebar-footer strong {
        color: var(--primary);
    }

    /* ===== MAIN CONTENT ===== */
    .ict-app .main-content {
        flex: 1;
        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }

    /* ===== HEADER ===== */
    .ict-app .top-header {
        height: var(--header-height);
        background: var(--card-bg);
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 32px;
        position: sticky;
        top: 0;
        z-index: 100;
        backdrop-filter: blur(8px);
        background: rgba(255, 255, 255, 0.92);
        flex-shrink: 0;
    }
    .ict-app .top-header .left {
        display: flex;
        align-items: center;
        gap: 16px;
    }
    .ict-app .top-header .left .menu-toggle {
        display: none;
        background: none;
        border: none;
        font-size: 22px;
        color: var(--text);
        cursor: pointer;
        padding: 4px;
    }
    .ict-app .top-header .left h2 {
        font-size: 20px;
        font-weight: 700;
    }
    .ict-app .top-header .right {
        display: flex;
        align-items: center;
        gap: 18px;
    }
    .ict-app .top-header .right .date-display {
        font-size: 14px;
        color: var(--text-light);
        font-weight: 500;
    }
    .ict-app .top-header .right .user-badge {
        display: flex;
        align-items: center;
        gap: 10px;
        background: var(--bg);
        padding: 6px 14px 6px 10px;
        border-radius: 50px;
        font-weight: 500;
        font-size: 13px;
    }
    .ict-app .top-header .right .user-badge i {
        color: var(--primary);
        font-size: 18px;
    }
    .ict-app .top-header .right .logout-btn {
        background: none;
        border: none;
        color: var(--text-muted);
        cursor: pointer;
        font-size: 16px;
        transition: color var(--transition);
    }
    .ict-app .top-header .right .logout-btn:hover {
        color: #e53e3e;
    }

    /* ===== PAGE CONTENT ===== */
    .ict-app .page-content {
        padding: 28px 32px 40px;
        flex: 1;
    }
    .ict-app .page {
        display: none;
        animation: fadeUp 0.35s ease;
    }
    .ict-app .page.active {
        display: block;
    }
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(12px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* ===== DASHBOARD ===== */
    .ict-app .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 20px;
        margin-bottom: 32px;
    }
    .ict-app .stat-card {
        background: var(--card-bg);
        border-radius: var(--radius);
        padding: 20px 24px;
        box-shadow: var(--shadow);
        border: 1px solid var(--border);
        transition: all var(--transition);
        cursor: pointer;
    }
    .ict-app .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
    }
    .ict-app .stat-card .stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        margin-bottom: 12px;
    }
    .ict-app .stat-card .stat-icon.green { background: #e6f0e0; color: var(--primary); }
    .ict-app .stat-card .stat-icon.orange { background: #fef0e0; color: var(--secondary); }
    .ict-app .stat-card .stat-icon.blue { background: #e0edf9; color: #2b6cb0; }
    .ict-app .stat-card .stat-icon.red { background: #fde8e8; color: #c53030; }
    .ict-app .stat-card .stat-icon.purple { background: #ede0f9; color: #6b46c1; }
    .ict-app .stat-card .stat-number {
        font-size: 28px;
        font-weight: 800;
        line-height: 1.2;
    }
    .ict-app .stat-card .stat-label {
        font-size: 14px;
        color: var(--text-light);
        font-weight: 500;
    }

    .ict-app .dashboard-charts {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 24px;
        margin-bottom: 32px;
    }
    .ict-app .chart-box {
        background: var(--card-bg);
        border-radius: var(--radius);
        padding: 20px 24px;
        border: 1px solid var(--border);
        box-shadow: var(--shadow);
    }
    .ict-app .chart-box h4 {
        font-size: 15px;
        font-weight: 600;
        margin-bottom: 16px;
    }
    .ict-app .chart-box .chart-container {
        position: relative;
        height: 220px;
    }

    .ict-app .recent-requests {
        background: var(--card-bg);
        border-radius: var(--radius);
        padding: 20px 24px;
        border: 1px solid var(--border);
        box-shadow: var(--shadow);
    }
    .ict-app .recent-requests h4 {
        font-size: 15px;
        font-weight: 600;
        margin-bottom: 16px;
    }

    /* ===== FORM ===== */
    .ict-app .form-container {
        background: var(--card-bg);
        border-radius: var(--radius);
        padding: 32px 36px;
        border: 1px solid var(--border);
        box-shadow: var(--shadow);
        max-width: 820px;
    }
    .ict-app .form-container .form-title {
        font-size: 22px;
        font-weight: 700;
        margin-bottom: 6px;
    }
    .ict-app .form-container .form-subtitle {
        color: var(--text-light);
        font-size: 14px;
        margin-bottom: 28px;
    }
    .ict-app .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px 28px;
    }
    .ict-app .form-grid .full-width {
        grid-column: 1 / -1;
    }
    .ict-app .form-group {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .ict-app .form-group label {
        font-weight: 600;
        font-size: 13px;
        color: var(--text);
    }
    .ict-app .form-group label .required {
        color: #e53e3e;
        margin-left: 2px;
    }
    .ict-app .form-group input,
    .ict-app .form-group select,
    .ict-app .form-group textarea {
        padding: 10px 14px;
        border: 1.5px solid var(--border);
        border-radius: var(--radius-sm);
        font-family: inherit;
        font-size: 14px;
        transition: border var(--transition), box-shadow var(--transition);
        background: #fafbfc;
        color: var(--text);
        width: 100%;
    }
    .ict-app .form-group input:focus,
    .ict-app .form-group select:focus,
    .ict-app .form-group textarea:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(108, 148, 72, 0.15);
        background: #fff;
    }
    .ict-app .form-group textarea {
        resize: vertical;
        min-height: 70px;
    }
    .ict-app .form-group .helper {
        font-size: 12px;
        color: var(--text-muted);
    }
    .ict-app .form-actions {
        display: flex;
        gap: 14px;
        margin-top: 28px;
        padding-top: 24px;
        border-top: 1px solid var(--border);
        flex-wrap: wrap;
    }

    .ict-app .btn {
        padding: 10px 28px;
        border: none;
        border-radius: var(--radius-sm);
        font-family: inherit;
        font-weight: 600;
        font-size: 14px;
        cursor: pointer;
        transition: all var(--transition);
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .ict-app .btn-primary { background: var(--primary); color: #fff; }
    .ict-app .btn-primary:hover { background: var(--primary-dark); transform: translateY(-1px); box-shadow: 0 4px 14px rgba(108,148,72,0.3); }
    .ict-app .btn-secondary { background: var(--secondary); color: #fff; }
    .ict-app .btn-secondary:hover { background: var(--secondary-dark); transform: translateY(-1px); box-shadow: 0 4px 14px rgba(247,146,32,0.3); }
    .ict-app .btn-outline { background: transparent; color: var(--text-light); border: 1.5px solid var(--border); }
    .ict-app .btn-outline:hover { background: var(--bg); border-color: var(--text-muted); }
    .ict-app .btn-success { background: #38a169; color: #fff; }
    .ict-app .btn-success:hover { background: #2f855a; }
    .ict-app .btn-danger { background: #e53e3e; color: #fff; }
    .ict-app .btn-danger:hover { background: #c53030; }
    .ict-app .btn-sm { padding: 6px 16px; font-size: 12px; }
    .ict-app .btn-xs { padding: 4px 10px; font-size: 11px; }

    /* ===== TABLES ===== */
    .ict-app .table-wrapper {
        overflow-x: auto;
        margin-top: 8px;
    }
    .ict-app table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }
    .ict-app table thead th {
        background: var(--bg);
        padding: 12px 16px;
        text-align: left;
        font-weight: 600;
        color: var(--text-light);
        border-bottom: 2px solid var(--border);
        white-space: nowrap;
    }
    .ict-app table tbody td {
        padding: 12px 16px;
        border-bottom: 1px solid var(--border);
        vertical-align: middle;
    }
    .ict-app table tbody tr:hover {
        background: #f8fafc;
    }

    .ict-app .status-badge {
        display: inline-block;
        padding: 4px 14px;
        border-radius: 50px;
        font-size: 12px;
        font-weight: 600;
        text-align: center;
        min-width: 80px;
    }
    .ict-app .status-badge.pending { background: #fef3c7; color: #92400e; }
    .ict-app .status-badge.in-progress { background: #dbeafe; color: #1e40af; }
    .ict-app .status-badge.resolved { background: #d1fae5; color: #065f46; }
    .ict-app .status-badge.closed { background: #e5e7eb; color: #374151; }

    .ict-app .priority-badge {
        display: inline-block;
        padding: 2px 12px;
        border-radius: 50px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }
    .ict-app .priority-badge.critical { background: #fee2e2; color: #991b1b; }
    .ict-app .priority-badge.high { background: #fef3c7; color: #92400e; }
    .ict-app .priority-badge.medium { background: #dbeafe; color: #1e40af; }
    .ict-app .priority-badge.low { background: #e5e7eb; color: #374151; }

    .ict-app .feedback-text {
        max-width: 180px;
        font-size: 12px;
        color: var(--text-light);
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .ict-app .work-check { font-size: 16px; }
    .ict-app .work-check.yes { color: #38a169; }
    .ict-app .work-check.no { color: #e53e3e; }

    /* ===== REPORTS ===== */
    .ict-app .report-tabs {
        display: flex;
        gap: 4px;
        background: var(--bg);
        border-radius: var(--radius-sm);
        padding: 4px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }
    .ict-app .report-tabs button {
        padding: 10px 24px;
        border: none;
        background: transparent;
        border-radius: var(--radius-sm);
        font-family: inherit;
        font-weight: 600;
        font-size: 14px;
        color: var(--text-light);
        cursor: pointer;
        transition: all var(--transition);
    }
    .ict-app .report-tabs button.active {
        background: var(--card-bg);
        color: var(--text);
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    }
    .ict-app .report-tabs button:hover:not(.active) { color: var(--text); }

    .ict-app .report-panel {
        display: none;
        animation: fadeUp 0.3s ease;
    }
    .ict-app .report-panel.active { display: block; }

    .ict-app .report-summary {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .ict-app .report-summary .rs-item {
        background: var(--card-bg);
        padding: 14px 18px;
        border-radius: var(--radius-sm);
        border: 1px solid var(--border);
        text-align: center;
    }
    .ict-app .report-summary .rs-item .rs-number { font-size: 24px; font-weight: 800; }
    .ict-app .report-summary .rs-item .rs-label { font-size: 12px; color: var(--text-light); font-weight: 500; }

    .ict-app .report-filters {
        display: flex;
        gap: 16px;
        margin-bottom: 20px;
        flex-wrap: wrap;
        align-items: flex-end;
    }
    .ict-app .report-filters .form-group {
        flex: 0 0 auto;
        min-width: 160px;
    }
    .ict-app .report-filters .form-group label {
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        color: var(--text-muted);
    }
    .ict-app .report-filters .form-group input,
    .ict-app .report-filters .form-group select {
        padding: 8px 12px;
        font-size: 13px;
        background: #fff;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 992px) {
        .ict-app .dashboard-charts { grid-template-columns: 1fr; }
        .ict-app .form-grid { grid-template-columns: 1fr; }
        .ict-app .form-grid .full-width { grid-column: 1; }
    }
    @media (max-width: 768px) {
        .ict-app .top-header { padding: 0 16px; }
        .ict-app .page-content { padding: 16px; }
        .ict-app .form-container { padding: 20px; }
        .ict-app .stats-grid { grid-template-columns: 1fr 1fr; }
        .ict-app .top-header .right .date-display { display: none; }
        .ict-app .report-filters .form-group { flex: 1 1 100%; min-width: auto; }
        .ict-app .form-actions { flex-direction: column; }
        .ict-app .form-actions .btn { width: 100%; justify-content: center; }
    }
    @media (max-width: 480px) {
        .ict-app .stats-grid { grid-template-columns: 1fr; }
        .ict-app .top-header .right .user-badge span { display: none; }
        .ict-app .form-container { padding: 16px; }
        .ict-app .report-tabs button { flex: 1; text-align: center; font-size: 13px; padding: 8px 12px; }
    }

    /* ===== UTILITY ===== */
    .ict-app .text-center { text-align: center; }
    .ict-app .mt-16 { margin-top: 16px; }
    .ict-app .mb-16 { margin-bottom: 16px; }
    .ict-app .flex-between { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; }
    .ict-app .gap-8 { gap: 8px; }
    .ict-app .text-muted { color: var(--text-muted); }
    .ict-app .text-sm { font-size: 13px; }
    .ict-app .empty-state { padding: 40px 20px; text-align: center; color: var(--text-muted); }
    .ict-app .empty-state i { font-size: 48px; margin-bottom: 12px; opacity: 0.5; }
    .ict-app .empty-state h4 { color: var(--text); margin-bottom: 4px; }

    /* toast */
    .ict-app .toast {
        position: fixed;
        bottom: 30px;
        right: 30px;
        background: var(--text);
        color: #fff;
        padding: 14px 24px;
        border-radius: var(--radius-sm);
        font-weight: 500;
        font-size: 14px;
        box-shadow: 0 8px 32px rgba(0,0,0,0.18);
        transform: translateY(80px);
        opacity: 0;
        transition: all 0.4s ease;
        z-index: 9999;
        max-width: 380px;
    }
    .ict-app .toast.show { transform: translateY(0); opacity: 1; }
    .ict-app .toast.success { background: var(--primary); }
    .ict-app .toast.error { background: #e53e3e; }

    .ict-app .overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.25);
        z-index: 999;
    }
    .ict-app .overlay.show { display: block; }

    .ict-app .brand-accent {
        height: 4px;
        background: linear-gradient(90deg, var(--primary), var(--secondary), var(--primary));
        width: 100%;
    }

    /* print-friendly */
    @media print {
        .ict-app .sidebar, .ict-app .top-header, .ict-app .report-filters, .ict-app .form-actions, .ict-app .btn { display: none !important; }
        .ict-app .main-content { margin-left: 0 !important; }
        .ict-app .page-content { padding: 20px !important; }
        .ict-app .page { display: block !important; }
        .ict-app .report-panel { display: block !important; }
        .ict-app .chart-box .chart-container { height: 180px; }
    }
</style>

<!-- ===== APPLICATION WRAPPER ===== -->
<div class="ict-app" id="ictApp">

    <!-- ===== LOGIN OVERLAY ===== -->
    <div class="login-overlay" id="loginOverlay">
        <div class="login-box">
            <h2 id="loginTitle">🔐 Welcome Back</h2>
            <p id="loginSubtitle">Sign in with your User ID or Username and password.</p>
            <form id="loginForm" onsubmit="handleLogin(event)">
                <div class="form-group">
                    <label>User ID or Username</label>
                    <input type="text" id="loginUsername" placeholder="write username here" required />
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" id="loginPassword" placeholder="Enter your password" required />
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-sign-in-alt"></i> Sign In</button>
            </form>
            <form id="registerForm" onsubmit="handleRegister(event)" style="display:none;">
                <div class="form-group">
                    <label>User ID <span class="required">*</span></label>
                    <input type="text" id="regUserId" placeholder="e.g. dejene-001" required />
                </div>
                <div class="form-group">
                    <label>Username <span class="required">*</span></label>
                    <input type="text" id="regUsername" placeholder="Choose a username" required />
                </div>
                <div class="form-group">
                    <label>Full Name <span class="required">*</span></label>
                    <input type="text" id="regFullName" placeholder="Your full name" required />
                </div>
                <div class="form-group">
                    <label>Email <span class="required">*</span></label>
                    <input type="email" id="regEmail" placeholder="your@email.com" required />
                </div>
                <div class="form-group">
                    <label>Password <span class="required">*</span></label>
                    <input type="password" id="regPassword" placeholder="Choose a password" required />
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-user-plus"></i> Create Account</button>
            </form>
            <div class="toggle-mode">
                <span id="toggleText">Don't have an account?</span>
                <a id="toggleLink" onclick="toggleAuthMode()">Create one</a>
            </div>
        </div>
    </div>

    <!-- ===== OVERLAY ===== -->
    <div class="overlay" id="overlay"></div>

    <!-- ===== SIDEBAR ===== -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="logo-icon">SL</div>
            <div class="brand-text">
                <div class="name">Siinqee <span>Lease</span></div>
                <div class="sub">ICT Service Desk</div>
            </div>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-label">Main</div>
            <a class="active" data-page="dashboard" onclick="navigateTo('dashboard')">
                <i class="fas fa-th-large"></i> Dashboard
            </a>
            <a data-page="new-request" onclick="navigateTo('new-request')">
                <i class="fas fa-plus-circle"></i> New Request
            </a>
            <a data-page="all-requests" onclick="navigateTo('all-requests')">
                <i class="fas fa-list-ul"></i> All Requests
                <span class="badge" id="totalBadge">0</span>
            </a>

            <!-- Admin only -->
            <div class="nav-label" style="margin-top:16px;" id="adminNavLabel" style="display:none;">Admin</div>
            <a data-page="manage-users" onclick="navigateTo('manage-users')" id="navManageUsers" style="display:none;">
                <i class="fas fa-users"></i> Manage Users
            </a>
            <a data-page="manage-departments" onclick="navigateTo('manage-departments')" id="navManageDepts" style="display:none;">
                <i class="fas fa-building"></i> Departments
            </a>
            <a data-page="manage-positions" onclick="navigateTo('manage-positions')" id="navManagePositions" style="display:none;">
                <i class="fas fa-briefcase"></i> Job Positions
            </a>

            <div class="nav-label" style="margin-top:16px;">Reports</div>
            <a data-page="reports" onclick="navigateTo('reports')">
                <i class="fas fa-chart-bar"></i> Reports
            </a>
        </nav>

        <div class="sidebar-footer">
            &copy; 2026 <strong>Siinqee Lease</strong><br />
            v6.0 · ICT Service Portal
        </div>
    </aside>

    <!-- ===== MAIN ===== -->
    <div class="main-content">

        <!-- ===== HEADER ===== -->
        <header class="top-header">
            <div class="left">
                <button class="menu-toggle" onclick="toggleSidebar()" aria-label="Toggle sidebar">
                    <i class="fas fa-bars"></i>
                </button>
                <h2 id="pageTitle">Dashboard</h2>
            </div>
            <div class="right">
                <span class="date-display" id="headerDate"></span>
                <span class="user-badge" id="userBadge">
                    <i class="fas fa-user-circle"></i>
                    <span id="userName">Staff</span>
                </span>
                <button class="logout-btn" onclick="handleLogout()" title="Logout"><i class="fas fa-sign-out-alt"></i></button>
            </div>
        </header>

        <!-- ===== BRAND ACCENT ===== -->
        <div class="brand-accent"></div>

        <!-- ===== PAGE CONTENT ===== -->
        <div class="page-content">

            <!-- ==================== DASHBOARD ==================== -->
            <div class="page active" id="page-dashboard">
                <div class="stats-grid" id="statsGrid">
                    <div class="stat-card" onclick="navigateTo('all-requests', {status:'all'})">
                        <div class="stat-icon green"><i class="fas fa-ticket-alt"></i></div>
                        <div class="stat-number" id="statTotal">0</div>
                        <div class="stat-label">Total Requests</div>
                    </div>
                    <div class="stat-card" onclick="navigateTo('all-requests', {status:'Pending,In Progress'})">
                        <div class="stat-icon orange"><i class="fas fa-clock"></i></div>
                        <div class="stat-number" id="statPending">0</div>
                        <div class="stat-label">Pending / In Progress</div>
                    </div>
                    <div class="stat-card" onclick="navigateTo('all-requests', {status:'Resolved,Closed'})">
                        <div class="stat-icon blue"><i class="fas fa-check-circle"></i></div>
                        <div class="stat-number" id="statResolved">0</div>
                        <div class="stat-label">Resolved / Closed</div>
                    </div>
                    <div class="stat-card" onclick="navigateTo('all-requests', {date:'today'})">
                        <div class="stat-icon purple"><i class="fas fa-calendar-day"></i></div>
                        <div class="stat-number" id="statToday">0</div>
                        <div class="stat-label">Today's Requests</div>
                    </div>
                    <div class="stat-card" onclick="navigateTo('all-requests', {priority:'Critical'})">
                        <div class="stat-icon red"><i class="fas fa-exclamation-triangle"></i></div>
                        <div class="stat-number" id="statCritical">0</div>
                        <div class="stat-label">Critical Priority</div>
                    </div>
                </div>

                <div class="dashboard-charts">
                    <div class="chart-box">
                        <h4><i class="fas fa-chart-pie" style="color:var(--primary);margin-right:8px;"></i> Requests by Service Type</h4>
                        <div class="chart-container"><canvas id="serviceChart"></canvas></div>
                    </div>
                    <div class="chart-box">
                        <h4><i class="fas fa-chart-pie" style="color:var(--secondary);margin-right:8px;"></i> Requests by Department</h4>
                        <div class="chart-container"><canvas id="deptChart"></canvas></div>
                    </div>
                </div>

                <div class="recent-requests">
                    <div class="flex-between">
                        <h4><i class="fas fa-clock" style="color:var(--secondary);margin-right:8px;"></i> Recent Requests</h4>
                        <button class="btn btn-outline btn-sm" onclick="navigateTo('all-requests')">View All</button>
                    </div>
                    <div class="table-wrapper">
                        <table>
                            <thead><tr><th>#</th><th>Requester</th><th>Service</th><th>Dept</th><th>Priority</th><th>Status</th><th>Date</th></tr></thead>
                            <tbody id="recentTableBody"><tr><td colspan="7" class="text-center text-muted">No requests yet.</td></tr></tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- ==================== NEW REQUEST ==================== -->
            <div class="page" id="page-new-request">
                <div class="form-container">
                    <div class="form-title"><i class="fas fa-pen" style="color:var(--primary);margin-right:10px;"></i> New Service Request</div>
                    <div class="form-subtitle">Fill in the details below to submit an ICT service request.</div>
                    <form id="requestForm" onsubmit="submitRequest(event)">
                        <div class="form-grid">
                            <div class="form-group">
                                <label>Full Name <span class="required">*</span></label>
                                <input type="text" id="reqName" required />
                            </div>
                            <div class="form-group">
                                <label>Contact (Email / Phone) <span class="required">*</span></label>
                                <input type="text" id="reqContact" required />
                            </div>
                            <div class="form-group">
                                <label>Date <span class="required">*</span></label>
                                <input type="date" id="reqDate" required />
                            </div>
                            <div class="form-group">
                                <label>Time <span class="required">*</span></label>
                                <input type="time" id="reqTime" required />
                            </div>
                            <div class="form-group">
                                <label>Service Type <span class="required">*</span></label>
                                <select id="serviceType" required>
                                    <option value="">— Select —</option>
                                    <option value="Software Installation">Software Installation</option>
                                    <option value="Hardware Maintenance">Hardware Maintenance</option>
                                    <option value="Internet Access">Internet Access</option>
                                    <option value="VPN Access">VPN Access</option>
                                    <option value="LMS Issue">LMS Issue</option>
                                    <option value="Password Reset">Password Reset</option>
                                    <option value="Email Problem">Email Problem</option>
                                    <option value="Office Machine">Office Machine</option>
                                    <option value="Data Backup">Data Backup</option>
                                    <option value="Others">Others</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Department <span class="required">*</span></label>
                                <select id="department" required><option value="">— Select —</option></select>
                            </div>
                            <div class="form-group" id="assignedToGroup" style="display:none;">
                                <label>Assign to User</label>
                                <select id="assignedTo"><option value="">— Unassigned —</option></select>
                            </div>
                            <div class="form-group">
                                <label>Assigned Department (optional)</label>
                                <input type="text" id="assignedDepartment" placeholder="e.g. IT Support, HR" />
                            </div>
                            <div class="form-group">
                                <label>Priority <span class="required">*</span></label>
                                <select id="priority" required>
                                    <option value="Low">Low</option>
                                    <option value="Medium" selected>Medium</option>
                                    <option value="High">High</option>
                                    <option value="Critical">Critical</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Initial Status</label>
                                <select id="status">
                                    <option value="Pending">Pending</option>
                                    <option value="In Progress">In Progress</option>
                                    <option value="Resolved">Resolved</option>
                                    <option value="Closed">Closed</option>
                                </select>
                            </div>
                            <div class="form-group full-width">
                                <label>Purpose / Description <span class="required">*</span></label>
                                <textarea id="purpose" placeholder="Describe the issue or request in detail..." required></textarea>
                            </div>
                            <div class="form-group full-width">
                                <label>Was the work completed / fixed?</label>
                                <select id="isWorked">
                                    <option value="no">No</option>
                                    <option value="yes">Yes</option>
                                </select>
                                <span class="helper">Select "Yes" if the issue has been resolved.</span>
                            </div>
                            <div class="form-group full-width">
                                <label>Feedback from Requester</label>
                                <textarea id="feedback" placeholder="Any additional feedback or comments..." rows="2"></textarea>
                            </div>
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Submit Request</button>
                            <button type="reset" class="btn btn-outline"><i class="fas fa-undo"></i> Reset</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- ==================== ALL REQUESTS ==================== -->
            <div class="page" id="page-all-requests">
                <div class="flex-between mb-16">
                    <h3 style="font-size:20px;font-weight:700;"><i class="fas fa-list-ul" style="color:var(--primary);margin-right:10px;"></i> All Service Requests</h3>
                    <div style="display:flex;gap:10px;flex-wrap:wrap;">
                        <button class="btn btn-secondary btn-sm" onclick="exportCSV()"><i class="fas fa-file-csv"></i> Export CSV</button>
                        <button class="btn btn-outline btn-sm" onclick="navigateTo('new-request')"><i class="fas fa-plus"></i> New</button>
                    </div>
                </div>
                <div class="report-filters" style="margin-bottom:16px;">
                    <div class="form-group">
                        <label>Filter by Status</label>
                        <select id="filterStatusAll" onchange="renderAllRequests()">
                            <option value="all">All Statuses</option>
                            <option value="Pending">Pending</option>
                            <option value="In Progress">In Progress</option>
                            <option value="Resolved">Resolved</option>
                            <option value="Closed">Closed</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Filter by Service</label>
                        <select id="filterServiceAll" onchange="renderAllRequests()">
                            <option value="all">All Services</option>
                            <option value="Internet Access">Network Access Issue</option>
                            <option value="Software Installation">Software Installation</option>
                            <option value="Hardware Maintenance">Hardware Maintenance</option>
                            <option value="Software Maintenance">Software Maintenance</option>
                            <option value="MS Office">MS Office</option>
                            <option value="VPN Access">VPN Access</option>
                            <option value="LMS Issue">Lease Management System Issue</option>
                            <option value="Password Reset">Password Reset</option>
                            <option value="Email Problem">Email Problem</option>
                            <option value="Office Machine">Office Machine</option>
                            <option value="Data Backup">Data Backup</option>
                            <option value="Others">Others</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Search</label>
                        <input type="text" id="searchAll" placeholder="Name, contact..." oninput="renderAllRequests()" style="min-width:160px;" />
                    </div>
                </div>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr><th>#</th><th>Requester</th><th>Contact</th><th>Service</th><th>Dept</th><th>Priority</th><th>Status</th><th>Worked</th><th>Feedback</th><th>Date</th><th>Actions</th></tr>
                        </thead>
                        <tbody id="allRequestsBody"><tr><td colspan="11" class="text-center text-muted">No requests found.</td></tr></tbody>
                    </table>
                </div>
                <div class="text-muted text-sm mt-16" id="allCount">Showing 0 requests</div>
            </div>

            <!-- ==================== MANAGE USERS ==================== -->
            <div class="page" id="page-manage-users">
                <div class="flex-between mb-16">
                    <h3 style="font-size:20px;font-weight:700;margin:0;">
                        <i class="fas fa-users" style="color:var(--primary);margin-right:10px;"></i> Manage Users
                    </h3>
                    <button class="btn btn-primary btn-sm" onclick="showCreateUserForm()"><i class="fas fa-user-plus"></i> Create User</button>
                </div>
                <div class="table-wrapper">
                    <table>
                        <thead><tr><th>User ID</th><th>Username</th><th>Full Name</th><th>Email</th><th>Department</th><th>Position</th><th>Role</th><th>Status</th><th>Actions</th></tr></thead>
                        <tbody id="usersTableBody"><tr><td colspan="9" class="text-center text-muted">Loading...</td></tr></tbody>
                    </table>
                </div>
            </div>

            <!-- ==================== MANAGE DEPARTMENTS ==================== -->
            <div class="page" id="page-manage-departments">
                <div class="flex-between mb-16">
                    <h3 style="font-size:20px;font-weight:700;margin:0;">
                        <i class="fas fa-building" style="color:var(--secondary);margin-right:10px;"></i> Manage Departments
                    </h3>
                    <button class="btn btn-primary btn-sm" onclick="showDepartmentForm()"><i class="fas fa-plus"></i> Add Department</button>
                </div>
                <div class="table-wrapper">
                    <table>
                        <thead><tr><th>ID</th><th>Name</th><th>Head</th><th>Actions</th></tr></thead>
                        <tbody id="departmentsTableBody"><tr><td colspan="4" class="text-center text-muted">Loading...</td></tr></tbody>
                    </table>
                </div>
            </div>

            <!-- ==================== MANAGE POSITIONS ==================== -->
            <div class="page" id="page-manage-positions">
                <div class="flex-between mb-16">
                    <h3 style="font-size:20px;font-weight:700;margin:0;">
                        <i class="fas fa-briefcase" style="color:var(--secondary);margin-right:10px;"></i> Manage Job Positions
                    </h3>
                    <button class="btn btn-primary btn-sm" onclick="showPositionForm()"><i class="fas fa-plus"></i> Add Position</button>
                </div>
                <div class="table-wrapper">
                    <table>
                        <thead><tr><th>ID</th><th>Title</th><th>Department</th><th>Actions</th></tr></thead>
                        <tbody id="positionsTableBody"><tr><td colspan="4" class="text-center text-muted">Loading...</td></tr></tbody>
                    </table>
                </div>
            </div>

            <!-- ==================== REPORTS ==================== -->
            <div class="page" id="page-reports">
                <h3 style="font-size:20px;font-weight:700;margin-bottom:8px;">
                    <i class="fas fa-chart-bar" style="color:var(--secondary);margin-right:10px;"></i> Reports
                </h3>
                <p class="text-muted text-sm mb-16">View request statistics by daily, weekly, or monthly intervals.</p>
                <div class="report-tabs" id="reportTabs">
                    <button class="active" data-period="daily" onclick="switchReport('daily')">📅 Daily</button>
                    <button data-period="weekly" onclick="switchReport('weekly')">📆 Weekly</button>
                    <button data-period="monthly" onclick="switchReport('monthly')">📊 Monthly</button>
                </div>
                <div class="report-panel active" id="report-daily">
                    <div class="report-filters"><div class="form-group"><label>Select Date</label><input type="date" id="dailyDate" onchange="renderReport('daily')" /></div></div>
                    <div id="dailyReportContent"></div>
                </div>
                <div class="report-panel" id="report-weekly">
                    <div class="report-filters"><div class="form-group"><label>Week Start</label><input type="date" id="weeklyDate" onchange="renderReport('weekly')" /></div></div>
                    <div id="weeklyReportContent"></div>
                </div>
                <div class="report-panel" id="report-monthly">
                    <div class="report-filters"><div class="form-group"><label>Month</label><input type="month" id="monthlyDate" onchange="renderReport('monthly')" /></div></div>
                    <div id="monthlyReportContent"></div>
                </div>
            </div>

        </div><!-- /page-content -->
    </div><!-- /main-content -->

    <!-- ===== TOAST ===== -->
    <div class="toast" id="toast"></div>

</div><!-- /ict-app -->

<script>
    // ================================================================
    //  REST API CONFIG
    // ================================================================
    const API_BASE = '/wp-json/ict/v1';
    let currentUser = null;
    let usersList = [];
    let departmentsList = [];
    let positionsList = [];

    // ================================================================
    //  AUTH HELPERS
    // ================================================================
    function isAdmin() {
        return currentUser && currentUser.role === 'admin';
    }

    function isDepartmentHead() {
        return currentUser && currentUser.role === 'department_head';
    }

    function canEditRequest(request) {
        if (!currentUser) return false;
        if (isAdmin()) return true;
        if (isDepartmentHead() && currentUser.department_id) {
            const dept = departmentsList.find(d => d.id == currentUser.department_id);
            if (dept && dept.name === request.department) return true;
        }
        return request.requester_id === currentUser.id;
    }

    // ================================================================
    //  API CALLS
    // ================================================================
    async function apiFetch(endpoint, options = {}) {
        const headers = options.headers || {};
        delete headers.Authorization;
        const res = await fetch(API_BASE + endpoint, {
            ...options,
            credentials: 'include',
            headers: {
                'Content-Type': 'application/json',
                ...headers
            },
            body: options.body ? JSON.stringify(options.body) : undefined
        });
        if (!res.ok) {
            const err = await res.json().catch(() => ({ message: 'Request failed' }));
            throw new Error(err.message || 'Request failed');
        }
        return res.json();
    }

    // Auth
    async function login(loginValue, password) {
        const data = await apiFetch('/login', {
            method: 'POST',
            body: { user_id: loginValue, password: password }
        });
        return data.user;
    }

    async function register(userId, username, full_name, email, password) {
        return apiFetch('/register', {
            method: 'POST',
            body: { user_id: userId, username, password, full_name, email }
        });
    }

    // Requests (same as before)
    async function getRequests(filters = {}) {
        const params = new URLSearchParams(filters);
        return apiFetch('/requests?' + params.toString());
    }
    async function createRequest(reqData) {
        return apiFetch('/requests', { method: 'POST', body: reqData });
    }
    async function updateRequest(id, updates) {
        return apiFetch('/requests/' + id, { method: 'PUT', body: updates });
    }
    async function deleteRequest(id) {
        return apiFetch('/requests/' + id, { method: 'DELETE' });
    }
    async function resolveRequest(id) {
        return apiFetch('/requests/' + id + '/resolve', { method: 'PUT' });
    }

    // Users (admin)
    async function getUsers() {
        return apiFetch('/users');
    }
    async function updateUser(id, data) {
        return apiFetch('/users/' + id, { method: 'PUT', body: data });
    }
    async function deleteUser(id) {
        return apiFetch('/users/' + id, { method: 'DELETE' });
    }
    async function approveUser(id) {
        return apiFetch('/users/' + id + '/approve', { method: 'PUT' });
    }
    async function createUser(data) {
        return apiFetch('/users', { method: 'POST', body: data });
    }

    // Departments
    async function getDepartments() {
        return apiFetch('/departments');
    }
    async function createDepartment(data) {
        return apiFetch('/departments', { method: 'POST', body: data });
    }
    async function updateDepartment(id, data) {
        return apiFetch('/departments/' + id, { method: 'PUT', body: data });
    }
    async function deleteDepartment(id) {
        return apiFetch('/departments/' + id, { method: 'DELETE' });
    }

    // Positions
    async function getPositions() {
        return apiFetch('/positions');
    }
    async function createPosition(data) {
        return apiFetch('/positions', { method: 'POST', body: data });
    }
    async function updatePosition(id, data) {
        return apiFetch('/positions/' + id, { method: 'PUT', body: data });
    }
    async function deletePosition(id) {
        return apiFetch('/positions/' + id, { method: 'DELETE' });
    }

    // ================================================================
    //  UI HELPERS
    // ================================================================
    function showToast(msg, type = 'success') {
        const el = document.getElementById('toast');
        el.textContent = msg;
        el.className = 'toast ' + type;
        setTimeout(() => el.classList.add('show'), 10);
        setTimeout(() => el.classList.remove('show'), 3500);
    }

    function escHtml(str) {
        if (!str) return '';
        const div = document.createElement('div');
        div.textContent = str;
        return div.innerHTML;
    }

    function statusBadge(status) {
        const map = { 'Pending': 'pending', 'In Progress': 'in-progress', 'Resolved': 'resolved', 'Closed': 'closed' };
        const cls = map[status] || 'pending';
        return `<span class="status-badge ${cls}">${escHtml(status)}</span>`;
    }

    function priorityBadge(priority) {
        const cls = (priority || 'Low').toLowerCase();
        return `<span class="priority-badge ${cls}">${escHtml(priority)}</span>`;
    }

    function formatDate(d) {
        const dt = new Date(d);
        return dt.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
    }

    function formatTime(t) {
        if (!t) return '—';
        const parts = t.split(':');
        const h = parseInt(parts[0]);
        const m = parts[1] || '00';
        const ampm = h >= 12 ? 'PM' : 'AM';
        const h12 = h % 12 || 12;
        return `${h12}:${m} ${ampm}`;
    }

    function todayStr() {
        return new Date().toISOString().slice(0, 10);
    }

    function getWeekStart(dateStr) {
        const d = new Date(dateStr + 'T00:00:00');
        const day = d.getDay();
        const diff = d.getDate() - day + (day === 0 ? -6 : 1);
        d.setDate(diff);
        return d.toISOString().slice(0, 10);
    }

    function isSameDay(a, b) { return a.slice(0,10) === b.slice(0,10); }
    function isSameWeek(a, b) { return getWeekStart(a) === getWeekStart(b); }
    function isSameMonth(a, b) { return a.slice(0,7) === b.slice(0,7); }
    function addDays(dateStr, days) {
        const d = new Date(dateStr + 'T00:00:00');
        d.setDate(d.getDate() + days);
        return d.toISOString().slice(0, 10);
    }

    // ================================================================
    //  AUTH UI
    // ================================================================
    let isLoginMode = true;

    function toggleAuthMode() {
        isLoginMode = !isLoginMode;
        document.getElementById('loginForm').style.display = isLoginMode ? 'block' : 'none';
        document.getElementById('registerForm').style.display = isLoginMode ? 'none' : 'block';
        document.getElementById('loginTitle').textContent = isLoginMode ? '🔐 Welcome Back' : '📝 Create Account';
        document.getElementById('loginSubtitle').textContent = isLoginMode ? 'Sign in with your User ID or Username and password.' :
            'Register a new account. (Approval required for non-first users)';
        document.getElementById('toggleText').textContent = isLoginMode ? "Don't have an account?" :
            "Already have an account?";
        document.getElementById('toggleLink').textContent = isLoginMode ? 'Create one' : 'Sign in';
    }

    async function handleLogin(e) {
        e.preventDefault();
        const loginValue = document.getElementById('loginUsername').value.trim();
        const password = document.getElementById('loginPassword').value.trim();
        if (!loginValue || !password) {
            showToast('Please enter your User ID and password.', 'error');
            return;
        }
        try {
            const user = await login(loginValue, password);
            currentUser = user;
            document.getElementById('loginOverlay').classList.add('hidden');
            document.getElementById('userName').textContent = user.full_name || user.username;
            if (isAdmin()) {
                document.getElementById('userName').textContent += ' (Admin)';
                document.getElementById('adminNavLabel').style.display = 'block';
                document.getElementById('navManageUsers').style.display = 'flex';
                document.getElementById('navManageDepts').style.display = 'flex';
                document.getElementById('navManagePositions').style.display = 'flex';
                await loadUsers();
                await loadDepartments();
                await loadPositions();
            } else {
                document.getElementById('adminNavLabel').style.display = 'none';
                document.getElementById('navManageUsers').style.display = 'none';
                document.getElementById('navManageDepts').style.display = 'none';
                document.getElementById('navManagePositions').style.display = 'none';
            }
            initApp();
            showToast('Welcome back, ' + user.full_name + '!');
        } catch (err) {
            showToast('Login failed: ' + err.message, 'error');
        }
    }

    async function handleRegister(e) {
        e.preventDefault();
        const userId = document.getElementById('regUserId').value.trim();
        const username = document.getElementById('regUsername').value.trim();
        const full_name = document.getElementById('regFullName').value.trim();
        const email = document.getElementById('regEmail').value.trim();
        const password = document.getElementById('regPassword').value.trim();

        if (!userId || !username || !email || !password) {
            showToast('All fields are required.', 'error');
            return;
        }

        try {
            const result = await register(userId, username, full_name, email, password);
            if (result.status === 'pending') {
                showToast('Registration successful! Please wait for admin approval.', 'success');
            } else {
                showToast('Registration successful! You are now logged in as admin.', 'success');
            }
            toggleAuthMode();
            document.getElementById('loginUsername').value = userId;
            document.getElementById('loginPassword').value = '';
        } catch (err) {
            showToast('Registration failed: ' + err.message, 'error');
        }
    }

    function handleLogout() {
        currentUser = null;
        document.getElementById('loginOverlay').classList.remove('hidden');
        document.getElementById('adminNavLabel').style.display = 'none';
        document.getElementById('navManageUsers').style.display = 'none';
        document.getElementById('navManageDepts').style.display = 'none';
        document.getElementById('navManagePositions').style.display = 'none';
        showToast('Logged out.');
    }

    // ================================================================
    //  LOAD DEPARTMENTS & POSITIONS
    // ================================================================
    async function loadDepartments() {
        try {
            departmentsList = await getDepartments();
            const deptSelect = document.getElementById('department');
            deptSelect.innerHTML = '<option value="">— Select —</option>';
            departmentsList.forEach(d => {
                const opt = document.createElement('option');
                opt.value = d.name;
                opt.textContent = d.name;
                deptSelect.appendChild(opt);
            });
        } catch (e) { console.warn('Could not load departments:', e); }
    }

    async function loadPositions() {
        try {
            positionsList = await getPositions();
        } catch (e) { console.warn('Could not load positions:', e); }
    }

    async function loadUsers() {
        try {
            usersList = await getUsers();
            const select = document.getElementById('assignedTo');
            select.innerHTML = '<option value="">— Unassigned —</option>';
            usersList.forEach(u => {
                const opt = document.createElement('option');
                opt.value = u.id;
                opt.textContent = u.full_name + ' (' + u.username + ')';
                select.appendChild(opt);
            });
            document.getElementById('assignedToGroup').style.display = 'block';
            renderUsersTable();
        } catch (e) { console.warn('Could not load users:', e); }
    }

    // ================================================================
    //  NAVIGATION
    // ================================================================
    function navigateTo(page, params = {}) {
        document.querySelectorAll('.ict-app .page').forEach(p => p.classList.remove('active'));
        const target = document.getElementById('page-' + page);
        if (target) target.classList.add('active');

        document.querySelectorAll('.ict-app .sidebar-nav a').forEach(a => a.classList.remove('active'));
        const link = document.querySelector(`.ict-app .sidebar-nav a[data-page="${page}"]`);
        if (link) link.classList.add('active');

        const titles = { dashboard: 'Dashboard', 'new-request': 'New Request', 'all-requests': 'All Requests',
            'manage-users': 'Manage Users', 'manage-departments': 'Manage Departments',
            'manage-positions': 'Manage Job Positions', reports: 'Reports' };
        document.getElementById('pageTitle').textContent = titles[page] || page;

        document.getElementById('sidebar').classList.remove('open');
        document.getElementById('overlay').classList.remove('show');

        if (page === 'all-requests') {
            if (params.status) {
                const statuses = params.status.split(',');
                if (statuses.length === 1) {
                    document.getElementById('filterStatusAll').value = statuses[0];
                } else {
                    document.getElementById('filterStatusAll').value = 'all';
                }
            }
            renderAllRequests();
        }
        if (page === 'dashboard') renderDashboard();
        if (page === 'reports') {
            const activePeriod = document.querySelector('.ict-app .report-tabs .active');
            if (activePeriod) switchReport(activePeriod.dataset.period);
        }
        if (page === 'manage-users') renderUsersTable();
        if (page === 'manage-departments') renderDepartmentsTable();
        if (page === 'manage-positions') renderPositionsTable();
    }

    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        sidebar.classList.toggle('open');
        overlay.classList.toggle('show');
    }
    document.getElementById('overlay').addEventListener('click', toggleSidebar);

    // ================================================================
    //  DASHBOARD
    // ================================================================
    let serviceChartInstance = null;
    let deptChartInstance = null;

    function renderDashboard() {
        if (!currentUser) return;
        getRequests().then(requests => {
            const total = requests.length;
            const pending = requests.filter(r => r.status === 'Pending' || r.status === 'In Progress').length;
            const resolved = requests.filter(r => r.status === 'Resolved' || r.status === 'Closed').length;
            const today = requests.filter(r => isSameDay(r.date, todayStr())).length;
            const critical = requests.filter(r => r.priority === 'Critical').length;

            document.getElementById('statTotal').textContent = total;
            document.getElementById('statPending').textContent = pending;
            document.getElementById('statResolved').textContent = resolved;
            document.getElementById('statToday').textContent = today;
            document.getElementById('statCritical').textContent = critical;
            document.getElementById('totalBadge').textContent = total;

            const recent = requests.slice(0, 5);
            const tbody = document.getElementById('recentTableBody');
            if (recent.length === 0) {
                tbody.innerHTML = `<tr><td colspan="7" class="text-center text-muted">No requests yet.</td></tr>`;
            } else {
                tbody.innerHTML = recent.map((r, i) => `
                    <tr>
                        <td>${i+1}</td>
                        <td><strong>${escHtml(r.requester_name || 'Unknown')}</strong></td>
                        <td>${escHtml(r.service_type)}</td>
                        <td>${escHtml(r.department)}</td>
                        <td>${priorityBadge(r.priority)}</td>
                        <td>${statusBadge(r.status)}</td>
                        <td>${formatDate(r.date)}</td>
                    </tr>
                `).join('');
            }
            updateCharts(requests);
        }).catch(err => console.error('Dashboard error:', err));
    }

    function updateCharts(requests) {
        const serviceMap = {};
        const serviceList = ['Software Installation','Hardware Maintenance','Internet Access','VPN Access','LMS Issue','Password Reset','Email Problem','Office Machine','Data Backup','Others'];
        serviceList.forEach(s => serviceMap[s] = 0);
        requests.forEach(r => { if (serviceMap[r.service_type] !== undefined) serviceMap[r.service_type]++; });
        const svcLabels = Object.keys(serviceMap);
        const svcData = Object.values(serviceMap);

        const deptMap = {};
        const deptList = ['Human Capital & Facility','Finance','CRM','CEO Office','Procurement','PMD','Appraisal','Marketing','Lease Administration','Operations','Internal Audit','Customer Support','Other'];
        deptList.forEach(d => deptMap[d] = 0);
        requests.forEach(r => { if (deptMap[r.department] !== undefined) deptMap[r.department]++; });
        const deptLabels = Object.keys(deptMap);
        const deptData = Object.values(deptMap);

        const colors = ['#6C9448','#f79220','#2b6cb0','#38a169','#e53e3e','#6b46c1','#d69e2e','#2d3748','#9f7aea','#ed8936','#48bb78','#4299e1','#f56565'];

        const ctx1 = document.getElementById('serviceChart').getContext('2d');
        if (serviceChartInstance) serviceChartInstance.destroy();
        serviceChartInstance = new Chart(ctx1, {
            type: 'doughnut',
            data: { labels: svcLabels, datasets: [{ data: svcData, backgroundColor: colors.slice(0, svcLabels.length), borderWidth: 0 }] },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'right', labels: { boxWidth: 12, font: { size: 11 } } } }, cutout: '60%' }
        });

        const ctx2 = document.getElementById('deptChart').getContext('2d');
        if (deptChartInstance) deptChartInstance.destroy();
        deptChartInstance = new Chart(ctx2, {
            type: 'doughnut',
            data: { labels: deptLabels, datasets: [{ data: deptData, backgroundColor: colors.slice(0, deptLabels.length), borderWidth: 0 }] },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'right', labels: { boxWidth: 12, font: { size: 11 } } } }, cutout: '60%' }
        });
    }

    // ================================================================
    //  NEW REQUEST (unchanged)
    // ================================================================
    function setDefaultDateTime() {
        const now = new Date();
        document.getElementById('reqDate').value = now.toISOString().slice(0,10);
        document.getElementById('reqTime').value = now.toTimeString().slice(0,5);
    }

    function submitRequest(e) {
        e.preventDefault();
        const reqData = {
            requesterName: document.getElementById('reqName').value.trim(),
            requesterContact: document.getElementById('reqContact').value.trim(),
            date: document.getElementById('reqDate').value,
            time: document.getElementById('reqTime').value,
            service_type: document.getElementById('serviceType').value,
            department: document.getElementById('department').value,
            assigned_to_id: document.getElementById('assignedTo').value || null,
            assigned_department: document.getElementById('assignedDepartment').value.trim(),
            purpose: document.getElementById('purpose').value.trim(),
            priority: document.getElementById('priority').value,
            status: document.getElementById('status').value,
            feedback: document.getElementById('feedback').value.trim(),
        };
        if (!reqData.requesterName || !reqData.requesterContact || !reqData.date || !reqData.time ||
            !reqData.service_type || !reqData.department || !reqData.purpose) {
            showToast('Please fill in all required fields.', 'error');
            return;
        }
        createRequest(reqData).then(() => {
            showToast('✅ Service request submitted successfully!', 'success');
            document.getElementById('requestForm').reset();
            setDefaultDateTime();
            if (currentUser) {
                document.getElementById('reqName').value = currentUser.full_name || currentUser.username;
                document.getElementById('reqContact').value = currentUser.email || '';
            }
            navigateTo('dashboard');
        }).catch(err => showToast('Submission failed: ' + err.message, 'error'));
    }

    // ================================================================
    //  ALL REQUESTS (unchanged)
    // ================================================================
    function renderAllRequests() {
        if (!currentUser) return;
        const statusFilter = document.getElementById('filterStatusAll').value;
        const serviceFilter = document.getElementById('filterServiceAll').value;
        const search = document.getElementById('searchAll').value.toLowerCase().trim();
        const filters = {};
        if (statusFilter !== 'all') filters.status = statusFilter;
        if (serviceFilter !== 'all') filters.service = serviceFilter;
        if (search) filters.search = search;

        getRequests(filters).then(requests => {
            const tbody = document.getElementById('allRequestsBody');
            if (requests.length === 0) {
                tbody.innerHTML = `<tr><td colspan="11" class="text-center text-muted">No requests match your filters.</td></tr>`;
            } else {
                tbody.innerHTML = requests.map((r, i) => {
                    const canEdit = canEditRequest(r);
                    const canResolve = canEdit && r.status !== 'Resolved' && r.status !== 'Closed';
                    return `
                        <tr>
                            <td>${i+1}</td>
                            <td><strong>${escHtml(r.requester_name || 'Unknown')}</strong></td>
                            <td>${escHtml(r.requester_contact || '—')}</td>
                            <td>${escHtml(r.service_type)}</td>
                            <td>${escHtml(r.department)}</td>
                            <td>${priorityBadge(r.priority)}</td>
                            <td>${statusBadge(r.status)}</td>
                            <td class="work-check ${r.is_worked ? 'yes' : 'no'}">${r.is_worked ? '✅ Yes' : '❌ No'}</td>
                            <td><span class="feedback-text">${escHtml(r.feedback || '—')}</span></td>
                            <td>${formatDate(r.date)} ${r.time ? formatTime(r.time) : ''}</td>
                            <td>
                                ${canResolve ? `<button class="btn btn-success btn-xs" onclick="handleResolve(${r.id})"><i class="fas fa-check"></i> Resolve</button>` : ''}
                                ${isAdmin() ? `<button class="btn btn-danger btn-xs" onclick="handleDelete(${r.id})"><i class="fas fa-trash"></i></button>` : ''}
                            </td>
                        </tr>
                    `;
                }).join('');
            }
            document.getElementById('allCount').textContent = `Showing ${requests.length} requests`;
        }).catch(err => showToast('Error loading requests: ' + err.message, 'error'));
    }

    function handleResolve(id) {
        if (!confirm('Mark this request as resolved?')) return;
        resolveRequest(id).then(() => {
            showToast('✅ Request resolved.');
            renderAllRequests();
            renderDashboard();
        }).catch(err => showToast('Failed to resolve: ' + err.message, 'error'));
    }

    function handleDelete(id) {
        if (!confirm('Delete this request? (Admin only)')) return;
        deleteRequest(id).then(() => {
            showToast('🗑️ Request deleted.');
            renderAllRequests();
            renderDashboard();
        }).catch(err => showToast('Delete failed: ' + err.message, 'error'));
    }

    // ================================================================
    //  MANAGE USERS (admin)
    // ================================================================
    function renderUsersTable() {
        if (!isAdmin()) return;
        const tbody = document.getElementById('usersTableBody');
        if (!usersList.length) {
            tbody.innerHTML = `<tr><td colspan="9" class="text-center text-muted">No users found.</td></tr>`;
            return;
        }
        tbody.innerHTML = usersList.map(u => `
            <tr>
                <td>${escHtml(u.user_id)}</td>
                <td>${escHtml(u.username)}</td>
                <td>${escHtml(u.full_name)}</td>
                <td>${escHtml(u.email)}</td>
                <td>
                    <select onchange="updateUserField(${u.id}, 'department_id', this.value)">
                        <option value="">—</option>
                        ${departmentsList.map(d => `<option value="${d.id}" ${u.department_id == d.id ? 'selected' : ''}>${escHtml(d.name)}</option>`).join('')}
                    </select>
                </td>
                <td>
                    <select onchange="updateUserField(${u.id}, 'position_id', this.value)">
                        <option value="">—</option>
                        ${positionsList.map(p => `<option value="${p.id}" ${u.position_id == p.id ? 'selected' : ''}>${escHtml(p.title)}</option>`).join('')}
                    </select>
                </td>
                <td>
                    <select onchange="updateUserField(${u.id}, 'role', this.value)">
                        <option value="user" ${u.role==='user'?'selected':''}>User</option>
                        <option value="department_head" ${u.role==='department_head'?'selected':''}>Department Head</option>
                        <option value="admin" ${u.role==='admin'?'selected':''}>Admin</option>
                    </select>
                </td>
                <td>
                    ${u.status === 'approved' ? '✅ Approved' : `<span class="status-badge pending">Pending</span> <button class="btn btn-success btn-xs" onclick="approveUser(${u.id})">Approve</button>`}
                </td>
                <td>
                    <button class="btn btn-danger btn-xs" onclick="deleteUser(${u.id})"><i class="fas fa-trash"></i></button>
                </td>
            </tr>
        `).join('');
    }

    async function updateUserField(userId, field, value) {
        try {
            await updateUser(userId, { [field]: value });
            showToast('User updated.');
        } catch (e) {
            showToast('Error updating user: ' + e.message, 'error');
        }
    }

    async function approveUser(id) {
        try {
            await approveUser(id);
            showToast('User approved.');
            await loadUsers();
        } catch (e) {
            showToast('Error approving: ' + e.message, 'error');
        }
    }

    async function deleteUser(id) {
        if (!confirm('Delete this user?')) return;
        try {
            await deleteUser(id);
            showToast('User deleted.');
            await loadUsers();
        } catch (e) {
            showToast('Error deleting: ' + e.message, 'error');
        }
    }

    function showCreateUserForm() {
        const user_id = prompt('Enter User ID:');
        if (!user_id) return;
        const username = prompt('Enter Username:');
        if (!username) return;
        const password = prompt('Enter Password:');
        if (!password) return;
        const full_name = prompt('Enter Full Name:');
        if (!full_name) return;
        const email = prompt('Enter Email:');
        if (!email) return;
        const role = prompt('Enter Role (user, department_head, admin):', 'user');
        const deptId = prompt('Enter Department ID (numeric, or 0 for none):', '0');
        const posId = prompt('Enter Position ID (numeric, or 0 for none):', '0');

        createUser({
            user_id, username, password, full_name, email,
            role: role || 'user',
            department_id: parseInt(deptId) || 0,
            position_id: parseInt(posId) || 0,
            status: 'approved'
        }).then(() => {
            showToast('User created successfully.');
            loadUsers(); // refresh list
        }).catch(err => showToast('Error creating user: ' + err.message, 'error'));
    }

    // ================================================================
    //  MANAGE DEPARTMENTS (admin)
    // ================================================================
    function renderDepartmentsTable() {
        if (!isAdmin()) return;
        const tbody = document.getElementById('departmentsTableBody');
        if (!departmentsList.length) {
            tbody.innerHTML = `<tr><td colspan="4" class="text-center text-muted">No departments.</td></tr>`;
            return;
        }
        tbody.innerHTML = departmentsList.map(d => `
            <tr>
                <td>${d.id}</td>
                <td><input type="text" value="${escHtml(d.name)}" data-deptid="${d.id}" onchange="updateDepartment(${d.id}, 'name', this.value)" /></td>
                <td>
                    <select onchange="updateDepartment(${d.id}, 'head_user_id', this.value)">
                        <option value="">— No head —</option>
                        ${usersList.filter(u => u.status === 'approved').map(u => `<option value="${u.id}" ${d.head_user_id == u.id ? 'selected' : ''}>${escHtml(u.full_name)}</option>`).join('')}
                    </select>
                </td>
                <td>
                    <button class="btn btn-danger btn-xs" onclick="deleteDepartment(${d.id})"><i class="fas fa-trash"></i></button>
                </td>
            </tr>
        `).join('');
    }

    async function updateDepartment(id, field, value) {
        try {
            await updateDepartment(id, { [field]: value });
            showToast('Department updated.');
            await loadDepartments();
            renderDepartmentsTable();
        } catch (e) {
            showToast('Error updating department: ' + e.message, 'error');
        }
    }

    async function deleteDepartment(id) {
        if (!confirm('Delete this department?')) return;
        try {
            await deleteDepartment(id);
            showToast('Department deleted.');
            await loadDepartments();
            renderDepartmentsTable();
        } catch (e) {
            showToast('Error deleting: ' + e.message, 'error');
        }
    }

    function showDepartmentForm() {
        const name = prompt('Enter new department name:');
        if (!name) return;
        createDepartment({ name }).then(() => {
            showToast('Department created.');
            loadDepartments().then(renderDepartmentsTable);
        }).catch(e => showToast('Error: ' + e.message, 'error'));
    }

    // ================================================================
    //  MANAGE POSITIONS (admin)
    // ================================================================
    function renderPositionsTable() {
        if (!isAdmin()) return;
        const tbody = document.getElementById('positionsTableBody');
        if (!positionsList.length) {
            tbody.innerHTML = `<tr><td colspan="4" class="text-center text-muted">No positions.</td></tr>`;
            return;
        }
        tbody.innerHTML = positionsList.map(p => `
            <tr>
                <td>${p.id}</td>
                <td><input type="text" value="${escHtml(p.title)}" data-posid="${p.id}" onchange="updatePosition(${p.id}, 'title', this.value)" /></td>
                <td>
                    <select onchange="updatePosition(${p.id}, 'department_id', this.value)">
                        ${departmentsList.map(d => `<option value="${d.id}" ${p.department_id == d.id ? 'selected' : ''}>${escHtml(d.name)}</option>`).join('')}
                    </select>
                </td>
                <td>
                    <button class="btn btn-danger btn-xs" onclick="deletePosition(${p.id})"><i class="fas fa-trash"></i></button>
                </td>
            </tr>
        `).join('');
    }

    async function updatePosition(id, field, value) {
        try {
            await updatePosition(id, { [field]: value });
            showToast('Position updated.');
            await loadPositions();
            renderPositionsTable();
        } catch (e) {
            showToast('Error updating position: ' + e.message, 'error');
        }
    }

    async function deletePosition(id) {
        if (!confirm('Delete this position?')) return;
        try {
            await deletePosition(id);
            showToast('Position deleted.');
            await loadPositions();
            renderPositionsTable();
        } catch (e) {
            showToast('Error deleting: ' + e.message, 'error');
        }
    }

    function showPositionForm() {
        const title = prompt('Enter job title:');
        if (!title) return;
        const deptId = prompt('Enter department ID (numeric):');
        if (!deptId) return;
        createPosition({ title, department_id: parseInt(deptId) }).then(() => {
            showToast('Position created.');
            loadPositions().then(renderPositionsTable);
        }).catch(e => showToast('Error: ' + e.message, 'error'));
    }

    // ================================================================
    //  EXPORT CSV (unchanged)
    // ================================================================
    function exportCSV() {
        getRequests().then(requests => {
            if (requests.length === 0) return showToast('No data to export.', 'error');
            const headers = ['ID','Requester','Contact','Date','Time','Service','Department','Purpose','Priority','Status','Worked','Feedback','Created'];
            const rows = requests.map(r => [
                r.id, r.requester_name, r.requester_contact, r.date, r.time, r.service_type,
                r.department, `"${(r.purpose||'').replace(/"/g,'""')}"`, r.priority, r.status,
                r.is_worked ? 'Yes' : 'No', `"${(r.feedback||'').replace(/"/g,'""')}"`,
                new Date(r.created_at).toISOString()
            ]);
            let csv = headers.join(',') + '\n' + rows.map(row => row.join(',')).join('\n');
            const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
            const link = document.createElement('a');
            link.href = URL.createObjectURL(blob);
            link.download = `siinqee_requests_${todayStr()}.csv`;
            link.click();
            showToast('📥 CSV exported successfully!');
        }).catch(err => showToast('Export failed: ' + err.message, 'error'));
    }

    // ================================================================
    //  REPORTS (unchanged)
    // ================================================================
    function switchReport(period) {
        document.querySelectorAll('.ict-app .report-tabs button').forEach(b => b.classList.remove('active'));
        document.querySelector(`.ict-app .report-tabs button[data-period="${period}"]`).classList.add('active');
        document.querySelectorAll('.ict-app .report-panel').forEach(p => p.classList.remove('active'));
        document.getElementById('report-' + period).classList.add('active');
        renderReport(period);
    }

    function renderReport(period) {
        if (!currentUser) return;
        getRequests().then(requests => {
            let panelId, data, title;
            if (period === 'daily') {
                const el = document.getElementById('dailyDate');
                if (!el.value) el.value = todayStr();
                data = requests.filter(r => isSameDay(r.date, el.value));
                panelId = 'dailyReportContent';
                title = `📅 Daily Report — ${formatDate(el.value)}`;
            } else if (period === 'weekly') {
                const el = document.getElementById('weeklyDate');
                if (!el.value) el.value = getWeekStart(todayStr());
                const weekStart = getWeekStart(el.value);
                data = requests.filter(r => isSameWeek(r.date, weekStart));
                panelId = 'weeklyReportContent';
                title = `📆 Weekly Report — ${formatDate(weekStart)} to ${formatDate(addDays(weekStart,6))}`;
            } else if (period === 'monthly') {
                const el = document.getElementById('monthlyDate');
                if (!el.value) el.value = todayStr().slice(0,7);
                data = requests.filter(r => isSameMonth(r.date, el.value));
                panelId = 'monthlyReportContent';
                const monthName = new Date(el.value + '-01').toLocaleString('en-US', { month: 'long', year: 'numeric' });
                title = `📊 Monthly Report — ${monthName}`;
            }
            renderReportPanel(panelId, data, title);
        }).catch(err => showToast('Report error: ' + err.message, 'error'));
    }

    function renderReportPanel(containerId, data, title) {
        const container = document.getElementById(containerId);
        const total = data.length;
        const pending = data.filter(r => r.status === 'Pending' || r.status === 'In Progress').length;
        const resolved = data.filter(r => r.status === 'Resolved' || r.status === 'Closed').length;
        const worked = data.filter(r => r.is_worked).length;
        const feedbackGiven = data.filter(r => r.feedback && r.feedback.trim().length > 0).length;

        const svcCount = {};
        data.forEach(r => { svcCount[r.service_type] = (svcCount[r.service_type] || 0) + 1; });
        const svcTop = Object.entries(svcCount).sort((a,b) => b[1]-a[1]).slice(0,5);

        const deptCount = {};
        data.forEach(r => { deptCount[r.department] = (deptCount[r.department] || 0) + 1; });
        const deptTop = Object.entries(deptCount).sort((a,b) => b[1]-a[1]).slice(0,5);

        let html = `
            <div class="report-summary">
                <div class="rs-item"><div class="rs-number" style="color:var(--primary);">${total}</div><div class="rs-label">Total Requests</div></div>
                <div class="rs-item"><div class="rs-number" style="color:var(--secondary);">${pending}</div><div class="rs-label">Pending / In Progress</div></div>
                <div class="rs-item"><div class="rs-number" style="color:#2b6cb0;">${resolved}</div><div class="rs-label">Resolved / Closed</div></div>
                <div class="rs-item"><div class="rs-number" style="color:#38a169;">${worked}</div><div class="rs-label">Worked / Fixed</div></div>
                <div class="rs-item"><div class="rs-number" style="color:#6b46c1;">${feedbackGiven}</div><div class="rs-label">With Feedback</div></div>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px;">
                <div class="chart-box"><h4>Top Service Types</h4>
                    ${svcTop.length ? svcTop.map(([k,v]) => `<div style="display:flex;justify-content:space-between;padding:4px 0;border-bottom:1px solid var(--border);font-size:13px;"><span>${escHtml(k)}</span><strong>${v}</strong></div>`).join('') : '<p class="text-muted text-sm">No data</p>'}
                </div>
                <div class="chart-box"><h4>Top Departments</h4>
                    ${deptTop.length ? deptTop.map(([k,v]) => `<div style="display:flex;justify-content:space-between;padding:4px 0;border-bottom:1px solid var(--border);font-size:13px;"><span>${escHtml(k)}</span><strong>${v}</strong></div>`).join('') : '<p class="text-muted text-sm">No data</p>'}
                </div>
            </div>
            <div class="recent-requests">
                <h4>📋 Requests in this period</h4>
                <div class="table-wrapper">
                    <table>
                        <thead><tr><th>#</th><th>Requester</th><th>Service</th><th>Dept</th><th>Priority</th><th>Status</th><th>Worked</th></tr></thead>
                        <tbody>
                            ${data.length === 0 ? '<tr><td colspan="7" class="text-center text-muted">No requests in this period.</td></tr>' :
                            data.map((r,i) => `
                                <tr>
                                    <td>${i+1}</td>
                                    <td>${escHtml(r.requester_name || 'Unknown')}</td>
                                    <td>${escHtml(r.service_type)}</td>
                                    <td>${escHtml(r.department)}</td>
                                    <td>${priorityBadge(r.priority)}</td>
                                    <td>${statusBadge(r.status)}</td>
                                    <td class="work-check ${r.is_worked ? 'yes' : 'no'}">${r.is_worked ? '✅' : '❌'}</td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table>
                </div>
            </div>
        `;
        container.innerHTML = html;
    }

    // ================================================================
    //  INIT
    // ================================================================
    function initApp() {
        if (!currentUser) {
            document.getElementById('loginOverlay').classList.remove('hidden');
            return;
        }
        document.getElementById('loginOverlay').classList.add('hidden');

        document.getElementById('reqName').value = currentUser.full_name || currentUser.username;
        document.getElementById('reqContact').value = currentUser.email || '';

        setDefaultDateTime();
        document.getElementById('headerDate').textContent = new Date().toLocaleDateString('en-US', {
            weekday: 'short', month: 'short', day: 'numeric', year: 'numeric'
        });
        document.getElementById('weeklyDate').value = getWeekStart(todayStr());
        document.getElementById('monthlyDate').value = todayStr().slice(0,7);
        document.getElementById('dailyDate').value = todayStr();

        if (isAdmin()) {
            loadUsers();
            loadDepartments();
            loadPositions();
        }

        renderDashboard();
        renderAllRequests();
        setTimeout(() => switchReport('daily'), 200);
    }

    // ================================================================
    //  STARTUP – show login
    // ================================================================
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('loginOverlay').classList.remove('hidden');
        console.log('ICT Portal loaded. API_BASE =', API_BASE);
    });
</script>