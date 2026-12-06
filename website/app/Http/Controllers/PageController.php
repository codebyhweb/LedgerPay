<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home');
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function products(): View
    {
        return view('pages.products');
    }

    public function wallet(): View
    {
        return view('pages.wallet');
    }

    public function bills(): View
    {
        return view('pages.bills');
    }

    public function transfers(): View
    {
        return view('pages.transfers');
    }

    public function security(): View
    {
        return view('pages.security');
    }

    public function fees(): View
    {
        return view('pages.fees');
    }

    public function compliance(): View
    {
        return view('pages.compliance');
    }

    public function privacy(): View
    {
        return view('pages.privacy');
    }

    public function terms(): View
    {
        return view('pages.terms');
    }

    public function careers(): View
    {
        return view('pages.careers');
    }

    public function partnerships(): View
    {
        return view('pages.partnerships');
    }

    public function download(): View
    {
        return view('pages.download');
    }

    public function referral(): View
    {
        return view('pages.referral');
    }
}
