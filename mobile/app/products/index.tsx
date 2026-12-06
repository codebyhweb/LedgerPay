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
  Clipboard,
  RefreshControl,
  ActivityIndicator,
} from 'react-native';
import { useRouter } from 'expo-router';
import { BrandColors, FontFamily, Radius } from '@/constants/theme';
import { SymbolView } from 'expo-symbols';
import Header from '@/components/Header';
import { ConfirmSheet, PinSheet, ProcessingModal, SuccessModal } from '@/components/Sheets';
import { useAuth } from '@/context/AuthContext';
import { purchaseExamPin, purchaseGiftCard, getProductOrders } from '@/services/api';

interface ProductOrderItem {
  id: number;
  reference: string;
  title: string;
  category: string;
  amount: number;
  status: string;
  code_or_account: string;
  recipient: string;
  narration: string;
  date: string;
}

export default function DigitalProductsScreen() {
  const router = useRouter();
  const { user, token, showToast, refreshUser } = useAuth();

  const [topTab, setTopTab] = useState<'market' | 'history' | 'coming'>('market');
  const [marketCategory, setMarketCategory] = useState<'exams' | 'giftcards'>('exams');

  // Exam PINs data (Screen 78)
  const examBodies = [
    { name: 'WAEC', desc: 'Result checker token', price: 3900, icon: 'graduationcap.fill' },
    { name: 'NECO', desc: 'Result verification token', price: 1300, icon: 'doc.text.fill' },
    { name: 'NABTEB', desc: 'Result checker e-PIN', price: 1100, icon: 'checkmark.shield.fill' },
    { name: 'JAMB', desc: 'UTME profile e-PIN', price: 7700, icon: 'book.fill' },
  ];
  const [selectedExamIdx, setSelectedExamIdx] = useState(0);
  const [examQty, setExamQty] = useState(1);
  const [examEmail, setExamEmail] = useState(user?.email || '');

  useEffect(() => {
    if (user?.email && !examEmail) {
      setExamEmail(user.email);
    }
  }, [user?.email]);

  // Gift cards data (Screen 78)
  const giftBrands = [
    { name: 'Apple', icon: 'applelogo', desc: 'App Store & iTunes' },
    { name: 'Amazon', icon: 'cart.fill', desc: 'US Online Shopping' },
    { name: 'Google Play', icon: 'play.fill', desc: 'Apps & In-game Purchases' },
    { name: 'Steam', icon: 'gamecontroller.fill', desc: 'PC Games & Wallet' },
  ];
  const giftAmounts = [10, 25, 50, 100];
  const fxRate = 1650;
  const [selectedBrandIdx, setSelectedBrandIdx] = useState(0);
  const [selectedGiftAmtIdx, setSelectedGiftAmtIdx] = useState(1); // default $25

  // Orders & Vouchers (Screen 82)
  const [orders, setOrders] = useState<ProductOrderItem[]>([]);
  const [loadingOrders, setLoadingOrders] = useState(false);

  // Coming Soon Notification Toggle (Screen 81)
  const [notifiedItems, setNotifiedItems] = useState<{ [key: string]: boolean }>({});

  // Sheets (Screens 79 & 80)
  const [confirmVisible, setConfirmVisible] = useState(false);
  const [pinVisible, setPinVisible] = useState(false);
  const [processing, setProcessing] = useState(false);
  const [successVisible, setSuccessVisible] = useState(false);
  const [successConfig, setSuccessConfig] = useState({ title: '', line: '', amount: '', ref: '', voucherCode: '' });

  const currentExam = examBodies[selectedExamIdx];
  const examTotal = currentExam.price * examQty;

  const currentBrand = giftBrands[selectedBrandIdx];
  const currentGiftUsd = giftAmounts[selectedGiftAmtIdx];
  const giftTotalNaira = currentGiftUsd * fxRate;

  const fetchOrders = useCallback(async () => {
    try {
      setLoadingOrders(true);
      const res = await getProductOrders(token);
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
    if (topTab === 'history') {
      fetchOrders();
    }
  }, [topTab, fetchOrders]);

  const handleCopyCode = (code: string) => {
    try {
      Clipboard.setString(code);
      showToast?.('Voucher / PIN copied to clipboard');
    } catch (e) {}
  };

  const handleReviewExam = () => {
    if (!examEmail || !examEmail.includes('@')) {
      showToast?.('Please enter a valid email address');
      return;
    }
    const balance = user?.wallet_balance ?? 0;
    if (examTotal > balance) {
      showToast?.('Insufficient wallet balance');
      return;
    }
    setConfirmVisible(true);
  };

  const handleReviewGift = () => {
    const balance = user?.wallet_balance ?? 0;
    if (giftTotalNaira > balance) {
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
      if (marketCategory === 'exams') {
        const res = await purchaseExamPin(
          {
            exam: currentExam.name,
            quantity: examQty,
            email: examEmail,
            amount: examTotal,
            pin,
          },
          token
        );
        setProcessing(false);

        if (res?.success && res.data) {
          const samplePin = res.data.pins?.[0]
            ? `${res.data.pins[0].serial} · PIN: ${res.data.pins[0].pin}`
            : 'PIN dispatched';
          setSuccessConfig({
            title: 'PIN Ready!',
            line: `${examQty} ${currentExam.name} PIN${examQty > 1 ? 's' : ''} sent to ${examEmail} and saved to your vouchers.`,
            amount: `₦${examTotal.toLocaleString('en-NG', { minimumFractionDigits: 2 })}`,
            ref: res.data.reference,
            voucherCode: samplePin,
          });
          setSuccessVisible(true);
          refreshUser?.();
          fetchOrders();
        } else {
          showToast?.(res?.message || 'Exam PIN purchase failed');
        }
      } else {
        const res = await purchaseGiftCard(
          {
            brand: currentBrand.name,
            value_usd: currentGiftUsd,
            amount_ngn: giftTotalNaira,
            pin,
          },
          token
        );
        setProcessing(false);

        if (res?.success && res.data) {
          setSuccessConfig({
            title: 'Gift Card Ready!',
            line: `Your $${currentGiftUsd} ${currentBrand.name} card code has been generated.`,
            amount: `₦${giftTotalNaira.toLocaleString('en-NG', { minimumFractionDigits: 2 })}`,
            ref: res.data.reference,
            voucherCode: res.data.card_code || 'CODE-DISPATCHED',
          });
          setSuccessVisible(true);
          refreshUser?.();
          fetchOrders();
        } else {
          showToast?.(res?.message || 'Gift card purchase failed');
        }
      }
    } catch (err) {
      setProcessing(false);
      showToast?.('Network error during digital product checkout');
    }
  };

  const toggleNotify = (id: string) => {
    setNotifiedItems((prev) => {
      const next = !prev[id];
      showToast?.(next ? 'We will notify you when this product is live!' : 'Notification preference updated');
      return { ...prev, [id]: next };
    });
  };

  return (
    <SafeAreaView style={styles.safeArea}>
      <StatusBar barStyle="dark-content" />
      <Header title="Digital Products" />

      {/* Top Segment Tabs */}
      <View style={styles.segTrack}>
        <TouchableOpacity
          style={[styles.segBtn, topTab === 'market' && styles.segBtnActive]}
          onPress={() => setTopTab('market')}
        >
          <Text style={[styles.segBtnText, topTab === 'market' && styles.segBtnTextActive]}>
            Explore Products
          </Text>
        </TouchableOpacity>

        <TouchableOpacity
          style={[styles.segBtn, topTab === 'history' && styles.segBtnActive]}
          onPress={() => setTopTab('history')}
        >
          <Text style={[styles.segBtnText, topTab === 'history' && styles.segBtnTextActive]}>
            My Vouchers ({orders.length})
          </Text>
        </TouchableOpacity>

        <TouchableOpacity
          style={[styles.segBtn, topTab === 'coming' && styles.segBtnActive]}
          onPress={() => setTopTab('coming')}
        >
          <Text style={[styles.segBtnText, topTab === 'coming' && styles.segBtnTextActive]}>
            Coming Soon
          </Text>
        </TouchableOpacity>
      </View>

      {/* EXPLORE MARKETPLACE (Screens 77, 78, 79, 80) */}
      {topTab === 'market' && (
        <View style={styles.container}>
          <ScrollView contentContainerStyle={styles.scrollContent} showsVerticalScrollIndicator={false}>
            {/* Category Pills (Screen 77) */}
            <View style={styles.catPillRow}>
              <TouchableOpacity
                style={[styles.catPill, marketCategory === 'exams' && styles.catPillActive]}
                onPress={() => setMarketCategory('exams')}
              >
                <Text style={[styles.catPillText, marketCategory === 'exams' && styles.catPillTextActive]}>
                  Exam PINs & Tokens
                </Text>
              </TouchableOpacity>

              <TouchableOpacity
                style={[styles.catPill, marketCategory === 'giftcards' && styles.catPillActive]}
                onPress={() => setMarketCategory('giftcards')}
              >
                <Text style={[styles.catPillText, marketCategory === 'giftcards' && styles.catPillTextActive]}>
                  International Gift Cards
                </Text>
              </TouchableOpacity>
            </View>

            {marketCategory === 'exams' ? (
              /* EXAM PINS (Screen 78) */
              <View style={styles.sectionWrap}>
                <View style={styles.fieldWrap}>
                  <Text style={styles.fieldLabel}>Select Examination Body</Text>
                  <View style={styles.gridTwo}>
                    {examBodies.map((e, idx) => {
                      const isSelected = selectedExamIdx === idx;
                      return (
                        <TouchableOpacity
                          key={idx}
                          style={[styles.examBtn, isSelected && styles.examBtnActive]}
                          onPress={() => setSelectedExamIdx(idx)}
                          activeOpacity={0.8}
                        >
                          <Text style={[styles.examBtnTitle, isSelected && styles.examBtnTitleActive]}>
                            {e.name}
                          </Text>
                          <Text style={[styles.examBtnSub, isSelected && styles.examBtnSubActive]}>
                            {e.desc}
                          </Text>
                          <Text style={[styles.examBtnPrice, isSelected && styles.examBtnPriceActive]}>
                            ₦{e.price.toLocaleString()}
                          </Text>
                        </TouchableOpacity>
                      );
                    })}
                  </View>
                </View>

                {/* Quantity Stepper */}
                <View style={styles.quantityBox}>
                  <Text style={styles.fieldLabel}>Number of Candidates / PINs</Text>
                  <View style={styles.stepperRow}>
                    <TouchableOpacity
                      style={styles.stepBtnMinus}
                      onPress={() => setExamQty((q) => Math.max(1, q - 1))}
                      activeOpacity={0.7}
                    >
                      <Text style={styles.stepBtnText}>−</Text>
                    </TouchableOpacity>

                    <Text style={styles.stepValue}>{examQty}</Text>

                    <TouchableOpacity
                      style={styles.stepBtnPlus}
                      onPress={() => setExamQty((q) => Math.min(10, q + 1))}
                      activeOpacity={0.7}
                    >
                      <Text style={[styles.stepBtnText, { color: BrandColors.white }]}>+</Text>
                    </TouchableOpacity>
                  </View>
                </View>

                {/* Delivery Email Input */}
                <View style={styles.fieldWrap}>
                  <Text style={styles.fieldLabel}>Send Result PINs To</Text>
                  <TextInput
                    style={styles.textInput}
                    value={examEmail}
                    onChangeText={setExamEmail}
                    keyboardType="email-address"
                    autoCapitalize="none"
                    placeholder="Enter recipient email"
                    placeholderTextColor={BrandColors.steel}
                  />
                  <Text style={styles.helperText}>
                    PINs are also saved immediately to your LedgerPay digital receipts.
                  </Text>
                </View>

                {/* Total Summary */}
                <View style={styles.priceCard}>
                  <View style={styles.priceRow}>
                    <Text style={styles.priceKey}>Single Unit Price</Text>
                    <Text style={styles.priceVal}>₦{currentExam.price.toLocaleString()}</Text>
                  </View>
                  <View style={styles.priceRow}>
                    <Text style={styles.priceKey}>Quantity</Text>
                    <Text style={styles.priceVal}>{examQty} unit{examQty > 1 ? 's' : ''}</Text>
                  </View>
                  <View style={[styles.priceRow, { borderBottomWidth: 0 }]}>
                    <Text style={[styles.priceKey, { fontFamily: FontFamily.semiBold, color: BrandColors.navy }]}>
                      Total Payable
                    </Text>
                    <Text style={[styles.priceVal, { fontFamily: FontFamily.bold, fontSize: 17 }]}>
                      ₦{examTotal.toLocaleString('en-NG', { minimumFractionDigits: 2 })}
                    </Text>
                  </View>
                </View>
              </View>
            ) : (
              /* GIFT CARDS (Screen 78) */
              <View style={styles.sectionWrap}>
                <View style={styles.fieldWrap}>
                  <Text style={styles.fieldLabel}>Choose Brand</Text>
                  <View style={styles.gridTwo}>
                    {giftBrands.map((b, idx) => {
                      const isSelected = selectedBrandIdx === idx;
                      return (
                        <TouchableOpacity
                          key={idx}
                          style={[styles.brandBtn, isSelected && styles.brandBtnActive]}
                          onPress={() => setSelectedBrandIdx(idx)}
                          activeOpacity={0.8}
                        >
                          <Text style={[styles.brandBtnTitle, isSelected && styles.brandBtnTitleActive]}>
                            {b.name}
                          </Text>
                          <Text style={[styles.brandBtnSub, isSelected && styles.brandBtnSubActive]}>
                            {b.desc}
                          </Text>
                        </TouchableOpacity>
                      );
                    })}
                  </View>
                </View>

                {/* Card USD Denominations */}
                <View style={styles.fieldWrap}>
                  <Text style={styles.fieldLabel}>Select Card Value</Text>
                  <View style={styles.gridFour}>
                    {giftAmounts.map((amt, idx) => {
                      const isSelected = selectedGiftAmtIdx === idx;
                      return (
                        <TouchableOpacity
                          key={idx}
                          style={[styles.giftAmtBtn, isSelected && styles.giftAmtBtnActive]}
                          onPress={() => setSelectedGiftAmtIdx(idx)}
                          activeOpacity={0.8}
                        >
                          <Text style={[styles.giftAmtText, isSelected && styles.giftAmtTextActive]}>
                            ${amt}
                          </Text>
                        </TouchableOpacity>
                      );
                    })}
                  </View>
                </View>

                {/* Live Currency Calculation */}
                <View style={styles.priceCard}>
                  <View style={styles.priceRow}>
                    <Text style={styles.priceKey}>Exchange Rate</Text>
                    <Text style={styles.priceVal}>₦{fxRate.toLocaleString()} / $1.00</Text>
                  </View>
                  <View style={styles.priceRow}>
                    <Text style={styles.priceKey}>Card Value</Text>
                    <Text style={styles.priceVal}>${currentGiftUsd}.00 USD</Text>
                  </View>
                  <View style={[styles.priceRow, { borderBottomWidth: 0 }]}>
                    <Text style={[styles.priceKey, { fontFamily: FontFamily.semiBold, color: BrandColors.navy }]}>
                      Total in Naira
                    </Text>
                    <Text style={[styles.priceVal, { fontFamily: FontFamily.bold, fontSize: 17 }]}>
                      ₦{giftTotalNaira.toLocaleString('en-NG', { minimumFractionDigits: 2 })}
                    </Text>
                  </View>
                </View>
              </View>
            )}
          </ScrollView>

          {/* Checkout CTA (Screen 79) */}
          <View style={styles.bottomBar}>
            {marketCategory === 'exams' ? (
              <TouchableOpacity style={styles.ctaBtn} onPress={handleReviewExam} activeOpacity={0.88}>
                <Text style={styles.ctaBtnText}>
                  Review & Pay · ₦{examTotal.toLocaleString()}
                </Text>
              </TouchableOpacity>
            ) : (
              <TouchableOpacity style={styles.ctaBtn} onPress={handleReviewGift} activeOpacity={0.88}>
                <Text style={styles.ctaBtnText}>
                  Buy ${currentGiftUsd} {currentBrand.name} · ₦{giftTotalNaira.toLocaleString()}
                </Text>
              </TouchableOpacity>
            )}
          </View>
        </View>
      )}

      {/* MY VOUCHERS & ORDER HISTORY (Screen 82) */}
      {topTab === 'history' && (
        <ScrollView
          contentContainerStyle={styles.scrollContent}
          showsVerticalScrollIndicator={false}
          refreshControl={
            <RefreshControl refreshing={loadingOrders} onRefresh={fetchOrders} tintColor={BrandColors.evergreen} />
          }
        >
          <Text style={styles.sectionHeader}>Purchased Tokens & Vouchers</Text>

          {orders.length === 0 ? (
            <View style={styles.emptyCard}>
              <Text style={styles.emptyTitle}>No digital products yet</Text>
              <Text style={styles.emptySub}>
                Your purchased Exam tokens and gift card credentials will be saved securely here.
              </Text>
            </View>
          ) : (
            orders.map((ord) => (
              <View key={ord.id} style={styles.voucherCard}>
                <View style={styles.voucherTopRow}>
                  <View>
                    <Text style={styles.voucherTitle}>{ord.title}</Text>
                    <Text style={styles.voucherRef}>{ord.reference}</Text>
                  </View>
                  <View style={styles.statusPill}>
                    <Text style={styles.statusText}>Delivered</Text>
                  </View>
                </View>

                {/* Revealed Code Block */}
                <TouchableOpacity
                  style={styles.codeRevealBox}
                  onPress={() => handleCopyCode(ord.code_or_account)}
                  activeOpacity={0.8}
                >
                  <View style={styles.codeCol}>
                    <Text style={styles.codeLabel}>Voucher Code / Credentials</Text>
                    <Text style={styles.codeText}>{ord.code_or_account}</Text>
                  </View>
                  <View style={styles.copyPill}>
                    <Text style={styles.copyPillText}>Copy</Text>
                  </View>
                </TouchableOpacity>

                <View style={styles.voucherBottomRow}>
                  <Text style={styles.voucherDate}>{ord.date}</Text>
                  <Text style={styles.voucherAmount}>₦{ord.amount.toLocaleString()}</Text>
                </View>
              </View>
            ))
          )}
        </ScrollView>
      )}

      {/* COMING SOON (Screen 81) */}
      {topTab === 'coming' && (
        <ScrollView contentContainerStyle={styles.scrollContent} showsVerticalScrollIndicator={false}>
          <View style={styles.heroCard}>
            <Text style={styles.heroTitle}>Next-generation digital goods</Text>
            <Text style={styles.heroSubtitle}>
              Get notified first when we launch international travel connectivity, event access, and developer licenses.
            </Text>
          </View>

          {[
            {
              id: 'esim',
              title: 'Global Travel eSIMs',
              desc: 'High-speed roaming data across 160+ countries without physical SIM swapping.',
              eta: 'Q1 Launch',
            },
            {
              id: 'events',
              title: 'Concerts & Event Tickets',
              desc: 'Direct VIP and regular passes to premier festivals, movies, and events.',
              eta: 'Coming Soon',
            },
            {
              id: 'software',
              title: 'Software & Cloud Licenses',
              desc: 'Microsoft 365, Canva Pro, Antivirus, and developer subscriptions billed in Naira.',
              eta: 'In Development',
            },
          ].map((item) => {
            const isNotified = !!notifiedItems[item.id];
            return (
              <View key={item.id} style={styles.comingCard}>
                <View style={styles.comingHeader}>
                  <View style={{ flex: 1, gap: 2 }}>
                    <Text style={styles.comingTitle}>{item.title}</Text>
                    <Text style={styles.comingDesc}>{item.desc}</Text>
                  </View>
                  <View style={styles.etaBadge}>
                    <Text style={styles.etaText}>{item.eta}</Text>
                  </View>
                </View>

                <TouchableOpacity
                  style={[styles.notifyBtn, isNotified && styles.notifyBtnActive]}
                  onPress={() => toggleNotify(item.id)}
                >
                  <SymbolView
                    name={{
                      ios: isNotified ? 'bell.fill' : 'bell',
                      android: isNotified ? 'notifications_active' : 'notifications',
                      web: isNotified ? 'notifications_active' : 'notifications',
                    } as any}
                    size={14}
                    tintColor={isNotified ? BrandColors.evergreen : BrandColors.navy}
                  />
                  <Text style={[styles.notifyBtnText, isNotified && styles.notifyBtnTextActive]}>
                    {isNotified ? 'Subscribed to alerts' : 'Notify me when live'}
                  </Text>
                </TouchableOpacity>
              </View>
            );
          })}
        </ScrollView>
      )}

      {/* Confirmation Sheet (Screen 79) */}
      <ConfirmSheet
        visible={confirmVisible}
        onClose={() => setConfirmVisible(false)}
        onConfirm={handleConfirm}
        title={marketCategory === 'exams' ? 'Confirm PIN Purchase' : 'Confirm Gift Card'}
        label={
          marketCategory === 'exams'
            ? `${currentExam.name} ${currentExam.desc}`
            : `${currentBrand.name} $${currentGiftUsd} Gift Card`
        }
        amount={
          marketCategory === 'exams'
            ? `₦${examTotal.toLocaleString('en-NG', { minimumFractionDigits: 2 })}`
            : `₦${giftTotalNaira.toLocaleString('en-NG', { minimumFractionDigits: 2 })}`
        }
        total={
          marketCategory === 'exams'
            ? `₦${examTotal.toLocaleString('en-NG', { minimumFractionDigits: 2 })}`
            : `₦${giftTotalNaira.toLocaleString('en-NG', { minimumFractionDigits: 2 })}`
        }
        rows={
          marketCategory === 'exams'
            ? [
                { k: 'Exam Board', v: currentExam.name },
                { k: 'Quantity', v: `${examQty} token${examQty > 1 ? 's' : ''}` },
                { k: 'Send Email', v: examEmail },
                { k: 'Instant Delivery', v: 'Yes' },
              ]
            : [
                { k: 'Gift Brand', v: currentBrand.name },
                { k: 'Value', v: `$${currentGiftUsd}.00 USD` },
                { k: 'Exchange Rate', v: `₦${fxRate.toLocaleString()}/$` },
                { k: 'Delivery', v: 'In-app voucher' },
              ]
        }
      />

      {/* PIN Sheet */}
      <PinSheet
        visible={pinVisible}
        onClose={() => setPinVisible(false)}
        onPinComplete={handlePinComplete}
        subTitle={`Authorise payment of ${
          marketCategory === 'exams'
            ? `₦${examTotal.toLocaleString('en-NG', { minimumFractionDigits: 2 })}`
            : `₦${giftTotalNaira.toLocaleString('en-NG', { minimumFractionDigits: 2 })}`
        }`}
      />

      {/* Processing Modal */}
      <ProcessingModal visible={processing} />

      {/* Success Modal (Screen 80) */}
      <SuccessModal
        visible={successVisible}
        status={successConfig.title}
        amount={successConfig.amount}
        line={successConfig.line}
        onDone={() => {
          setSuccessVisible(false);
          setTopTab('history');
        }}
        onShare={() => {
          if (successConfig.voucherCode) {
            handleCopyCode(successConfig.voucherCode);
          } else {
            showToast?.('Voucher credentials ready');
          }
        }}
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
  catPillRow: {
    flexDirection: 'row',
    gap: 8,
  },
  catPill: {
    flex: 1,
    paddingVertical: 9,
    borderRadius: Radius.pill,
    backgroundColor: BrandColors.white,
    alignItems: 'center',
    borderWidth: 1,
    borderColor: BrandColors.cloud,
  },
  catPillActive: {
    backgroundColor: BrandColors.navy,
    borderColor: BrandColors.navy,
  },
  catPillText: {
    fontFamily: FontFamily.medium,
    fontSize: 12,
    color: BrandColors.navy,
  },
  catPillTextActive: {
    color: BrandColors.white,
  },
  sectionWrap: {
    gap: 16,
  },
  fieldWrap: {
    gap: 8,
  },
  fieldLabel: {
    fontFamily: FontFamily.semiBold,
    fontSize: 13,
    color: BrandColors.navy,
  },
  gridTwo: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    gap: 10,
  },
  gridFour: {
    flexDirection: 'row',
    gap: 8,
  },
  examBtn: {
    width: '48%',
    backgroundColor: BrandColors.white,
    borderRadius: Radius.md,
    padding: 12,
    borderWidth: 1,
    borderColor: BrandColors.cloud,
    gap: 4,
  },
  examBtnActive: {
    backgroundColor: '#1E2D47',
    borderColor: BrandColors.navy,
  },
  examBtnTitle: {
    fontFamily: FontFamily.bold,
    fontSize: 16,
    color: BrandColors.navy,
  },
  examBtnTitleActive: {
    color: BrandColors.white,
  },
  examBtnSub: {
    fontFamily: FontFamily.regular,
    fontSize: 11,
    color: BrandColors.steel,
  },
  examBtnSubActive: {
    color: '#C9D1DC',
  },
  examBtnPrice: {
    fontFamily: FontFamily.bold,
    fontSize: 13,
    color: BrandColors.evergreen,
    marginTop: 4,
  },
  examBtnPriceActive: {
    color: BrandColors.mint,
  },
  quantityBox: {
    backgroundColor: BrandColors.white,
    padding: 14,
    borderRadius: Radius.md,
    borderWidth: 1,
    borderColor: BrandColors.cloud,
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
  },
  stepperRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 12,
  },
  stepBtnMinus: {
    width: 32,
    height: 32,
    borderRadius: 16,
    backgroundColor: BrandColors.cloud,
    alignItems: 'center',
    justifyContent: 'center',
  },
  stepBtnPlus: {
    width: 32,
    height: 32,
    borderRadius: 16,
    backgroundColor: BrandColors.navy,
    alignItems: 'center',
    justifyContent: 'center',
  },
  stepBtnText: {
    fontFamily: FontFamily.bold,
    fontSize: 18,
    color: BrandColors.navy,
  },
  stepValue: {
    fontFamily: FontFamily.bold,
    fontSize: 16,
    color: BrandColors.navy,
    minWidth: 20,
    textAlign: 'center',
  },
  textInput: {
    height: 48,
    backgroundColor: BrandColors.white,
    borderRadius: Radius.md,
    borderWidth: 1,
    borderColor: BrandColors.cloud,
    paddingHorizontal: 14,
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
  brandBtn: {
    width: '48%',
    backgroundColor: BrandColors.white,
    borderRadius: Radius.md,
    padding: 12,
    borderWidth: 1,
    borderColor: BrandColors.cloud,
    gap: 4,
  },
  brandBtnActive: {
    backgroundColor: '#1E2D47',
    borderColor: BrandColors.navy,
  },
  brandBtnTitle: {
    fontFamily: FontFamily.bold,
    fontSize: 15,
    color: BrandColors.navy,
  },
  brandBtnTitleActive: {
    color: BrandColors.white,
  },
  brandBtnSub: {
    fontFamily: FontFamily.regular,
    fontSize: 11,
    color: BrandColors.steel,
  },
  brandBtnSubActive: {
    color: '#C9D1DC',
  },
  giftAmtBtn: {
    flex: 1,
    paddingVertical: 12,
    backgroundColor: BrandColors.white,
    borderRadius: Radius.md,
    alignItems: 'center',
    borderWidth: 1,
    borderColor: BrandColors.cloud,
  },
  giftAmtBtnActive: {
    backgroundColor: BrandColors.navy,
    borderColor: BrandColors.navy,
  },
  giftAmtText: {
    fontFamily: FontFamily.bold,
    fontSize: 15,
    color: BrandColors.navy,
  },
  giftAmtTextActive: {
    color: BrandColors.white,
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
  voucherCard: {
    backgroundColor: BrandColors.white,
    borderRadius: Radius.md,
    padding: 14,
    gap: 12,
    borderWidth: 1,
    borderColor: BrandColors.cloud,
  },
  voucherTopRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'flex-start',
  },
  voucherTitle: {
    fontFamily: FontFamily.bold,
    fontSize: 15,
    color: BrandColors.navy,
  },
  voucherRef: {
    fontFamily: FontFamily.regular,
    fontSize: 11,
    color: BrandColors.steel,
  },
  statusPill: {
    backgroundColor: BrandColors.mint,
    paddingHorizontal: 8,
    paddingVertical: 4,
    borderRadius: Radius.pill,
  },
  statusText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 11,
    color: BrandColors.evergreen,
  },
  codeRevealBox: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    backgroundColor: BrandColors.mist,
    padding: 12,
    borderRadius: 8,
    borderWidth: 1,
    borderColor: BrandColors.cloud,
  },
  codeCol: {
    flex: 1,
    gap: 2,
  },
  codeLabel: {
    fontFamily: FontFamily.regular,
    fontSize: 11,
    color: BrandColors.steel,
  },
  codeText: {
    fontFamily: FontFamily.bold,
    fontSize: 14,
    color: BrandColors.navy,
  },
  copyPill: {
    backgroundColor: BrandColors.navy,
    paddingHorizontal: 10,
    paddingVertical: 5,
    borderRadius: Radius.pill,
  },
  copyPillText: {
    fontFamily: FontFamily.bold,
    fontSize: 11,
    color: BrandColors.white,
  },
  voucherBottomRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    paddingTop: 6,
    borderTopWidth: 1,
    borderTopColor: BrandColors.cloud,
  },
  voucherDate: {
    fontFamily: FontFamily.regular,
    fontSize: 11,
    color: BrandColors.steel,
  },
  voucherAmount: {
    fontFamily: FontFamily.bold,
    fontSize: 13,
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
  heroCard: {
    backgroundColor: BrandColors.white,
    padding: 16,
    borderRadius: Radius.md,
    gap: 6,
    borderWidth: 1,
    borderColor: BrandColors.cloud,
  },
  heroTitle: {
    fontFamily: FontFamily.bold,
    fontSize: 16,
    color: BrandColors.navy,
  },
  heroSubtitle: {
    fontFamily: FontFamily.regular,
    fontSize: 13,
    color: BrandColors.steel,
    lineHeight: 18,
  },
  comingCard: {
    backgroundColor: BrandColors.white,
    borderRadius: Radius.md,
    padding: 14,
    gap: 12,
    borderWidth: 1,
    borderColor: BrandColors.cloud,
  },
  comingHeader: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'flex-start',
    gap: 10,
  },
  comingTitle: {
    fontFamily: FontFamily.bold,
    fontSize: 15,
    color: BrandColors.navy,
  },
  comingDesc: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: BrandColors.steel,
    lineHeight: 16,
  },
  etaBadge: {
    backgroundColor: '#FEF3C7',
    paddingHorizontal: 8,
    paddingVertical: 4,
    borderRadius: Radius.pill,
  },
  etaText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 11,
    color: '#92400E',
  },
  notifyBtn: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'center',
    gap: 6,
    paddingVertical: 10,
    borderRadius: Radius.pill,
    backgroundColor: BrandColors.mist,
    borderWidth: 1,
    borderColor: BrandColors.cloud,
  },
  notifyBtnActive: {
    backgroundColor: '#ECFDF5',
    borderColor: BrandColors.mint,
  },
  notifyBtnText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 12,
    color: BrandColors.navy,
  },
  notifyBtnTextActive: {
    color: BrandColors.evergreen,
  },
});
