import React, { useState, useEffect } from 'react';
import {
  StyleSheet,
  ScrollView,
  View,
  Text,
  TouchableOpacity,
  SafeAreaView,
  StatusBar,
  Alert,
  Modal,
  Switch,
  ActivityIndicator,
} from 'react-native';
import { useRouter } from 'expo-router';
import { BrandColors, FontFamily, Radius } from '@/constants/theme';
import { SymbolView } from 'expo-symbols';
import { useAuth } from '@/context/AuthContext';
import { getBankAccounts, getWalletSummary } from '@/services/api';

export default function MeScreen() {
  const router = useRouter();
  const { user, token, logout, showToast, refreshUser } = useAuth();

  const userName = user?.name || 'Adaeze Okafor';
  const userPhone = user?.phone || '+234 803 555 0142';
  const userInitials = userName
    .split(' ')
    .map((x) => x[0])
    .join('')
    .substring(0, 2)
    .toUpperCase();

  // Modals state for Screens 105, 106, 107, 117, 118
  const [limitsModalVisible, setLimitsModalVisible] = useState(false);
  const [linkedModalVisible, setLinkedModalVisible] = useState(false);
  const [privacyModalVisible, setPrivacyModalVisible] = useState(false);
  const [aboutModalVisible, setAboutModalVisible] = useState(false);
  const [deactivateModalVisible, setDeactivateModalVisible] = useState(false);

  // Live Linked Bank Accounts (Screen 106)
  const [bankAccounts, setBankAccounts] = useState<any[]>([]);
  const [loadingAccounts, setLoadingAccounts] = useState(false);

  useEffect(() => {
    async function loadAccounts() {
      if (token) {
        setLoadingAccounts(true);
        try {
          const res = await getBankAccounts(token);
          if (res?.success && Array.isArray(res.data)) {
            setBankAccounts(res.data);
          }
        } catch (e) {
          // fallback
        } finally {
          setLoadingAccounts(false);
        }
      }
    }
    loadAccounts();
  }, [token]);

  // Privacy toggles state (Screen 105)
  const [marketingConsent, setMarketingConsent] = useState(false);
  const [analyticsConsent, setAnalyticsConsent] = useState(true);
  const [personalizedOffers, setPersonalizedOffers] = useState(true);

  const meGroups = [
    {
      title: 'ACCOUNT & IDENTITY',
      items: [
        {
          ic: 'person.fill',
          t: 'Personal details',
          v: '',
          go: () => router.push('/personal' as any),
        },
        {
          ic: 'faceid',
          t: 'Verification & KYC',
          v: `Tier ${user?.kyc_tier ?? 2}`,
          go: () => router.push('/verification' as any),
        },
        {
          ic: 'chart.bar.fill',
          t: 'Account limits',
          v: '₦1,000,000 / day',
          go: () => setLimitsModalVisible(true),
        },
        {
          ic: 'building.columns.fill',
          t: 'Linked accounts',
          v: '2 Accounts',
          go: () => setLinkedModalVisible(true),
        },
        {
          ic: 'person.2.fill',
          t: 'Beneficiaries',
          v: '',
          go: () => router.push('/beneficiaries' as any),
        },
        {
          ic: 'doc.plaintext',
          t: 'Account statement',
          v: '',
          go: () => router.push('/statement' as any),
        },
      ],
    },
    {
      title: 'SECURITY, PREFERENCES & PRIVACY',
      items: [
        {
          ic: 'shield.lefthalf.filled',
          t: 'Security & PIN',
          v: 'Protected',
          go: () => router.push('/security' as any),
        },
        {
          ic: 'bell.fill',
          t: 'Notification settings',
          v: '',
          go: () => router.push('/notifications' as any),
        },
        {
          ic: 'hand.raised.fill',
          t: 'Privacy controls',
          v: '',
          go: () => setPrivacyModalVisible(true),
        },
        {
          ic: 'globe',
          t: 'Language & currency',
          v: 'EN · NGN (₦)',
          go: () => {
            Alert.alert('Language & Currency', 'Current: English (Nigeria) · NGN (₦)', [
              { text: 'English (NGN ₦)', onPress: () => showToast?.('Currency set to NGN (₦)') },
              { text: 'USD ($)', onPress: () => showToast?.('Currency set to USD ($)') },
              { text: 'Cancel', style: 'cancel' },
            ]);
          },
        },
      ],
    },
    {
      title: 'SUPPORT & COMPANY',
      items: [
        {
          ic: 'questionmark.circle.fill',
          t: 'Help center & support',
          v: '',
          go: () => router.push('/help' as any),
        },
        {
          ic: 'info.circle.fill',
          t: 'About LedgerPay',
          v: 'v2.4.0',
          go: () => setAboutModalVisible(true),
        },
        {
          ic: 'slash.circle.fill',
          t: 'Deactivate account',
          v: '',
          go: () => setDeactivateModalVisible(true),
        },
      ],
    },
    {
      title: 'SYSTEM PREVIEW',
      items: [
        {
          ic: 'exclamationmark.triangle.fill',
          t: 'Error page',
          v: '',
          go: () => router.push('/error' as any),
        },
        {
          ic: 'wifi.slash',
          t: 'Offline page',
          v: '',
          go: () => router.push('/offline' as any),
        },
      ],
    },
  ];

  const handleLogout = () => {
    Alert.alert('Log out', 'Are you sure you want to log out of LedgerPay?', [
      { text: 'Cancel', style: 'cancel' },
      {
        text: 'Log out',
        style: 'destructive',
        onPress: async () => {
          await logout();
          router.replace('/(auth)/login');
        },
      },
    ]);
  };

  const handleLock = () => {
    showToast?.('App locked');
    router.replace('/(auth)/login');
  };

  const handleConfirmDeactivate = () => {
    setDeactivateModalVisible(false);
    Alert.alert(
      'Account Closure Request Received',
      'Your deactivation request has been scheduled. Your account has a 30-day grace period during which you can log in at any time to cancel closure.',
      [
        {
          text: 'Log Out Now',
          onPress: async () => {
            await logout();
            router.replace('/(auth)/login');
          },
        },
      ]
    );
  };

  return (
    <SafeAreaView style={styles.safeArea}>
      <StatusBar barStyle="dark-content" />

      <ScrollView contentContainerStyle={styles.scrollContent} showsVerticalScrollIndicator={false}>
        {/* User Profile Header (Screen 97) */}
        <View style={styles.profileHeader}>
          <View style={styles.avatar}>
            <Text style={styles.avatarText}>{userInitials}</Text>
          </View>
          <View style={styles.profileInfo}>
            <Text style={styles.profileName}>{userName}</Text>
            <Text style={styles.profilePhone}>{userPhone}</Text>
          </View>
        </View>

        {/* Verification Tier Banner (Screen 99) */}
        <TouchableOpacity
          style={styles.tierCard}
          onPress={() => router.push('/verification')}
          activeOpacity={0.88}
        >
          <View style={styles.tierTopRow}>
            <Text style={styles.tierCardTitle}>Verification · Tier {user?.kyc_tier ?? 2} of 3</Text>
            <Text style={styles.tierUpgradeLink}>Upgrade Tier</Text>
          </View>
          <View style={styles.tierBarRow}>
            <View style={[styles.tierSegment, { backgroundColor: BrandColors.mint }]} />
            <View style={[styles.tierSegment, { backgroundColor: BrandColors.mint }]} />
            <View style={[styles.tierSegment, { backgroundColor: '#1E2D47' }]} />
          </View>
        </TouchableOpacity>

        {/* Settings Groups (Screens 97–118) */}
        {meGroups.map((group, gIdx) => (
          <View key={gIdx} style={styles.groupContainer}>
            <Text style={styles.groupHeader}>{group.title}</Text>
            <View style={styles.cardBox}>
              {group.items.map((item, iIdx) => (
                <TouchableOpacity
                  key={iIdx}
                  style={[
                    styles.rowItem,
                    iIdx === group.items.length - 1 && { borderBottomWidth: 0 },
                  ]}
                  onPress={item.go}
                  activeOpacity={0.7}
                >
                  <SymbolView
                    name={item.ic as any}
                    size={20}
                    tintColor={item.t.includes('Deactivate') ? BrandColors.error : BrandColors.navy}
                  />
                  <Text
                    style={[
                      styles.rowLabel,
                      item.t.includes('Deactivate') && { color: BrandColors.error },
                    ]}
                  >
                    {item.t}
                  </Text>
                  {item.v ? <Text style={styles.rowValue}>{item.v}</Text> : null}
                  <SymbolView
                    name={{ ios: 'chevron.right', android: 'chevron_right', web: 'chevron_right' } as any}
                    size={16}
                    tintColor={BrandColors.steel}
                  />
                </TouchableOpacity>
              ))}
            </View>
          </View>
        ))}

        {/* Lock and Logout buttons */}
        <View style={styles.bottomButtonsRow}>
          <TouchableOpacity style={styles.lockBtn} onPress={handleLock} activeOpacity={0.8}>
            <SymbolView
              name={{ ios: 'lock.fill', android: 'lock', web: 'lock' } as any}
              size={18}
              tintColor={BrandColors.navy}
            />
            <Text style={styles.lockBtnText}>Lock app</Text>
          </TouchableOpacity>

          <TouchableOpacity style={styles.logoutBtn} onPress={handleLogout} activeOpacity={0.8}>
            <SymbolView
              name={{ ios: 'rectangle.portrait.and.arrow.right', android: 'logout', web: 'logout' } as any}
              size={18}
              tintColor={BrandColors.error}
            />
            <Text style={styles.logoutBtnText}>Log out</Text>
          </TouchableOpacity>
        </View>
      </ScrollView>

      {/* SCREEN 107: ACCOUNT LIMITS MODAL */}
      <Modal visible={limitsModalVisible} animationType="slide" transparent>
        <View style={styles.modalOverlay}>
          <View style={styles.modalCard}>
            <View style={styles.modalHeader}>
              <Text style={styles.modalTitle}>Applicable Account Limits</Text>
              <TouchableOpacity onPress={() => setLimitsModalVisible(false)}>
                <SymbolView
                  name={{ ios: 'xmark.circle.fill', android: 'close', web: 'close' } as any}
                  size={24}
                  tintColor={BrandColors.steel}
                />
              </TouchableOpacity>
            </View>

            <View style={styles.modalBody}>
              <View style={styles.tierPillRow}>
                <Text style={styles.tierPillText}>Current Status: Tier 2 (Standard)</Text>
              </View>

              <View style={styles.limitRow}>
                <Text style={styles.limitLabel}>Single Transaction Limit</Text>
                <Text style={styles.limitVal}>₦200,000.00</Text>
              </View>

              <View style={styles.limitRow}>
                <Text style={styles.limitLabel}>Daily Transfer Limit</Text>
                <Text style={styles.limitVal}>₦1,000,000.00</Text>
              </View>

              <View style={styles.limitRow}>
                <Text style={styles.limitLabel}>Maximum Wallet Balance</Text>
                <Text style={styles.limitVal}>₦5,000,000.00</Text>
              </View>

              <View style={[styles.limitRow, { borderBottomWidth: 0 }]}>
                <Text style={styles.limitLabel}>International Card Monthly</Text>
                <Text style={styles.limitVal}>$10,000.00 USD</Text>
              </View>

              <TouchableOpacity
                style={styles.modalActionBtn}
                onPress={() => {
                  setLimitsModalVisible(false);
                  router.push('/verification');
                }}
              >
                <Text style={styles.modalActionBtnText}>Upgrade to Tier 3 (Unlimited)</Text>
              </TouchableOpacity>
            </View>
          </View>
        </View>
      </Modal>

      {/* SCREEN 106: LINKED ACCOUNTS MODAL */}
      <Modal visible={linkedModalVisible} animationType="slide" transparent>
        <View style={styles.modalOverlay}>
          <View style={styles.modalCard}>
            <View style={styles.modalHeader}>
              <Text style={styles.modalTitle}>Linked Payment Methods</Text>
              <TouchableOpacity onPress={() => setLinkedModalVisible(false)}>
                <SymbolView
                  name={{ ios: 'xmark.circle.fill', android: 'close', web: 'close' } as any}
                  size={24}
                  tintColor={BrandColors.steel}
                />
              </TouchableOpacity>
            </View>

            <View style={styles.modalBody}>
              {loadingAccounts ? (
                <ActivityIndicator color={BrandColors.navy} style={{ paddingVertical: 20 }} />
              ) : bankAccounts.length > 0 ? (
                bankAccounts.map((acc, idx) => (
                  <View key={acc.id || idx} style={styles.linkedItem}>
                    <View style={styles.linkedIconWrap}>
                      <SymbolView
                        name={{ ios: 'building.columns.fill', android: 'account_balance', web: 'account_balance' } as any}
                        size={20}
                        tintColor={BrandColors.navy}
                      />
                    </View>
                    <View style={{ flex: 1 }}>
                      <Text style={styles.linkedTitle}>{acc.bank_name || 'Commercial Bank'}</Text>
                      <Text style={styles.linkedSub}>•••• {acc.account_number?.slice(-4) || '7891'} · {acc.account_name || userName}</Text>
                    </View>
                    {idx === 0 && (
                      <View style={styles.primaryPill}>
                        <Text style={styles.primaryPillText}>Primary</Text>
                      </View>
                    )}
                  </View>
                ))
              ) : (
                <>
                  <View style={styles.linkedItem}>
                    <View style={styles.linkedIconWrap}>
                      <SymbolView
                        name={{ ios: 'building.columns.fill', android: 'account_balance', web: 'account_balance' } as any}
                        size={20}
                        tintColor={BrandColors.navy}
                      />
                    </View>
                    <View style={{ flex: 1 }}>
                      <Text style={styles.linkedTitle}>Guaranty Trust Bank</Text>
                      <Text style={styles.linkedSub}>•••• 7891 · {userName}</Text>
                    </View>
                    <View style={styles.primaryPill}>
                      <Text style={styles.primaryPillText}>Primary</Text>
                    </View>
                  </View>

                  <View style={styles.linkedItem}>
                    <View style={styles.linkedIconWrap}>
                      <SymbolView
                        name={{ ios: 'creditcard.fill', android: 'credit_card', web: 'credit_card' } as any}
                        size={20}
                        tintColor={BrandColors.navy}
                      />
                    </View>
                    <View style={{ flex: 1 }}>
                      <Text style={styles.linkedTitle}>Mastercard Debit</Text>
                      <Text style={styles.linkedSub}>Expires 08/28 · Standard Chartered</Text>
                    </View>
                  </View>
                </>
              )}

              <TouchableOpacity
                style={styles.modalActionBtn}
                onPress={() => {
                  setLinkedModalVisible(false);
                  router.push('/transfer');
                }}
              >
                <Text style={styles.modalActionBtnText}>+ Link New Bank Account</Text>
              </TouchableOpacity>
            </View>
          </View>
        </View>
      </Modal>

      {/* SCREEN 105: PRIVACY CONTROLS MODAL */}
      <Modal visible={privacyModalVisible} animationType="slide" transparent>
        <View style={styles.modalOverlay}>
          <View style={styles.modalCard}>
            <View style={styles.modalHeader}>
              <Text style={styles.modalTitle}>Privacy & Data Controls</Text>
              <TouchableOpacity onPress={() => setPrivacyModalVisible(false)}>
                <SymbolView
                  name={{ ios: 'xmark.circle.fill', android: 'close', web: 'close' } as any}
                  size={24}
                  tintColor={BrandColors.steel}
                />
              </TouchableOpacity>
            </View>

            <View style={styles.modalBody}>
              <View style={styles.toggleRowModal}>
                <View style={{ flex: 1 }}>
                  <Text style={styles.toggleTitle}>Marketing & Promo Emails</Text>
                  <Text style={styles.toggleSub}>Receive seasonal deals and cashback vouchers.</Text>
                </View>
                <Switch
                  value={marketingConsent}
                  onValueChange={setMarketingConsent}
                  trackColor={{ false: BrandColors.fog, true: BrandColors.evergreen }}
                  thumbColor={BrandColors.white}
                />
              </View>

              <View style={styles.toggleRowModal}>
                <View style={{ flex: 1 }}>
                  <Text style={styles.toggleTitle}>Personalized Recommendations</Text>
                  <Text style={styles.toggleSub}>Tailor bills and service shortcuts to your spending.</Text>
                </View>
                <Switch
                  value={personalizedOffers}
                  onValueChange={setPersonalizedOffers}
                  trackColor={{ false: BrandColors.fog, true: BrandColors.evergreen }}
                  thumbColor={BrandColors.white}
                />
              </View>

              <View style={styles.toggleRowModal}>
                <View style={{ flex: 1 }}>
                  <Text style={styles.toggleTitle}>Anonymized Product Analytics</Text>
                  <Text style={styles.toggleSub}>Helps improve app performance and error tracking.</Text>
                </View>
                <Switch
                  value={analyticsConsent}
                  onValueChange={setAnalyticsConsent}
                  trackColor={{ false: BrandColors.fog, true: BrandColors.evergreen }}
                  thumbColor={BrandColors.white}
                />
              </View>

              <TouchableOpacity
                style={styles.outlineActionBtn}
                onPress={() => {
                  showToast?.('Data export requested. Check your email shortly.');
                }}
              >
                <Text style={styles.outlineActionBtnText}>Download Personal Data Archive</Text>
              </TouchableOpacity>
            </View>
          </View>
        </View>
      </Modal>

      {/* SCREEN 118: ABOUT PAYTREL MODAL */}
      <Modal visible={aboutModalVisible} animationType="slide" transparent>
        <View style={styles.modalOverlay}>
          <View style={styles.modalCard}>
            <View style={styles.modalHeader}>
              <Text style={styles.modalTitle}>About LedgerPay</Text>
              <TouchableOpacity onPress={() => setAboutModalVisible(false)}>
                <SymbolView
                  name={{ ios: 'xmark.circle.fill', android: 'close', web: 'close' } as any}
                  size={24}
                  tintColor={BrandColors.steel}
                />
              </TouchableOpacity>
            </View>

            <View style={styles.modalBody}>
              <View style={styles.aboutHero}>
                <Text style={styles.aboutLogo}>PAYTREL</Text>
                <Text style={styles.aboutVersion}>Version 2.4.0 (Build 2026.11.16)</Text>
              </View>

              <Text style={styles.aboutBodyText}>
                LedgerPay Technologies Limited is a licensed financial services and digital utility infrastructure platform.
              </Text>

              <View style={styles.complianceBox}>
                <SymbolView
                  name={{ ios: 'checkmark.shield.fill', android: 'verified', web: 'verified' } as any}
                  size={16}
                  tintColor={BrandColors.evergreen}
                />
                <Text style={styles.complianceText}>
                  Licensed CBN PSSP partner · Deposits insured by NDIC through partner custodian banks.
                </Text>
              </View>

              <View style={styles.aboutLinksCol}>
                <TouchableOpacity onPress={() => showToast?.('Terms of Service')}>
                  <Text style={styles.aboutLink}>Terms of Service</Text>
                </TouchableOpacity>
                <TouchableOpacity onPress={() => showToast?.('Privacy Policy')}>
                  <Text style={styles.aboutLink}>Privacy Policy</Text>
                </TouchableOpacity>
                <TouchableOpacity onPress={() => showToast?.('Licenses & Disclosures')}>
                  <Text style={styles.aboutLink}>Licenses & Disclosures</Text>
                </TouchableOpacity>
              </View>
            </View>
          </View>
        </View>
      </Modal>

      {/* SCREEN 117: ACCOUNT DEACTIVATION MODAL */}
      <Modal visible={deactivateModalVisible} animationType="slide" transparent>
        <View style={styles.modalOverlay}>
          <View style={styles.modalCard}>
            <View style={styles.modalHeader}>
              <Text style={[styles.modalTitle, { color: BrandColors.error }]}>Account Deactivation</Text>
              <TouchableOpacity onPress={() => setDeactivateModalVisible(false)}>
                <SymbolView
                  name={{ ios: 'xmark.circle.fill', android: 'close', web: 'close' } as any}
                  size={24}
                  tintColor={BrandColors.steel}
                />
              </TouchableOpacity>
            </View>

            <View style={styles.modalBody}>
              <Text style={styles.deactivateWarning}>
                Are you sure you want to request deactivation of your LedgerPay account?
              </Text>

              <View style={styles.deactivateList}>
                <Text style={styles.deactivateItem}>• All virtual cards will be immediately terminated.</Text>
                <Text style={styles.deactivateItem}>• Any active virtual phone number leases will be cancelled.</Text>
                <Text style={styles.deactivateItem}>• Outstanding wallet balance must be withdrawn before final closure.</Text>
                <Text style={styles.deactivateItem}>• You have a 30-day grace period to reactivate by simply logging in.</Text>
              </View>

              <TouchableOpacity style={styles.dangerActionBtn} onPress={handleConfirmDeactivate}>
                <Text style={styles.dangerActionBtnText}>Confirm Deactivation Request</Text>
              </TouchableOpacity>

              <TouchableOpacity
                style={styles.outlineActionBtn}
                onPress={() => setDeactivateModalVisible(false)}
              >
                <Text style={styles.outlineActionBtnText}>Cancel & Keep Account</Text>
              </TouchableOpacity>
            </View>
          </View>
        </View>
      </Modal>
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
    paddingTop: 8,
    paddingBottom: 36,
  },
  profileHeader: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 14,
    marginBottom: 16,
  },
  avatar: {
    width: 60,
    height: 60,
    borderRadius: 30,
    backgroundColor: BrandColors.mint,
    alignItems: 'center',
    justifyContent: 'center',
  },
  avatarText: {
    fontFamily: FontFamily.bold,
    fontSize: 20,
    color: BrandColors.navy,
  },
  profileInfo: {
    flexDirection: 'column',
    gap: 2,
  },
  profileName: {
    fontFamily: FontFamily.semiBold,
    fontSize: 18,
    color: BrandColors.navy,
  },
  profilePhone: {
    fontFamily: FontFamily.regular,
    fontSize: 13,
    color: BrandColors.steel,
  },
  tierCard: {
    backgroundColor: BrandColors.navy,
    borderRadius: 14,
    padding: 16,
    flexDirection: 'column',
    gap: 12,
    marginBottom: 20,
  },
  tierTopRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
  },
  tierCardTitle: {
    fontFamily: FontFamily.medium,
    fontSize: 13,
    color: BrandColors.white,
  },
  tierUpgradeLink: {
    fontFamily: FontFamily.semiBold,
    fontSize: 13,
    color: BrandColors.mint,
  },
  tierBarRow: {
    flexDirection: 'row',
    gap: 6,
  },
  tierSegment: {
    flex: 1,
    height: 6,
    borderRadius: 3,
  },
  groupContainer: {
    marginBottom: 18,
  },
  groupHeader: {
    fontFamily: FontFamily.semiBold,
    fontSize: 12,
    color: BrandColors.steel,
    letterSpacing: 0.5,
    marginBottom: 8,
  },
  cardBox: {
    backgroundColor: BrandColors.white,
    borderRadius: 14,
    overflow: 'hidden',
    shadowColor: BrandColors.navy,
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.04,
    shadowRadius: 5,
    elevation: 2,
  },
  rowItem: {
    flexDirection: 'row',
    alignItems: 'center',
    paddingHorizontal: 16,
    paddingVertical: 14,
    borderBottomWidth: 1,
    borderBottomColor: BrandColors.cloud,
    gap: 14,
  },
  rowLabel: {
    flex: 1,
    fontFamily: FontFamily.medium,
    fontSize: 14,
    color: BrandColors.navy,
  },
  rowValue: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: BrandColors.steel,
  },
  bottomButtonsRow: {
    flexDirection: 'row',
    gap: 10,
    marginTop: 8,
  },
  lockBtn: {
    flex: 1,
    height: 48,
    borderRadius: Radius.pill,
    backgroundColor: BrandColors.white,
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'center',
    gap: 8,
    shadowColor: BrandColors.navy,
    shadowOffset: { width: 0, height: 1 },
    shadowOpacity: 0.04,
    shadowRadius: 4,
    elevation: 1,
  },
  lockBtnText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 14,
    color: BrandColors.navy,
  },
  logoutBtn: {
    flex: 1,
    height: 48,
    borderRadius: Radius.pill,
    backgroundColor: BrandColors.errorBg,
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'center',
    gap: 8,
  },
  logoutBtnText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 14,
    color: BrandColors.error,
  },
  modalOverlay: {
    flex: 1,
    backgroundColor: 'rgba(16, 29, 50, 0.6)',
    justifyContent: 'flex-end',
  },
  modalCard: {
    backgroundColor: BrandColors.white,
    borderTopLeftRadius: 24,
    borderTopRightRadius: 24,
    padding: 20,
    paddingBottom: 36,
    gap: 16,
    maxHeight: '85%',
  },
  modalHeader: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    paddingBottom: 8,
    borderBottomWidth: 1,
    borderBottomColor: BrandColors.cloud,
  },
  modalTitle: {
    fontFamily: FontFamily.bold,
    fontSize: 17,
    color: BrandColors.navy,
  },
  modalBody: {
    gap: 14,
  },
  tierPillRow: {
    backgroundColor: BrandColors.mint,
    paddingVertical: 6,
    paddingHorizontal: 12,
    borderRadius: Radius.pill,
    alignSelf: 'flex-start',
  },
  tierPillText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 12,
    color: BrandColors.evergreen,
  },
  limitRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    paddingVertical: 10,
    borderBottomWidth: 1,
    borderBottomColor: BrandColors.cloud,
  },
  limitLabel: {
    fontFamily: FontFamily.regular,
    fontSize: 13,
    color: BrandColors.steel,
  },
  limitVal: {
    fontFamily: FontFamily.bold,
    fontSize: 14,
    color: BrandColors.navy,
  },
  modalActionBtn: {
    backgroundColor: BrandColors.navy,
    height: 48,
    borderRadius: Radius.pill,
    alignItems: 'center',
    justifyContent: 'center',
    marginTop: 6,
  },
  modalActionBtnText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 14,
    color: BrandColors.white,
  },
  linkedItem: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 12,
    padding: 12,
    backgroundColor: BrandColors.mist,
    borderRadius: Radius.md,
  },
  linkedIconWrap: {
    width: 40,
    height: 40,
    borderRadius: 20,
    backgroundColor: BrandColors.white,
    alignItems: 'center',
    justifyContent: 'center',
  },
  linkedTitle: {
    fontFamily: FontFamily.semiBold,
    fontSize: 14,
    color: BrandColors.navy,
  },
  linkedSub: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: BrandColors.steel,
  },
  primaryPill: {
    backgroundColor: BrandColors.mint,
    paddingHorizontal: 8,
    paddingVertical: 4,
    borderRadius: Radius.pill,
  },
  primaryPillText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 11,
    color: BrandColors.evergreen,
  },
  toggleRowModal: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    paddingVertical: 8,
    gap: 12,
  },
  toggleTitle: {
    fontFamily: FontFamily.semiBold,
    fontSize: 14,
    color: BrandColors.navy,
  },
  toggleSub: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: BrandColors.steel,
    marginTop: 2,
  },
  outlineActionBtn: {
    height: 46,
    borderRadius: Radius.pill,
    borderWidth: 1,
    borderColor: BrandColors.cloud,
    alignItems: 'center',
    justifyContent: 'center',
    marginTop: 4,
  },
  outlineActionBtnText: {
    fontFamily: FontFamily.medium,
    fontSize: 13,
    color: BrandColors.navy,
  },
  aboutHero: {
    alignItems: 'center',
    paddingVertical: 8,
    gap: 4,
  },
  aboutLogo: {
    fontFamily: FontFamily.bold,
    fontSize: 24,
    color: BrandColors.navy,
    letterSpacing: 2,
  },
  aboutVersion: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: BrandColors.steel,
  },
  aboutBodyText: {
    fontFamily: FontFamily.regular,
    fontSize: 13,
    color: BrandColors.navy,
    lineHeight: 18,
    textAlign: 'center',
  },
  complianceBox: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 8,
    backgroundColor: '#ECFDF5',
    padding: 12,
    borderRadius: Radius.md,
    borderWidth: 1,
    borderColor: BrandColors.mint,
  },
  complianceText: {
    flex: 1,
    fontFamily: FontFamily.regular,
    fontSize: 11,
    color: BrandColors.evergreen,
    lineHeight: 15,
  },
  aboutLinksCol: {
    gap: 10,
    alignItems: 'center',
    paddingTop: 8,
  },
  aboutLink: {
    fontFamily: FontFamily.medium,
    fontSize: 13,
    color: BrandColors.navy,
    textDecorationLine: 'underline',
  },
  deactivateWarning: {
    fontFamily: FontFamily.semiBold,
    fontSize: 14,
    color: BrandColors.navy,
    lineHeight: 20,
  },
  deactivateList: {
    gap: 6,
    backgroundColor: BrandColors.errorBg,
    padding: 12,
    borderRadius: Radius.md,
  },
  deactivateItem: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: BrandColors.error,
    lineHeight: 16,
  },
  dangerActionBtn: {
    height: 48,
    borderRadius: Radius.pill,
    backgroundColor: BrandColors.error,
    alignItems: 'center',
    justifyContent: 'center',
    marginTop: 6,
  },
  dangerActionBtnText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 14,
    color: BrandColors.white,
  },
});
