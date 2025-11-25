<aside class="main-sidebar sidebar-dark-primary elevation-4">

    <a href="{{ url('/') }}" class="brand-link text-center">
        <span class="brand-text font-weight-light">LSPTrack</span>
    </a>

    <div class="sidebar">

        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" role="menu">

                {{-- Dashboard --}}
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-header">MASTER</li>

                <li class="nav-item">
                    <a href="{{ route('construction-information.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-info-circle"></i>
                        <p>Construction Information</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('unit-details.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-th"></i>
                        <p>Unit Details</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('product-details.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-box"></i>
                        <p>Product Details</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('users.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-users"></i>
                        <p>Users</p>
                    </a>
                </li>

                <li class="nav-header">CONSTRUCTION SITES</li>

                <li class="nav-item">
                    <a href="{{ route('site-details.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-city"></i>
                        <p>Site Details</p>
                    </a>
                </li>

                {{-- Site Accounts --}}
                <li class="nav-item has-treeview">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-file-invoice-dollar"></i>
                        <p>Site Accounts <i class="right fas fa-angle-left"></i></p>
                    </a>

                    <ul class="nav nav-treeview ml-3">
                        <li class="nav-item">
                            <a href="{{ route('supervisor-accounts.index') }}" class="nav-link">
                                <i class="fas fa-user-tie nav-icon"></i>
                                <p>Supervisor Accounts</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('office-expense.index') }}" class="nav-link">
                                <i class="fas fa-wallet nav-icon"></i>
                                <p>Office Expense</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a href="{{ route('material-register.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-warehouse"></i>
                        <p>Material Register</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('labor-register.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-users-cog"></i>
                        <p>Labor Register</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('supervisor-ta.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-car-side"></i>
                        <p>Supervisor TA</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('transport-charge.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-truck"></i>
                        <p>Transport Charge</p>
                    </a>
                </li>

                <li class="nav-header">OFFICE ACCOUNTS</li>

                <li class="nav-item">
                    <a href="{{ route('petty-cash.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-money-bill"></i>
                        <p>Petty Cash</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('other-expense.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-receipt"></i>
                        <p>Other Expense</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('drawing-design-details.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-drafting-compass"></i>
                        <p>Drawing & Design Details</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('employee-salary-expense.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-user-clock"></i>
                        <p>Employee Salary Expense</p>
                    </a>
                </li>

                <li class="nav-header">PURCHASE</li>

                <li class="nav-item">
                    <a href="{{ route('purchase-entry.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-cart-arrow-down"></i>
                        <p>Purchase Entry List</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('payment-given.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-hand-holding-usd"></i>
                        <p>Payment Given List</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('payment-pending.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-hourglass-half"></i>
                        <p>Payment Pending List</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('tax-report-purchase.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-file-invoice"></i>
                        <p>Tax Report Purchase</p>
                    </a>
                </li>

                <li class="nav-header">CONTACTS & DETAILS</li>

                <li class="nav-item">
                    <a href="{{ route('contractor-bank-details.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-university"></i>
                        <p>Contractor Bank Details</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('employee-bank-details.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-id-card"></i>
                        <p>Employee Bank Details</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('contractor-profiles.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-user-tie"></i>
                        <p>Contractor Profiles</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('employee-profiles.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-user"></i>
                        <p>Employee Profiles</p>
                    </a>
                </li>

                <li class="nav-header">QUOTATION</li>

                <li class="nav-item">
                    <a href="{{ route('quotation-category.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-layer-group"></i>
                        <p>Category</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('quotation-products.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-boxes"></i>
                        <p>Products</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('quotation-list.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-scroll"></i>
                        <p>Quotation List</p>
                    </a>
                </li>

                <li class="nav-header">REPORTS</li>

                {{-- Customer & Audit --}}
                <li class="nav-item has-treeview">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-chart-bar"></i>
                        <p>Customer Report <i class="right fas fa-angle-left"></i></p>
                    </a>

                    <ul class="nav nav-treeview ml-3">
                        <li class="nav-item">
                            <a href="{{ route('customer-report.index') }}" class="nav-link">
                                <p>Customer</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('audit-report.index') }}" class="nav-link">
                                <p>Audit Report</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a href="{{ route('site-report.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-map"></i>
                        <p>Site Report</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('site-stage-wise-profit.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-chart-line"></i>
                        <p>Stage wise Profit Report</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('completed-stage-profit.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-check-circle"></i>
                        <p>Completed Stage Profit</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('monthly-net-profit.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-calendar-week"></i>
                        <p>Monthly Net Profit</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('yearly-net-profit.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-calendar-alt"></i>
                        <p>Yearly Net Profit</p>
                    </a>
                </li>

                <li class="nav-header">BACKUP</li>

                <li class="nav-item">
                    <a href="{{ route('backup.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-database"></i>
                        <p>Backup</p>
                    </a>
                </li>

            </ul>
        </nav>

    </div>
</aside>