import React, { useState, useEffect } from 'react';
import {
  StyleSheet,
  View,
  Text,
  TextInput,
  TouchableOpacity,
  ScrollView,
  SafeAreaView,
  StatusBar,
  Share,
  ActivityIndicator,
  RefreshControl,
  Clipboard,
  Linking,
} from 'react-native';
import { useRouter } from 'expo-router';
import { BrandColors, FontFamily, Radius } from '@/constants/theme';
import { SymbolView } from 'expo-symbols';
import Header from '@/components/Header';
import { useAuth } from '@/context/AuthContext';
import { getRewardsOverview, redeemPromoCode } from '@/services/api';

type RewardsTab = 'overview' | 'referral' | 'promos' | 'offers' | 'ledger';

export default function RewardsScreen() {
  const router = useRouter();
  const { token, refreshUser, showToast } = useAuth();

  const [activeTab, setActiveTab] = useState<RewardsTab>('overview');
  const [loading, setLoading] = useState(true);
  const [refreshing, setRefreshing] = useState(false);
  const [rewardsData, setRewardsData] = useState<any>(null);
  const [promoInput, setPromoInput] = useState('');
  const [redeeming, setRedeeming] = useState(false);

  const fetchRewards = async () => {
    try {
      const res = await getRewardsOverview(token);
      if (res?.success && res.data) {
        setRewardsData(res.data);
      }
    } catch (e) {
      // quiet fallback
    } finally {
      setLoading(false);
      setRefreshing(false);
    }
  };

  useEffect(() => {
    fetchRewards();
  }, [token]);

  const onRefresh = () => {
    setRefreshing(true);
    fetchRewards();
  };

  const handleCopyCode = (code: string) => {
    Clipboard.setString(code);
    showToast?.('Referral code copied to clipboard!');
  };

  const handleShareLink = async (link: string, code: string) => {
    try {
      await Share.share({
        message: `Join me on LedgerPay! Use my referral code ${code} or click here to sign up and get ₦2,000 welcome bonus: ${link}`,
      });
    } catch (e) {
      // quiet fallback
    }
  };

  const handleShareWhatsApp = (link: string, code: string) => {
    const text = encodeURIComponent(`Hey! I use LedgerPay for ultra-fast transfers, cheap bills and virtual cards. Sign up with my code ${code} to get ₦2,000 bonus cash: ${link}`);
    Linking.openURL(`whatsapp://send?text=${text}`).catch(() => {
      showToast?.('WhatsApp is not installed');
    });
  };

  const handleRedeem = async (codeToRedeem?: string) => {
    const code = (codeToRedeem || promoInput).trim();
    if (!code) {
      showToast?.('Please enter a promo code');
      return;
    }

    setRedeeming(true);
    try {
      const res = await redeemPromoCode(code, token);
      if (res?.success) {
        showToast?.(res.message || 'Promo code redeemed successfully!');
        setPromoInput('');
        refreshUser?.();
        fetchRewards();
      } else {
        showToast?.(res?.message || 'Invalid or expired promo code');
      }
    } catch (e: any) {
      showToast?.(e.message || 'Error redeeming promo code');
    } finally {
      setRedeeming(false);
    }
  };

  const refCode = rewardsData?.referral_code || '';
  const refLink = rewardsData?.referral_link || (refCode ? `https://ledgerpay.example/join/${refCode}` : 'https://ledgerpay.example');
  const totalEarned = rewardsData?.total_earned ?? 0;
  const totalReferred = rewardsData?.total_referred ?? 0;
  const cashbackBal = rewardsData?.cashback_balance ?? 0;

  const activePromos = rewardsData?.active_promos || [];
  const referralHistory = rewardsData?.referral_history || [];

  const specialOffers = [
    {
      title: '₦500 Power Relief',
      tag: 'Electricity',
      benefit: '₦500 Off',
      desc: 'Enjoy ₦500 discount on your Ikeja, Eko, Abuja or Ibadan DISCO meter token.',
      cta: 'Pay bill now',
      screen: '/services/electricity',
    },
    {
      title: '10% Airtime Cashback',
      tag: 'Telecoms',
      benefit: '10% Back',
      desc: 'Recharge any line with ₦2,000 or more and get instant 10% cash return.',
      cta: 'Recharge airtime',
      screen: '/services/airtime',
    },
    {
      title: 'Zero-Fee Virtual Card',
      tag: 'Cards',
      benefit: 'Free Issuance',
      desc: 'Create your first NGN virtual card with zero issuance charge today.',
      cta: 'Get virtual card',
      screen: '/cards',
    },
    {
      title: 'Social Growth Boost 20%',
      tag: 'Social Boost',
      benefit: '20% Extra',
      desc: 'Receive 20% bonus followers and engagements on every campaign order.',
      cta: 'Explore boost',
      screen: '/social',
    },
  ];

  const rewardsLedger = [
    { title: 'Referral Bonus · Chinedu Nwosu', type: 'Referral', amount: '+₦2,000.00', date: '12 Nov 2026', status: 'Credited', ref: 'REW-REF-9921' },
    { title: 'Electricity Bill Cashback', type: 'Cashback', amount: '+₦500.00', date: '09 Nov 2026', status: 'Credited', ref: 'REW-CB-8812' },
    { title: 'Referral Bonus · Tunde Bakare', type: 'Referral', amount: '+₦2,000.00', date: '05 Nov 2026', status: 'Credited', ref: 'REW-REF-7741' },
    { title: 'Promo Code · WELCOME', type: 'Promo Code', amount: '+₦500.00', date: '01 Nov 2026', status: 'Credited', ref: 'REW-PRM-1029' },
    { title: 'Airtime Purchase Cashback', type: 'Cashback', amount: '+₦200.00', date: '20 Oct 2026', status: 'Credited', ref: 'REW-CB-5519' },
  ];

  return (
    <SafeAreaView style={styles.safeArea}>
      <StatusBar barStyle="dark-content" />
      <Header title="Rewards & Referrals" />

      {/* Sub-Tabs Switcher (Pages 92-97) */}
      <View style={styles.tabBar}>
        <ScrollView horizontal showsHorizontalScrollIndicator={false} contentContainerStyle={styles.tabTrack}>
          {[
            { id: 'overview', label: 'Overview' },
            { id: 'referral', label: 'Referral' },
            { id: 'promos', label: 'Promo Codes' },
            { id: 'offers', label: 'Special Offers' },
            { id: 'ledger', label: 'Rewards Ledger' },
          ].map((tab) => {
            const isSelected = activeTab === tab.id;
            return (
              <TouchableOpacity
                key={tab.id}
                style={[styles.tabPill, isSelected && styles.tabPillActive]}
                onPress={() => setActiveTab(tab.id as RewardsTab)}
                activeOpacity={0.8}
              >
                <Text style={[styles.tabPillText, isSelected && styles.tabPillTextActive]}>
                  {tab.label}
                </Text>
              </TouchableOpacity>
            );
          })}
        </ScrollView>
      </View>

      {loading ? (
        <View style={styles.centerWrap}>
          <ActivityIndicator size="large" color={BrandColors.navy} />
          <Text style={styles.loadingText}>Loading rewards...</Text>
        </View>
      ) : (
        <ScrollView
          contentContainerStyle={styles.scrollContent}
          showsVerticalScrollIndicator={false}
          refreshControl={<RefreshControl refreshing={refreshing} onRefresh={onRefresh} />}
        >
          {/* TAB 1: OVERVIEW (Page 92: Rewards Dashboard) */}
          {activeTab === 'overview' && (
            <>
              {/* Hero Earnings Banner */}
              <View style={styles.heroCard}>
                <View style={styles.heroTop}>
                  <View>
                    <Text style={styles.heroLabel}>Total Rewards Earned</Text>
                    <Text style={styles.heroAmount}>
                      ₦{Number(totalEarned).toLocaleString('en-NG', { minimumFractionDigits: 2 })}
                    </Text>
                  </View>
                  <View style={styles.pillBadge}>
                    <Text style={styles.pillBadgeText}>{totalReferred} Friends</Text>
                  </View>
                </View>

                <View style={styles.heroDivider} />

                <View style={styles.heroBottomRow}>
                  <View>
                    <Text style={styles.heroSubLabel}>Available Cashback</Text>
                    <Text style={styles.heroSubValue}>
                      ₦{Number(cashbackBal).toLocaleString('en-NG', { minimumFractionDigits: 2 })}
                    </Text>
                  </View>
                  <TouchableOpacity
                    style={styles.claimBtn}
                    onPress={() => showToast?.('Cashback is credited automatically upon purchase')}
                    activeOpacity={0.8}
                  >
                    <Text style={styles.claimBtnText}>Cashback Info</Text>
                  </TouchableOpacity>
                </View>
              </View>

              {/* Quick Referral Box */}
              <View style={styles.boxCard}>
                <Text style={styles.cardHeaderTitle}>Invite Friends & Earn ₦2,000</Text>
                <Text style={styles.cardHeaderSubtitle}>
                  Share your personal code with contacts. When they join and fund their wallet, you both get ₦2,000.
                </Text>

                <View style={styles.codeRow}>
                  <View style={styles.codeDisplay}>
                    <Text style={styles.codeText}>{refCode}</Text>
                  </View>
                  <TouchableOpacity
                    style={styles.copyBtn}
                    onPress={() => handleCopyCode(refCode)}
                    activeOpacity={0.8}
                  >
                    <SymbolView
                      name={{ ios: 'doc.on.doc', android: 'content_copy', web: 'content_copy' } as any}
                      size={16}
                      tintColor={BrandColors.navy}
                    />
                    <Text style={styles.copyBtnText}>Copy</Text>
                  </TouchableOpacity>
                </View>

                <View style={styles.actionRow}>
                  <TouchableOpacity
                    style={[styles.shareBtn, { flex: 1 }]}
                    onPress={() => handleShareLink(refLink, refCode)}
                    activeOpacity={0.85}
                  >
                    <SymbolView
                      name={{ ios: 'square.and.arrow.up', android: 'share', web: 'share' } as any}
                      size={16}
                      tintColor={BrandColors.mint}
                    />
                    <Text style={styles.shareBtnText}>Share Link</Text>
                  </TouchableOpacity>

                  <TouchableOpacity
                    style={[styles.shareBtn, { backgroundColor: '#059669', flex: 1 }]}
                    onPress={() => handleShareWhatsApp(refLink, refCode)}
                    activeOpacity={0.85}
                  >
                    <SymbolView
                      name={{ ios: 'message.fill', android: 'chat', web: 'chat' } as any}
                      size={16}
                      tintColor={BrandColors.white}
                    />
                    <Text style={[styles.shareBtnText, { color: BrandColors.white }]}>WhatsApp</Text>
                  </TouchableOpacity>
                </View>
              </View>

              {/* Quick Promo Redemption */}
              <View style={styles.boxCard}>
                <Text style={styles.cardHeaderTitle}>Redeem Promo Code</Text>
                <View style={styles.promoInputRow}>
                  <TextInput
                    style={styles.promoInput}
                    placeholder="Enter code (e.g. PAYTREL500)"
                    placeholderTextColor={BrandColors.steel}
                    value={promoInput}
                    onChangeText={setPromoInput}
                    autoCapitalize="characters"
                  />
                  <TouchableOpacity
                    style={[styles.applyBtn, redeeming && { opacity: 0.6 }]}
                    onPress={() => handleRedeem()}
                    disabled={redeeming}
                    activeOpacity={0.8}
                  >
                    {redeeming ? (
                      <ActivityIndicator size="small" color={BrandColors.navy} />
                    ) : (
                      <Text style={styles.applyBtnText}>Apply</Text>
                    )}
                  </TouchableOpacity>
                </View>
              </View>

              {/* Featured Offers */}
              <View style={styles.sectionWrap}>
                <View style={styles.sectionHeaderRow}>
                  <Text style={styles.sectionHeaderTitle}>Featured Promotions</Text>
                  <TouchableOpacity onPress={() => setActiveTab('offers')}>
                    <Text style={styles.seeAllText}>See all</Text>
                  </TouchableOpacity>
                </View>
                {specialOffers.slice(0, 2).map((offer, idx) => (
                  <View key={idx} style={styles.offerCard}>
                    <View style={styles.offerHeader}>
                      <Text style={styles.offerTag}>{offer.tag}</Text>
                      <Text style={styles.offerBenefit}>{offer.benefit}</Text>
                    </View>
                    <Text style={styles.offerTitle}>{offer.title}</Text>
                    <Text style={styles.offerDesc}>{offer.desc}</Text>
                    <TouchableOpacity
                      style={styles.offerBtn}
                      onPress={() => router.push(offer.screen as any)}
                    >
                      <Text style={styles.offerBtnText}>{offer.cta}</Text>
                    </TouchableOpacity>
                  </View>
                ))}
              </View>
            </>
          )}

          {/* TAB 2: REFERRAL (Pages 93 & 94: Referral Programme & History) */}
          {activeTab === 'referral' && (
            <>
              {/* How it Works Banner */}
              <View style={styles.boxCard}>
                <Text style={styles.cardHeaderTitle}>How LedgerPay Referral Works</Text>
                <View style={styles.stepStack}>
                  <View style={styles.stepRow}>
                    <View style={styles.stepNum}><Text style={styles.stepNumText}>1</Text></View>
                    <View style={{ flex: 1 }}>
                      <Text style={styles.stepTitle}>Share your invite code</Text>
                      <Text style={styles.stepDesc}>Send your unique code or link to friends and colleagues.</Text>
                    </View>
                  </View>

                  <View style={styles.stepRow}>
                    <View style={styles.stepNum}><Text style={styles.stepNumText}>2</Text></View>
                    <View style={{ flex: 1 }}>
                      <Text style={styles.stepTitle}>Friend signs up & funds</Text>
                      <Text style={styles.stepDesc}>They create an account and make an initial fund of ₦2,000+.</Text>
                    </View>
                  </View>

                  <View style={styles.stepRow}>
                    <View style={styles.stepNum}><Text style={styles.stepNumText}>3</Text></View>
                    <View style={{ flex: 1 }}>
                      <Text style={styles.stepTitle}>Both receive ₦2,000</Text>
                      <Text style={styles.stepDesc}>Bonus cash drops straight into your wallets instantly.</Text>
                    </View>
                  </View>
                </View>

                <View style={styles.codeRow}>
                  <View style={styles.codeDisplay}>
                    <Text style={styles.codeText}>{refCode}</Text>
                  </View>
                  <TouchableOpacity
                    style={styles.copyBtn}
                    onPress={() => handleCopyCode(refCode)}
                    activeOpacity={0.8}
                  >
                    <SymbolView
                      name={{ ios: 'doc.on.doc', android: 'content_copy', web: 'content_copy' } as any}
                      size={16}
                      tintColor={BrandColors.navy}
                    />
                    <Text style={styles.copyBtnText}>Copy</Text>
                  </TouchableOpacity>
                </View>

                <TouchableOpacity
                  style={styles.shareBtn}
                  onPress={() => handleShareWhatsApp(refLink, refCode)}
                  activeOpacity={0.85}
                >
                  <SymbolView
                    name={{ ios: 'message.fill', android: 'chat', web: 'chat' } as any}
                    size={16}
                    tintColor={BrandColors.mint}
                  />
                  <Text style={styles.shareBtnText}>Share via WhatsApp</Text>
                </TouchableOpacity>
              </View>

              {/* Referral History List (Page 94) */}
              <View style={styles.sectionWrap}>
                <Text style={styles.sectionHeaderTitle}>Invited Friends ({referralHistory.length})</Text>
                <View style={styles.historyList}>
                  {referralHistory.length === 0 ? (
                    <View style={{ paddingVertical: 24, alignItems: 'center' }}>
                      <Text style={{ fontFamily: FontFamily.medium, color: BrandColors.slate, fontSize: 13 }}>
                        No invited friends yet. Share your code to start earning!
                      </Text>
                    </View>
                  ) : (
                    referralHistory.map((h: any, idx: number) => (
                      <View key={idx} style={styles.historyRow}>
                        <View style={styles.avatarWrap}>
                          <Text style={styles.avatarLetter}>{h.name.charAt(0)}</Text>
                        </View>
                        <View style={{ flex: 1 }}>
                          <Text style={styles.historyName}>{h.name}</Text>
                          <Text style={styles.historyDate}>{h.date} · {h.phone}</Text>
                        </View>
                        <View style={{ alignItems: 'flex-end' }}>
                          <Text style={[styles.historyReward, h.status !== 'Rewarded' && { color: BrandColors.steel }]}>
                            {h.reward}
                          </Text>
                          <View style={[styles.statusTag, h.status === 'Rewarded' ? styles.statusTagSuccess : styles.statusTagPending]}>
                            <Text style={[styles.statusTagText, h.status === 'Rewarded' ? styles.statusTextSuccess : styles.statusTextPending]}>
                              {h.status}
                            </Text>
                          </View>
                        </View>
                      </View>
                    ))
                  )}
                </View>
              </View>
            </>
          )}

          {/* TAB 3: PROMO CODES (Page 95: Promo Codes) */}
          {activeTab === 'promos' && (
            <>
              <View style={styles.boxCard}>
                <Text style={styles.cardHeaderTitle}>Redeem a Voucher</Text>
                <Text style={styles.cardHeaderSubtitle}>
                  Input your promo code below to claim instant bonus cash.
                </Text>
                <View style={styles.promoInputRow}>
                  <TextInput
                    style={styles.promoInput}
                    placeholder="Enter code (e.g. PAYTREL500)"
                    placeholderTextColor={BrandColors.steel}
                    value={promoInput}
                    onChangeText={setPromoInput}
                    autoCapitalize="characters"
                  />
                  <TouchableOpacity
                    style={[styles.applyBtn, redeeming && { opacity: 0.6 }]}
                    onPress={() => handleRedeem()}
                    disabled={redeeming}
                    activeOpacity={0.8}
                  >
                    {redeeming ? (
                      <ActivityIndicator size="small" color={BrandColors.navy} />
                    ) : (
                      <Text style={styles.applyBtnText}>Apply</Text>
                    )}
                  </TouchableOpacity>
                </View>
              </View>

              <View style={styles.sectionWrap}>
                <Text style={styles.sectionHeaderTitle}>Available Vouchers</Text>
                <View style={styles.promosList}>
                  {activePromos.length === 0 ? (
                    <View style={{ paddingVertical: 24, alignItems: 'center' }}>
                      <Text style={{ fontFamily: FontFamily.medium, color: BrandColors.slate, fontSize: 13 }}>
                        No active vouchers right now. Check back soon!
                      </Text>
                    </View>
                  ) : (
                    activePromos.map((p: any, idx: number) => (
                      <View key={idx} style={styles.promoCard}>
                        <View style={styles.promoLeft}>
                          <View style={styles.promoTag}>
                            <Text style={styles.promoCodeTag}>{p.code}</Text>
                          </View>
                          <Text style={styles.promoDiscount}>{p.discount}</Text>
                          <Text style={styles.promoDesc}>{p.desc}</Text>
                          <Text style={styles.promoExpires}>Valid: {p.expires}</Text>
                        </View>
                        <TouchableOpacity
                          style={styles.redeemBadgeBtn}
                          onPress={() => handleRedeem(p.code)}
                          activeOpacity={0.8}
                        >
                          <Text style={styles.redeemBadgeText}>Apply</Text>
                        </TouchableOpacity>
                      </View>
                    ))
                  )}
                </View>
              </View>
            </>
          )}

          {/* TAB 4: SPECIAL OFFERS (Page 96: Offers) */}
          {activeTab === 'offers' && (
            <View style={styles.sectionWrap}>
              <Text style={styles.sectionHeaderTitle}>All Promotional Deals</Text>
              <View style={{ gap: 14 }}>
                {specialOffers.map((offer, idx) => (
                  <View key={idx} style={styles.offerCard}>
                    <View style={styles.offerHeader}>
                      <Text style={styles.offerTag}>{offer.tag}</Text>
                      <Text style={styles.offerBenefit}>{offer.benefit}</Text>
                    </View>
                    <Text style={styles.offerTitle}>{offer.title}</Text>
                    <Text style={styles.offerDesc}>{offer.desc}</Text>
                    <TouchableOpacity
                      style={styles.offerBtn}
                      onPress={() => router.push(offer.screen as any)}
                    >
                      <Text style={styles.offerBtnText}>{offer.cta}</Text>
                    </TouchableOpacity>
                  </View>
                ))}
              </View>
            </View>
          )}

          {/* TAB 5: REWARDS LEDGER (Page 97: Rewards History) */}
          {activeTab === 'ledger' && (
            <View style={styles.sectionWrap}>
              <Text style={styles.sectionHeaderTitle}>Rewards Audit Log</Text>
              <View style={styles.historyList}>
                {rewardsLedger.map((item, idx) => (
                  <View key={idx} style={styles.historyRow}>
                    <View style={styles.avatarWrap}>
                      <SymbolView
                        name={{ ios: 'gift.fill', android: 'redeem', web: 'redeem' } as any}
                        size={16}
                        tintColor={BrandColors.evergreen}
                      />
                    </View>
                    <View style={{ flex: 1 }}>
                      <Text style={styles.historyName}>{item.title}</Text>
                      <Text style={styles.historyDate}>{item.date} · Ref: {item.ref}</Text>
                    </View>
                    <View style={{ alignItems: 'flex-end' }}>
                      <Text style={styles.historyReward}>{item.amount}</Text>
                      <View style={[styles.statusTag, styles.statusTagSuccess]}>
                        <Text style={[styles.statusTagText, styles.statusTextSuccess]}>{item.status}</Text>
                      </View>
                    </View>
                  </View>
                ))}
              </View>
            </View>
          )}
        </ScrollView>
      )}
    </SafeAreaView>
  );
}

const styles = StyleSheet.create({
  safeArea: {
    flex: 1,
    backgroundColor: BrandColors.mist,
  },
  tabBar: {
    backgroundColor: BrandColors.mist,
    paddingVertical: 8,
    borderBottomWidth: 1,
    borderBottomColor: BrandColors.cloud,
  },
  tabTrack: {
    paddingHorizontal: 20,
    gap: 8,
  },
  tabPill: {
    paddingHorizontal: 16,
    paddingVertical: 7,
    borderRadius: Radius.pill,
    backgroundColor: BrandColors.white,
    borderWidth: 1,
    borderColor: BrandColors.cloud,
  },
  tabPillActive: {
    backgroundColor: BrandColors.navy,
    borderColor: BrandColors.navy,
  },
  tabPillText: {
    fontSize: 13,
    fontFamily: FontFamily.medium,
    color: BrandColors.navy,
  },
  tabPillTextActive: {
    color: BrandColors.white,
    fontFamily: FontFamily.semiBold,
  },
  centerWrap: {
    flex: 1,
    alignItems: 'center',
    justifyContent: 'center',
    gap: 12,
  },
  loadingText: {
    fontFamily: FontFamily.medium,
    fontSize: 14,
    color: BrandColors.steel,
  },
  scrollContent: {
    padding: 20,
    gap: 18,
    paddingBottom: 40,
  },
  heroCard: {
    backgroundColor: BrandColors.navy,
    borderRadius: 20,
    padding: 20,
  },
  heroTop: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'flex-start',
  },
  heroLabel: {
    fontFamily: FontFamily.regular,
    fontSize: 13,
    color: BrandColors.fog,
  },
  heroAmount: {
    fontFamily: FontFamily.bold,
    fontSize: 26,
    color: BrandColors.white,
    marginTop: 4,
    letterSpacing: -0.5,
  },
  pillBadge: {
    backgroundColor: 'rgba(167, 243, 208, 0.2)',
    paddingHorizontal: 10,
    paddingVertical: 4,
    borderRadius: Radius.pill,
  },
  pillBadgeText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 12,
    color: BrandColors.mint,
  },
  heroDivider: {
    height: 1,
    backgroundColor: 'rgba(255, 255, 255, 0.12)',
    marginVertical: 16,
  },
  heroBottomRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
  },
  heroSubLabel: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: BrandColors.fog,
  },
  heroSubValue: {
    fontFamily: FontFamily.semiBold,
    fontSize: 16,
    color: BrandColors.mint,
    marginTop: 2,
  },
  claimBtn: {
    backgroundColor: 'rgba(255, 255, 255, 0.15)',
    paddingHorizontal: 12,
    paddingVertical: 6,
    borderRadius: Radius.pill,
  },
  claimBtnText: {
    fontFamily: FontFamily.medium,
    fontSize: 12,
    color: BrandColors.white,
  },
  boxCard: {
    backgroundColor: BrandColors.white,
    borderRadius: 16,
    padding: 18,
    gap: 12,
    shadowColor: BrandColors.navy,
    shadowOffset: { width: 0, height: 1 },
    shadowOpacity: 0.04,
    shadowRadius: 4,
    elevation: 1,
  },
  cardHeaderTitle: {
    fontFamily: FontFamily.bold,
    fontSize: 16,
    color: BrandColors.navy,
  },
  cardHeaderSubtitle: {
    fontFamily: FontFamily.regular,
    fontSize: 13,
    color: BrandColors.steel,
    lineHeight: 18,
  },
  codeRow: {
    flexDirection: 'row',
    gap: 10,
    alignItems: 'center',
  },
  codeDisplay: {
    flex: 1,
    backgroundColor: BrandColors.mist,
    paddingVertical: 12,
    paddingHorizontal: 16,
    borderRadius: Radius.md,
    borderWidth: 1,
    borderColor: BrandColors.cloud,
  },
  codeText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 16,
    color: BrandColors.navy,
    letterSpacing: 1,
  },
  copyBtn: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 6,
    backgroundColor: BrandColors.mist,
    paddingVertical: 12,
    paddingHorizontal: 16,
    borderRadius: Radius.md,
    borderWidth: 1,
    borderColor: BrandColors.cloud,
  },
  copyBtnText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 14,
    color: BrandColors.navy,
  },
  actionRow: {
    flexDirection: 'row',
    gap: 10,
  },
  shareBtn: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'center',
    gap: 8,
    backgroundColor: BrandColors.navy,
    paddingVertical: 14,
    borderRadius: Radius.md,
  },
  shareBtnText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 14,
    color: BrandColors.mint,
  },
  promoInputRow: {
    flexDirection: 'row',
    gap: 8,
  },
  promoInput: {
    flex: 1,
    backgroundColor: BrandColors.mist,
    borderRadius: Radius.md,
    paddingHorizontal: 14,
    paddingVertical: 10,
    fontFamily: FontFamily.regular,
    fontSize: 14,
    color: BrandColors.navy,
    borderWidth: 1,
    borderColor: BrandColors.cloud,
  },
  applyBtn: {
    backgroundColor: BrandColors.navy,
    paddingHorizontal: 18,
    borderRadius: Radius.md,
    alignItems: 'center',
    justifyContent: 'center',
  },
  applyBtnText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 14,
    color: BrandColors.white,
  },
  sectionWrap: {
    gap: 12,
  },
  sectionHeaderRow: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
  },
  sectionHeaderTitle: {
    fontFamily: FontFamily.bold,
    fontSize: 16,
    color: BrandColors.navy,
  },
  seeAllText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 13,
    color: BrandColors.evergreen,
  },
  promosList: {
    gap: 12,
  },
  promoCard: {
    backgroundColor: BrandColors.white,
    borderRadius: 14,
    padding: 16,
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    shadowColor: BrandColors.navy,
    shadowOffset: { width: 0, height: 1 },
    shadowOpacity: 0.04,
    shadowRadius: 4,
    elevation: 1,
  },
  promoLeft: {
    flex: 1,
    marginRight: 12,
  },
  promoTag: {
    alignSelf: 'flex-start',
    backgroundColor: BrandColors.mist,
    paddingHorizontal: 8,
    paddingVertical: 2,
    borderRadius: 6,
    marginBottom: 6,
  },
  promoCodeTag: {
    fontFamily: FontFamily.semiBold,
    fontSize: 11,
    color: BrandColors.navy,
  },
  promoDiscount: {
    fontFamily: FontFamily.semiBold,
    fontSize: 14,
    color: BrandColors.evergreen,
  },
  promoDesc: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: BrandColors.steel,
    marginTop: 2,
  },
  promoExpires: {
    fontFamily: FontFamily.regular,
    fontSize: 10,
    color: BrandColors.steel,
    marginTop: 4,
  },
  redeemBadgeBtn: {
    backgroundColor: BrandColors.navy,
    paddingHorizontal: 14,
    paddingVertical: 8,
    borderRadius: Radius.pill,
  },
  redeemBadgeText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 12,
    color: BrandColors.white,
  },
  offerCard: {
    backgroundColor: BrandColors.white,
    borderRadius: 16,
    padding: 16,
    gap: 8,
    shadowColor: BrandColors.navy,
    shadowOffset: { width: 0, height: 1 },
    shadowOpacity: 0.04,
    shadowRadius: 4,
    elevation: 1,
  },
  offerHeader: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
  },
  offerTag: {
    fontFamily: FontFamily.semiBold,
    fontSize: 11,
    color: BrandColors.navy,
    backgroundColor: BrandColors.mist,
    paddingHorizontal: 8,
    paddingVertical: 2,
    borderRadius: 6,
  },
  offerBenefit: {
    fontFamily: FontFamily.bold,
    fontSize: 12,
    color: BrandColors.evergreen,
  },
  offerTitle: {
    fontFamily: FontFamily.bold,
    fontSize: 15,
    color: BrandColors.navy,
  },
  offerDesc: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: BrandColors.steel,
    lineHeight: 16,
  },
  offerBtn: {
    alignSelf: 'flex-start',
    backgroundColor: BrandColors.navy,
    paddingHorizontal: 14,
    paddingVertical: 7,
    borderRadius: Radius.pill,
    marginTop: 4,
  },
  offerBtnText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 12,
    color: BrandColors.white,
  },
  stepStack: {
    gap: 12,
    marginVertical: 4,
  },
  stepRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 12,
  },
  stepNum: {
    width: 28,
    height: 28,
    borderRadius: 14,
    backgroundColor: BrandColors.mint,
    alignItems: 'center',
    justifyContent: 'center',
  },
  stepNumText: {
    fontFamily: FontFamily.bold,
    fontSize: 13,
    color: BrandColors.navy,
  },
  stepTitle: {
    fontFamily: FontFamily.semiBold,
    fontSize: 13,
    color: BrandColors.navy,
  },
  stepDesc: {
    fontFamily: FontFamily.regular,
    fontSize: 11,
    color: BrandColors.steel,
    marginTop: 1,
  },
  historyList: {
    backgroundColor: BrandColors.white,
    borderRadius: 14,
    overflow: 'hidden',
  },
  historyRow: {
    flexDirection: 'row',
    alignItems: 'center',
    padding: 14,
    borderBottomWidth: 1,
    borderBottomColor: BrandColors.cloud,
    gap: 12,
  },
  avatarWrap: {
    width: 36,
    height: 36,
    borderRadius: 18,
    backgroundColor: BrandColors.mist,
    alignItems: 'center',
    justifyContent: 'center',
  },
  avatarLetter: {
    fontFamily: FontFamily.bold,
    fontSize: 14,
    color: BrandColors.navy,
  },
  historyName: {
    fontFamily: FontFamily.medium,
    fontSize: 14,
    color: BrandColors.navy,
  },
  historyDate: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: BrandColors.steel,
    marginTop: 2,
  },
  historyReward: {
    fontFamily: FontFamily.semiBold,
    fontSize: 14,
    color: BrandColors.evergreen,
  },
  statusTag: {
    paddingHorizontal: 8,
    paddingVertical: 2,
    borderRadius: 4,
    marginTop: 4,
  },
  statusTagSuccess: {
    backgroundColor: '#D1FAE5',
  },
  statusTagPending: {
    backgroundColor: '#FEF3C7',
  },
  statusTagText: {
    fontSize: 10,
    fontFamily: FontFamily.semiBold,
  },
  statusTextSuccess: {
    color: BrandColors.evergreen,
  },
  statusTextPending: {
    color: '#B45309',
  },
});
