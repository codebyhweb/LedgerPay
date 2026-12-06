import React, { useState } from 'react';
import {
  StyleSheet,
  View,
  Text,
  TouchableOpacity,
  SafeAreaView,
  ActivityIndicator,
  Platform,
} from 'react-native';
import { useRouter } from 'expo-router';
import { SymbolView } from 'expo-symbols';
import { BrandColors, FontFamily, Radius } from '@/constants/theme';
import { useAuth } from '@/context/AuthContext';

export default function PinScreen() {
  const router = useRouter();
  const { setupPin, isLoading, showToast } = useAuth();

  const [pin, setPin] = useState('');
  const [pinConfirm, setPinConfirm] = useState('');
  const [isConfirming, setIsConfirming] = useState(false);

  const handleKeyPress = (digit: string) => {
    if (isLoading) return;

    if (digit === 'del') {
      if (isConfirming) {
        setPinConfirm((prev) => prev.slice(0, -1));
      } else {
        setPin((prev) => prev.slice(0, -1));
      }
      return;
    }

    if (!isConfirming) {
      if (pin.length < 4) {
        const nextPin = pin + digit;
        setPin(nextPin);
        if (nextPin.length === 4) {
          if (nextPin === '0000') {
            showToast('PIN is too weak. Please avoid 0000.', 'error');
            setPin('');
            return;
          }
          setTimeout(() => {
            setIsConfirming(true);
          }, 200);
        }
      }
    } else {
      if (pinConfirm.length < 4) {
        const nextConfirm = pinConfirm + digit;
        setPinConfirm(nextConfirm);
        if (nextConfirm.length === 4) {
          if (nextConfirm !== pin) {
            showToast('PINs do not match. Please try again.', 'error');
            setTimeout(() => {
              setPin('');
              setPinConfirm('');
              setIsConfirming(false);
            }, 300);
            return;
          }
          submitPin(pin);
        }
      }
    }
  };

  const submitPin = async (finalPin: string) => {
    const res = await setupPin(finalPin);
    if (res.success) {
      router.replace('/(tabs)');
    } else {
      setPin('');
      setPinConfirm('');
      setIsConfirming(false);
    }
  };

  const currentDisplayPin = isConfirming ? pinConfirm : pin;

  return (
    <SafeAreaView style={styles.safeArea}>
      <View style={styles.container}>
        {/* Top Section */}
        <View style={styles.topSection}>
          {/* Top Header */}
          <View style={styles.topBar}>
            <TouchableOpacity
              style={styles.backBtn}
              onPress={() => {
                if (isConfirming) {
                  setIsConfirming(false);
                  setPinConfirm('');
                } else if (router.canGoBack()) {
                  router.back();
                } else {
                  router.replace('/(auth)/onboard');
                }
              }}
              hitSlop={{ top: 12, bottom: 12, left: 12, right: 12 }}
            >
              <SymbolView
                name={{ ios: 'arrow.left', android: 'arrow_back', web: 'arrow_back' } as any}
                size={20}
                tintColor={BrandColors.navy}
              />
            </TouchableOpacity>
            <Text style={styles.stepTitle}>Security Setup</Text>
          </View>

          {/* Heading */}
          <View style={styles.titleWrap}>
            <Text style={styles.title}>
              {isConfirming ? 'Confirm your transaction PIN' : 'Create your transaction PIN'}
            </Text>
            <Text style={styles.subtitle}>
              {isConfirming
                ? 'Re-enter the 4 digits to confirm your security PIN.'
                : "You'll use it to authorize every transfer, bill payment and withdrawal."}
            </Text>
          </View>

          {/* 4 Pin Dot Indicators */}
          <View style={styles.dotsWrap}>
            {[0, 1, 2, 3].map((index) => {
              const isFilled = index < currentDisplayPin.length;
              return (
                <View
                  key={index}
                  style={[
                    styles.dot,
                    isFilled && styles.dotFilled,
                  ]}
                />
              );
            })}
          </View>

          <Text style={styles.hintText}>
            {isConfirming ? 'Both PINs must match' : 'Avoid birthdays and repeated digits.'}
          </Text>

          {isLoading && (
            <View style={styles.loadingWrap}>
              <ActivityIndicator color={BrandColors.navy} />
              <Text style={styles.loadingText}>Securing account...</Text>
            </View>
          )}
        </View>

        {/* Custom Numeric Keypad */}
        <View style={styles.keypad}>
          {[['1', '2', '3'], ['4', '5', '6'], ['7', '8', '9'], ['', '0', 'del']].map(
            (row, rIdx) => (
              <View key={rIdx} style={styles.keypadRow}>
                {row.map((key, kIdx) => {
                  if (key === '') {
                    return <View key={kIdx} style={styles.keyEmpty} />;
                  }

                  if (key === 'del') {
                    return (
                      <TouchableOpacity
                        key={kIdx}
                        style={styles.keyBtn}
                        activeOpacity={0.6}
                        onPress={() => handleKeyPress('del')}
                      >
                        <SymbolView
                          name={{ ios: 'delete.left.fill', android: 'backspace', web: 'backspace' } as any}
                          size={22}
                          tintColor={BrandColors.navy}
                        />
                      </TouchableOpacity>
                    );
                  }

                  return (
                    <TouchableOpacity
                      key={kIdx}
                      style={styles.keyBtn}
                      activeOpacity={0.6}
                      onPress={() => handleKeyPress(key)}
                    >
                      <Text style={styles.keyText}>{key}</Text>
                    </TouchableOpacity>
                  );
                })}
              </View>
            )
          )}
        </View>
      </View>
    </SafeAreaView>
  );
}

const styles = StyleSheet.create({
  safeArea: {
    flex: 1,
    backgroundColor: '#FFFFFF',
  },
  container: {
    flex: 1,
    paddingHorizontal: 24,
    paddingTop: 16,
    paddingBottom: Platform.OS === 'ios' ? 24 : 32,
    justifyContent: 'space-between',
  },
  topSection: {
    flex: 1,
  },
  topBar: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    marginBottom: 20,
  },
  backBtn: {
    width: 42,
    height: 42,
    borderRadius: 21,
    backgroundColor: BrandColors.mist,
    alignItems: 'center',
    justifyContent: 'center',
  },
  stepTitle: {
    fontSize: 13,
    fontFamily: FontFamily.semiBold,
    color: BrandColors.steel,
  },
  titleWrap: {
    alignItems: 'center',
    marginBottom: 24,
  },
  title: {
    fontSize: 24,
    fontFamily: FontFamily.bold,
    color: BrandColors.navy,
    letterSpacing: -0.5,
    textAlign: 'center',
    lineHeight: 32,
  },
  subtitle: {
    fontSize: 14,
    fontFamily: FontFamily.regular,
    color: BrandColors.slate,
    lineHeight: 21,
    textAlign: 'center',
    maxWidth: 300,
    marginTop: 6,
  },
  dotsWrap: {
    flexDirection: 'row',
    justifyContent: 'center',
    gap: 18,
    marginVertical: 20,
  },
  dot: {
    width: 18,
    height: 18,
    borderRadius: 9,
    borderWidth: 2,
    borderColor: BrandColors.navy,
    backgroundColor: 'transparent',
  },
  dotFilled: {
    backgroundColor: BrandColors.navy,
  },
  hintText: {
    fontSize: 13,
    fontFamily: FontFamily.regular,
    color: BrandColors.steel,
    textAlign: 'center',
    marginTop: 4,
  },
  loadingWrap: {
    flexDirection: 'row',
    gap: 8,
    alignItems: 'center',
    justifyContent: 'center',
    marginTop: 12,
  },
  loadingText: {
    fontSize: 13,
    fontFamily: FontFamily.medium,
    color: BrandColors.navy,
  },
  keypad: {
    gap: 10,
    paddingTop: 16,
  },
  keypadRow: {
    flexDirection: 'row',
    gap: 10,
    justifyContent: 'center',
  },
  keyBtn: {
    flex: 1,
    height: 56,
    borderRadius: 14,
    backgroundColor: BrandColors.mist,
    alignItems: 'center',
    justifyContent: 'center',
  },
  keyEmpty: {
    flex: 1,
    height: 56,
  },
  keyText: {
    fontSize: 24,
    fontFamily: FontFamily.semiBold,
    color: BrandColors.navy,
  },
});
