<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAppointmentRequest;
use App\Models\Appointment;
use App\Models\CompanyAbout;
use App\Models\CompanyStatistic;
use App\Models\HeroSection;
use App\Models\OurPrinciple;
use App\Models\OurTeam;
use App\Models\Product;
use App\Models\ProjectClient;
use App\Models\Testimonial;
use Illuminate\Support\Facades\DB;

class FrontController extends Controller
{
    public function index()
    {
        $statistics = CompanyStatistic::take(4)->get();
        $principles = OurPrinciple::take(3)->get();
        $clients = ProjectClient::take(10)->get();
        $products = Product::orderBy('created_at', 'desc')->take(3)->get();
        $teams = OurTeam::orderBy('created_at', 'desc')->take(7)->get();
        $testimonials = Testimonial::orderBy('created_at', 'desc')->take(4)->get();
        $heroSection = HeroSection::orderBy('created_at', 'desc')->take(1)->get();
        return view('front.index', compact(
            'statistics',
            'principles',
            'clients',
            'products',
            'teams',
            'testimonials',
            'heroSection'
        ));
    }

    public function team()
    {
        $teams = OurTeam::orderBy('created_at', 'desc')->get();
        $statistics = CompanyStatistic::take(4)->get();
        return view('front.team', compact('teams',  'statistics'));
    }

    public function about()
    {
        $statistics = CompanyStatistic::take(4)->get();
        $abouts = CompanyAbout::take(2)->get();

        $clients = ProjectClient::take(10)->get();
        // $products = Product::orderBy('created_at', 'desc')->take(3)->get();
        return view('front.about', compact('statistics', 'abouts', 'clients'));
    }

    public function appointment()
    {
        $testimonials = Testimonial::orderBy('created_at', 'desc')->take(4)->get();
        $products = Product::orderBy('created_at', 'desc')->take(3)->get();
        $clients = ProjectClient::take(10)->get();
        return view('front.appointment', compact('testimonials', 'products', 'clients'));
    }

    public function appointment_store(StoreAppointmentRequest $request)
    {
        DB::transaction(function () use ($request) {
            $validated = $request->validated();
            $newAppointment = Appointment::create($validated);
        });

        return redirect()->route('front.index');
    }
}
