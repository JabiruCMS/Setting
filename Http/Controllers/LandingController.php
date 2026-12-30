<?php

namespace Modules\Setting\Http\Controllers;

use Illuminate\Routing\Controller;

class LandingController extends Controller
{
    /**
     * The address of a site that has no frontend theme: the admin theme's landing page.
     * An admin theme without one sends the visitor to the sign-in page.
     */
    public function index()
    {
        if (view()->exists('landing')) {
            return view('landing');
        }

        return redirect()->route('login');
    }
}
