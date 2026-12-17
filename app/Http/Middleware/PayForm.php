<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PayForm
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        
        if (!$user) {
            return redirect()->route('login');
        }
        
        $form = $user->getForm;
        
        // If no form exists, redirect to create form first
        if (!$form) {
            return redirect()->route('form.submission')->with('info', 'Silakan lengkapi form pendaftaran terlebih dahulu.');
        }
        
        // Allow access if form exists - users can fill data before payment approval
        // This allows regular students to fill their personal data while waiting for payment approval
        return $next($request);
    }
}
