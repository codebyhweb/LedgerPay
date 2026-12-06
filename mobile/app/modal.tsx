import { StatusBar } from 'expo-status-bar';
import { Platform, StyleSheet, View, Text, TouchableOpacity } from 'react-native';
import { BrandColors, Radius, Spacing } from '@/constants/theme';

export default function NotificationsModal() {
  return (
    <View style={styles.container}>
      <Text style={styles.title}>Notifications</Text>
      <Text style={styles.subtitle}>Recent transaction & security alerts</Text>

      <View style={styles.card}>
        <View style={styles.item}>
          <Text style={styles.itemTitle}>Transfer Successful</Text>
          <Text style={styles.itemBody}>You sent ₦15,000.00 to Emeka Eze. Ref: PT-8942-7721.</Text>
          <Text style={styles.itemTime}>2 hours ago</Text>
        </View>

        <View style={[styles.item, styles.borderTop]}>
          <Text style={styles.itemTitle}>Wallet Funded</Text>
          <Text style={styles.itemBody}>Received ₦50,000.00 from Babatunde Adeleke.</Text>
          <Text style={styles.itemTime}>Yesterday</Text>
        </View>

        <View style={[styles.item, styles.borderTop]}>
          <Text style={styles.itemTitle}>Security Notice</Text>
          <Text style={styles.itemBody}>Biometric login enabled on this device.</Text>
          <Text style={styles.itemTime}>3 days ago</Text>
        </View>
      </View>

      <StatusBar style={Platform.OS === 'ios' ? 'light' : 'auto'} />
    </View>
  );
}

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: BrandColors.mist,
    padding: Spacing.xl,
  },
  title: {
    fontSize: 22,
    fontWeight: '700',
    color: BrandColors.ink,
    marginTop: Spacing.md,
  },
  subtitle: {
    fontSize: 13,
    color: BrandColors.steel,
    marginBottom: Spacing.xl,
    marginTop: 2,
  },
  card: {
    backgroundColor: BrandColors.white,
    borderRadius: Radius.md,
    padding: Spacing.lg,
    shadowColor: BrandColors.ink,
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.04,
    shadowRadius: 8,
    elevation: 2,
  },
  item: {
    paddingVertical: Spacing.md,
  },
  borderTop: {
    borderTopWidth: 1,
    borderTopColor: BrandColors.cloud,
  },
  itemTitle: {
    fontSize: 14,
    fontWeight: '700',
    color: BrandColors.ink,
  },
  itemBody: {
    fontSize: 12,
    color: BrandColors.slate,
    marginTop: 2,
    lineHeight: 16,
  },
  itemTime: {
    fontSize: 11,
    color: BrandColors.steel,
    marginTop: 4,
  },
});
