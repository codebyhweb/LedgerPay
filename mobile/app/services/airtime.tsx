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
} from 'react-native';
import { useRouter } from 'expo-router';
import { BrandColors, FontFamily, Radius } from '@/constants/theme';
import { SymbolView } from 'expo-symbols';
import Header from '@/components/Header';
import { ConfirmSheet, PinSheet, ProcessingModal, SuccessModal } from '@/components/Sheets';
import { useAuth } from '@/context/AuthContext';
import { buyAirtime, getAirtimePlans } from '@/services/api';

export default function AirtimeScreen() {
  const router = useRouter();
  const { user, token, showToast, refreshUser } = useAuth();

  const [networks, setNetworks] = useState<string[]>(['MTN', 'Airtel', 'Glo', '9mobile']);
  const [amounts, setAmounts] = useState<number[]>([100, 200, 500, 1000, 2000, 5000]);

  const [selectedNet, setSelectedNet] = useState(0);
  const [phone, setPhone] = useState(user?.phone || '');
  const [selectedAmt, setSelectedAmt] = useState(3); // default ₦1,000

  // Sheet states
  const [confirmVisible, setConfirmVisible] = useState(false);
  const [pinVisible, setPinVisible] = useState(false);
  const [processing, setProcessing] = useState(false);
  const [successVisible, setSuccessVisible] = useState(false);
  const [refCode, setRefCode] = useState('');

  useEffect(() => {
    getAirtimePlans().then((res) => {
      if (res?.success) {
        if (Array.isArray(res.networks) && res.networks.length > 0) {
          setNetworks(res.networks);
        }
        if (Array.isArray(res.amounts) && res.amounts.length > 0) {
          setAmounts(res.amounts);
        }
      }
    }).catch(() => {});
  }, []);

  useEffect(() => {
    if (user?.phone && !phone) {
      setPhone(user.phone);
    }
  }, [user?.phone]);

  const currentNet = networks[selectedNet];
  const currentAmt = amounts[selectedAmt];

  const handleReview = () => {
    const cleanPhone = phone.replace(/\s+/g, '');
    if (!cleanPhone || cleanPhone.length < 10) {
      showToast?.('Please enter a valid phone number');
      return;
    }
    const balance = user?.wallet_balance ?? 0;
    if (currentAmt > balance) {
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
      const res = await buyAirtime(
        {
          network: currentNet,
          phone: phone.replace(/\s+/g, ''),
          amount: currentAmt,
          pin,
        },
        token
      );

      setProcessing(false);

      if (res?.success && res.data) {
        setRefCode(res.data.reference);
        setSuccessVisible(true);
        refreshUser?.();
      } else {
        showToast?.(res?.message || 'Airtime purchase failed');
      }
    } catch (e) {
      setProcessing(false);
      showToast?.('Network error during airtime purchase');
    }
  };

  return (
    <SafeAreaView style={styles.safeArea}>
      <StatusBar barStyle="dark-content" />
      <Header title="Buy airtime" />

      <View style={styles.container}>
        <ScrollView contentContainerStyle={styles.scrollContent} showsVerticalScrollIndicator={false}>
          {/* Telco Selector (Brand DC Line 203) */}
          <View style={styles.networkGrid}>
            {networks.map((net, idx) => {
              const isSelected = selectedNet === idx;
              return (
                <TouchableOpacity
                  key={idx}
                  style={[
                    styles.networkBtn,
                    {
                      backgroundColor: isSelected ? BrandColors.navy : BrandColors.white,
                    },
                  ]}
                  onPress={() => setSelectedNet(idx)}
                  activeOpacity={0.8}
                >
                  <Text
                    style={[
                      styles.networkText,
                      {
                        color: isSelected ? BrandColors.white : BrandColors.navy,
                      },
                    ]}
                  >
                    {net}
                  </Text>
                </TouchableOpacity>
              );
            })}
          </View>

          {/* Phone Number Input (Brand DC Line 204) */}
          <View style={styles.fieldWrap}>
            <Text style={styles.fieldLabel}>Phone number</Text>
            <View style={styles.phoneInputWrap}>
              <TextInput
                style={styles.phoneInput}
                value={phone}
                onChangeText={setPhone}
                keyboardType="phone-pad"
                placeholder="080 0000 0000"
                placeholderTextColor={BrandColors.steel}
              />
              <TouchableOpacity onPress={() => showToast?.('Contacts feature enabled')}>
                <SymbolView
                  name={{ ios: 'person.crop.circle.badge.plus', android: 'contacts', web: 'contacts' } as any}
                  size={20}
                  tintColor={BrandColors.evergreen}
                />
              </TouchableOpacity>
            </View>

            {/* Frequent / Saved Numbers (PRD Screen 37) */}
            {user?.phone ? (
              <ScrollView horizontal showsHorizontalScrollIndicator={false} contentContainerStyle={styles.savedPillsRow}>
                {[
                  { label: 'My Number', num: user.phone, net: 0 },
                ].map((item, idx) => (
                  <TouchableOpacity
                    key={idx}
                    style={styles.savedPill}
                    onPress={() => {
                      setPhone(item.num);
                      setSelectedNet(item.net);
                      showToast?.(`Selected ${item.label} (${item.num})`);
                    }}
                    activeOpacity={0.75}
                  >
                    <SymbolView
                      name={{ ios: 'clock.arrow.circlepath', android: 'history', web: 'history' } as any}
                      size={12}
                      tintColor={BrandColors.evergreen}
                    />
                    <Text style={styles.savedPillText}>{item.label}</Text>
                  </TouchableOpacity>
                ))}
              </ScrollView>
            ) : null}
          </View>

          {/* Amount Selector (Brand DC Line 205-206) */}
          <View style={styles.fieldWrap}>
            <Text style={styles.fieldLabel}>Amount</Text>
            <View style={styles.amountGrid}>
              {amounts.map((amt, idx) => {
                const isSelected = selectedAmt === idx;
                return (
                  <TouchableOpacity
                    key={idx}
                    style={[
                      styles.amountBtn,
                      {
                        backgroundColor: isSelected ? BrandColors.navy : BrandColors.white,
                      },
                    ]}
                    onPress={() => setSelectedAmt(idx)}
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
                      ₦{amt.toLocaleString()}
                    </Text>
                  </TouchableOpacity>
                );
              })}
            </View>
          </View>

          <View style={styles.summaryWrap}>
            <Text style={styles.summaryLabel}>
              Recharge <Text style={{ fontFamily: FontFamily.bold }}>₦{currentAmt.toLocaleString()}</Text> to{' '}
              <Text style={{ fontFamily: FontFamily.bold }}>{phone || 'recipient'}</Text> on{' '}
              <Text style={{ fontFamily: FontFamily.bold }}>{currentNet}</Text>
            </Text>
          </View>
        </ScrollView>

        {/* Action Button (Brand DC Line 207) */}
        <View style={styles.bottomBar}>
          <TouchableOpacity style={styles.continueBtn} onPress={handleReview} activeOpacity={0.88}>
            <Text style={styles.continueBtnText}>Continue</Text>
          </TouchableOpacity>
        </View>
      </View>

      {/* Confirmation Sheet */}
      <ConfirmSheet
        visible={confirmVisible}
        onClose={() => setConfirmVisible(false)}
        onConfirm={handleConfirm}
        title="Confirm recharge"
        label="You are buying"
        amount={`₦${currentAmt.toLocaleString('en-NG', { minimumFractionDigits: 2 })}`}
        total={`₦${currentAmt.toLocaleString('en-NG', { minimumFractionDigits: 2 })}`}
        rows={[
          { k: 'Network', v: currentNet },
          { k: 'Phone', v: phone },
          { k: 'Fee', v: '₦0.00' },
        ]}
      />

      {/* PIN Sheet */}
      <PinSheet
        visible={pinVisible}
        onClose={() => setPinVisible(false)}
        onPinComplete={handlePinComplete}
        subTitle={`Authorise ₦${currentAmt.toLocaleString('en-NG', { minimumFractionDigits: 2 })}`}
      />

      {/* Processing Modal */}
      <ProcessingModal visible={processing} />

      {/* Success Modal */}
      <SuccessModal
        visible={successVisible}
        status="Recharge sent"
        amount={`₦${currentAmt.toLocaleString('en-NG', { minimumFractionDigits: 2 })}`}
        line={`Airtime delivered to ${phone} on ${currentNet}.`}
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
              title: `${currentNet} Airtime Recharge`,
              amount: String(currentAmt),
              status: 'successful',
              recipient_name: `${currentNet} (${phone})`,
              recipient_bank: currentNet,
              recipient_account: phone,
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
    gap: 16,
  },
  networkGrid: {
    flexDirection: 'row',
    gap: 8,
  },
  networkBtn: {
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
  networkText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 13,
  },
  fieldWrap: {
    gap: 8,
  },
  fieldLabel: {
    fontFamily: FontFamily.semiBold,
    fontSize: 13,
    color: BrandColors.navy,
  },
  phoneInputWrap: {
    height: 52,
    backgroundColor: BrandColors.white,
    borderWidth: 1.5,
    borderColor: BrandColors.navy,
    borderRadius: 8,
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    paddingHorizontal: 14,
  },
  phoneInput: {
    flex: 1,
    fontFamily: FontFamily.regular,
    fontSize: 15,
    color: BrandColors.navy,
  },
  amountGrid: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    gap: 8,
  },
  amountBtn: {
    width: '31.5%',
    height: 54,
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
    fontSize: 15,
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
  continueBtn: {
    height: 52,
    borderRadius: Radius.pill,
    backgroundColor: BrandColors.navy,
    alignItems: 'center',
    justifyContent: 'center',
  },
  continueBtnText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 15,
    color: BrandColors.white,
  },
  summaryWrap: {
    backgroundColor: BrandColors.white,
    padding: 14,
    borderRadius: 10,
    marginTop: 8,
  },
  summaryLabel: {
    fontFamily: FontFamily.regular,
    fontSize: 13,
    color: BrandColors.navy,
  },
  savedPillsRow: {
    flexDirection: 'row',
    gap: 8,
    marginTop: 8,
    paddingBottom: 4,
  },
  savedPill: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 6,
    backgroundColor: BrandColors.white,
    paddingHorizontal: 12,
    paddingVertical: 7,
    borderRadius: Radius.pill,
    borderWidth: 1,
    borderColor: BrandColors.fog,
  },
  savedPillText: {
    fontFamily: FontFamily.medium,
    fontSize: 12,
    color: BrandColors.navy,
  },
});
