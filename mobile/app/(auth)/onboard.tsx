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

export default function OnboardScreen() {
  const router = useRouter();
  const { onboard, isLoading, showToast, user } = useAuth();

  const [firstName, setFirstName] = useState(user?.first_name || '');
  const [middleName, setMiddleName] = useState(user?.middle_name || '');
  const [lastName, setLastName] = useState(user?.last_name || '');
  const [phone, setPhone] = useState(user?.phone || '');
  const [dob, setDob] = useState('1998-05-14');

  const handleContinue = async () => {
    if (!firstName.trim()) {
      showToast('Please enter your first name.', 'error');
      return;
    }
    if (!lastName.trim()) {
      showToast('Please enter your last name.', 'error');
      return;
    }
    if (!phone.trim()) {
      showToast('Please enter your phone number.', 'error');
      return;
    }

    const res = await onboard({
      first_name: firstName.trim(),
      middle_name: middleName.trim() || undefined,
      last_name: lastName.trim(),
      phone: phone.trim(),
      date_of_birth: dob.trim() || undefined,
    });

    if (res.success) {
      router.push('/(auth)/pin');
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
            <Text style={styles.topStep}>Step 3 of 3</Text>
          </View>

          {/* Progress Bar (All 3 segments filled) */}
          <View style={styles.progressBar}>
            <View style={[styles.progressSegment, styles.progressActive]} />
            <View style={[styles.progressSegment, styles.progressActive]} />
            <View style={[styles.progressSegment, styles.progressActive]} />
          </View>
        </View>

        <ScrollView
          contentContainerStyle={styles.scrollContent}
          keyboardShouldPersistTaps="handled"
          showsVerticalScrollIndicator={false}
          bounces={false}
        >
          {/* Centered Profile Body */}
          <View style={styles.centerContainer}>
            {/* Heading */}
            <View style={styles.titleWrap}>
              <Text style={styles.title}>Complete your profile</Text>
              <Text style={styles.subtitle}>
                Use the official legal name and phone number linked to your BVN.
              </Text>
            </View>

            {/* Form */}
            <View style={styles.form}>
              {/* First Name */}
              <View style={styles.fieldGroup}>
                <Text style={styles.fieldLabel}>First name</Text>
                <View style={styles.inputWrap}>
                  <TextInput
                    style={styles.input}
                    placeholder="e.g. Adaeze"
                    placeholderTextColor={BrandColors.steel}
                    value={firstName}
                    onChangeText={setFirstName}
                    autoCapitalize="words"
                  />
                </View>
              </View>

              {/* Middle Name */}
              <View style={styles.fieldGroup}>
                <Text style={styles.fieldLabel}>
                  Middle name <Text style={styles.optionalLabel}>(Optional)</Text>
                </Text>
                <View style={styles.inputWrap}>
                  <TextInput
                    style={styles.input}
                    placeholder="e.g. Ngozi"
                    placeholderTextColor={BrandColors.steel}
                    value={middleName}
                    onChangeText={setMiddleName}
                    autoCapitalize="words"
                  />
                </View>
              </View>

              {/* Last Name */}
              <View style={styles.fieldGroup}>
                <Text style={styles.fieldLabel}>Last name</Text>
                <View style={styles.inputWrap}>
                  <TextInput
                    style={styles.input}
                    placeholder="e.g. Okafor"
                    placeholderTextColor={BrandColors.steel}
                    value={lastName}
                    onChangeText={setLastName}
                    autoCapitalize="words"
                  />
                </View>
              </View>

              {/* Phone Number */}
              <View style={styles.fieldGroup}>
                <Text style={styles.fieldLabel}>Phone number</Text>
                <View style={[styles.inputWrap, styles.phoneWrap]}>
                  <View style={styles.countryCodeBadge}>
                    <Text style={styles.countryCodeText}>+234</Text>
                    <View style={styles.badgeDivider} />
                  </View>
                  <TextInput
                    style={[styles.input, { flex: 1 }]}
                    placeholder="803 555 0142"
                    placeholderTextColor={BrandColors.steel}
                    value={phone}
                    onChangeText={setPhone}
                    keyboardType="phone-pad"
                  />
                </View>
                <Text style={styles.fieldHelper}>
                  We will use this phone number for SMS transaction alerts.
                </Text>
              </View>

              {/* Date of Birth */}
              <View style={styles.fieldGroup}>
                <Text style={styles.fieldLabel}>
                  Date of birth <Text style={styles.optionalLabel}>(YYYY-MM-DD)</Text>
                </Text>
                <View style={styles.inputWrap}>
                  <View style={styles.inputIcon}>
                    <SymbolView
                      name={{ ios: 'calendar', android: 'calendar_today', web: 'calendar_today' } as any}
                      size={18}
                      tintColor={BrandColors.steel}
                    />
                  </View>
                  <TextInput
                    style={styles.input}
                    placeholder="1998-05-14"
                    placeholderTextColor={BrandColors.steel}
                    value={dob}
                    onChangeText={setDob}
                  />
                </View>
              </View>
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
                  <Text style={styles.btnPrimaryText}>Set Up Transaction PIN</Text>
                )}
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
    gap: 16,
  },
  fieldGroup: {
    gap: 8,
  },
  fieldLabel: {
    fontSize: 13,
    fontFamily: FontFamily.semiBold,
    color: BrandColors.navy,
  },
  optionalLabel: {
    fontSize: 12,
    fontFamily: FontFamily.regular,
    color: BrandColors.steel,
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
  phoneWrap: {
    borderColor: BrandColors.cloud,
  },
  countryCodeBadge: {
    flexDirection: 'row',
    alignItems: 'center',
    marginRight: 10,
  },
  countryCodeText: {
    fontSize: 15,
    fontFamily: FontFamily.bold,
    color: BrandColors.navy,
    marginRight: 10,
  },
  badgeDivider: {
    width: 1,
    height: 22,
    backgroundColor: BrandColors.fog,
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
  fieldHelper: {
    fontSize: 12,
    fontFamily: FontFamily.regular,
    color: BrandColors.steel,
    marginTop: 4,
  },
  actionBlock: {
    marginTop: 26,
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
});
