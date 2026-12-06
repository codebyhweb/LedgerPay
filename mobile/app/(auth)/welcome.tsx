import React from 'react';
import { StyleSheet, View, Text, TouchableOpacity, SafeAreaView, StatusBar, Platform } from 'react-native';
import { useRouter } from 'expo-router';
import { SymbolView } from 'expo-symbols';
import { BrandColors, FontFamily, Radius } from '@/constants/theme';

export default function WelcomeScreen() {
  const router = useRouter();

  return (
    <SafeAreaView style={styles.safeArea}>
      <StatusBar barStyle="light-content" />
      
      {/* Brand Hero Graphic */}
      <View style={styles.heroSection}>
        <View style={styles.brandBarsWrap}>
          <View style={[styles.brandBar, { width: 140, backgroundColor: BrandColors.white }]} />
          <View style={[styles.brandBar, { width: 190, backgroundColor: BrandColors.navy700 }]} />
          <View style={[styles.brandBar, { width: 110, backgroundColor: BrandColors.mint }]} />
        </View>

        <View style={styles.logoRow}>
          <View style={styles.logoIcon}>
            <View style={[styles.logoBand, { width: 28, backgroundColor: '#FFFFFF' }]} />
            <View style={[styles.logoBand, { width: 34, backgroundColor: '#FFFFFF' }]} />
            <View style={[styles.logoBand, { width: 22, backgroundColor: BrandColors.mint }]} />
          </View>
          <Text style={styles.logoText}>ledgerpay</Text>
        </View>

        <Text style={styles.heroTagline}>Pay it. Plan it. Keep it.</Text>
      </View>

      {/* Main Content Card */}
      <View style={styles.contentSection}>
        <View style={styles.introHeader}>
          <Text style={styles.title}>Smart fintech for everyday life</Text>
          <Text style={styles.subtitle}>
            Experience rapid transfers, zero-stress bill payments, and smart digital banking made for Nigeria.
          </Text>
        </View>

        {/* Feature Highlights */}
        <View style={styles.featuresList}>
          <View style={styles.featureItem}>
            <View style={[styles.featureIconWrap, { backgroundColor: BrandColors.successBg }]}>
              <SymbolView
                name={{ ios: 'bolt.fill', android: 'bolt', web: 'bolt' } as any}
                size={18}
                tintColor={BrandColors.evergreen}
              />
            </View>
            <View style={styles.featureTextWrap}>
              <Text style={styles.featureTitle}>Instant Transfers</Text>
              <Text style={styles.featureDesc}>Fast NGN settlements to all Nigerian banks 24/7.</Text>
            </View>
          </View>

          <View style={styles.featureItem}>
            <View style={[styles.featureIconWrap, { backgroundColor: '#E0F2FE' }]}>
              <SymbolView
                name={{ ios: 'receipt.fill', android: 'receipt_long', web: 'receipt_long' } as any}
                size={18}
                tintColor="#0369A1"
              />
            </View>
            <View style={styles.featureTextWrap}>
              <Text style={styles.featureTitle}>Bills & Subscriptions</Text>
              <Text style={styles.featureDesc}>Airtime, data, electricity tokens and cable TV in seconds.</Text>
            </View>
          </View>

          <View style={styles.featureItem}>
            <View style={[styles.featureIconWrap, { backgroundColor: BrandColors.mist }]}>
              <SymbolView
                name={{ ios: 'shield.checkerboard', android: 'verified_user', web: 'verified_user' } as any}
                size={18}
                tintColor={BrandColors.navy}
              />
            </View>
            <View style={styles.featureTextWrap}>
              <Text style={styles.featureTitle}>Bank-Grade Security</Text>
              <Text style={styles.featureDesc}>Strict encryption, transaction PIN and biometric protection.</Text>
            </View>
          </View>
        </View>

        {/* Actions */}
        <View style={styles.actionsWrap}>
          <TouchableOpacity
            style={styles.btnPrimary}
            activeOpacity={0.88}
            onPress={() => router.push('/(auth)/register')}
          >
            <Text style={styles.btnPrimaryText}>Create an account</Text>
          </TouchableOpacity>

          <TouchableOpacity
            style={styles.btnSecondary}
            activeOpacity={0.7}
            onPress={() => router.push('/(auth)/login')}
            hitSlop={{ top: 12, bottom: 12, left: 16, right: 16 }}
          >
            <Text style={styles.btnSecondaryText}>I already have an account</Text>
          </TouchableOpacity>
        </View>
      </View>
    </SafeAreaView>
  );
}

const styles = StyleSheet.create({
  safeArea: {
    flex: 1,
    backgroundColor: BrandColors.navy,
  },
  heroSection: {
    backgroundColor: BrandColors.navy,
    paddingTop: Platform.OS === 'ios' ? 28 : 24,
    paddingBottom: 32,
    paddingHorizontal: 24,
    position: 'relative',
    overflow: 'hidden',
  },
  brandBarsWrap: {
    position: 'absolute',
    right: -24,
    top: 24,
    gap: 8,
    alignItems: 'flex-end',
  },
  brandBar: {
    height: 14,
    borderTopLeftRadius: 7,
    borderBottomLeftRadius: 7,
  },
  logoRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 12,
  },
  logoIcon: {
    gap: 4,
    width: 34,
  },
  logoBand: {
    height: 6,
    borderTopRightRadius: 3,
    borderBottomRightRadius: 3,
  },
  logoText: {
    color: '#FFFFFF',
    fontSize: 34,
    fontFamily: FontFamily.bold,
    letterSpacing: -1,
  },
  heroTagline: {
    color: BrandColors.fog,
    fontSize: 15,
    fontFamily: FontFamily.regular,
    marginTop: 8,
  },
  contentSection: {
    flex: 1,
    backgroundColor: '#FFFFFF',
    borderTopLeftRadius: 32,
    borderTopRightRadius: 32,
    paddingHorizontal: 24,
    paddingTop: 28,
    paddingBottom: 24,
    justifyContent: 'space-between',
  },
  introHeader: {
    gap: 6,
  },
  title: {
    fontSize: 26,
    fontFamily: FontFamily.bold,
    color: BrandColors.navy,
    letterSpacing: -0.6,
  },
  subtitle: {
    fontSize: 14,
    fontFamily: FontFamily.regular,
    color: BrandColors.slate,
    lineHeight: 21,
  },
  featuresList: {
    gap: 16,
    marginVertical: 14,
  },
  featureItem: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 14,
  },
  featureIconWrap: {
    width: 42,
    height: 42,
    borderRadius: 21,
    alignItems: 'center',
    justifyContent: 'center',
  },
  featureTextWrap: {
    flex: 1,
    gap: 2,
  },
  featureTitle: {
    fontSize: 15,
    fontFamily: FontFamily.semiBold,
    color: BrandColors.navy,
  },
  featureDesc: {
    fontSize: 12,
    fontFamily: FontFamily.regular,
    color: BrandColors.steel,
  },
  actionsWrap: {
    gap: 10,
    marginTop: 8,
  },
  btnPrimary: {
    height: 52,
    backgroundColor: BrandColors.navy,
    borderRadius: Radius.pill,
    alignItems: 'center',
    justifyContent: 'center',
  },
  btnPrimaryText: {
    color: '#FFFFFF',
    fontSize: 16,
    fontFamily: FontFamily.semiBold,
  },
  btnSecondary: {
    height: 48,
    alignItems: 'center',
    justifyContent: 'center',
  },
  btnSecondaryText: {
    color: BrandColors.navy,
    fontSize: 15,
    fontFamily: FontFamily.semiBold,
  },
});
