import React, { useState, useEffect, useCallback } from 'react';
import {
  StyleSheet,
  View,
  Text,
  TextInput,
  TouchableOpacity,
  ScrollView,
  SafeAreaView,
  StatusBar,
  ActivityIndicator,
} from 'react-native';
import { useRouter } from 'expo-router';
import { BrandColors, FontFamily, Radius } from '@/constants/theme';
import { SymbolView } from 'expo-symbols';
import { useAuth } from '@/context/AuthContext';
import { searchLedgerPay } from '@/services/api';

export default function SearchScreen() {
  const router = useRouter();
  const { token, showToast } = useAuth();

  const [query, setQuery] = useState('');
  const [loading, setLoading] = useState(false);
  const [services, setServices] = useState<any[]>([]);
  const [transactions, setTransactions] = useState<any[]>([]);

  // Default suggested services when query is empty
  const defaultServices = [
    { name: 'Send Money', cat: 'Transfer', route: '/transfer', icon: 'arrow.up.right' },
    { name: 'Buy Airtime', cat: 'Bills', route: '/services/airtime', icon: 'phone.fill' },
    { name: 'Buy Data', cat: 'Bills', route: '/services/data', icon: 'wifi' },
    { name: 'Electricity Bill', cat: 'Bills', route: '/services/electricity', icon: 'bolt.fill' },
    { name: 'Cable TV', cat: 'Bills', route: '/services/cable', icon: 'tv.fill' },
    { name: 'Virtual Cards', cat: 'Cards', route: '/cards', icon: 'creditcard.fill' },
    { name: 'Virtual Numbers', cat: 'Digital', route: '/numbers', icon: 'message.fill' },
    { name: 'Exam PINs & Gift Cards', cat: 'Digital', route: '/products', icon: 'gift.fill' },
    { name: 'Social Boost', cat: 'Promotion', route: '/services/social', icon: 'flame.fill' },
    { name: 'Flights', cat: 'Travel', route: '/services/flights', icon: 'airplane' },
    { name: 'Intercity Bus', cat: 'Travel', route: '/services/bus', icon: 'bus.fill' },
  ];

  const performSearch = useCallback(async (q: string) => {
    if (!q.trim()) {
      setServices([]);
      setTransactions([]);
      setLoading(false);
      return;
    }

    setLoading(true);
    try {
      const res = await searchLedgerPay(q.trim(), token);
      if (res?.success && res.data) {
        setServices(res.data.services || []);
        setTransactions(res.data.transactions || []);
      } else {
        setServices([]);
        setTransactions([]);
      }
    } catch (e) {
      // quiet fallback
    } finally {
      setLoading(false);
    }
  }, [token]);

  useEffect(() => {
    const handler = setTimeout(() => {
      performSearch(query);
    }, 280);

    return () => clearTimeout(handler);
  }, [query, performSearch]);

  const handleOpenTransaction = (tx: any) => {
    router.push({
      pathname: '/receipt',
      params: {
        title: tx.title,
        amount: String(tx.amount),
        type: tx.type,
        status: tx.status,
        date: tx.date || 'Today',
        reference: tx.reference,
        category: tx.category,
      },
    });
  };

  return (
    <SafeAreaView style={styles.safeArea}>
      <StatusBar barStyle="dark-content" />

      {/* Search Header Bar */}
      <View style={styles.headerBar}>
        <TouchableOpacity
          style={styles.backBtn}
          onPress={() => router.back()}
          activeOpacity={0.7}
        >
          <SymbolView
            name={{ ios: 'chevron.left', android: 'arrow_back', web: 'arrow_back' } as any}
            size={20}
            tintColor={BrandColors.navy}
          />
        </TouchableOpacity>

        <View style={styles.inputContainer}>
          <SymbolView
            name={{ ios: 'magnifyingglass', android: 'search', web: 'search' } as any}
            size={18}
            tintColor={BrandColors.steel}
          />
          <TextInput
            style={styles.searchInput}
            placeholder="Search services, bills, transfers..."
            placeholderTextColor={BrandColors.steel}
            value={query}
            onChangeText={setQuery}
            autoFocus
            returnKeyType="search"
          />
          {query.length > 0 && (
            <TouchableOpacity onPress={() => setQuery('')} hitSlop={{ top: 8, bottom: 8, left: 8, right: 8 }}>
              <SymbolView
                name={{ ios: 'xmark.circle.fill', android: 'cancel', web: 'cancel' } as any}
                size={16}
                tintColor={BrandColors.steel}
              />
            </TouchableOpacity>
          )}
        </View>
      </View>

      <ScrollView
        contentContainerStyle={styles.scrollContent}
        keyboardShouldPersistTaps="handled"
        showsVerticalScrollIndicator={false}
      >
        {loading && (
          <View style={styles.loadingWrap}>
            <ActivityIndicator size="small" color={BrandColors.navy} />
            <Text style={styles.loadingText}>Searching LedgerPay...</Text>
          </View>
        )}

        {/* Empty Query State -> Quick Shortcuts */}
        {!query.trim() && !loading && (
          <View>
            <Text style={styles.sectionTitle}>Popular Services</Text>
            <View style={styles.servicesGrid}>
              {defaultServices.map((item, idx) => (
                <TouchableOpacity
                  key={idx}
                  style={styles.serviceItem}
                  onPress={() => router.push(item.route as any)}
                  activeOpacity={0.75}
                >
                  <View style={styles.serviceIconWrap}>
                    <SymbolView
                      name={{ ios: item.icon, android: 'star', web: 'star' } as any}
                      size={18}
                      tintColor={BrandColors.navy}
                    />
                  </View>
                  <View style={styles.serviceTextWrap}>
                    <Text style={styles.serviceName}>{item.name}</Text>
                    <Text style={styles.serviceCat}>{item.cat}</Text>
                  </View>
                  <SymbolView
                    name={{ ios: 'chevron.right', android: 'chevron_right', web: 'chevron_right' } as any}
                    size={14}
                    tintColor={BrandColors.steel}
                  />
                </TouchableOpacity>
              ))}
            </View>
          </View>
        )}

        {/* Query Active -> Search Results */}
        {query.trim().length > 0 && !loading && (
          <View style={styles.resultsContainer}>
            {/* Matching Services */}
            {services.length > 0 && (
              <View style={styles.sectionBlock}>
                <Text style={styles.sectionTitle}>Services & Products</Text>
                <View style={styles.cardList}>
                  {services.map((s, idx) => (
                    <TouchableOpacity
                      key={idx}
                      style={styles.resultRow}
                      onPress={() => router.push(s.route as any)}
                      activeOpacity={0.75}
                    >
                      <View style={styles.serviceIconWrap}>
                        <SymbolView
                          name={{ ios: 'sparkles', android: 'star', web: 'star' } as any}
                          size={18}
                          tintColor={BrandColors.navy}
                        />
                      </View>
                      <View style={{ flex: 1 }}>
                        <Text style={styles.resultTitle}>{s.name}</Text>
                        <Text style={styles.resultDesc}>{s.desc || s.cat}</Text>
                      </View>
                      <SymbolView
                        name={{ ios: 'chevron.right', android: 'chevron_right', web: 'chevron_right' } as any}
                        size={14}
                        tintColor={BrandColors.steel}
                      />
                    </TouchableOpacity>
                  ))}
                </View>
              </View>
            )}

            {/* Matching Transactions */}
            {transactions.length > 0 && (
              <View style={styles.sectionBlock}>
                <Text style={styles.sectionTitle}>Transactions</Text>
                <View style={styles.cardList}>
                  {transactions.map((tx, idx) => (
                    <TouchableOpacity
                      key={idx}
                      style={styles.resultRow}
                      onPress={() => handleOpenTransaction(tx)}
                      activeOpacity={0.75}
                    >
                      <View
                        style={[
                          styles.serviceIconWrap,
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
                          size={16}
                          tintColor={tx.type === 'credit' ? BrandColors.evergreen : BrandColors.navy}
                        />
                      </View>
                      <View style={{ flex: 1 }}>
                        <Text style={styles.resultTitle} numberOfLines={1}>
                          {tx.title}
                        </Text>
                        <Text style={styles.resultDesc}>
                          {tx.category} · {tx.date}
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
              </View>
            )}

            {/* No matches found */}
            {services.length === 0 && transactions.length === 0 && (
              <View style={styles.emptyWrap}>
                <SymbolView
                  name={{ ios: 'magnifyingglass', android: 'search', web: 'search' } as any}
                  size={42}
                  tintColor={BrandColors.steel}
                />
                <Text style={styles.emptyTitle}>No results found</Text>
                <Text style={styles.emptyDesc}>
                  We couldn't find any services or transactions matching "{query}". Check the spelling or try another keyword.
                </Text>
              </View>
            )}
          </View>
        )}
      </ScrollView>
    </SafeAreaView>
  );
}

const styles = StyleSheet.create({
  safeArea: {
    flex: 1,
    backgroundColor: BrandColors.mist,
  },
  headerBar: {
    flexDirection: 'row',
    alignItems: 'center',
    paddingHorizontal: 16,
    paddingVertical: 12,
    backgroundColor: BrandColors.white,
    borderBottomWidth: 1,
    borderBottomColor: BrandColors.fog,
    gap: 12,
  },
  backBtn: {
    width: 36,
    height: 36,
    borderRadius: 18,
    alignItems: 'center',
    justifyContent: 'center',
    backgroundColor: BrandColors.mist,
  },
  inputContainer: {
    flex: 1,
    flexDirection: 'row',
    alignItems: 'center',
    backgroundColor: BrandColors.mist,
    borderRadius: Radius.pill,
    paddingHorizontal: 14,
    height: 44,
    gap: 10,
  },
  searchInput: {
    flex: 1,
    fontFamily: FontFamily.regular,
    fontSize: 14,
    color: BrandColors.navy,
  },
  scrollContent: {
    padding: 18,
    paddingBottom: 40,
  },
  loadingWrap: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'center',
    paddingVertical: 24,
    gap: 10,
  },
  loadingText: {
    fontFamily: FontFamily.medium,
    fontSize: 13,
    color: BrandColors.steel,
  },
  sectionTitle: {
    fontFamily: FontFamily.bold,
    fontSize: 14,
    color: BrandColors.steel,
    textTransform: 'uppercase',
    letterSpacing: 0.5,
    marginBottom: 12,
  },
  servicesGrid: {
    backgroundColor: BrandColors.white,
    borderRadius: Radius.lg,
    paddingVertical: 4,
    borderWidth: 1,
    borderColor: BrandColors.fog,
  },
  serviceItem: {
    flexDirection: 'row',
    alignItems: 'center',
    paddingHorizontal: 16,
    paddingVertical: 13,
    borderBottomWidth: 1,
    borderBottomColor: BrandColors.mist,
    gap: 12,
  },
  serviceIconWrap: {
    width: 38,
    height: 38,
    borderRadius: 12,
    backgroundColor: BrandColors.mist,
    alignItems: 'center',
    justifyContent: 'center',
  },
  serviceTextWrap: {
    flex: 1,
  },
  serviceName: {
    fontFamily: FontFamily.semiBold,
    fontSize: 14,
    color: BrandColors.navy,
  },
  serviceCat: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: BrandColors.steel,
    marginTop: 2,
  },
  resultsContainer: {
    gap: 20,
  },
  sectionBlock: {
    gap: 10,
  },
  cardList: {
    backgroundColor: BrandColors.white,
    borderRadius: Radius.lg,
    borderWidth: 1,
    borderColor: BrandColors.fog,
    overflow: 'hidden',
  },
  resultRow: {
    flexDirection: 'row',
    alignItems: 'center',
    paddingHorizontal: 16,
    paddingVertical: 13,
    borderBottomWidth: 1,
    borderBottomColor: BrandColors.mist,
    gap: 12,
  },
  resultTitle: {
    fontFamily: FontFamily.semiBold,
    fontSize: 14,
    color: BrandColors.navy,
  },
  resultDesc: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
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
  emptyWrap: {
    alignItems: 'center',
    justifyContent: 'center',
    paddingVertical: 60,
    paddingHorizontal: 24,
    gap: 12,
  },
  emptyTitle: {
    fontFamily: FontFamily.bold,
    fontSize: 16,
    color: BrandColors.navy,
  },
  emptyDesc: {
    fontFamily: FontFamily.regular,
    fontSize: 13,
    color: BrandColors.steel,
    textAlign: 'center',
    lineHeight: 19,
  },
});
