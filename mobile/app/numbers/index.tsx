import React, { useState, useEffect, useCallback } from 'react';
import {
  StyleSheet,
  ScrollView,
  View,
  Text,
  TouchableOpacity,
  SafeAreaView,
  StatusBar,
  Clipboard,
  RefreshControl,
  ActivityIndicator,
  Alert,
} from 'react-native';
import { useRouter } from 'expo-router';
import { BrandColors, FontFamily, Radius } from '@/constants/theme';
import { SymbolView } from 'expo-symbols';
import Header from '@/components/Header';
import { ConfirmSheet, PinSheet, ProcessingModal, SuccessModal } from '@/components/Sheets';
import { useAuth } from '@/context/AuthContext';
import {
  getActiveVirtualNumbers,
  leaseVirtualNumber,
  renewVirtualNumber,
  releaseVirtualNumber,
  getVirtualNumberHistory,
} from '@/services/api';

interface ActiveNumberItem {
  id?: number;
  service: string;
  country: string;
  number: string;
  time_left: string;
  expires_at?: string;
  latest_code?: string;
  messages?: Array<{
    id: number;
    sender: string;
    message: string;
    otp_code: string;
    received_at: string;
  }>;
}

interface NumberHistoryItem {
  id: number;
  phone_number: string;
  country: string;
  service: string;
  status: string;
  price: number;
  date: string;
  latest_code?: string;
}

export default function VirtualNumbersScreen() {
  const router = useRouter();
  const { user, token, showToast, refreshUser } = useAuth();

  const [activeTab, setActiveTab] = useState<'buy' | 'active' | 'history'>('buy');

  // Countries (Screen 67 & 68)
  const countries = [
    { name: 'United States', code: '+1', base: 1800, flag: '🇺🇸' },
    { name: 'United Kingdom', code: '+44', base: 2500, flag: '🇬🇧' },
    { name: 'Canada', code: '+1', base: 2000, flag: '🇨🇦' },
    { name: 'Nigeria', code: '+234', base: 800, flag: '🇳🇬' },
    { name: 'Germany', code: '+49', base: 2800, flag: '🇩🇪' },
    { name: 'Kenya', code: '+254', base: 1100, flag: '🇰🇪' },
  ];

  // Permitted Use Cases (Screen 69)
  const services = [
    { name: 'WhatsApp', mult: 1.2, icon: 'message.fill' },
    { name: 'Telegram', mult: 1.0, icon: 'paperplane.fill' },
    { name: 'Google', mult: 0.8, icon: 'globe' },
    { name: 'TikTok', mult: 1.1, icon: 'play.fill' },
    { name: 'OpenAI', mult: 1.3, icon: 'sparkles' },
    { name: 'Other', mult: 1.0, icon: 'ellipsis.circle.fill' },
  ];

  const [selectedCountryIdx, setSelectedCountryIdx] = useState(0);
  const [selectedServiceIdx, setSelectedServiceIdx] = useState(0);

  // Active numbers state (Screen 72 & 73)
  const [activeNumbers, setActiveNumbers] = useState<ActiveNumberItem[]>([]);
  const [history, setHistory] = useState<NumberHistoryItem[]>([]);

  const [loading, setLoading] = useState(false);
  const [actionLoadingId, setActionLoadingId] = useState<number | null>(null);

  // Sheets
  const [confirmVisible, setConfirmVisible] = useState(false);
  const [pinVisible, setPinVisible] = useState(false);
  const [processing, setProcessing] = useState(false);
  const [successVisible, setSuccessVisible] = useState(false);
  const [successNum, setSuccessNum] = useState('');
  const [refCode, setRefCode] = useState('');

  const currentCountry = countries[selectedCountryIdx];
  const currentService = services[selectedServiceIdx];
  const price = Math.round((currentCountry.base * currentService.mult) / 50) * 50;

  const fetchActiveNumbers = useCallback(async () => {
    try {
      setLoading(true);
      const res = await getActiveVirtualNumbers(token);
      if (res?.success && Array.isArray(res.data)) {
        setActiveNumbers(res.data);
      }
    } catch (e) {
      // quiet fallback
    } finally {
      setLoading(false);
    }
  }, [token]);

  const fetchHistory = useCallback(async () => {
    try {
      setLoading(true);
      const res = await getVirtualNumberHistory(token);
      if (res?.success && Array.isArray(res.data)) {
        setHistory(res.data);
      }
    } catch (e) {
      // quiet fallback
    } finally {
      setLoading(false);
    }
  }, [token]);

  useEffect(() => {
    if (activeTab === 'active') {
      fetchActiveNumbers();
    } else if (activeTab === 'history') {
      fetchHistory();
    }
  }, [activeTab, fetchActiveNumbers, fetchHistory]);

  const handleCopyCode = (code?: string) => {
    if (!code) return;
    try {
      Clipboard.setString(code);
      showToast?.('SMS verification code copied to clipboard');
    } catch (e) {}
  };

  const handleReview = () => {
    const balance = user?.wallet_balance ?? 0;
    if (price > balance) {
      showToast?.('Insufficient wallet balance');
      return;
    }
    setConfirmVisible(true);
  };

  const handleConfirm = () => {
    setConfirmVisible(false);
    setPinVisible(true);
  };

  const handlePinComplete = async (pin: string) => {
    setPinVisible(false);
    setProcessing(true);

    try {
      const res = await leaseVirtualNumber(
        {
          country: currentCountry.name,
          service: currentService.name,
          price,
          pin,
        },
        token
      );

      setProcessing(false);

      if (res?.success && res.data) {
        setSuccessNum(res.data.phone_number);
        setRefCode(res.data.reference || 'PTR-NUM-8821');
        setSuccessVisible(true);
        refreshUser?.();
        fetchActiveNumbers();
      } else {
        showToast?.(res?.message || 'Virtual number purchase failed');
      }
    } catch (err) {
      setProcessing(false);
      showToast?.('Network error during number purchase');
    }
  };

  // Renew Number (Screen 74)
  const handleRenew = async (id?: number) => {
    if (!id) return;
    setActionLoadingId(id);
    try {
      const res = await renewVirtualNumber(id, token);
      if (res?.success) {
        showToast?.('Number validity extended by 20 minutes!');
        fetchActiveNumbers();
        refreshUser?.();
      } else {
        showToast?.(res?.message || 'Failed to renew number');
      }
    } finally {
      setActionLoadingId(null);
    }
  };

  // Release Number (Screen 76)
  const handleRelease = async (id?: number) => {
    if (!id) return;
    setActionLoadingId(id);
    try {
      const res = await releaseVirtualNumber(id, token);
      if (res?.success) {
        showToast?.(res.message || 'Number released successfully');
        fetchActiveNumbers();
        refreshUser?.();
      } else {
        showToast?.(res?.message || 'Failed to release number');
      }
    } finally {
      setActionLoadingId(null);
    }
  };

  return (
    <SafeAreaView style={styles.safeArea}>
      <StatusBar barStyle="dark-content" />
      <Header title="Virtual Numbers" />

      {/* Top Segment Navigation */}
      <View style={styles.segTrack}>
        <TouchableOpacity
          style={[styles.segBtn, activeTab === 'buy' && styles.segBtnActive]}
          onPress={() => setActiveTab('buy')}
        >
          <Text style={[styles.segBtnText, activeTab === 'buy' && styles.segBtnTextActive]}>
            Get Number
          </Text>
        </TouchableOpacity>

        <TouchableOpacity
          style={[styles.segBtn, activeTab === 'active' && styles.segBtnActive]}
          onPress={() => setActiveTab('active')}
        >
          <Text style={[styles.segBtnText, activeTab === 'active' && styles.segBtnTextActive]}>
            Active & Inbox ({activeNumbers.length})
          </Text>
        </TouchableOpacity>

        <TouchableOpacity
          style={[styles.segBtn, activeTab === 'history' && styles.segBtnActive]}
          onPress={() => setActiveTab('history')}
        >
          <Text style={[styles.segBtnText, activeTab === 'history' && styles.segBtnTextActive]}>
            History
          </Text>
        </TouchableOpacity>
      </View>

      {/* GET NUMBER (Screens 66–71) */}
      {activeTab === 'buy' && (
        <View style={styles.container}>
          <ScrollView contentContainerStyle={styles.scrollContent} showsVerticalScrollIndicator={false}>
            {/* Overview Banner (Screen 66) */}
            <View style={styles.heroCard}>
              <View style={styles.heroBadge}>
                <SymbolView
                  name={{ ios: 'shield.lefthalf.filled', android: 'verified_user', web: 'verified_user' } as any}
                  size={14}
                  tintColor={BrandColors.evergreen}
                />
                <Text style={styles.heroBadgeText}>Private OTP Verification</Text>
              </View>
              <Text style={styles.heroTitle}>Disposable international numbers</Text>
              <Text style={styles.heroSubtitle}>
                Bypass phone number checks for WhatsApp, Telegram, Google, and apps without exposing your real SIM.
              </Text>
            </View>

            {/* Country Selection (Screens 67 & 68) */}
            <View style={styles.fieldWrap}>
              <Text style={styles.fieldLabel}>Select Country</Text>
              <View style={styles.countryGrid}>
                {countries.map((c, idx) => {
                  const isSelected = selectedCountryIdx === idx;
                  return (
                    <TouchableOpacity
                      key={idx}
                      style={[styles.countryBtn, isSelected && styles.countryBtnActive]}
                      onPress={() => setSelectedCountryIdx(idx)}
                      activeOpacity={0.8}
                    >
                      <Text style={styles.flagText}>{c.flag}</Text>
                      <View style={styles.countryMeta}>
                        <Text style={[styles.countryTitle, isSelected && styles.countryTitleActive]}>
                          {c.name}
                        </Text>
                        <Text style={[styles.countryCode, isSelected && styles.countryCodeActive]}>
                          {c.code} · From ₦{c.base.toLocaleString()}
                        </Text>
                      </View>
                    </TouchableOpacity>
                  );
                })}
              </View>
            </View>

            {/* Service Selection (Screen 69) */}
            <View style={styles.fieldWrap}>
              <Text style={styles.fieldLabel}>Use It For</Text>
              <View style={styles.serviceGrid}>
                {services.map((s, idx) => {
                  const isSelected = selectedServiceIdx === idx;
                  return (
                    <TouchableOpacity
                      key={idx}
                      style={[styles.serviceBtn, isSelected && styles.serviceBtnActive]}
                      onPress={() => setSelectedServiceIdx(idx)}
                      activeOpacity={0.8}
                    >
                      <Text style={[styles.serviceBtnText, isSelected && styles.serviceBtnTextActive]}>
                        {s.name}
                      </Text>
                    </TouchableOpacity>
                  );
                })}
              </View>
            </View>

            {/* Number Details & Pricing (Screen 70) */}
            <View style={styles.priceCard}>
              <View style={styles.priceRow}>
                <Text style={styles.priceKey}>Country & Carrier</Text>
                <Text style={styles.priceVal}>{currentCountry.name} ({currentCountry.code})</Text>
              </View>
              <View style={styles.priceRow}>
                <Text style={styles.priceKey}>Service Allocation</Text>
                <Text style={styles.priceVal}>{currentService.name} OTP</Text>
              </View>
              <View style={styles.priceRow}>
                <Text style={styles.priceKey}>Active Window</Text>
                <Text style={styles.priceVal}>20 minutes</Text>
              </View>
              <View style={[styles.priceRow, { borderBottomWidth: 0 }]}>
                <Text style={[styles.priceKey, { fontFamily: FontFamily.semiBold, color: BrandColors.navy }]}>
                  Purchase Price
                </Text>
                <Text style={[styles.priceVal, { fontFamily: FontFamily.bold, fontSize: 17 }]}>
                  ₦{price.toLocaleString('en-NG', { minimumFractionDigits: 2 })}
                </Text>
              </View>
            </View>

            <View style={styles.guaranteeBox}>
              <SymbolView
                name={{ ios: 'checkmark.seal.fill', android: 'check_circle', web: 'check_circle' } as any}
                size={16}
                tintColor={BrandColors.evergreen}
              />
              <Text style={styles.guaranteeText}>
                Money-back guarantee: If no SMS code arrives within 20 minutes, 100% of the cost is automatically refunded to your wallet.
              </Text>
            </View>
          </ScrollView>

          {/* CTA (Screen 71) */}
          <View style={styles.bottomBar}>
            <TouchableOpacity style={styles.ctaBtn} onPress={handleReview} activeOpacity={0.88}>
              <Text style={styles.ctaBtnText}>
                Buy Number · ₦{price.toLocaleString()}
              </Text>
            </TouchableOpacity>
          </View>
        </View>
      )}

      {/* ACTIVE NUMBERS & SMS INBOX (Screens 72, 73, 74, 76) */}
      {activeTab === 'active' && (
        <ScrollView
          contentContainerStyle={styles.scrollContent}
          showsVerticalScrollIndicator={false}
          refreshControl={
            <RefreshControl refreshing={loading} onRefresh={fetchActiveNumbers} tintColor={BrandColors.evergreen} />
          }
        >
          <View style={styles.inboxHeader}>
            <Text style={styles.sectionHeader}>Active Leases & SMS Inbox</Text>
            <TouchableOpacity onPress={fetchActiveNumbers} style={styles.refreshPill}>
              <SymbolView
                name={{ ios: 'arrow.clockwise', android: 'refresh', web: 'refresh' } as any}
                size={12}
                tintColor={BrandColors.navy}
              />
              <Text style={styles.refreshPillText}>Refresh</Text>
            </TouchableOpacity>
          </View>

          {activeNumbers.length === 0 ? (
            <View style={styles.emptyCard}>
              <Text style={styles.emptyTitle}>No active virtual numbers</Text>
              <Text style={styles.emptySub}>
                Tap "Get Number" to lease a disposable phone number for SMS verification.
              </Text>
            </View>
          ) : (
            activeNumbers.map((v, idx) => (
              <View key={v.id || idx} style={styles.activeCard}>
                <View style={styles.activeTopRow}>
                  <View>
                    <Text style={styles.activeService}>
                      {v.service} · {v.country}
                    </Text>
                    <Text style={styles.activeNumText}>{v.number}</Text>
                  </View>
                  <View style={styles.timeBadge}>
                    <Text style={styles.timeBadgeText}>{v.time_left}</Text>
                  </View>
                </View>

                {/* SMS Inbox Stream (Screen 72) */}
                <View style={styles.smsInboxBox}>
                  <Text style={styles.smsInboxTitle}>Incoming SMS Messages</Text>
                  {v.messages && v.messages.length > 0 ? (
                    v.messages.map((m) => (
                      <View key={m.id} style={styles.smsBubble}>
                        <View style={styles.smsBubbleHeader}>
                          <Text style={styles.smsSender}>{m.sender}</Text>
                          <Text style={styles.smsTime}>{m.received_at}</Text>
                        </View>
                        <Text style={styles.smsBody}>{m.message}</Text>
                        {m.otp_code && (
                          <TouchableOpacity
                            style={styles.codeCopyRow}
                            onPress={() => handleCopyCode(m.otp_code)}
                            activeOpacity={0.8}
                          >
                            <Text style={styles.codeText}>{m.otp_code}</Text>
                            <View style={styles.copyPill}>
                              <Text style={styles.copyPillText}>Copy Code</Text>
                            </View>
                          </TouchableOpacity>
                        )}
                      </View>
                    ))
                  ) : v.latest_code ? (
                    <TouchableOpacity
                      style={styles.codeCopyRow}
                      onPress={() => handleCopyCode(v.latest_code)}
                      activeOpacity={0.8}
                    >
                      <Text style={styles.codeText}>{v.latest_code}</Text>
                      <View style={styles.copyPill}>
                        <Text style={styles.copyPillText}>Copy Code</Text>
                      </View>
                    </TouchableOpacity>
                  ) : (
                    <View style={styles.waitingBox}>
                      <ActivityIndicator size="small" color={BrandColors.mint} />
                      <Text style={styles.waitingText}>Listening for carrier SMS...</Text>
                    </View>
                  )}
                </View>

                {/* Actions: Renew (74) & Release (76) */}
                <View style={styles.activeActionsRow}>
                  <TouchableOpacity
                    style={styles.renewBtn}
                    onPress={() => handleRenew(v.id)}
                    disabled={actionLoadingId === v.id}
                  >
                    <Text style={styles.renewBtnText}>Extend +20m (₦400)</Text>
                  </TouchableOpacity>

                  <TouchableOpacity
                    style={styles.releaseBtn}
                    onPress={() => handleRelease(v.id)}
                    disabled={actionLoadingId === v.id}
                  >
                    <Text style={styles.releaseBtnText}>Release & Refund</Text>
                  </TouchableOpacity>
                </View>
              </View>
            ))
          )}
        </ScrollView>
      )}

      {/* NUMBER HISTORY (Screen 75) */}
      {activeTab === 'history' && (
        <ScrollView
          contentContainerStyle={styles.scrollContent}
          showsVerticalScrollIndicator={false}
          refreshControl={
            <RefreshControl refreshing={loading} onRefresh={fetchHistory} tintColor={BrandColors.evergreen} />
          }
        >
          <Text style={styles.sectionHeader}>Expired & Completed Numbers</Text>

          {history.length === 0 ? (
            <View style={styles.emptyCard}>
              <Text style={styles.emptyTitle}>No past numbers found</Text>
              <Text style={styles.emptySub}>
                Your completed and refunded virtual number leases will be recorded here.
              </Text>
            </View>
          ) : (
            history.map((item) => (
              <View key={item.id} style={styles.historyCard}>
                <View style={styles.historyTopRow}>
                  <View>
                    <Text style={styles.historyTitle}>
                      {item.service} · {item.country}
                    </Text>
                    <Text style={styles.historyNumber}>{item.phone_number}</Text>
                  </View>
                  <View
                    style={[
                      styles.statusPill,
                      {
                        backgroundColor:
                          item.status === 'completed'
                            ? BrandColors.mint
                            : item.status === 'released'
                            ? '#FEF3C7'
                            : BrandColors.cloud,
                      },
                    ]}
                  >
                    <Text
                      style={[
                        styles.statusText,
                        {
                          color:
                            item.status === 'completed'
                              ? BrandColors.evergreen
                              : item.status === 'released'
                              ? '#92400E'
                              : BrandColors.steel,
                        },
                      ]}
                    >
                      {item.status === 'completed'
                        ? 'Completed'
                        : item.status === 'released'
                        ? 'Refunded'
                        : 'Expired'}
                    </Text>
                  </View>
                </View>

                {item.latest_code && (
                  <View style={styles.historyCodeRow}>
                    <Text style={styles.historyCodeLabel}>Verification code used:</Text>
                    <Text style={styles.historyCodeVal}>{item.latest_code}</Text>
                  </View>
                )}

                <View style={styles.historyBottomRow}>
                  <Text style={styles.historyDate}>{item.date}</Text>
                  <Text style={styles.historyPrice}>₦{item.price.toLocaleString()}</Text>
                </View>
              </View>
            ))
          )}
        </ScrollView>
      )}

      {/* Confirmation Sheet */}
      <ConfirmSheet
        visible={confirmVisible}
        onClose={() => setConfirmVisible(false)}
        onConfirm={handleConfirm}
        title="Confirm Virtual Number"
        label={`${currentService.name} · ${currentCountry.name}`}
        amount={`₦${price.toLocaleString('en-NG', { minimumFractionDigits: 2 })}`}
        total={`₦${price.toLocaleString('en-NG', { minimumFractionDigits: 2 })}`}
        rows={[
          { k: 'Country', v: `${currentCountry.flag} ${currentCountry.name}` },
          { k: 'Carrier Code', v: currentCountry.code },
          { k: 'Intended For', v: `${currentService.name} verification` },
          { k: 'Lease Time', v: '20 minutes' },
          { k: 'Refund Policy', v: '100% refund if no SMS received' },
        ]}
      />

      {/* PIN Sheet */}
      <PinSheet
        visible={pinVisible}
        onClose={() => setPinVisible(false)}
        onPinComplete={handlePinComplete}
        subTitle={`Authorise ₦${price.toLocaleString('en-NG', { minimumFractionDigits: 2 })} for number allocation`}
      />

      {/* Processing Modal */}
      <ProcessingModal visible={processing} />

      {/* Success Modal */}
      <SuccessModal
        visible={successVisible}
        status="Number Ready!"
        amount={`₦${price.toLocaleString('en-NG', { minimumFractionDigits: 2 })}`}
        line={`${successNum} is active for 20 minutes. Incoming SMS codes will appear in the Active & Inbox tab.`}
        onDone={() => {
          setSuccessVisible(false);
          setActiveTab('active');
        }}
        onShare={() => showToast?.('Virtual number copied')}
      />
    </SafeAreaView>
  );
}

const styles = StyleSheet.create({
  safeArea: {
    flex: 1,
    backgroundColor: BrandColors.mist,
  },
  segTrack: {
    flexDirection: 'row',
    backgroundColor: BrandColors.cloud,
    padding: 4,
    marginHorizontal: 16,
    marginVertical: 10,
    borderRadius: Radius.pill,
  },
  segBtn: {
    flex: 1,
    paddingVertical: 9,
    alignItems: 'center',
    borderRadius: Radius.pill,
  },
  segBtnActive: {
    backgroundColor: BrandColors.navy,
  },
  segBtnText: {
    fontFamily: FontFamily.medium,
    fontSize: 12,
    color: BrandColors.steel,
  },
  segBtnTextActive: {
    fontFamily: FontFamily.semiBold,
    color: BrandColors.white,
  },
  container: {
    flex: 1,
    justifyContent: 'space-between',
  },
  scrollContent: {
    paddingHorizontal: 16,
    paddingTop: 4,
    paddingBottom: 24,
    gap: 16,
  },
  heroCard: {
    backgroundColor: BrandColors.white,
    padding: 16,
    borderRadius: Radius.md,
    gap: 6,
    borderWidth: 1,
    borderColor: BrandColors.cloud,
  },
  heroBadge: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 6,
    alignSelf: 'flex-start',
    backgroundColor: BrandColors.mint,
    paddingHorizontal: 8,
    paddingVertical: 4,
    borderRadius: Radius.pill,
  },
  heroBadgeText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 11,
    color: BrandColors.evergreen,
  },
  heroTitle: {
    fontFamily: FontFamily.bold,
    fontSize: 17,
    color: BrandColors.navy,
  },
  heroSubtitle: {
    fontFamily: FontFamily.regular,
    fontSize: 13,
    color: BrandColors.steel,
    lineHeight: 18,
  },
  fieldWrap: {
    gap: 8,
  },
  fieldLabel: {
    fontFamily: FontFamily.semiBold,
    fontSize: 13,
    color: BrandColors.navy,
  },
  countryGrid: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    gap: 10,
  },
  countryBtn: {
    width: '48%',
    flexDirection: 'row',
    alignItems: 'center',
    gap: 10,
    backgroundColor: BrandColors.white,
    padding: 12,
    borderRadius: Radius.md,
    borderWidth: 1,
    borderColor: BrandColors.cloud,
  },
  countryBtnActive: {
    backgroundColor: '#1E2D47',
    borderColor: BrandColors.navy,
  },
  flagText: {
    fontSize: 22,
  },
  countryMeta: {
    flex: 1,
  },
  countryTitle: {
    fontFamily: FontFamily.semiBold,
    fontSize: 13,
    color: BrandColors.navy,
  },
  countryTitleActive: {
    color: BrandColors.white,
  },
  countryCode: {
    fontFamily: FontFamily.regular,
    fontSize: 11,
    color: BrandColors.steel,
  },
  countryCodeActive: {
    color: '#C9D1DC',
  },
  serviceGrid: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    gap: 8,
  },
  serviceBtn: {
    paddingHorizontal: 14,
    paddingVertical: 9,
    borderRadius: Radius.pill,
    backgroundColor: BrandColors.white,
    borderWidth: 1,
    borderColor: BrandColors.cloud,
  },
  serviceBtnActive: {
    backgroundColor: BrandColors.navy,
    borderColor: BrandColors.navy,
  },
  serviceBtnText: {
    fontFamily: FontFamily.medium,
    fontSize: 13,
    color: BrandColors.navy,
  },
  serviceBtnTextActive: {
    color: BrandColors.white,
  },
  priceCard: {
    backgroundColor: BrandColors.white,
    borderRadius: Radius.md,
    padding: 14,
    gap: 10,
    borderWidth: 1,
    borderColor: BrandColors.cloud,
  },
  priceRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    paddingBottom: 8,
    borderBottomWidth: 1,
    borderBottomColor: BrandColors.cloud,
  },
  priceKey: {
    fontFamily: FontFamily.regular,
    fontSize: 13,
    color: BrandColors.steel,
  },
  priceVal: {
    fontFamily: FontFamily.semiBold,
    fontSize: 13,
    color: BrandColors.navy,
  },
  guaranteeBox: {
    flexDirection: 'row',
    alignItems: 'flex-start',
    gap: 8,
    backgroundColor: '#ECFDF5',
    padding: 12,
    borderRadius: Radius.md,
    borderWidth: 1,
    borderColor: BrandColors.mint,
  },
  guaranteeText: {
    flex: 1,
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: BrandColors.evergreen,
    lineHeight: 16,
  },
  bottomBar: {
    padding: 16,
    backgroundColor: BrandColors.white,
    borderTopWidth: 1,
    borderTopColor: BrandColors.cloud,
  },
  ctaBtn: {
    height: 50,
    borderRadius: Radius.pill,
    backgroundColor: BrandColors.navy,
    alignItems: 'center',
    justifyContent: 'center',
  },
  ctaBtnText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 15,
    color: BrandColors.white,
  },
  inboxHeader: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
  },
  sectionHeader: {
    fontFamily: FontFamily.bold,
    fontSize: 16,
    color: BrandColors.navy,
  },
  refreshPill: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 4,
    backgroundColor: BrandColors.cloud,
    paddingHorizontal: 10,
    paddingVertical: 5,
    borderRadius: Radius.pill,
  },
  refreshPillText: {
    fontFamily: FontFamily.medium,
    fontSize: 11,
    color: BrandColors.navy,
  },
  activeCard: {
    backgroundColor: BrandColors.navy,
    borderRadius: 16,
    padding: 16,
    gap: 12,
  },
  activeTopRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'flex-start',
  },
  activeService: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: '#C9D1DC',
  },
  activeNumText: {
    fontFamily: FontFamily.bold,
    fontSize: 20,
    color: BrandColors.white,
    letterSpacing: 0.5,
    marginTop: 2,
  },
  timeBadge: {
    backgroundColor: '#1E2D47',
    paddingHorizontal: 8,
    paddingVertical: 4,
    borderRadius: Radius.pill,
    borderWidth: 1,
    borderColor: BrandColors.mint,
  },
  timeBadgeText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 11,
    color: BrandColors.mint,
  },
  smsInboxBox: {
    backgroundColor: '#16243C',
    borderRadius: 12,
    padding: 12,
    gap: 8,
  },
  smsInboxTitle: {
    fontFamily: FontFamily.semiBold,
    fontSize: 12,
    color: '#C9D1DC',
  },
  smsBubble: {
    backgroundColor: '#1E2D47',
    borderRadius: 8,
    padding: 10,
    gap: 6,
  },
  smsBubbleHeader: {
    flexDirection: 'row',
    justifyContent: 'space-between',
  },
  smsSender: {
    fontFamily: FontFamily.bold,
    fontSize: 12,
    color: BrandColors.white,
  },
  smsTime: {
    fontFamily: FontFamily.regular,
    fontSize: 10,
    color: '#C9D1DC',
  },
  smsBody: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: BrandColors.white,
    lineHeight: 16,
  },
  codeCopyRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    backgroundColor: '#0F1A2C',
    paddingHorizontal: 12,
    paddingVertical: 8,
    borderRadius: 8,
    borderWidth: 1,
    borderColor: BrandColors.mint,
  },
  codeText: {
    fontFamily: FontFamily.bold,
    fontSize: 18,
    color: BrandColors.mint,
    letterSpacing: 2,
  },
  copyPill: {
    backgroundColor: BrandColors.mint,
    paddingHorizontal: 8,
    paddingVertical: 4,
    borderRadius: Radius.pill,
  },
  copyPillText: {
    fontFamily: FontFamily.bold,
    fontSize: 11,
    color: BrandColors.navy,
  },
  waitingBox: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 8,
    paddingVertical: 8,
  },
  waitingText: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: '#C9D1DC',
  },
  activeActionsRow: {
    flexDirection: 'row',
    gap: 10,
    marginTop: 4,
  },
  renewBtn: {
    flex: 1,
    backgroundColor: '#1E2D47',
    paddingVertical: 10,
    borderRadius: Radius.pill,
    alignItems: 'center',
  },
  renewBtnText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 12,
    color: BrandColors.white,
  },
  releaseBtn: {
    flex: 1,
    backgroundColor: 'rgba(239, 68, 68, 0.15)',
    paddingVertical: 10,
    borderRadius: Radius.pill,
    alignItems: 'center',
  },
  releaseBtnText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 12,
    color: '#F87171',
  },
  emptyCard: {
    backgroundColor: BrandColors.white,
    borderRadius: Radius.md,
    padding: 24,
    alignItems: 'center',
    gap: 8,
  },
  emptyTitle: {
    fontFamily: FontFamily.semiBold,
    fontSize: 15,
    color: BrandColors.navy,
  },
  emptySub: {
    fontFamily: FontFamily.regular,
    fontSize: 13,
    color: BrandColors.steel,
    textAlign: 'center',
  },
  historyCard: {
    backgroundColor: BrandColors.white,
    borderRadius: Radius.md,
    padding: 14,
    gap: 10,
    borderWidth: 1,
    borderColor: BrandColors.cloud,
  },
  historyTopRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'flex-start',
  },
  historyTitle: {
    fontFamily: FontFamily.bold,
    fontSize: 14,
    color: BrandColors.navy,
  },
  historyNumber: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: BrandColors.steel,
    marginTop: 2,
  },
  statusPill: {
    paddingHorizontal: 8,
    paddingVertical: 4,
    borderRadius: Radius.pill,
  },
  statusText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 11,
  },
  historyCodeRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 6,
    backgroundColor: BrandColors.mist,
    padding: 8,
    borderRadius: 8,
  },
  historyCodeLabel: {
    fontFamily: FontFamily.regular,
    fontSize: 11,
    color: BrandColors.steel,
  },
  historyCodeVal: {
    fontFamily: FontFamily.bold,
    fontSize: 13,
    color: BrandColors.navy,
  },
  historyBottomRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    paddingTop: 6,
    borderTopWidth: 1,
    borderTopColor: BrandColors.cloud,
  },
  historyDate: {
    fontFamily: FontFamily.regular,
    fontSize: 11,
    color: BrandColors.steel,
  },
  historyPrice: {
    fontFamily: FontFamily.bold,
    fontSize: 13,
    color: BrandColors.navy,
  },
});
