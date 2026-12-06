import React from 'react';
import { StyleSheet, View, Text, TouchableOpacity, Platform } from 'react-native';
import { useRouter } from 'expo-router';
import { BrandColors, FontFamily } from '@/constants/theme';
import { SymbolView } from 'expo-symbols';

interface HeaderProps {
  title: string;
  onBack?: () => void;
  rightActionLabel?: string;
  onRightAction?: () => void;
  dark?: boolean;
}

export default function Header({
  title,
  onBack,
  rightActionLabel,
  onRightAction,
  dark = false,
}: HeaderProps) {
  const router = useRouter();

  const handleBack = () => {
    if (onBack) {
      onBack();
    } else if (router.canGoBack()) {
      router.back();
    } else {
      router.replace('/(tabs)');
    }
  };

  const textColor = dark ? BrandColors.white : BrandColors.navy;

  return (
    <View style={[styles.container, dark && styles.containerDark]}>
      <TouchableOpacity
        onPress={handleBack}
        style={styles.backButton}
        hitSlop={{ top: 12, bottom: 12, left: 12, right: 12 }}
        activeOpacity={0.7}
      >
        <SymbolView
          name={{ ios: 'chevron.left', android: 'arrow_back', web: 'arrow_back' } as any}
          size={20}
          tintColor={textColor}
        />
      </TouchableOpacity>

      <Text style={[styles.title, { color: textColor }]} numberOfLines={1}>
        {title}
      </Text>

      {rightActionLabel && onRightAction ? (
        <TouchableOpacity
          onPress={onRightAction}
          style={styles.rightActionButton}
          hitSlop={{ top: 10, bottom: 10, left: 10, right: 10 }}
        >
          <Text style={styles.rightActionText}>{rightActionLabel}</Text>
        </TouchableOpacity>
      ) : (
        <View style={styles.placeholder} />
      )}
    </View>
  );
}

const styles = StyleSheet.create({
  container: {
    height: 52,
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    paddingHorizontal: 16,
    backgroundColor: BrandColors.mist,
  },
  containerDark: {
    backgroundColor: BrandColors.navy,
  },
  backButton: {
    width: 36,
    height: 36,
    borderRadius: 18,
    alignItems: 'center',
    justifyContent: 'center',
  },
  title: {
    fontSize: 17,
    fontFamily: FontFamily.semiBold,
    letterSpacing: -0.2,
    textAlign: 'center',
    flex: 1,
    marginHorizontal: 8,
  },
  placeholder: {
    width: 36,
  },
  rightActionButton: {
    minWidth: 36,
    alignItems: 'flex-end',
    justifyContent: 'center',
  },
  rightActionText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 13,
    color: BrandColors.evergreen,
  },
});
