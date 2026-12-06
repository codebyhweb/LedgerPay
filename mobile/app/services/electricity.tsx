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
} from 'react-native';
import { useRouter } from 'expo-router';
import { BrandColors, FontFamily, Radius } from '@/constants/theme';
import { SymbolView } from 'expo-symbols';
import Header from '@/components/Header';
import { ConfirmSheet, PinSheet, ProcessingModal, SuccessModal } from '@/components/Sheets';
import { useAuth } from '@/context/AuthContext';
import { verifyElectricityMeter, payElectricity } from '@/services/api';

export default function ElectricityScreen() {
  const router = useRouter();
  const { user, token, showToast, refreshUser } = useAuth();

  const providers = [
    'Ikeja Electric (IKEDC)',
    'Eko Electricity (EKEDC)',
    'Abuja Electricity (AEDC)',
    'Kano Electricity (KEDCO)',
    'Enugu Electricity (EEDC)',
    'Port Harcourt (PHED)',
  ];
  const amounts = [2000, 5000, 10000, 20000];

  const [selectedProvIdx, setSelectedProvIdx] = useState(0);
  const [showProvPicker, setShowProvPicker] = useState(false);
  const [meterType, setMeterType] = useState<'Prepaid' | 'Postpaid'>('Prepaid');
  const [meterNumber, setMeterNumber] = useState('');
  const [customerName, setCustomerName] = useState('');
  const [customerAddress, setCustomerAddress] = useState('');
  const [resolving, setResolving] = useState(false);
  const [selectedAmtIdx, setSelectedAmtIdx] = useState(2); // default ₦10k

  // Sheets
  const [confirmVisible, setConfirmVisible] = useState(false);
  const [pinVisible, setPinVisible] = useState(false);
  const [processing, setProcessing] = useState(false);
  const [successVisible, setSuccessVisible] = useState(false);
  const [refCode, setRefCode] = useState('');
  const [tokenResult, setTokenResult] = useState('');

  const currentProvider = providers[selectedProvIdx];
  const currentAmt = amounts[selectedAmtIdx];
  const fee = 100;
  const total = currentAmt + fee;

  const handleMeterChange = async (val: string) => {
    setMeterNumber(val);
    const clean = val.replace(/\s+/g, '');
    if (clean.length >= 8) {
      setResolving(true);
      try {
        const res = await verifyElectricityMeter(currentProvider, clean);
        if (res?.success && res.data) {
          setCustomerName(res.data.customer_name);
          setCustomerAddress(res.data.address);
        }
      } catch (err) {}
      setResolving(false);
    }
  };

  const handleReview = () => {
    const clean = meterNumber.replace(/\s+/g, '');
    if (!clean || clean.length < 8) {
      showToast?.('Please enter a valid meter number');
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
      const res = await payElectricity(
        {
          disco: currentProvider,
          meter_number: meterNumber.replace(/\s+/g, ''),
          meter_type: meterType,
          amount: currentAmt,
          pin,
        },
        token
      );

      setProcessing(false);

      if (res?.success && res.data) {
        setRefCode(res.data.reference);
        if (res.data.token) {
          setTokenResult(res.data.token);
        }
        setSuccessVisible(true);
        refreshUser?.();
      } else {
        showToast?.(res?.message || 'Payment failed');
      }
    } catch (e) {
      setProcessing(false);
      showToast?.('Network error paying electricity bill');
    }
  };

  return (
    <SafeAreaView style={styles.safeArea}>
      <StatusBar barStyle="dark-content" />
      <Header title="Pay electricity" />

      <View style={styles.container}>
        <ScrollView contentContainerStyle={styles.scrollContent} showsVerticalScrollIndicator={false}>
          {/* Provider Selector (Brand DC Line 224) */}
          <View style={styles.fieldWrap}>
            <Text style={styles.fieldLabel}>Provider</Text>
            <TouchableOpacity
              style={styles.selectBox}
              onPress={() => setShowProvPicker(!showProvPicker)}
              activeOpacity={0.8}
            >
              <Text style={styles.selectBoxText}>{currentProvider}</Text>
              <SymbolView
                name={{ ios: 'chevron.down', android: 'expand_more', web: 'expand_more' } as any}
                size={16}
                tintColor={BrandColors.steel}
              />
            </TouchableOpacity>

            {showProvPicker ? (
              <View style={styles.pickerDropdown}>
                {providers.map((p, idx) => (
                  <TouchableOpacity
                    key={idx}
                    style={[
                      styles.pickerItem,
                      selectedProvIdx === idx && { backgroundColor: BrandColors.mint + '30' },
                    ]}
                    onPress={() => {
                      setSelectedProvIdx(idx);
                      setShowProvPicker(false);
                    }}
                  >
                    <Text
                      style={[
                        styles.pickerItemText,
                        selectedProvIdx === idx && { color: BrandColors.evergreen, fontFamily: FontFamily.semiBold },
                      ]}
                    >
                      {p}
                    </Text>
                  </TouchableOpacity>
                ))}
              </View>
            ) : null}
          </View>

          {/* Prepaid vs Postpaid Segmented Toggle (Brand DC Line 225) */}
          <View style={styles.toggleTrack}>
            {(['Prepaid', 'Postpaid'] as const).map((type) => {
              const isSelected = meterType === type;
              return (
                <TouchableOpacity
                  key={type}
                  style={[
                    styles.toggleBtn,
                    {
                      backgroundColor: isSelected ? BrandColors.white : 'transparent',
                    },
                  ]}
                  onPress={() => setMeterType(type)}
                  activeOpacity={0.8}
                >
                  <Text
                    style={[
                      styles.toggleBtnText,
                      {
                        color: isSelected ? BrandColors.navy : BrandColors.slate,
                        fontFamily: isSelected ? FontFamily.semiBold : FontFamily.medium,
                      },
                    ]}
                  >
                    {type}
                  </Text>
                </TouchableOpacity>
              );
            })}
          </View>

          {/* Meter Number Input with Verification Card (Brand DC Line 226) */}
          <View style={styles.fieldWrap}>
            <Text style={styles.fieldLabel}>Meter number</Text>
            <TextInput
              style={styles.textInput}
              value={meterNumber}
              onChangeText={handleMeterChange}
              keyboardType="numeric"
              placeholder="Enter meter number"
              placeholderTextColor={BrandColors.steel}
            />

            {resolving ? (
              <View style={styles.resolvingRow}>
                <ActivityIndicator size="small" color={BrandColors.evergreen} />
                <Text style={styles.resolvingText}>Verifying meter with {currentProvider}...</Text>
              </View>
            ) : customerName ? (
              <View style={styles.verifiedBox}>
                <Text style={styles.customerName}>{customerName}</Text>
                <Text style={styles.customerAddress}>{customerAddress}</Text>
              </View>
            ) : null}
          </View>

          {/* Amount Pills Grid (Brand DC Line 227-228) */}
          <View style={styles.fieldWrap}>
            <Text style={styles.fieldLabel}>Amount</Text>
            <View style={styles.amountGrid}>
              {amounts.map((amt, idx) => {
                const isSelected = selectedAmtIdx === idx;
                return (
                  <TouchableOpacity
                    key={idx}
                    style={[
                      styles.amountBtn,
                      {
                        backgroundColor: isSelected ? BrandColors.navy : BrandColors.white,
                      },
                    ]}
                    onPress={() => setSelectedAmtIdx(idx)}
                    activeOpacity={0.8}
                  >
                    <Text
                      style={[
                        styles.amountBtnText,
                        {
                          color: isSelected ? BrandColors.white : BrandColors.navy,
                        },
                      ]}
                    >
                      ₦{amt / 1000}k
                    </Text>
                  </TouchableOpacity>
                );
              })}
            </View>
          </View>
        </ScrollView>

        {/* Action Button (Brand DC Line 229) */}
        <View style={styles.bottomBar}>
          <TouchableOpacity style={styles.ctaBtn} onPress={handleReview} activeOpacity={0.88}>
            <Text style={styles.ctaBtnText}>Continue</Text>
          </TouchableOpacity>
        </View>
      </View>

      {/* Confirmation Sheet */}
      <ConfirmSheet
        visible={confirmVisible}
        onClose={() => setConfirmVisible(false)}
        onConfirm={handleConfirm}
        title="Confirm payment"
        label={`${currentProvider} · ${meterType}`}
        amount={`₦${currentAmt.toLocaleString('en-NG', { minimumFractionDigits: 2 })}`}
        total={`₦${total.toLocaleString('en-NG', { minimumFractionDigits: 2 })}`}
        rows={[
          { k: 'Meter', v: meterNumber },
          { k: 'Name', v: customerName || 'Customer' },
          { k: 'Fee', v: '₦100.00' },
        ]}
      />

      {/* PIN Sheet */}
      <PinSheet
        visible={pinVisible}
        onClose={() => setPinVisible(false)}
        onPinComplete={handlePinComplete}
        subTitle={`Authorise ₦${total.toLocaleString('en-NG', { minimumFractionDigits: 2 })}`}
      />

      {/* Processing Modal */}
      <ProcessingModal visible={processing} />

      {/* Success Modal */}
      <SuccessModal
        visible={successVisible}
        status={meterType === 'Prepaid' ? 'Token ready' : 'Bill paid'}
        amount={`₦${currentAmt.toLocaleString('en-NG', { minimumFractionDigits: 2 })}`}
        line={`${currentProvider} · Meter ${meterNumber}`}
        token={meterType === 'Prepaid' ? tokenResult : undefined}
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
              title: `${currentProvider} Electricity Token`,
              amount: String(currentAmt),
              status: 'successful',
              recipient_name: customerName,
              recipient_bank: currentProvider,
              recipient_account: meterNumber,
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
  container: {
    flex: 1,
    justifyContent: 'space-between',
  },
  scrollContent: {
    paddingHorizontal: 20,
    paddingTop: 8,
    paddingBottom: 20,
    gap: 14,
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
  toggleTrack: {
    flexDirection: 'row',
    backgroundColor: BrandColors.cloud,
    borderRadius: Radius.pill,
    padding: 4,
  },
  toggleBtn: {
    flex: 1,
    paddingVertical: 8,
    borderRadius: Radius.pill,
    alignItems: 'center',
    justifyContent: 'center',
  },
  toggleBtnText: {
    fontSize: 13,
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
    letterSpacing: 0.5,
  },
  verifiedBox: {
    backgroundColor: BrandColors.successBg,
    borderRadius: 8,
    padding: 10,
    gap: 2,
    marginTop: 4,
  },
  customerName: {
    fontFamily: FontFamily.semiBold,
    fontSize: 13,
    color: BrandColors.evergreen,
  },
  customerAddress: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: BrandColors.evergreen,
  },
  amountGrid: {
    flexDirection: 'row',
    gap: 8,
  },
  amountBtn: {
    flex: 1,
    height: 46,
    borderRadius: 12,
    alignItems: 'center',
    justifyContent: 'center',
    shadowColor: BrandColors.navy,
    shadowOffset: { width: 0, height: 1 },
    shadowOpacity: 0.03,
    shadowRadius: 3,
    elevation: 1,
  },
  amountBtnText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 13,
  },
  bottomBar: {
    paddingHorizontal: 20,
    paddingBottom: 24,
  },
  ctaBtn: {
    height: 52,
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
  pickerDropdown: {
    backgroundColor: BrandColors.white,
    borderRadius: 8,
    borderWidth: 1,
    borderColor: BrandColors.cloud,
    marginTop: 6,
    maxHeight: 180,
    overflow: 'hidden',
  },
  pickerItem: {
    paddingVertical: 12,
    paddingHorizontal: 14,
    borderBottomWidth: 1,
    borderBottomColor: BrandColors.cloud,
  },
  pickerItemText: {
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
