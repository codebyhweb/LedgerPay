@extends('layouts.auth')

@section('title', 'Verify Security Code — LedgerPay')

@section('content')
    <div class="space-y-6" x-data="{
        digits: ['', '', '', '', '', ''],
        timer: 45,
        canResend: false,
        isSubmitting: false,

        init() {
            // Start resend countdown
            let interval = setInterval(() => {
                if (this.timer > 0) {
                    this.timer--;
                } else {
                    this.canResend = true;
                    clearInterval(interval);
                }
            }, 1000);

            // Autofocus first input box on load
            this.$nextTick(() => {
                const first = document.getElementById('otp-box-0');
                if (first) {
                    first.focus();
                }
            });
        },

        get code() {
            return this.digits.join('');
        },

        handleInput(e, index) {
            const val = e.target.value;
            // Extract digit
            const cleaned = val.replace(/\D/g, '');
            const digit = cleaned.slice(-1);
            this.digits[index] = digit;
            e.target.value = digit;

            // Auto next box when inputting
            if (digit && index < 5) {
                const next = document.getElementById(`otp-box-${index + 1}`);
                if (next) {
                    next.focus();
                    next.select();
                }
            }

            // Check if full code entered -> Auto submit
            this.checkAndSubmit();
        },

        handleKeydown(e, index) {
            // Auto backward when deleting
            if (e.key === 'Backspace') {
                if (!this.digits[index] && index > 0) {
                    e.preventDefault();
                    const prev = document.getElementById(`otp-box-${index - 1}`);
                    if (prev) {
                        this.digits[index - 1] = '';
                        prev.value = '';
                        prev.focus();
                    }
                } else if (this.digits[index]) {
                    this.digits[index] = '';
                    e.target.value = '';
                }
            } else if (e.key === 'ArrowLeft' && index > 0) {
                e.preventDefault();
                document.getElementById(`otp-box-${index - 1}`)?.focus();
            } else if (e.key === 'ArrowRight' && index < 5) {
                e.preventDefault();
                document.getElementById(`otp-box-${index + 1}`)?.focus();
            }
        },

        handlePaste(e) {
            e.preventDefault();
            const clipboardData = e.clipboardData || window.clipboardData;
            const pastedText = clipboardData ? clipboardData.getData('text') : '';
            const cleaned = pastedText.replace(/\D/g, '').slice(0, 6);
            if (!cleaned) return;

            // Auto fill all boxes sequentially
            for (let i = 0; i < 6; i++) {
                const char = cleaned[i] || '';
                this.digits[i] = char;
                const box = document.getElementById(`otp-box-${i}`);
                if (box) {
                    box.value = char;
                }
            }

            // Focus on the next empty or last filled box
            const focusIndex = Math.min(cleaned.length, 5);
            document.getElementById(`otp-box-${focusIndex}`)?.focus();

            // Auto submit if full 6 digits
            this.checkAndSubmit();
        },

        fillCode(str) {
            const clean = str.replace(/\D/g, '').slice(0, 6);
            for (let i = 0; i < 6; i++) {
                const char = clean[i] || '';
                this.digits[i] = char;
                const box = document.getElementById(`otp-box-${i}`);
                if (box) box.value = char;
            }
            this.checkAndSubmit();
        },

        checkAndSubmit() {
            if (this.code.length === 6 && !this.isSubmitting) {
                this.isSubmitting = true;
                this.$nextTick(() => {
                    const submitBtn = this.$refs.submitButton;
                    if (window.setButtonLoading && submitBtn) {
                        window.setButtonLoading(submitBtn, true, 'Verifying...');
                    }
                    this.$refs.otpForm.submit();
                });
            }
        }
    }">
        <!-- Step Progress Indicator -->
        <div class="flex gap-2">
            <span class="flex-1 h-1.5 bg-ledgerpay-navy rounded-full"></span>
            <span class="flex-1 h-1.5 bg-ledgerpay-navy rounded-full"></span>
            <span class="flex-1 h-1.5 bg-ledgerpay-cloud rounded-full"></span>
        </div>

        <div>
            <h1 class="text-2xl sm:text-3xl font-bold font-sora text-ledgerpay-navy tracking-tight">
                Enter the 6-digit code
            </h1>
            <p class="text-sm text-ledgerpay-slate mt-1.5">
                Sent to <strong class="text-ledgerpay-navy">{{ $destination ?? session('pending_otp_email', 'your email address') }}</strong>.
            </p>
        </div>

        <form x-ref="otpForm" action="{{ route('app.otp.submit') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Hidden input holding combined 6-digit code for backend form submission -->
            <input type="hidden" name="code" :value="code">

            <!-- One-by-one 6 Box OTP Inputs -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ledgerpay-navy mb-3 text-center">
                    6-Digit Verification Code
                </label>

                <div class="flex justify-center items-center gap-2 sm:gap-3" @paste="handlePaste($event)">
                    <template x-for="(digit, i) in digits" :key="i">
                        <input
                            type="text"
                            inputmode="numeric"
                            pattern="[0-9]*"
                            maxlength="1"
                            :id="`otp-box-${i}`"
                            :name="`digit[${i}]`"
                            :value="digit"
                            autocomplete="one-time-code"
                            @input="handleInput($event, i)"
                            @keydown="handleKeydown($event, i)"
                            @paste="handlePaste($event)"
                            class="w-12 h-14 sm:w-14 sm:h-16 text-center font-mono text-2xl sm:text-3xl font-bold bg-white text-ledgerpay-navy border-2 rounded-2xl shadow-sm transition-all outline-none"
                            :class="digits[i] ? 'border-ledgerpay-navy bg-ledgerpay-mist/30' : 'border-ledgerpay-cloud hover:border-ledgerpay-fog focus:border-ledgerpay-evergreen focus:ring-4 focus:ring-ledgerpay-mint/30'"
                        >
                    </template>
                </div>

                <!-- Testing Helper -->
                <div class="text-center mt-3">
                    <button
                        type="button"
                        @click="fillCode('492817')"
                        class="inline-flex items-center gap-1.5 text-xs text-ledgerpay-steel hover:text-ledgerpay-navy transition bg-ledgerpay-mist hover:bg-ledgerpay-cloud/80 px-3 py-1.5 rounded-full border border-ledgerpay-cloud"
                    >
                        <span>Demo test code:</span>
                        <code class="font-bold text-ledgerpay-evergreen font-mono">492817</code>
                        <span class="text-[11px] text-ledgerpay-steel">(click to auto-fill & verify)</span>
                    </button>
                </div>
            </div>

            <!-- Resend Timer -->
            <div class="text-center text-xs text-ledgerpay-slate">
                <span x-show="!canResend">Didn't get the code? Resend in <strong class="text-ledgerpay-navy font-mono" x-text="'0:' + (timer < 10 ? '0' : '') + timer"></strong></span>
                <span x-show="canResend" x-cloak>
                    <a href="{{ route('app.otp.resend') }}" class="font-bold text-ledgerpay-evergreen hover:underline">
                        Resend code now &rarr;
                    </a>
                </span>
            </div>

            <button
                x-ref="submitButton"
                type="submit"
                :disabled="code.length !== 6 || isSubmitting"
                class="w-full py-3.5 bg-ledgerpay-navy text-white rounded-full font-bold text-sm hover:bg-ledgerpay-navy700 transition font-sora shadow-md flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed"
            >
                <i data-lucide="check-circle" class="w-4 h-4"></i>
                <span x-text="isSubmitting ? 'Verifying...' : 'Verify & Continue'"></span>
            </button>
        </form>

        <div class="text-center text-xs text-ledgerpay-slate pt-2">
            Need to change your email?
            <a href="{{ route('app.register') }}" class="font-semibold text-ledgerpay-evergreen hover:underline ml-1">Go back</a>
        </div>
    </div>
@endsection
