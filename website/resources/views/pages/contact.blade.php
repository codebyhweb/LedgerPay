@extends('layouts.app')

@section('title', 'Contact Us — Customer Operations | LedgerPay')
@section('meta_description', 'Get in touch with the LedgerPay support team, executive desk, and partnership liaisons. 24/7 dedicated customer assistance.')

@section('content')
    <section class="bg-ledgerpay-navy text-white py-16 sm:py-24 border-b border-ledgerpay-navy700">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <span class="text-xs font-bold uppercase tracking-widest text-ledgerpay-mint">Customer Operations</span>
                <h1 class="text-4xl sm:text-5xl font-bold font-sora tracking-tight mt-3 mb-6">
                    We're here to help you stay calm.
                </h1>
                <p class="text-lg text-ledgerpay-fog leading-relaxed">
                    Have a question, feedback, or need operational support? Reach out through our official channels or send our desk a message below.
                </p>
            </div>
        </div>
    </section>

    <section class="py-20 sm:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                <!-- Contact Form (Col 7) -->
                <div class="lg:col-span-7 bg-ledgerpay-mist p-8 sm:p-10 rounded-3xl border border-ledgerpay-cloud">
                    <h2 class="text-2xl font-bold font-sora text-ledgerpay-navy mb-2">Send us a message</h2>
                    <p class="text-sm text-ledgerpay-slate mb-6">Our support team typically replies in under 2 hours during operational windows.</p>

                    @if(session('success'))
                        <div class="mb-6 p-4 rounded-xl bg-ledgerpay-successBg border border-ledgerpay-mint text-ledgerpay-evergreen text-sm flex items-center gap-3">
                            <i data-lucide="check-circle-2" class="w-5 h-5 shrink-0"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="mb-6 p-4 rounded-xl bg-ledgerpay-errorBg border border-red-300 text-ledgerpay-error text-sm">
                            <ul class="list-disc pl-5 space-y-1">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('contact.submit') }}" method="POST" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-navy mb-1.5">Your Full Name *</label>
                                <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. Oluwaseun Adeleke" class="w-full px-4 py-3 rounded-xl bg-white border border-ledgerpay-fog text-ledgerpay-navy text-sm focus:outline-none focus:border-ledgerpay-evergreen">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-navy mb-1.5">Email Address *</label>
                                <input type="email" name="email" value="{{ old('email') }}" required placeholder="name@example.com" class="w-full px-4 py-3 rounded-xl bg-white border border-ledgerpay-fog text-ledgerpay-navy text-sm focus:outline-none focus:border-ledgerpay-evergreen">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-navy mb-1.5">Subject / Department *</label>
                            <input type="text" name="subject" value="{{ old('subject') }}" required placeholder="e.g. Question about corporate partnership" class="w-full px-4 py-3 rounded-xl bg-white border border-ledgerpay-fog text-ledgerpay-navy text-sm focus:outline-none focus:border-ledgerpay-evergreen">
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-navy mb-1.5">Your Message *</label>
                            <textarea name="message" rows="5" required placeholder="How can we assist you?" class="w-full px-4 py-3 rounded-xl bg-white border border-ledgerpay-fog text-ledgerpay-navy text-sm focus:outline-none focus:border-ledgerpay-evergreen">{{ old('message') }}</textarea>
                        </div>

                        <button type="submit" class="w-full py-3.5 bg-ledgerpay-navy text-white rounded-full font-bold text-sm hover:bg-ledgerpay-navy700 transition font-sora shadow-md flex items-center justify-center gap-2">
                            <span>Send Message</span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </button>
                    </form>
                </div>

                <!-- Communication Channels & Info (Col 5) -->
                <div class="lg:col-span-5 space-y-6">
                    <div class="p-6 bg-ledgerpay-mist rounded-2xl border border-ledgerpay-cloud space-y-3">
                        <div class="w-10 h-10 rounded-xl bg-ledgerpay-successBg text-ledgerpay-evergreen flex items-center justify-center">
                            <i data-lucide="mail" class="w-5 h-5"></i>
                        </div>
                        <h3 class="font-bold font-sora text-base text-ledgerpay-navy">Official Email Desks</h3>
                        <div class="space-y-1 text-sm text-ledgerpay-slate">
                            <div><strong>General Support:</strong> <a href="mailto:support@ledgerpay.example" class="text-ledgerpay-evergreen hover:underline">support@ledgerpay.example</a></div>
                            <div><strong>Disputes & Escalations:</strong> <a href="mailto:disputes@ledgerpay.example" class="text-ledgerpay-evergreen hover:underline">disputes@ledgerpay.example</a></div>
                            <div><strong>Partnerships:</strong> <a href="mailto:partnerships@ledgerpay.example" class="text-ledgerpay-evergreen hover:underline">partnerships@ledgerpay.example</a></div>
                        </div>
                    </div>

                    <div class="p-6 bg-ledgerpay-mist rounded-2xl border border-ledgerpay-cloud space-y-3">
                        <div class="w-10 h-10 rounded-xl bg-ledgerpay-successBg text-ledgerpay-evergreen flex items-center justify-center">
                            <i data-lucide="clock" class="w-5 h-5"></i>
                        </div>
                        <h3 class="font-bold font-sora text-base text-ledgerpay-navy">Support Hours</h3>
                        <p class="text-sm text-ledgerpay-slate">
                            <strong>Automated Switching & NIP Monitoring:</strong> 24/7/365<br>
                            <strong>Live Support Desk:</strong> Mon - Sat: 8:00 AM – 9:00 PM WAT
                        </p>
                    </div>

                    <div class="p-6 bg-ledgerpay-mist rounded-2xl border border-ledgerpay-cloud space-y-3">
                        <div class="w-10 h-10 rounded-xl bg-ledgerpay-successBg text-ledgerpay-evergreen flex items-center justify-center">
                            <i data-lucide="building" class="w-5 h-5"></i>
                        </div>
                        <h3 class="font-bold font-sora text-base text-ledgerpay-navy">Headquarters</h3>
                        <p class="text-sm text-ledgerpay-slate">
                            LedgerPay Technologies Ltd.<br>
                            Victoria Island, Lagos State, Nigeria.
                        </p>
                    </div>

                    <div class="p-6 bg-ledgerpay-errorBg rounded-2xl border border-red-300 space-y-2">
                        <h3 class="font-bold font-sora text-sm text-ledgerpay-error">Experiencing a delayed transaction?</h3>
                        <p class="text-xs text-ledgerpay-slate">
                            Skip the general queue and submit your transaction reference directly to our dedicated <a href="{{ route('report-issue') }}" class="text-ledgerpay-error font-bold underline">Dispute Desk</a> for immediate automatic query.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
