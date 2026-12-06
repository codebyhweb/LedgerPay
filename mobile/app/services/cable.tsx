import React, { useState } from 'react';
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
import Header from '@/components/Header';
import { ConfirmSheet, PinSheet, ProcessingModal, SuccessModal } from '@/components/Sheets';
import { useAuth } from '@/context/AuthContext';
import { verifyCableSmartcard, payCableSubscription } from '@/services/api';

export default function CableScreen() {
  const router = useRouter();
  const { user, token, showToast, refreshUser } = useAuth();

  const providers = ['DStv', 'GOtv', 'StarTimes'];

  // Packages list matching Brand DC lines 769
  const allPackages = [
    // DStv
    [
      { s: 'Padi', p: 4400 },
      { s: 'Yanga', p: 6000 },
      { s: 'Compact', p: 19000 },
      { s: 'Compact Plus', p: 30000 },
    ],
    // GOtv
    [
      { s: 'Smallie', p: 1900 },
      { s: 'Jinja', p: 3900 },
      { s: 'Jolli', p: 5800 },
      { s: 'Max', p: 8500 },
    ],
    // StarTimes
    [
      { s: 'Nova', p: 1900 },
      { s: 'Basic', p: 3700 },
      { s: 'Smart', p: 4700 },
      { s: 'Classic', p: 5500 },
    ],
  ];

  const [selectedProvIdx, setSelectedProvIdx] = useState(0);
  const [smartcard, setSmartcard] = useState('');
  const [customerName, setCustomerName] = useState('');
  const [resolving, setResolving] = useState(false);
  const [selectedPkgIdx, setSelectedPkgIdx] = useState(2); // default Compact

  // Sheets
  const [confirmVisible, setConfirmVisible] = useState(false);
  const [pinVisible, setPinVisible] = useState(false);
  const [processing, setProcessing] = useState(false);
  const [successVisible, setSuccessVisible] = useState(false);
  const [refCode, setRefCode] = useState('');

  const currentProvider = providers[selectedProvIdx];
  const packagesForProv = allPackages[selectedProvIdx];
  const currentPkg = packagesForProv[selectedPkgIdx] || packagesForProv[0];
  const fee = 100;
  const total = currentPkg.p + fee;

  const handleSmartcardChange = async (val: string) => {
    setSmartcard(val);
    const clean = val.replace(/\s+/g, '');
    if (clean.length >= 8) {
      setResolving(true);
      try {
        const res = await verifyCableSmartcard(currentProvider, clean);
        if (res?.success && res.data) {
          setCustomerName(res.data.customer_name);
        }
      } catch (e) {}
      setResolving(false);
    }
  };

  const handleReview = () => {
    const clean = smartcard.replace(/\s+/g, '');
    if (!clean || clean.length < 8) {
      showToast?.('Please enter a valid smartcard/IUC number');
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
      const res = await payCableSubscription(
        {
          provider: currentProvider,
          smartcard: smartcard.replace(/\s+/g, ''),
          package_name: currentPkg.s,
          price: currentPkg.p,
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
        showToast?.(res?.message || 'Payment failed');
      }
    } catch (e) {
      setProcessing(false);
      showToast?.('Network error during cable payment');
    }
  };

  return (
    <SafeAreaView style={styles.safeArea}>
      <StatusBar barStyle="dark-content" />
      <Header title="Cable TV" />

      <View style={styles.container}>
        <ScrollView contentContainerStyle={styles.scrollContent} showsVerticalScrollIndicator={false}>
          {/* Provider Buttons (Brand DC Line 236) */}
          <View style={styles.providerGrid}>
            {providers.map((prov, idx) => {
              const isSelected = selectedProvIdx === idx;
              return (
                <TouchableOpacity
                  key={idx}
                  style={[
                    styles.provBtn,
                    {
                      backgroundColor: isSelected ? BrandColors.navy : BrandColors.white,
                    },
                  ]}
                  onPress={() => {
                    setSelectedProvIdx(idx);
                    setSelectedPkgIdx(0);
                    if (smartcard.length >= 8) {
                      handleSmartcardChange(smartcard);
                    }
                  }}
                  activeOpacity={0.8}
                >
                  <Text
                    style={[
                      styles.provBtnText,
                      {
                        color: isSelected ? BrandColors.white : BrandColors.navy,
                      },
                    ]}
                  >
                    {prov}
                  </Text>
                </TouchableOpacity>
              );
            })}
          </View>

          {/* Smartcard Input (Brand DC Line 237) */}
          <View style={styles.fieldWrap}>
            <Text style={styles.fieldLabel}>Smartcard / IUC number</Text>
            <TextInput
              style={styles.textInput}
              value={smartcard}
              onChangeText={handleSmartcardChange}
              keyboardType="numeric"
              placeholder="Enter IUC or smartcard number"
              placeholderTextColor={BrandColors.steel}
            />

            {resolving ? (
              <View style={styles.resolvingRow}>
                <ActivityIndicator size="small" color={BrandColors.evergreen} />
                <Text style={styles.resolvingText}>Verifying IUC number...</Text>
              </View>
            ) : customerName ? (
              <View style={styles.verifiedBox}>
                <Text style={styles.customerName}>{customerName}</Text>
              </View>
            ) : null}
          </View>

          {/* Package Selection (Brand DC Line 238) */}
          <View style={styles.fieldWrap}>
            <Text style={styles.fieldLabel}>Choose bouquet</Text>
            <View style={styles.packagesContainer}>
              {packagesForProv.map((pkg, idx) => {
                const isSelected = selectedPkgIdx === idx;
                return (
                  <TouchableOpacity
                    key={idx}
                    style={[
                      styles.pkgRow,
                      {
                        backgroundColor: isSelected ? BrandColors.mint : BrandColors.white,
                        borderColor: isSelected ? BrandColors.evergreen : BrandColors.cloud,
                      },
                    ]}
                    onPress={() => setSelectedPkgIdx(idx)}
                    activeOpacity={0.8}
                  >
                    <Text style={styles.pkgName}>{pkg.s}</Text>
                    <Text style={styles.pkgPrice}>₦{pkg.p.toLocaleString()}/mo</Text>
                  </TouchableOpacity>
                );
              })}
            </View>
          </View>
        </ScrollView>

        {/* Action Button (Brand DC Line 239) */}
        <View style={styles.bottomBar}>
          <TouchableOpacity style={styles.ctaBtn} onPress={handleReview} activeOpacity={0.88}>
            <Text style={styles.ctaBtnText}>
              Pay ₦{currentPkg.p.toLocaleString()}
            </Text>
          </TouchableOpacity>
        </View>
      </View>

      {/* Confirmation Sheet */}
      <ConfirmSheet
        visible={confirmVisible}
        onClose={() => setConfirmVisible(false)}
        onConfirm={handleConfirm}
        title="Confirm subscription"
        label={`${currentProvider} ${currentPkg.s}`}
        amount={`₦${currentPkg.p.toLocaleString('en-NG', { minimumFractionDigits: 2 })}`}
        total={`₦${total.toLocaleString('en-NG', { minimumFractionDigits: 2 })}`}
        rows={[
          { k: 'Provider', v: currentProvider },
          { k: 'IUC', v: smartcard },
          { k: 'Customer', v: customerName || 'Verified Account' },
          { k: 'Package', v: currentPkg.s },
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
        status="Subscribed"
        amount={`₦${currentPkg.p.toLocaleString('en-NG', { minimumFractionDigits: 2 })}`}
        line={`${currentProvider} ${currentPkg.s} active for ${smartcard}.`}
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
              title: `${currentProvider} ${currentPkg.s}`,
              amount: String(currentPkg.p),
              status: 'successful',
              recipient_name: customerName,
              recipient_bank: currentProvider,
              recipient_account: smartcard,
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
  providerGrid: {
    flexDirection: 'row',
    gap: 8,
  },
  provBtn: {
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
  provBtnText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 14,
  },
  fieldWrap: {
    gap: 8,
  },
  fieldLabel: {
    fontFamily: FontFamily.semiBold,
    fontSize: 13,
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
    letterSpacing: 0.5,
  },
  verifiedBox: {
    backgroundColor: BrandColors.successBg,
    borderRadius: 8,
    padding: 10,
    marginTop: 2,
  },
  customerName: {
    fontFamily: FontFamily.semiBold,
    fontSize: 13,
    color: BrandColors.evergreen,
  },
  resolvingRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 8,
    marginTop: 4,
  },
  resolvingText: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: BrandColors.steel,
  },
  packagesContainer: {
    gap: 8,
  },
  pkgRow: {
    height: 52,
    borderWidth: 1,
    borderRadius: 12,
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    paddingHorizontal: 16,
  },
  pkgName: {
    fontFamily: FontFamily.medium,
    fontSize: 14,
    color: BrandColors.navy,
  },
  pkgPrice: {
    fontFamily: FontFamily.bold,
    fontSize: 14,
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
});
