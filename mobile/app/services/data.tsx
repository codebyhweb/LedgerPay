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
import { getDataPlans, buyData } from '@/services/api';

export default function DataScreen() {
  const router = useRouter();
  const { user, token, showToast, refreshUser } = useAuth();

  const networks = ['MTN', 'Airtel', 'Glo', '9mobile'];
  const validityTabs = ['Monthly', 'Weekly', 'Daily'];
  const validities = ['30 days', '7 days', '1 day'];

  // Plans catalog matching Brand DC lines 766-767
  const initialPlans = [
    // Monthly (30 days)
    [
      { s: '1.5GB', p: 1000 },
      { s: '4.5GB', p: 2000 },
      { s: '10GB', p: 3500 },
      { s: '20GB', p: 6000 },
      { s: '40GB', p: 11000 },
    ],
    // Weekly (7 days)
    [
      { s: '750MB', p: 500 },
      { s: '2GB', p: 1000 },
      { s: '6GB', p: 2500 },
    ],
    // Daily (1 day)
    [
      { s: '100MB', p: 100 },
      { s: '1GB', p: 300 },
      { s: '2.5GB', p: 600 },
    ],
  ];

  const [allPlans, setAllPlans] = useState(initialPlans);
  const [selectedNet, setSelectedNet] = useState(0);
  const [selectedTab, setSelectedTab] = useState(0); // 0: Monthly
  const [selectedPlanIdx, setSelectedPlanIdx] = useState(2); // default 10GB
  const [phone, setPhone] = useState(user?.phone || '');

  // Sheets
  const [confirmVisible, setConfirmVisible] = useState(false);
  const [pinVisible, setPinVisible] = useState(false);
  const [processing, setProcessing] = useState(false);
  const [successVisible, setSuccessVisible] = useState(false);
  const [refCode, setRefCode] = useState('');

  useEffect(() => {
    if (user?.phone && !phone) {
      setPhone(user.phone);
    }
  }, [user?.phone]);

  useEffect(() => {
    async function loadPlans() {
      try {
        const res = await getDataPlans();
        if (res?.success && res.plans) {
          const m = res.plans['Monthly']?.map((p: any) => ({ s: p.size, p: p.price })) || initialPlans[0];
          const w = res.plans['Weekly']?.map((p: any) => ({ s: p.size, p: p.price })) || initialPlans[1];
          const d = res.plans['Daily']?.map((p: any) => ({ s: p.size, p: p.price })) || initialPlans[2];
          setAllPlans([m, w, d]);
        }
      } catch (err) {}
    }
    loadPlans();
  }, []);

  const currentNet = networks[selectedNet];
  const plansForTab = allPlans[selectedTab] || initialPlans[0];
  const currentPlan = plansForTab[selectedPlanIdx] || plansForTab[0];
  const currentValidity = validities[selectedTab];

  const handleReview = () => {
    const cleanPhone = phone.replace(/\s+/g, '');
    if (!cleanPhone || cleanPhone.length < 10) {
      showToast?.('Please enter a valid phone number');
      return;
    }
    const balance = user?.wallet_balance ?? 0;
    if (currentPlan.p > balance) {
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
      const res = await buyData(
        {
          network: currentNet,
          phone: phone.replace(/\s+/g, ''),
          plan_size: currentPlan.s,
          price: currentPlan.p,
          validity: currentValidity,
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
        showToast?.(res?.message || 'Data purchase failed');
      }
    } catch (e) {
      setProcessing(false);
      showToast?.('Network error during data purchase');
    }
  };

  return (
    <SafeAreaView style={styles.safeArea}>
      <StatusBar barStyle="dark-content" />
      <Header title="Buy data" />

      <View style={styles.container}>
        <ScrollView contentContainerStyle={styles.scrollContent} showsVerticalScrollIndicator={false}>
          {/* Telco Selector (Brand DC Line 214) */}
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

          {/* Validity Segmented Switch (Brand DC Line 215) */}
          <View style={styles.validityTrack}>
            {validityTabs.map((tab, idx) => {
              const isSelected = selectedTab === idx;
              return (
                <TouchableOpacity
                  key={idx}
                  style={[
                    styles.validityBtn,
                    {
                      backgroundColor: isSelected ? BrandColors.white : 'transparent',
                    },
                  ]}
                  onPress={() => {
                    setSelectedTab(idx);
                    setSelectedPlanIdx(0);
                  }}
                  activeOpacity={0.8}
                >
                  <Text
                    style={[
                      styles.validityBtnText,
                      {
                        color: isSelected ? BrandColors.navy : BrandColors.steel,
                        fontFamily: isSelected ? FontFamily.semiBold : FontFamily.regular,
                      },
                    ]}
                  >
                    {tab}
                  </Text>
                </TouchableOpacity>
              );
            })}
          </View>

          {/* Plan Cards Grid (Brand DC Line 216-217) */}
          <View style={styles.plansContainer}>
            {plansForTab.map((plan, idx) => {
              const isSelected = selectedPlanIdx === idx;
              return (
                <TouchableOpacity
                  key={idx}
                  style={[
                    styles.planCard,
                    {
                      backgroundColor: isSelected ? BrandColors.mint : BrandColors.white,
                      borderColor: isSelected ? BrandColors.evergreen : BrandColors.cloud,
                    },
                  ]}
                  onPress={() => setSelectedPlanIdx(idx)}
                  activeOpacity={0.8}
                >
                  <Text style={styles.planSize}>{plan.s}</Text>
                  <Text style={styles.planPrice}>₦{plan.p.toLocaleString()}</Text>
                  <Text style={styles.planValidity}>{currentValidity}</Text>
                </TouchableOpacity>
              );
            })}
          </View>

          {/* Phone Number Input (Brand DC Line 218) */}
          <View style={styles.fieldWrap}>
            <Text style={styles.fieldLabel}>Phone number</Text>
            <TextInput
              style={styles.phoneInput}
              value={phone}
              onChangeText={setPhone}
              keyboardType="phone-pad"
              placeholder="080 0000 0000"
              placeholderTextColor={BrandColors.steel}
            />

            {/* Frequent / Saved Numbers (PRD Screen 37) */}
            {user?.phone ? (
              <ScrollView horizontal showsHorizontalScrollIndicator={false} contentContainerStyle={styles.savedPillsRow}>
                {[
                  { label: 'My Line', num: user.phone, net: 0 },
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
        </ScrollView>

        {/* Action Button (Brand DC Line 219) */}
        <View style={styles.bottomBar}>
          <TouchableOpacity style={styles.ctaBtn} onPress={handleReview} activeOpacity={0.88}>
            <Text style={styles.ctaBtnText}>
              Buy {currentPlan.s} for ₦{currentPlan.p.toLocaleString()}
            </Text>
          </TouchableOpacity>
        </View>
      </View>

      {/* Confirmation Sheet */}
      <ConfirmSheet
        visible={confirmVisible}
        onClose={() => setConfirmVisible(false)}
        onConfirm={handleConfirm}
        title="Confirm data plan"
        label={`${currentNet} ${currentPlan.s}`}
        amount={`₦${currentPlan.p.toLocaleString('en-NG', { minimumFractionDigits: 2 })}`}
        total={`₦${currentPlan.p.toLocaleString('en-NG', { minimumFractionDigits: 2 })}`}
        rows={[
          { k: 'Network', v: currentNet },
          { k: 'Phone', v: phone },
          { k: 'Validity', v: currentValidity },
          { k: 'Fee', v: '₦0.00' },
        ]}
      />

      {/* PIN Sheet */}
      <PinSheet
        visible={pinVisible}
        onClose={() => setPinVisible(false)}
        onPinComplete={handlePinComplete}
        subTitle={`Authorise ₦${currentPlan.p.toLocaleString('en-NG', { minimumFractionDigits: 2 })}`}
      />

      {/* Processing Modal */}
      <ProcessingModal visible={processing} />

      {/* Success Modal */}
      <SuccessModal
        visible={successVisible}
        status="Data sent"
        amount={`₦${currentPlan.p.toLocaleString('en-NG', { minimumFractionDigits: 2 })}`}
        line={`${currentNet} ${currentPlan.s} delivered to ${phone}.`}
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
              title: `${currentNet} ${currentPlan.s} Data`,
              amount: String(currentPlan.p),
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
    gap: 14,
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
  validityTrack: {
    flexDirection: 'row',
    backgroundColor: BrandColors.cloud,
    borderRadius: Radius.pill,
    padding: 4,
  },
  validityBtn: {
    flex: 1,
    paddingVertical: 8,
    borderRadius: Radius.pill,
    alignItems: 'center',
    justifyContent: 'center',
  },
  validityBtnText: {
    fontSize: 13,
  },
  fieldWrap: {
    gap: 6,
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
    paddingHorizontal: 14,
    justifyContent: 'center',
  },
  phoneInput: {
    fontFamily: FontFamily.regular,
    fontSize: 15,
    color: BrandColors.navy,
  },
  plansContainer: {
    gap: 8,
  },
  planCard: {
    backgroundColor: BrandColors.white,
    borderRadius: 12,
    paddingHorizontal: 16,
    paddingVertical: 14,
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    shadowColor: BrandColors.navy,
    shadowOffset: { width: 0, height: 1 },
    shadowOpacity: 0.03,
    shadowRadius: 3,
    elevation: 1,
  },
  planInfo: {
    flexDirection: 'column',
    gap: 2,
  },
  planSize: {
    fontFamily: FontFamily.semiBold,
    fontSize: 17,
    color: BrandColors.navy,
  },
  planValidity: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: BrandColors.steel,
  },
  planPrice: {
    fontFamily: FontFamily.semiBold,
    fontSize: 15,
    color: BrandColors.navy,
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
