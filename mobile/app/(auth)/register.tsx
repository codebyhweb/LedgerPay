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

export default function RegisterScreen() {
  const router = useRouter();
  const { register, isLoading, showToast } = useAuth();

  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');
  const [confirmPassword, setConfirmPassword] = useState('');
  const [showPassword, setShowPassword] = useState(false);
  const [showConfirmPassword, setShowConfirmPassword] = useState(false);

  const handleContinue = async () => {
    if (!email.trim()) {
      showToast('Please enter your email address.', 'error');
      return;
    }
    if (!password) {
      showToast('Please create a password.', 'error');
      return;
    }
    if (password.length < 8) {
      showToast('Password must be at least 8 characters.', 'error');
      return;
    }
    if (password !== confirmPassword) {
      showToast('Passwords do not match.', 'error');
      return;
    }

    const res = await register(email.trim(), password);
    if (res.success) {
      router.push('/(auth)/otp');
    }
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
                  router.replace('/(auth)/welcome');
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
            <Text style={styles.topStep}>Step 1 of 3</Text>
          </View>

          {/* 3-Step Progress Bar */}
          <View style={styles.progressBar}>
            <View style={[styles.progressSegment, styles.progressActive]} />
            <View style={styles.progressSegment} />
            <View style={styles.progressSegment} />
          </View>
        </View>

        <ScrollView
          contentContainerStyle={styles.scrollContent}
          keyboardShouldPersistTaps="handled"
          showsVerticalScrollIndicator={false}
          bounces={false}
        >
          {/* Centered Form Body */}
          <View style={styles.centerContainer}>
            {/* Heading */}
            <View style={styles.titleWrap}>
              <Text style={styles.title}>Create your account</Text>
              <Text style={styles.subtitle}>
                Sign up with your email to start. You will verify your identity right after.
              </Text>
            </View>

            {/* Form Fields */}
            <View style={styles.form}>
              {/* Email Field */}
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
                    autoCorrect={false}
                  />
                </View>
              </View>

              {/* Password Field */}
              <View style={styles.fieldGroup}>
                <Text style={styles.fieldLabel}>Create a password</Text>
                <View style={styles.inputWrap}>
                  <View style={styles.inputIcon}>
                    <SymbolView
                      name={{ ios: 'lock.fill', android: 'lock', web: 'lock' } as any}
                      size={18}
                      tintColor={BrandColors.steel}
                    />
                  </View>
                  <TextInput
                    style={[styles.input, { flex: 1 }]}
                    placeholder="At least 8 characters"
                    placeholderTextColor={BrandColors.steel}
                    value={password}
                    onChangeText={setPassword}
                    secureTextEntry={!showPassword}
                    autoCapitalize="none"
                  />
                  <TouchableOpacity
                    style={styles.eyeBtn}
                    onPress={() => setShowPassword(!showPassword)}
                    hitSlop={{ top: 10, bottom: 10, left: 10, right: 10 }}
                  >
                    <SymbolView
                      name={{
                        ios: showPassword ? 'eye.slash.fill' : 'eye.fill',
                        android: showPassword ? 'visibility_off' : 'visibility',
                        web: showPassword ? 'visibility_off' : 'visibility',
                      } as any}
                      size={18}
                      tintColor={BrandColors.steel}
                    />
                  </TouchableOpacity>
                </View>
              </View>

              {/* Confirm Password Field */}
              <View style={styles.fieldGroup}>
                <Text style={styles.fieldLabel}>Confirm password</Text>
                <View style={styles.inputWrap}>
                  <View style={styles.inputIcon}>
                    <SymbolView
                      name={{ ios: 'lock.fill', android: 'lock', web: 'lock' } as any}
                      size={18}
                      tintColor={BrandColors.steel}
                    />
                  </View>
                  <TextInput
                    style={[styles.input, { flex: 1 }]}
                    placeholder="Re-enter password"
                    placeholderTextColor={BrandColors.steel}
                    value={confirmPassword}
                    onChangeText={setConfirmPassword}
                    secureTextEntry={!showConfirmPassword}
                    autoCapitalize="none"
                  />
                  <TouchableOpacity
                    style={styles.eyeBtn}
                    onPress={() => setShowConfirmPassword(!showConfirmPassword)}
                    hitSlop={{ top: 10, bottom: 10, left: 10, right: 10 }}
                  >
                    <SymbolView
                      name={{
                        ios: showConfirmPassword ? 'eye.slash.fill' : 'eye.fill',
                        android: showConfirmPassword ? 'visibility_off' : 'visibility',
                        web: showConfirmPassword ? 'visibility_off' : 'visibility',
                      } as any}
                      size={18}
                      tintColor={BrandColors.steel}
                    />
                  </TouchableOpacity>
                </View>
                <Text style={styles.helperText}>
                  Minimum 8 characters with letters and numbers.
                </Text>
              </View>

              <Text style={styles.termsText}>
                By continuing you agree to the LedgerPay Terms of Service and Privacy Policy.
              </Text>
            </View>

            {/* Actions Block */}
            <View style={styles.actionBlock}>
              <TouchableOpacity
                style={[styles.btnPrimary, isLoading && styles.btnDisabled]}
                onPress={handleContinue}
                disabled={isLoading}
                activeOpacity={0.88}
              >
                {isLoading ? (
                  <ActivityIndicator color="#FFFFFF" />
                ) : (
                  <Text style={styles.btnPrimaryText}>Continue</Text>
                )}
              </TouchableOpacity>

              {/* Generous, effortless-to-click Log In row */}
              <TouchableOpacity
                style={styles.switchRow}
                onPress={() => router.push('/(auth)/login')}
                activeOpacity={0.7}
                hitSlop={{ top: 16, bottom: 16, left: 24, right: 24 }}
              >
                <Text style={styles.switchPrompt}>Already have an account? </Text>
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
  headerArea: {
    paddingHorizontal: 24,
    paddingTop: 12,
    paddingBottom: 4,
  },
  topBar: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    marginBottom: 16,
  },
  backBtn: {
    width: 44,
    height: 44,
    borderRadius: 22,
    backgroundColor: BrandColors.mist,
    alignItems: 'center',
    justifyContent: 'center',
  },
  topStep: {
    fontSize: 13,
    fontFamily: FontFamily.semiBold,
    color: BrandColors.steel,
  },
  progressBar: {
    flexDirection: 'row',
    gap: 6,
  },
  progressSegment: {
    flex: 1,
    height: 4,
    borderRadius: 2,
    backgroundColor: BrandColors.cloud,
  },
  progressActive: {
    backgroundColor: BrandColors.navy,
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
    marginBottom: 26,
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
  eyeBtn: {
    padding: 8,
  },
  helperText: {
    fontSize: 12,
    fontFamily: FontFamily.regular,
    color: BrandColors.steel,
    marginTop: 4,
  },
  termsText: {
    fontSize: 12,
    fontFamily: FontFamily.regular,
    color: BrandColors.steel,
    lineHeight: 18,
    marginTop: 6,
  },
  actionBlock: {
    marginTop: 26,
    gap: 14,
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
