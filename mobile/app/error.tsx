import React from 'react';
import {
  StyleSheet,
  View,
  Text,
  TouchableOpacity,
  SafeAreaView,
  StatusBar,
} from 'react-native';
import { useRouter } from 'expo-router';
import { BrandColors, FontFamily, Radius } from '@/constants/theme';
import Header from '@/components/Header';

export default function ErrorScreen() {
  const router = useRouter();

  const handleRetry = () => {
    if (router.canGoBack()) {
      router.back();
    } else {
      router.replace('/(tabs)');
    }
  };

  return (
    <SafeAreaView style={styles.safeArea}>
      <StatusBar barStyle="dark-content" />
      <Header title="" />

      <View style={styles.container}>
        <View style={styles.centerBox}>
          {/* Decorative Tri-color Error Graphic (Brand DC Line 474) */}
          <View style={styles.errorGraphic}>
            <View style={[styles.band, { width: 120, backgroundColor: BrandColors.navy }]} />
            <View style={[styles.band, { width: 160, backgroundColor: BrandColors.navy, marginVertical: 6 }]} />
            <View style={[styles.band, { width: 60, backgroundColor: BrandColors.error }]} />
          </View>

          <Text style={styles.title}>Something went wrong</Text>
          <Text style={styles.desc}>
            We couldn’t load this page. Your money is safe and no payment was made.
          </Text>

          <View style={styles.codePill}>
            <Text style={styles.codeText}>Error 502 · ERR-4F7K2Q</Text>
          </View>
        </View>

        <View style={styles.bottomBar}>
          <TouchableOpacity style={styles.retryBtn} onPress={handleRetry} activeOpacity={0.88}>
            <Text style={styles.retryBtnText}>Try again</Text>
          </TouchableOpacity>

          <TouchableOpacity
            style={styles.supportBtn}
            onPress={() => router.push('/help')}
            activeOpacity={0.8}
          >
            <Text style={styles.supportBtnText}>Contact support</Text>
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
    paddingHorizontal: 20,
    justifyContent: 'space-between',
    paddingBottom: 24,
  },
  centerBox: {
    flex: 1,
    alignItems: 'center',
    justifyContent: 'center',
    gap: 14,
  },
  errorGraphic: {
    alignItems: 'flex-start',
    width: 170,
    marginBottom: 10,
  },
  band: {
    height: 18,
    borderTopRightRadius: 9,
    borderBottomRightRadius: 9,
  },
  title: {
    fontFamily: FontFamily.semiBold,
    fontSize: 24,
    color: BrandColors.navy,
    letterSpacing: -0.3,
    textAlign: 'center',
  },
  desc: {
    fontFamily: FontFamily.regular,
    fontSize: 15,
    color: BrandColors.slate,
    textAlign: 'center',
    lineHeight: 22,
    maxWidth: 300,
  },
  codePill: {
    backgroundColor: BrandColors.white,
    borderRadius: Radius.pill,
    paddingHorizontal: 14,
    paddingVertical: 6,
    shadowColor: BrandColors.navy,
    shadowOffset: { width: 0, height: 1 },
    shadowOpacity: 0.04,
    shadowRadius: 3,
    elevation: 1,
  },
  codeText: {
    fontFamily: 'SpaceMono',
    fontSize: 12,
    color: BrandColors.steel,
  },
  bottomBar: {
    gap: 10,
  },
  retryBtn: {
    height: 52,
    borderRadius: Radius.pill,
    backgroundColor: BrandColors.navy,
    alignItems: 'center',
    justifyContent: 'center',
  },
  retryBtnText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 15,
    color: BrandColors.white,
  },
  supportBtn: {
    height: 48,
    alignItems: 'center',
    justifyContent: 'center',
  },
  supportBtnText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 15,
    color: BrandColors.navy,
  },
});
