import React, { useState, useEffect, useCallback } from 'react';
import {
  StyleSheet,
  ScrollView,
  View,
  Text,
  TextInput,
  TouchableOpacity,
  SafeAreaView,
  StatusBar,
  RefreshControl,
  ActivityIndicator,
  Modal,
} from 'react-native';
import { useRouter } from 'expo-router';
import { BrandColors, FontFamily, Radius } from '@/constants/theme';
import { SymbolView } from 'expo-symbols';
import { useAuth } from '@/context/AuthContext';
import { getTransactions } from '@/services/api';
import { TransactionListSkeleton } from '@/components/Skeleton';

interface TransactionRecord {
  id: string | number;
  n: string;
  cat: string;
  sub: string;
  a: string;
  amount: number;
  inc: boolean;
  st: 'ok' | 'pend' | 'fail';
  ic: any;
  ref: string;
  recipient_name?: string;
  recipient_bank?: string;
  recipient_account?: string;
}

export default function HistoryScreen() {
  const router = useRouter();
  const { token, refreshUser, showToast } = useAuth();
  const [searchQuery, setSearchQuery] = useState('');
  const [activeFilter, setActiveFilter] = useState('All');
  const [loading, setLoading] = useState(false);
  const [transactions, setTransactions] = useState<TransactionRecord[]>([]);

  // Advanced Filter Modal State (Page 87: Transaction Filters)
  const [showFilterModal, setShowFilterModal] = useState(false);
  const [selectedCategory, setSelectedCategory] = useState('All');
  const [selectedStatus, setSelectedStatus] = useState('All');

  // Selected Transaction for Quick Action (Pages 88, 89)
  const [actionTx, setActionTx] = useState<TransactionRecord | null>(null);

  const filters = ['All', 'Pending', 'Failed', 'Refunds', 'Money in', 'Money out', 'Bills'];
  const categoriesList = ['All', 'Transfer', 'Airtime', 'Data', 'Electricity', 'Cable TV', 'Card'];
  const statusList = ['All', 'Successful', 'Pending', 'Failed'];

  const getIconForCategory = (cat: string, isCredit: boolean) => {
    if (isCredit) return 'arrow.down.left';
    const lower = cat.toLowerCase();
    if (lower.includes('electric')) return 'bolt.fill';
    if (lower.includes('cable') || lower.includes('tv')) return 'tv.fill';
    if (lower.includes('airtime')) return 'phone.fill';
    if (lower.includes('data')) return 'wifi';
    if (lower.includes('card')) return 'creditcard.fill';
    if (lower.includes('number')) return 'phone.circle.fill';
    return 'arrow.up.right';
  };

  const fetchHistory = useCallback(async () => {
    try {
      setLoading(true);
      const res = await getTransactions(undefined, token);
      if (res?.success && Array.isArray(res.data) && res.data.length > 0) {
        const mapped = res.data.map((t: any) => {
          const isCredit = t.is_credit || t.type === 'credit';
          const status = t.status === 'successful' ? 'ok' : t.status === 'pending' ? 'pend' : 'fail';
          const sign = isCredit ? '+' : '−';
          return {
            id: t.id,
            n: t.title || (isCredit ? 'Money In' : 'Money Out'),
            cat: t.category || (isCredit ? 'Transfer in' : 'Transfer out'),
            sub: t.formatted_date || (status === 'pend' ? 'Pending' : 'Completed'),
            a: `${sign}₦${Number(t.amount).toLocaleString('en-NG', { minimumFractionDigits: 2 })}`,
            amount: Number(t.amount),
            inc: isCredit,
            st: status as 'ok' | 'pend' | 'fail',
            ic: getIconForCategory(t.category || '', isCredit),
            ref: t.reference,
            recipient_name: t.recipient_name,
            recipient_bank: t.recipient_bank,
            recipient_account: t.recipient_account,
          };
        });
        setTransactions(mapped);
      }
    } catch (e) {
      console.warn('Error fetching history:', e);
    } finally {
      setLoading(false);
    }
  }, [token]);

  useEffect(() => {
    fetchHistory();
  }, [fetchHistory]);

  const onRefresh = async () => {
    await fetchHistory();
    await refreshUser?.();
  };

  // Filter transactions
  const filteredTransactions = transactions.filter((tx) => {
    // Search query
    if (searchQuery.trim().length > 0) {
      const q = searchQuery.toLowerCase();
      const matchName = tx.n.toLowerCase().includes(q);
      const matchCat = tx.cat.toLowerCase().includes(q);
      const matchRef = tx.ref.toLowerCase().includes(q);
      if (!matchName && !matchCat && !matchRef) return false;
    }

    // Modal filters
    if (selectedCategory !== 'All' && !tx.cat.toLowerCase().includes(selectedCategory.toLowerCase())) {
      return false;
    }
    if (selectedStatus === 'Successful' && tx.st !== 'ok') return false;
    if (selectedStatus === 'Pending' && tx.st !== 'pend') return false;
    if (selectedStatus === 'Failed' && tx.st !== 'fail') return false;

    // Carousel sub-tab filter
    if (activeFilter === 'Pending') return tx.st === 'pend';
    if (activeFilter === 'Failed') return tx.st === 'fail';
    if (activeFilter === 'Refunds') return tx.cat.toLowerCase().includes('refund') || tx.n.toLowerCase().includes('refund') || (tx.inc && tx.cat.toLowerCase().includes('reversal'));
    if (activeFilter === 'Money in') return tx.inc;
    if (activeFilter === 'Money out') return !tx.inc && tx.st !== 'fail';
    if (activeFilter === 'Bills') return ['Electricity', 'Cable TV', 'Airtime', 'Data', 'Exam PIN', 'Gift card'].some((c) => tx.cat.includes(c));

    return true;
  });

  const handleOpenReceipt = (tx: TransactionRecord) => {
    if (tx.st === 'fail' || tx.st === 'pend') {
      setActionTx(tx);
      return;
    }

    router.push({
      pathname: '/receipt' as any,
      params: {
        title: tx.n,
        amount: String(tx.amount),
        type: tx.cat,
        status: tx.st === 'ok' ? 'successful' : tx.st === 'pend' ? 'pending' : 'failed',
        reference: tx.ref,
        recipient_name: tx.recipient_name || tx.n,
        recipient_bank: tx.recipient_bank || 'LedgerPay',
        recipient_account: tx.recipient_account || '',
      },
    });
  };

  const handleRecheckPending = async () => {
    if (!actionTx) return;
    showToast?.('Checking upstream settlement status...');
    await fetchHistory();
    showToast?.('Status updated from interbank clearing switch.');
    setActionTx(null);
  };

  const handleRetryFailed = () => {
    if (!actionTx) return;
    const cat = actionTx.cat.toLowerCase();
    setActionTx(null);
    if (cat.includes('airtime')) {
      router.push('/services/airtime' as any);
    } else if (cat.includes('data')) {
      router.push('/services/data' as any);
    } else if (cat.includes('electric')) {
      router.push('/services/electricity' as any);
    } else if (cat.includes('cable')) {
      router.push('/services/cable' as any);
    } else {
      router.push('/transfer' as any);
    }
  };

  const handleDispute = () => {
    if (!actionTx) return;
    const ref = actionTx.ref;
    setActionTx(null);
    router.push({
      pathname: '/help' as any,
      params: { ref },
    });
  };

  return (
    <SafeAreaView style={styles.safeArea}>
      <StatusBar barStyle="dark-content" />

      {/* Screen Title & Action Bar (Pages 85, 91) */}
      <View style={styles.titleBar}>
        <View>
          <Text style={styles.screenTitle}>Activity</Text>
          <Text style={styles.screenSub}>Unified transaction activity & wallet ledger</Text>
        </View>

        <View style={styles.titleActions}>
          <TouchableOpacity
            style={styles.iconBtn}
            onPress={() => setShowFilterModal(true)}
            activeOpacity={0.8}
          >
            <SymbolView
              name={{ ios: 'line.3.horizontal.decrease.circle', android: 'filter_list', web: 'filter_list' } as any}
              size={20}
              tintColor={selectedCategory !== 'All' || selectedStatus !== 'All' ? BrandColors.evergreen : BrandColors.navy}
            />
          </TouchableOpacity>

          <TouchableOpacity
            style={styles.iconBtn}
            onPress={() => router.push('/statement' as any)}
            activeOpacity={0.8}
          >
            <SymbolView
              name={{ ios: 'arrow.down.doc', android: 'download', web: 'download' } as any}
              size={20}
              tintColor={BrandColors.navy}
            />
          </TouchableOpacity>
        </View>
      </View>

      <View style={styles.container}>
        {/* Search Bar */}
        <View style={styles.searchBar}>
          <SymbolView
            name={{ ios: 'magnifyingglass', android: 'search', web: 'search' } as any}
            size={18}
            tintColor={BrandColors.steel}
          />
          <TextInput
            style={styles.searchInput}
            placeholder="Search by name, ref, or amount"
            placeholderTextColor={BrandColors.steel}
            value={searchQuery}
            onChangeText={setSearchQuery}
          />
          {searchQuery.length > 0 && (
            <TouchableOpacity onPress={() => setSearchQuery('')}>
              <SymbolView
                name={{ ios: 'xmark.circle.fill', android: 'cancel', web: 'cancel' } as any}
                size={16}
                tintColor={BrandColors.steel}
              />
            </TouchableOpacity>
          )}
        </View>

        {/* Filter Pills Carousel (Pages 85, 88, 89, 90) */}
        <ScrollView
          horizontal
          showsHorizontalScrollIndicator={false}
          contentContainerStyle={styles.filterTrack}
        >
          {filters.map((fil) => {
            const isSelected = activeFilter === fil;
            return (
              <TouchableOpacity
                key={fil}
                style={[
                  styles.filterPill,
                  {
                    backgroundColor: isSelected ? BrandColors.navy : BrandColors.white,
                  },
                ]}
                onPress={() => setActiveFilter(fil)}
                activeOpacity={0.8}
              >
                <Text
                  style={[
                    styles.filterText,
                    {
                      color: isSelected ? BrandColors.white : BrandColors.navy,
                      fontFamily: isSelected ? FontFamily.semiBold : FontFamily.medium,
                    },
                  ]}
                >
                  {fil}
                </Text>
              </TouchableOpacity>
            );
          })}
        </ScrollView>

        {/* Transactions List */}
        <ScrollView
          contentContainerStyle={styles.listContent}
          showsVerticalScrollIndicator={false}
          refreshControl={<RefreshControl refreshing={loading} onRefresh={onRefresh} tintColor={BrandColors.evergreen} />}
        >
          {loading && transactions.length === 0 ? (
            <TransactionListSkeleton count={6} />
          ) : filteredTransactions.length === 0 ? (
            <View style={styles.emptyWrap}>
              <SymbolView
                name={{ ios: 'tray', android: 'inbox', web: 'inbox' } as any}
                size={40}
                tintColor={BrandColors.steel}
              />
              <Text style={styles.emptyTitle}>No transactions found</Text>
              <Text style={styles.emptyDesc}>Try adjusting your filter or search query</Text>
            </View>
          ) : (
            <View style={styles.cardBox}>
              {filteredTransactions.map((tx, idx) => {
                const isFail = tx.st === 'fail';
                const isPend = tx.st === 'pend';

                return (
                  <TouchableOpacity
                    key={tx.id || idx}
                    style={[
                      styles.txRow,
                      idx === filteredTransactions.length - 1 && { borderBottomWidth: 0 },
                    ]}
                    onPress={() => handleOpenReceipt(tx)}
                    activeOpacity={0.7}
                  >
                    <View
                      style={[
                        styles.iconWrap,
                        {
                          backgroundColor: tx.inc
                            ? BrandColors.mint
                            : isFail
                            ? BrandColors.errorBg
                            : isPend
                            ? '#FEF3C7'
                            : BrandColors.mist,
                        },
                      ]}
                    >
                      <SymbolView
                        name={tx.ic}
                        size={18}
                        tintColor={
                          tx.inc
                            ? BrandColors.evergreen
                            : isFail
                            ? BrandColors.error
                            : isPend
                            ? '#B45309'
                            : BrandColors.navy
                        }
                      />
                    </View>

                    <View style={styles.infoCol}>
                      <Text style={styles.txTitle} numberOfLines={1}>
                        {tx.n}
                      </Text>
                      <View style={styles.subRow}>
                        <Text style={styles.txSub}>{tx.sub}</Text>
                        {isPend && (
                          <View style={styles.pendBadge}>
                            <Text style={styles.pendBadgeText}>Pending</Text>
                          </View>
                        )}
                        {isFail && (
                          <View style={styles.failBadge}>
                            <Text style={styles.failBadgeText}>Failed</Text>
                          </View>
                        )}
                      </View>
                    </View>

                    <View style={styles.amountCol}>
                      <Text
                        style={[
                          styles.amountText,
                          {
                            color: tx.inc
                              ? BrandColors.evergreen
                              : isFail
                              ? BrandColors.error
                              : isPend
                              ? '#B45309'
                              : BrandColors.navy,
                          },
                        ]}
                      >
                        {tx.a}
                      </Text>
                      <SymbolView
                        name={{ ios: 'chevron.right', android: 'chevron_right', web: 'chevron_right' } as any}
                        size={14}
                        tintColor={BrandColors.steel}
                      />
                    </View>
                  </TouchableOpacity>
                );
              })}
            </View>
          )}
        </ScrollView>
      </View>

      {/* Advanced Filter Modal (Page 87: Transaction Filters) */}
      <Modal visible={showFilterModal} transparent animationType="slide">
        <View style={styles.modalOverlay}>
          <View style={styles.modalContent}>
            <View style={styles.modalHeader}>
              <Text style={styles.modalTitle}>Filter Transactions</Text>
              <TouchableOpacity onPress={() => setShowFilterModal(false)}>
                <SymbolView
                  name={{ ios: 'xmark', android: 'close', web: 'close' } as any}
                  size={20}
                  tintColor={BrandColors.navy}
                />
              </TouchableOpacity>
            </View>

            <Text style={styles.modalSectionLabel}>Product / Category</Text>
            <View style={styles.chipGrid}>
              {categoriesList.map((cat) => (
                <TouchableOpacity
                  key={cat}
                  style={[
                    styles.chip,
                    selectedCategory === cat && styles.chipActive,
                  ]}
                  onPress={() => setSelectedCategory(cat)}
                >
                  <Text style={[styles.chipText, selectedCategory === cat && styles.chipTextActive]}>
                    {cat}
                  </Text>
                </TouchableOpacity>
              ))}
            </View>

            <Text style={styles.modalSectionLabel}>Status</Text>
            <View style={styles.chipGrid}>
              {statusList.map((st) => (
                <TouchableOpacity
                  key={st}
                  style={[
                    styles.chip,
                    selectedStatus === st && styles.chipActive,
                  ]}
                  onPress={() => setSelectedStatus(st)}
                >
                  <Text style={[styles.chipText, selectedStatus === st && styles.chipTextActive]}>
                    {st}
                  </Text>
                </TouchableOpacity>
              ))}
            </View>

            <View style={styles.modalFooter}>
              <TouchableOpacity
                style={styles.resetBtn}
                onPress={() => {
                  setSelectedCategory('All');
                  setSelectedStatus('All');
                  setShowFilterModal(false);
                }}
              >
                <Text style={styles.resetBtnText}>Reset</Text>
              </TouchableOpacity>

              <TouchableOpacity
                style={styles.applyFilterBtn}
                onPress={() => setShowFilterModal(false)}
              >
                <Text style={styles.applyFilterBtnText}>Apply Filters</Text>
              </TouchableOpacity>
            </View>
          </View>
        </View>
      </Modal>

      {/* Pending / Failed Resolution Action Sheet (Pages 88, 89) */}
      <Modal visible={actionTx !== null} transparent animationType="fade">
        <View style={styles.modalOverlay}>
          <View style={styles.modalContent}>
            <View style={styles.modalHeader}>
              <Text style={styles.modalTitle}>
                {actionTx?.st === 'pend' ? 'Pending Confirmation' : 'Failed Purchase Resolution'}
              </Text>
              <TouchableOpacity onPress={() => setActionTx(null)}>
                <SymbolView
                  name={{ ios: 'xmark', android: 'close', web: 'close' } as any}
                  size={20}
                  tintColor={BrandColors.navy}
                />
              </TouchableOpacity>
            </View>

            <Text style={styles.actionModalDesc}>
              {actionTx?.st === 'pend'
                ? 'This transaction is awaiting switch settlement. Tap below to query the interbank switch now.'
                : 'This transaction did not succeed. Unsettled debits auto-reverse into your wallet within 24 hours.'}
            </Text>

            <View style={styles.actionModalBox}>
              <Text style={styles.actionModalTxTitle}>{actionTx?.n}</Text>
              <Text style={styles.actionModalTxAmount}>{actionTx?.a}</Text>
              <Text style={styles.actionModalTxRef}>Ref: {actionTx?.ref}</Text>
            </View>

            <View style={styles.actionBtnStack}>
              {actionTx?.st === 'pend' ? (
                <TouchableOpacity style={styles.primaryActionBtn} onPress={handleRecheckPending}>
                  <Text style={styles.primaryActionBtnText}>Recheck Status Now</Text>
                </TouchableOpacity>
              ) : (
                <TouchableOpacity style={styles.primaryActionBtn} onPress={handleRetryFailed}>
                  <Text style={styles.primaryActionBtnText}>Retry Purchase</Text>
                </TouchableOpacity>
              )}

              <TouchableOpacity style={styles.disputeActionBtn} onPress={handleDispute}>
                <Text style={styles.disputeActionBtnText}>Report Dispute / Open Ticket</Text>
              </TouchableOpacity>

              <TouchableOpacity
                style={styles.secondaryActionBtn}
                onPress={() => {
                  const tx = actionTx;
                  setActionTx(null);
                  if (tx) {
                    router.push({
                      pathname: '/receipt' as any,
                      params: {
                        title: tx.n,
                        amount: String(tx.amount),
                        type: tx.cat,
                        status: tx.st === 'ok' ? 'successful' : tx.st === 'pend' ? 'pending' : 'failed',
                        reference: tx.ref,
                        recipient_name: tx.recipient_name || tx.n,
                        recipient_bank: tx.recipient_bank || 'LedgerPay',
                        recipient_account: tx.recipient_account || '',
                      },
                    });
                  }
                }}
              >
                <Text style={styles.secondaryActionBtnText}>View Full Receipt</Text>
              </TouchableOpacity>
            </View>
          </View>
        </View>
      </Modal>
    </SafeAreaView>
  );
}

const styles = StyleSheet.create({
  safeArea: {
    flex: 1,
    backgroundColor: BrandColors.mist,
  },
  titleBar: {
    paddingHorizontal: 20,
    paddingTop: 12,
    paddingBottom: 8,
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
  },
  screenTitle: {
    fontFamily: FontFamily.bold,
    fontSize: 24,
    color: BrandColors.navy,
    letterSpacing: -0.5,
  },
  screenSub: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: BrandColors.steel,
    marginTop: 1,
  },
  titleActions: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 8,
  },
  iconBtn: {
    width: 38,
    height: 38,
    borderRadius: Radius.pill,
    backgroundColor: BrandColors.white,
    alignItems: 'center',
    justifyContent: 'center',
    shadowColor: BrandColors.navy,
    shadowOffset: { width: 0, height: 1 },
    shadowOpacity: 0.05,
    shadowRadius: 3,
    elevation: 1,
  },
  container: {
    flex: 1,
  },
  searchBar: {
    height: 46,
    backgroundColor: BrandColors.white,
    borderRadius: Radius.pill,
    flexDirection: 'row',
    alignItems: 'center',
    paddingHorizontal: 16,
    gap: 10,
    marginHorizontal: 20,
    marginBottom: 12,
    shadowColor: BrandColors.navy,
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.04,
    shadowRadius: 5,
    elevation: 2,
  },
  searchInput: {
    flex: 1,
    fontFamily: FontFamily.regular,
    fontSize: 14,
    color: BrandColors.navy,
    paddingVertical: 0,
  },
  filterTrack: {
    paddingHorizontal: 20,
    gap: 8,
    paddingBottom: 12,
  },
  filterPill: {
    paddingHorizontal: 16,
    paddingVertical: 8,
    borderRadius: Radius.pill,
    shadowColor: BrandColors.navy,
    shadowOffset: { width: 0, height: 1 },
    shadowOpacity: 0.03,
    shadowRadius: 3,
    elevation: 1,
  },
  filterText: {
    fontSize: 13,
  },
  listContent: {
    paddingHorizontal: 20,
    paddingBottom: 32,
  },
  cardBox: {
    backgroundColor: BrandColors.white,
    borderRadius: 14,
    overflow: 'hidden',
    shadowColor: BrandColors.navy,
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.04,
    shadowRadius: 6,
    elevation: 2,
  },
  txRow: {
    flexDirection: 'row',
    alignItems: 'center',
    paddingHorizontal: 14,
    paddingVertical: 13,
    borderBottomWidth: 1,
    borderBottomColor: BrandColors.cloud,
    gap: 12,
  },
  iconWrap: {
    width: 38,
    height: 38,
    borderRadius: 19,
    alignItems: 'center',
    justifyContent: 'center',
  },
  infoCol: {
    flex: 1,
    minWidth: 0,
  },
  txTitle: {
    fontFamily: FontFamily.medium,
    fontSize: 14,
    color: BrandColors.navy,
  },
  subRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 6,
    marginTop: 2,
  },
  txSub: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: BrandColors.steel,
  },
  pendBadge: {
    backgroundColor: '#FEF3C7',
    paddingHorizontal: 6,
    paddingVertical: 1,
    borderRadius: 4,
  },
  pendBadgeText: {
    fontSize: 10,
    fontFamily: FontFamily.semiBold,
    color: '#B45309',
  },
  failBadge: {
    backgroundColor: BrandColors.errorBg,
    paddingHorizontal: 6,
    paddingVertical: 1,
    borderRadius: 4,
  },
  failBadgeText: {
    fontSize: 10,
    fontFamily: FontFamily.semiBold,
    color: BrandColors.error,
  },
  amountCol: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 6,
  },
  amountText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 14,
  },
  emptyWrap: {
    paddingVertical: 48,
    alignItems: 'center',
    justifyContent: 'center',
    gap: 8,
  },
  emptyTitle: {
    fontFamily: FontFamily.semiBold,
    fontSize: 16,
    color: BrandColors.navy,
  },
  emptyDesc: {
    fontFamily: FontFamily.regular,
    fontSize: 13,
    color: BrandColors.steel,
  },

  // Modal Styles
  modalOverlay: {
    flex: 1,
    backgroundColor: 'rgba(16, 29, 50, 0.45)',
    justifyContent: 'flex-end',
  },
  modalContent: {
    backgroundColor: BrandColors.white,
    borderTopLeftRadius: 24,
    borderTopRightRadius: 24,
    padding: 24,
    maxHeight: '80%',
  },
  modalHeader: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    marginBottom: 16,
  },
  modalTitle: {
    fontFamily: FontFamily.bold,
    fontSize: 18,
    color: BrandColors.navy,
  },
  modalSectionLabel: {
    fontFamily: FontFamily.semiBold,
    fontSize: 13,
    color: BrandColors.steel,
    textTransform: 'uppercase',
    letterSpacing: 0.5,
    marginTop: 12,
    marginBottom: 8,
  },
  chipGrid: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    gap: 8,
  },
  chip: {
    paddingHorizontal: 14,
    paddingVertical: 8,
    borderRadius: Radius.pill,
    backgroundColor: BrandColors.mist,
    borderWidth: 1,
    borderColor: BrandColors.cloud,
  },
  chipActive: {
    backgroundColor: BrandColors.navy,
    borderColor: BrandColors.navy,
  },
  chipText: {
    fontSize: 13,
    fontFamily: FontFamily.medium,
    color: BrandColors.navy,
  },
  chipTextActive: {
    color: BrandColors.white,
    fontFamily: FontFamily.semiBold,
  },
  modalFooter: {
    flexDirection: 'row',
    gap: 12,
    marginTop: 24,
  },
  resetBtn: {
    flex: 1,
    paddingVertical: 14,
    borderRadius: Radius.md,
    backgroundColor: BrandColors.mist,
    alignItems: 'center',
  },
  resetBtnText: {
    fontFamily: FontFamily.semiBold,
    color: BrandColors.navy,
    fontSize: 14,
  },
  applyFilterBtn: {
    flex: 2,
    paddingVertical: 14,
    borderRadius: Radius.md,
    backgroundColor: BrandColors.navy,
    alignItems: 'center',
  },
  applyFilterBtnText: {
    fontFamily: FontFamily.bold,
    color: BrandColors.white,
    fontSize: 14,
  },

  // Action Modal Styles
  actionModalDesc: {
    fontFamily: FontFamily.regular,
    fontSize: 13,
    color: BrandColors.steel,
    lineHeight: 18,
    marginBottom: 16,
  },
  actionModalBox: {
    padding: 16,
    borderRadius: 14,
    backgroundColor: BrandColors.mist,
    marginBottom: 20,
    gap: 4,
  },
  actionModalTxTitle: {
    fontFamily: FontFamily.semiBold,
    fontSize: 15,
    color: BrandColors.navy,
  },
  actionModalTxAmount: {
    fontFamily: FontFamily.bold,
    fontSize: 18,
    color: BrandColors.navy,
  },
  actionModalTxRef: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: BrandColors.steel,
  },
  actionBtnStack: {
    gap: 10,
  },
  primaryActionBtn: {
    paddingVertical: 14,
    borderRadius: Radius.md,
    backgroundColor: BrandColors.navy,
    alignItems: 'center',
  },
  primaryActionBtnText: {
    fontFamily: FontFamily.bold,
    fontSize: 14,
    color: BrandColors.white,
  },
  disputeActionBtn: {
    paddingVertical: 14,
    borderRadius: Radius.md,
    backgroundColor: '#FEE2E2',
    alignItems: 'center',
  },
  disputeActionBtnText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 14,
    color: BrandColors.error,
  },
  secondaryActionBtn: {
    paddingVertical: 14,
    borderRadius: Radius.md,
    backgroundColor: BrandColors.mist,
    alignItems: 'center',
  },
  secondaryActionBtnText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 14,
    color: BrandColors.navy,
  },
});
