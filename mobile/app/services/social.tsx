import React, { useState, useEffect, useCallback } from 'react';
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
  RefreshControl,
  Modal,
} from 'react-native';
import { useRouter } from 'expo-router';
import { BrandColors, FontFamily, Radius } from '@/constants/theme';
import { SymbolView } from 'expo-symbols';
import Header from '@/components/Header';
import { ConfirmSheet, PinSheet, ProcessingModal, SuccessModal } from '@/components/Sheets';
import { useAuth } from '@/context/AuthContext';
import { orderSocialBoost, getSocialOrders, reportSocialOrder } from '@/services/api';

interface SocialOrder {
  id: number;
  reference: string;
  platform: string;
  service: string;
  quantity: number;
  target_link: string;
  amount: number;
  status: 'processing' | 'completed' | 'cancelled';
  progress_pct: number;
  date: string;
}

export default function SocialBoostScreen() {
  const router = useRouter();
  const { user, token, showToast, refreshUser } = useAuth();

  const [activeTab, setActiveTab] = useState<'create' | 'tracking' | 'support'>('create');

  // Platforms (Screen 48)
  const platforms = [
    { name: 'Instagram', icon: 'camera.fill' },
    { name: 'TikTok', icon: 'play.rectangle.fill' },
    { name: 'X', icon: 'bubble.left.and.bubble.right.fill' },
    { name: 'Facebook', icon: 'person.2.fill' },
    { name: 'YouTube', icon: 'video.fill' },
  ];

  // Service Catalogue (Screen 49 & 50)
  const services = [
    { name: 'Followers', speed: '500-1k / day', refill: '30-day guarantee', rate: 1200 },
    { name: 'Likes', speed: 'Instant to 1 hour', refill: 'Lifetime guarantee', rate: 500 },
    { name: 'Comments', speed: 'Organic drip', refill: 'Custom verified', rate: 1500 },
    { name: 'Views', speed: '10k+ / hour', refill: 'High retention', rate: 200 },
  ];

  const quantities = [100, 500, 1000, 5000, 10000];

  const sampleLinks = [
    'instagram.com/adaeze.style',
    'tiktok.com/@adaeze.style',
    'x.com/adaeze_o',
    'facebook.com/adaeze.okafor',
    'youtube.com/@adaezecooks',
  ];

  const [selectedPlatform, setSelectedPlatform] = useState(0);
  const [selectedService, setSelectedService] = useState(0);
  const [selectedQty, setSelectedQty] = useState(1); // default 500
  const [postLink, setPostLink] = useState('');

  // Orders State (Screens 53 & 54)
  const [orders, setOrders] = useState<SocialOrder[]>([]);
  const [loadingOrders, setLoadingOrders] = useState(false);

  // Support Form State (Screen 55)
  const [supportRef, setSupportRef] = useState('');
  const [supportIssue, setSupportIssue] = useState('Speed up delivery');
  const [supportNotes, setSupportNotes] = useState('');
  const [submittingSupport, setSubmittingSupport] = useState(false);

  // Sheets
  const [confirmVisible, setConfirmVisible] = useState(false);
  const [pinVisible, setPinVisible] = useState(false);
  const [processing, setProcessing] = useState(false);
  const [successVisible, setSuccessVisible] = useState(false);
  const [refCode, setRefCode] = useState('');

  const currentPlatform = platforms[selectedPlatform];
  const currentService = services[selectedService];
  const currentRate = currentService.rate;
  const currentQty = quantities[selectedQty];
  const total = (currentRate * currentQty) / 100;

  const fetchOrders = useCallback(async () => {
    try {
      setLoadingOrders(true);
      const res = await getSocialOrders(token);
      if (res?.success && Array.isArray(res.data)) {
        setOrders(res.data);
      }
    } catch (e) {
      // quiet fallback
    } finally {
      setLoadingOrders(false);
    }
  }, [token]);

  useEffect(() => {
    fetchOrders();
  }, [fetchOrders]);

  useEffect(() => {
    if (activeTab === 'tracking') {
      fetchOrders();
    }
  }, [activeTab, fetchOrders]);

  const handleReview = () => {
    if (!postLink || postLink.trim().length < 5) {
      showToast?.('Please enter your profile or post link');
      return;
    }
    const balance = user?.wallet_balance ?? 0;
    if (total > balance) {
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
      const res = await orderSocialBoost(
        {
          platform: currentPlatform.name,
          service: currentService.name,
          quantity: currentQty,
          link: postLink.trim(),
          amount: total,
          pin,
        },
        token
      );

      setProcessing(false);

      if (res?.success && res.data) {
        setRefCode(res.data.reference);
        setSuccessVisible(true);
        refreshUser?.();
        fetchOrders();
      } else {
        showToast?.(res?.message || 'Social boost order failed');
      }
    } catch (e) {
      setProcessing(false);
      showToast?.('Network error placing social boost order');
    }
  };

  const handleSubmitSupport = async () => {
    if (!supportRef.trim()) {
      showToast?.('Please enter or select an order reference');
      return;
    }
    setSubmittingSupport(true);
    try {
      const res = await reportSocialOrder(
        {
          reference: supportRef.trim(),
          issue_type: supportIssue,
          details: supportNotes.trim(),
        },
        token
      );
      if (res?.success) {
        showToast?.(res.message || 'Support inquiry submitted.');
        setSupportNotes('');
        setActiveTab('tracking');
      } else {
        showToast?.(res?.message || 'Failed to submit inquiry.');
      }
    } finally {
      setSubmittingSupport(false);
    }
  };

  return (
    <SafeAreaView style={styles.safeArea}>
      <StatusBar barStyle="dark-content" />
      <Header title="Social Boost" />

      {/* Top Segment Tabs */}
      <View style={styles.segTrack}>
        <TouchableOpacity
          style={[styles.segBtn, activeTab === 'create' && styles.segBtnActive]}
          onPress={() => setActiveTab('create')}
        >
          <Text style={[styles.segBtnText, activeTab === 'create' && styles.segBtnTextActive]}>
            New Order
          </Text>
        </TouchableOpacity>

        <TouchableOpacity
          style={[styles.segBtn, activeTab === 'tracking' && styles.segBtnActive]}
          onPress={() => setActiveTab('tracking')}
        >
          <Text style={[styles.segBtnText, activeTab === 'tracking' && styles.segBtnTextActive]}>
            Track & History
          </Text>
        </TouchableOpacity>

        <TouchableOpacity
          style={[styles.segBtn, activeTab === 'support' && styles.segBtnActive]}
          onPress={() => setActiveTab('support')}
        >
          <Text style={[styles.segBtnText, activeTab === 'support' && styles.segBtnTextActive]}>
            Support & Refill
          </Text>
        </TouchableOpacity>
      </View>

      {activeTab === 'create' && (
        <View style={styles.container}>
          <ScrollView contentContainerStyle={styles.scrollContent} showsVerticalScrollIndicator={false}>
            {/* Overview Banner (Screen 47) */}
            <View style={styles.heroCard}>
              <View style={styles.heroBadge}>
                <SymbolView
                  name={{ ios: 'bolt.shield.fill', android: 'verified_user', web: 'verified_user' } as any}
                  size={14}
                  tintColor={BrandColors.evergreen}
                />
                <Text style={styles.heroBadgeText}>Automated Organic Delivery</Text>
              </View>
              <Text style={styles.heroTitle}>Grow your reach across channels</Text>
              <Text style={styles.heroSubtitle}>
                Safe, high-retention social engagement with instant dispatch and guaranteed refills.
              </Text>
            </View>

            {/* Platforms Selector (Screen 48) */}
            <View style={styles.fieldWrap}>
              <Text style={styles.fieldLabel}>Select Platform</Text>
              <View style={styles.platformGrid}>
                {platforms.map((p, idx) => {
                  const isSelected = selectedPlatform === idx;
                  return (
                    <TouchableOpacity
                      key={idx}
                      style={[styles.platformPill, isSelected && styles.platformPillActive]}
                      onPress={() => {
                        setSelectedPlatform(idx);
                        setPostLink(sampleLinks[idx] || '');
                      }}
                      activeOpacity={0.8}
                    >
                      <Text style={[styles.platformPillText, isSelected && styles.platformPillTextActive]}>
                        {p.name}
                      </Text>
                    </TouchableOpacity>
                  );
                })}
              </View>
            </View>

            {/* Service Catalogue & Details (Screens 49 & 50) */}
            <View style={styles.fieldWrap}>
              <Text style={styles.fieldLabel}>Service Package</Text>
              <View style={styles.catalogGrid}>
                {services.map((s, idx) => {
                  const isSelected = selectedService === idx;
                  return (
                    <TouchableOpacity
                      key={idx}
                      style={[styles.serviceCard, isSelected && styles.serviceCardActive]}
                      onPress={() => setSelectedService(idx)}
                      activeOpacity={0.8}
                    >
                      <View style={styles.serviceHeader}>
                        <Text style={[styles.serviceName, isSelected && styles.serviceNameActive]}>
                          {s.name}
                        </Text>
                        <Text style={[styles.serviceRate, isSelected && styles.serviceRateActive]}>
                          ₦{s.rate}/100
                        </Text>
                      </View>
                      <Text style={[styles.serviceMeta, isSelected && styles.serviceMetaActive]}>
                        ⚡ {s.speed}
                      </Text>
                      <Text style={[styles.serviceMeta, isSelected && styles.serviceMetaActive]}>
                        🛡️ {s.refill}
                      </Text>
                    </TouchableOpacity>
                  );
                })}
              </View>
            </View>

            {/* Quantity Selector */}
            <View style={styles.fieldWrap}>
              <Text style={styles.fieldLabel}>Target Quantity</Text>
              <View style={styles.quantityRow}>
                {quantities.map((q, idx) => {
                  const isSelected = selectedQty === idx;
                  const label = q >= 1000 ? `${q / 1000}k` : `${q}`;
                  return (
                    <TouchableOpacity
                      key={idx}
                      style={[styles.qtyBtn, isSelected && styles.qtyBtnActive]}
                      onPress={() => setSelectedQty(idx)}
                      activeOpacity={0.8}
                    >
                      <Text style={[styles.qtyBtnText, isSelected && styles.qtyBtnTextActive]}>
                        {label}
                      </Text>
                    </TouchableOpacity>
                  );
                })}
              </View>
            </View>

            {/* Content URL / Profile (Screen 51) */}
            <View style={styles.fieldWrap}>
              <Text style={styles.fieldLabel}>Profile or Post Link</Text>
              <View style={styles.inputWrap}>
                <TextInput
                  style={styles.textInput}
                  value={postLink}
                  onChangeText={setPostLink}
                  placeholder="https://instagram.com/yourhandle"
                  placeholderTextColor={BrandColors.steel}
                  autoCapitalize="none"
                />
              </View>
              <Text style={styles.helperText}>
                Ensure the account or post is public before placing your order.
              </Text>
            </View>

            {/* Price Breakdown (Screen 52) */}
            <View style={styles.priceCard}>
              <View style={styles.priceRow}>
                <Text style={styles.priceKey}>Unit Rate</Text>
                <Text style={styles.priceVal}>₦{currentRate.toLocaleString()} per 100</Text>
              </View>
              <View style={styles.priceRow}>
                <Text style={styles.priceKey}>Delivery Speed</Text>
                <Text style={styles.priceVal}>{currentService.speed}</Text>
              </View>
              <View style={[styles.priceRow, { borderBottomWidth: 0 }]}>
                <Text style={[styles.priceKey, { fontFamily: FontFamily.semiBold, color: BrandColors.navy }]}>
                  Total Investment
                </Text>
                <Text style={[styles.priceVal, { fontFamily: FontFamily.bold, fontSize: 17 }]}>
                  ₦{total.toLocaleString('en-NG', { minimumFractionDigits: 2 })}
                </Text>
              </View>
            </View>
          </ScrollView>

          {/* CTA */}
          <View style={styles.bottomBar}>
            <TouchableOpacity style={styles.ctaBtn} onPress={handleReview} activeOpacity={0.88}>
              <Text style={styles.ctaBtnText}>
                Review Order · ₦{total.toLocaleString()}
              </Text>
            </TouchableOpacity>
          </View>
        </View>
      )}

      {/* TRACKING & HISTORY (Screens 53 & 54) */}
      {activeTab === 'tracking' && (
        <ScrollView
          contentContainerStyle={styles.scrollContent}
          showsVerticalScrollIndicator={false}
          refreshControl={
            <RefreshControl refreshing={loadingOrders} onRefresh={fetchOrders} tintColor={BrandColors.evergreen} />
          }
        >
          <Text style={styles.sectionHeader}>Live Orders & Past Purchases</Text>

          {orders.length === 0 ? (
            <View style={styles.emptyCard}>
              <Text style={styles.emptyTitle}>No social orders yet</Text>
              <Text style={styles.emptySub}>
                Your active delivery progress and past campaigns will appear here.
              </Text>
            </View>
          ) : (
            orders.map((ord) => {
              const isCompleted = ord.status === 'completed';
              return (
                <View key={ord.id} style={styles.orderCard}>
                  <View style={styles.orderTopRow}>
                    <View style={styles.orderMetaCol}>
                      <Text style={styles.orderTitle}>
                        {ord.platform} · {ord.service}
                      </Text>
                      <Text style={styles.orderRef}>{ord.reference}</Text>
                    </View>
                    <View
                      style={[
                        styles.statusPill,
                        {
                          backgroundColor: isCompleted ? BrandColors.mint : '#E6EBF0',
                        },
                      ]}
                    >
                      <Text
                        style={[
                          styles.statusText,
                          {
                            color: isCompleted ? BrandColors.evergreen : BrandColors.navy,
                          },
                        ]}
                      >
                        {isCompleted ? 'Delivered' : 'In Progress'}
                      </Text>
                    </View>
                  </View>

                  <Text style={styles.orderLink} numberOfLines={1}>
                    🔗 {ord.target_link}
                  </Text>

                  {/* Progress Bar (Screen 53) */}
                  <View style={styles.progressContainer}>
                    <View style={styles.progressTrack}>
                      <View
                        style={[
                          styles.progressBar,
                          {
                            width: `${Math.min(100, Math.max(5, ord.progress_pct || 60))}%`,
                            backgroundColor: isCompleted ? BrandColors.evergreen : BrandColors.navy,
                          },
                        ]}
                      />
                    </View>
                    <View style={styles.progressLabels}>
                      <Text style={styles.progressLabelText}>
                        {ord.quantity.toLocaleString()} target
                      </Text>
                      <Text style={styles.progressPctText}>{ord.progress_pct || 60}%</Text>
                    </View>
                  </View>

                  <View style={styles.orderBottomRow}>
                    <Text style={styles.orderDate}>{ord.date}</Text>
                    <TouchableOpacity
                      style={styles.actionBtn}
                      onPress={() => {
                        setSupportRef(ord.reference);
                        setActiveTab('support');
                      }}
                    >
                      <Text style={styles.actionBtnText}>Report / Refill</Text>
                    </TouchableOpacity>
                  </View>
                </View>
              );
            })
          )}
        </ScrollView>
      )}

      {/* SOCIAL BOOST SUPPORT (Screen 55) */}
      {activeTab === 'support' && (
        <ScrollView contentContainerStyle={styles.scrollContent} showsVerticalScrollIndicator={false}>
          <View style={styles.heroCard}>
            <Text style={styles.heroTitle}>Social Boost Resolution Desk</Text>
            <Text style={styles.heroSubtitle}>
              Fast-track stalled deliveries, request complimentary refills within 30 days, or report invalid links.
            </Text>
          </View>

          <View style={styles.fieldWrap}>
            <Text style={styles.fieldLabel}>Order Reference</Text>
            <TextInput
              style={styles.textInput}
              value={supportRef}
              onChangeText={setSupportRef}
              placeholder="Enter order reference (e.g. PT-...)"
              placeholderTextColor={BrandColors.steel}
              autoCapitalize="characters"
            />
          </View>

          <View style={styles.fieldWrap}>
            <Text style={styles.fieldLabel}>Issue Type</Text>
            {['Speed up delivery', 'Request refill (drop noticed)', 'Changed target link', 'Refund inquiry'].map((issue) => {
              const isSelected = supportIssue === issue;
              return (
                <TouchableOpacity
                  key={issue}
                  style={[styles.issueOption, isSelected && styles.issueOptionActive]}
                  onPress={() => setSupportIssue(issue)}
                >
                  <Text style={[styles.issueText, isSelected && styles.issueTextActive]}>{issue}</Text>
                  {isSelected && (
                    <SymbolView
                      name={{ ios: 'checkmark.circle.fill', android: 'check_circle', web: 'check_circle' } as any}
                      size={18}
                      tintColor={BrandColors.navy}
                    />
                  )}
                </TouchableOpacity>
              );
            })}
          </View>

          <View style={styles.fieldWrap}>
            <Text style={styles.fieldLabel}>Additional Details (Optional)</Text>
            <TextInput
              style={[styles.textInput, { height: 80, textAlignVertical: 'top', paddingTop: 10 }]}
              value={supportNotes}
              onChangeText={setSupportNotes}
              placeholder="Provide extra context, updated URL, or screenshots reference..."
              placeholderTextColor={BrandColors.steel}
              multiline
            />
          </View>

          <TouchableOpacity
            style={styles.ctaBtn}
            onPress={handleSubmitSupport}
            disabled={submittingSupport}
            activeOpacity={0.88}
          >
            {submittingSupport ? (
              <ActivityIndicator color={BrandColors.white} />
            ) : (
              <Text style={styles.ctaBtnText}>Submit Support Request</Text>
            )}
          </TouchableOpacity>
        </ScrollView>
      )}

      {/* Confirmation Sheet */}
      <ConfirmSheet
        visible={confirmVisible}
        onClose={() => setConfirmVisible(false)}
        onConfirm={handleConfirm}
        title="Confirm Social Order"
        label={`${currentPlatform.name} ${currentService.name}`}
        amount={`₦${total.toLocaleString('en-NG', { minimumFractionDigits: 2 })}`}
        total={`₦${total.toLocaleString('en-NG', { minimumFractionDigits: 2 })}`}
        rows={[
          { k: 'Platform', v: currentPlatform.name },
          { k: 'Package', v: currentService.name },
          { k: 'Quantity', v: `${currentQty.toLocaleString()} units` },
          { k: 'Link', v: postLink },
          { k: 'Speed', v: currentService.speed },
        ]}
      />

      {/* PIN Sheet */}
      <PinSheet
        visible={pinVisible}
        onClose={() => setPinVisible(false)}
        onPinComplete={handlePinComplete}
        subTitle={`Authorise ₦${total.toLocaleString('en-NG', { minimumFractionDigits: 2 })} for social growth`}
      />

      {/* Processing Modal */}
      <ProcessingModal visible={processing} />

      {/* Success Modal */}
      <SuccessModal
        visible={successVisible}
        status="Order Dispatched!"
        amount={`₦${total.toLocaleString('en-NG', { minimumFractionDigits: 2 })}`}
        line={`Your ${currentPlatform.name} order (${refCode}) is in progress. Track real-time delivery in the tracking tab.`}
        onDone={() => {
          setSuccessVisible(false);
          setActiveTab('tracking');
        }}
        onShare={() => showToast?.('Order details copied to clipboard')}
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
  platformGrid: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    gap: 8,
  },
  platformPill: {
    paddingHorizontal: 14,
    paddingVertical: 9,
    borderRadius: Radius.pill,
    backgroundColor: BrandColors.white,
    borderWidth: 1,
    borderColor: BrandColors.cloud,
  },
  platformPillActive: {
    backgroundColor: BrandColors.navy,
    borderColor: BrandColors.navy,
  },
  platformPillText: {
    fontFamily: FontFamily.medium,
    fontSize: 13,
    color: BrandColors.navy,
  },
  platformPillTextActive: {
    color: BrandColors.white,
  },
  catalogGrid: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    gap: 10,
  },
  serviceCard: {
    width: '48%',
    backgroundColor: BrandColors.white,
    borderRadius: Radius.md,
    padding: 12,
    borderWidth: 1,
    borderColor: BrandColors.cloud,
    gap: 4,
  },
  serviceCardActive: {
    borderColor: BrandColors.navy,
    backgroundColor: '#1E2D47',
  },
  serviceHeader: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
  },
  serviceName: {
    fontFamily: FontFamily.semiBold,
    fontSize: 14,
    color: BrandColors.navy,
  },
  serviceNameActive: {
    color: BrandColors.white,
  },
  serviceRate: {
    fontFamily: FontFamily.bold,
    fontSize: 12,
    color: BrandColors.evergreen,
  },
  serviceRateActive: {
    color: BrandColors.mint,
  },
  serviceMeta: {
    fontFamily: FontFamily.regular,
    fontSize: 11,
    color: BrandColors.steel,
  },
  serviceMetaActive: {
    color: '#C9D1DC',
  },
  quantityRow: {
    flexDirection: 'row',
    gap: 8,
  },
  qtyBtn: {
    flex: 1,
    paddingVertical: 10,
    backgroundColor: BrandColors.white,
    borderRadius: Radius.md,
    alignItems: 'center',
    borderWidth: 1,
    borderColor: BrandColors.cloud,
  },
  qtyBtnActive: {
    backgroundColor: BrandColors.navy,
    borderColor: BrandColors.navy,
  },
  qtyBtnText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 13,
    color: BrandColors.navy,
  },
  qtyBtnTextActive: {
    color: BrandColors.white,
  },
  inputWrap: {
    backgroundColor: BrandColors.white,
    borderRadius: Radius.md,
    borderWidth: 1,
    borderColor: BrandColors.cloud,
    paddingHorizontal: 12,
    paddingVertical: 4,
  },
  textInput: {
    height: 44,
    fontFamily: FontFamily.regular,
    fontSize: 14,
    color: BrandColors.navy,
  },
  helperText: {
    fontFamily: FontFamily.regular,
    fontSize: 11,
    color: BrandColors.steel,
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
  sectionHeader: {
    fontFamily: FontFamily.bold,
    fontSize: 16,
    color: BrandColors.navy,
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
  orderCard: {
    backgroundColor: BrandColors.white,
    borderRadius: Radius.md,
    padding: 14,
    gap: 10,
    borderWidth: 1,
    borderColor: BrandColors.cloud,
  },
  orderTopRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'flex-start',
  },
  orderMetaCol: {
    gap: 2,
  },
  orderTitle: {
    fontFamily: FontFamily.bold,
    fontSize: 15,
    color: BrandColors.navy,
  },
  orderRef: {
    fontFamily: FontFamily.regular,
    fontSize: 11,
    color: BrandColors.steel,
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
  orderLink: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: BrandColors.steel,
  },
  progressContainer: {
    gap: 4,
  },
  progressTrack: {
    height: 6,
    borderRadius: 3,
    backgroundColor: BrandColors.cloud,
    overflow: 'hidden',
  },
  progressBar: {
    height: 6,
    borderRadius: 3,
  },
  progressLabels: {
    flexDirection: 'row',
    justifyContent: 'space-between',
  },
  progressLabelText: {
    fontFamily: FontFamily.regular,
    fontSize: 11,
    color: BrandColors.steel,
  },
  progressPctText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 11,
    color: BrandColors.navy,
  },
  orderBottomRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    paddingTop: 6,
    borderTopWidth: 1,
    borderTopColor: BrandColors.cloud,
  },
  orderDate: {
    fontFamily: FontFamily.regular,
    fontSize: 11,
    color: BrandColors.steel,
  },
  actionBtn: {
    paddingHorizontal: 10,
    paddingVertical: 4,
    borderRadius: Radius.pill,
    backgroundColor: BrandColors.cloud,
  },
  actionBtnText: {
    fontFamily: FontFamily.medium,
    fontSize: 11,
    color: BrandColors.navy,
  },
  issueOption: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    backgroundColor: BrandColors.white,
    padding: 14,
    borderRadius: Radius.md,
    borderWidth: 1,
    borderColor: BrandColors.cloud,
  },
  issueOptionActive: {
    borderColor: BrandColors.navy,
    backgroundColor: '#F0F4FA',
  },
  issueText: {
    fontFamily: FontFamily.medium,
    fontSize: 13,
    color: BrandColors.navy,
  },
  issueTextActive: {
    fontFamily: FontFamily.semiBold,
  },
});
