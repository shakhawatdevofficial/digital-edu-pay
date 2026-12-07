<?php

namespace App\Http\Middleware;

use App\Models\Subscription;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureInstituteHasSubscription
{
    /**
     * Routes accessible even without an active subscription.
     */
    protected array $allowedRoutes = [
        'school.dashboard',
        'school.subscriptions*',
        'school.pricing-plans',
        'school.checkout*',
        'school.apply-coupon',
        'school.payment.*',
        'school.payments',
        'school.payments.invoice',
        'school.profile*',
        'school.password*',
        'school.tickets.*',
        'school.notifications.*',
        'school.invoice*',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        if ($request->routeIs($this->allowedRoutes)) {
            return $next($request);
        }

        $hasActiveSub = Subscription::where('user_id', auth()->id())
            ->where('status', 'active')
            ->where('ends_at', '>', now())
            ->exists();

        if (! $hasActiveSub) {
            return redirect()
                ->route('school.pricing-plans')
                ->with('error', 'Please buy any package to activate this feature.');
        }

        return $next($request);
    }
}
