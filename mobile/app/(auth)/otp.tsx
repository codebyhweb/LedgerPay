import React, { useState, useEffect, useRef } from 'react';
import {
  StyleSheet,
  View,
  Text,
  TextInput,
  TouchableOpacity,
  SafeAreaView,
  ScrollView,
  KeyboardAvoidingView,
  Platform,
} from 'react-native';
import { useRouter } from 'expo-router';
import { SymbolView } from 'expo-symbols';
import { BrandColors, FontFamily, Radius } from '@/constants/theme';
import { useAuth } from '@/context/AuthContext';
import ActionButton from '@/components/ActionButton';

export default function OtpScreen() {
  const router = useRouter();
  const { pendingEmail, verifyOtp, resendOtp, isLoading, showToast } = useAuth();

  const [digits, setDigits] = useState<string[]>(['', '', '', '', '', '']);
  const [timer, setTimer] = useState(42);
  const inputRefs = useRef<any[]>([]);

  useEffect(() => {
    const interval = setInterval(() => {
      setTimer((prev) => (prev > 0 ? prev - 1 : 0));
    }, 1000);
    return () => clearInterval(interval);
  }, []);

  const code = digits.join('');

  const handleVerify = async (otpToVerify: string) => {
    if (otpToVerify.length !== 6) {
      showToast('Please enter the full 6-digit code.', 'error');
      return;
    }

    const emailToUse = pendingEmail || 'adaeze@ledgerpay.example';
    const res = await verifyOtp(emailToUse, otpToVerify);

    if (res.success) {
      if (res.requires_onboarding) {
        router.push('/(auth)/onboard');
      } else if (!res.has_pin) {
        router.push('/(auth)/pin');
      } else {
        router.replace('/(tabs)');
      }
    }
  };

  const handleResend = async () => {
    if (timer > 0) return;
    const emailToUse = pendingEmail || 'adaeze@ledgerpay.example';
    const res = await resendOtp(emailToUse);
    if (res.success) {
      setTimer(60);
    }
  };

  const handleDigitChange = (text: string, index: number) => {
    // If multiple digits entered or pasted
    if (text.length > 1) {
      const cleaned = text.replace(/\D/g, '').slice(0, 6);
      const newDigits = [...digits];
      for (let i = 0; i < 6; i++) {
        newDigits[i] = cleaned[i] || '';
      }
      setDigits(newDigits);

      // Focus last filled box
      const nextFocus = Math.min(cleaned.length, 5);
      inputRefs.current[nextFocus]?.focus();

      // Auto submit if all 6 filled
      if (cleaned.length === 6) {
        handleVerify(cleaned);
      }
      return;
    }

    const digit = text.replace(/\D/g, '');
    const newDigits = [...digits];
    newDigits[index] = digit;
    setDigits(newDigits);

    // Auto next box when inputting
    if (digit && index < 5) {
      inputRefs.current[index + 1]?.focus();
    }

    // Auto submit if all 6 filled
    const full = newDigits.join('');
    if (full.length === 6) {
      handleVerify(full);
    }
  };

  const handleKeyPress = (e: any, index: number) => {
    // Auto backward when deleting
    if (e.nativeEvent.key === 'Backspace') {
      if (!digits[index] && index > 0) {
        const newDigits = [...digits];
        newDigits[index - 1] = '';
        setDigits(newDigits);
        inputRefs.current[index - 1]?.focus();
      }
    }
  };

  const fillDemoCode = () => {
    const demo = '492817';
    const newDigits = demo.split('');
    setDigits(newDigits);
    inputRefs.current[5]?.focus();
    handleVerify(demo);
  };

  return (
    <SafeAreaView style={styles.safeArea}>
      <KeyboardAvoidingView
        style={{ flex: 1 }}
        behavior={Platform.OS === 'ios' ? 'padding' : undefined}
      >
        {/* Pinned Top Navigation & Progress */}
        <View style={styles.headerArea}>
          <View style={styles.topBar}>
            <TouchableOpacity
              style={styles.backBtn}
              onPress={() => {
                if (router.canGoBack()) {
                  router.back();
                } else {
                  router.replace('/(auth)/register');
                }
              }}
              hitSlop={{ top: 12, bottom: 12, left: 12, right: 12 }}
            >
              <SymbolView
                name={{ ios: 'arrow.left', android: 'arrow_back', web: 'arrow_back' } as any}
                size={20}
                tintColor={BrandColors.navy}
              />
            </TouchableOpacity>
            <Text style={styles.topStep}>Step 2 of 3</Text>
          </View>

          {/* Progress Bar */}
          <View style={styles.progressRow}>
            <View style={[styles.progressSegment, styles.progressFilled]} />
            <View style={[styles.progressSegment, styles.progressFilled]} />
            <View style={[styles.progressSegment, styles.progressEmpty]} />
          </View>
        </View>

        <ScrollView
          contentContainerStyle={styles.scrollContent}
          keyboardShouldPersistTaps="handled"
          showsVerticalScrollIndicator={false}
          bounces={false}
        >
          {/* Centered Form Area */}
          <View style={styles.centerContainer}>
            {/* Header / Intro */}
            <View style={styles.titleWrap}>
              <Text style={styles.title}>Enter 6-digit code</Text>
              <Text style={styles.subtitle}>
                Sent to <Text style={styles.emailHighlight}>{pendingEmail || 'your email'}</Text>.
                {'\n'}For demo verification, use code <Text style={styles.demoCode}>492817</Text>.
              </Text>
            </View>

            {/* One-by-one 6 Digit Box Inputs */}
            <View style={styles.boxesRow}>
              {[0, 1, 2, 3, 4, 5].map((index) => {
                const digit = digits[index];
                return (
                  <TextInput
                    key={index}
                    ref={(el) => { inputRefs.current[index] = el; }}
                    style={[
                      styles.box,
                      digit !== '' && styles.boxFilled,
                    ]}
                    value={digit}
                    onChangeText={(text) => handleDigitChange(text, index)}
                    onKeyPress={(e) => handleKeyPress(e, index)}
                    keyboardType="number-pad"
                    maxLength={index === 0 ? 6 : 1}
                    textContentType="oneTimeCode"
                    selectTextOnFocus
                    autoFocus={index === 0}
                  />
                );
              })}
            </View>

            {/* Demo Fill Helper */}
            <TouchableOpacity
              style={styles.quickFillBtn}
              onPress={fillDemoCode}
              hitSlop={{ top: 8, bottom: 8, left: 16, right: 16 }}
            >
              <Text style={styles.quickFillText}>Auto-fill Demo Code (492817)</Text>
            </TouchableOpacity>

            {/* Resend Timer */}
            <View style={styles.resendWrap}>
              {timer > 0 ? (
                <Text style={styles.timerText}>
                  Didn't get the code? Resend in{' '}
                  <Text style={styles.timerCountdown}>
                    0:{timer < 10 ? `0${timer}` : timer}
                  </Text>
                </Text>
              ) : (
                <TouchableOpacity
                  onPress={handleResend}
                  style={styles.resendBtn}
                  hitSlop={{ top: 12, bottom: 12, left: 20, right: 20 }}
                >
                  <Text style={styles.resendBtnText}>Resend verification code</Text>
                </TouchableOpacity>
              )}
            </View>

            {/* Actions Block */}
            <View style={styles.actionBlock}>
              <ActionButton
                title="Verify code"
                loading={isLoading}
                loadingText="Verifying..."
                disabled={code.length !== 6 || isLoading}
                onPress={() => handleVerify(code)}
              />
            </View>
          </View>
        </ScrollView>
      </KeyboardAvoidingView>
    </SafeAreaView>
  );
}

const styles = StyleSheet.create({
  safeArea: {
    flex: 1,
    backgroundColor: BrandColors.mist,
  },
  headerArea: {
    backgroundColor: BrandColors.mist,
    paddingHorizontal: 20,
    paddingTop: 12,
    paddingBottom: 8,
  },
  topBar: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    marginBottom: 12,
  },
  backBtn: {
    width: 40,
    height: 40,
    borderRadius: Radius.pill,
    backgroundColor: BrandColors.white,
    alignItems: 'center',
    justifyContent: 'center',
    borderWidth: 1,
    borderColor: BrandColors.cloud,
  },
  topStep: {
    fontSize: 13,
    fontFamily: FontFamily.semiBold,
    color: BrandColors.steel,
  },
  progressRow: {
    flexDirection: 'row',
    gap: 6,
  },
  progressSegment: {
    flex: 1,
    height: 4,
    borderRadius: Radius.pill,
  },
  progressFilled: {
    backgroundColor: BrandColors.navy,
  },
  progressEmpty: {
    backgroundColor: BrandColors.cloud,
  },
  scrollContent: {
    flexGrow: 1,
    justifyContent: 'center',
    paddingHorizontal: 24,
    paddingVertical: 20,
  },
  centerContainer: {
    width: '100%',
    maxWidth: 400,
    alignSelf: 'center',
  },
  titleWrap: {
    marginBottom: 28,
  },
  title: {
    fontSize: 26,
    fontFamily: FontFamily.bold,
    color: BrandColors.navy,
    letterSpacing: -0.5,
    lineHeight: 32,
  },
  subtitle: {
    fontSize: 14,
    fontFamily: FontFamily.regular,
    color: BrandColors.slate,
    lineHeight: 21,
    marginTop: 6,
  },
  emailHighlight: {
    fontFamily: FontFamily.semiBold,
    color: BrandColors.navy,
  },
  demoCode: {
    fontFamily: FontFamily.bold,
    color: BrandColors.evergreen,
  },
  boxesRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    marginBottom: 20,
    gap: 8,
  },
  box: {
    flex: 1,
    height: 56,
    backgroundColor: '#FFFFFF',
    borderWidth: 1.5,
    borderColor: BrandColors.cloud,
    borderRadius: Radius.sm,
    alignItems: 'center',
    justifyContent: 'center',
    textAlign: 'center',
    fontSize: 22,
    fontFamily: FontFamily.bold,
    color: BrandColors.navy,
  },
  boxFilled: {
    borderColor: BrandColors.navy,
    backgroundColor: BrandColors.mist,
  },
  quickFillBtn: {
    alignSelf: 'center',
    paddingVertical: 10,
    paddingHorizontal: 18,
    backgroundColor: BrandColors.successBg,
    borderRadius: Radius.pill,
    marginBottom: 18,
  },
  quickFillText: {
    fontSize: 13,
    fontFamily: FontFamily.semiBold,
    color: BrandColors.evergreen,
  },
  resendWrap: {
    alignItems: 'center',
    marginBottom: 12,
  },
  timerText: {
    fontSize: 13,
    fontFamily: FontFamily.regular,
    color: BrandColors.steel,
  },
  timerCountdown: {
    fontFamily: FontFamily.bold,
    color: BrandColors.navy,
  },
  resendBtn: {
    paddingVertical: 8,
    paddingHorizontal: 16,
  },
  resendBtnText: {
    fontSize: 14,
    fontFamily: FontFamily.bold,
    color: BrandColors.evergreen,
  },
  actionBlock: {
    marginTop: 20,
  },
});
