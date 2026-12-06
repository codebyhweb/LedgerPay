import React, { useState } from 'react';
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
  ActivityIndicator,
} from 'react-native';
import { useRouter } from 'expo-router';
import { SymbolView } from 'expo-symbols';
import { BrandColors, FontFamily, Radius } from '@/constants/theme';
import { useAuth } from '@/context/AuthContext';
import { apiForgotPassword, apiResetPassword } from '@/services/auth';

export default function ForgotScreen() {
  const router = useRouter();
  const { showToast } = useAuth();

  const [email, setEmail] = useState('');
  const [code, setCode] = useState('');
  const [newPassword, setNewPassword] = useState('');
  const [step, setStep] = useState<'request' | 'reset'>('request');
  const [isLoading, setIsLoading] = useState(false);

  const handleSendCode = async () => {
    if (!email.trim()) {
      showToast('Please enter your registered email address.', 'error');
      return;
    }

    setIsLoading(true);
    try {
      const res = await apiForgotPassword(email.trim());
      if (res.success) {
        showToast('Reset code sent! Demo code: 492817', 'info');
        setStep('reset');
      } else {
        showToast(res.message || 'Could not send reset code.', 'error');
      }
    } finally {
      setIsLoading(false);
    }
  };

  const handleResetPassword = async () => {
    if (!code.trim()) {
      showToast('Please enter the 6-digit code.', 'error');
      return;
    }
    if (!newPassword || newPassword.length < 8) {
      showToast('New password must be at least 8 characters.', 'error');
      return;
    }

    setIsLoading(true);
    try {
      const res = await apiResetPassword(email.trim(), code.trim(), newPassword);
      if (res.success) {
        showToast('Password reset successfully! Please log in.', 'success');
        router.replace('/(auth)/login');
      } else {
        showToast(res.message || 'Failed to reset password.', 'error');
      }
    } finally {
      setIsLoading(false);
    }
  };

  return (
    <SafeAreaView style={styles.safeArea}>
      <KeyboardAvoidingView
        style={{ flex: 1 }}
        behavior={Platform.OS === 'ios' ? 'padding' : undefined}
      >
        {/* Pinned Top Navigation Bar */}
        <View style={styles.topBar}>
          <TouchableOpacity
            style={styles.backBtn}
            onPress={() => {
              if (step === 'reset') {
                setStep('request');
              } else if (router.canGoBack()) {
                router.back();
              } else {
                router.replace('/(auth)/login');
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
        </View>

        <ScrollView
          contentContainerStyle={styles.scrollContent}
          keyboardShouldPersistTaps="handled"
          showsVerticalScrollIndicator={false}
          bounces={false}
        >
          {/* Centered Forgot Body */}
          <View style={styles.centerContainer}>
            {/* Heading */}
            <View style={styles.titleWrap}>
              <Text style={styles.title}>
                {step === 'request' ? 'Reset your password' : 'Enter code & new password'}
              </Text>
              <Text style={styles.subtitle}>
                {step === 'request'
                  ? "We'll send a 6-digit verification code to the email address on your account."
                  : `Enter the 6-digit code sent to ${email} (Demo: 492817) and create a new password.`}
              </Text>
            </View>

            {/* Form */}
            <View style={styles.form}>
              {step === 'request' ? (
                <View style={styles.fieldGroup}>
                  <Text style={styles.fieldLabel}>Email address</Text>
                  <View style={styles.inputWrap}>
                    <View style={styles.inputIcon}>
                      <SymbolView
                        name={{ ios: 'envelope.fill', android: 'mail', web: 'mail' } as any}
                        size={18}
                        tintColor={BrandColors.steel}
                      />
                    </View>
                    <TextInput
                      style={styles.input}
                      placeholder="name@example.com"
                      placeholderTextColor={BrandColors.steel}
                      value={email}
                      onChangeText={setEmail}
                      autoCapitalize="none"
                      keyboardType="email-address"
                    />
                  </View>
                </View>
              ) : (
                <>
                  <View style={styles.fieldGroup}>
                    <Text style={styles.fieldLabel}>6-Digit Code</Text>
                    <View style={styles.inputWrap}>
                      <TextInput
                        style={styles.input}
                        placeholder="492817"
                        placeholderTextColor={BrandColors.steel}
                        value={code}
                        onChangeText={setCode}
                        keyboardType="number-pad"
                        maxLength={6}
                      />
                    </View>
                  </View>

                  <View style={styles.fieldGroup}>
                    <Text style={styles.fieldLabel}>New password</Text>
                    <View style={styles.inputWrap}>
                      <TextInput
                        style={styles.input}
                        placeholder="At least 8 characters"
                        placeholderTextColor={BrandColors.steel}
                        value={newPassword}
                        onChangeText={setNewPassword}
                        secureTextEntry
                        autoCapitalize="none"
                      />
                    </View>
                  </View>
                </>
              )}
            </View>

            {/* Actions Block */}
            <View style={styles.actionBlock}>
              <TouchableOpacity
                style={[styles.btnPrimary, isLoading && styles.btnDisabled]}
                onPress={step === 'request' ? handleSendCode : handleResetPassword}
                disabled={isLoading}
                activeOpacity={0.88}
              >
                {isLoading ? (
                  <ActivityIndicator color="#FFFFFF" />
                ) : (
                  <Text style={styles.btnPrimaryText}>
                    {step === 'request' ? 'Send code' : 'Update password'}
                  </Text>
                )}
              </TouchableOpacity>

              {/* Generous, effortless-to-click Back to Log In row */}
              <TouchableOpacity
                style={styles.switchRow}
                onPress={() => router.push('/(auth)/login')}
                activeOpacity={0.7}
                hitSlop={{ top: 16, bottom: 16, left: 24, right: 24 }}
              >
                <Text style={styles.switchPrompt}>Remember your password? </Text>
                <Text style={styles.switchLink}>Log in</Text>
              </TouchableOpacity>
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
    backgroundColor: '#FFFFFF',
  },
  topBar: {
    paddingHorizontal: 24,
    paddingTop: 12,
    paddingBottom: 4,
  },
  backBtn: {
    width: 44,
    height: 44,
    borderRadius: 22,
    backgroundColor: BrandColors.mist,
    alignItems: 'center',
    justifyContent: 'center',
  },
  scrollContent: {
    flexGrow: 1,
    paddingHorizontal: 24,
    paddingVertical: 16,
    justifyContent: 'center',
  },
  centerContainer: {
    width: '100%',
    paddingVertical: 8,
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
  form: {
    gap: 18,
  },
  fieldGroup: {
    gap: 8,
  },
  fieldLabel: {
    fontSize: 13,
    fontFamily: FontFamily.semiBold,
    color: BrandColors.navy,
  },
  inputWrap: {
    height: 52,
    backgroundColor: '#FFFFFF',
    borderWidth: 1.5,
    borderColor: BrandColors.cloud,
    borderRadius: Radius.sm,
    flexDirection: 'row',
    alignItems: 'center',
    paddingHorizontal: 14,
  },
  inputIcon: {
    marginRight: 10,
  },
  input: {
    flex: 1,
    fontSize: 15,
    fontFamily: FontFamily.regular,
    color: BrandColors.navy,
  },
  actionBlock: {
    marginTop: 26,
    gap: 12,
  },
  btnPrimary: {
    height: 52,
    backgroundColor: BrandColors.navy,
    borderRadius: Radius.pill,
    alignItems: 'center',
    justifyContent: 'center',
  },
  btnDisabled: {
    opacity: 0.6,
  },
  btnPrimaryText: {
    color: '#FFFFFF',
    fontSize: 16,
    fontFamily: FontFamily.bold,
  },
  switchRow: {
    flexDirection: 'row',
    justifyContent: 'center',
    alignItems: 'center',
    paddingVertical: 14,
    paddingHorizontal: 16,
    marginTop: 4,
  },
  switchPrompt: {
    fontSize: 14,
    fontFamily: FontFamily.regular,
    color: BrandColors.slate,
  },
  switchLink: {
    fontSize: 14,
    fontFamily: FontFamily.bold,
    color: BrandColors.evergreen,
  },
});
