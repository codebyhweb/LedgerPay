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

export default function LoginScreen() {
  const router = useRouter();
  const { login, isLoading, showToast, isBiometricEnabled } = useAuth();

  const [loginInput, setLoginInput] = useState('');
  const [password, setPassword] = useState('');
  const [showPassword, setShowPassword] = useState(false);

  const handleLogin = async () => {
    if (!loginInput.trim()) {
      showToast('Please enter your email or phone number.', 'error');
      return;
    }
    if (!password) {
      showToast('Please enter your password.', 'error');
      return;
    }

    const res = await login(loginInput.trim(), password);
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

  const handleBiometrics = () => {
    showToast('Biometric sensor ready. Please authenticate.', 'info');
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
        </View>

        <ScrollView
          contentContainerStyle={styles.scrollContent}
          keyboardShouldPersistTaps="handled"
          showsVerticalScrollIndicator={false}
          bounces={false}
        >
          {/* Centered Content Container */}
          <View style={styles.centerContainer}>
            {/* Brand Logo */}
            <View style={styles.brandIconRow}>
              <View style={styles.logoBadge}>
                <View style={[styles.brandBar, { width: 28, backgroundColor: BrandColors.navy }]} />
                <View style={[styles.brandBar, { width: 34, backgroundColor: BrandColors.navy }]} />
                <View style={[styles.brandBar, { width: 22, backgroundColor: BrandColors.evergreen }]} />
              </View>
              <Text style={styles.brandText}>ledgerpay</Text>
            </View>

            {/* Heading */}
            <View style={styles.titleWrap}>
              <Text style={styles.title}>Welcome back</Text>
              <Text style={styles.subtitle}>Log in to manage your LedgerPay account and wallet.</Text>
            </View>

            {/* Form */}
            <View style={styles.form}>
              {/* Login (Email or Phone) */}
              <View style={styles.fieldGroup}>
                <Text style={styles.fieldLabel}>Email or Phone number</Text>
                <View style={styles.inputWrap}>
                  <View style={styles.inputIcon}>
                    <SymbolView
                      name={{ ios: 'person.fill', android: 'person', web: 'person' } as any}
                      size={18}
                      tintColor={BrandColors.steel}
                    />
                  </View>
                  <TextInput
                    style={styles.input}
                    placeholder="name@example.com or 0803 555 0142"
                    placeholderTextColor={BrandColors.steel}
                    value={loginInput}
                    onChangeText={setLoginInput}
                    autoCapitalize="none"
                    autoCorrect={false}
                  />
                </View>
              </View>

              {/* Password */}
              <View style={styles.fieldGroup}>
                <View style={styles.labelRow}>
                  <Text style={styles.fieldLabel}>Password</Text>
                  <TouchableOpacity
                    onPress={() => router.push('/(auth)/forgot')}
                    hitSlop={{ top: 12, bottom: 12, left: 14, right: 14 }}
                    style={styles.forgotBtn}
                  >
                    <Text style={styles.forgotLink}>Forgot?</Text>
                  </TouchableOpacity>
                </View>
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
                    placeholder="Enter your password"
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
            </View>

            {/* Actions Block */}
            <View style={styles.actionBlock}>
              <TouchableOpacity
                style={[styles.btnPrimary, isLoading && styles.btnDisabled]}
                onPress={handleLogin}
                disabled={isLoading}
                activeOpacity={0.88}
              >
                {isLoading ? (
                  <ActivityIndicator color="#FFFFFF" />
                ) : (
                  <Text style={styles.btnPrimaryText}>Log in</Text>
                )}
              </TouchableOpacity>

              {/* Only show biometrics if enabled by user */}
              {isBiometricEnabled && (
                <TouchableOpacity
                  style={styles.btnBiometrics}
                  onPress={handleBiometrics}
                  activeOpacity={0.7}
                >
                  <SymbolView
                    name={{ ios: 'touchid', android: 'fingerprint', web: 'fingerprint' } as any}
                    size={20}
                    tintColor={BrandColors.navy}
                  />
                  <Text style={styles.btnBiometricsText}>Use biometrics</Text>
                </TouchableOpacity>
              )}

              {/* Generous, effortless-to-click Create Account row */}
              <TouchableOpacity
                style={styles.switchRow}
                onPress={() => router.push('/(auth)/register')}
                activeOpacity={0.7}
                hitSlop={{ top: 16, bottom: 16, left: 24, right: 24 }}
              >
                <Text style={styles.switchPrompt}>New to LedgerPay? </Text>
                <Text style={styles.switchLink}>Create an account</Text>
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
    marginTop: -28,
  },
  brandIconRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 12,
    marginBottom: 20,
  },
  logoBadge: {
    gap: 3.5,
  },
  brandBar: {
    height: 5,
    borderTopRightRadius: 2.5,
    borderBottomRightRadius: 2.5,
  },
  brandText: {
    fontSize: 24,
    fontFamily: FontFamily.bold,
    color: BrandColors.navy,
    letterSpacing: -0.5,
  },
  titleWrap: {
    marginBottom: 26,
  },
  title: {
    fontSize: 28,
    fontFamily: FontFamily.bold,
    color: BrandColors.navy,
    letterSpacing: -0.6,
    lineHeight: 34,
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
  labelRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
  },
  fieldLabel: {
    fontSize: 13,
    fontFamily: FontFamily.semiBold,
    color: BrandColors.navy,
  },
  forgotBtn: {
    paddingVertical: 4,
    paddingHorizontal: 6,
  },
  forgotLink: {
    fontSize: 13,
    fontFamily: FontFamily.semiBold,
    color: BrandColors.evergreen,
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
  actionBlock: {
    marginTop: 28,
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
  btnBiometrics: {
    height: 50,
    borderWidth: 1.5,
    borderColor: BrandColors.fog,
    borderRadius: Radius.pill,
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'center',
    gap: 8,
    backgroundColor: '#FFFFFF',
  },
  btnBiometricsText: {
    fontSize: 15,
    fontFamily: FontFamily.semiBold,
    color: BrandColors.navy,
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
