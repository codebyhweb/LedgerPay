import React from 'react';
import {
  StyleSheet,
  TouchableOpacity,
  Text,
  ActivityIndicator,
  View,
  ViewStyle,
  TextStyle,
  StyleProp,
} from 'react-native';
import { BrandColors, FontFamily, Radius } from '@/constants/theme';

export interface ActionButtonProps {
  title: string;
  onPress: () => void | Promise<void>;
  loading?: boolean;
  loadingText?: string;
  disabled?: boolean;
  variant?: 'primary' | 'secondary' | 'mint' | 'outline' | 'danger';
  icon?: React.ReactNode;
  iconPosition?: 'left' | 'right';
  style?: StyleProp<ViewStyle>;
  textStyle?: StyleProp<TextStyle>;
  activeOpacity?: number;
  testID?: string;
}

export default function ActionButton({
  title,
  onPress,
  loading = false,
  loadingText,
  disabled = false,
  variant = 'primary',
  icon,
  iconPosition = 'left',
  style,
  textStyle,
  activeOpacity = 0.85,
  testID,
}: ActionButtonProps) {
  const isDisabled = disabled || loading;

  const getVariantStyles = (): { btn: ViewStyle; text: TextStyle; indicatorColor: string } => {
    switch (variant) {
      case 'secondary':
        return {
          btn: styles.btnSecondary,
          text: styles.btnSecondaryText,
          indicatorColor: BrandColors.navy,
        };
      case 'mint':
        return {
          btn: styles.btnMint,
          text: styles.btnMintText,
          indicatorColor: BrandColors.navy,
        };
      case 'outline':
        return {
          btn: styles.btnOutline,
          text: styles.btnOutlineText,
          indicatorColor: BrandColors.navy,
        };
      case 'danger':
        return {
          btn: styles.btnDanger,
          text: styles.btnDangerText,
          indicatorColor: BrandColors.white,
        };
      case 'primary':
      default:
        return {
          btn: styles.btnPrimary,
          text: styles.btnPrimaryText,
          indicatorColor: BrandColors.white,
        };
    }
  };

  const currentVariant = getVariantStyles();

  return (
    <TouchableOpacity
      testID={testID}
      style={[
        styles.baseButton,
        currentVariant.btn,
        isDisabled && styles.btnDisabled,
        style,
      ]}
      onPress={onPress}
      disabled={isDisabled}
      activeOpacity={activeOpacity}
      accessibilityRole="button"
      accessibilityState={{ disabled: isDisabled, busy: loading }}
    >
      <View style={styles.contentRow}>
        {loading ? (
          <>
            <ActivityIndicator
              size="small"
              color={currentVariant.indicatorColor}
              style={styles.spinner}
            />
            {loadingText ? (
              <Text style={[styles.baseText, currentVariant.text, textStyle, styles.loadingText]}>
                {loadingText}
              </Text>
            ) : (
              <Text style={[styles.baseText, currentVariant.text, textStyle, { opacity: 0.8 }]}>
                {title}
              </Text>
            )}
          </>
        ) : (
          <>
            {icon && iconPosition === 'left' && (
              <View style={styles.iconLeft}>{icon}</View>
            )}
            <Text style={[styles.baseText, currentVariant.text, textStyle]}>
              {title}
            </Text>
            {icon && iconPosition === 'right' && (
              <View style={styles.iconRight}>{icon}</View>
            )}
          </>
        )}
      </View>
    </TouchableOpacity>
  );
}

const styles = StyleSheet.create({
  baseButton: {
    height: 52,
    borderRadius: Radius.pill,
    alignItems: 'center',
    justifyContent: 'center',
    paddingHorizontal: 22,
    flexDirection: 'row',
  },
  contentRow: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'center',
  },
  baseText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 15,
    fontWeight: '600',
    textAlign: 'center',
  },
  spinner: {
    marginRight: 8,
  },
  loadingText: {
    marginLeft: 4,
  },
  iconLeft: {
    marginRight: 8,
  },
  iconRight: {
    marginLeft: 8,
  },
  btnPrimary: {
    backgroundColor: BrandColors.navy,
    shadowColor: BrandColors.navy,
    shadowOffset: { width: 0, height: 4 },
    shadowOpacity: 0.15,
    shadowRadius: 8,
    elevation: 3,
  },
  btnPrimaryText: {
    color: BrandColors.white,
  },
  btnSecondary: {
    backgroundColor: BrandColors.cloud,
  },
  btnSecondaryText: {
    color: BrandColors.navy,
  },
  btnMint: {
    backgroundColor: BrandColors.mint,
    shadowColor: BrandColors.mint,
    shadowOffset: { width: 0, height: 4 },
    shadowOpacity: 0.2,
    shadowRadius: 8,
    elevation: 3,
  },
  btnMintText: {
    color: BrandColors.navy,
  },
  btnOutline: {
    backgroundColor: 'transparent',
    borderWidth: 1.5,
    borderColor: BrandColors.cloud,
  },
  btnOutlineText: {
    color: BrandColors.navy,
  },
  btnDanger: {
    backgroundColor: BrandColors.error,
  },
  btnDangerText: {
    color: BrandColors.white,
  },
  btnDisabled: {
    opacity: 0.55,
    elevation: 0,
    shadowOpacity: 0,
  },
});
