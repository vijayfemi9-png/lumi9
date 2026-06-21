<?php

namespace App\Http\Controllers;

use Dymantic\InstagramFeed\Profile;
use Dymantic\InstagramFeed\InstagramFeed;

class InstagramController extends Controller
{
    public function redirectToInstagram()
    {
        $profile = Profile::firstOrCreate(['username' => 'femi9']);
        return redirect($profile->getInstagramAuthUrl());
    }

    public function handleAuthCallback()
    {
        // Handled automatically by the package via its own routes
    }

    public function authSuccess()
    {
        return redirect('/')->with('success', 'Instagram connected successfully!');
    }

    public function authFailure()
    {
        return redirect('/')->with('error', 'Instagram connection failed. Please try again.');
    }
}
