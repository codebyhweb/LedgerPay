import React, { useState } from 'react';
import {
  StyleSheet,
  ScrollView,
  View,
  Text,
  TouchableOpacity,
  SafeAreaView,
  StatusBar,
  ActivityIndicator,
} from 'react-native';
import { BrandColors, FontFamily, Radius } from '@/constants/theme';
import Header from '@/components/Header';
import { useAuth } from '@/context/AuthContext';
import { upgradeKycTier } from '@/services/api';

export default function VerificationScreen() {
  const { user, token, showToast, refreshUser } = useAuth();
  const [submitting, setSubmitting] = useState(false);

  const currentTier = user?.kyc_tier ?? 2;

  const tiers = [
    {
      tierNum: 1,
      t: 'Tier 1',
      r: 'Phone and BVN',
      l: '₦50,000 daily',
      s: currentTier >= 1 ? 'Done' : 'Not started',
      bg: currentTier >= 1 ? '#E3F7EE' : BrandColors.mist,
      c: currentTier >= 1 ? BrandColors.evergreen : BrandColors.steel,
    },
    {
      tierNum: 2,
      t: 'Tier 2',
      r: 'NIN and selfie',
      l: '₦500,000 daily',
      s: currentTier >= 2 ? 'Done' : 'Not started',
      bg: currentTier >= 2 ? '#E3F7EE' : BrandColors.mist,
      c: currentTier >= 2 ? BrandColors.evergreen : BrandColors.steel,
    },
    {
      tierNum: 3,
      t: 'Tier 3',
      r: 'Proof of address',
      l: '₦5,000,000 daily',
      s: currentTier >= 3 ? 'Done' : 'In review',
      bg: currentTier >= 3 ? '#E3F7EE' : '#FDF1DC',
      c: currentTier >= 3 ? BrandColors.evergreen : '#9A5B00',
    },
  ];

  const handleUpgrade = async () => {
    if (currentTier >= 3) {
      showToast?.('You are already at the highest tier!');
      return;
    }
    setSubmitting(true);
    try {
      const res = await upgradeKycTier(token);
      if (res?.success) {
        showToast?.(res.message || 'Proof of address submitted and verified!');
        await refreshUser?.();
      } else {
        showToast?.(res?.message || 'Verification upgrade failed');
      }
    } catch (err) {
      showToast?.('Error upgrading tier');
    } finally {
      setSubmitting(false);
    }
  };

  return (
    <SafeAreaView style={styles.safeArea}>
      <StatusBar barStyle="dark-content" />
      <Header title="Verification" />

      <View style={styles.container}>
        <ScrollView contentContainerStyle={styles.scrollContent} showsVerticalScrollIndicator={false}>
          {tiers.map((tier, idx) => (
            <View key={idx} style={styles.tierCard}>
              <View style={styles.tierInfo}>
                <Text style={styles.tierTitle}>{tier.t}</Text>
                <Text style={styles.tierReq}>{tier.r}</Text>
                <Text style={styles.tierLimit}>{tier.l}</Text>
              </View>

              <View style={[styles.statusBadge, { backgroundColor: tier.bg }]}>
                <Text style={[styles.statusBadgeText, { color: tier.c }]}>{tier.s}</Text>
              </View>
            </View>
          ))}
        </ScrollView>

        <View style={styles.bottomBar}>
          <TouchableOpacity
            style={[styles.upgradeBtn, currentTier >= 3 && styles.upgradeBtnDisabled]}
            onPress={handleUpgrade}
            disabled={submitting || currentTier >= 3}
            activeOpacity={0.88}
          >
            {submitting ? (
              <ActivityIndicator color={BrandColors.white} />
            ) : (
              <Text style={styles.upgradeBtnText}>
                {currentTier >= 3 ? 'Highest Tier Active' : 'Upgrade to Tier 3'}
              </Text>
            )}
          </TouchableOpacity>
        </View>
      </View>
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
    paddingBottom: 24,
    gap: 12,
  },
  tierCard: {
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
  tierInfo: {
    flexDirection: 'column',
    gap: 3,
  },
  tierTitle: {
    fontFamily: FontFamily.semiBold,
    fontSize: 15,
    color: BrandColors.navy,
  },
  tierReq: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: BrandColors.slate,
  },
  tierLimit: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: BrandColors.steel,
  },
  statusBadge: {
    borderRadius: Radius.pill,
    paddingHorizontal: 12,
    paddingVertical: 5,
  },
  statusBadgeText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 12,
  },
  bottomBar: {
    paddingHorizontal: 20,
    paddingBottom: 24,
  },
  upgradeBtn: {
    height: 52,
    borderRadius: Radius.pill,
    backgroundColor: BrandColors.navy,
    alignItems: 'center',
    justifyContent: 'center',
  },
  upgradeBtnDisabled: {
    backgroundColor: BrandColors.steel,
  },
  upgradeBtnText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 15,
    color: BrandColors.white,
  },
});
