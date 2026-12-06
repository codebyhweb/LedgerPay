import React, { useState, useEffect, useCallback } from 'react';
import {
  StyleSheet,
  ScrollView,
  View,
  Text,
  TouchableOpacity,
  SafeAreaView,
  StatusBar,
  Clipboard,
  RefreshControl,
} from 'react-native';
import { useRouter } from 'expo-router';
import { BrandColors, FontFamily, Radius } from '@/constants/theme';
import { SymbolView } from 'expo-symbols';
import Header from '@/components/Header';
import BrandBands from '@/components/BrandBands';
import { FundSheet } from '@/components/Sheets';
import { useAuth } from '@/context/AuthContext';
import { getWalletSummary, getTransactions, fundWallet } from '@/services/api';

export default function WalletScreen() {
  const router = useRouter();
  const { user, token, showToast, refreshUser } = useAuth();
  const [fundVisible, setFundVisible] = useState(false);
  const [refreshing, setRefreshing] = useState(false);

  const [walletData, setWalletData] = useState({
    balance: user?.wallet_balance ?? 0,
    formatted_balance: '₦' + (user?.wallet_balance ?? 0).toLocaleString('en-NG', { minimumFractionDigits: 2 }),
    account_number: user?.virtual_account_number ?? '',
    bank_name: user?.partner_bank ?? 'Providus Bank',
    account_name: user?.name ?? 'LedgerPay User',
    kyc_tier: user?.kyc_tier ?? 1,
    daily_limit: 500000.0,
  });

  const [stats, setStats] = useState({
    moneyIn: 0,
    moneyOut: 0,
  });

  const loadData = useCallback(async () => {
    try {
      const [sumRes, txRes] = await Promise.all([
        getWalletSummary(token),
        getTransactions(undefined, token),
      ]);

      if (sumRes?.success && sumRes.data) {
        setWalletData((prev) => ({
          ...prev,
          ...sumRes.data,
        }));
      }

      if (txRes?.success && Array.isArray(txRes.data)) {
        let inTotal = 0;
        let outTotal = 0;
        txRes.data.forEach((t: any) => {
          if (t.is_credit || t.type === 'credit') {
            inTotal += Number(t.amount || 0);
          } else {
            outTotal += Number(t.amount || 0);
          }
        });
        if (inTotal > 0 || outTotal > 0) {
          setStats({ moneyIn: inTotal, moneyOut: outTotal });
        }
      }
    } catch (e) {
      console.warn('Failed to load wallet data:', e);
    }
  }, [token]);

  useEffect(() => {
    loadData();
  }, [loadData]);

  const onRefresh = async () => {
    setRefreshing(true);
    await loadData();
    await refreshUser?.();
    setRefreshing(false);
  };

  const handleCopyAccount = () => {
    try {
      Clipboard.setString(walletData.account_number);
      showToast?.('Account number copied to clipboard');
    } catch (e) {}
  };

  const handleWithdraw = () => {
    showToast?.('Withdrawals go to accounts in your verified name');
    router.push('/transfer' as any);
  };

  const handleQuickFund = async (amount: number) => {
    try {
      showToast?.(`Processing funding of ₦${amount.toLocaleString()}...`);
      const res = await fundWallet(amount, token);
      if (res?.success) {
        showToast?.(res.message || 'Wallet funded successfully!');
        setFundVisible(false);
        await loadData();
        await refreshUser?.();
      } else {
        showToast?.(res?.message || 'Funding failed');
      }
    } catch (err) {
      showToast?.('Error funding wallet');
    }
  };

  return (
    <SafeAreaView style={styles.safeArea}>
      <StatusBar barStyle="dark-content" />
      <Header title="Wallet" />

      <ScrollView
        contentContainerStyle={styles.scrollContent}
        showsVerticalScrollIndicator={false}
        refreshControl={<RefreshControl refreshing={refreshing} onRefresh={onRefresh} tintColor={BrandColors.evergreen} />}
      >
        {/* Navy Balance Card (Brand DC Line 282-287) */}
        <View style={styles.walletCard}>
          <BrandBands
            align="left"
            bandHeight={10}
            style={styles.cardBands}
          />

          <Text style={styles.balanceSub}>Available balance</Text>
          <Text style={styles.balanceMain}>{walletData.formatted_balance || `₦${walletData.balance.toLocaleString('en-NG', { minimumFractionDigits: 2 })}`}</Text>
          <Text style={styles.tierLimit}>
            Tier {walletData.kyc_tier} · Daily limit ₦{Number(walletData.daily_limit).toLocaleString('en-NG')}
          </Text>
        </View>

        {/* Funding Account Card (Brand DC Line 288) */}
        <View style={styles.fundingCard}>
          <View style={styles.fundingInfo}>
            <Text style={styles.fundingLabel}>Funding account</Text>
            <Text style={styles.fundingNumber}>{walletData.account_number}</Text>
            <Text style={styles.fundingBank}>
              {walletData.bank_name} · {walletData.account_name}
            </Text>
          </View>

          <TouchableOpacity style={styles.copyBtn} onPress={handleCopyAccount} activeOpacity={0.75}>
            <SymbolView
              name={{ ios: 'doc.on.doc', android: 'content_copy', web: 'content_copy' } as any}
              size={18}
              tintColor={BrandColors.evergreen}
            />
          </TouchableOpacity>
        </View>

        {/* Monthly Activity Summary (Brand DC Line 289) */}
        <View style={styles.summaryCard}>
          <View style={[styles.summaryRow, { borderBottomWidth: 1, borderBottomColor: BrandColors.cloud }]}>
            <Text style={styles.summaryTitle}>Money in</Text>
            <Text style={styles.moneyInText}>+₦{stats.moneyIn.toLocaleString('en-NG', { minimumFractionDigits: 2 })}</Text>
          </View>
          <View style={styles.summaryRow}>
            <Text style={styles.summaryTitle}>Money out</Text>
            <Text style={styles.moneyOutText}>−₦{stats.moneyOut.toLocaleString('en-NG', { minimumFractionDigits: 2 })}</Text>
          </View>
        </View>

        {/* Action Buttons (Brand DC Line 290) */}
        <View style={styles.buttonsRow}>
          <TouchableOpacity style={styles.addMoneyBtn} onPress={() => setFundVisible(true)} activeOpacity={0.88}>
            <SymbolView
              name={{ ios: 'plus', android: 'add', web: 'add' } as any}
              size={16}
              tintColor={BrandColors.navy}
            />
            <Text style={styles.addMoneyText}>Add money</Text>
          </TouchableOpacity>

          <TouchableOpacity style={styles.withdrawBtn} onPress={handleWithdraw} activeOpacity={0.88}>
            <SymbolView
              name={{ ios: 'building.columns.fill', android: 'account_balance', web: 'account_balance' } as any}
              size={16}
              tintColor={BrandColors.white}
            />
            <Text style={styles.withdrawText}>Withdraw</Text>
          </TouchableOpacity>
        </View>

        {/* Statement Link */}
        <TouchableOpacity
          style={styles.statementRow}
          onPress={() => router.push('/statement' as any)}
          activeOpacity={0.8}
        >
          <View style={styles.statementLeft}>
            <View style={styles.statementIconWrap}>
              <SymbolView
                name={{ ios: 'doc.plaintext', android: 'description', web: 'description' } as any}
                size={18}
                tintColor={BrandColors.navy}
              />
            </View>
            <View>
              <Text style={styles.statementTitle}>Account statement</Text>
              <Text style={styles.statementSub}>Filter activity & export official statements</Text>
            </View>
          </View>
          <SymbolView
            name={{ ios: 'chevron.right', android: 'chevron_right', web: 'chevron_right' } as any}
            size={14}
            tintColor={BrandColors.steel}
          />
        </TouchableOpacity>
      </ScrollView>

      {/* Fund Sheet */}
      <FundSheet
        visible={fundVisible}
        onClose={() => setFundVisible(false)}
        virtualAccount={walletData.account_number}
        partnerBank={walletData.bank_name}
        userName={walletData.account_name}
        showToast={showToast}
        onSelectCard={() => handleQuickFund(50000)}
        onSelectUssd={() => handleQuickFund(20000)}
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
    gap: 14,
  },
  walletCard: {
    backgroundColor: BrandColors.navy,
    borderRadius: 20,
    padding: 20,
    position: 'relative',
    overflow: 'hidden',
    minHeight: 160,
    justifyContent: 'space-between',
  },
  cardBands: {
    position: 'absolute',
    left: 0,
    bottom: 20,
  },
  balanceSub: {
    fontFamily: FontFamily.regular,
    fontSize: 13,
    color: '#A9B4C4',
  },
  balanceMain: {
    fontFamily: FontFamily.bold,
    fontSize: 34,
    color: BrandColors.white,
    letterSpacing: -0.5,
    marginVertical: 10,
  },
  tierLimit: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: '#A9B4C4',
    textAlign: 'right',
  },
  fundingCard: {
    backgroundColor: BrandColors.white,
    borderRadius: 14,
    padding: 16,
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    shadowColor: BrandColors.navy,
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.04,
    shadowRadius: 5,
    elevation: 2,
  },
  fundingInfo: {
    flexDirection: 'column',
    gap: 3,
  },
  fundingLabel: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: BrandColors.steel,
  },
  fundingNumber: {
    fontFamily: FontFamily.bold,
    fontSize: 20,
    color: BrandColors.navy,
    letterSpacing: 0.5,
  },
  fundingBank: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: BrandColors.steel,
  },
  copyBtn: {
    width: 42,
    height: 42,
    borderRadius: 21,
    backgroundColor: BrandColors.successBg,
    alignItems: 'center',
    justifyContent: 'center',
  },
  summaryCard: {
    backgroundColor: BrandColors.white,
    borderRadius: 14,
    overflow: 'hidden',
    shadowColor: BrandColors.navy,
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.04,
    shadowRadius: 5,
    elevation: 2,
  },
  summaryRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    paddingHorizontal: 16,
    paddingVertical: 14,
  },
  summaryTitle: {
    fontFamily: FontFamily.regular,
    fontSize: 14,
    color: BrandColors.slate,
  },
  moneyInText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 14,
    color: BrandColors.evergreen,
  },
  moneyOutText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 14,
    color: BrandColors.navy,
  },
  buttonsRow: {
    flexDirection: 'row',
    gap: 10,
    marginTop: 6,
  },
  addMoneyBtn: {
    flex: 1,
    height: 50,
    borderRadius: Radius.pill,
    backgroundColor: BrandColors.mint,
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'center',
    gap: 8,
  },
  addMoneyText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 14,
    color: BrandColors.navy,
  },
  withdrawBtn: {
    flex: 1,
    height: 50,
    borderRadius: Radius.pill,
    backgroundColor: BrandColors.navy,
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'center',
    gap: 8,
  },
  withdrawText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 14,
    color: BrandColors.white,
  },
  statementRow: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    backgroundColor: BrandColors.white,
    paddingHorizontal: 16,
    paddingVertical: 14,
    borderRadius: Radius.lg,
    borderWidth: 1,
    borderColor: BrandColors.fog,
    marginTop: 4,
  },
  statementLeft: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 12,
  },
  statementIconWrap: {
    width: 38,
    height: 38,
    borderRadius: 12,
    backgroundColor: BrandColors.mist,
    alignItems: 'center',
    justifyContent: 'center',
  },
  statementTitle: {
    fontFamily: FontFamily.semiBold,
    fontSize: 14,
    color: BrandColors.navy,
  },
  statementSub: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: BrandColors.steel,
    marginTop: 2,
  },
});
