@extends('layouts.app')

@section('content')



<style>
    :root {
        --primary: #aec736;
        --primary-dark: #8fa82b;
        --primary-light: #c5dc5f;
        --secondary: #1e293b;
        --bg-main: #f8fafc;
        --bg-card: #ffffff;
        --text-primary: #0f172a;
        --text-secondary: #64748b;
        --border: #e2e8f0;
        --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        --radius: 12px;
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    body.dark-mode {
        --bg-main: #0f172a;
        --bg-card: #1e293b;
        --text-primary: #f1f5f9;
        --text-secondary: #94a3b8;
        --border: #334155;
        --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.3);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.5);
        --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.7);
    }

    .contacts-container {
        padding: 32px;
        background: var(--bg-main);
        min-height: 100vh;
    }

    .page-header {
        margin-bottom: 32px;
    }

    .page-header h2 {
        font-size: 28px;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0;
        letter-spacing: -0.5px;
    }

    .breadcrumb {
        background: none;
        padding: 0;
        margin-bottom: 8px;
    }

    .breadcrumb-item a {
        color: var(--primary);
        text-decoration: none;
        font-weight: 500;
        transition: var(--transition);
    }

    .breadcrumb-item a:hover {
        color: var(--primary-dark);
    }

    .breadcrumb-item.active {
        color: var(--text-secondary);
    }

    .action-buttons {
        display: flex;
        gap: 12px;
    }

    .btn-primary-custom {
        background: var(--primary);
        border: none;
        color: white;
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 600;
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-primary-custom:hover {
        background: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: var(--shadow-lg);
        color: white;
    }

    .btn-secondary-custom {
        background: var(--secondary);
        border: none;
        color: white;
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 600;
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-secondary-custom:hover {
        background: #0f172a;
        transform: translateY(-2px);
        box-shadow: var(--shadow-lg);
        color: white;
    }

    .search-filter-card {
        background: var(--bg-card);
        border-radius: var(--radius);
        padding: 24px;
        border: 1px solid var(--border);
        margin-bottom: 24px;
    }

    .search-input-wrapper {
        position: relative;
    }

    .search-input-wrapper input {
        padding-left: 48px;
        height: 48px;
        border-radius: 10px;
        border: 1px solid var(--border);
        transition: var(--transition);
        background: var(--bg-card);
        color: var(--text-primary);
    }

    .search-input-wrapper input:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(174, 199, 54, 0.1);
        outline: none;
        background: var(--bg-card);
    }

    .search-input-wrapper .search-icon {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-secondary);
    }

    .mobile-search-btn {
        display: none;
        width: 44px;
        height: 44px;
        border-radius: 10px;
        background: var(--primary);
        border: none;
        color: white;
        align-items: center;
        justify-content: center;
        transition: var(--transition);
    }

    .mobile-search-btn:hover {
        background: var(--primary-dark);
        transform: translateY(-2px);
    }

    .mobile-search-btn i {
        font-size: 18px;
    }

    .filter-select {
        height: 48px;
        border-radius: 10px;
        border: 1px solid var(--border);
        transition: var(--transition);
        color: var(--text-primary);
        background: var(--bg-card);
    }

    .filter-select:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(174, 199, 54, 0.1);
        outline: none;
        background: var(--bg-card);
    }

    .filter-select option {
        background: var(--bg-card);
        color: var(--text-primary);
    }

    .form-label {
        color: var(--text-secondary);
    }

    .pagination-controls {
        display: flex;
        align-items: center;
        gap: 16px;
        justify-content: flex-end;
    }

    .pagination-text {
        color: var(--text-secondary);
        font-size: 14px;
    }

    .pagination-btn {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        border: 1px solid var(--border);
        background: var(--bg-card);
        color: var(--text-secondary);
        display: flex;
        align-items: center;
        justify-content: center;
        transition: var(--transition);
        cursor: pointer;
        text-decoration: none;
    }

    .pagination-btn:hover:not(.disabled) {
        background: var(--primary);
        border-color: var(--primary);
        color: white;
        transform: translateY(-2px);
    }

    .pagination-btn.disabled {
        opacity: 0.4;
        cursor: not-allowed;
    }

    .contacts-table-card {
        background: var(--bg-card);
        border-radius: var(--radius);
        border: 1px solid var(--border);
        overflow: hidden;
    }

    .contacts-table thead {
        background:linear-gradient(90deg, rgba(174, 199, 54, 0.1), rgba(255, 255, 255, 0));
        border-bottom: 1px solid var(--border);
    }

    body.dark-mode .contacts-table thead {
        background: linear-gradient(90deg, rgba(174, 199, 54, 0.15), rgba(30, 41, 59, 0));
    }

    .contacts-table th {
        padding: 16px 20px;
        font-size: 13px;
        font-weight: 600;
        color: var(--text-secondary);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: none;
    }

    .contacts-table td {
        padding: 16px 20px;
        border-bottom: 1px solid var(--border);
        color: var(--text-primary);
        vertical-align: middle;
    }

    .contacts-table tbody tr {
        transition: var(--transition);
        cursor: pointer;
    }

    .contacts-table tbody tr:hover {
        background: var(--bg-main);
    }

    .contact-avatar {
    width: 40px;
    height: 40px;
    min-width: 40px;
    min-height: 40px;
    flex-shrink: 0;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 14px;
    color: white;
}

    .contact-name-cell {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .contact-name {
        font-weight: 600;
        color: var(--text-primary);
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        text-transform: capitalize;
    }

    .status-badge.new {
        background: rgba(59, 130, 246, 0.1);
        color: #3b82f6;
        border: 1px solid rgba(59, 130, 246, 0.2);
    }

    .status-badge.attended {
        background: rgba(34, 197, 94, 0.1);
        color: #22c55e;
        border: 1px solid rgba(34, 197, 94, 0.2);
    }

    .status-badge.call-later {
        background: rgba(14, 165, 233, 0.1);
        color: #0ea5e9;
        border: 1px solid rgba(14, 165, 233, 0.2);
    }

    .status-badge.not-interested {
        background: rgba(100, 116, 139, 0.1);
        color: #64748b;
        border: 1px solid rgba(100, 116, 139, 0.2);
    }

    .status-badge.wrong-number {
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
        border: 1px solid rgba(239, 68, 68, 0.2);
    }

    .status-badge.quotation-sent {
        background: rgba(251, 191, 36, 0.1);
        color: #fbbf24;
        border: 1px solid rgba(251, 191, 36, 0.2);
    }

    .status-badge.quotation-received {
        background: rgba(34, 197, 94, 0.1);
        color: #22c55e;
        border: 1px solid rgba(34, 197, 94, 0.2);
    }

    .status-badge.registered {
        background: rgba(59, 130, 246, 0.1);
        color: #3b82f6;
        border: 1px solid rgba(59, 130, 246, 0.2);
    }

    .status-badge.cold {
        background: rgba(156, 163, 175, 0.1);
        color: #6b7280;
        border: 1px solid rgba(156, 163, 175, 0.2);
    }

    .status-badge.warm {
        background: rgba(251, 191, 36, 0.1);
        color: #fbbf24;
        border: 1px solid rgba(251, 191, 36, 0.2);
    }

    .status-badge.hot {
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
        border: 1px solid rgba(239, 68, 68, 0.2);
    }
    
    .status-badge.n-a {
        background: rgba(100, 116, 139, 0.1);
        color: #64748b;
        border: 1px solid rgba(100, 116, 139, 0.2);
    }

    .action-btn {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        border: 1px solid var(--border);
        background: var(--bg-main);
        color: var(--text-secondary);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: var(--transition);
        cursor: pointer;
        text-decoration: none;
    }

    .action-btn:hover {
        background: var(--primary);
        border-color: var(--primary);
        color: white;
        transform: translateY(-2px);
    }

    .action-btn.delete:hover {
        background: #ef4444;
        border-color: #ef4444;
    }

    .action-buttons-group {
        display: flex;
        gap: 6px;
        justify-content: flex-end;
    }

    .followup-form-row {
        background: linear-gradient(90deg, rgba(174, 199, 54, 0.05), rgba(255, 255, 255, 0));
        padding: 20px;
    }

    body.dark-mode .followup-form-row {
        background: linear-gradient(90deg, rgba(174, 199, 54, 0.08), rgba(30, 41, 59, 0));
    }

    .followup-form-row .form-control,
    .followup-form-row .form-select {
        height: 44px;
        border-radius: 8px;
        border: 1px solid var(--border);
        background: var(--bg-card);
        color: var(--text-primary);
    }

    .followup-form-row .form-control:focus,
    .followup-form-row .form-select:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(174, 199, 54, 0.1);
        outline: none;
        background: var(--bg-card);
    }

    .empty-state {
        padding: 80px 24px;
        text-align: center;
    }

    .empty-state i {
        font-size: 64px;
        opacity: 0.3;
        color: var(--text-secondary);
        margin-bottom: 16px;
        display: block;
    }

    .empty-state h5 {
        color: var(--text-primary);
        margin-bottom: 8px;
    }

    .empty-state p {
        color: var(--text-secondary);
        margin-bottom: 24px;
    }

    .lead-mobile-card {
        background: var(--bg-card);
        border-radius: var(--radius);
        padding: 16px;
        border: 1px solid var(--border);
        margin-bottom: 12px;
        transition: var(--transition);
        position: relative;
    }

    .lead-mobile-card:hover {
        box-shadow: var(--shadow-md);
        border-color: var(--primary);
    }
    
    .lead-list {
        padding: 0 16px;
    }
    
    .lead-details {
        padding-left: 52px;
        font-size: 0.875rem;
    }
    
    .lead-details p {
        color: var(--text-secondary);
    }

    .leads-table {
        width: 100%;
        border-collapse: collapse;
    }

    .leads-table thead {
        background: #ffffff;
        border-bottom: 1px solid var(--border);
    }

    body.dark-mode .leads-table thead {
        background: linear-gradient(90deg, rgba(174, 199, 54, 0.15), rgba(30, 41, 59, 0));
    }

    .leads-table th {
        padding: 16px 20px;
        font-size: 13px;
        font-weight: 600;
        color: var(--text-secondary);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: none;
    }

    .leads-table td {
        padding: 16px 20px;
        border-bottom: 1px solid var(--border);
        color: var(--text-primary);
        vertical-align: middle;
        transition: var(--transition);
    }
    
    .leads-table tbody tr:hover {
        background: var(--bg-main);
    }
    
    .leads-table tbody tr:last-child td {
        border-bottom: none;
    }

    /* Modal Styling */
    .modal-content {
        border-radius: var(--radius);
        border: none;
        box-shadow: var(--shadow-lg);
        background: var(--bg-card);
    }

    .modal-header {
        background: linear-gradient(90deg, rgba(174, 199, 54, 0.1), rgba(255, 255, 255, 0));
        border-bottom: 1px solid var(--border);
        padding: 20px 24px;
    }

    body.dark-mode .modal-header {
        background: linear-gradient(90deg, rgba(174, 199, 54, 0.15), rgba(30, 41, 59, 0));
    }

    .modal-title {
        font-weight: 700;
        color: var(--text-primary);
    }

    .modal-body {
        padding: 24px;
        background: var(--bg-card);
    }

    .modal-footer {
        border-top: 1px solid var(--border);
        padding: 20px 24px;
        background: var(--bg-card);
    }

    .form-control {
        background: var(--bg-card);
        border: 1px solid var(--border);
        color: var(--text-primary);
    }

    .form-control:focus {
        background: var(--bg-card);
        border-color: var(--primary);
        color: var(--text-primary);
    }

    .form-select {
        background: var(--bg-card);
        border: 1px solid var(--border);
        color: var(--text-primary);
    }

    .form-select:focus {
        background: var(--bg-card);
        border-color: var(--primary);
        color: var(--text-primary);
    }

    textarea.form-control {
        background: var(--bg-card);
        color: var(--text-primary);
    }

    .card {
        background: var(--bg-card);
        border: 1px solid var(--border);
    }

    .card-body {
        background: var(--bg-card);
        color: var(--text-primary);
    }

    .alert {
        background: var(--bg-card);
        border-color: var(--border);
        color: var(--text-primary);
    }

    .dropdown-menu {
        background: var(--bg-card);
        border: 1px solid var(--border);
        box-shadow: var(--shadow-lg);
    }

    .dropdown-item {
        color: var(--text-primary);
    }

    .dropdown-item:hover {
        background: var(--bg-main);
        color: var(--text-primary);
    }

    .btn-close {
        filter: brightness(0) saturate(100%) invert(0.5);
    }

    body.dark-mode .btn-close {
        filter: brightness(0) saturate(100%) invert(1);
    }

    /* Bulk delete mode styling */
    .action-btn.delete.bulk-mode {
        background: #dc2626 !important;
        border-color: #dc2626 !important;
        color: white !important;
        position: relative;
        animation: pulseRed 2s ease-in-out infinite;
    }

    @keyframes pulseRed {
        0%, 100% { 
            box-shadow: 0 0 0 0 rgba(220, 38, 38, 0.7);
        }
        50% { 
            box-shadow: 0 0 0 6px rgba(220, 38, 38, 0);
        }
    }

    .action-btn.delete.bulk-mode i {
        color: white !important;
    }

    .lead-checkbox {
        cursor: pointer;
        z-index: 10;
    }

    /* Alert styling for dark mode */
    .alert-success {
        background: rgba(34, 197, 94, 0.1);
        border-color: rgba(34, 197, 94, 0.3);
        color: var(--text-primary);
    }

    .alert-danger {
        background: rgba(239, 68, 68, 0.1);
        border-color: rgba(239, 68, 68, 0.3);
        color: var(--text-primary);
    }

    /* Mobile Responsive */
    @media (max-width: 768px) {
        .contacts-container {
            padding: 16px 0;
        }

        .page-header {
            flex-direction: column;
            align-items: flex-start !important;
            padding: 0 16px;
            margin-bottom: 20px;
        }

        .page-header h2 {
            font-size: 24px;
            margin-bottom: 12px;
        }

        .action-buttons {
            width: 100%;
            flex-wrap: wrap;
            gap: 8px;
        }
        
        .action-buttons > * {
            flex: 1 1 calc(50% - 4px);
            min-width: 0;
        }

        .btn-primary-custom,
        .btn-secondary-custom {
            justify-content: center;
            padding: 10px 16px;
            font-size: 14px;
        }
        
        .search-filter-card {
            padding: 16px;
            margin: 0 16px 20px 16px;
            border-radius: 10px;
        }

        /* Mobile search modifications */
        .search-input-wrapper {
            position: relative;
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .search-input-wrapper input {
            height: 44px;
            font-size: 14px;
            flex: 1;
        }

        .search-input-wrapper .search-icon {
            display: none !important;
        }

        .mobile-search-btn {
            display: flex;
        }

        .filter-select {
            height: 44px;
            font-size: 14px;
        }

        .form-label {
            font-size: 12px;
            margin-bottom: 4px;
        }
        
        .pagination-controls {
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 8px;
            padding: 0 8px;
        }
        
        .pagination-text {
            font-size: 12px;
        }

        .pagination-btn {
            width: 36px;
            height: 36px;
        }

        .leads-table {
            display: none;
        }

        .lead-mobile-list {
            display: block;
            padding: 0 16px;
        }

        .lead-mobile-card {
            padding: 14px;
            margin-bottom: 10px;
        }

        .contact-avatar {
            width: 36px;
            height: 36px;
            font-size: 13px;
        }

        .contact-name {
            font-size: 15px;
        }

        .status-badge {
            padding: 4px 10px;
            font-size: 11px;
        }

        .action-btn {
            width: 32px;
            height: 32px;
        }

        .action-buttons-group {
            gap: 4px;
        }

        .lead-details {
            padding-left: 48px;
            font-size: 0.8125rem;
            margin-top: 8px;
        }

        .lead-details p {
            margin-bottom: 6px;
        }

        .lead-details i {
            width: 16px;
        }

        .followup-form-row {
            padding: 16px;
        }

        .empty-state {
            padding: 60px 20px;
        }

        .empty-state i {
            font-size: 48px;
        }

        .empty-state h5 {
            font-size: 18px;
        }

        .empty-state p {
            font-size: 14px;
        }

        /* Modal mobile optimization */
        .modal-dialog {
            margin: 0.5rem;
        }

        .modal-lg {
            max-width: calc(100% - 1rem);
        }

        .modal-xl {
            max-width: calc(100% - 1rem);
        }

        .modal-header {
            padding: 16px;
        }

        .modal-body {
            padding: 16px;
        }

        .modal-footer {
            padding: 16px;
        }

        .modal-title {
            font-size: 18px;
        }

        /* Form inputs in modal */
        .modal-body .form-control,
        .modal-body .form-select {
            height: 44px;
            font-size: 14px;
        }

        .modal-body textarea.form-control {
            min-height: 80px;
        }

        /* Dropdown menu mobile */
        .dropdown-menu {
            font-size: 14px;
        }

        .dropdown-item {
            padding: 10px 16px;
        }

        /* Alert mobile */
        .alert {
            margin: 0 16px 16px 16px;
            font-size: 14px;
            padding: 12px;
        }
    }

    @media (min-width: 769px) {
        .lead-mobile-list {
            display: none;
        }
    }

    /* Small mobile devices */
    @media (max-width: 480px) {
        .page-header h2 {
            font-size: 20px;
        }

        .breadcrumb {
            font-size: 12px;
        }

        .action-buttons > * {
            flex: 1 1 100%;
        }

        .btn-primary-custom span,
        .btn-secondary-custom span {
            display: none;
        }

        .search-input-wrapper input {
            height: 40px;
            font-size: 13px;
            padding-left: 40px;
        }

        .search-input-wrapper .search-icon {
            left: 12px;
            display: block !important;
        }

        .mobile-search-btn {
            width: 40px;
            height: 40px;
        }

        .filter-select {
            height: 40px;
            font-size: 13px;
        }

        .pagination-controls {
            flex-direction: column;
            align-items: stretch;
        }

        .pagination-controls > * {
            width: 100%;
        }

        .lead-mobile-card {
            padding: 12px;
        }

        .contact-avatar {
            width: 32px;
            height: 32px;
            font-size: 12px;
        }

        .contact-name {
            font-size: 14px;
        }

        .status-badge {
            padding: 3px 8px;
            font-size: 10px;
        }

        .action-btn {
            width: 28px;
            height: 28px;
            font-size: 12px;
        }

        .lead-details {
            padding-left: 44px;
            font-size: 0.75rem;
        }
    }

    /* Landscape mobile optimization */
    @media (max-height: 600px) and (orientation: landscape) {
        .modal-dialog {
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-body {
            max-height: 60vh;
            overflow-y: auto;
        }
    }
       .transition-icon {
        display: inline-block;
        transition: transform 0.3s ease;
    }

    #dateFilterToggle[aria-expanded="true"] .transition-icon {
        transform: rotate(180deg);
    }
    
    .date-filter-toggle-icon:hover {
        opacity: 0.7;
    }
        /* Custom Pagination Styles */
    .pagination-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        padding: 10px;
        flex-wrap: wrap;
       
        border-radius: 0 0 var(--radius) var(--radius);
    }

    .pagination-wrapper .pagination {
        margin: 0;
        display: flex;
        gap: 8px;
        align-items: center;
        flex-wrap: wrap;
        justify-content: center;
    }

    .pagination-wrapper .page-item {
        margin: 0;
    }

    .pagination-wrapper .page-link {
        border: 1px solid var(--border);
        border-radius: 8px;
        color: var(--text-primary);
        background-color: var(--bg-main);
        transition: var(--transition);
        padding: 8px 12px;
        font-weight: 500;
        min-width: 40px;
        text-align: center;
    }

    .pagination-wrapper .page-link:hover {
        background-color: var(--primary);
        color: white;
        border-color: var(--primary);
        transform: translateY(-2px);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }

    .pagination-wrapper .page-item.active .page-link {
        background-color: var(--primary);
        border-color: var(--primary);
        color: white;
        font-weight: 700;
    }

    .pagination-wrapper .page-item.disabled .page-link {
        color: var(--text-secondary);
        background-color: var(--border);
        border-color: var(--border);
        cursor: not-allowed;
        opacity: 0.5;
    }

    .pagination-wrapper .page-link i {
        margin: 0 4px;
        font-size: 14px;
    }

    .pagination-info {
        text-align: center;
        color: var(--text-secondary);
        font-size: 14px;
        font-weight: 500;
        margin-bottom: 12px;
        width: 100%;
    }

    body.dark-mode .pagination-wrapper {
        background-color: var(--bg-card);
    }

    body.dark-mode .pagination-wrapper .page-link {
        background-color: #1a2434;
        border-color: var(--border);
        color: var(--text-primary);
    }

    body.dark-mode .pagination-wrapper .page-link:hover {
        background-color: var(--primary);
        color: white;
        border-color: var(--primary);
    }

    body.dark-mode .pagination-wrapper .page-item.active .page-link {
        background-color: var(--primary);
        border-color: var(--primary);
        color: white;
    }

    body.dark-mode .pagination-wrapper .page-item.disabled .page-link {
        background-color: #334155;
        border-color: #334155;
    }

    @media (max-width: 768px) {
        .pagination-wrapper {
            padding: 16px;
        }
        .pagination-wrapper .page-link {
            padding: 6px 10px;
            min-width: 36px;
            font-size: 13px;
        }
        .pagination-info {
            font-size: 13px;
        }
    }
.gap-1 {
    gap: 0.25rem !important;
}

.duplicate-reason-badge {
    display: inline-flex;
    align-items: center;
    margin-bottom: 4px;
    white-space: normal;
    text-align: left;
    max-width: 100%;
}

.table-bordered td {
    vertical-align: top;
}
.status-badge.quotation-sent {
    background: rgba(139, 92, 246, 0.1);
    color: #8b5cf6;
    border: 1px solid rgba(139, 92, 246, 0.2);
}

.status-badge.order-received {
    background: rgba(16, 185, 129, 0.1);
    color: #10b981;
    border: 1px solid rgba(16, 185, 129, 0.2);
}
/* Add these new classes */
.status-badge.new {
    background: rgba(59, 130, 246, 0.1); color: #3b82f6; border: 1px solid rgba(59, 130, 246, 0.2);
}
.status-badge.wrong-number {
    background: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.2);
}
.status-badge.call-later {
    background: rgba(245, 158, 11, 0.1); color: #f59e0b; border: 1px solid rgba(245, 158, 11, 0.2);
}
</style>

<div class="contacts-container">
@php
    $colors = $colors ?? ['#fbbf24','#22c55e','#ef4444','#3b82f6','#8b5cf6','#64748b'];
@endphp
{{-- Page Header --}}
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Leads</li>
            </ol>
        </nav>
        <h2>Leads</h2>
    </div>
    <div class="action-buttons">
        @if(auth()->user()->canImportLead())
            <button class="btn btn-secondary-custom" data-bs-toggle="modal" data-bs-target="#importLeadsModal">
                <i class="bi bi-upload"></i> <span>Import</span>
            </button>
        @endif
        
        <button class="btn btn-secondary-custom" data-bs-toggle="modal" data-bs-target="#exportLeadsModal">
            <i class="bi bi-download"></i> <span>Export</span>
        </button>
        
        @if(auth()->user()->canAddLead())
            <button class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#addLeadModal">
                <i class="bi bi-plus-circle"></i> <span>Add Lead</span>
            </button>
        @endif
    </div>
</div>

{{-- Import Leads Modal --}}
<div class="modal fade" id="importLeadsModal" tabindex="-1" aria-labelledby="importLeadsModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="importLeadsModalLabel">
                    <i class="bi bi-upload me-2"></i> Import Leads
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('leads.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <p class="mb-3">Upload a file (<strong>.csv, .xlsx, .xls</strong>) with the correct headers.</p>
                    
                    <div class="mb-3">
                        <label class="form-label fw-medium">Choose File</label>
                        <input type="file" name="file" accept=".csv,.xlsx,.xls" required class="form-control">
                        @error('file')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-upload"></i> Import
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Export Leads Modal --}}
<div class="modal fade" id="exportLeadsModal" tabindex="-1" aria-labelledby="exportLeadsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exportLeadsModalLabel">
                    <i class="bi bi-download me-2"></i>Export Leads
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted mb-3">Select the status type to export leads</p>
                <div class="d-grid gap-2">
                    @php
                        $statuses = [
                            'All' => ['icon' => 'bi-list-ul', 'bg' => 'bg-light', 'text' => 'text-dark', 'border' => 'border-secondary'],
                            'New' => ['icon' => 'bi-plus-circle', 'bg' => 'bg-primary-subtle', 'text' => 'text-primary', 'border' => 'border-primary'],
                            'Attended' => ['icon' => 'bi-check-circle', 'bg' => 'bg-success-subtle', 'text' => 'text-success', 'border' => 'border-success'],
                            'Call Later' => ['icon' => 'bi-clock', 'bg' => 'bg-warning-subtle', 'text' => 'text-warning', 'border' => 'border-warning'],
                            'Not Interested' => ['icon' => 'bi-hand-thumbs-down', 'bg' => 'bg-dark-subtle', 'text' => 'text-dark', 'border' => 'border-dark'],
                            'Wrong Number' => ['icon' => 'bi-x-circle', 'bg' => 'bg-danger-subtle', 'text' => 'text-danger', 'border' => 'border-danger'],
                            'Quotation Sent' => ['icon' => 'bi-send', 'bg' => 'bg-info-subtle', 'text' => 'text-info', 'border' => 'border-info'],
                            'Quotation Received' => ['icon' => 'bi-check2-circle', 'bg' => 'bg-success-subtle', 'text' => 'text-success', 'border' => 'border-success'],
                            'Registered' => ['icon' => 'bi-person-check', 'bg' => 'bg-primary-subtle', 'text' => 'text-primary', 'border' => 'border-primary'],
                            'Cold' => ['icon' => 'bi-thermometer-snow', 'bg' => 'bg-primary-subtle', 'text' => 'text-primary', 'border' => 'border-primary'],
                            'Warm' => ['icon' => 'bi-thermometer-half', 'bg' => 'bg-info-subtle', 'text' => 'text-info', 'border' => 'border-info'],
                            'Hot' => ['icon' => 'bi-fire', 'bg' => 'bg-danger-subtle', 'text' => 'text-danger', 'border' => 'border-danger'],
                        ];
                        
                    @endphp

                    @foreach($statuses as $status => $config)
                        <a href="{{ route('leads.export.status', ['status' => $status]) }}"
                            class="btn {{ $config['bg'] }} {{ $config['text'] }} border {{ $config['border'] }} text-start">
                            <i class="{{ $config['icon'] }} me-2"></i> Export - {{ $status }}
                        </a>
                    @endforeach
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

    {{-- Alerts --}}
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('success'))
        @php
            // Debug: Log the flash message to help identify the issue
            \Log::info('Flash Success Message on Leads Index:', [
                'message' => session('success'),
                'user_id' => auth()->id(),
                'timestamp' => now()
            ]);
        @endphp
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
@if(session('import_duplicates'))
    <div class="alert alert-warning alert-dismissible fade show" role="alert" style="margin: 0 16px 20px 16px;">
        <div class="d-flex align-items-start">
            <i class="bi bi-exclamation-triangle-fill me-3 mt-1" style="font-size: 24px; color: #f59e0b;"></i>
            <div class="flex-grow-1">
                <h6 class="alert-heading mb-2">
                    <strong style="color: var(--text-primary);">{{ count(session('import_duplicates') ?? []) }} Duplicate Lead(s) Found</strong>
                </h6>
                <p class="mb-3" style="color: var(--text-primary);">
                    The following leads were skipped because they already exist in the system:
                </p>
                
                <div class="table-responsive" style="max-height: 400px; overflow-y: auto; border-radius: 8px;">
                    <table class="table table-sm table-bordered mb-0" style="font-size: 13px;">
                        <thead style="position: sticky; top: 0; background: var(--bg-card); z-index: 1; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                            <tr>
                                <th style="width: 50px; padding: 10px;">#</th>
                                <th style="padding: 10px; min-width: 150px;">Lead Name</th>
                                <th style="padding: 10px; min-width: 250px;">Duplicate Reason(s)</th>
                                <th style="padding: 10px; min-width: 150px;">Existing Lead</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach(session('import_duplicates') as $index => $duplicate)
                                <tr>
                                    <td style="padding: 10px; vertical-align: top;">{{ $index + 1 }}</td>
                                    <td style="padding: 10px; font-weight: 600; vertical-align: top;">
                                        {{ $duplicate['name'] }}
                                    </td>
                                    <td style="padding: 10px; vertical-align: top;">
                                        @php
                                            $reasons = explode(' | ', $duplicate['reason'] ?? '');
                                        @endphp
                                        
                                        @if(count($reasons) > 1)
                                            <div class="d-flex flex-column gap-1">
                                                @foreach($reasons as $reason)
                                                    <span class="badge bg-danger d-inline-flex align-items-center" style="font-size: 11px; padding: 4px 8px; width: fit-content;">
                                                        <i class="bi bi-x-circle me-1"></i>{{ trim($reason) }}
                                                    </span>
                                                @endforeach
                                            </div>
                                            <small class="text-muted d-block mt-1">
                                                <i class="bi bi-info-circle me-1"></i>{{ count($reasons ?? []) }} matching fields found
                                            </small>
                                        @else
                                            <span class="badge bg-danger d-inline-flex align-items-center" style="font-size: 11px; padding: 4px 8px;">
                                                <i class="bi bi-x-circle me-1"></i>{{ $duplicate['reason'] }}
                                            </span>
                                        @endif
                                    </td>
                                    <td style="padding: 10px; vertical-align: top;">
                                        <span style="color: var(--primary); font-weight: 500;">
                                            <i class="bi bi-person-fill me-1"></i>{{ $duplicate['existing_lead'] }}
                                        </span>
                                        @if(isset($duplicate['existing_id']))
                                            <small class="text-muted d-block">#{{ $duplicate['existing_id'] }}</small>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                    <div class="mt-3 pt-2" style="border-top: 1px solid var(--border);">
                    <div class="row">
                        <div class="col-md-6">
                            <small style="color: var(--text-secondary);">
                                <i class="bi bi-info-circle me-1"></i>
                                <strong>{{ count(session('import_duplicates') ?? []) }}</strong> leads were skipped to prevent duplicates.
                            </small>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <small style="color: var(--text-secondary);">
                                <i class="bi bi-shield-check me-1"></i>
                                Multiple field matches indicate stronger duplicate detection.
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
{{-- Search and Filter Section --}}
<div class="search-filter-card">
    <form method="GET" action="{{ route('leads.index') }}" id="searchFilterForm">
        <div class="row g-3 align-items-end">
            {{-- Search Input --}}
            <div class="col-md-3 col-12">
                <label class="form-label text-muted small mb-1">Search</label>
                <div class="search-input-wrapper">
                    <i class="bi bi-search search-icon"></i>
                    <input type="text"
                           class="form-control"
                           placeholder="Search leads..."
                           name="search"
                           value="{{ request('search') }}"
                           id="searchInput">
                    <button type="button" class="mobile-search-btn" id="mobileSearchBtn">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </div>

            {{-- User Filter (SuperAdmin Only) --}}
            @if(auth()->user()->role === 2)
            <div class="col-md-2 col-6">
                <label class="form-label text-muted small mb-1">Filter by User</label>
                <select name="user_filter" class="form-select filter-select" onchange="this.form.submit()">
                    <option value="all" {{ request('user_filter') == 'all' || !request('user_filter') ? 'selected' : '' }}>All Users</option>
                    @if(isset($allUsers) && $allUsers->count() > 0)
                        @foreach($allUsers as $filterUser)
                            @php
                                $roleBadgeText = match($filterUser->role) {
                                    2 => ' (SuperAdmin)',
                                    4 => ' (HR)',
                                    3 => ' (Team Leader)',
                                    1 => ' (Admin)',
                                    default => ' (User)',
                                };
                            @endphp
                            <option value="{{ $filterUser->id }}" {{ request('user_filter') == $filterUser->id ? 'selected' : '' }}>
                                {{ $filterUser->name }}{{ $roleBadgeText }}
                            </option>
                        @endforeach
                    @endif
                </select>
            </div>
            @endif

            {{-- Status Filter --}}
            <div class="col-md-2 col-6">
                <label class="form-label text-muted small mb-1">Status</label>
                <select name="status_filter" class="form-select filter-select" onchange="this.form.submit()">
                    <option value="All" {{ request('status') == 'All' || !request('status') ? 'selected' : '' }}>All Status</option>
                    <option value="New" {{ request('status') == 'New' ? 'selected' : '' }}>New</option>
                    <option value="Attended" {{ request('status') == 'Attended' ? 'selected' : '' }}>Attended</option>
                    <option value="Call Later" {{ request('status') == 'Call Later' ? 'selected' : '' }}>Call Later</option>
                    <option value="Not Interested" {{ request('status') == 'Not Interested' ? 'selected' : '' }}>Not Interested</option>
                    <option value="Wrong Number" {{ request('status') == 'Wrong Number' ? 'selected' : '' }}>Wrong Number</option>
                    <option value="Quotation Sent" {{ request('status') == 'Quotation Sent' ? 'selected' : '' }}>Quotation Sent</option>
                    <option value="Quotation Received" {{ request('status') == 'Quotation Received' ? 'selected' : '' }}>Quotation Received</option>
                    <option value="Customer" {{ request('status') == 'Customer' ? 'selected' : '' }}>Customer</option>
                    <option value="Ex Customer" {{ request('status') == 'Ex Customer' ? 'selected' : '' }}>Ex Customer</option>
                    <option value="Cold" {{ request('status') == 'Cold' ? 'selected' : '' }}>Cold</option>
                    <option value="Warm" {{ request('status') == 'Warm' ? 'selected' : '' }}>Warm</option>
                    <option value="Hot" {{ request('status') == 'Hot' ? 'selected' : '' }}>Hot</option>
                </select>
            </div>

            {{-- Temperature Filter --}}
            <div class="col-md-2 col-6">
                <label class="form-label text-muted small mb-1">Hot,Warm,Cold</label>
                <select name="temperature_filter" class="form-select filter-select" onchange="this.form.submit()">
                    <option value="All" {{ request('temperature_filter') == 'All' || !request('temperature_filter') ? 'selected' : '' }}>Other Statuses</option>
                    <option value="Warm" {{ request('temperature_filter') == 'Warm' ? 'selected' : '' }}>Warm</option>
                    <option value="Hot" {{ request('temperature_filter') == 'Hot' ? 'selected' : '' }}>Hot</option>
                    <option value="Cold" {{ request('temperature_filter') == 'Cold' ? 'selected' : '' }}>Cold</option>
                </select>
            </div>

            {{-- Per Page Selector --}}
            <div class="col-md-1 col-6">
                <label class="form-label text-muted small mb-1">Per Page</label>
                <select name="per_page" class="form-select filter-select" onchange="this.form.submit()">
                    <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10</option>
                    <option value="25" {{ request('per_page', 10) == 25 ? 'selected' : '' }}>25</option>
                    <option value="50" {{ request('per_page', 10) == 50 ? 'selected' : '' }}>50</option>
                    <option value="100" {{ request('per_page', 10) == 100 ? 'selected' : '' }}>100</option>
                </select>
            </div>

            {{-- Pagination Info and Controls --}}
            <div class="col-md-2 col-12">
                <div class="d-flex align-items-center justify-content-between h-100" style="padding-top: 28px;">
                    <div class="d-flex align-items-center gap-2">
                        <span class="pagination-text text-nowrap">
                            {{ $leads->firstItem() ?? 0 }}-{{ $leads->lastItem() ?? 0 }} of {{ $leads->total() }}
                        </span>
                        <!--<div class="d-flex gap-2">-->
                        <!--    <a href="{{ $leads->previousPageUrl() ?? '#' }}"-->
                        <!--       class="pagination-btn {{ $leads->onFirstPage() ? 'disabled' : '' }}">-->
                        <!--        <i class="bi bi-chevron-left"></i>-->
                        <!--    </a>-->
                        <!--    <a href="{{ $leads->nextPageUrl() ?? '#' }}"-->
                        <!--       class="pagination-btn {{ !$leads->hasMorePages() ? 'disabled' : '' }}">-->
                        <!--        <i class="bi bi-chevron-right"></i>-->
                        <!--    </a>-->
                        <!--</div>-->
                    </div>
                    
                    {{-- Small Arrow Toggle for Date Filters --}}
                    <button type="button" 
                            class="date-filter-toggle-icon" 
                            data-bs-toggle="collapse" 
                            data-bs-target="#dateFiltersRow"
                            id="dateFilterToggle"
                            title="Toggle date filters"
                            style="background: none; border: none; cursor: pointer; padding: 4px; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-chevron-down transition-icon" style="font-size: 16px; color: var(--text-secondary);"></i>
                    </button>
                </div>
            </div>
        </div>

        {{-- Date Filters (Collapsible) --}}
        <div class="collapse" id="dateFiltersRow">
            <div class="row g-3 mt-2 pt-2 border-top">
                {{-- Creation Date Range --}}
                <div class="col-md-3 col-6">
                    <label class="form-label text-muted small mb-1">Creation Date From</label>
                    <input type="date" 
                           name="creation_date_from" 
                           class="form-control filter-select"
                           value="{{ request('creation_date_from') }}"
                           onchange="this.form.submit()">
                </div>

                <div class="col-md-3 col-6">
                    <label class="form-label text-muted small mb-1">Creation Date To</label>
                    <input type="date" 
                           name="creation_date_to" 
                           class="form-control filter-select"
                           value="{{ request('creation_date_to') }}"
                           onchange="this.form.submit()">
                </div>

                {{-- Follow-up Date Range --}}
                <div class="col-md-3 col-6">
                    <label class="form-label text-muted small mb-1">Follow-up Date From</label>
                    <input type="date" 
                           name="followup_date_from" 
                           class="form-control filter-select"
                           value="{{ request('followup_date_from') }}"
                           onchange="this.form.submit()">
                </div>

                <div class="col-md-3 col-6">
                    <label class="form-label text-muted small mb-1">Follow-up Date To</label>
                    <input type="date" 
                           name="followup_date_to" 
                           class="form-control filter-select"
                           value="{{ request('followup_date_to') }}"
                           onchange="this.form.submit()">
                </div>

                {{-- Clear Date Filters Button --}}
                <div class="col-12 mt-2">
                    @if(request('creation_date_from') || request('creation_date_to') || request('followup_date_from') || request('followup_date_to'))
                        <a href="{{ route('leads.index', array_filter(request()->query(), fn($key) => !in_array($key, ['creation_date_from', 'creation_date_to', 'followup_date_from', 'followup_date_to']), ARRAY_FILTER_USE_KEY)) }}" 
                           class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-x-circle me-1"></i> Clear Date Filters
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </form>
</div>



    {{-- Leads Table (Desktop) --}}
    <div class="contacts-table-card">
        @if($leads->count())
            <div class="table-responsive">
                <table class="leads-table d-none d-md-table">
                    <thead>
                        <tr>
                            <th style="width: 50px;">
                                @if(auth()->user()->role == 1 || auth()->user()->role == 2)
                                    <input type="checkbox" class="form-check-input" id="selectAllLeads">
                                @endif
                            </th>
                            <th style="width: 60px;">ID</th>
                            <th>Company Name</th>
                            <th>Contact</th>
                            <th>City</th>
                            <th>Notes</th>
                            <th>Follow-up Date</th>
                            <th>Status</th>
                            <th style="width: 180px; text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($leads as $lead)
                            @php
                                $initials = strtoupper(substr($lead->name, 0, 1)) . (strpos($lead->name, ' ') !== false ? strtoupper(substr($lead->name, strpos($lead->name, ' ') + 1, 1)) : '');
                                $bgColor = $colors[$loop->index % count($colors)];
                                $lastFollowUp = $lead->latestFollowUp;
                                $status = $lastFollowUp->status ?? $lfead->status ?? 'New';
                                $statusClass = getLeadStatusClass($status);
                                $sequentialNumber = ($leads->currentPage() - 1) * $leads->perPage() + $loop->iteration;
                            @endphp
                            <tr onclick="event.target.tagName !== 'BUTTON' && event.target.tagName !== 'A' && event.target.tagName !== 'INPUT' ? bootstrap.Modal.getOrCreateInstance(document.querySelector('#viewLeadModal{{ $lead->id }}')).show() : null">
                               <td onclick="event.stopPropagation()">
                                    @if(auth()->user()->role == 1 || auth()->user()->role == 2)
                                        <input type="checkbox" class="form-check-input lead-checkbox" value="{{ $lead->id }}">
                                    @endif
                                </td>
                                <td><span style="font-weight: 600;">{{ $sequentialNumber }}</span></td>
                                <td>
                                    <div class="contact-name-cell">
                                        <div class="contact-avatar" style="background: {{ $bgColor }}; width: 40px; height: 40px; min-width: 40px; min-height: 40px;">
    {{ $initials }}
</div>
                                        <span class="contact-name">{{ $lead->name }}</span>
                                    </div>
                                </td>
                                <td style="color: var(--text-secondary); font-size: 14px;">
                                    <i class="bi bi-envelope me-1"></i>{{ $lead->email ?: 'N/A' }}<br>
                                    <i class="bi bi-telephone me-1"></i>{{ $lead->phone ?: 'N/A' }}
                                </td>
                                <td style="color: var(--text-secondary);">{{ $lead->city ?: 'N/A' }}</td>
                                <td style="color: var(--text-secondary);">
                                    @if($lead->questions)
                                        <span class="small" title="{{ strip_tags($lead->questions) }}">
                                            {{ Str::limit(strip_tags($lead->questions), 40) }}
                                        </span>
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td style="color: var(--text-secondary);">
                                    {{ $lead->latestFollowUp ? \Carbon\Carbon::parse($lead->latestFollowUp->follow_up_date)->format('j M Y, g:i A') : 'N/A' }}
                                </td>
                                <td>
                                    <span class="status-badge {{ $statusClass }}">
                                        {{ $status }}
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons-group">
                                        @if($lead->phone)
                                            <a href="tel:{{ $lead->phone }}" class="action-btn" title="Call" onclick="event.stopPropagation()">
                                                <i class="bi bi-telephone"></i>
                                            </a>
                                        @endif
                                        <button class="action-btn"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#followUpForm{{ $lead->id }}"
                                                title="Add Follow-up"
                                                onclick="event.stopPropagation()">
                                            <i class="bi bi-plus-circle"></i>
                                        </button>
                                        <button class="action-btn"
                                                data-bs-toggle="modal"
                                                data-bs-target="#viewLeadModal{{ $lead->id }}"
                                                title="View Details"
                                                onclick="event.stopPropagation()">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <a href="{{ route('leads.edit', $lead->id) }}" class="action-btn" title="Edit" onclick="event.stopPropagation()">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('leads.convert', $lead->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to convert this lead to a contact?');" onclick="event.stopPropagation()">
                                            @csrf
                                            <button class="action-btn" title="Convert to Contact" type="submit" style="color: var(--primary); border-color: var(--primary-light);">
                                                <i class="bi bi-person-plus-fill"></i>
                                            </button>
                                        </form>
                                      @php
    $canDeleteLead = auth()->user()->role == 2 || auth()->user()->role == 3 || auth()->id() == $lead->created_by;
@endphp
@if($canDeleteLead)
    <form action="{{ route('leads.destroy', $lead->id) }}" method="POST" class="d-inline" onsubmit="return confirm('WARNING! Are you sure you want to delete this lead? This is irreversible.');" onclick="event.stopPropagation()">
        @csrf
        @method('DELETE')
        <button class="action-btn delete" title="Delete" type="submit">
            <i class="bi bi-trash"></i>
        </button>
    </form>
@endif
                                    </div>
                                </td>
                            </tr>
                            {{-- Collapsible Follow-up Form Row --}}
                            <tr>
                                <td colspan="9" style="padding: 0; border: none;">
                                    <div class="collapse" id="followUpForm{{ $lead->id }}">
                                        <div class="followup-form-row">
                                            <form action="{{ route('leads.follow-up.store', $lead->id) }}" method="POST">
                                                @csrf
                                                <div class="row g-3 align-items-end">
                                                    <div class="col-md-2">
                                                        <label class="form-label" style="font-size: 13px; font-weight: 600; color: var(--text-secondary);">Follow-up Date</label>
                                                        <input type="date" name="follow_up_date" class="form-control" required>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <label class="form-label" style="font-size: 13px; font-weight: 600; color: var(--text-secondary);">Time</label>
                                                        <input type="time" name="follow_up_time" class="form-control" required>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <label class="form-label" style="font-size: 13px; font-weight: 600; color: var(--text-secondary);">Status</label>
                                                        <select name="status" class="form-select" required>
                                                          <option value="" disabled selected>Select</option>
                                                          <option value="New">New</option>
                                                          <option value="Attended">Attended</option>
                                                          <option value="Call Later">Call Later</option>
                                                          <option value="Not Interested">Not Interested</option>
                                                          <option value="Wrong Number">Wrong Number</option>
                                                          <option value="Quotation Sent">Quotation Sent</option>
                                                          <option value="Quotation Received">Quotation Received</option>
                                                          <option value="Customer">Customer</option>
                                                          <option value="Ex Customer">Ex Customer</option>
                                                          <option value="Cold">Cold</option>
                                                          <option value="Warm">Warm</option>
                                                          <option value="Hot">Hot</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label" style="font-size: 13px; font-weight: 600; color: var(--text-secondary);">Remarks</label>
                                                        <input type="text" name="remarks" class="form-control" placeholder="Optional remarks">
                                                    </div>
                                                    <div class="col-md-2">
                                                        <button type="submit" class="btn btn-primary-custom w-100">
                                                            <i class="bi bi-check-circle"></i> Save
                                                        </button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobile List View --}}
            <div class="lead-mobile-list">
                @foreach($leads as $lead)
                    @php
                        $initials = strtoupper(substr($lead->name, 0, 1)) . (strpos($lead->name, ' ') !== false ? strtoupper(substr($lead->name, strpos($lead->name, ' ') + 1, 1)) : '');
                        $bgColor = $colors[$loop->index % count($colors)];
                        $lastFollowUp = $lead->latestFollowUp;
                        $status = $lastFollowUp->status ?? 'N/A';
                        $statusClass = getLeadStatusClass($status);
                        $sequentialNumber = ($leads->currentPage() - 1) * $leads->perPage() + $loop->iteration;
                    @endphp
                    <div class="lead-mobile-card" data-bs-toggle="modal" data-bs-target="#viewLeadModal{{ $lead->id }}">
                        @if(auth()->user()->role == 1 || auth()->user()->role == 2)
                            <div class="position-absolute" style="top: 10px; left: 10px;" onclick="event.stopPropagation()">
                                <input type="checkbox" class="form-check-input lead-checkbox" value="{{ $lead->id }}">
                            </div>
                        @endif
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="d-flex align-items-center gap-3 flex-grow-1">
                                <div class="contact-avatar" style="background: {{ $bgColor }}; width: 40px; height: 40px; min-width: 40px; min-height: 40px;">
    {{ $initials }}
</div>
                                <div>
                                    <div class="contact-name">{{ $lead->name }}</div>
                                    <span class="status-badge {{ $statusClass }}">
                                        {{ $status }}
                                    </span>
                                </div>
                            </div>
                            <div class="d-flex gap-2">
                                @if($lead->phone)
                                    <a href="tel:{{ $lead->phone }}" class="action-btn" onclick="event.stopPropagation()">
                                        <i class="bi bi-telephone"></i>
                                        </a>
                                @endif
                                <button class="action-btn"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#followUpFormMobile{{ $lead->id }}"
                                        onclick="event.stopPropagation()">
                                    <i class="bi bi-plus-circle"></i>
                                </button>
                                
                                {{-- Dropdown for more actions --}}
                                <div class="dropdown">
                                    <button class="action-btn" type="button" id="dropdownMenuButton{{ $lead->id }}" data-bs-toggle="dropdown" aria-expanded="false" onclick="event.stopPropagation()">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton{{ $lead->id }}">
                                        <li><button class="dropdown-item" data-bs-toggle="modal" data-bs-target="#viewLeadModal{{ $lead->id }}"><i class="bi bi-eye me-2"></i>View Details</button></li>
                                        <li><a href="{{ route('leads.edit', $lead->id) }}" class="dropdown-item"><i class="bi bi-pencil me-2"></i>Edit</a></li>
                                        <li>
                                            <form action="{{ route('leads.convert', $lead->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to convert this lead to a contact?');">
                                                @csrf
                                                <button class="dropdown-item text-primary" type="submit">
                                                    <i class="bi bi-person-plus-fill me-2"></i>Convert to Contact
                                                </button>
                                            </form>
                                        </li>
                                       @php
    $canDeleteLead = auth()->user()->role == 2 || auth()->user()->role == 3 || auth()->id() == $lead->created_by;
@endphp
@if($canDeleteLead)
    <li>
        <form action="{{ route('leads.destroy', $lead->id) }}" method="POST" onsubmit="return confirm('WARNING! Are you sure you want to delete this lead? This is irreversible.');">
            @csrf
            @method('DELETE')
            <button class="dropdown-item text-danger" type="submit"><i class="bi bi-trash me-2"></i>Delete</button>
        </form>
    </li>
@endif
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="small lead-details">
                            <p class="mb-1"><i class="bi bi-envelope me-2"></i>{{ $lead->email ?: 'N/A' }}</p>
                            <p class="mb-1"><i class="bi bi-telephone me-2"></i>{{ $lead->phone ?: 'N/A' }}</p>
                            <p class="mb-0"><i class="bi bi-geo-alt me-2"></i>{{ $lead->city ?: 'N/A' }}</p>
                        </div>
                        
                        {{-- Mobile Follow-up Form --}}
                        <div class="collapse mt-3" id="followUpFormMobile{{ $lead->id }}">
                            <div class="followup-form-row" style="border-radius: 8px;">
                                <form action="{{ route('leads.follow-up.store', $lead->id) }}" method="POST">
                                    @csrf
                                    <div class="row g-3">
                                        <div class="col-12">
                                            <label class="form-label" style="font-size: 13px; font-weight: 600;">Date</label>
                                            <input type="date" name="follow_up_date" class="form-control" required>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label" style="font-size: 13px; font-weight: 600;">Status</label>
                                            <select name="status" class="form-select" required>
                                               <option value="" disabled selected>Select</option>
                                               <option value="New">New</option>
                                               <option value="Attended">Attended</option>
                                               <option value="Call Later">Call Later</option>
                                               <option value="Not Interested">Not Interested</option>
                                               <option value="Wrong Number">Wrong Number</option>
                                               <option value="Quotation Sent">Quotation Sent</option>
                                               <option value="Quotation Received">Quotation Received</option>
                                               <option value="Customer">Customer</option>
                                               <option value="Ex Customer">Ex Customer</option>
                                               <option value="Cold">Cold</option>
                                               <option value="Warm">Warm</option>
                                               <option value="Hot">Hot</option>
                                            </select>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label" style="font-size: 13px; font-weight: 600;">Remarks</label>
                                            <input type="text" name="remarks" class="form-control">
                                        </div>
                                        <div class="col-12 mt-3">
                                            <button type="submit" class="btn btn-primary-custom w-100">Save Follow-up</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <i class="bi bi-person-x"></i>
                <h5>No leads found</h5>
                <p>Start by adding your first lead or adjust your filters</p>
                @if(auth()->user()->canAddLead())
                    <button class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#addLeadModal">
                        <i class="bi bi-plus-circle"></i> Add Lead
                    </button>
                @endif
            </div>
        @endif
    </div>
    
    {{-- Pagination outside card on desktop, inside on mobile --}}
    <div class="d-none d-md-block mt-4">
        {{ $leads->appends(request()->query())->links() }}
    </div>
</div>

{{-- Add Lead Modal --}}
<div class="modal fade" id="addLeadModal" tabindex="-1" aria-labelledby="addLeadModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addLeadModalLabel">
                    <i class="bi bi-person-plus me-2"></i>Add New Lead
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('leads.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label fw-medium">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" placeholder="Enter full name" required style="height: 48px; border-radius: 8px;">
                        </div>

                       <div class="col-md-6">
    <label class="form-label fw-medium">Email Address</label>
    <input type="email" 
           name="email" 
           class="form-control" 
           placeholder="Enter email address" 
           style="height: 48px; border-radius: 8px;">
</div>

                        <div class="col-md-6">
                            <label class="form-label fw-medium">Phone Number<span class="text-danger">*</span></label>
                            <input type="text" name="phone" class="form-control" placeholder="Enter phone number" style="height: 48px; border-radius: 8px;">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-medium">Alternative Phone Number</label>
                            <input type="text" 
                                   name="alt_phone" 
                                   class="form-control" 
                                   placeholder="Enter alternative phone number" 
                                   style="height: 48px; border-radius: 8px;"
                                   onkeydown="return isNumberKey(event)"
                                   inputmode="numeric">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-medium">Upload Image</label>
                            <input type="file" 
                                   name="image" 
                                   class="form-control" 
                                   accept="image/*"
                                   style="height: 48px; border-radius: 8px;">
                            <small class="text-muted">Max size: 2MB (JPEG, PNG, JPG, GIF)</small>
                        </div>

                       <div class="col-md-12">
    <label class="form-label fw-medium">City<span class="text-danger">*</span></label>
    <select name="city" class="form-select" style="height: 48px; border-radius: 8px;">
        <option value="">Select District</option>
        <option value="Kozhikode">Kozhikode</option>
        <option value="Alappuzha">Alappuzha</option>
        <option value="Ernakulam">Ernakulam</option>
        <option value="Idukki">Idukki</option>
        <option value="Kannur">Kannur</option>
        <option value="Kasaragod">Kasaragod</option>
        <option value="Kollam">Kollam</option>
        <option value="Kottayam">Kottayam</option>
        <option value="Malappuram">Malappuram</option>
        <option value="Palakkad">Palakkad</option>
        <option value="Pathanamthitta">Pathanamthitta</option>
        <option value="Thiruvananthapuram">Thiruvananthapuram</option>
        <option value="Thrissur">Thrissur</option>
        <option value="Wayanad">Wayanad</option>
    </select>
</div>

                        <div class="col-md-12">
                            <label class="form-label fw-medium">Notes</label>
                            <textarea name="questions" class="form-control" rows="2" placeholder="Enter questions" style="border-radius: 8px;"></textarea>
                        </div>

                        <!--<div class="col-md-12">-->
                        <!--    <label class="form-label fw-medium">Answers</label>-->
                        <!--    <textarea name="answers" class="form-control" rows="2" placeholder="Enter answers" style="border-radius: 8px;"></textarea>-->
                        <!--</div>-->

                        <div class="col-md-6">
    <label class="form-label fw-medium">Creation Date</label>
    <input type="date" 
           name="creation_date" 
           class="form-control" 
           style="height: 48px; border-radius: 8px;" 
           value="{{ date('Y-m-d') }}"
           readonly
           disabled>
    <small class="text-muted"></small>
</div>

                        <div class="col-md-6">
                            <label class="form-label fw-medium">Quotation Date</label>
                            <input type="date" name="quotation_date" class="form-control" style="height: 48px; border-radius: 8px;">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-medium">Contact Person</label>
                            <input type="text" name="contact_person" class="form-control" placeholder="Enter contact person" style="height: 48px; border-radius: 8px;">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-medium">Source</label>
                            <select name="source" id="sourceSelect" class="form-select" style="height: 48px; border-radius: 8px;" onchange="toggleSourceInput(this)">
                                <option value="">Select source</option>
                                <option value="Facebook">Facebook</option>
                                <option value="Instagram">Instagram</option>
                                <option value="LinkedIn">LinkedIn</option>
                                <option value="WhatsApp">WhatsApp</option>
                                <option value="Phone Call">Phone Call</option>
                                <option value="Website">Website</option>
                                <option value="Referral">Referral</option>
                                <option value="Walk-in">Walk-in</option>
                                <option value="Other">Other</option>
                            </select>
                            <input type="text" name="source_other" id="sourceOther" class="form-control mt-2" placeholder="Please specify" style="height: 48px; border-radius: 8px; display: none;">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-medium">Sales Agent</label>
                            <input type="text" name="sales_agent" class="form-control" placeholder="Enter sales agent" style="height: 48px; border-radius: 8px;" value="{{ auth()->user()->name }}" readonly>
                        </div>
                        {{-- ⭐ NEW: Follow-up Section --}}
                        <div class="col-12">
                            <hr class="my-3">
                            <h6 class="fw-bold mb-3" style="color: var(--text-primary);">
                                <i class="bi bi-calendar-check me-2"></i>Initial Follow-up (Optional)
                            </h6>
                        </div>
                        
                        <div class="col-md-4">
                            <label class="form-label fw-medium">Follow-up Date</label>
                            <input type="date" 
                                   name="follow_up_date" 
                                   class="form-control" 
                                   style="height: 48px; border-radius: 8px;">
                        </div>
                        
                        <div class="col-md-4">
                            <label class="form-label fw-medium">Follow-up Status</label>
                            <select name="follow_up_status" class="form-select" style="height: 48px; border-radius: 8px;">
                                <option value="">Select status</option>
                                <option value="New">New</option>
                                <option value="Attended">Attended</option>
                                <option value="Call Later">Call Later</option>
                                <option value="Not Interested">Not Interested</option>
                                <option value="Wrong Number">Wrong Number</option>
                                <option value="Quotation Sent">Quotation Sent</option>
                                <option value="Quotation Received">Quotation Received</option>
                                <option value="Customer">Customer</option>
                                <option value="Ex Customer">Ex Customer</option>
                                <option value="Cold">Cold</option>
                                <option value="Warm">Warm</option>
                                <option value="Hot">Hot</option>
                            </select>
                        </div>
                        
                        <div class="col-md-4">
                            <label class="form-label fw-medium">Remarks</label>
                            <input type="text" 
                                   name="follow_up_remarks" 
                                   class="form-control" 
                                   placeholder="Optional remarks"
                                   style="height: 48px; border-radius: 8px;">
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="bi bi-check-circle"></i> Add Lead
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- View Lead Modals --}}
@foreach($leads as $lead)
<div class="modal fade" id="viewLeadModal{{ $lead->id }}" tabindex="-1" aria-labelledby="viewLeadModalLabel{{ $lead->id }}" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewLeadModalLabel{{ $lead->id }}">{{ $lead->name }} - Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="card shadow-sm" style="border-radius: var(--radius); border: 1px solid var(--border);">
                            <div class="card-body text-center">
                                @php
                                    $initials = strtoupper(substr($lead->name, 0, 1)) . (strpos($lead->name, ' ') !== false ? strtoupper(substr($lead->name, strpos($lead->name, ' ') + 1, 1)) : '');
                                    $bgColor = $colors[$loop->index % count($colors)];
                                @endphp
                                
                                <div class="d-flex justify-content-center mb-3">
                                    @if($lead->image)
                                        <img src="{{ asset('storage/' . $lead->image) }}" 
                                             alt="{{ $lead->name }}" 
                                             class="rounded"
                                             style="max-width: 200px; max-height: 200px; object-fit: cover; border: 3px solid var(--border);">
                                    @else
                                        <div class="rounded-circle text-white d-flex align-items-center justify-content-center"
                                            style="width: 80px; height: 80px; font-size: 32px; background: {{ $bgColor }};">
                                            {{ $initials }}
                                        </div>
                                    @endif
                                </div>
                                
                                <h5 class="mb-3" style="color: var(--text-primary);">{{ $lead->name }}</h5>
                                <hr>
                                @php
                                    $latestFollowUp = $lead->latestFollowUp;
                                    $creationDate = $lead->creation_date ? \Carbon\Carbon::parse($lead->creation_date)->format('j M Y') : '--';
                                    $quotationDate = $lead->quotation_date ? \Carbon\Carbon::parse($lead->quotation_date)->format('j M Y') : '--';

                                    $status = $latestFollowUp->status ?? 'N/A';
                                    $statusClass = getLeadStatusClass($status);
                                @endphp
                                <div class="text-start small">
                                    <p class="mb-2"><strong>Email:</strong> {{ $lead->email ?? '--' }}</p>
                                    <p class="mb-2"><strong>Phone:</strong> {{ $lead->phone ?? '--' }}</p>
                                    <p class="mb-2"><strong>Alternative Phone:</strong> {{ $lead->alt_phone ?? '--' }}</p>
                                    <p class="mb-2"><strong>City:</strong> {{ $lead->city ?? '--' }}</p>
                                    <p class="mb-2"><strong>Contact Person:</strong> {{ $lead->contact_person ?? '--' }}</p>
                                    <p class="mb-2"><strong>Source:</strong> {{ $lead->source ?? '--' }}</p>
                                    <p class="mb-2"><strong>Sales Agent:</strong> {{ $lead->sales_agent ?? '--' }}</p>
                                    <p class="mb-2"><strong>Creation Date:</strong> {{ $creationDate }}</p>
                                    <p class="mb-2"><strong>Quotation Date:</strong> {{ $quotationDate }}</p>
                                    
                                    <hr class="my-3">
                                    <p class="mb-2"><strong>Questions:</strong> {{ $lead->questions ?? '--' }}</p>
                                    <p class="mb-2"><strong>Answers:</strong> {{ $lead->answers ?? '--' }}</p>
                                    
                                    @if($lead->extra_data)
                                        <hr class="my-3">
                                        @foreach($lead->extra_data as $key => $value)
                                            <p class="mb-2"><strong>{{ ucwords(str_replace(['_', '-'], ' ', $key)) }}:</strong> {{ $value ?? '--' }}</p>
                                        @endforeach
                                    @endif

                                    <hr class="my-3">
                                    <p class="mb-2">
                                        <strong>Latest Status:</strong>
                                        <span class="status-badge {{ $statusClass }}">{{ $status }}</span>
                                    </p>
                                    <p class="mb-2"><strong>Latest Remarks:</strong> {{ $latestFollowUp->remarks ?? '--' }}</p>
                                    @if($latestFollowUp)
                                        <p class="text-muted">
                                            <i class="bi bi-clock-history"></i>
                                            {{ \Carbon\Carbon::parse($latestFollowUp->follow_up_date)->format('j M Y, g:i A') }}

                                        </p>
                                    @endif
                                </div>
                                @if($lead->phone)
                                    <a href="tel:{{ $lead->phone }}" class="btn btn-primary-custom mt-3 w-100">
                                        <i class="bi bi-telephone"></i>Call {{ $lead->phone }}
                                    </a>
                                @endif
                                <a href="{{ route('leads.edit', $lead->id) }}" class="btn btn-secondary-custom mt-2 w-100">
                                    <i class="bi bi-pencil"></i>Edit Lead
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-8">
                        <div class="card shadow-sm p-3" style="border-radius: var(--radius); border: 1px solid var(--border);">
                            <h5 class="fw-bold mb-3" style="color: var(--text-primary);">
                                <i class="bi bi-clock-history me-2"></i>Activity Timeline
                            </h5>
                            @if($lead->followUps->count())
                                <div style="max-height: 400px; overflow-y: auto;">
                                    @foreach($lead->followUps->sortByDesc('follow_up_date') as $followUp)
                                        @php $fuStatusClass = getLeadStatusClass($followUp->status ?? 'N/A'); @endphp
                                        <div class="alert d-flex align-items-start mb-3" style="background: var(--bg-main); border: 1px solid var(--border); border-radius: 10px;">
                                            <div class="me-3">
                                                <span class="btn btn-sm rounded-circle" style="background: rgba(174, 199, 54, 0.1); color: var(--primary); width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                                    <i class="bi bi-gear-fill"></i>
                                                </span>
                                            </div>
                                            <div class="flex-grow-1">
                                                <div class="mb-1">
                                                    <strong>Status:</strong>
                                                    <span class="status-badge {{ $fuStatusClass }}">{{ $followUp->status ?? 'N/A' }}</span>
                                                </div>
                                                <small class="text-muted">
                                                    {{ \Carbon\Carbon::parse($followUp->follow_up_date)->format('j M Y, g:i A') }}
                                                    — By {{ $lead->name }}
                                                </small>
                                                @if($followUp->remarks)
                                                    <p class="mt-2 mb-0 small">{{ $followUp->remarks }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-muted text-center py-4">
                                    <i class="bi bi-clock-history" style="font-size: 48px; opacity: 0.3;"></i>
                                    <p>No follow-ups found.</p>
                                </div>
                            @endif

                            <hr class="my-4">
                            <h6 class="fw-bold mb-3" style="color: var(--text-primary);">Add Follow-Up</h6>
                            <form action="{{ route('leads.follow-up.store', $lead->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="contact_id" value="{{ $lead->id }}">
                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <label class="form-label" style="font-size: 13px; font-weight: 600;">Date</label>
                                        <input type="date" name="follow_up_date" class="form-control" required style="height: 44px; border-radius: 8px;">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label" style="font-size: 13px; font-weight: 600;">Time</label>
                                        <input type="time" name="follow_up_time" class="form-control" required style="height: 44px; border-radius: 8px;">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label" style="font-size: 13px; font-weight: 600;">Status</label>
                                        <select name="status" class="form-select" required style="height: 44px; border-radius: 8px;">
                                            <option value="" disabled selected>Select</option>
                                            <option value="New">New</option>
                                            <option value="Attended">Attended</option>
                                            <option value="Call Later">Call Later</option>
                                            <option value="Not Interested">Not Interested</option>
                                            <option value="Wrong Number">Wrong Number</option>
                                            <option value="Quotation Sent">Quotation Sent</option>
                                            <option value="Quotation Received">Quotation Received</option>
                                            <option value="Customer">Customer</option>
                                            <option value="Ex Customer">Ex Customer</option>
                                            <option value="Cold">Cold</option>
                                            <option value="Warm">Warm</option>
                                            <option value="Hot">Hot</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label" style="font-size: 13px; font-weight: 600;">Remarks</label>
                                        <input type="text" name="remarks" class="form-control" placeholder="Optional" style="height: 44px; border-radius: 8px;">
                                    </div>
                                </div>
                                <div class="text-end mt-3">
                                    <button class="btn btn-primary-custom">
                                        <i class="bi bi-check-circle"></i> Add Follow-Up
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endforeach
{{-- NEW: Custom Pagination with Arrows --}}
@if($leads->hasPages())
<div class="pagination-wrapper">
    <div style="width: 100%; text-align: center;">
        {{-- Pagination Info --}}
        <div class="pagination-info">
            Showing {{ $leads->firstItem() ?? 0 }} to {{ $leads->lastItem() ?? 0 }} of {{ $leads->total() }} results
        </div>

        {{-- Custom Pagination with Arrows --}}
        <ul class="pagination">
            {{-- Previous Page Link --}}
            @if ($leads->onFirstPage())
                <li class="page-item disabled">
                    <span class="page-link">
                        <i class="bi bi-chevron-left"></i>
                        Previous
                    </span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $leads->appends(request()->query())->previousPageUrl() }}" rel="prev">
                        <i class="bi bi-chevron-left"></i>
                        Previous
                    </a>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @php
                $currentPage = $leads->currentPage();
                $lastPage = $leads->lastPage();
                $onEachSide = 1;
            @endphp

            {{-- First Page --}}
            @if ($currentPage > 3)
                <li class="page-item">
                    <a class="page-link" href="{{ $leads->appends(request()->query())->url(1) }}">1</a>
                </li>
            @endif

            {{-- Left Ellipsis --}}
            @if ($currentPage > 4)
                <li class="page-item disabled">
                    <span class="page-link">...</span>
                </li>
            @endif

            {{-- Page Numbers Around Current Page --}}
            @for ($page = max(1, $currentPage - $onEachSide); $page <= min($lastPage, $currentPage + $onEachSide); $page++)
                @if ($page == $currentPage)
                    <li class="page-item active">
                        <span class="page-link">{{ $page }}</span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $leads->appends(request()->query())->url($page) }}">{{ $page }}</a>
                    </li>
                @endif
            @endfor

            {{-- Right Ellipsis --}}
            @if ($currentPage < $lastPage - 3)
                <li class="page-item disabled">
                    <span class="page-link">...</span>
                </li>
            @endif

            {{-- Last Page --}}
            @if ($currentPage < $lastPage - 2)
                <li class="page-item">
                    <a class="page-link" href="{{ $leads->appends(request()->query())->url($lastPage) }}">{{ $lastPage }}</a>
                </li>
            @endif

            {{-- Next Page Link --}}
            @if ($leads->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="{{ $leads->appends(request()->query())->nextPageUrl() }}" rel="next">
                        Next
                        <i class="bi bi-chevron-right"></i>
                    </a>
                </li>
            @else
                <li class="page-item disabled">
                    <span class="page-link">
                        Next
                        <i class="bi bi-chevron-right"></i>
                    </span>
                </li>
            @endif
        </ul>
    </div>
</div>
@endif
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const searchForm = document.getElementById('searchFilterForm');
    const mobileSearchBtn = document.getElementById('mobileSearchBtn');

    // AJAX Live Search functionality
    let searchTimeout;
    if (searchInput && searchForm) {
        // Auto-search as user types (with debounce)
        searchInput.addEventListener('input', function(e) {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                performAjaxSearch();
            }, 800); // Wait 800ms after user stops typing
        });

        // Keep Enter key support for immediate search
        searchInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                clearTimeout(searchTimeout); // Cancel pending auto-search
                performAjaxSearch();
            }
        });
    }

    // Function to perform AJAX search
    function performAjaxSearch() {
        const formData = new FormData(searchForm);
        const params = new URLSearchParams(formData);
        const currentUrl = searchForm.action;
        
        // Update URL without reload
        const newUrl = currentUrl + '?' + params.toString();
        window.history.pushState({}, '', newUrl);
        
        // Get container elements
        const tableBody = document.querySelector('.leads-table tbody');
        const mobileList = document.querySelector('.lead-mobile-list');
        const tableCard = document.querySelector('.contacts-table-card');
        
        // Fetch new results
        fetch(newUrl, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.text())
        .then(html => {
            // Create a temporary DOM to parse response
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            
            // Update desktop table tbody
            const newTableBody = doc.querySelector('.leads-table tbody');
            if (tableBody && newTableBody) {
                tableBody.innerHTML = newTableBody.innerHTML;
            }
            
            // Update mobile list
            const newMobileList = doc.querySelector('.lead-mobile-list');
            if (mobileList && newMobileList) {
                mobileList.innerHTML = newMobileList.innerHTML;
            }
            
            // Update entire table card if table structure changes (like empty state)
            const newTableCard = doc.querySelector('.contacts-table-card');
            if (tableCard && newTableCard && !newTableBody) {
                tableCard.innerHTML = newTableCard.innerHTML;
            }
            
            // Update pagination if exists
            const paginationWrapper = document.querySelector('.pagination-wrapper');
            const newPagination = doc.querySelector('.pagination-wrapper');
            if (paginationWrapper && newPagination) {
                paginationWrapper.innerHTML = newPagination.innerHTML;
            }
            
            // Keep search input focused
            searchInput.focus();
        })
        .catch(error => {
            console.error('Search error:', error);
        });
    }

    // Handle mobile search button click
    if (mobileSearchBtn && searchForm) {
        mobileSearchBtn.addEventListener('click', function() {
            searchForm.submit();
        });
    }

    // Mobile-specific enhancements for modal focus
    if (window.innerWidth <= 768) {
        const modal = document.getElementById('addLeadModal');
        if (modal) {
            modal.addEventListener('shown.bs.modal', function() {
                const firstInput = modal.querySelector('input[name="name"]');
                if (firstInput) {
                    setTimeout(() => firstInput.focus(), 100);
                }
            });
        }
    }
    
    // Bulk delete functionality
    if (!document.getElementById('selectAllLeads')) {
        return;
    }
    
    const selectAllCheckbox = document.getElementById('selectAllLeads');
    const leadCheckboxes = document.querySelectorAll('.lead-checkbox');
    const deleteButtons = document.querySelectorAll('.action-btn.delete');
    
    // Select/Deselect All
    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function() {
            leadCheckboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            updateDeleteButtons();
        });
    }
    
    // Individual checkbox change
    leadCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            updateSelectAllCheckbox();
            updateDeleteButtons();
        });
    });
    
    // Update "Select All" checkbox state
    function updateSelectAllCheckbox() {
        if (!selectAllCheckbox) return;
        
        const totalCheckboxes = leadCheckboxes.length;
        const checkedCheckboxes = document.querySelectorAll('.lead-checkbox:checked').length;
        
        selectAllCheckbox.checked = totalCheckboxes > 0 && checkedCheckboxes === totalCheckboxes;
        selectAllCheckbox.indeterminate = checkedCheckboxes > 0 && checkedCheckboxes < totalCheckboxes;
    }
    
    // Update delete buttons appearance based on selection
    function updateDeleteButtons() {
        const checkedCheckboxes = document.querySelectorAll('.lead-checkbox:checked');
        const selectedCount = checkedCheckboxes.length;
        
        deleteButtons.forEach(btn => {
            const icon = btn.querySelector('i');
            
            if (selectedCount > 1) {
                btn.classList.add('bulk-mode');
                btn.setAttribute('data-bulk', 'true');
                btn.title = `Delete ${selectedCount} selected leads`;
                if (icon) {
                    icon.className = 'bi bi-trash-fill';
                }
            } else {
                btn.classList.remove('bulk-mode');
                btn.removeAttribute('data-bulk');
                btn.title = 'Delete';
                if (icon) {
                    icon.className = 'bi bi-trash';
                }
            }
        });
    }
    
    // Intercept form submissions for delete buttons
    deleteButtons.forEach(deleteBtn => {
        const form = deleteBtn.closest('form');
        if (form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                const checkedCheckboxes = document.querySelectorAll('.lead-checkbox:checked');
                
                if (checkedCheckboxes.length > 1) {
                    handleBulkDelete(checkedCheckboxes);
                } else {
                    if (confirm('Are you sure you want to delete this lead?')) {
                        form.removeEventListener('submit', arguments.callee);
                        form.submit();
                    }
                }
            });
        }
    });
    
    function handleBulkDelete(checkedCheckboxes) {
        const leadIds = Array.from(checkedCheckboxes).map(cb => cb.value);
        
        if (!confirm(`Are you sure you want to delete ${leadIds.length} lead(s)? This action cannot be undone.`)) {
            return;
        }
        
        deleteButtons.forEach(btn => {
            btn.disabled = true;
            btn.style.opacity = '0.6';
        });
        
        fetch('{{ route("leads.bulk-delete") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ lead_ids: leadIds })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                window.location.reload();
            } else {
                alert('Error: ' + data.message);
                deleteButtons.forEach(btn => {
                    btn.disabled = false;
                    btn.style.opacity = '1';
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while deleting leads.');
            deleteButtons.forEach(btn => {
                btn.disabled = false;
                btn.style.opacity = '1';
            });
        });
    }
    
    updateDeleteButtons();
});

// Toggle source input field
function toggleSourceInput(selectElement) {
    const sourceOther = document.getElementById('sourceOther');
    const sourceSelect = document.getElementById('sourceSelect');
    
    if (selectElement.value === 'Other') {
        sourceOther.style.display = 'block';
        sourceOther.required = true;
        sourceSelect.removeAttribute('name');
        sourceOther.setAttribute('name', 'source');
    } else {
        sourceOther.style.display = 'none';
        sourceOther.required = false;
        sourceOther.removeAttribute('name');
        sourceSelect.setAttribute('name', 'source');
    }
}

// Number key validation
function isNumberKey(evt) {
    var charCode = (evt.which) ? evt.which : evt.keyCode;
    if (charCode > 31 && (charCode < 48 || charCode > 57) && charCode !== 8 && charCode !== 46) {
        return false;
    }
    return true;
}
</script>
<script>
// ... existing code ...

// Toggle source input field for Lead
function toggleSourceInputLead(selectElement) {
    const sourceOther = document.getElementById('sourceOtherLead');
    const sourceSelect = document.getElementById('sourceSelectLead');
    
    if (selectElement.value === 'Other') {
        sourceOther.style.display = 'block';
        sourceOther.required = true;
        sourceSelect.removeAttribute('name');
        sourceOther.setAttribute('name', 'source');
    } else {
        sourceOther.style.display = 'none';
        sourceOther.required = false;
        sourceOther.removeAttribute('name');
        sourceSelect.setAttribute('name', 'source');
    }
}

// ... rest of existing code ...
</script>
@include('partials.followup_modal')
@endsection


