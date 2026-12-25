<?php

namespace App\Http\Controllers;

use App\Models\HomeLink;
use App\Models\HomeNews;
use App\Models\HomeProgram;
use App\Models\HomeQuickAccessCard;
use App\Models\HomeSetting;
use App\Models\SchoolProfile;
use Illuminate\View\View;

class HomeController extends Controller
{
    /** Display the database-driven front page. */
    public function index(): View
    {
        $home = HomeSetting::current();
        $school = SchoolProfile::query()->first();

        $quickAccessCards = HomeQuickAccessCard::active()->ordered()->get();
        $programs = HomeProgram::active()->ordered()->get();
        $news = HomeNews::active()->ordered()->get();
        $footerLinks = HomeLink::active()->ofType('footer')->ordered()->get();
        $socialLinks = HomeLink::active()->ofType('social')->ordered()->get();

        return view('welcome', compact(
            'home',
            'school',
            'quickAccessCards',
            'programs',
            'news',
            'footerLinks',
            'socialLinks',
        ));
    }
}
