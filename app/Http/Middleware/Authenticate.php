<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string
     */
    protected function redirectTo($request)
    {
        if (!$request->expectsJson()) {
            if ($request->hasSession()) {
                $request->session()->flash('notify_type', 'warning');
                $request->session()->flash('notify_title', 'Not Logged In');
                $request->session()->flash('notify_msg', 'Please log in to your AL-TAQWA account to access this dashboard.');
            }
            return route('login');
        }
    }
}
