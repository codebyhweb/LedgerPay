import React, { useState } from 'react';
import {
  StyleSheet,
  ScrollView,
  View,
  Text,
  TouchableOpacity,
  SafeAreaView,
  StatusBar,
} from 'react-native';
import { useRouter } from 'expo-router';
import { BrandColors, FontFamily, Radius } from '@/constants/theme';
import { SymbolView } from 'expo-symbols';
import Header from '@/components/Header';
import { ConfirmSheet, PinSheet, ProcessingModal, SuccessModal } from '@/components/Sheets';
import { useAuth } from '@/context/AuthContext';
import { bookFlight } from '@/services/api';

export default function FlightsScreen() {
  const router = useRouter();
  const { user, token, refreshUser, showToast } = useAuth();

  const [tripType, setTripType] = useState<'One way' | 'Round trip'>('One way');
  const [cabinClass, setCabinClass] = useState<'Economy' | 'Business'>('Economy');
  const [swapped, setSwapped] = useState(false);
  const [showResults, setShowResults] = useState(false);

  // Sheets
  const [confirmVisible, setConfirmVisible] = useState(false);
  const [selectedFlight, setSelectedFlight] = useState<any>(null);
  const [pinVisible, setPinVisible] = useState(false);
  const [processing, setProcessing] = useState(false);
  const [successVisible, setSuccessVisible] = useState(false);
  const [refCode, setRefCode] = useState('PTR-FL-7712');

  const fromCity = swapped ? 'Abuja (ABV)' : 'Lagos (LOS)';
  const toCity = swapped ? 'Lagos (LOS)' : 'Abuja (ABV)';
  const routeCodes = swapped ? 'ABV → LOS' : 'LOS → ABV';

  const baseFlights = [
    { air: 'Air Peace', dep: '07:00', arr: '08:10', p: 98500 },
    { air: 'Ibom Air', dep: '09:30', arr: '10:40', p: 112000 },
    { air: 'United Nigeria', dep: '13:15', arr: '14:25', p: 89000 },
    { air: 'Arik Air', dep: '17:45', arr: '18:55', p: 105500 },
  ];

  const handleSelectFlight = (flight: typeof baseFlights[0]) => {
    const mult = (cabinClass === 'Business' ? 2.4 : 1) * (tripType === 'Round trip' ? 1.9 : 1);
    const finalPrice = Math.round(flight.p * mult);
    const fee = 500;
    const total = finalPrice + fee;

    setSelectedFlight({
      air: flight.air,
      dep: flight.dep,
      arr: flight.arr,
      price: finalPrice,
      total,
      fee,
    });
    setConfirmVisible(true);
  };

  const handleConfirm = () => {
    setConfirmVisible(false);
    setPinVisible(true);
  };

  const handlePinComplete = async (pin: string) => {
    setPinVisible(false);
    setProcessing(true);

    try {
      const res = await bookFlight(
        {
          airline: selectedFlight.air,
          from_city: fromCity,
          to_city: toCity,
          trip_type: tripType,
          cabin_class: cabinClass,
          price: selectedFlight.price,
          fee: selectedFlight.fee,
          pin,
        },
        token
      );

      setProcessing(false);
      if (res?.success && res.data) {
        setRefCode(res.data.reference || res.data.pnr);
        setSuccessVisible(true);
        refreshUser?.();
      } else {
        showToast?.(res?.message || 'Flight booking failed');
      }
    } catch (e: any) {
      setProcessing(false);
      showToast?.(e.message || 'Network error during flight booking');
    }
  };

  return (
    <SafeAreaView style={styles.safeArea}>
      <StatusBar barStyle="dark-content" />
      <Header title="Book a flight" />

      <View style={styles.container}>
        <ScrollView contentContainerStyle={styles.scrollContent} showsVerticalScrollIndicator={false}>
          {/* Trip Type Segment */}
          <View style={styles.segTrack}>
            {(['One way', 'Round trip'] as const).map((t) => (
              <TouchableOpacity
                key={t}
                style={[styles.segBtn, tripType === t && styles.segBtnActive]}
                onPress={() => setTripType(t)}
              >
                <Text style={[styles.segBtnText, tripType === t && styles.segBtnTextActive]}>
                  {t}
                </Text>
              </TouchableOpacity>
            ))}
          </View>

          {/* Route Box with Swap Button (Brand DC Line 374-378) */}
          <View style={styles.routeBox}>
            <View style={styles.cityRow}>
              <Text style={styles.cityLabel}>From</Text>
              <Text style={styles.cityName}>{fromCity}</Text>
            </View>

            <View style={[styles.cityRow, { borderBottomWidth: 0 }]}>
              <Text style={styles.cityLabel}>To</Text>
              <Text style={styles.cityName}>{toCity}</Text>
            </View>

            <TouchableOpacity
              style={styles.swapBtn}
              onPress={() => setSwapped(!swapped)}
              activeOpacity={0.85}
            >
              <SymbolView
                name={{ ios: 'arrow.up.arrow.down', android: 'swap_vert', web: 'swap_vert' } as any}
                size={18}
                tintColor={BrandColors.mint}
              />
            </TouchableOpacity>
          </View>

          {/* Date & Passengers Row */}
          <View style={styles.gridTwo}>
            <View style={styles.inputPillBox}>
              <Text style={styles.fieldLabel}>Departure</Text>
              <Text style={styles.inputVal}>Fri, 21 Nov</Text>
            </View>

            <View style={styles.inputPillBox}>
              <Text style={styles.fieldLabel}>Passengers</Text>
              <Text style={styles.inputVal}>1 adult</Text>
            </View>
          </View>

          {/* Cabin Class */}
          <View style={styles.fieldWrap}>
            <Text style={styles.fieldLabel}>Cabin</Text>
            <View style={styles.segTrack}>
              {(['Economy', 'Business'] as const).map((c) => (
                <TouchableOpacity
                  key={c}
                  style={[styles.segBtn, cabinClass === c && styles.segBtnActive]}
                  onPress={() => setCabinClass(c)}
                >
                  <Text style={[styles.segBtnText, cabinClass === c && styles.segBtnTextActive]}>
                    {c}
                  </Text>
                </TouchableOpacity>
              ))}
            </View>
          </View>

          {/* Flight Search Results (Brand DC Line 385-390) */}
          {showResults && (
            <View style={styles.resultsWrap}>
              <View style={styles.resultsHeaderBanner}>
                <Text style={styles.resultsRoute}>{routeCodes}</Text>
                <Text style={styles.resultsMeta}>Fri 21 Nov · 1 adult · {cabinClass}</Text>
              </View>

              {baseFlights.map((fl, idx) => {
                const mult =
                  (cabinClass === 'Business' ? 2.4 : 1) * (tripType === 'Round trip' ? 1.9 : 1);
                const price = Math.round(fl.p * mult);
                return (
                  <TouchableOpacity
                    key={idx}
                    style={styles.flightCard}
                    onPress={() => handleSelectFlight(fl)}
                    activeOpacity={0.8}
                  >
                    <View style={styles.flightTop}>
                      <Text style={styles.flightAirline}>{fl.air}</Text>
                      <Text style={styles.flightDuration}>1h 10m · Direct</Text>
                    </View>

                    <View style={styles.flightTimeRow}>
                      <Text style={styles.flightTime}>{fl.dep}</Text>
                      <View style={styles.flightDividerLine} />
                      <Text style={styles.flightTime}>{fl.arr}</Text>
                    </View>

                    <View style={styles.flightBottom}>
                      <Text style={styles.flightCodes}>{routeCodes}</Text>
                      <Text style={styles.flightPrice}>₦{price.toLocaleString()}</Text>
                    </View>
                  </TouchableOpacity>
                );
              })}
            </View>
          )}
        </ScrollView>

        {/* CTA */}
        {!showResults && (
          <View style={styles.bottomBar}>
            <TouchableOpacity
              style={styles.ctaBtn}
              onPress={() => setShowResults(true)}
              activeOpacity={0.88}
            >
              <Text style={styles.ctaBtnText}>Search flights</Text>
            </TouchableOpacity>
          </View>
        )}
      </View>

      {/* Confirmation Sheet */}
      {selectedFlight && (
        <ConfirmSheet
          visible={confirmVisible}
          onClose={() => setConfirmVisible(false)}
          onConfirm={handleConfirm}
          title="Confirm booking"
          label={`${selectedFlight.air} · ${routeCodes}`}
          amount={`₦${selectedFlight.price.toLocaleString('en-NG', { minimumFractionDigits: 2 })}`}
          total={`₦${selectedFlight.total.toLocaleString('en-NG', { minimumFractionDigits: 2 })}`}
          rows={[
            { k: 'Flight', v: `${selectedFlight.air} · ${selectedFlight.dep} → ${selectedFlight.arr}` },
            { k: 'Date', v: 'Fri, 21 Nov 2026' },
            { k: 'Passenger', v: user?.name || 'LedgerPay Customer' },
            { k: 'Cabin', v: cabinClass },
            { k: 'Service fee', v: '₦500.00' },
          ]}
        />
      )}

      {/* PIN Sheet */}
      {selectedFlight && (
        <PinSheet
          visible={pinVisible}
          onClose={() => setPinVisible(false)}
          onPinComplete={handlePinComplete}
          subTitle={`Authorise ₦${selectedFlight.total.toLocaleString('en-NG', { minimumFractionDigits: 2 })}`}
        />
      )}

      {/* Processing Modal */}
      <ProcessingModal visible={processing} />

      {/* Success Modal */}
      {selectedFlight && (
        <SuccessModal
          visible={successVisible}
          status="Flight booked"
          amount={`₦${selectedFlight.price.toLocaleString('en-NG', { minimumFractionDigits: 2 })}`}
          line={`${selectedFlight.air} ${routeCodes}, Fri 21 Nov at ${selectedFlight.dep}. Your e-ticket is in your receipts and email.`}
          reference={refCode}
          onDone={() => {
            setSuccessVisible(false);
            router.replace('/(tabs)');
          }}
          onShare={() => showToast?.('E-ticket ready to share')}
        />
      )}
    </SafeAreaView>
  );
}

const styles = StyleSheet.create({
  safeArea: {
    flex: 1,
    backgroundColor: BrandColors.mist,
  },
  container: {
    flex: 1,
    justifyContent: 'space-between',
  },
  scrollContent: {
    paddingHorizontal: 20,
    paddingTop: 8,
    paddingBottom: 24,
    gap: 16,
  },
  segTrack: {
    flexDirection: 'row',
    backgroundColor: BrandColors.cloud,
    borderRadius: Radius.pill,
    padding: 4,
  },
  segBtn: {
    flex: 1,
    paddingVertical: 8,
    borderRadius: Radius.pill,
    alignItems: 'center',
  },
  segBtnActive: {
    backgroundColor: BrandColors.white,
    shadowColor: BrandColors.navy,
    shadowOffset: { width: 0, height: 1 },
    shadowOpacity: 0.04,
    shadowRadius: 3,
    elevation: 1,
  },
  segBtnText: {
    fontFamily: FontFamily.medium,
    fontSize: 13,
    color: BrandColors.slate,
  },
  segBtnTextActive: {
    fontFamily: FontFamily.semiBold,
    color: BrandColors.navy,
  },
  routeBox: {
    backgroundColor: BrandColors.white,
    borderRadius: 16,
    position: 'relative',
    shadowColor: BrandColors.navy,
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.04,
    shadowRadius: 6,
    elevation: 2,
  },
  cityRow: {
    paddingHorizontal: 16,
    paddingVertical: 14,
    borderBottomWidth: 1,
    borderBottomColor: BrandColors.cloud,
    gap: 2,
  },
  cityLabel: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: BrandColors.steel,
  },
  cityName: {
    fontFamily: FontFamily.semiBold,
    fontSize: 17,
    color: BrandColors.navy,
  },
  swapBtn: {
    position: 'absolute',
    right: 16,
    top: '50%',
    marginTop: -20,
    width: 40,
    height: 40,
    borderRadius: 20,
    backgroundColor: BrandColors.navy,
    alignItems: 'center',
    justifyContent: 'center',
  },
  gridTwo: {
    flexDirection: 'row',
    gap: 10,
  },
  inputPillBox: {
    flex: 1,
    backgroundColor: BrandColors.white,
    borderWidth: 1,
    borderColor: BrandColors.cloud,
    borderRadius: 8,
    paddingHorizontal: 14,
    paddingVertical: 10,
    gap: 2,
  },
  fieldWrap: {
    gap: 6,
  },
  fieldLabel: {
    fontFamily: FontFamily.semiBold,
    fontSize: 13,
    color: BrandColors.navy,
  },
  inputVal: {
    fontFamily: FontFamily.regular,
    fontSize: 15,
    color: BrandColors.navy,
  },
  resultsWrap: {
    gap: 12,
    marginTop: 6,
  },
  resultsHeaderBanner: {
    backgroundColor: BrandColors.navy,
    borderRadius: 12,
    paddingHorizontal: 14,
    paddingVertical: 12,
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
  },
  resultsRoute: {
    fontFamily: FontFamily.bold,
    fontSize: 14,
    color: BrandColors.white,
  },
  resultsMeta: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: '#C9D1DC',
  },
  flightCard: {
    backgroundColor: BrandColors.white,
    borderRadius: 16,
    padding: 16,
    gap: 10,
    shadowColor: BrandColors.navy,
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.04,
    shadowRadius: 5,
    elevation: 2,
  },
  flightTop: {
    flexDirection: 'row',
    justifyContent: 'space-between',
  },
  flightAirline: {
    fontFamily: FontFamily.bold,
    fontSize: 14,
    color: BrandColors.navy,
  },
  flightDuration: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: BrandColors.slate,
  },
  flightTimeRow: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
  },
  flightTime: {
    fontFamily: FontFamily.bold,
    fontSize: 22,
    color: BrandColors.navy,
  },
  flightDividerLine: {
    flex: 1,
    height: 2,
    backgroundColor: BrandColors.cloud,
    marginHorizontal: 12,
  },
  flightBottom: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
  },
  flightCodes: {
    fontFamily: FontFamily.regular,
    fontSize: 13,
    color: BrandColors.steel,
  },
  flightPrice: {
    fontFamily: FontFamily.bold,
    fontSize: 16,
    color: BrandColors.evergreen,
  },
  bottomBar: {
    paddingHorizontal: 20,
    paddingBottom: 24,
  },
  ctaBtn: {
    height: 52,
    borderRadius: Radius.pill,
    backgroundColor: BrandColors.navy,
    alignItems: 'center',
    justifyContent: 'center',
  },
  ctaBtnText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 15,
    color: BrandColors.white,
  },
});
