@extends('layouts.app')

@section('title', 'Download Paytrel — Available for iOS & Android')
@section('meta_description', 'Download the Paytrel mobile application for iPhone and Android. Manage your wallet, bank transfers, and bills in one place.')

@section('content')
    <section class="bg-paytrel-navy text-white py-16 sm:py-24 border-b border-paytrel-navy700">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span class="text-xs font-bold uppercase tracking-widest text-paytrel-mint">Get the Mobile App</span>
            <h1 class="text-4xl sm:text-5xl font-bold font-sora tracking-tight mt-3 mb-6">
                Take calm control of your everyday money.
            </h1>
            <p class="text-base sm:text-lg text-paytrel-fog max-w-2xl mx-auto mb-8">
                Available on iOS and Android. Simple, fast, and engineered with bank-grade biometric protection.
            </p>
        </div>
    </section>

    <section class="py-20 sm:py-24 bg-white border-b border-paytrel-cloud">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- iOS Card -->
                <div class="p-8 sm:p-10 rounded-3xl bg-paytrel-mist border border-paytrel-cloud flex flex-col justify-between space-y-6">
                    <div>
                        <div class="w-14 h-14 rounded-2xl bg-white border border-paytrel-cloud flex items-center justify-center text-paytrel-navy mb-6 shadow-sm">
                            <i data-lucide="apple" class="w-8 h-8"></i>
                        </div>
                        <h3 class="text-2xl font-bold font-sora text-paytrel-navy mb-2">Apple iOS</h3>
                        <p class="text-sm text-paytrel-slate leading-relaxed mb-4">
                            Optimized for iPhone with native Face ID authentication, biometric session locking, and dynamic status updates.
                        </p>
                        <div class="text-xs text-paytrel-steel space-y-1">
                            <div>• Requires iOS 15.0 or later</div>
                            <div>• Compatible with iPhone and iPad</div>
                        </div>
                    </div>
                    <div class="pt-4 border-t border-paytrel-cloud">
                        <a href="https://apps.apple.com" target="_blank" rel="noopener noreferrer" class="w-full text-center py-3.5 rounded-full bg-paytrel-navy text-white font-bold text-sm hover:bg-paytrel-navy700 transition font-sora flex items-center justify-center gap-2">
                            <i data-lucide="apple" class="w-4 h-4"></i>
                            Download on App Store
                        </a>
                    </div>
                </div>

                <!-- Android Card -->
                <div class="p-8 sm:p-10 rounded-3xl bg-paytrel-mist border border-paytrel-cloud flex flex-col justify-between space-y-6">
                    <div>
                        <div class="w-14 h-14 rounded-2xl bg-white border border-paytrel-cloud flex items-center justify-center text-paytrel-evergreen mb-6 shadow-sm">
                            <i data-lucide="smartphone" class="w-8 h-8"></i>
                        </div>
                        <h3 class="text-2xl font-bold font-sora text-paytrel-navy mb-2">Google Android</h3>
                        <p class="text-sm text-paytrel-slate leading-relaxed mb-4">
                            Engineered for high performance across all Android devices with fingerprint unlocking and ultra-low data consumption.
                        </p>
                        <div class="text-xs text-paytrel-steel space-y-1">
                            <div>• Requires Android 8.0 (Oreo) or later</div>
                            <div>• Available via Google Play and verified direct APK</div>
                        </div>
                    </div>
                    <div class="pt-4 border-t border-paytrel-cloud">
                        <a href="https://play.google.com" target="_blank" rel="noopener noreferrer" class="w-full text-center py-3.5 rounded-full bg-paytrel-evergreen text-white font-bold text-sm hover:bg-emerald-800 transition font-sora flex items-center justify-center gap-2">
                            <i data-lucide="download" class="w-4 h-4"></i>
                            Download on Google Play
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
