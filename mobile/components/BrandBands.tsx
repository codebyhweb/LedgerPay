import React from 'react';
import { StyleSheet, View, ViewStyle } from 'react-native';
import { BrandColors } from '@/constants/theme';

interface BrandBandsProps {
  style?: ViewStyle;
  variant?: 'light' | 'dark' | 'mint';
  align?: 'left' | 'right';
  bandHeight?: number;
}

export default function BrandBands({
  style,
  variant = 'dark',
  align = 'right',
  bandHeight = 12,
}: BrandBandsProps) {
  const isRight = align === 'right';

  // Choose stripe colors based on variant
  let c1 = '#1E2D47';
  let c2 = '#1E2D47';
  let c3 = '#A7F3D0';

  if (variant === 'light') {
    c1 = '#E6EBF0';
    c2 = '#C9D1DC';
    c3 = '#0E7A5A';
  } else if (variant === 'mint') {
    c1 = BrandColors.white;
    c2 = '#1E2D47';
    c3 = BrandColors.mint;
  }

  const borderStyle = isRight
    ? { borderTopLeftRadius: bandHeight / 2, borderBottomLeftRadius: bandHeight / 2 }
    : { borderTopRightRadius: bandHeight / 2, borderBottomRightRadius: bandHeight / 2 };

  return (
    <View
      style={[
        styles.container,
        isRight ? { alignItems: 'flex-end' } : { alignItems: 'flex-start' },
        style,
      ]}
    >
      <View style={[{ height: bandHeight, width: 110, backgroundColor: c1 }, borderStyle]} />
      <View style={[{ height: bandHeight, width: 145, backgroundColor: c2, marginVertical: 4 }, borderStyle]} />
      <View style={[{ height: bandHeight, width: 75, backgroundColor: c3 }, borderStyle]} />
    </View>
  );
}

const styles = StyleSheet.create({
  container: {
    flexDirection: 'column',
  },
});
