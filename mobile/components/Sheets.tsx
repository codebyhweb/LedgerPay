import React, { useState } from 'react';
import {
  StyleSheet,
  View,
  Text,
  TouchableOpacity,
  Modal,
  Clipboard,
  Share,
  ActivityIndicator,
} from 'react-native';
import { BrandColors, FontFamily, Radius } from '@/constants/theme';
import { SymbolView } from 'expo-symbols';
import BrandBands from './BrandBands';

// FUND SHEET
export interface FundSheetProps {
  visible: boolean;
  onClose: () => void;
  virtualAccount: string;
  partnerBank: string;
  userName?: string;
  onSelectCard?: () => void;
  onSelectUssd?: () => void;
  showToast?: (msg: string) => void;
}

export function FundSheet({
  visible,
  onClose,
  virtualAccount,
  partnerBank,
  userName = 'Adaeze Okafor',
  onSelectCard,
  onSelectUssd,
  showToast,
}: FundSheetProps) {
  const handleCopy = () => {
    try {
      Clipboard.setString(virtualAccount);
      showToast?.('Account number copied');
    } catch (e) {}
  };

  const handleShare = async () => {
    try {
      await Share.share({
        message: `LedgerPay Funding Account\nBank: ${partnerBank}\nAccount: ${virtualAccount}\nName: ${userName}`,
      });
    } catch (e) {}
  };

  return (
    <Modal visible={visible} transparent animationType="slide" onRequestClose={onClose}>
      <View style={sheetStyles.overlay}>
        <TouchableOpacity style={sheetStyles.backdrop} activeOpacity={1} onPress={onClose} />
        <View style={sheetStyles.content}>
          <View style={sheetStyles.handle} />
          <Text style={sheetStyles.title}>Add money</Text>

          {/* Account card */}
          <View style={sheetStyles.accountCard}>
            <Text style={sheetStyles.accountCardSub}>Transfer to your account number</Text>
            <Text style={sheetStyles.accountCardNumber}>{virtualAccount}</Text>
            <Text style={sheetStyles.accountCardBank}>
              {userName} · {partnerBank}
            </Text>
          </View>

          <Text style={sheetStyles.infoText}>
            Send from any Nigerian bank app. Your wallet updates automatically when the money arrives. Free.
          </Text>

          <View style={sheetStyles.btnRow}>
            <TouchableOpacity style={sheetStyles.btnSecondary} onPress={handleShare} activeOpacity={0.8}>
              <SymbolView
                name={{ ios: 'square.and.arrow.up', android: 'share', web: 'share' } as any}
                size={16}
                tintColor={BrandColors.navy}
              />
              <Text style={sheetStyles.btnSecondaryText}>Share</Text>
            </TouchableOpacity>

            <TouchableOpacity style={sheetStyles.btnPrimary} onPress={handleCopy} activeOpacity={0.8}>
              <SymbolView
                name={{ ios: 'doc.on.doc', android: 'content_copy', web: 'content_copy' } as any}
                size={16}
                tintColor={BrandColors.white}
              />
              <Text style={sheetStyles.btnPrimaryText}>Copy</Text>
            </TouchableOpacity>
          </View>

          <View style={sheetStyles.altRow}>
            <TouchableOpacity
              style={sheetStyles.altBtn}
              onPress={() => {
                onClose();
                onSelectCard?.();
              }}
            >
              <Text style={sheetStyles.altBtnText}>💳 Debit Card</Text>
            </TouchableOpacity>

            <TouchableOpacity
              style={sheetStyles.altBtn}
              onPress={() => {
                onClose();
                onSelectUssd?.();
              }}
            >
              <Text style={sheetStyles.altBtnText}># USSD</Text>
            </TouchableOpacity>
          </View>
        </View>
      </View>
    </Modal>
  );
}

// CONFIRM SHEET
export interface ConfirmRow {
  k: string;
  v: string;
}

export interface ConfirmSheetProps {
  visible: boolean;
  onClose: () => void;
  onConfirm: () => void;
  title: string;
  label: string;
  amount: string;
  rows: ConfirmRow[];
  total: string;
  loading?: boolean;
}

export function ConfirmSheet({
  visible,
  onClose,
  onConfirm,
  title,
  label,
  amount,
  rows,
  total,
  loading = false,
}: ConfirmSheetProps) {
  return (
    <Modal visible={visible} transparent animationType="slide" onRequestClose={onClose}>
      <View style={sheetStyles.overlay}>
        <TouchableOpacity style={sheetStyles.backdrop} activeOpacity={1} onPress={onClose} />
        <View style={sheetStyles.content}>
          <View style={sheetStyles.handle} />
          <Text style={sheetStyles.title}>{title}</Text>

          <View style={sheetStyles.amountHeader}>
            <Text style={sheetStyles.amountLabel}>{label}</Text>
            <Text style={sheetStyles.amountValue}>{amount}</Text>
          </View>

          <View style={sheetStyles.rowsContainer}>
            {rows.map((r, i) => (
              <View key={i} style={sheetStyles.dataRow}>
                <Text style={sheetStyles.dataKey}>{r.k}</Text>
                <Text style={sheetStyles.dataVal}>{r.v}</Text>
              </View>
            ))}
            <View style={[sheetStyles.dataRow, { borderBottomWidth: 0, paddingTop: 14 }]}>
              <Text style={[sheetStyles.dataKey, { color: BrandColors.navy, fontFamily: FontFamily.semiBold }]}>
                Total
              </Text>
              <Text style={[sheetStyles.dataVal, { color: BrandColors.navy, fontFamily: FontFamily.bold, fontSize: 16 }]}>
                {total}
              </Text>
            </View>
          </View>

          <View style={sheetStyles.btnRow}>
            <TouchableOpacity style={sheetStyles.btnSecondary} onPress={onClose} disabled={loading} activeOpacity={0.8}>
              <Text style={sheetStyles.btnSecondaryText}>Edit</Text>
            </TouchableOpacity>

            <TouchableOpacity
              style={[sheetStyles.btnPrimary, loading && { opacity: 0.6 }]}
              onPress={onConfirm}
              disabled={loading}
              activeOpacity={0.8}
            >
              {loading ? (
                <ActivityIndicator color={BrandColors.white} size="small" />
              ) : (
                <Text style={sheetStyles.btnPrimaryText}>Confirm</Text>
              )}
            </TouchableOpacity>
          </View>
        </View>
      </View>
    </Modal>
  );
}

// PIN SHEET
export interface PinSheetProps {
  visible: boolean;
  onClose: () => void;
  onPinComplete: (pin: string) => void;
  title?: string;
  subTitle?: string;
  error?: string;
}

export function PinSheet({
  visible,
  onClose,
  onPinComplete,
  title = 'Enter your PIN',
  subTitle = 'Authorise payment',
  error,
}: PinSheetProps) {
  const [pin, setPin] = useState('');

  const handlePressKey = (key: string) => {
    if (key === 'del') {
      setPin((prev) => prev.slice(0, -1));
    } else if (pin.length < 4) {
      const nextPin = pin + key;
      setPin(nextPin);
      if (nextPin.length === 4) {
        setTimeout(() => {
          onPinComplete(nextPin);
          setPin('');
        }, 150);
      }
    }
  };

  const keys = ['1', '2', '3', '4', '5', '6', '7', '8', '9', '', '0', 'del'];

  return (
    <Modal visible={visible} transparent animationType="slide" onRequestClose={onClose}>
      <View style={sheetStyles.overlay}>
        <TouchableOpacity
          style={sheetStyles.backdrop}
          activeOpacity={1}
          onPress={() => {
            setPin('');
            onClose();
          }}
        />
        <View style={sheetStyles.content}>
          <View style={sheetStyles.handle} />
          <Text style={sheetStyles.title}>{title}</Text>
          <Text style={sheetStyles.subTitle}>{subTitle}</Text>

          {/* Dots */}
          <View style={sheetStyles.dotsRow}>
            {[0, 1, 2, 3].map((idx) => (
              <View
                key={idx}
                style={[
                  sheetStyles.pinDot,
                  { backgroundColor: idx < pin.length ? BrandColors.navy : 'transparent' },
                ]}
              />
            ))}
          </View>

          {error ? <Text style={sheetStyles.errorText}>{error}</Text> : <View style={{ height: 18 }} />}

          {/* Keypad */}
          <View style={sheetStyles.keypadGrid}>
            {keys.map((k, i) => {
              if (k === '') {
                return <View key={i} style={sheetStyles.keyEmpty} />;
              }
              return (
                <TouchableOpacity
                  key={i}
                  style={sheetStyles.keyBtn}
                  onPress={() => handlePressKey(k)}
                  activeOpacity={0.7}
                >
                  {k === 'del' ? (
                    <SymbolView
                      name={{ ios: 'delete.left.fill', android: 'backspace', web: 'backspace' } as any}
                      size={20}
                      tintColor={BrandColors.navy}
                    />
                  ) : (
                    <Text style={sheetStyles.keyText}>{k}</Text>
                  )}
                </TouchableOpacity>
              );
            })}
          </View>
        </View>
      </View>
    </Modal>
  );
}

// PROCESSING MODAL
export function ProcessingModal({ visible }: { visible: boolean }) {
  return (
    <Modal visible={visible} transparent animationType="fade">
      <View style={sheetStyles.centerOverlay}>
        <View style={sheetStyles.processBox}>
          <ActivityIndicator size="large" color={BrandColors.navy} style={{ marginBottom: 16 }} />
          <BrandBands align="left" variant="light" bandHeight={8} style={{ marginBottom: 16 }} />
          <Text style={sheetStyles.processTitle}>Processing…</Text>
          <Text style={sheetStyles.processSub}>Please keep the app open.</Text>
        </View>
      </View>
    </Modal>
  );
}

// SUCCESS MODAL
export interface SuccessModalProps {
  visible: boolean;
  status?: string;
  amount?: string;
  line?: string;
  token?: string;
  reference?: string;
  onDone: () => void;
  onShare?: () => void;
}

export function SuccessModal({
  visible,
  status = 'Successful',
  amount = '₦0.00',
  line = 'Your transaction has been processed.',
  token,
  reference = 'PTR-' + Math.random().toString(36).slice(2, 9).toUpperCase(),
  onDone,
  onShare,
}: SuccessModalProps) {
  return (
    <Modal visible={visible} animationType="slide">
      <View style={sheetStyles.successContainer}>
        {/* Decorative Brand Bands on Top Left */}
        <View style={{ marginLeft: -24, marginBottom: 24 }}>
          <View style={{ height: 24, width: 150, backgroundColor: BrandColors.white, borderTopRightRadius: 12, borderBottomRightRadius: 12 }} />
          <View style={{ height: 24, width: 200, backgroundColor: '#1E2D47', marginVertical: 6, borderTopRightRadius: 12, borderBottomRightRadius: 12 }} />
          <View style={{ height: 24, width: 110, backgroundColor: BrandColors.mint, borderTopRightRadius: 12, borderBottomRightRadius: 12 }} />
        </View>

        <Text style={sheetStyles.successBadge}>{status}</Text>
        <Text style={sheetStyles.successAmount}>{amount}</Text>
        <Text style={sheetStyles.successLine}>{line}</Text>

        {token ? (
          <View style={sheetStyles.tokenCard}>
            <Text style={sheetStyles.tokenLabel}>TOKEN</Text>
            <Text style={sheetStyles.tokenValue}>{token}</Text>
          </View>
        ) : null}

        <Text style={sheetStyles.successRef}>Ref: {reference}</Text>

        <View style={{ marginTop: 'auto', gap: 12 }}>
          {onShare ? (
            <TouchableOpacity style={sheetStyles.successShareBtn} onPress={onShare} activeOpacity={0.88}>
              <Text style={sheetStyles.successShareBtnText}>Share receipt</Text>
            </TouchableOpacity>
          ) : null}

          <TouchableOpacity style={sheetStyles.successDoneBtn} onPress={onDone} activeOpacity={0.88}>
            <Text style={sheetStyles.successDoneBtnText}>Done</Text>
          </TouchableOpacity>
        </View>
      </View>
    </Modal>
  );
}

const sheetStyles = StyleSheet.create({
  overlay: {
    flex: 1,
    backgroundColor: 'rgba(10, 19, 34, 0.6)',
    justifyContent: 'flex-end',
  },
  backdrop: {
    flex: 1,
  },
  content: {
    backgroundColor: BrandColors.white,
    borderTopLeftRadius: 28,
    borderTopRightRadius: 28,
    paddingHorizontal: 20,
    paddingTop: 12,
    paddingBottom: 32,
  },
  handle: {
    width: 40,
    height: 5,
    borderRadius: 3,
    backgroundColor: BrandColors.fog,
    alignSelf: 'center',
    marginBottom: 16,
  },
  title: {
    fontFamily: FontFamily.semiBold,
    fontSize: 18,
    color: BrandColors.navy,
    textAlign: 'center',
  },
  subTitle: {
    fontFamily: FontFamily.regular,
    fontSize: 13,
    color: BrandColors.slate,
    textAlign: 'center',
    marginTop: 4,
    marginBottom: 12,
  },
  accountCard: {
    backgroundColor: BrandColors.navy,
    borderRadius: 16,
    padding: 18,
    marginVertical: 14,
  },
  accountCardSub: {
    color: '#A9B4C4',
    fontSize: 12,
    fontFamily: FontFamily.medium,
  },
  accountCardNumber: {
    color: BrandColors.white,
    fontSize: 26,
    fontFamily: FontFamily.bold,
    letterSpacing: 1,
    marginVertical: 6,
  },
  accountCardBank: {
    color: '#C9D1DC',
    fontSize: 12,
    fontFamily: FontFamily.regular,
  },
  infoText: {
    color: BrandColors.slate,
    fontSize: 13,
    lineHeight: 18,
    fontFamily: FontFamily.regular,
    marginBottom: 16,
  },
  btnRow: {
    flexDirection: 'row',
    gap: 10,
  },
  btnSecondary: {
    flex: 1,
    height: 50,
    borderRadius: Radius.pill,
    backgroundColor: BrandColors.mist,
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'center',
    gap: 8,
  },
  btnSecondaryText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 14,
    color: BrandColors.navy,
  },
  btnPrimary: {
    flex: 1.5,
    height: 50,
    borderRadius: Radius.pill,
    backgroundColor: BrandColors.navy,
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'center',
    gap: 8,
  },
  btnPrimaryText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 14,
    color: BrandColors.white,
  },
  altRow: {
    flexDirection: 'row',
    gap: 8,
    marginTop: 12,
  },
  altBtn: {
    flex: 1,
    height: 42,
    borderRadius: Radius.pill,
    borderWidth: 1,
    borderColor: BrandColors.fog,
    alignItems: 'center',
    justifyContent: 'center',
  },
  altBtnText: {
    fontSize: 13,
    fontFamily: FontFamily.semiBold,
    color: BrandColors.navy,
  },
  amountHeader: {
    alignItems: 'center',
    marginVertical: 12,
  },
  amountLabel: {
    fontSize: 13,
    color: BrandColors.steel,
    fontFamily: FontFamily.regular,
  },
  amountValue: {
    fontSize: 32,
    fontFamily: FontFamily.bold,
    color: BrandColors.navy,
    letterSpacing: -0.5,
    marginTop: 2,
  },
  rowsContainer: {
    backgroundColor: BrandColors.mist,
    borderRadius: 16,
    paddingHorizontal: 16,
    paddingVertical: 8,
    marginBottom: 20,
  },
  dataRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    paddingVertical: 10,
    borderBottomWidth: 1,
    borderBottomColor: BrandColors.cloud,
  },
  dataKey: {
    fontSize: 13,
    color: BrandColors.steel,
    fontFamily: FontFamily.regular,
  },
  dataVal: {
    fontSize: 13,
    color: BrandColors.navy,
    fontFamily: FontFamily.medium,
  },
  dotsRow: {
    flexDirection: 'row',
    justifyContent: 'center',
    gap: 14,
    marginVertical: 16,
  },
  pinDot: {
    width: 16,
    height: 16,
    borderRadius: 8,
    borderWidth: 2,
    borderColor: BrandColors.navy,
  },
  errorText: {
    color: BrandColors.error,
    fontSize: 12,
    fontFamily: FontFamily.medium,
    textAlign: 'center',
    minHeight: 18,
  },
  keypadGrid: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    justifyContent: 'space-between',
    rowGap: 10,
    marginTop: 8,
  },
  keyBtn: {
    width: '30%',
    height: 52,
    borderRadius: 14,
    backgroundColor: BrandColors.mist,
    alignItems: 'center',
    justifyContent: 'center',
  },
  keyEmpty: {
    width: '30%',
    height: 52,
  },
  keyText: {
    fontSize: 22,
    fontFamily: FontFamily.semiBold,
    color: BrandColors.navy,
  },
  centerOverlay: {
    flex: 1,
    backgroundColor: 'rgba(10, 19, 34, 0.6)',
    alignItems: 'center',
    justifyContent: 'center',
    padding: 24,
  },
  processBox: {
    backgroundColor: BrandColors.white,
    borderRadius: 20,
    padding: 28,
    alignItems: 'center',
    width: '84%',
  },
  processTitle: {
    fontFamily: FontFamily.semiBold,
    fontSize: 17,
    color: BrandColors.navy,
  },
  processSub: {
    fontFamily: FontFamily.regular,
    fontSize: 13,
    color: BrandColors.steel,
    marginTop: 4,
  },
  successContainer: {
    flex: 1,
    backgroundColor: BrandColors.navy,
    paddingHorizontal: 24,
    paddingTop: 80,
    paddingBottom: 32,
  },
  successBadge: {
    fontFamily: FontFamily.semiBold,
    fontSize: 14,
    color: BrandColors.mint,
    marginBottom: 6,
  },
  successAmount: {
    fontFamily: FontFamily.bold,
    fontSize: 38,
    color: BrandColors.white,
    letterSpacing: -0.5,
    marginBottom: 10,
  },
  successLine: {
    fontFamily: FontFamily.regular,
    fontSize: 15,
    color: '#C9D1DC',
    lineHeight: 22,
    marginBottom: 20,
  },
  tokenCard: {
    backgroundColor: '#1E2D47',
    borderRadius: 12,
    padding: 14,
    marginVertical: 12,
  },
  tokenLabel: {
    fontFamily: FontFamily.semiBold,
    fontSize: 11,
    color: '#A9B4C4',
    letterSpacing: 1,
  },
  tokenValue: {
    fontFamily: FontFamily.bold,
    fontSize: 20,
    color: BrandColors.white,
    letterSpacing: 1.5,
    marginTop: 4,
  },
  successRef: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: '#A9B4C4',
  },
  successShareBtn: {
    height: 52,
    borderRadius: Radius.pill,
    backgroundColor: BrandColors.mint,
    alignItems: 'center',
    justifyContent: 'center',
  },
  successShareBtnText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 15,
    color: BrandColors.navy,
  },
  successDoneBtn: {
    height: 52,
    borderRadius: Radius.pill,
    backgroundColor: '#1E2D47',
    alignItems: 'center',
    justifyContent: 'center',
  },
  successDoneBtnText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 15,
    color: BrandColors.white,
  },
});
