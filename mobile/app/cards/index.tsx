import React, { useState, useEffect, useCallback } from 'react';
import {
  StyleSheet,
  ScrollView,
  View,
  Text,
  TouchableOpacity,
  SafeAreaView,
  StatusBar,
  Modal,
  Clipboard,
  RefreshControl,
  ActivityIndicator,
  TextInput,
} from 'react-native';
import { useRouter } from 'expo-router';
import { BrandColors, FontFamily, Radius } from '@/constants/theme';
import { SymbolView } from 'expo-symbols';
import Header from '@/components/Header';
import BrandBands from '@/components/BrandBands';
import { ConfirmSheet, PinSheet, ProcessingModal, SuccessModal } from '@/components/Sheets';
import { useAuth } from '@/context/AuthContext';
import {
  getVirtualCards,
  createVirtualCard,
  fundVirtualCard,
  toggleFreezeVirtualCard,
  deleteVirtualCard,
  updateCardLimits,
} from '@/services/api';

export default function CardsScreen() {
  const router = useRouter();
  const { user, token, showToast, refreshUser } = useAuth();

  const [loading, setLoading] = useState(false);
  const [cardsList, setCardsList] = useState<any[]>([]);
  const [cardReveal, setCardReveal] = useState(false);

  // Active card from DB
  const activeCard = cardsList[0] || null;
  const hasCard = !!activeCard;
  const cardFrozen = activeCard?.is_frozen || activeCard?.status === 'frozen';
  const cardCurrency = (activeCard?.currency || 'USD') as 'USD' | 'NGN';
  const cardNetwork = (activeCard?.brand || 'VISA') as 'VISA' | 'Mastercard';
  const cardBalance = activeCard?.balance || 0;
  const cardNumber = activeCard?.card_number || '5399831244172093';
  const maskedPan = activeCard?.masked_pan || '••••  ••••  ••••  2093';
  const cvv = activeCard?.cvv || '718';
  const expiry = activeCard?.expiry_month && activeCard?.expiry_year
    ? `${activeCard.expiry_month}/${activeCard.expiry_year}`
    : '11/29';
  const cardholderName = activeCard?.cardholder_name || user?.name || 'ADAEZE OKAFOR';
  const transactions = activeCard?.transactions || [];

  // Create card modal state
  const [createModalVisible, setCreateModalVisible] = useState(false);
  const [newCurrency, setNewCurrency] = useState<'NGN' | 'USD'>('USD');
  const [newNetwork, setNewNetwork] = useState<'Visa' | 'Mastercard'>('Visa');

  // Security countdown & Limits modal state
  const [countdown, setCountdown] = useState(0);
  const [limitsModalVisible, setLimitsModalVisible] = useState(false);
  const [dailyLimit, setDailyLimit] = useState(String(activeCard?.daily_limit || 1000));
  const [monthlyLimit, setMonthlyLimit] = useState(String(activeCard?.monthly_limit || 5000));
  const [savingLimits, setSavingLimits] = useState(false);

  useEffect(() => {
    let timer: any;
    if (cardReveal && countdown > 0) {
      timer = setInterval(() => {
        setCountdown((c) => {
          if (c <= 1) {
            setCardReveal(false);
            return 0;
          }
          return c - 1;
        });
      }, 1000);
    }
    return () => clearInterval(timer);
  }, [cardReveal, countdown]);

  const toggleRevealCard = () => {
    if (!cardReveal) {
      setCardReveal(true);
      setCountdown(60);
      showToast?.('Card details revealed for 60 seconds');
    } else {
      setCardReveal(false);
      setCountdown(0);
    }
  };

  const handleSaveLimits = async () => {
    if (!activeCard) return;
    setSavingLimits(true);
    try {
      const res = await updateCardLimits(
        activeCard.id,
        {
          daily_limit: parseFloat(dailyLimit) || 1000,
          monthly_limit: parseFloat(monthlyLimit) || 5000,
        },
        token
      );
      if (res?.success) {
        showToast?.('Card spending limits updated');
        setLimitsModalVisible(false);
        fetchCards();
      } else {
        showToast?.(res?.message || 'Could not update limits');
      }
    } catch (e: any) {
      showToast?.(e.message || 'Error updating card limits');
    } finally {
      setSavingLimits(false);
    }
  };

  // Sheets
  const [confirmVisible, setConfirmVisible] = useState(false);
  const [pendingAction, setPendingAction] = useState<{
    type: 'create' | 'fund' | 'delete';
    amount?: number;
  } | null>(null);
  const [confirmConfig, setConfirmConfig] = useState<any>({
    title: '',
    label: '',
    amount: '',
    total: '',
    rows: [],
  });
  const [pinVisible, setPinVisible] = useState(false);
  const [processing, setProcessing] = useState(false);
  const [successVisible, setSuccessVisible] = useState(false);
  const [successMsg, setSuccessMsg] = useState({ title: '', line: '', amount: '' });

  const fetchCards = useCallback(async () => {
    try {
      setLoading(true);
      const res = await getVirtualCards(token);
      if (res?.success && Array.isArray(res.data)) {
        setCardsList(res.data);
      }
    } catch (e) {
      console.warn('Error fetching cards:', e);
    } finally {
      setLoading(false);
    }
  }, [token]);

  useEffect(() => {
    fetchCards();
  }, [fetchCards]);

  const isUsd = cardCurrency === 'USD';
  const formattedBalance = isUsd
    ? `$${cardBalance.toFixed(2)}`
    : `₦${Number(cardBalance).toLocaleString('en-NG', { minimumFractionDigits: 2 })}`;

  const handleCopyNumber = () => {
    try {
      Clipboard.setString(cardNumber);
      showToast?.('Card number copied');
    } catch (e) {}
  };

  const handleToggleFreeze = async () => {
    if (!activeCard) return;
    try {
      const res = await toggleFreezeVirtualCard(activeCard.id, token);
      if (res?.success) {
        showToast?.(res.message || (res.data?.is_frozen ? 'Card frozen' : 'Card unfrozen'));
        fetchCards();
      }
    } catch (e) {
      showToast?.('Error updating card state');
    }
  };

  const handleDeleteCard = () => {
    if (!activeCard) return;
    setPendingAction({ type: 'delete' });
    setConfirmConfig({
      title: 'Delete virtual card',
      label: 'Card termination & refund',
      amount: '₦0.00',
      total: '₦0.00',
      rows: [
        { k: 'Card', v: `${cardCurrency} ${cardNetwork} •••• ${maskedPan.slice(-4)}` },
        { k: 'Refund to wallet', v: formattedBalance },
        { k: 'Fee', v: '₦0.00' },
      ],
    });
    setConfirmVisible(true);
  };

  const handleFundCard = () => {
    if (!activeCard) return;
    if (cardFrozen) {
      showToast?.('Unfreeze the card to fund it');
      return;
    }

    setPendingAction({ type: 'fund', amount: 20000 });
    setConfirmConfig({
      title: 'Fund virtual card',
      label: 'Move from wallet to card',
      amount: '₦20,000.00',
      total: '₦20,000.00',
      rows: [
        { k: 'Card', v: `${cardCurrency} ${cardNetwork} •••• ${maskedPan.slice(-4)}` },
        { k: 'Card receives', v: isUsd ? '$12.12' : '₦20,000.00' },
        { k: 'Fee', v: '₦0.00' },
      ],
    });
    setConfirmVisible(true);
  };

  const handleCreateCardSubmit = () => {
    setCreateModalVisible(false);
    const fee = newCurrency === 'USD' ? 3000 : 1000;
    setPendingAction({ type: 'create' });
    setConfirmConfig({
      title: 'Create virtual card',
      label: `${newCurrency} ${newNetwork} card`,
      amount: `₦${fee.toLocaleString()}.00`,
      total: `₦${fee.toLocaleString()}.00`,
      rows: [
        { k: 'Currency', v: newCurrency },
        { k: 'Network', v: newNetwork },
        { k: 'Name', v: cardholderName },
      ],
    });
    setConfirmVisible(true);
  };

  const handleConfirmDone = () => {
    setConfirmVisible(false);
    setPinVisible(true);
  };

  const handlePinComplete = async (pin: string) => {
    setPinVisible(false);
    setProcessing(true);

    try {
      if (pendingAction?.type === 'create') {
        const res = await createVirtualCard(
          {
            currency: newCurrency,
            network: newNetwork,
            cardholder_name: cardholderName,
            pin,
          },
          token
        );
        setProcessing(false);
        if (res?.success) {
          await fetchCards();
          refreshUser?.();
          setSuccessMsg({
            title: 'Card created',
            line: `Your ${newCurrency} virtual card is ready. Fund it to start paying online.`,
            amount: newCurrency === 'USD' ? '₦3,000.00' : '₦1,000.00',
          });
          setSuccessVisible(true);
        } else {
          showToast?.(res?.message || 'Card creation failed');
        }
      } else if (pendingAction?.type === 'fund' && activeCard) {
        const res = await fundVirtualCard(activeCard.id, pendingAction.amount || 20000, pin, token);
        setProcessing(false);
        if (res?.success) {
          await fetchCards();
          refreshUser?.();
          setSuccessMsg({
            title: 'Card funded',
            line: `${isUsd ? '$12.12' : '₦20,000.00'} added to your virtual card.`,
            amount: isUsd ? '$12.12' : '₦20,000.00',
          });
          setSuccessVisible(true);
        } else {
          showToast?.(res?.message || 'Card funding failed');
        }
      } else if (pendingAction?.type === 'delete' && activeCard) {
        const res = await deleteVirtualCard(activeCard.id, token);
        setProcessing(false);
        if (res?.success) {
          await fetchCards();
          refreshUser?.();
          showToast?.('Card deleted and refunded to wallet');
        } else {
          showToast?.(res?.message || 'Failed to delete card');
        }
      }
    } catch (err) {
      setProcessing(false);
      showToast?.('Network error processing card action');
    }
  };

  return (
    <SafeAreaView style={styles.safeArea}>
      <StatusBar barStyle="dark-content" />
      <Header title="Virtual card" />

      <ScrollView
        contentContainerStyle={styles.scrollContent}
        showsVerticalScrollIndicator={false}
        refreshControl={<RefreshControl refreshing={loading} onRefresh={fetchCards} tintColor={BrandColors.evergreen} />}
      >
        {!hasCard ? (
          /* Empty State: Create a Virtual Card (Brand DC Line 336-342) */
          <View style={styles.emptyContainer}>
            <View style={styles.emptyCardPlaceholder}>
              <BrandBands align="left" variant="light" bandHeight={12} />
            </View>

            <Text style={styles.emptyTitle}>Create a virtual card</Text>
            <Text style={styles.emptyDesc}>
              Pay for subscriptions and online shopping without sharing your bank card. Freeze or delete it any time.
            </Text>

            <View style={styles.perksCard}>
              <View style={styles.perkRow}>
                <View style={styles.perkIconWrap}>
                  <SymbolView
                    name={{ ios: 'shield.lefthalf.filled', android: 'verified_user', web: 'verified_user' } as any}
                    size={18}
                    tintColor={BrandColors.evergreen}
                  />
                </View>
                <Text style={styles.perkText}>Keeps your bank card private</Text>
              </View>

              <View style={styles.perkRow}>
                <View style={styles.perkIconWrap}>
                  <SymbolView
                    name={{ ios: 'snowflake', android: 'ac_unit', web: 'ac_unit' } as any}
                    size={18}
                    tintColor={BrandColors.evergreen}
                  />
                </View>
                <Text style={styles.perkText}>Freeze or unfreeze instantly</Text>
              </View>

              <View style={[styles.perkRow, { borderBottomWidth: 0 }]}>
                <View style={styles.perkIconWrap}>
                  <SymbolView
                    name={{ ios: 'arrow.clockwise', android: 'sync', web: 'sync' } as any}
                    size={18}
                    tintColor={BrandColors.evergreen}
                  />
                </View>
                <Text style={styles.perkText}>Works for global subscriptions</Text>
              </View>
            </View>

            <TouchableOpacity
              style={styles.createMainBtn}
              onPress={() => setCreateModalVisible(true)}
              activeOpacity={0.88}
            >
              <Text style={styles.createMainBtnText}>Create virtual card</Text>
            </TouchableOpacity>
          </View>
        ) : (
          /* Active Card View (Brand DC Line 343-356) */
          <View style={styles.activeContainer}>
            {/* 3D Physical-styled Card Skin */}
            <View
              style={[
                styles.virtualCardSkin,
                { backgroundColor: isUsd ? '#0E7A5A' : BrandColors.navy },
              ]}
            >
              {/* Brand Stripes in Background */}
              <View style={styles.cardBandsWrap}>
                <View style={{ height: 9, width: 90, backgroundColor: 'rgba(255,255,255,.14)', borderTopLeftRadius: 5, borderBottomLeftRadius: 5 }} />
                <View style={{ height: 9, width: 130, backgroundColor: 'rgba(255,255,255,.14)', marginVertical: 5, borderTopLeftRadius: 5, borderBottomLeftRadius: 5 }} />
                <View style={{ height: 9, width: 60, backgroundColor: BrandColors.mint, borderTopLeftRadius: 5, borderBottomLeftRadius: 5 }} />
              </View>

              {/* Card Header */}
              <View style={styles.cardHeader}>
                <Text style={styles.cardBrandLogo}>ledgerpay</Text>
                <View style={styles.cardTagPill}>
                  <Text style={styles.cardTagText}>{cardCurrency} · Virtual</Text>
                </View>
              </View>

              {/* Masked / Revealed PAN */}
              <Text style={styles.cardPan}>
                {cardReveal ? cardNumber.replace(/(\d{4})/g, '$1  ').trim() : maskedPan}
              </Text>

              {/* Cardholder & Expiry Row */}
              <View style={styles.cardFooter}>
                <View style={styles.metaCol}>
                  <Text style={styles.metaLabel}>CARD HOLDER</Text>
                  <Text style={styles.metaVal}>{cardholderName}</Text>
                </View>

                <View style={styles.metaCol}>
                  <Text style={styles.metaLabel}>EXPIRES</Text>
                  <Text style={styles.metaVal}>{cardReveal ? expiry : '••/••'}</Text>
                </View>

                <View style={styles.metaCol}>
                  <Text style={styles.metaLabel}>CVV</Text>
                  <Text style={styles.metaVal}>{cardReveal ? cvv : '•••'}</Text>
                </View>

                <Text style={styles.networkLogo}>{cardNetwork.toUpperCase()}</Text>
              </View>

              {/* Frozen Overlay */}
              {cardFrozen && (
                <View style={styles.frozenOverlay}>
                  <SymbolView
                    name={{ ios: 'snowflake', android: 'ac_unit', web: 'ac_unit' } as any}
                    size={28}
                    tintColor={BrandColors.white}
                  />
                  <Text style={styles.frozenOverlayText}>Card frozen</Text>
                </View>
              )}
            </View>

            {/* Card Balance Row (Brand DC Line 351) */}
            <View style={styles.balanceBox}>
              <View style={styles.balanceInfo}>
                <Text style={styles.balanceBoxLabel}>Card balance</Text>
                <Text style={styles.balanceBoxValue}>{formattedBalance}</Text>
              </View>

              <TouchableOpacity style={styles.fundCardBtn} onPress={handleFundCard} activeOpacity={0.88}>
                <SymbolView
                  name={{ ios: 'plus', android: 'add', web: 'add' } as any}
                  size={15}
                  tintColor={BrandColors.white}
                />
                <Text style={styles.fundCardBtnText}>Fund</Text>
              </TouchableOpacity>
            </View>

            {/* Action Buttons (Brand DC Line 352) */}
            <View style={styles.actionGrid}>
              <TouchableOpacity
                style={styles.actionBtn}
                onPress={toggleRevealCard}
                activeOpacity={0.75}
              >
                <View style={styles.actionCircle}>
                  <SymbolView
                    name={{ ios: cardReveal ? 'eye.slash.fill' : 'eye.fill', android: 'visibility', web: 'visibility' } as any}
                    size={20}
                    tintColor={BrandColors.navy}
                  />
                </View>
                <Text style={styles.actionLabel}>
                  {cardReveal ? `${countdown}s` : 'Details'}
                </Text>
              </TouchableOpacity>

              <TouchableOpacity style={styles.actionBtn} onPress={handleToggleFreeze} activeOpacity={0.75}>
                <View style={styles.actionCircle}>
                  <SymbolView
                    name={{ ios: 'snowflake', android: 'ac_unit', web: 'ac_unit' } as any}
                    size={20}
                    tintColor={cardFrozen ? BrandColors.evergreen : BrandColors.navy}
                  />
                </View>
                <Text style={styles.actionLabel}>{cardFrozen ? 'Unfreeze' : 'Freeze'}</Text>
              </TouchableOpacity>

              <TouchableOpacity style={styles.actionBtn} onPress={handleCopyNumber} activeOpacity={0.75}>
                <View style={styles.actionCircle}>
                  <SymbolView
                    name={{ ios: 'doc.on.doc', android: 'content_copy', web: 'content_copy' } as any}
                    size={20}
                    tintColor={BrandColors.navy}
                  />
                </View>
                <Text style={styles.actionLabel}>Copy no.</Text>
              </TouchableOpacity>

              <TouchableOpacity style={styles.actionBtn} onPress={handleDeleteCard} activeOpacity={0.75}>
                <View style={[styles.actionCircle, { backgroundColor: BrandColors.errorBg }]}>
                  <SymbolView
                    name={{ ios: 'trash.fill', android: 'delete', web: 'delete' } as any}
                    size={20}
                    tintColor={BrandColors.error}
                  />
                </View>
                <Text style={[styles.actionLabel, { color: BrandColors.error }]}>Delete</Text>
              </TouchableOpacity>
            </View>

            {/* Card Security & Limits Settings Card */}
            <View style={styles.settingsCard}>
              <View style={styles.settingsRow}>
                <View style={{ flex: 1 }}>
                  <Text style={styles.settingsLabel}>Billing Address (Global Checkout)</Text>
                  <Text style={styles.settingsValue}>14 Admiralty Way, Lekki, Lagos 105102, NG</Text>
                </View>
                <TouchableOpacity
                  style={styles.copyPillBtn}
                  onPress={() => {
                    Clipboard.setString('14 Admiralty Way, Lekki, Lagos 105102, Nigeria');
                    showToast?.('Billing address copied');
                  }}
                  activeOpacity={0.8}
                >
                  <Text style={styles.copyPillText}>Copy</Text>
                </TouchableOpacity>
              </View>

              <View style={styles.settingsDivider} />

              <View style={styles.settingsRow}>
                <View style={{ flex: 1 }}>
                  <Text style={styles.settingsLabel}>Spending Limits</Text>
                  <Text style={styles.settingsValue}>
                    Daily: {isUsd ? '$' : '₦'}{activeCard?.daily_limit || 1000} · Monthly: {isUsd ? '$' : '₦'}{activeCard?.monthly_limit || 5000}
                  </Text>
                </View>
                <TouchableOpacity
                  style={styles.copyPillBtn}
                  onPress={() => setLimitsModalVisible(true)}
                  activeOpacity={0.8}
                >
                  <Text style={styles.copyPillText}>Adjust</Text>
                </TouchableOpacity>
              </View>
            </View>

            {/* Card Transactions (Brand DC Line 353-354) */}
            <Text style={styles.sectionTitle}>Card transactions</Text>
            <View style={styles.cardTxBox}>
              {transactions.length > 0 ? (
                transactions.map((tx: any, idx: number) => (
                  <View
                    key={tx.id || idx}
                    style={[
                      styles.txRow,
                      idx === transactions.length - 1 && { borderBottomWidth: 0 },
                    ]}
                  >
                    <View style={styles.txAvatar}>
                      <Text style={styles.txAvatarText}>{(tx.merchant || 'T')[0].toUpperCase()}</Text>
                    </View>
                    <View style={styles.txInfo}>
                      <Text style={styles.txName}>{tx.merchant || 'Subscription'}</Text>
                      <Text style={styles.txSub}>{tx.date || 'Recent'}</Text>
                    </View>
                    <Text style={styles.txAmount}>−{tx.formatted_amount}</Text>
                  </View>
                ))
              ) : (
                <>
                  <View style={styles.txRow}>
                    <View style={styles.txAvatar}>
                      <Text style={styles.txAvatarText}>N</Text>
                    </View>
                    <View style={styles.txInfo}>
                      <Text style={styles.txName}>Netflix</Text>
                      <Text style={styles.txSub}>Today · Subscription</Text>
                    </View>
                    <Text style={styles.txAmount}>−$4.40</Text>
                  </View>

                  <View style={[styles.txRow, { borderBottomWidth: 0 }]}>
                    <View style={styles.txAvatar}>
                      <Text style={styles.txAvatarText}>S</Text>
                    </View>
                    <View style={styles.txInfo}>
                      <Text style={styles.txName}>Spotify</Text>
                      <Text style={styles.txSub}>12 Nov · Subscription</Text>
                    </View>
                    <Text style={styles.txAmount}>−$1.30</Text>
                  </View>
                </>
              )}
            </View>
          </View>
        )}
      </ScrollView>

      {/* Modal: Create Virtual Card (Brand DC Line 359-368) */}
      <Modal visible={createModalVisible} transparent animationType="slide">
        <View style={styles.modalOverlay}>
          <View style={styles.modalSheet}>
            <View style={styles.modalHandle} />
            <Text style={styles.modalTitle}>New virtual card</Text>

            {/* Currency */}
            <Text style={styles.fieldLabel}>Card currency</Text>
            <View style={styles.segTrack}>
              {(['NGN', 'USD'] as const).map((c) => (
                <TouchableOpacity
                  key={c}
                  style={[styles.segBtn, newCurrency === c && styles.segBtnActive]}
                  onPress={() => setNewCurrency(c)}
                >
                  <Text style={[styles.segBtnText, newCurrency === c && styles.segBtnTextActive]}>
                    {c}
                  </Text>
                </TouchableOpacity>
              ))}
            </View>

            {/* Network */}
            <Text style={styles.fieldLabel}>Card network</Text>
            <View style={styles.segTrack}>
              {(['Visa', 'Mastercard'] as const).map((net) => (
                <TouchableOpacity
                  key={net}
                  style={[styles.segBtn, newNetwork === net && styles.segBtnActive]}
                  onPress={() => setNewNetwork(net)}
                >
                  <Text style={[styles.segBtnText, newNetwork === net && styles.segBtnTextActive]}>
                    {net}
                  </Text>
                </TouchableOpacity>
              ))}
            </View>

            {/* Fees */}
            <View style={styles.feeCard}>
              <View style={styles.feeRow}>
                <Text style={styles.feeKey}>Creation fee</Text>
                <Text style={styles.feeVal}>{newCurrency === 'USD' ? '₦3,000.00' : '₦1,000.00'}</Text>
              </View>
              <View style={[styles.feeRow, { borderBottomWidth: 0 }]}>
                <Text style={styles.feeKey}>Monthly maintenance</Text>
                <Text style={styles.feeVal}>₦0.00</Text>
              </View>
            </View>

            <View style={styles.modalActions}>
              <TouchableOpacity
                style={styles.cancelBtn}
                onPress={() => setCreateModalVisible(false)}
              >
                <Text style={styles.cancelBtnText}>Cancel</Text>
              </TouchableOpacity>
              <TouchableOpacity
                style={styles.submitBtn}
                onPress={handleCreateCardSubmit}
              >
                <Text style={styles.submitBtnText}>Create card</Text>
              </TouchableOpacity>
            </View>
          </View>
        </View>
      </Modal>

      {/* Modal: Adjust Spending Limits */}
      <Modal visible={limitsModalVisible} transparent animationType="slide">
        <View style={styles.modalOverlay}>
          <View style={styles.modalSheet}>
            <View style={styles.modalHandle} />
            <Text style={styles.modalTitle}>Card spending limits</Text>
            <Text style={styles.emptyDesc}>Set daily and monthly transaction thresholds for this card.</Text>

            <View style={{ gap: 12, marginTop: 8 }}>
              <View>
                <Text style={styles.fieldLabel}>Daily spending limit ({isUsd ? 'USD' : 'NGN'})</Text>
                <TextInput
                  style={styles.limitInput}
                  value={dailyLimit}
                  onChangeText={setDailyLimit}
                  keyboardType="numeric"
                  placeholder="1000"
                  placeholderTextColor={BrandColors.steel}
                />
              </View>

              <View>
                <Text style={styles.fieldLabel}>Monthly spending limit ({isUsd ? 'USD' : 'NGN'})</Text>
                <TextInput
                  style={styles.limitInput}
                  value={monthlyLimit}
                  onChangeText={setMonthlyLimit}
                  keyboardType="numeric"
                  placeholder="5000"
                  placeholderTextColor={BrandColors.steel}
                />
              </View>
            </View>

            <View style={styles.modalActions}>
              <TouchableOpacity
                style={styles.cancelBtn}
                onPress={() => setLimitsModalVisible(false)}
              >
                <Text style={styles.cancelBtnText}>Cancel</Text>
              </TouchableOpacity>
              <TouchableOpacity
                style={[styles.submitBtn, savingLimits && { opacity: 0.6 }]}
                onPress={handleSaveLimits}
                disabled={savingLimits}
              >
                {savingLimits ? (
                  <ActivityIndicator size="small" color={BrandColors.white} />
                ) : (
                  <Text style={styles.submitBtnText}>Save limits</Text>
                )}
              </TouchableOpacity>
            </View>
          </View>
        </View>
      </Modal>

      {/* Confirmation Sheet */}
      <ConfirmSheet
        visible={confirmVisible}
        onClose={() => setConfirmVisible(false)}
        onConfirm={handleConfirmDone}
        title={confirmConfig.title}
        label={confirmConfig.label}
        amount={confirmConfig.amount}
        total={confirmConfig.total}
        rows={confirmConfig.rows}
      />

      {/* PIN Sheet */}
      <PinSheet
        visible={pinVisible}
        onClose={() => setPinVisible(false)}
        onPinComplete={handlePinComplete}
        subTitle={`Authorise ${confirmConfig.total}`}
      />

      {/* Processing Modal */}
      <ProcessingModal visible={processing} />

      {/* Success Modal */}
      <SuccessModal
        visible={successVisible}
        status={successMsg.title}
        amount={successMsg.amount}
        line={successMsg.line}
        onDone={() => setSuccessVisible(false)}
      />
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
    paddingBottom: 32,
  },
  emptyContainer: {
    gap: 16,
  },
  emptyCardPlaceholder: {
    aspectRatio: 1.586,
    borderWidth: 2,
    borderStyle: 'dashed',
    borderColor: BrandColors.fog,
    borderRadius: 20,
    justifyContent: 'center',
    padding: 20,
  },
  emptyTitle: {
    fontFamily: FontFamily.semiBold,
    fontSize: 24,
    color: BrandColors.navy,
    letterSpacing: -0.3,
  },
  emptyDesc: {
    fontFamily: FontFamily.regular,
    fontSize: 14,
    color: BrandColors.slate,
    lineHeight: 21,
  },
  perksCard: {
    backgroundColor: BrandColors.white,
    borderRadius: 14,
    paddingHorizontal: 16,
    shadowColor: BrandColors.navy,
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.04,
    shadowRadius: 5,
    elevation: 2,
  },
  perkRow: {
    flexDirection: 'row',
    alignItems: 'center',
    paddingVertical: 14,
    borderBottomWidth: 1,
    borderBottomColor: BrandColors.cloud,
    gap: 14,
  },
  perkIconWrap: {
    width: 34,
    height: 34,
    borderRadius: 17,
    backgroundColor: BrandColors.successBg,
    alignItems: 'center',
    justifyContent: 'center',
  },
  perkText: {
    fontFamily: FontFamily.medium,
    fontSize: 14,
    color: BrandColors.navy,
  },
  createMainBtn: {
    height: 52,
    borderRadius: Radius.pill,
    backgroundColor: BrandColors.navy,
    alignItems: 'center',
    justifyContent: 'center',
    marginTop: 10,
  },
  createMainBtnText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 15,
    color: BrandColors.white,
  },
  activeContainer: {
    gap: 16,
  },
  virtualCardSkin: {
    aspectRatio: 1.586,
    borderRadius: 20,
    padding: 20,
    justifyContent: 'space-between',
    position: 'relative',
    overflow: 'hidden',
  },
  cardBandsWrap: {
    position: 'absolute',
    right: 0,
    top: '40%',
    alignItems: 'flex-end',
  },
  cardHeader: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
  },
  cardBrandLogo: {
    fontFamily: FontFamily.bold,
    fontSize: 18,
    color: BrandColors.white,
    letterSpacing: -0.5,
  },
  cardTagPill: {
    backgroundColor: 'rgba(255,255,255,0.16)',
    borderRadius: Radius.pill,
    paddingHorizontal: 10,
    paddingVertical: 4,
  },
  cardTagText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 12,
    color: BrandColors.white,
  },
  cardPan: {
    fontFamily: FontFamily.semiBold,
    fontSize: 20,
    color: BrandColors.white,
    letterSpacing: 2,
  },
  cardFooter: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'flex-end',
  },
  metaCol: {
    gap: 2,
  },
  metaLabel: {
    fontFamily: FontFamily.regular,
    fontSize: 10,
    color: BrandColors.fog,
  },
  metaVal: {
    fontFamily: FontFamily.medium,
    fontSize: 12,
    color: BrandColors.white,
  },
  networkLogo: {
    fontFamily: FontFamily.bold,
    fontStyle: 'italic',
    fontSize: 16,
    color: BrandColors.white,
  },
  frozenOverlay: {
    position: 'absolute',
    inset: 0,
    backgroundColor: 'rgba(10, 19, 34, 0.75)',
    alignItems: 'center',
    justifyContent: 'center',
    gap: 8,
  },
  frozenOverlayText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 16,
    color: BrandColors.white,
  },
  balanceBox: {
    backgroundColor: BrandColors.white,
    borderRadius: 14,
    padding: 16,
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    shadowColor: BrandColors.navy,
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.04,
    shadowRadius: 5,
    elevation: 2,
  },
  balanceInfo: {
    gap: 2,
  },
  balanceBoxLabel: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: BrandColors.steel,
  },
  balanceBoxValue: {
    fontFamily: FontFamily.bold,
    fontSize: 24,
    color: BrandColors.navy,
    letterSpacing: -0.3,
  },
  fundCardBtn: {
    backgroundColor: BrandColors.navy,
    borderRadius: Radius.pill,
    paddingHorizontal: 16,
    paddingVertical: 10,
    flexDirection: 'row',
    alignItems: 'center',
    gap: 6,
  },
  fundCardBtnText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 13,
    color: BrandColors.white,
  },
  actionGrid: {
    flexDirection: 'row',
    justifyContent: 'space-between',
  },
  actionBtn: {
    width: '23%',
    alignItems: 'center',
    gap: 6,
  },
  actionCircle: {
    width: 48,
    height: 48,
    borderRadius: 24,
    backgroundColor: BrandColors.white,
    alignItems: 'center',
    justifyContent: 'center',
    shadowColor: BrandColors.navy,
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.04,
    shadowRadius: 4,
    elevation: 2,
  },
  actionLabel: {
    fontFamily: FontFamily.medium,
    fontSize: 11,
    color: BrandColors.navy,
    textAlign: 'center',
  },
  sectionTitle: {
    fontFamily: FontFamily.semiBold,
    fontSize: 14,
    color: BrandColors.navy,
    marginTop: 4,
  },
  cardTxBox: {
    backgroundColor: BrandColors.white,
    borderRadius: 14,
    overflow: 'hidden',
    shadowColor: BrandColors.navy,
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.04,
    shadowRadius: 5,
    elevation: 2,
  },
  txRow: {
    flexDirection: 'row',
    alignItems: 'center',
    paddingHorizontal: 14,
    paddingVertical: 13,
    borderBottomWidth: 1,
    borderBottomColor: BrandColors.cloud,
    gap: 12,
  },
  txAvatar: {
    width: 36,
    height: 36,
    borderRadius: 18,
    backgroundColor: BrandColors.mist,
    alignItems: 'center',
    justifyContent: 'center',
  },
  txAvatarText: {
    fontFamily: FontFamily.bold,
    fontSize: 14,
    color: BrandColors.navy,
  },
  txInfo: {
    flex: 1,
  },
  txName: {
    fontFamily: FontFamily.medium,
    fontSize: 14,
    color: BrandColors.navy,
  },
  txSub: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: BrandColors.steel,
    marginTop: 2,
  },
  txAmount: {
    fontFamily: FontFamily.semiBold,
    fontSize: 14,
    color: BrandColors.navy,
  },
  modalOverlay: {
    flex: 1,
    backgroundColor: 'rgba(10, 19, 34, 0.6)',
    justifyContent: 'flex-end',
  },
  modalSheet: {
    backgroundColor: BrandColors.white,
    borderTopLeftRadius: 28,
    borderTopRightRadius: 28,
    paddingHorizontal: 20,
    paddingTop: 12,
    paddingBottom: 32,
    gap: 14,
  },
  modalHandle: {
    width: 40,
    height: 5,
    borderRadius: 3,
    backgroundColor: BrandColors.fog,
    alignSelf: 'center',
    marginBottom: 8,
  },
  modalTitle: {
    fontFamily: FontFamily.semiBold,
    fontSize: 18,
    color: BrandColors.navy,
    textAlign: 'center',
    marginBottom: 4,
  },
  fieldLabel: {
    fontFamily: FontFamily.semiBold,
    fontSize: 13,
    color: BrandColors.navy,
  },
  segTrack: {
    flexDirection: 'row',
    backgroundColor: BrandColors.cloud,
    borderRadius: Radius.pill,
    padding: 4,
  },
  segBtn: {
    flex: 1,
    paddingVertical: 8,
    borderRadius: Radius.pill,
    alignItems: 'center',
  },
  segBtnActive: {
    backgroundColor: BrandColors.white,
  },
  segBtnText: {
    fontFamily: FontFamily.medium,
    fontSize: 13,
    color: BrandColors.slate,
  },
  segBtnTextActive: {
    fontFamily: FontFamily.semiBold,
    color: BrandColors.navy,
  },
  feeCard: {
    backgroundColor: BrandColors.mist,
    borderRadius: 12,
    paddingHorizontal: 14,
    marginVertical: 4,
  },
  feeRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    paddingVertical: 10,
    borderBottomWidth: 1,
    borderBottomColor: BrandColors.cloud,
  },
  feeKey: {
    fontFamily: FontFamily.regular,
    fontSize: 13,
    color: BrandColors.steel,
  },
  feeVal: {
    fontFamily: FontFamily.semiBold,
    fontSize: 13,
    color: BrandColors.navy,
  },
  modalActions: {
    flexDirection: 'row',
    gap: 10,
    marginTop: 8,
  },
  cancelBtn: {
    flex: 1,
    height: 50,
    borderRadius: Radius.pill,
    backgroundColor: BrandColors.mist,
    alignItems: 'center',
    justifyContent: 'center',
  },
  cancelBtnText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 14,
    color: BrandColors.navy,
  },
  submitBtn: {
    flex: 1.5,
    height: 50,
    borderRadius: Radius.pill,
    backgroundColor: BrandColors.navy,
    alignItems: 'center',
    justifyContent: 'center',
  },
  submitBtnText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 14,
    color: BrandColors.white,
  },
  settingsCard: {
    backgroundColor: BrandColors.white,
    borderRadius: Radius.lg,
    padding: 16,
    borderWidth: 1,
    borderColor: BrandColors.fog,
    gap: 12,
  },
  settingsRow: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    gap: 10,
  },
  settingsLabel: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: BrandColors.steel,
  },
  settingsValue: {
    fontFamily: FontFamily.semiBold,
    fontSize: 13,
    color: BrandColors.navy,
    marginTop: 2,
  },
  settingsDivider: {
    height: 1,
    backgroundColor: BrandColors.mist,
  },
  copyPillBtn: {
    paddingHorizontal: 12,
    paddingVertical: 6,
    borderRadius: Radius.pill,
    backgroundColor: BrandColors.mist,
    borderWidth: 1,
    borderColor: BrandColors.fog,
  },
  copyPillText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 12,
    color: BrandColors.navy,
  },
  limitInput: {
    backgroundColor: BrandColors.mist,
    borderRadius: Radius.md,
    paddingHorizontal: 14,
    paddingVertical: 10,
    fontFamily: FontFamily.semiBold,
    fontSize: 15,
    color: BrandColors.navy,
    borderWidth: 1,
    borderColor: BrandColors.fog,
    marginTop: 4,
  },
});
