import React from 'react';
import { StyleSheet, Text, View, Animated, Platform } from 'react-native';
import { SymbolView } from 'expo-symbols';
import { BrandColors, FontFamily } from '@/constants/theme';

interface ToastProps {
  message: string;
  type?: 'success' | 'error' | 'info';
  visible: boolean;
}

export function Toast({ message, type = 'success', visible }: ToastProps) {
  if (!visible || !message) return null;

  const isError = type === 'error';

  return (
    <View style={styles.toastContainer} pointerEvents="none">
      <View style={[styles.toastPill, isError && styles.errorPill]}>
        <View style={styles.iconWrap}>
          <SymbolView
            name={{
              ios: isError ? 'exclamationmark.circle.fill' : 'checkmark.circle.fill',
              android: isError ? 'error' : 'check_circle',
              web: isError ? 'error' : 'check_circle',
            } as any}
            size={18}
            tintColor={isError ? '#F29A90' : BrandColors.mint}
          />
        </View>
        <Text style={styles.toastText} numberOfLines={2}>
          {message}
        </Text>
      </View>
    </View>
  );
}

const styles = StyleSheet.create({
  toastContainer: {
    position: 'absolute',
    left: 20,
    right: 20,
    top: Platform.OS === 'ios' ? 54 : 36,
    zIndex: 9999,
    alignItems: 'center',
    justifyContent: 'center',
  },
  toastPill: {
    backgroundColor: BrandColors.navy,
    borderRadius: 14,
    paddingVertical: 12,
    paddingHorizontal: 16,
    flexDirection: 'row',
    alignItems: 'center',
    gap: 10,
    width: '100%',
    maxWidth: 420,
    shadowColor: BrandColors.navy,
    shadowOffset: { width: 0, height: 8 },
    shadowOpacity: 0.3,
    shadowRadius: 20,
    elevation: 10,
    borderWidth: 1,
    borderColor: 'rgba(255,255,255,0.08)',
  },
  errorPill: {
    backgroundColor: '#1E1215',
    borderColor: 'rgba(192, 54, 44, 0.3)',
  },
  iconWrap: {
    width: 20,
    height: 20,
    alignItems: 'center',
    justifyContent: 'center',
  },
  toastText: {
    color: '#FFFFFF',
    fontSize: 13,
    fontFamily: FontFamily.medium,
    flex: 1,
    letterSpacing: -0.1,
  },
});
