import React, { useEffect, useRef } from 'react';
import {
  StyleSheet,
  View,
  Animated,
  ViewStyle,
  StyleProp,
  DimensionValue,
} from 'react-native';
import { BrandColors, Radius, Spacing } from '@/constants/theme';

interface SkeletonProps {
  width?: DimensionValue;
  height?: DimensionValue;
  borderRadius?: number;
  style?: StyleProp<ViewStyle>;
  color?: string;
}

export function SkeletonBox({
  width = '100%',
  height = 20,
  borderRadius = Radius.sm,
  style,
  color = BrandColors.cloud,
}: SkeletonProps) {
  const pulseAnim = useRef(new Animated.Value(0.4)).current;

  useEffect(() => {
    const animation = Animated.loop(
      Animated.sequence([
        Animated.timing(pulseAnim, {
          toValue: 0.85,
          duration: 800,
          useNativeDriver: true,
        }),
        Animated.timing(pulseAnim, {
          toValue: 0.4,
          duration: 800,
          useNativeDriver: true,
        }),
      ])
    );
    animation.start();

    return () => animation.stop();
  }, [pulseAnim]);

  return (
    <Animated.View
      style={[
        {
          width,
          height,
          borderRadius,
          backgroundColor: color,
          opacity: pulseAnim,
        },
        style,
      ]}
    />
  );
}

export function SkeletonCircle({
  size = 40,
  style,
  color,
}: {
  size?: number;
  style?: StyleProp<ViewStyle>;
  color?: string;
}) {
  return (
    <SkeletonBox
      width={size}
      height={size}
      borderRadius={size / 2}
      style={style}
      color={color}
    />
  );
}

export function SkeletonText({
  width = '100%',
  height = 14,
  style,
  color,
}: {
  width?: DimensionValue;
  height?: number;
  style?: StyleProp<ViewStyle>;
  color?: string;
}) {
  return (
    <SkeletonBox
      width={width}
      height={height}
      borderRadius={4}
      style={style}
      color={color}
    />
  );
}

export function SkeletonBand({
  width = '70%',
  height = 36,
  style,
  color = BrandColors.cloud,
}: {
  width?: DimensionValue;
  height?: number;
  style?: StyleProp<ViewStyle>;
  color?: string;
}) {
  return (
    <SkeletonBox
      width={width}
      height={height}
      borderRadius={0}
      style={[
        {
          borderTopRightRadius: height / 2,
          borderBottomRightRadius: height / 2,
        },
        style,
      ]}
      color={color}
    />
  );
}

export function DashboardSkeleton() {
  return (
    <View style={styles.dashboardContainer}>
      {/* Wallet Balance Card Skeleton */}
      <View style={styles.balanceCardSkeleton}>
        <View style={styles.cardHeader}>
          <SkeletonText width={110} height={12} color="#1E2D47" />
          <SkeletonBox width={64} height={24} borderRadius={Radius.pill} color="#1E2D47" />
        </View>
        <View style={{ marginVertical: 18 }}>
          <SkeletonText width={220} height={32} color="#1E2D47" />
        </View>
        <View style={styles.cardFooter}>
          <SkeletonBox width={130} height={28} borderRadius={Radius.sm} color="#1E2D47" />
          <SkeletonBox width={100} height={36} borderRadius={Radius.pill} color="#A7F3D0" />
        </View>
      </View>

      {/* Action Shortcut Row Skeleton */}
      <View style={styles.shortcutRow}>
        {[1, 2, 3, 4].map((i) => (
          <View key={i} style={styles.shortcutItem}>
            <SkeletonCircle size={52} />
            <SkeletonText width={48} height={10} style={{ marginTop: 6 }} />
          </View>
        ))}
      </View>

      {/* Recent Activity Skeleton */}
      <View style={styles.section}>
        <View style={styles.sectionHeader}>
          <SkeletonText width={130} height={16} />
          <SkeletonText width={60} height={12} />
        </View>
        <View style={styles.txList}>
          {[1, 2, 3].map((i) => (
            <View key={i} style={styles.txRow}>
              <SkeletonCircle size={44} />
              <View style={styles.txDetails}>
                <SkeletonText width={i % 2 === 0 ? '70%' : '55%'} height={14} />
                <SkeletonText width="40%" height={10} style={{ marginTop: 6 }} />
              </View>
              <SkeletonText width={70} height={14} />
            </View>
          ))}
        </View>
      </View>
    </View>
  );
}

export function TransactionListSkeleton({ count = 5 }: { count?: number }) {
  return (
    <View style={styles.txList}>
      {Array.from({ length: count }).map((_, i) => (
        <View key={i} style={styles.txRow}>
          <SkeletonCircle size={44} />
          <View style={styles.txDetails}>
            <SkeletonText width={i % 2 === 0 ? '65%' : '50%'} height={14} />
            <SkeletonText width="35%" height={10} style={{ marginTop: 6 }} />
          </View>
          <SkeletonText width={75} height={14} />
        </View>
      ))}
    </View>
  );
}

export function CardSkeleton() {
  return (
    <View style={styles.cardContainer}>
      <View style={styles.virtualCardSkeleton}>
        <View style={styles.cardHeader}>
          <SkeletonText width={90} height={14} color="#1E2D47" />
          <SkeletonCircle size={28} color="#1E2D47" />
        </View>
        <View style={{ marginVertical: 28 }}>
          <SkeletonText width="80%" height={20} color="#1E2D47" />
        </View>
        <View style={styles.cardFooter}>
          <SkeletonText width={100} height={12} color="#1E2D47" />
          <SkeletonText width={60} height={12} color="#1E2D47" />
        </View>
      </View>
    </View>
  );
}

const styles = StyleSheet.create({
  dashboardContainer: {
    paddingHorizontal: Spacing.xl,
    paddingTop: Spacing.lg,
    gap: Spacing.xl,
  },
  balanceCardSkeleton: {
    backgroundColor: BrandColors.navy,
    borderRadius: Radius.lg,
    padding: Spacing.xl,
    minHeight: 180,
    justifyContent: 'space-between',
  },
  cardHeader: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
  },
  cardFooter: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
  },
  shortcutRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    paddingVertical: Spacing.sm,
  },
  shortcutItem: {
    alignItems: 'center',
  },
  section: {
    gap: Spacing.md,
  },
  sectionHeader: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    paddingHorizontal: 4,
  },
  txList: {
    gap: Spacing.md,
  },
  txRow: {
    flexDirection: 'row',
    alignItems: 'center',
    backgroundColor: BrandColors.white,
    padding: Spacing.md,
    borderRadius: Radius.md,
  },
  txDetails: {
    flex: 1,
    marginLeft: Spacing.md,
  },
  cardContainer: {
    padding: Spacing.lg,
  },
  virtualCardSkeleton: {
    backgroundColor: BrandColors.navy,
    borderRadius: Radius.lg,
    padding: Spacing.xl,
    minHeight: 190,
    justifyContent: 'space-between',
  },
});
