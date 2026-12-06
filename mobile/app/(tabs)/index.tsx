import React, { useState, useEffect } from 'react';
import {
  StyleSheet,
  ScrollView,
  TouchableOpacity,
  View,
  Text,
  StatusBar,
  SafeAreaView,
  RefreshControl,
} from 'react-native';
import { useRouter } from 'expo-router';
import { BrandColors, FontFamily, Radius } from '@/constants/theme';
import { SymbolView } from 'expo-symbols';
import { useAuth } from '@/context/AuthContext';
import BrandBands from '@/components/BrandBands';
import { FundSheet } from '@/components/Sheets';
import { DashboardSkeleton } from '@/components/Skeleton';
import { getWalletSummary, getTransactions, fundWallet } from '@/services/api';

interface TransactionItem {
  id: string | number;
  n: string;
  cat: string;
  sub: string;
  a: string;
  inc: boolean;
  ic: any;
  ref: string;
}

export default function HomeScreen() {
  const router = useRouter();
  const { user, token, showToast } = useAuth();
  const [balanceVisible, setBalanceVisible] = useState(true);
  const [balance, setBalance] = useState<number>(user?.wallet_balance ?? 0);
  const [virtualAccount, setVirtualAccount] = useState<string>(user?.virtual_account_number ?? '');
  const [partnerBank, setPartnerBank] = useState<string>(user?.partner_bank ?? 'Providus Bank');
  const [unreadCount, setUnreadCount] = useState<number>(0);
  const [recentTransactions, setRecentTransactions] = useState<TransactionItem[]>([]);
  const [fundSheetVisible, setFundSheetVisible] = useState(false);
  const [refreshing, setRefreshing] = useState(false);
  const [initialLoading, setInitialLoading] = useState<boolean>(!user);

  // Fetch live wallet details and transactions from backend
  const loadDashboardData = async () => {
    try {
      const [walletRes, txRes] = await Promise.all([
        getWalletSummary(token),
        getTransactions(undefined, token),
      ]);

      if (walletRes && walletRes.success && walletRes.data) {
        setBalance(walletRes.data.balance);
        setVirtualAccount(walletRes.data.account_number);
        setPartnerBank(walletRes.data.bank_name);
        setUnreadCount(walletRes.data.unread_notifications ?? 0);
      }

      if (txRes && txRes.success && Array.isArray(txRes.data)) {
        const mapped: TransactionItem[] = txRes.data.slice(0, 4).map((t: any) => ({
          id: t.id,
          n: t.title || t.recipient_name,
          cat: t.category,
          sub: t.formatted_date || 'Today',
          a: `${t.is_credit ? '+' : '−'}${t.formatted_amount}`,
          inc: t.is_credit,
          ic: t.is_credit ? 'arrow.down.left' : t.category === 'Electricity' ? 'bolt.fill' : t.category === 'Cable TV' ? 'tv.fill' : 'arrow.up.right',
          ref: t.reference,
        }));
        setRecentTransactions(mapped);
      }
    } catch (e) {
      console.warn('Dashboard load error:', e);
    } finally {
      setInitialLoading(false);
    }
  };

  useEffect(() => {
    loadDashboardData();
  }, [token]);

  const onRefresh = async () => {
    setRefreshing(true);
    await loadDashboardData();
    setRefreshing(false);
  };

  const handleFundSuccess = async (amount: number) => {
    try {
      const res = await fundWallet(amount, token);
      if (res && res.success) {
        showToast?.('Wallet funded successfully!');
        await loadDashboardData();
      }
    } catch (e) {}
  };

  const formattedBalance = balanceVisible
    ? '₦' + balance.toLocaleString('en-NG', { minimumFractionDigits: 2, maximumFractionDigits: 2 })
    : '₦ ••••••••';

  // Services shortcuts matching Brand DC Line 813
  const services = [
    { ic: 'phone.fill', t: 'Airtime', go: () => router.push('/services/airtime') },
    { ic: 'wifi', t: 'Data', go: () => router.push('/services/data') },
    { ic: 'bolt.fill', t: 'Power', go: () => router.push('/services/electricity') },
    { ic: 'tv.fill', t: 'Cable TV', go: () => router.push('/services/cable') },
    { ic: 'airplane', t: 'Flights', go: () => router.push('/services/flights') },
    { ic: 'bus.fill', t: 'Bus', go: () => router.push('/services/bus') },
    { ic: 'creditcard.fill', t: 'Card', go: () => router.push('/cards' as any) },
    { ic: 'square.grid.2x2.fill', t: 'More', go: () => router.push('/(tabs)/two') },
  ];

  const handleOpenReceipt = (item: TransactionItem) => {
    router.push({
      pathname: '/receipt',
      params: {
        title: item.n,
        amount: item.a,
        category: item.cat,
        date: item.sub,
        reference: item.ref,
        isCredit: item.inc ? '1' : '0',
      },
    });
  };

  const userName = user?.name || 'Adaeze Okafor';
  const firstName = userName.split(' ')[0] || 'Adaeze';
  const userInitials = userName
    .split(' ')
    .map((x) => x[0])
    .join('')
    .substring(0, 2)
    .toUpperCase();

  return (
    <SafeAreaView style={styles.safeArea}>
      <StatusBar barStyle="dark-content" />

      <ScrollView
        contentContainerStyle={styles.scrollContent}
        showsVerticalScrollIndicator={false}
        refreshControl={<RefreshControl refreshing={refreshing} onRefresh={onRefresh} tintColor={BrandColors.navy} />}
      >
        {/* Header (Brand DC Line 121-123) */}
        <View style={styles.topBar}>
          <TouchableOpacity
            style={styles.profileBtn}
            onPress={() => router.push('/(tabs)/me')}
            activeOpacity={0.8}
          >
            <View style={styles.avatar}>
              <Text style={styles.avatarText}>{userInitials || 'AO'}</Text>
            </View>
            <View style={styles.greetingWrap}>
              <Text style={styles.greetingSub}>Good morning</Text>
              <Text style={styles.greetingName}>{firstName}</Text>
            </View>
          </TouchableOpacity>

          <View style={styles.topActions}>
            <TouchableOpacity
              style={styles.notifBtn}
              onPress={() => router.push('/search' as any)}
              activeOpacity={0.8}
            >
              <SymbolView
                name={{ ios: 'magnifyingglass', android: 'search', web: 'search' } as any}
                size={20}
                tintColor={BrandColors.navy}
              />
            </TouchableOpacity>

            <TouchableOpacity
              style={styles.notifBtn}
              onPress={() => router.push('/notifications')}
              activeOpacity={0.8}
            >
              <SymbolView
                name={{ ios: 'bell.fill', android: 'notifications', web: 'notifications' } as any}
                size={20}
                tintColor={BrandColors.navy}
              />
              {unreadCount > 0 && <View style={styles.unreadDot} />}
            </TouchableOpacity>
          </View>
        </View>

        {initialLoading ? (
          <DashboardSkeleton />
        ) : (
          <>
            {/* Hero Card (Brand DC Line 125-134) */}
            <View style={styles.heroCard}>
          <BrandBands
            align="right"
            bandHeight={16}
            style={styles.cardBands}
          />

          <TouchableOpacity
            style={styles.balEyeRow}
            onPress={() => setBalanceVisible(!balanceVisible)}
            activeOpacity={0.7}
          >
            <Text style={styles.balEyeLabel}>Wallet balance</Text>
            <SymbolView
              name={{ ios: balanceVisible ? 'eye.slash.fill' : 'eye.fill', android: 'visibility', web: 'visibility' } as any}
              size={15}
              tintColor="#A9B4C4"
            />
          </TouchableOpacity>

          <TouchableOpacity onPress={() => router.push('/wallet')} activeOpacity={0.9}>
            <Text style={styles.balanceText}>{formattedBalance}</Text>
          </TouchableOpacity>

          {/* Quick Actions (Brand DC Line 129-133) */}
          <View style={styles.actionGrid}>
            <TouchableOpacity
              style={styles.actionAdd}
              onPress={() => setFundSheetVisible(true)}
              activeOpacity={0.85}
            >
              <SymbolView
                name={{ ios: 'plus', android: 'add', web: 'add' } as any}
                size={18}
                tintColor={BrandColors.navy}
              />
              <Text style={styles.actionAddText}>Add</Text>
            </TouchableOpacity>

            <TouchableOpacity
              style={styles.actionTransfer}
              onPress={() => router.push('/transfer')}
              activeOpacity={0.85}
            >
              <SymbolView
                name={{ ios: 'arrow.up.right', android: 'send', web: 'send' } as any}
                size={18}
                tintColor={BrandColors.white}
              />
              <Text style={styles.actionBtnText}>Transfer</Text>
            </TouchableOpacity>

            <TouchableOpacity
              style={styles.actionWithdraw}
              onPress={() => router.push('/wallet')}
              activeOpacity={0.85}
            >
              <SymbolView
                name={{ ios: 'building.columns.fill', android: 'account_balance', web: 'account_balance' } as any}
                size={18}
                tintColor={BrandColors.white}
              />
              <Text style={styles.actionBtnText}>Withdraw</Text>
            </TouchableOpacity>
          </View>
        </View>

        {/* Services Grid (Brand DC Line 135-137) */}
        <View style={styles.servicesGrid}>
          {services.map((s, idx) => (
            <TouchableOpacity
              key={idx}
              style={styles.serviceItem}
              onPress={s.go}
              activeOpacity={0.75}
            >
              <View style={styles.serviceIconCircle}>
                <SymbolView
                  name={s.ic as any}
                  size={22}
                  tintColor={BrandColors.navy}
                />
              </View>
              <Text style={styles.serviceLabel}>{s.t}</Text>
            </TouchableOpacity>
          ))}
        </View>

        {/* Raise Limits Tier Banner (Brand DC Line 138) */}
        <TouchableOpacity
          style={styles.tierBanner}
          onPress={() => router.push('/verification')}
          activeOpacity={0.85}
        >
          <View style={styles.tierIconWrap}>
            <SymbolView
              name={{ ios: 'faceid', android: 'document_scanner', web: 'document_scanner' } as any}
              size={24}
              tintColor={BrandColors.evergreen}
            />
          </View>
          <View style={styles.tierTextWrap}>
            <Text style={styles.tierTitle}>Raise your limits</Text>
            <Text style={styles.tierSub}>Upgrade to Tier 3 for ₦5M daily.</Text>
          </View>
          <SymbolView
            name={{ ios: 'chevron.right', android: 'chevron_right', web: 'chevron_right' } as any}
            size={16}
            tintColor={BrandColors.slate}
          />
        </TouchableOpacity>

        {/* Refer & Earn Banner */}
        <TouchableOpacity
          style={[styles.tierBanner, { backgroundColor: BrandColors.navy, borderColor: BrandColors.navy }]}
          onPress={() => router.push('/rewards' as any)}
          activeOpacity={0.85}
        >
          <View style={[styles.tierIconWrap, { backgroundColor: 'rgba(255,255,255,0.1)' }]}>
            <SymbolView
              name={{ ios: 'gift.fill', android: 'card_giftcard', web: 'card_giftcard' } as any}
              size={22}
              tintColor={BrandColors.mint}
            />
          </View>
          <View style={styles.tierTextWrap}>
            <Text style={[styles.tierTitle, { color: BrandColors.white }]}>Refer & Earn ₦2,000</Text>
            <Text style={[styles.tierSub, { color: BrandColors.mint }]}>Invite friends to LedgerPay & claim bonuses.</Text>
          </View>
          <SymbolView
            name={{ ios: 'chevron.right', android: 'chevron_right', web: 'chevron_right' } as any}
            size={16}
            tintColor={BrandColors.mint}
          />
        </TouchableOpacity>

        {/* Recent Transactions (Brand DC Line 139-142) */}
        <View style={styles.recentHeader}>
          <Text style={styles.recentTitle}>Recent</Text>
          <TouchableOpacity onPress={() => router.push('/(tabs)/history')} activeOpacity={0.7}>
            <Text style={styles.seeAllText}>See all</Text>
          </TouchableOpacity>
        </View>

        <View style={styles.txCard}>
          {recentTransactions.length === 0 ? (
            <View style={{ paddingVertical: 24, alignItems: 'center' }}>
              <Text style={{ fontFamily: FontFamily.medium, color: BrandColors.slate, fontSize: 13 }}>
                No recent transactions
              </Text>
            </View>
          ) : (
            recentTransactions.map((tx, idx) => (
              <TouchableOpacity
                key={tx.id}
                style={[
                  styles.txRow,
                  idx === recentTransactions.length - 1 && { borderBottomWidth: 0 },
                ]}
                onPress={() => handleOpenReceipt(tx)}
                activeOpacity={0.7}
              >
                <View style={styles.txIconWrap}>
                  <SymbolView
                    name={tx.ic as any}
                    size={18}
                    tintColor={tx.inc ? BrandColors.evergreen : BrandColors.navy}
                  />
                </View>
                <View style={styles.txInfo}>
                  <Text style={styles.txName} numberOfLines={1}>
                    {tx.n}
                  </Text>
                  <Text style={styles.txSub} numberOfLines={1}>
                    {tx.sub}
                  </Text>
                </View>
                <Text
                  style={[
                    styles.txAmount,
                    { color: tx.inc ? BrandColors.evergreen : BrandColors.navy },
                  ]}
                >
                  {tx.a}
                </Text>
              </TouchableOpacity>
            ))
          )}
        </View>
        </>
        )}
      </ScrollView>

      {/* Fund Sheet */}
      <FundSheet
        visible={fundSheetVisible}
        onClose={() => setFundSheetVisible(false)}
        virtualAccount={virtualAccount}
        partnerBank={partnerBank}
        userName={userName}
        showToast={showToast}
        onSelectCard={() => handleFundSuccess(10000)}
        onSelectUssd={() => showToast?.('USSD codes to be confirmed')}
      />
    </SafeAreaView>
  );
}

const styles = StyleSheet.create({
  safeArea: {
    flex: 1,
    backgroundColor: BrandColors.mist,
  },
  scrollContent: {
    paddingHorizontal: 20,
    paddingTop: 8,
    paddingBottom: 32,
  },
  topBar: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    marginBottom: 18,
  },
  profileBtn: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 10,
  },
  avatar: {
    width: 42,
    height: 42,
    borderRadius: 21,
    backgroundColor: BrandColors.mint,
    alignItems: 'center',
    justifyContent: 'center',
  },
  avatarText: {
    fontFamily: FontFamily.bold,
    fontSize: 16,
    color: BrandColors.navy,
  },
  greetingWrap: {
    flexDirection: 'column',
  },
  greetingSub: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: BrandColors.slate,
  },
  greetingName: {
    fontFamily: FontFamily.semiBold,
    fontSize: 16,
    color: BrandColors.navy,
  },
  topActions: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 8,
  },
  notifBtn: {
    width: 42,
    height: 42,
    borderRadius: 21,
    backgroundColor: BrandColors.white,
    alignItems: 'center',
    justifyContent: 'center',
    position: 'relative',
    shadowColor: BrandColors.navy,
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.05,
    shadowRadius: 6,
    elevation: 2,
  },
  unreadDot: {
    position: 'absolute',
    top: 10,
    right: 11,
    width: 8,
    height: 8,
    borderRadius: 4,
    backgroundColor: BrandColors.error,
  },
  heroCard: {
    backgroundColor: BrandColors.navy,
    borderRadius: 20,
    padding: 20,
    position: 'relative',
    overflow: 'hidden',
    marginBottom: 20,
  },
  cardBands: {
    position: 'absolute',
    right: -20,
    top: 18,
  },
  balEyeRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 6,
    marginBottom: 8,
  },
  balEyeLabel: {
    fontFamily: FontFamily.medium,
    fontSize: 13,
    color: '#A9B4C4',
  },
  balanceText: {
    fontFamily: FontFamily.bold,
    fontSize: 34,
    color: BrandColors.white,
    letterSpacing: -0.5,
    marginBottom: 20,
  },
  actionGrid: {
    flexDirection: 'row',
    gap: 8,
  },
  actionAdd: {
    flex: 1,
    backgroundColor: BrandColors.mint,
    borderRadius: 12,
    paddingVertical: 10,
    flexDirection: 'column',
    alignItems: 'center',
    gap: 4,
  },
  actionAddText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 12,
    color: BrandColors.navy,
  },
  actionTransfer: {
    flex: 1,
    backgroundColor: '#1E2D47',
    borderRadius: 12,
    paddingVertical: 10,
    flexDirection: 'column',
    alignItems: 'center',
    gap: 4,
  },
  actionWithdraw: {
    flex: 1,
    backgroundColor: '#1E2D47',
    borderRadius: 12,
    paddingVertical: 10,
    flexDirection: 'column',
    alignItems: 'center',
    gap: 4,
  },
  actionBtnText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 12,
    color: BrandColors.white,
  },
  servicesGrid: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    justifyContent: 'space-between',
    rowGap: 14,
    marginBottom: 20,
  },
  serviceItem: {
    width: '23%',
    alignItems: 'center',
    gap: 6,
  },
  serviceIconCircle: {
    width: 52,
    height: 52,
    borderRadius: 26,
    backgroundColor: BrandColors.white,
    alignItems: 'center',
    justifyContent: 'center',
    shadowColor: BrandColors.navy,
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.04,
    shadowRadius: 5,
    elevation: 2,
  },
  serviceLabel: {
    fontFamily: FontFamily.medium,
    fontSize: 12,
    color: BrandColors.navy,
    textAlign: 'center',
  },
  tierBanner: {
    backgroundColor: '#E3F7EE',
    borderRadius: 12,
    padding: 14,
    flexDirection: 'row',
    alignItems: 'center',
    gap: 12,
    marginBottom: 20,
  },
  tierIconWrap: {
    width: 36,
    height: 36,
    alignItems: 'center',
    justifyContent: 'center',
  },
  tierTextWrap: {
    flex: 1,
    flexDirection: 'column',
    gap: 2,
  },
  tierTitle: {
    fontFamily: FontFamily.semiBold,
    fontSize: 14,
    color: BrandColors.navy,
  },
  tierSub: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: BrandColors.slate,
  },
  recentHeader: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'baseline',
    marginBottom: 12,
  },
  recentTitle: {
    fontFamily: FontFamily.semiBold,
    fontSize: 16,
    color: BrandColors.navy,
  },
  seeAllText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 13,
    color: BrandColors.evergreen,
  },
  txCard: {
    backgroundColor: BrandColors.white,
    borderRadius: 12,
    overflow: 'hidden',
  },
  txRow: {
    flexDirection: 'row',
    alignItems: 'center',
    paddingHorizontal: 14,
    paddingVertical: 12,
    borderBottomWidth: 1,
    borderBottomColor: BrandColors.cloud,
    gap: 12,
  },
  txIconWrap: {
    width: 36,
    height: 36,
    borderRadius: 18,
    backgroundColor: BrandColors.mist,
    alignItems: 'center',
    justifyContent: 'center',
  },
  txInfo: {
    flex: 1,
    minWidth: 0,
  },
  txName: {
    fontFamily: FontFamily.medium,
    fontSize: 14,
    color: BrandColors.navy,
  },
  txSub: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: BrandColors.steel,
    marginTop: 2,
  },
  txAmount: {
    fontFamily: FontFamily.semiBold,
    fontSize: 14,
  },
});
