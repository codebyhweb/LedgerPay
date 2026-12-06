import React, { useState, useCallback } from 'react';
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
} from 'react-native';
import { useRouter } from 'expo-router';
import { BrandColors, FontFamily, Radius } from '@/constants/theme';
import { SymbolView } from 'expo-symbols';
import { FundSheet } from '@/components/Sheets';
import { useAuth } from '@/context/AuthContext';
import { getProductsCatalog, getWalletSummary } from '@/services/api';

export default function ProductsScreen() {
  const router = useRouter();
  const { user, token, showToast, refreshUser } = useAuth();
  const [fundSheetVisible, setFundSheetVisible] = useState(false);
  const [activeCategory, setActiveCategory] = useState('All');
  const [searchQuery, setSearchQuery] = useState('');
  const [refreshing, setRefreshing] = useState(false);

  const onRefresh = useCallback(async () => {
    setRefreshing(true);
    try {
      await Promise.all([
        refreshUser?.(),
        getProductsCatalog(),
        getWalletSummary(token),
      ]);
    } finally {
      setRefreshing(false);
    }
  }, [refreshUser, token]);

  const virtualAccount = user?.virtual_account_number ?? '';
  const partnerBank = user?.partner_bank ?? 'Providus Bank';
  const userName = user?.name ?? 'LedgerPay User';

  const categories = ['All', 'Banking', 'Bills', 'Travel', 'Digital', 'Cards'];

  // All Marketplace Services (Screens 16 & 17)
  const payGroups = [
    {
      category: 'Banking',
      title: 'BANKING & TRANSFERS',
      items: [
        {
          ic: 'arrow.up.right',
          t: 'Transfer Money',
          d: 'Instant to any Nigerian bank',
          go: () => router.push('/transfer'),
        },
        {
          ic: 'plus',
          t: 'Add Money',
          d: 'Bank transfer & card funding',
          go: () => setFundSheetVisible(true),
        },
        {
          ic: 'building.columns.fill',
          t: 'Withdraw to Bank',
          d: 'Sweep to verified account',
          go: () => router.push('/wallet'),
        },
        {
          ic: 'person.2.fill',
          t: 'Beneficiaries',
          d: 'Manage saved recipients',
          go: () => router.push('/beneficiaries'),
        },
      ],
    },
    {
      category: 'Bills',
      title: 'UTILITIES & BILL PAYMENTS',
      items: [
        {
          ic: 'phone.fill',
          t: 'Buy Airtime',
          d: 'MTN, Airtel, Glo, 9mobile',
          go: () => router.push('/services/airtime'),
        },
        {
          ic: 'wifi',
          t: 'Buy Data Bundles',
          d: 'Daily, weekly & monthly plans',
          go: () => router.push('/services/data'),
        },
        {
          ic: 'bolt.fill',
          t: 'Electricity Tokens',
          d: 'All 11 DISCOs instant recharge',
          go: () => router.push('/services/electricity'),
        },
        {
          ic: 'tv.fill',
          t: 'Cable TV Subscription',
          d: 'DStv, GOtv, StarTimes renewals',
          go: () => router.push('/services/cable'),
        },
      ],
    },
    {
      category: 'Travel',
      title: 'TRAVEL & COMMUTE',
      items: [
        {
          ic: 'airplane',
          t: 'Flight Bookings',
          d: 'Local & international tickets',
          go: () => router.push('/services/flights'),
        },
        {
          ic: 'bus.fill',
          t: 'Interstate Bus Travel',
          d: 'Major bus terminal lines',
          go: () => router.push('/services/bus'),
        },
      ],
    },
    {
      category: 'Cards',
      title: 'VIRTUAL DEBIT CARDS',
      items: [
        {
          ic: 'creditcard.fill',
          t: 'USD & NGN Cards',
          d: 'Global spending & subscriptions',
          go: () => router.push('/cards' as any),
        },
      ],
    },
    {
      category: 'Digital',
      title: 'DIGITAL SERVICES & GROWTH',
      items: [
        {
          ic: 'simcard.fill',
          t: 'Virtual Numbers',
          d: 'US, UK, CA for SMS OTPs',
          go: () => router.push('/numbers' as any),
        },
        {
          ic: 'heart.fill',
          t: 'Social Boost',
          d: 'Followers, likes & engagement',
          go: () => router.push('/services/social'),
        },
        {
          ic: 'gift.fill',
          t: 'Gift Cards Marketplace',
          d: 'Apple, Steam, Amazon & Google',
          go: () => router.push('/products' as any),
        },
        {
          ic: 'graduationcap.fill',
          t: 'Exam PINs',
          d: 'WAEC, NECO, JAMB & NABTEB',
          go: () => router.push('/products' as any),
        },
      ],
    },
  ];

  return (
    <SafeAreaView style={styles.safeArea}>
      <StatusBar barStyle="dark-content" />

      {/* Screen Title & Header */}
      <View style={styles.headerBar}>
        <View>
          <Text style={styles.headerTitle}>Products Marketplace</Text>
          <Text style={styles.headerSub}>Explore all LedgerPay financial services</Text>
        </View>

        <TouchableOpacity
          style={styles.searchIconBtn}
          onPress={() => router.push('/search' as any)}
          activeOpacity={0.8}
        >
          <SymbolView
            name={{ ios: 'magnifyingglass', android: 'search', web: 'search' } as any}
            size={18}
            tintColor={BrandColors.navy}
          />
        </TouchableOpacity>
      </View>

      {/* Quick Search Input */}
      <View style={styles.searchBar}>
        <SymbolView
          name={{ ios: 'magnifyingglass', android: 'search', web: 'search' } as any}
          size={16}
          tintColor={BrandColors.steel}
        />
        <TextInput
          style={styles.searchInput}
          placeholder="Search services (e.g. Airtime, Electricity, Flight)..."
          placeholderTextColor={BrandColors.steel}
          value={searchQuery}
          onChangeText={setSearchQuery}
        />
      </View>

      {/* Category Pills (Screen 17: Product Categories) */}
      <View style={styles.catTrackWrap}>
        <ScrollView horizontal showsHorizontalScrollIndicator={false} contentContainerStyle={styles.catTrack}>
          {categories.map((cat) => {
            const isSelected = activeCategory === cat;
            return (
              <TouchableOpacity
                key={cat}
                style={[styles.catPill, isSelected && styles.catPillActive]}
                onPress={() => setActiveCategory(cat)}
                activeOpacity={0.8}
              >
                <Text style={[styles.catPillText, isSelected && styles.catPillTextActive]}>
                  {cat}
                </Text>
              </TouchableOpacity>
            );
          })}
        </ScrollView>
      </View>

      {/* Services Grid (Screen 16: Product Marketplace) */}
      <ScrollView
        contentContainerStyle={styles.scrollContent}
        showsVerticalScrollIndicator={false}
        refreshControl={<RefreshControl refreshing={refreshing} onRefresh={onRefresh} tintColor={BrandColors.evergreen} />}
      >
        {payGroups
          .filter((group) => activeCategory === 'All' || group.category === activeCategory)
          .map((group, gIdx) => {
            const filteredItems = group.items.filter((item) =>
              searchQuery ? item.t.toLowerCase().includes(searchQuery.toLowerCase()) || item.d.toLowerCase().includes(searchQuery.toLowerCase()) : true
            );

            if (filteredItems.length === 0) return null;

            return (
              <View key={gIdx} style={styles.groupContainer}>
                <Text style={styles.groupHeader}>{group.title}</Text>
                <View style={styles.gridContainer}>
                  {filteredItems.map((item, iIdx) => (
                    <TouchableOpacity
                      key={iIdx}
                      style={styles.cardItem}
                      onPress={item.go}
                      activeOpacity={0.8}
                    >
                      <View style={styles.iconCircle}>
                        <SymbolView
                          name={item.ic as any}
                          size={20}
                          tintColor={BrandColors.mint}
                        />
                      </View>
                      <Text style={styles.cardTitle}>{item.t}</Text>
                      <Text style={styles.cardDesc} numberOfLines={1}>
                        {item.d}
                      </Text>
                    </TouchableOpacity>
                  ))}
                </View>
              </View>
            );
          })}
      </ScrollView>

      {/* Fund Sheet */}
      <FundSheet
        visible={fundSheetVisible}
        onClose={() => setFundSheetVisible(false)}
        virtualAccount={virtualAccount}
        partnerBank={partnerBank}
        userName={userName}
        showToast={showToast}
        onSelectCard={() => router.push('/wallet')}
        onSelectUssd={() => showToast?.('USSD funding coming soon')}
      />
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
    justifyContent: 'space-between',
    paddingHorizontal: 20,
    paddingTop: 12,
    paddingBottom: 4,
  },
  headerTitle: {
    fontFamily: FontFamily.bold,
    fontSize: 24,
    color: BrandColors.navy,
    letterSpacing: -0.5,
  },
  headerSub: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: BrandColors.steel,
    marginTop: 1,
  },
  searchIconBtn: {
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
  searchBar: {
    height: 44,
    backgroundColor: BrandColors.white,
    borderRadius: Radius.pill,
    flexDirection: 'row',
    alignItems: 'center',
    paddingHorizontal: 16,
    gap: 8,
    marginHorizontal: 20,
    marginTop: 10,
    marginBottom: 8,
    borderWidth: 1,
    borderColor: BrandColors.cloud,
  },
  searchInput: {
    flex: 1,
    fontFamily: FontFamily.regular,
    fontSize: 13,
    color: BrandColors.navy,
    paddingVertical: 0,
  },
  catTrackWrap: {
    borderBottomWidth: 1,
    borderBottomColor: BrandColors.cloud,
    paddingBottom: 8,
  },
  catTrack: {
    paddingHorizontal: 20,
    gap: 8,
  },
  catPill: {
    paddingHorizontal: 14,
    paddingVertical: 6,
    borderRadius: Radius.pill,
    backgroundColor: BrandColors.white,
    borderWidth: 1,
    borderColor: BrandColors.cloud,
  },
  catPillActive: {
    backgroundColor: BrandColors.navy,
    borderColor: BrandColors.navy,
  },
  catPillText: {
    fontSize: 12,
    fontFamily: FontFamily.medium,
    color: BrandColors.navy,
  },
  catPillTextActive: {
    color: BrandColors.white,
    fontFamily: FontFamily.semiBold,
  },
  scrollContent: {
    paddingHorizontal: 20,
    paddingTop: 12,
    paddingBottom: 40,
    gap: 20,
  },
  groupContainer: {
    gap: 10,
  },
  groupHeader: {
    fontFamily: FontFamily.bold,
    fontSize: 11,
    color: BrandColors.steel,
    letterSpacing: 0.8,
  },
  gridContainer: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    gap: 12,
  },
  cardItem: {
    width: '48%',
    backgroundColor: BrandColors.white,
    borderRadius: 16,
    padding: 16,
    borderWidth: 1,
    borderColor: BrandColors.cloud,
    shadowColor: BrandColors.navy,
    shadowOffset: { width: 0, height: 1 },
    shadowOpacity: 0.04,
    shadowRadius: 4,
    elevation: 1,
  },
  iconCircle: {
    width: 38,
    height: 38,
    borderRadius: 12,
    backgroundColor: BrandColors.navy,
    alignItems: 'center',
    justifyContent: 'center',
    marginBottom: 12,
  },
  cardTitle: {
    fontFamily: FontFamily.semiBold,
    fontSize: 14,
    color: BrandColors.navy,
    marginBottom: 2,
  },
  cardDesc: {
    fontFamily: FontFamily.regular,
    fontSize: 11,
    color: BrandColors.steel,
  },
});
