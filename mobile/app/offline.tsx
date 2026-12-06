import React, { useState } from 'react';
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
import { SymbolView } from 'expo-symbols';
import Header from '@/components/Header';
import { useAuth } from '@/context/AuthContext';

export default function OfflineScreen() {
  const router = useRouter();
  const { showToast } = useAuth();
  const [tryCount, setTryCount] = useState(0);

  const handleRetry = () => {
    setTryCount((c) => c + 1);
    showToast?.('Checking connection…');
  };

  const handleUssd = () => {
    showToast?.('USSD funding codes to be confirmed');
  };

  return (
    <SafeAreaView style={styles.safeArea}>
      <StatusBar barStyle="dark-content" />
      <Header title="" />

      <View style={styles.container}>
        <View style={styles.centerBox}>
          {/* Wifi-off Circle Icon (Brand DC Line 487) */}
          <View style={styles.iconCircle}>
            <SymbolView
              name={{ ios: 'wifi.slash', android: 'signal_wifi_off', web: 'signal_wifi_off' } as any}
              size={36}
              tintColor={BrandColors.steel}
            />
          </View>

          {/* Decorative Tri-color Graphic (Brand DC Line 488) */}
          <View style={styles.graphicBox}>
            <View style={[styles.band, { width: 100, backgroundColor: BrandColors.navy }]} />
            <View style={[styles.band, { width: 140, backgroundColor: BrandColors.fog, marginVertical: 6 }]} />
            <View style={[styles.band, { width: 60, backgroundColor: BrandColors.fog }]} />
          </View>

          <Text style={styles.title}>You’re offline</Text>
          <Text style={styles.desc}>
            Check your data or Wi-Fi. Your balance and receipts are saved and will refresh when you’re back.
          </Text>
        </View>

        <View style={styles.bottomBar}>
          <TouchableOpacity style={styles.retryBtn} onPress={handleRetry} activeOpacity={0.88}>
            <Text style={styles.retryBtnText}>
              {tryCount > 0 ? 'Still offline — try again' : 'Try again'}
            </Text>
          </TouchableOpacity>

          <TouchableOpacity style={styles.ussdBtn} onPress={handleUssd} activeOpacity={0.8}>
            <SymbolView
              name={{ ios: 'number', android: 'tag', web: 'tag' } as any}
              size={16}
              tintColor={BrandColors.navy}
            />
            <Text style={styles.ussdBtnText}>Fund with USSD instead</Text>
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
    gap: 16,
  },
  iconCircle: {
    width: 76,
    height: 76,
    borderRadius: 38,
    backgroundColor: BrandColors.white,
    alignItems: 'center',
    justifyContent: 'center',
    shadowColor: BrandColors.navy,
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.05,
    shadowRadius: 6,
    elevation: 2,
  },
  graphicBox: {
    alignItems: 'flex-start',
    width: 150,
  },
  band: {
    height: 12,
    borderTopRightRadius: 6,
    borderBottomRightRadius: 6,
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
  ussdBtn: {
    height: 48,
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'center',
    gap: 6,
  },
  ussdBtnText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 15,
    color: BrandColors.navy,
  },
});
