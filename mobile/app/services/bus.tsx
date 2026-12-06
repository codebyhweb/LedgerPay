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
import { bookBus } from '@/services/api';

export default function BusScreen() {
  const router = useRouter();
  const { user, token, refreshUser, showToast } = useAuth();

  const routes = [
    ['Lagos', 'Enugu'],
    ['Lagos', 'Abuja'],
    ['Abuja', 'Kaduna'],
    ['Lagos', 'Port Harcourt'],
  ];

  const trips = [
    { op: 'GIG Mobility', dep: '06:30', park: 'Jibowu', dur: '8h 30m', p: 24500, left: 14 },
    { op: 'ABC Transport', dep: '07:00', park: 'Ojota', dur: '9h', p: 22000, left: 4 },
    { op: 'Peace Mass Transit', dep: '08:15', park: 'Ojota', dur: '9h 15m', p: 19500, left: 21 },
  ];

  const [selectedRouteIdx, setSelectedRouteIdx] = useState(0);
  const [swapped, setSwapped] = useState(false);
  const [selectedTripIdx, setSelectedTripIdx] = useState<number | null>(null);
  const [selectedSeat, setSelectedSeat] = useState<number | null>(null);

  // Sheets
  const [confirmVisible, setConfirmVisible] = useState(false);
  const [pinVisible, setPinVisible] = useState(false);
  const [processing, setProcessing] = useState(false);
  const [successVisible, setSuccessVisible] = useState(false);
  const [refCode, setRefCode] = useState('PTR-BUS-9901');

  const currentRoute = routes[selectedRouteIdx];
  const fromCity = swapped ? currentRoute[1] : currentRoute[0];
  const toCity = swapped ? currentRoute[0] : currentRoute[1];

  const currentTrip = selectedTripIdx !== null ? trips[selectedTripIdx] : null;

  // Taken seat numbers matching Brand DC line 675
  const takenSeats = [2, 3, 7, 8, 12, 15, 16, 19];

  const handleSelectSeat = (seatNum: number) => {
    if (takenSeats.includes(seatNum)) {
      showToast?.(`Seat ${seatNum} is already taken`);
      return;
    }
    setSelectedSeat(seatNum);
  };

  const handleReview = () => {
    if (!selectedSeat) {
      showToast?.('Please pick a seat first');
      return;
    }
    setConfirmVisible(true);
  };

  const handleConfirm = () => {
    setConfirmVisible(false);
    setPinVisible(true);
  };

  const handlePinComplete = async (pin: string) => {
    if (!currentTrip || !selectedSeat) return;
    setPinVisible(false);
    setProcessing(true);

    try {
      const res = await bookBus(
        {
          operator: currentTrip.op,
          from_city: fromCity,
          to_city: toCity,
          departure_time: currentTrip.dep,
          seat_number: selectedSeat,
          price: currentTrip.p,
          fee: 200,
          pin,
        },
        token
      );

      setProcessing(false);
      if (res?.success && res.data) {
        setRefCode(res.data.reference || res.data.ticket_code);
        setSuccessVisible(true);
        refreshUser?.();
      } else {
        showToast?.(res?.message || 'Bus ticket booking failed');
      }
    } catch (e: any) {
      setProcessing(false);
      showToast?.(e.message || 'Network error during bus booking');
    }
  };

  return (
    <SafeAreaView style={styles.safeArea}>
      <StatusBar barStyle="dark-content" />
      <Header
        title={selectedTripIdx !== null ? 'Pick your seat' : 'Book a bus'}
        onBack={
          selectedTripIdx !== null
            ? () => {
                setSelectedTripIdx(null);
                setSelectedSeat(null);
              }
            : undefined
        }
      />

      <View style={styles.container}>
        <ScrollView contentContainerStyle={styles.scrollContent} showsVerticalScrollIndicator={false}>
          {selectedTripIdx === null ? (
            /* Route & Trips View (Brand DC Line 394-410) */
            <View style={styles.sectionWrap}>
              {/* Route Box with Swap Button */}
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

              {/* Popular Routes */}
              <View style={styles.fieldWrap}>
                <Text style={styles.fieldLabel}>Popular routes</Text>
                <View style={styles.gridTwo}>
                  {routes.map((r, idx) => {
                    const isSelected = selectedRouteIdx === idx;
                    return (
                      <TouchableOpacity
                        key={idx}
                        style={[
                          styles.routeBtn,
                          {
                            backgroundColor: isSelected ? BrandColors.navy : BrandColors.white,
                          },
                        ]}
                        onPress={() => {
                          setSelectedRouteIdx(idx);
                          setSwapped(false);
                        }}
                        activeOpacity={0.8}
                      >
                        <Text
                          style={[
                            styles.routeBtnText,
                            { color: isSelected ? BrandColors.white : BrandColors.navy },
                          ]}
                        >
                          {r[0]} → {r[1]}
                        </Text>
                      </TouchableOpacity>
                    );
                  })}
                </View>
              </View>

              {/* Travel Date & Passengers */}
              <View style={styles.gridTwo}>
                <View style={styles.inputPillBox}>
                  <Text style={styles.fieldLabel}>Travel date</Text>
                  <Text style={styles.inputVal}>Sat, 22 Nov</Text>
                </View>

                <View style={styles.inputPillBox}>
                  <Text style={styles.fieldLabel}>Passengers</Text>
                  <Text style={styles.inputVal}>1</Text>
                </View>
              </View>

              {/* Available Trips */}
              <View style={styles.fieldWrap}>
                <Text style={styles.fieldLabel}>Available buses</Text>
                <View style={{ gap: 10 }}>
                  {trips.map((tr, idx) => (
                    <TouchableOpacity
                      key={idx}
                      style={styles.tripCard}
                      onPress={() => setSelectedTripIdx(idx)}
                      activeOpacity={0.8}
                    >
                      <View style={styles.tripTopRow}>
                        <Text style={styles.tripOp}>{tr.op}</Text>
                        <Text style={styles.tripPrice}>₦{tr.p.toLocaleString()}</Text>
                      </View>

                      <View style={styles.tripMidRow}>
                        <Text style={styles.tripMeta}>
                          Departs {tr.dep} · {tr.park}
                        </Text>
                        <Text style={styles.tripDur}>{tr.dur}</Text>
                      </View>

                      <Text
                        style={[
                          styles.seatsLeft,
                          { color: tr.left < 6 ? BrandColors.warning : BrandColors.evergreen },
                        ]}
                      >
                        {tr.left < 6 ? `${tr.left} seats left` : `${tr.left} seats available`}
                      </Text>
                    </TouchableOpacity>
                  ))}
                </View>
              </View>
            </View>
          ) : (
            /* Interactive Seat Map View (Brand DC Line 412-421) */
            <View style={styles.sectionWrap}>
              <View style={styles.seatHeaderBox}>
                <Text style={styles.seatOpName}>{currentTrip?.op}</Text>
                <Text style={styles.seatDepPrice}>
                  {currentTrip?.dep} · ₦{currentTrip?.p.toLocaleString()}
                </Text>
              </View>

              {/* Legend (Available, Taken, Yours) */}
              <View style={styles.legendRow}>
                <View style={styles.legendItem}>
                  <View style={[styles.legendSquare, { backgroundColor: BrandColors.white, borderWidth: 1, borderColor: BrandColors.fog }]} />
                  <Text style={styles.legendLabel}>Available</Text>
                </View>

                <View style={styles.legendItem}>
                  <View style={[styles.legendSquare, { backgroundColor: BrandColors.fog }]} />
                  <Text style={styles.legendLabel}>Taken</Text>
                </View>

                <View style={styles.legendItem}>
                  <View style={[styles.legendSquare, { backgroundColor: BrandColors.navy }]} />
                  <Text style={styles.legendLabel}>Yours</Text>
                </View>
              </View>

              {/* Bus Shell Container */}
              <View style={styles.busShell}>
                <View style={styles.busFrontHeader}>
                  <Text style={styles.busFrontText}>Front</Text>
                  <View style={styles.driverRow}>
                    <SymbolView
                      name={{ ios: 'steeringwheel', android: 'directions_car', web: 'directions_car' } as any}
                      size={16}
                      tintColor={BrandColors.steel}
                    />
                    <Text style={styles.busFrontText}>Driver</Text>
                  </View>
                </View>

                {/* 5-Row Seat Grid with center aisle gap */}
                <View style={styles.seatGrid}>
                  {[0, 1, 2, 3, 4].map((r) => (
                    <View key={r} style={styles.seatRow}>
                      {[0, 1, 2, 3, 4].map((c) => {
                        if (c === 2) {
                          // Aisle gap
                          return <View key={c} style={styles.aisleGap} />;
                        }
                        const colIdx = c > 2 ? c - 1 : c;
                        const seatNum = r * 4 + colIdx + 1;
                        const isTaken = takenSeats.includes(seatNum);
                        const isSelected = selectedSeat === seatNum;

                        return (
                          <TouchableOpacity
                            key={c}
                            style={[
                              styles.seatBtn,
                              isSelected && { backgroundColor: BrandColors.navy },
                              isTaken && { backgroundColor: BrandColors.fog, borderColor: BrandColors.fog },
                              !isSelected && !isTaken && { backgroundColor: BrandColors.white },
                            ]}
                            onPress={() => handleSelectSeat(seatNum)}
                            activeOpacity={isTaken ? 1 : 0.75}
                          >
                            <Text
                              style={[
                                styles.seatBtnText,
                                (isSelected || isTaken) && { color: BrandColors.white },
                              ]}
                            >
                              {seatNum}
                            </Text>
                          </TouchableOpacity>
                        );
                      })}
                    </View>
                  ))}
                </View>
              </View>
            </View>
          )}
        </ScrollView>

        {/* CTA (Brand DC Line 421) */}
        {selectedTripIdx !== null && (
          <View style={styles.bottomBar}>
            <TouchableOpacity style={styles.ctaBtn} onPress={handleReview} activeOpacity={0.88}>
              <Text style={styles.ctaBtnText}>
                {selectedSeat ? `Continue with seat ${selectedSeat}` : 'Select a seat'}
              </Text>
            </TouchableOpacity>
          </View>
        )}
      </View>

      {/* Confirmation Sheet */}
      {currentTrip && selectedSeat && (
        <ConfirmSheet
          visible={confirmVisible}
          onClose={() => setConfirmVisible(false)}
          onConfirm={handleConfirm}
          title="Confirm bus ticket"
          label={`${currentTrip.op} · ${fromCity} → ${toCity}`}
          amount={`₦${currentTrip.p.toLocaleString('en-NG', { minimumFractionDigits: 2 })}`}
          total={`₦${(currentTrip.p + 200).toLocaleString('en-NG', { minimumFractionDigits: 2 })}`}
          rows={[
            { k: 'Departs', v: `Sat 22 Nov · ${currentTrip.dep} · ${currentTrip.park}` },
            { k: 'Seat', v: String(selectedSeat) },
            { k: 'Passenger', v: user?.name || 'LedgerPay Customer' },
            { k: 'Service fee', v: '₦200.00' },
          ]}
        />
      )}

      {/* PIN Sheet */}
      {currentTrip && (
        <PinSheet
          visible={pinVisible}
          onClose={() => setPinVisible(false)}
          onPinComplete={handlePinComplete}
          subTitle={`Authorise ₦${(currentTrip.p + 200).toLocaleString('en-NG', { minimumFractionDigits: 2 })}`}
        />
      )}

      {/* Processing Modal */}
      <ProcessingModal visible={processing} />

      {/* Success Modal */}
      {currentTrip && selectedSeat && (
        <SuccessModal
          visible={successVisible}
          status="Ticket booked"
          amount={`₦${currentTrip.p.toLocaleString('en-NG', { minimumFractionDigits: 2 })}`}
          line={`${currentTrip.op}, ${fromCity} → ${toCity}, seat ${selectedSeat}. Show your receipt at the terminal.`}
          reference={refCode}
          onDone={() => {
            setSuccessVisible(false);
            router.replace('/(tabs)');
          }}
          onShare={() => showToast?.('Bus ticket ready to share')}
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
    paddingBottom: 20,
  },
  sectionWrap: {
    gap: 16,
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
  fieldWrap: {
    gap: 8,
  },
  fieldLabel: {
    fontFamily: FontFamily.semiBold,
    fontSize: 13,
    color: BrandColors.navy,
  },
  gridTwo: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    gap: 8,
  },
  routeBtn: {
    width: '48.5%',
    height: 46,
    borderRadius: 12,
    alignItems: 'center',
    justifyContent: 'center',
    shadowColor: BrandColors.navy,
    shadowOffset: { width: 0, height: 1 },
    shadowOpacity: 0.03,
    shadowRadius: 3,
    elevation: 1,
  },
  routeBtnText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 13,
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
  inputVal: {
    fontFamily: FontFamily.regular,
    fontSize: 15,
    color: BrandColors.navy,
  },
  tripCard: {
    backgroundColor: BrandColors.white,
    borderRadius: 16,
    padding: 16,
    gap: 8,
    shadowColor: BrandColors.navy,
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.04,
    shadowRadius: 5,
    elevation: 2,
  },
  tripTopRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
  },
  tripOp: {
    fontFamily: FontFamily.bold,
    fontSize: 15,
    color: BrandColors.navy,
  },
  tripPrice: {
    fontFamily: FontFamily.bold,
    fontSize: 16,
    color: BrandColors.evergreen,
  },
  tripMidRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
  },
  tripMeta: {
    fontFamily: FontFamily.regular,
    fontSize: 13,
    color: BrandColors.slate,
  },
  tripDur: {
    fontFamily: FontFamily.regular,
    fontSize: 13,
    color: BrandColors.steel,
  },
  seatsLeft: {
    fontFamily: FontFamily.semiBold,
    fontSize: 12,
    marginTop: 2,
  },
  seatHeaderBox: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
  },
  seatOpName: {
    fontFamily: FontFamily.bold,
    fontSize: 16,
    color: BrandColors.navy,
  },
  seatDepPrice: {
    fontFamily: FontFamily.medium,
    fontSize: 13,
    color: BrandColors.slate,
  },
  legendRow: {
    flexDirection: 'row',
    gap: 16,
  },
  legendItem: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 6,
  },
  legendSquare: {
    width: 14,
    height: 14,
    borderRadius: 4,
  },
  legendLabel: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: BrandColors.slate,
  },
  busShell: {
    backgroundColor: BrandColors.white,
    borderRadius: 20,
    padding: 18,
    gap: 12,
    shadowColor: BrandColors.navy,
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.04,
    shadowRadius: 6,
    elevation: 2,
  },
  busFrontHeader: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    paddingBottom: 8,
    borderBottomWidth: 1,
    borderBottomColor: BrandColors.cloud,
  },
  busFrontText: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: BrandColors.steel,
  },
  driverRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 4,
  },
  seatGrid: {
    gap: 8,
  },
  seatRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    gap: 8,
  },
  seatBtn: {
    flex: 1,
    height: 42,
    borderRadius: 8,
    alignItems: 'center',
    justifyContent: 'center',
    borderWidth: 1,
    borderColor: BrandColors.fog,
  },
  aisleGap: {
    width: 24,
  },
  seatBtnText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 13,
    color: BrandColors.navy,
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
