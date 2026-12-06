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
  KeyboardAvoidingView,
  Platform,
  ActivityIndicator,
} from 'react-native';
import { useRouter, useLocalSearchParams } from 'expo-router';
import { BrandColors, FontFamily, Radius } from '@/constants/theme';
import { SymbolView } from 'expo-symbols';
import Header from '@/components/Header';
import { ConfirmSheet, PinSheet, ProcessingModal, SuccessModal } from '@/components/Sheets';
import { useAuth } from '@/context/AuthContext';
import {
  getBeneficiaries,
  resolveBankAccount,
  executeBankTransfer,
  resolveLedgerPayAccount,
  executeLedgerPayTransfer,
} from '@/services/api';

interface BeneficiaryItem {
  id?: number;
  initials?: string;
  name: string;
  bank_name: string;
  account_number: string;
}

const DEFAULT_BANKS = [
  'Guaranty Trust Bank',
  'Access Bank',
  'Zenith Bank',
  'First Bank',
  'United Bank for Africa (UBA)',
  'Kuda Bank',
  'OPay',
  'Palmpay',
];

export default function TransferScreen() {
  const router = useRouter();
  const params = useLocalSearchParams();
  const { user, token, showToast, refreshUser } = useAuth();

  const [transferType, setTransferType] = useState<'bank' | 'ledgerpay'>('bank');
  const [ledgerpayRecipient, setLedgerPayRecipient] = useState('');
  const [resolvingLedgerPay, setResolvingLedgerPay] = useState(false);
  const [resolvedLedgerPayName, setResolvedLedgerPayName] = useState('');

  const [beneficiaries, setBeneficiaries] = useState<BeneficiaryItem[]>([]);

  const [selectedBen, setSelectedBen] = useState<number | null>(null);
  const [bank, setBank] = useState(DEFAULT_BANKS[0]);
  const [accountNumber, setAccountNumber] = useState('');
  const [resolvedName, setResolvedName] = useState('');
  const [resolving, setResolving] = useState(false);
  const [amount, setAmount] = useState('');
  const [note, setNote] = useState('');
  const [showBankPicker, setShowBankPicker] = useState(false);

  // Sheet states
  const [confirmVisible, setConfirmVisible] = useState(false);
  const [pinVisible, setPinVisible] = useState(false);
  const [processing, setProcessing] = useState(false);
  const [successVisible, setSuccessVisible] = useState(false);
  const [refCode, setRefCode] = useState('');

  const userBal = user?.wallet_balance ?? 0;
  const formattedBal =
    '₦' + userBal.toLocaleString('en-NG', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

  useEffect(() => {
    async function loadBens() {
      try {
        const res = await getBeneficiaries(token);
        if (res?.success && Array.isArray(res.data) && res.data.length > 0) {
          setBeneficiaries(res.data);
        }
      } catch (e) {
        console.warn('Could not load beneficiaries', e);
      }
    }
    loadBens();
  }, [token]);

  useEffect(() => {
    if (params?.account_number && params?.bank_name) {
      setBank(String(params.bank_name));
      setAccountNumber(String(params.account_number));
      if (params.name) {
        setResolvedName(String(params.name));
      }
    }
  }, [params]);

  const handleSelectBeneficiary = (index: number) => {
    setSelectedBen(index);
    const b = beneficiaries[index];
    setBank(b.bank_name);
    setAccountNumber(b.account_number);
    setResolvedName(b.name);
  };

  const handleAccountNumberChange = async (val: string) => {
    setAccountNumber(val);
    setSelectedBen(null);
    if (val.length === 10) {
      setResolving(true);
      try {
        const res = await resolveBankAccount(bank, val);
        if (res?.success && res.data?.account_name) {
          setResolvedName(res.data.account_name);
        } else {
          setResolvedName('');
          showToast?.('Unable to resolve account name');
        }
      } catch (e) {
        setResolvedName('');
      } finally {
        setResolving(false);
      }
    } else {
      setResolvedName('');
    }
  };

  const handleLedgerPayRecipientChange = async (val: string) => {
    setLedgerPayRecipient(val);
    const clean = val.trim();
    if (clean.length >= 3) {
      setResolvingLedgerPay(true);
      try {
        const res = await resolveLedgerPayAccount(clean, token);
        if (res?.success && res.data?.name) {
          setResolvedLedgerPayName(res.data.name);
        } else {
          setResolvedLedgerPayName('');
        }
      } catch (e) {
        setResolvedLedgerPayName('');
      } finally {
        setResolvingLedgerPay(false);
      }
    } else {
      setResolvedLedgerPayName('');
    }
  };

  const isLedgerPay = transferType === 'ledgerpay';
  const numericAmount = parseFloat(amount.replace(/[^0-9.]/g, '')) || 0;
  const fee = isLedgerPay ? 0 : 10;
  const totalAmount = numericAmount + fee;

  const handleReview = () => {
    if (isNaN(numericAmount) || numericAmount < (isLedgerPay ? 50 : 100)) {
      showToast?.(`Minimum transfer amount is ₦${isLedgerPay ? '50.00' : '100.00'}`);
      return;
    }
    if (isLedgerPay) {
      if (!ledgerpayRecipient.trim()) {
        showToast?.('Please enter a LedgerPay tag, phone, or email');
        return;
      }
      if (!resolvedLedgerPayName) {
        showToast?.('Please verify the LedgerPay recipient');
        return;
      }
    } else {
      if (accountNumber.length !== 10) {
        showToast?.('Please enter a valid 10-digit account number');
        return;
      }
      if (!resolvedName) {
        showToast?.('Please wait for account name verification');
        return;
      }
    }
    if (totalAmount > userBal) {
      showToast?.('Insufficient funds for this transfer');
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
      let res;
      if (isLedgerPay) {
        res = await executeLedgerPayTransfer(
          {
            recipient: ledgerpayRecipient.trim(),
            amount: numericAmount,
            pin,
            narration: note || 'LedgerPay transfer',
          },
          token
        );
      } else {
        res = await executeBankTransfer(
          {
            bank_name: bank,
            account_number: accountNumber,
            account_name: resolvedName,
            amount: numericAmount,
            pin,
            narration: note || 'Transfer from LedgerPay',
          },
          token
        );
      }

      setProcessing(false);

      if (res?.success && res.data) {
        setRefCode(res.data.reference);
        setSuccessVisible(true);
        refreshUser?.();
      } else {
        showToast?.(res?.message || 'Transfer failed. Check your PIN.');
      }
    } catch (err: any) {
      setProcessing(false);
      showToast?.(err.message || 'Network error executing transfer.');
    }
  };

  return (
    <SafeAreaView style={styles.safeArea}>
      <StatusBar barStyle="dark-content" />
      <Header title={isLedgerPay ? 'LedgerPay Transfer' : 'Send to bank'} />

      <KeyboardAvoidingView
        behavior={Platform.OS === 'ios' ? 'padding' : undefined}
        style={{ flex: 1 }}
      >
        <ScrollView
          contentContainerStyle={styles.scrollContent}
          keyboardShouldPersistTaps="handled"
          showsVerticalScrollIndicator={false}
        >
          {/* Transfer Type Segment */}
          <View style={styles.segTrack}>
            <TouchableOpacity
              style={[styles.segBtn, !isLedgerPay && styles.segBtnActive]}
              onPress={() => setTransferType('bank')}
              activeOpacity={0.8}
            >
              <Text style={[styles.segBtnText, !isLedgerPay && styles.segBtnTextActive]}>
                To Bank Account
              </Text>
            </TouchableOpacity>

            <TouchableOpacity
              style={[styles.segBtn, isLedgerPay && styles.segBtnActive]}
              onPress={() => setTransferType('ledgerpay')}
              activeOpacity={0.8}
            >
              <Text style={[styles.segBtnText, isLedgerPay && styles.segBtnTextActive]}>
                To LedgerPay User (Free)
              </Text>
            </TouchableOpacity>
          </View>

          {/* Beneficiaries Horizontal Carousel (Brand DC Line 191) */}
          {!isLedgerPay && beneficiaries.length > 0 && (
            <ScrollView
              horizontal
              showsHorizontalScrollIndicator={false}
              contentContainerStyle={styles.benCarousel}
            >
              {beneficiaries.map((b, idx) => {
                const isSelected = selectedBen === idx;
                const initials = b.initials || b.name.split(' ').map((n) => n[0]).join('').slice(0, 2).toUpperCase();
                return (
                  <TouchableOpacity
                    key={idx}
                    style={styles.benItem}
                    onPress={() => handleSelectBeneficiary(idx)}
                    activeOpacity={0.75}
                  >
                    <View
                      style={[
                        styles.benAvatar,
                        { backgroundColor: isSelected ? BrandColors.mint : BrandColors.cloud },
                      ]}
                    >
                      <Text style={styles.benAvatarText}>{initials}</Text>
                    </View>
                    <Text style={styles.benFirstName} numberOfLines={1}>
                      {b.name.split(' ')[0]}
                    </Text>
                  </TouchableOpacity>
                );
              })}
            </ScrollView>
          )}

          {/* Form Fields (Brand DC Line 192-195) */}
          <View style={styles.formContainer}>
            {isLedgerPay ? (
              /* LedgerPay P2P Recipient Field */
              <View style={styles.fieldWrap}>
                <Text style={styles.fieldLabel}>LedgerPay Tag, Phone, or Email</Text>
                <TextInput
                  style={styles.textInput}
                  value={ledgerpayRecipient}
                  onChangeText={handleLedgerPayRecipientChange}
                  placeholder="@username, 080... or email"
                  placeholderTextColor={BrandColors.steel}
                  autoCapitalize="none"
                />
                {resolvingLedgerPay ? (
                  <View style={styles.resolvingRow}>
                    <ActivityIndicator size="small" color={BrandColors.evergreen} />
                    <Text style={styles.resolvingText}>Resolving LedgerPay account...</Text>
                  </View>
                ) : resolvedLedgerPayName ? (
                  <View style={styles.resolvedBadge}>
                    <SymbolView
                      name={{ ios: 'checkmark.circle.fill', android: 'check_circle', web: 'check_circle' } as any}
                      size={16}
                      tintColor={BrandColors.evergreen}
                    />
                    <Text style={styles.resolvedBadgeText}>{resolvedLedgerPayName.toUpperCase()}</Text>
                  </View>
                ) : null}
              </View>
            ) : (
              <>
                {/* Bank Selector */}
                <View style={styles.fieldWrap}>
                  <Text style={styles.fieldLabel}>Bank</Text>
                  <TouchableOpacity
                    style={styles.selectBox}
                    onPress={() => setShowBankPicker(!showBankPicker)}
                    activeOpacity={0.8}
                  >
                    <Text style={styles.selectBoxText}>{bank}</Text>
                    <SymbolView
                      name={{ ios: 'chevron.down', android: 'expand_more', web: 'expand_more' } as any}
                      size={16}
                      tintColor={BrandColors.steel}
                    />
                  </TouchableOpacity>

                  {showBankPicker ? (
                    <View style={styles.dropdownList}>
                      {DEFAULT_BANKS.map((bName, i) => (
                        <TouchableOpacity
                          key={i}
                          style={[
                            styles.dropdownItem,
                            bank === bName && { backgroundColor: BrandColors.mint + '25' },
                          ]}
                          onPress={() => {
                            setBank(bName);
                            setShowBankPicker(false);
                            if (accountNumber.length === 10) {
                              handleAccountNumberChange(accountNumber);
                            }
                          }}
                        >
                          <Text
                            style={[
                              styles.dropdownItemText,
                              bank === bName && { color: BrandColors.evergreen, fontFamily: FontFamily.semiBold },
                            ]}
                          >
                            {bName}
                          </Text>
                        </TouchableOpacity>
                      ))}
                    </View>
                  ) : null}
                </View>

                {/* Account Number */}
                <View style={styles.fieldWrap}>
                  <Text style={styles.fieldLabel}>Account number</Text>
                  <TextInput
                    style={styles.textInput}
                    value={accountNumber}
                    onChangeText={handleAccountNumberChange}
                    keyboardType="numeric"
                    maxLength={10}
                    placeholder="10 digit NUBAN"
                    placeholderTextColor={BrandColors.steel}
                  />
                  {resolving ? (
                    <View style={styles.resolvingRow}>
                      <ActivityIndicator size="small" color={BrandColors.evergreen} />
                      <Text style={styles.resolvingText}>Verifying account name...</Text>
                    </View>
                  ) : resolvedName ? (
                    <View style={styles.resolvedBadge}>
                      <SymbolView
                        name={{ ios: 'checkmark.circle.fill', android: 'check_circle', web: 'check_circle' } as any}
                        size={16}
                        tintColor={BrandColors.evergreen}
                      />
                      <Text style={styles.resolvedBadgeText}>{resolvedName.toUpperCase()}</Text>
                    </View>
                  ) : null}
                </View>
              </>
            )}

            {/* Amount */}
            <View style={styles.fieldWrap}>
              <Text style={styles.fieldLabel}>Amount</Text>
              <View style={styles.amountInputWrap}>
                <Text style={styles.currencyPrefix}>₦</Text>
                <TextInput
                  style={styles.amountInput}
                  value={amount}
                  onChangeText={setAmount}
                  keyboardType="numeric"
                  placeholder="0.00"
                  placeholderTextColor={BrandColors.steel}
                />
              </View>
              <Text style={styles.balanceHelper}>Available Balance {formattedBal}</Text>
            </View>

            {/* Note */}
            <View style={styles.fieldWrap}>
              <Text style={styles.fieldLabel}>Note (optional)</Text>
              <TextInput
                style={styles.textInput}
                value={note}
                onChangeText={setNote}
                placeholder="What is this for?"
                placeholderTextColor={BrandColors.steel}
              />
            </View>
          </View>

          {/* Action Button (Brand DC Line 196) */}
          <TouchableOpacity
            style={styles.reviewBtn}
            onPress={handleReview}
            activeOpacity={0.88}
          >
            <Text style={styles.reviewBtnText}>Review transfer</Text>
          </TouchableOpacity>
        </ScrollView>
      </KeyboardAvoidingView>

      {/* Confirmation Sheet */}
      <ConfirmSheet
        visible={confirmVisible}
        onClose={() => setConfirmVisible(false)}
        onConfirm={handleConfirm}
        title="Confirm transfer"
        label="You are sending"
        amount={'₦' + numericAmount.toLocaleString('en-NG', { minimumFractionDigits: 2 })}
        total={'₦' + totalAmount.toLocaleString('en-NG', { minimumFractionDigits: 2 })}
        rows={
          isLedgerPay
            ? [
                { k: 'To', v: resolvedLedgerPayName || ledgerpayRecipient },
                { k: 'Recipient tag', v: ledgerpayRecipient.startsWith('@') ? ledgerpayRecipient : `@${ledgerpayRecipient}` },
                { k: 'Method', v: 'LedgerPay Instant P2P' },
                { k: 'Fee', v: '₦0.00 (Free)' },
              ]
            : [
                { k: 'To', v: resolvedName || 'Recipient' },
                { k: 'Bank', v: `${bank} · ${accountNumber}` },
                { k: 'Note', v: note || 'Transfer' },
                { k: 'Fee', v: '₦10.00' },
              ]
        }
      />

      {/* PIN Sheet */}
      <PinSheet
        visible={pinVisible}
        onClose={() => setPinVisible(false)}
        onPinComplete={handlePinComplete}
        subTitle={`Authorise ₦${totalAmount.toLocaleString('en-NG', { minimumFractionDigits: 2 })}`}
      />

      {/* Processing Modal */}
      <ProcessingModal visible={processing} />

      {/* Success Modal */}
      <SuccessModal
        visible={successVisible}
        status="Transfer sent"
        amount={'₦' + numericAmount.toLocaleString('en-NG', { minimumFractionDigits: 2 })}
        line={
          isLedgerPay
            ? `To ${resolvedLedgerPayName || ledgerpayRecipient} on LedgerPay. Instant and zero fee.`
            : `To ${resolvedName}, ${bank}. Most transfers arrive within seconds — we'll notify you.`
        }
        reference={refCode}
        onDone={() => {
          setSuccessVisible(false);
          router.replace('/(tabs)' as any);
        }}
        onShare={() => {
          router.push({
            pathname: '/receipt' as any,
            params: {
              reference: refCode,
              title: isLedgerPay ? (resolvedLedgerPayName || ledgerpayRecipient) : resolvedName,
              amount: String(numericAmount),
              status: 'successful',
              recipient_name: isLedgerPay ? (resolvedLedgerPayName || ledgerpayRecipient) : resolvedName,
              recipient_bank: isLedgerPay ? 'LedgerPay Instant' : bank,
              recipient_account: isLedgerPay ? ledgerpayRecipient : accountNumber,
            },
          });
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
  scrollContent: {
    paddingHorizontal: 20,
    paddingTop: 8,
    paddingBottom: 32,
    flexGrow: 1,
    gap: 12,
  },
  segTrack: {
    flexDirection: 'row',
    backgroundColor: BrandColors.white,
    padding: 4,
    borderRadius: Radius.lg,
    borderWidth: 1,
    borderColor: BrandColors.fog,
    marginBottom: 4,
  },
  segBtn: {
    flex: 1,
    paddingVertical: 9,
    alignItems: 'center',
    borderRadius: Radius.md,
  },
  segBtnActive: {
    backgroundColor: BrandColors.navy,
  },
  segBtnText: {
    fontFamily: FontFamily.medium,
    fontSize: 13,
    color: BrandColors.steel,
  },
  segBtnTextActive: {
    color: BrandColors.white,
    fontFamily: FontFamily.semiBold,
  },
  benCarousel: {
    gap: 14,
    paddingBottom: 16,
  },
  benItem: {
    alignItems: 'center',
    gap: 6,
    width: 56,
  },
  benAvatar: {
    width: 48,
    height: 48,
    borderRadius: 24,
    alignItems: 'center',
    justifyContent: 'center',
  },
  benAvatarText: {
    fontFamily: FontFamily.bold,
    fontSize: 14,
    color: BrandColors.navy,
  },
  benFirstName: {
    fontFamily: FontFamily.medium,
    fontSize: 12,
    color: BrandColors.navy,
  },
  formContainer: {
    gap: 16,
  },
  fieldWrap: {
    gap: 6,
  },
  fieldLabel: {
    fontFamily: FontFamily.semiBold,
    fontSize: 13,
    color: BrandColors.navy,
  },
  selectBox: {
    height: 52,
    backgroundColor: BrandColors.white,
    borderWidth: 1,
    borderColor: BrandColors.cloud,
    borderRadius: 8,
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    paddingHorizontal: 14,
  },
  selectBoxText: {
    fontFamily: FontFamily.regular,
    fontSize: 15,
    color: BrandColors.navy,
  },
  textInput: {
    height: 52,
    backgroundColor: BrandColors.white,
    borderWidth: 1.5,
    borderColor: BrandColors.navy,
    borderRadius: 8,
    paddingHorizontal: 14,
    fontFamily: FontFamily.regular,
    fontSize: 15,
    color: BrandColors.navy,
  },
  resolvedBadge: {
    backgroundColor: BrandColors.successBg,
    borderRadius: 8,
    paddingHorizontal: 10,
    paddingVertical: 8,
    flexDirection: 'row',
    alignItems: 'center',
    gap: 6,
    marginTop: 4,
  },
  resolvedBadgeText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 13,
    color: BrandColors.evergreen,
  },
  amountInputWrap: {
    height: 52,
    backgroundColor: BrandColors.white,
    borderWidth: 1,
    borderColor: BrandColors.cloud,
    borderRadius: 8,
    flexDirection: 'row',
    alignItems: 'center',
    paddingHorizontal: 14,
  },
  currencyPrefix: {
    fontFamily: FontFamily.bold,
    fontSize: 18,
    color: BrandColors.navy,
    marginRight: 4,
  },
  amountInput: {
    flex: 1,
    fontFamily: FontFamily.bold,
    fontSize: 18,
    color: BrandColors.navy,
  },
  balanceHelper: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: BrandColors.steel,
    marginTop: 2,
  },
  reviewBtn: {
    marginTop: 'auto',
    height: 52,
    backgroundColor: BrandColors.navy,
    borderRadius: Radius.pill,
    alignItems: 'center',
    justifyContent: 'center',
    marginVertical: 16,
  },
  reviewBtnText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 15,
    color: BrandColors.white,
  },
  dropdownList: {
    backgroundColor: BrandColors.white,
    borderRadius: 8,
    borderWidth: 1,
    borderColor: BrandColors.cloud,
    marginTop: 6,
    maxHeight: 180,
    overflow: 'hidden',
  },
  dropdownItem: {
    paddingVertical: 12,
    paddingHorizontal: 14,
    borderBottomWidth: 1,
    borderBottomColor: BrandColors.cloud,
  },
  dropdownItemText: {
    fontFamily: FontFamily.regular,
    fontSize: 14,
    color: BrandColors.navy,
  },
  resolvingRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 8,
    marginTop: 6,
  },
  resolvingText: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: BrandColors.steel,
  },
});
