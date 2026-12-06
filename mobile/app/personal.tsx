import React, { useState, useEffect } from 'react';
import {
  StyleSheet,
  ScrollView,
  View,
  Text,
  TextInput,
  TouchableOpacity,
  SafeAreaView,
  StatusBar,
  ActivityIndicator,
  KeyboardAvoidingView,
  Platform,
} from 'react-native';
import { BrandColors, FontFamily, Radius } from '@/constants/theme';
import { SymbolView } from 'expo-symbols';
import Header from '@/components/Header';
import { useAuth } from '@/context/AuthContext';
import { updateUserProfile } from '@/services/api';

export default function PersonalDetailsScreen() {
  const { user, token, refreshUser, showToast } = useAuth();

  const [phone, setPhone] = useState(user?.phone || '');
  const [address, setAddress] = useState((user as any)?.address || '');
  const [city, setCity] = useState((user as any)?.city || '');
  const [state, setState] = useState((user as any)?.state || '');
  const [occupation, setOccupation] = useState((user as any)?.occupation || '');
  const [saving, setSaving] = useState(false);

  useEffect(() => {
    if (user) {
      if (user.phone) setPhone(user.phone);
      if ((user as any).address) setAddress((user as any).address);
      if ((user as any).city) setCity((user as any).city);
      if ((user as any).state) setState((user as any).state);
      if ((user as any).occupation) setOccupation((user as any).occupation);
    }
  }, [user]);

  const handleSave = async () => {
    setSaving(true);
    try {
      const res = await updateUserProfile(
        {
          phone: phone.trim(),
          address: address.trim(),
          city: city.trim(),
          state: state.trim(),
          occupation: occupation.trim(),
        },
        token
      );

      if (res?.success) {
        showToast?.('Personal details updated successfully');
        await refreshUser?.();
      } else {
        showToast?.(res?.message || 'Failed to update details');
      }
    } catch (e: any) {
      showToast?.(e.message || 'Error updating profile');
    } finally {
      setSaving(false);
    }
  };

  const userName = user?.name || 'User Profile';
  const userInitials = userName
    .split(' ')
    .map((w) => w[0])
    .join('')
    .slice(0, 2)
    .toUpperCase();

  return (
    <SafeAreaView style={styles.safeArea}>
      <StatusBar barStyle="dark-content" />
      <Header title="Personal Details" />

      <KeyboardAvoidingView
        behavior={Platform.OS === 'ios' ? 'padding' : undefined}
        style={{ flex: 1 }}
      >
        <ScrollView contentContainerStyle={styles.scrollContent} showsVerticalScrollIndicator={false}>
          {/* Identity Header Card */}
          <View style={styles.identityCard}>
            <View style={styles.avatarWrap}>
              <Text style={styles.avatarText}>{userInitials || 'P'}</Text>
            </View>
            <View style={{ flex: 1, gap: 4 }}>
              <Text style={styles.fullNameText}>{userName}</Text>
              <Text style={styles.emailText}>{user?.email || '—'}</Text>
              <View style={styles.badgeRow}>
                <View style={styles.bvnBadge}>
                  <SymbolView
                    name={{ ios: 'checkmark.shield.fill', android: 'verified', web: 'verified' } as any}
                    size={12}
                    tintColor={BrandColors.evergreen}
                  />
                  <Text style={styles.bvnBadgeText}>BVN Verified</Text>
                </View>
                <View style={styles.tierBadge}>
                  <Text style={styles.tierBadgeText}>Tier {user?.kyc_tier ?? 2}</Text>
                </View>
              </View>
            </View>
          </View>

          {/* Verified KYC Data (Read-only) */}
          <View style={styles.sectionWrap}>
            <Text style={styles.sectionHeaderTitle}>Verified KYC Identity</Text>
            <View style={styles.cardBox}>
              <View style={styles.itemRow}>
                <Text style={styles.label}>Legal Name</Text>
                <Text style={styles.valueReadonly}>{userName}</Text>
              </View>
              <View style={styles.itemRow}>
                <Text style={styles.label}>Date of Birth</Text>
                <Text style={styles.valueReadonly}>{(user as any)?.date_of_birth || '14 Mar 1994'}</Text>
              </View>
              <View style={styles.itemRow}>
                <Text style={styles.label}>Bank Verification Number (BVN)</Text>
                <Text style={styles.valueReadonly}>222 ••••• 194</Text>
              </View>
              <View style={[styles.itemRow, { borderBottomWidth: 0 }]}>
                <Text style={styles.label}>National Identity Number (NIN)</Text>
                <Text style={styles.valueReadonly}>541 ••••• 982</Text>
              </View>
            </View>
            <Text style={styles.disclaimer}>
              Identity details are verified against government databases and cannot be modified.
            </Text>
          </View>

          {/* Contact & Address (Editable) */}
          <View style={styles.sectionWrap}>
            <Text style={styles.sectionHeaderTitle}>Contact & Residential Info</Text>
            <View style={styles.cardBox}>
              <View style={styles.inputRow}>
                <Text style={styles.label}>Phone Number</Text>
                <TextInput
                  style={styles.textInput}
                  value={phone}
                  onChangeText={setPhone}
                  keyboardType="phone-pad"
                  placeholderTextColor={BrandColors.steel}
                />
              </View>
              <View style={styles.inputRow}>
                <Text style={styles.label}>Residential Address</Text>
                <TextInput
                  style={styles.textInput}
                  value={address}
                  onChangeText={setAddress}
                  placeholder="Street address"
                  placeholderTextColor={BrandColors.steel}
                />
              </View>
              <View style={styles.inputRow}>
                <Text style={styles.label}>City</Text>
                <TextInput
                  style={styles.textInput}
                  value={city}
                  onChangeText={setCity}
                  placeholder="City"
                  placeholderTextColor={BrandColors.steel}
                />
              </View>
              <View style={styles.inputRow}>
                <Text style={styles.label}>State</Text>
                <TextInput
                  style={styles.textInput}
                  value={state}
                  onChangeText={setState}
                  placeholder="State"
                  placeholderTextColor={BrandColors.steel}
                />
              </View>
              <View style={[styles.inputRow, { borderBottomWidth: 0 }]}>
                <Text style={styles.label}>Occupation</Text>
                <TextInput
                  style={styles.textInput}
                  value={occupation}
                  onChangeText={setOccupation}
                  placeholder="e.g. Software Engineer"
                  placeholderTextColor={BrandColors.steel}
                />
              </View>
            </View>
          </View>

          {/* Save Button */}
          <TouchableOpacity
            style={[styles.saveBtn, saving && { opacity: 0.7 }]}
            onPress={handleSave}
            disabled={saving}
            activeOpacity={0.88}
          >
            {saving ? (
              <ActivityIndicator size="small" color={BrandColors.navy} />
            ) : (
              <Text style={styles.saveBtnText}>Save changes</Text>
            )}
          </TouchableOpacity>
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
  scrollContent: {
    paddingHorizontal: 20,
    paddingTop: 12,
    paddingBottom: 40,
    gap: 18,
  },
  identityCard: {
    flexDirection: 'row',
    alignItems: 'center',
    backgroundColor: BrandColors.white,
    padding: 18,
    borderRadius: Radius.lg,
    borderWidth: 1,
    borderColor: BrandColors.fog,
    gap: 14,
  },
  avatarWrap: {
    width: 52,
    height: 52,
    borderRadius: 26,
    backgroundColor: BrandColors.mint,
    alignItems: 'center',
    justifyContent: 'center',
  },
  avatarText: {
    fontFamily: FontFamily.bold,
    fontSize: 18,
    color: BrandColors.navy,
  },
  fullNameText: {
    fontFamily: FontFamily.bold,
    fontSize: 16,
    color: BrandColors.navy,
  },
  emailText: {
    fontFamily: FontFamily.regular,
    fontSize: 13,
    color: BrandColors.steel,
  },
  badgeRow: {
    flexDirection: 'row',
    gap: 8,
    marginTop: 4,
  },
  bvnBadge: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 4,
    backgroundColor: BrandColors.successBg,
    paddingHorizontal: 8,
    paddingVertical: 3,
    borderRadius: Radius.pill,
  },
  bvnBadgeText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 11,
    color: BrandColors.evergreen,
  },
  tierBadge: {
    backgroundColor: BrandColors.mist,
    paddingHorizontal: 8,
    paddingVertical: 3,
    borderRadius: Radius.pill,
    borderWidth: 1,
    borderColor: BrandColors.fog,
  },
  tierBadgeText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 11,
    color: BrandColors.navy,
  },
  sectionWrap: {
    gap: 8,
  },
  sectionHeaderTitle: {
    fontFamily: FontFamily.bold,
    fontSize: 13,
    color: BrandColors.steel,
    textTransform: 'uppercase',
    letterSpacing: 0.5,
  },
  cardBox: {
    backgroundColor: BrandColors.white,
    borderRadius: Radius.lg,
    overflow: 'hidden',
    borderWidth: 1,
    borderColor: BrandColors.fog,
  },
  itemRow: {
    paddingHorizontal: 16,
    paddingVertical: 12,
    borderBottomWidth: 1,
    borderBottomColor: BrandColors.mist,
    gap: 2,
  },
  inputRow: {
    paddingHorizontal: 16,
    paddingVertical: 10,
    borderBottomWidth: 1,
    borderBottomColor: BrandColors.mist,
    gap: 2,
  },
  label: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: BrandColors.steel,
  },
  valueReadonly: {
    fontFamily: FontFamily.semiBold,
    fontSize: 14,
    color: BrandColors.navy,
  },
  textInput: {
    fontFamily: FontFamily.medium,
    fontSize: 14,
    color: BrandColors.navy,
    paddingVertical: 4,
  },
  disclaimer: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: BrandColors.steel,
    lineHeight: 18,
    paddingHorizontal: 4,
  },
  saveBtn: {
    backgroundColor: BrandColors.mint,
    borderRadius: Radius.pill,
    height: 50,
    alignItems: 'center',
    justifyContent: 'center',
    marginTop: 6,
  },
  saveBtnText: {
    fontFamily: FontFamily.bold,
    fontSize: 15,
    color: BrandColors.navy,
  },
});
