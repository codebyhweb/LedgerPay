import React, { useState, useEffect } from 'react';
import {
  StyleSheet,
  View,
  Text,
  TouchableOpacity,
  ScrollView,
  SafeAreaView,
  StatusBar,
  ActivityIndicator,
  Share,
} from 'react-native';
import { useRouter } from 'expo-router';
import { BrandColors, FontFamily, Radius } from '@/constants/theme';
import { SymbolView } from 'expo-symbols';
import Header from '@/components/Header';
import { useAuth } from '@/context/AuthContext';
import { getWalletStatement } from '@/services/api';

type PeriodFilter = 'month' | '30days' | '90days' | 'all';
type TypeFilter = 'all' | 'credit' | 'debit';

export default function StatementScreen() {
  const router = useRouter();
  const { user, token, showToast } = useAuth();

  const [period, setPeriod] = useState<PeriodFilter>('month');
  const [type, setType] = useState<TypeFilter>('all');
  const [loading, setLoading] = useState(true);
  const [statementData, setStatementData] = useState<any>(null);

  const fetchStatement = async () => {
    setLoading(true);
    try {
      const now = new Date();
      let from: string | undefined;
      const to = now.toISOString().split('T')[0];

      if (period === 'month') {
        const startOfMonth = new Date(now.getFullYear(), now.getMonth(), 1);
        from = startOfMonth.toISOString().split('T')[0];
      } else if (period === '30days') {
        const d = new Date();
        d.setDate(d.getDate() - 30);
        from = d.toISOString().split('T')[0];
      } else if (period === '90days') {
        const d = new Date();
        d.setDate(d.getDate() - 90);
        from = d.toISOString().split('T')[0];
      }

      const res = await getWalletStatement(
        {
          from,
          to,
          type: type === 'all' ? undefined : type,
        },
        token
      );

      if (res?.success && res.data) {
        setStatementData(res.data);
      }
    } catch (e) {
      // quiet fallback
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    fetchStatement();
  }, [period, type, token]);

  const handleDownload = async () => {
    if (!statementData) return;
    try {
      const summaryText =
        `PAYTREL WALLET STATEMENT\n` +
        `Customer: ${statementData.account_name}\n` +
        `Account: ${statementData.bank_name} - ${statementData.account_number}\n` +
        `Period: ${statementData.period?.from} to ${statementData.period?.to}\n\n` +
        `SUMMARY\n` +
        `Total Money In: ₦${Number(statementData.money_in).toLocaleString('en-NG', { minimumFractionDigits: 2 })}\n` +
        `Total Money Out: ₦${Number(statementData.money_out).toLocaleString('en-NG', { minimumFractionDigits: 2 })}\n` +
        `Net Movement: ₦${Number(statementData.money_in - statementData.money_out).toLocaleString('en-NG', { minimumFractionDigits: 2 })}\n` +
        `Closing Balance: ₦${Number(statementData.current_balance).toLocaleString('en-NG', { minimumFractionDigits: 2 })}\n\n` +
        `Generated officially by LedgerPay Nigeria Technologies Ltd.`;

      await Share.share({
        message: summaryText,
        title: 'LedgerPay Account Statement',
      });
      showToast?.('Official statement exported');
    } catch (e) {
      showToast?.('Could not export statement');
    }
  };

  const moneyIn = statementData?.money_in ?? 0;
  const moneyOut = statementData?.money_out ?? 0;
  const net = moneyIn - moneyOut;
  const txList = statementData?.transactions || [];

  return (
    <SafeAreaView style={styles.safeArea}>
      <StatusBar barStyle="dark-content" />
      <Header title="Account Statement" />

      <ScrollView contentContainerStyle={styles.scrollContent} showsVerticalScrollIndicator={false}>
        {/* Period Filter Segment */}
        <View style={styles.segTrack}>
          {[
            { id: 'month', label: 'This Month' },
            { id: '30days', label: '30 Days' },
            { id: '90days', label: '90 Days' },
            { id: 'all', label: 'All Time' },
          ].map((item) => (
            <TouchableOpacity
              key={item.id}
              style={[styles.segBtn, period === item.id && styles.segBtnActive]}
              onPress={() => setPeriod(item.id as PeriodFilter)}
              activeOpacity={0.8}
            >
              <Text style={[styles.segBtnText, period === item.id && styles.segBtnTextActive]}>
                {item.label}
              </Text>
            </TouchableOpacity>
          ))}
        </View>

        {/* Type Filter Pills */}
        <View style={styles.typeFilterRow}>
          {[
            { id: 'all', label: 'All Activity' },
            { id: 'credit', label: 'Money In' },
            { id: 'debit', label: 'Money Out' },
          ].map((item) => (
            <TouchableOpacity
              key={item.id}
              style={[styles.typePill, type === item.id && styles.typePillActive]}
              onPress={() => setType(item.id as TypeFilter)}
              activeOpacity={0.8}
            >
              <Text style={[styles.typePillText, type === item.id && styles.typePillTextActive]}>
                {item.label}
              </Text>
            </TouchableOpacity>
          ))}
        </View>

        {/* Statement Summary Card */}
        <View style={styles.summaryCard}>
          <View style={styles.cardHeader}>
            <View>
              <Text style={styles.accountHolderName}>{statementData?.account_name || user?.name}</Text>
              <Text style={styles.accountBankInfo}>
                {statementData?.bank_name || user?.partner_bank || 'Providus Bank'} · {statementData?.account_number || user?.virtual_account_number || '—'}
              </Text>
            </View>
            <View style={styles.closingBalWrap}>
              <Text style={styles.closingBalLabel}>Balance</Text>
              <Text style={styles.closingBalVal}>
                ₦{Number(statementData?.current_balance ?? user?.wallet_balance ?? 0).toLocaleString('en-NG', { minimumFractionDigits: 2 })}
              </Text>
            </View>
          </View>

          <View style={styles.divider} />

          {/* Breakdown Stats */}
          <View style={styles.statsRow}>
            <View style={styles.statBox}>
              <View style={styles.statIconBadge}>
                <SymbolView
                  name={{ ios: 'arrow.down.left', android: 'arrow_downward', web: 'arrow_downward' } as any}
                  size={14}
                  tintColor={BrandColors.evergreen}
                />
              </View>
              <Text style={styles.statLabel}>Total Inflow</Text>
              <Text style={[styles.statValue, { color: BrandColors.evergreen }]}>
                +₦{Number(moneyIn).toLocaleString('en-NG', { minimumFractionDigits: 2 })}
              </Text>
            </View>

            <View style={styles.statBox}>
              <View style={[styles.statIconBadge, { backgroundColor: BrandColors.mist }]}>
                <SymbolView
                  name={{ ios: 'arrow.up.right', android: 'arrow_upward', web: 'arrow_upward' } as any}
                  size={14}
                  tintColor={BrandColors.navy}
                />
              </View>
              <Text style={styles.statLabel}>Total Outflow</Text>
              <Text style={[styles.statValue, { color: BrandColors.navy }]}>
                -₦{Number(moneyOut).toLocaleString('en-NG', { minimumFractionDigits: 2 })}
              </Text>
            </View>

            <View style={styles.statBox}>
              <View style={[styles.statIconBadge, { backgroundColor: BrandColors.fog }]}>
                <SymbolView
                  name={{ ios: 'equal', android: 'drag_handle', web: 'drag_handle' } as any}
                  size={14}
                  tintColor={BrandColors.steel}
                />
              </View>
              <Text style={styles.statLabel}>Net Movement</Text>
              <Text
                style={[
                  styles.statValue,
                  { color: net >= 0 ? BrandColors.evergreen : BrandColors.error },
                ]}
              >
                {net >= 0 ? '+' : '-'}₦{Math.abs(net).toLocaleString('en-NG', { minimumFractionDigits: 2 })}
              </Text>
            </View>
          </View>

          {/* Download Action Button */}
          <TouchableOpacity
            style={styles.downloadBtn}
            onPress={handleDownload}
            activeOpacity={0.85}
          >
            <SymbolView
              name={{ ios: 'arrow.down.doc.fill', android: 'download', web: 'download' } as any}
              size={18}
              tintColor={BrandColors.navy}
            />
            <Text style={styles.downloadBtnText}>Export official statement</Text>
          </TouchableOpacity>
        </View>

        {/* Transaction History Section */}
        <View style={styles.txSection}>
          <View style={styles.txHeaderRow}>
            <Text style={styles.txSectionTitle}>Transactions ({txList.length})</Text>
            {statementData?.period && (
              <Text style={styles.txPeriodText}>
                {statementData.period.from} to {statementData.period.to}
              </Text>
            )}
          </View>

          {loading ? (
            <View style={styles.loadingWrap}>
              <ActivityIndicator size="small" color={BrandColors.navy} />
              <Text style={styles.loadingText}>Generating statement...</Text>
            </View>
          ) : txList.length === 0 ? (
            <View style={styles.emptyCard}>
              <Text style={styles.emptyTitle}>No transactions in this period</Text>
              <Text style={styles.emptyDesc}>Try adjusting your date range or filters above.</Text>
            </View>
          ) : (
            <View style={styles.txListCard}>
              {txList.map((tx: any, idx: number) => (
                <TouchableOpacity
                  key={idx}
                  style={styles.txRow}
                  onPress={() =>
                    router.push({
                      pathname: '/receipt',
                      params: {
                        title: tx.title,
                        amount: String(tx.amount),
                        type: tx.type,
                        status: tx.status,
                        date: tx.date,
                        reference: tx.reference,
                        category: tx.category,
                      },
                    })
                  }
                  activeOpacity={0.75}
                >
                  <View
                    style={[
                      styles.txIconWrap,
                      {
                        backgroundColor:
                          tx.type === 'credit' ? BrandColors.successBg : BrandColors.fog,
                      },
                    ]}
                  >
                    <SymbolView
                      name={{
                        ios: tx.type === 'credit' ? 'arrow.down.left' : 'arrow.up.right',
                        android: tx.type === 'credit' ? 'arrow_downward' : 'arrow_upward',
                        web: tx.type === 'credit' ? 'arrow_downward' : 'arrow_upward',
                      } as any}
                      size={14}
                      tintColor={tx.type === 'credit' ? BrandColors.evergreen : BrandColors.navy}
                    />
                  </View>

                  <View style={{ flex: 1 }}>
                    <Text style={styles.txTitle} numberOfLines={1}>
                      {tx.title}
                    </Text>
                    <Text style={styles.txSubtitle}>
                      {tx.category} · {tx.date?.substring(0, 16)}
                    </Text>
                  </View>

                  <View style={{ alignItems: 'flex-end' }}>
                    <Text
                      style={[
                        styles.txAmount,
                        { color: tx.type === 'credit' ? BrandColors.evergreen : BrandColors.navy },
                      ]}
                    >
                      {tx.type === 'credit' ? '+' : '-'}₦{Number(tx.amount).toLocaleString('en-NG', { minimumFractionDigits: 2 })}
                    </Text>
                    <Text style={styles.txStatus}>{tx.status}</Text>
                  </View>
                </TouchableOpacity>
              ))}
            </View>
          )}
        </View>
      </ScrollView>
    </SafeAreaView>
  );
}

const styles = StyleSheet.create({
  safeArea: {
    flex: 1,
    backgroundColor: BrandColors.mist,
  },
  scrollContent: {
    padding: 20,
    gap: 16,
    paddingBottom: 40,
  },
  segTrack: {
    flexDirection: 'row',
    backgroundColor: BrandColors.white,
    padding: 4,
    borderRadius: Radius.lg,
    borderWidth: 1,
    borderColor: BrandColors.fog,
  },
  segBtn: {
    flex: 1,
    paddingVertical: 9,
    alignItems: 'center',
    borderRadius: Radius.md,
  },
  segBtnActive: {
    backgroundColor: BrandColors.navy,
  },
  segBtnText: {
    fontFamily: FontFamily.medium,
    fontSize: 12,
    color: BrandColors.steel,
  },
  segBtnTextActive: {
    color: BrandColors.white,
    fontFamily: FontFamily.semiBold,
  },
  typeFilterRow: {
    flexDirection: 'row',
    gap: 8,
  },
  typePill: {
    paddingHorizontal: 14,
    paddingVertical: 7,
    borderRadius: Radius.pill,
    backgroundColor: BrandColors.white,
    borderWidth: 1,
    borderColor: BrandColors.fog,
  },
  typePillActive: {
    backgroundColor: BrandColors.navy,
    borderColor: BrandColors.navy,
  },
  typePillText: {
    fontFamily: FontFamily.medium,
    fontSize: 12,
    color: BrandColors.steel,
  },
  typePillTextActive: {
    color: BrandColors.white,
    fontFamily: FontFamily.semiBold,
  },
  summaryCard: {
    backgroundColor: BrandColors.white,
    borderRadius: Radius.lg,
    padding: 20,
    borderWidth: 1,
    borderColor: BrandColors.fog,
    gap: 16,
  },
  cardHeader: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'flex-start',
  },
  accountHolderName: {
    fontFamily: FontFamily.bold,
    fontSize: 16,
    color: BrandColors.navy,
  },
  accountBankInfo: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: BrandColors.steel,
    marginTop: 3,
  },
  closingBalWrap: {
    alignItems: 'flex-end',
  },
  closingBalLabel: {
    fontFamily: FontFamily.regular,
    fontSize: 11,
    color: BrandColors.steel,
  },
  closingBalVal: {
    fontFamily: FontFamily.bold,
    fontSize: 15,
    color: BrandColors.navy,
    marginTop: 2,
  },
  divider: {
    height: 1,
    backgroundColor: BrandColors.mist,
  },
  statsRow: {
    flexDirection: 'row',
    gap: 10,
  },
  statBox: {
    flex: 1,
    backgroundColor: BrandColors.mist,
    padding: 12,
    borderRadius: Radius.md,
    gap: 4,
  },
  statIconBadge: {
    width: 24,
    height: 24,
    borderRadius: 12,
    backgroundColor: BrandColors.successBg,
    alignItems: 'center',
    justifyContent: 'center',
    marginBottom: 4,
  },
  statLabel: {
    fontFamily: FontFamily.regular,
    fontSize: 10,
    color: BrandColors.steel,
  },
  statValue: {
    fontFamily: FontFamily.bold,
    fontSize: 12,
  },
  downloadBtn: {
    backgroundColor: BrandColors.mint,
    borderRadius: Radius.md,
    paddingVertical: 13,
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'center',
    gap: 8,
    marginTop: 4,
  },
  downloadBtnText: {
    fontFamily: FontFamily.bold,
    fontSize: 14,
    color: BrandColors.navy,
  },
  txSection: {
    gap: 10,
  },
  txHeaderRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
  },
  txSectionTitle: {
    fontFamily: FontFamily.bold,
    fontSize: 14,
    color: BrandColors.steel,
    textTransform: 'uppercase',
    letterSpacing: 0.5,
  },
  txPeriodText: {
    fontFamily: FontFamily.regular,
    fontSize: 11,
    color: BrandColors.steel,
  },
  loadingWrap: {
    paddingVertical: 32,
    alignItems: 'center',
    justifyContent: 'center',
    gap: 10,
  },
  loadingText: {
    fontFamily: FontFamily.medium,
    fontSize: 13,
    color: BrandColors.steel,
  },
  emptyCard: {
    backgroundColor: BrandColors.white,
    padding: 32,
    borderRadius: Radius.lg,
    borderWidth: 1,
    borderColor: BrandColors.fog,
    alignItems: 'center',
    justifyContent: 'center',
    gap: 6,
  },
  emptyTitle: {
    fontFamily: FontFamily.semiBold,
    fontSize: 14,
    color: BrandColors.navy,
  },
  emptyDesc: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: BrandColors.steel,
    textAlign: 'center',
  },
  txListCard: {
    backgroundColor: BrandColors.white,
    borderRadius: Radius.lg,
    borderWidth: 1,
    borderColor: BrandColors.fog,
    overflow: 'hidden',
  },
  txRow: {
    flexDirection: 'row',
    alignItems: 'center',
    paddingHorizontal: 16,
    paddingVertical: 13,
    borderBottomWidth: 1,
    borderBottomColor: BrandColors.mist,
    gap: 12,
  },
  txIconWrap: {
    width: 34,
    height: 34,
    borderRadius: 10,
    alignItems: 'center',
    justifyContent: 'center',
  },
  txTitle: {
    fontFamily: FontFamily.semiBold,
    fontSize: 14,
    color: BrandColors.navy,
  },
  txSubtitle: {
    fontFamily: FontFamily.regular,
    fontSize: 11,
    color: BrandColors.steel,
    marginTop: 2,
  },
  txAmount: {
    fontFamily: FontFamily.bold,
    fontSize: 14,
  },
  txStatus: {
    fontFamily: FontFamily.medium,
    fontSize: 11,
    color: BrandColors.steel,
    textTransform: 'capitalize',
    marginTop: 2,
  },
});
