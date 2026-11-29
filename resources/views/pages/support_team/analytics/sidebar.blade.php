<div class="card shadow-sm mb-4 mb-lg-0" style="border-radius: 12px; border: 1px solid #E5E7EB; overflow: hidden; background: #FFFFFF;">
    <div class="p-3 border-bottom" style="background: #FAF8F2;">
        <h6 class="font-weight-bold mb-0 text-dark" style="font-size: 15px; letter-spacing: -0.2px;">
            <i class="icon-stats-growth mr-2" style="color: #063D2E;"></i> Analytics
        </h6>
    </div>
    <div class="list-group list-group-flush" style="font-size: 13.5px;">
        <a href="{{ route('admin.analytics.signup_users') }}" 
           class="list-group-item list-group-item-action d-flex align-items-center justify-content-between py-2.5 px-3 {{ Route::is('admin.analytics.signup_users') ? 'font-weight-bold text-success' : 'text-dark' }}" 
           style="{{ Route::is('admin.analytics.signup_users') ? 'background: #F0FDF4; border-left: 3px solid #16A34A;' : '' }}">
            <span>Signup User</span>
            <i class="icon-arrow-right5 font-size-xs opacity-50"></i>
        </a>
        <a href="{{ route('admin.analytics.active_users') }}" 
           class="list-group-item list-group-item-action d-flex align-items-center justify-content-between py-2.5 px-3 {{ Route::is('admin.analytics.active_users') ? 'font-weight-bold text-success' : 'text-dark' }}" 
           style="{{ Route::is('admin.analytics.active_users') ? 'background: #F0FDF4; border-left: 3px solid #16A34A;' : '' }}">
            <span>Active User</span>
            <i class="icon-arrow-right5 font-size-xs opacity-50"></i>
        </a>
        <a href="{{ route('admin.analytics.enrollments') }}" 
           class="list-group-item list-group-item-action d-flex align-items-center justify-content-between py-2.5 px-3 {{ Route::is('admin.analytics.enrollments') ? 'font-weight-bold text-success' : 'text-dark' }}" 
           style="{{ Route::is('admin.analytics.enrollments') ? 'background: #F0FDF4; border-left: 3px solid #16A34A;' : '' }}">
            <span>New Enrollment</span>
            <i class="icon-arrow-right5 font-size-xs opacity-50"></i>
        </a>
        <a href="{{ route('admin.analytics.revenue') }}" 
           class="list-group-item list-group-item-action d-flex align-items-center justify-content-between py-2.5 px-3 {{ Route::is('admin.analytics.revenue') ? 'font-weight-bold text-success' : 'text-dark' }}" 
           style="{{ Route::is('admin.analytics.revenue') ? 'background: #F0FDF4; border-left: 3px solid #16A34A;' : '' }}">
            <span>Revenue</span>
            <i class="icon-arrow-right5 font-size-xs opacity-50"></i>
        </a>
        <a href="{{ route('admin.analytics.digital_products') }}" 
           class="list-group-item list-group-item-action d-flex align-items-center justify-content-between py-2.5 px-3 {{ Route::is('admin.analytics.digital_products') ? 'font-weight-bold text-success' : 'text-dark' }}" 
           style="{{ Route::is('admin.analytics.digital_products') ? 'background: #F0FDF4; border-left: 3px solid #16A34A;' : '' }}">
            <span>Digital Product</span>
            <i class="icon-arrow-right5 font-size-xs opacity-50"></i>
        </a>
        <a href="{{ route('admin.analytics.transactions') }}" 
           class="list-group-item list-group-item-action d-flex align-items-center justify-content-between py-2.5 px-3 {{ Route::is('admin.analytics.transactions') ? 'font-weight-bold text-success' : 'text-dark' }}" 
           style="{{ Route::is('admin.analytics.transactions') ? 'background: #F0FDF4; border-left: 3px solid #16A34A;' : '' }}">
            <span>Transaction</span>
            <i class="icon-arrow-right5 font-size-xs opacity-50"></i>
        </a>
        <a href="{{ route('admin.analytics.reports_download') }}" 
           class="list-group-item list-group-item-action d-flex align-items-center justify-content-between py-2.5 px-3 {{ Route::is('admin.analytics.reports_download') ? 'font-weight-bold text-success' : 'text-dark' }}" 
           style="{{ Route::is('admin.analytics.reports_download') ? 'background: #F0FDF4; border-left: 3px solid #16A34A;' : '' }}">
            <span>Reports Download</span>
            <i class="icon-arrow-right5 font-size-xs opacity-50"></i>
        </a>
        <a href="{{ route('admin.analytics.affiliate') }}" 
           class="list-group-item list-group-item-action d-flex align-items-center justify-content-between py-2.5 px-3 {{ Route::is('admin.analytics.affiliate') ? 'font-weight-bold text-success' : 'text-dark' }}" 
           style="{{ Route::is('admin.analytics.affiliate') ? 'background: #F0FDF4; border-left: 3px solid #16A34A;' : '' }}">
            <span>Reports Affiliate</span>
            <i class="icon-arrow-right5 font-size-xs opacity-50"></i>
        </a>
    </div>
</div>
