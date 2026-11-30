<?php

namespace App\Http\Middleware;

use App\Models\Company;
use App\Services\TenantContextService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IdentifyTenant
{
    public function __construct(
        protected TenantContextService $tenantContext
    ) {}

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            $user = auth()->user();

            if ($user->isSuperAdmin()) {
                $this->tenantContext->setIsSuperAdmin(true);
                $this->tenantContext->setBypassTenant(true);
                $this->tenantContext->setAllBranchAccess(true);

                // Resolve Super Admin's inspected tenant company from header, query, session, or default active company
                $explicitCompanyId = $request->header('X-Tenant-ID') ?? $request->query('scoped_company_id');
                if ($explicitCompanyId) {
                    session(['scoped_company_id' => (int) $explicitCompanyId]);
                }

                $scopedCompanyId = $explicitCompanyId ?? session('scoped_company_id');
                $company = $scopedCompanyId
                    ? Company::find($scopedCompanyId)
                    : (Company::where('status', 'active')->orderBy('id')->first() ?? Company::orderBy('id')->first());

                if ($company) {
                    $this->tenantContext->setCompany($company);
                    $activeBranchId = session('active_branch_id');
                    if ($activeBranchId) {
                        $this->tenantContext->setBranchId((int) $activeBranchId);
                    }
                }
            } elseif ($user->company_id) {
                $this->tenantContext->setIsSuperAdmin(false);
                // Standard Tenant User
                $company = Company::find($user->company_id);

                if (!$company) {
                    auth()->logout();
                    return redirect()->route('login')->withErrors(['email' => 'Assigned transport company not found.']);
                }

                if ($company->status !== 'active') {
                    auth()->logout();
                    return redirect()->route('login')->withErrors([
                        'email' => sprintf('Your company account is currently [%s]. Please contact platform support.', $company->status)
                    ]);
                }

                $this->tenantContext->setCompany($company);

                // Resolve active branch
                $activeBranchId = session('active_branch_id', $user->branch_id);
                $this->tenantContext->setBranchId($activeBranchId ? (int) $activeBranchId : null);

                // Check branch-wide access permissions
                if ($user->isTenantAdmin() || $user->hasPermission('all_branches_access')) {
                    $this->tenantContext->setAllBranchAccess(true);
                }
            }
        }

        return $next($request);
    }
}

