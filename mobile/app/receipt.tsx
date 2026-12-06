import React, { useState } from 'react';
import {
  StyleSheet,
  ScrollView,
  View,
  Text,
  TouchableOpacity,
  SafeAreaView,
  StatusBar,
  Share,
  Modal,
  TextInput,
  ActivityIndicator,
} from 'react-native';
import { useRouter, useLocalSearchParams } from 'expo-router';
import { BrandColors, FontFamily, Radius } from '@/constants/theme';
import { SymbolView } from 'expo-symbols';
import Header from '@/components/Header';
import { useAuth } from '@/context/AuthContext';
import { submitSupportTicket } from '@/services/api';

export default function ReceiptScreen() {
  const router = useRouter();
  const params = useLocalSearchParams();
  const { user, token, showToast } = useAuth();

  const [disputeModalVisible, setDisputeModalVisible] = useState(false);
  const [disputeReason, setDisputeReason] = useState('Debited but recipient not credited');
  const [disputeNote, setDisputeNote] = useState('');
  const [submittingDispute, setSubmittingDispute] = useState(false);
  const [disputeSubmittedTicket, setDisputeSubmittedTicket] = useState<string | null>(null);

  const title = (params.title as string) || 'Transaction Receipt';
  const amount = (params.amount as string) || '₦0.00';
  const category = (params.category as string) || 'Transaction';
  const date = (params.date as string) || '';
  const reference = (params.reference as string) || '';
  const isCredit = params.isCredit === '1';
  const status = (params.status as string) || 'Successful';

  const rows = [
    { k: 'Category', v: category },
    { k: 'Date', v: date },
    { k: 'Reference', v: reference },
    { k: 'Fee', v: category === 'Transfer out' ? '₦10.00' : '₦0.00' },
  ];

  const disputeReasons = [
    'Debited but recipient not credited',
    'Service / Token not received',
    'Charged multiple times',
    'Unrecognized transaction / Fraud',
    'Other issue',
  ];

  const handleShare = async () => {
    try {
      await Share.share({
        message: `LedgerPay Transaction Receipt\n${title}\nAmount: ${amount}\nStatus: ${status}\nDate: ${date}\nRef: ${reference}`,
      });
    } catch (e) {
      showToast?.('Receipt ready to share');
    }
  };

  const handleReport = () => {
    setDisputeModalVisible(true);
  };

  const handleSubmitDispute = async () => {
    setSubmittingDispute(true);
    try {
      const res = await submitSupportTicket(
        {
          subject: `Dispute: ${disputeReason}`,
          message: disputeNote.trim() || `Dispute filed for ${title} (${amount}) - Reason: ${disputeReason}`,
          transaction_ref: reference,
        },
        token
      );

      if (res?.success && res.ticket_number) {
        setDisputeSubmittedTicket(res.ticket_number);
        showToast?.(`Dispute ticket ${res.ticket_number} created.`);
      } else {
        showToast?.(res?.message || 'Failed to submit dispute');
      }
    } catch (e: any) {
      showToast?.(e.message || 'Error creating dispute ticket');
    } finally {
      setSubmittingDispute(false);
    }
  };

  return (
    <SafeAreaView style={styles.safeArea}>
      <StatusBar barStyle="dark-content" />
      <Header title="Transaction details" />

      <ScrollView contentContainerStyle={styles.scrollContent} showsVerticalScrollIndicator={false}>
        {/* Perforated Receipt Card (Brand DC Line 247-255) */}
        <View style={styles.receiptCard}>
          {/* Top Section */}
          <View style={styles.topSection}>
            <View
              style={[
                styles.statusBadge,
                {
                  backgroundColor:
                    status.includes('Failed')
                      ? BrandColors.errorBg
                      : status.includes('Pending')
                      ? '#FDF1DC'
                      : BrandColors.successBg,
                },
              ]}
            >
              <Text
                style={[
                  styles.statusBadgeText,
                  {
                    color:
                      status.includes('Failed')
                        ? BrandColors.error
                        : status.includes('Pending')
                        ? '#9A5B00'
                        : BrandColors.evergreen,
                  },
                ]}
              >
                {status}
              </Text>
            </View>

            <Text
              style={[
                styles.amountText,
                { color: isCredit ? BrandColors.evergreen : BrandColors.navy },
              ]}
            >
              {amount}
            </Text>

            <Text style={styles.titleText}>{title}</Text>
          </View>

          {/* Dashed Perforation Line */}
          <View style={styles.perforationLine} />

          {/* Breakdown Rows */}
          <View style={styles.rowsContainer}>
            {rows.map((r, i) => (
              <View
                key={i}
                style={[
                  styles.rowItem,
                  i === rows.length - 1 && { borderBottomWidth: 0 },
                ]}
              >
                <Text style={styles.rowKey}>{r.k}</Text>
                <Text style={styles.rowVal}>{r.v}</Text>
              </View>
            ))}
          </View>

          {/* Bottom LedgerPay Decorative Brand Bands (Brand DC Line 254) */}
          <View style={styles.decorativeBands}>
            <View style={[styles.band, { width: '40%', backgroundColor: BrandColors.navy }]} />
            <View style={[styles.band, { width: '24%', backgroundColor: BrandColors.navy }]} />
            <View style={[styles.band, { width: '14%', backgroundColor: BrandColors.evergreen }]} />
          </View>
        </View>

        {/* Action Buttons (Brand DC Line 256) */}
        <View style={styles.btnRow}>
          <TouchableOpacity style={styles.shareBtn} onPress={handleShare} activeOpacity={0.88}>
            <SymbolView
              name={{ ios: 'square.and.arrow.up', android: 'share', web: 'share' } as any}
              size={18}
              tintColor={BrandColors.white}
            />
            <Text style={styles.shareBtnText}>Share</Text>
          </TouchableOpacity>

          <TouchableOpacity style={styles.reportBtn} onPress={handleReport} activeOpacity={0.88}>
            <SymbolView
              name={{ ios: 'flag.fill', android: 'flag', web: 'flag' } as any}
              size={18}
              tintColor={BrandColors.error}
            />
            <Text style={styles.reportBtnText}>Report</Text>
          </TouchableOpacity>
        </View>
      </ScrollView>

      {/* Dispute Modal (PRD Screen 29 / 114) */}
      <Modal visible={disputeModalVisible} transparent animationType="slide">
        <View style={styles.modalOverlay}>
          <View style={styles.modalSheet}>
            <View style={styles.modalHandle} />
            <View style={styles.modalHeaderRow}>
              <Text style={styles.modalTitle}>Dispute transaction</Text>
              <TouchableOpacity onPress={() => setDisputeModalVisible(false)}>
                <SymbolView
                  name={{ ios: 'xmark.circle.fill', android: 'cancel', web: 'cancel' } as any}
                  size={20}
                  tintColor={BrandColors.steel}
                />
              </TouchableOpacity>
            </View>

            {disputeSubmittedTicket ? (
              <View style={styles.successDisputeWrap}>
                <View style={styles.successIconBadge}>
                  <SymbolView
                    name={{ ios: 'checkmark.circle.fill', android: 'check_circle', web: 'check_circle' } as any}
                    size={36}
                    tintColor={BrandColors.evergreen}
                  />
                </View>
                <Text style={styles.disputeSuccessTitle}>Dispute Logged</Text>
                <Text style={styles.disputeSuccessDesc}>
                  Your dispute has been logged under ticket reference:
                </Text>
                <View style={styles.ticketBadgeWrap}>
                  <Text style={styles.ticketBadgeText}>{disputeSubmittedTicket}</Text>
                </View>
                <Text style={styles.disputeSupportNote}>
                  Our support team will investigate the transaction with the switch provider and email updates to {user?.email || 'your registered email'}.
                </Text>
                <TouchableOpacity
                  style={styles.doneBtn}
                  onPress={() => {
                    setDisputeModalVisible(false);
                    setDisputeSubmittedTicket(null);
                  }}
                  activeOpacity={0.88}
                >
                  <Text style={styles.doneBtnText}>Close</Text>
                </TouchableOpacity>
              </View>
            ) : (
              <ScrollView showsVerticalScrollIndicator={false} contentContainerStyle={{ gap: 14 }}>
                <View style={styles.refInfoBox}>
                  <Text style={styles.refLabel}>Reference</Text>
                  <Text style={styles.refValue}>{reference}</Text>
                </View>

                <Text style={styles.fieldLabel}>Select dispute reason</Text>
                <View style={styles.reasonsList}>
                  {disputeReasons.map((r, i) => (
                    <TouchableOpacity
                      key={i}
                      style={[
                        styles.reasonRow,
                        disputeReason === r && styles.reasonRowSelected,
                      ]}
                      onPress={() => setDisputeReason(r)}
                      activeOpacity={0.8}
                    >
                      <View
                        style={[
                          styles.radioCircle,
                          disputeReason === r && styles.radioCircleSelected,
                        ]}
                      >
                        {disputeReason === r && <View style={styles.radioInner} />}
                      </View>
                      <Text
                        style={[
                          styles.reasonText,
                          disputeReason === r && styles.reasonTextSelected,
                        ]}
                      >
                        {r}
                      </Text>
                    </TouchableOpacity>
                  ))}
                </View>

                <View style={styles.fieldWrap}>
                  <Text style={styles.fieldLabel}>Additional details (optional)</Text>
                  <TextInput
                    style={styles.detailsInput}
                    value={disputeNote}
                    onChangeText={setDisputeNote}
                    placeholder="Provide any additional context or details..."
                    placeholderTextColor={BrandColors.steel}
                    multiline
                    numberOfLines={3}
                  />
                </View>

                <TouchableOpacity
                  style={[styles.submitDisputeBtn, submittingDispute && { opacity: 0.6 }]}
                  onPress={handleSubmitDispute}
                  disabled={submittingDispute}
                  activeOpacity={0.88}
                >
                  {submittingDispute ? (
                    <ActivityIndicator size="small" color={BrandColors.white} />
                  ) : (
                    <Text style={styles.submitDisputeBtnText}>Submit dispute</Text>
                  )}
                </TouchableOpacity>
              </ScrollView>
            )}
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
  scrollContent: {
    paddingHorizontal: 20,
    paddingTop: 8,
    paddingBottom: 32,
    gap: 16,
  },
  receiptCard: {
    backgroundColor: BrandColors.white,
    borderRadius: 20,
    overflow: 'hidden',
    shadowColor: BrandColors.navy,
    shadowOffset: { width: 0, height: 3 },
    shadowOpacity: 0.05,
    shadowRadius: 8,
    elevation: 3,
  },
  topSection: {
    paddingVertical: 24,
    paddingHorizontal: 20,
    alignItems: 'center',
    gap: 8,
  },
  statusBadge: {
    borderRadius: Radius.pill,
    paddingHorizontal: 12,
    paddingVertical: 4,
  },
  statusBadgeText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 12,
  },
  amountText: {
    fontFamily: FontFamily.bold,
    fontSize: 34,
    letterSpacing: -0.5,
  },
  titleText: {
    fontFamily: FontFamily.medium,
    fontSize: 14,
    color: BrandColors.slate,
    textAlign: 'center',
  },
  perforationLine: {
    borderBottomWidth: 1.5,
    borderBottomColor: BrandColors.cloud,
    borderStyle: 'dashed',
    marginHorizontal: 16,
  },
  rowsContainer: {
    paddingHorizontal: 20,
    paddingVertical: 12,
  },
  rowItem: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    paddingVertical: 11,
    borderBottomWidth: 1,
    borderBottomColor: BrandColors.cloud,
  },
  rowKey: {
    fontFamily: FontFamily.regular,
    fontSize: 13,
    color: BrandColors.steel,
  },
  rowVal: {
    fontFamily: FontFamily.medium,
    fontSize: 13,
    color: BrandColors.navy,
    textAlign: 'right',
  },
  decorativeBands: {
    flexDirection: 'row',
    gap: 4,
    paddingBottom: 16,
  },
  band: {
    height: 6,
    borderTopRightRadius: 3,
    borderBottomRightRadius: 3,
  },
  btnRow: {
    flexDirection: 'row',
    gap: 10,
  },
  shareBtn: {
    flex: 1,
    height: 50,
    borderRadius: Radius.pill,
    backgroundColor: BrandColors.navy,
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'center',
    gap: 8,
  },
  shareBtnText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 14,
    color: BrandColors.white,
  },
  reportBtn: {
    flex: 1,
    height: 50,
    borderRadius: Radius.pill,
    backgroundColor: BrandColors.white,
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'center',
    gap: 8,
    borderWidth: 1,
    borderColor: BrandColors.cloud,
  },
  reportBtnText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 14,
    color: BrandColors.error,
  },
  modalOverlay: {
    flex: 1,
    backgroundColor: 'rgba(16,29,50,0.5)',
    justifyContent: 'flex-end',
  },
  modalSheet: {
    backgroundColor: BrandColors.white,
    borderTopLeftRadius: 24,
    borderTopRightRadius: 24,
    paddingHorizontal: 20,
    paddingTop: 12,
    paddingBottom: 36,
    maxHeight: '85%',
    gap: 14,
  },
  modalHandle: {
    width: 36,
    height: 4,
    borderRadius: 2,
    backgroundColor: BrandColors.fog,
    alignSelf: 'center',
    marginBottom: 6,
  },
  modalHeaderRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
  },
  modalTitle: {
    fontFamily: FontFamily.bold,
    fontSize: 18,
    color: BrandColors.navy,
  },
  refInfoBox: {
    backgroundColor: BrandColors.mist,
    padding: 12,
    borderRadius: Radius.md,
    borderWidth: 1,
    borderColor: BrandColors.fog,
    gap: 2,
  },
  refLabel: {
    fontFamily: FontFamily.regular,
    fontSize: 11,
    color: BrandColors.steel,
  },
  refValue: {
    fontFamily: FontFamily.bold,
    fontSize: 13,
    color: BrandColors.navy,
  },
  fieldLabel: {
    fontFamily: FontFamily.bold,
    fontSize: 13,
    color: BrandColors.steel,
    textTransform: 'uppercase',
    letterSpacing: 0.5,
  },
  reasonsList: {
    gap: 8,
  },
  reasonRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 12,
    paddingHorizontal: 14,
    paddingVertical: 12,
    borderRadius: Radius.md,
    borderWidth: 1,
    borderColor: BrandColors.fog,
    backgroundColor: BrandColors.white,
  },
  reasonRowSelected: {
    borderColor: BrandColors.navy,
    backgroundColor: BrandColors.mist,
  },
  radioCircle: {
    width: 18,
    height: 18,
    borderRadius: 9,
    borderWidth: 2,
    borderColor: BrandColors.steel,
    alignItems: 'center',
    justifyContent: 'center',
  },
  radioCircleSelected: {
    borderColor: BrandColors.navy,
  },
  radioInner: {
    width: 8,
    height: 8,
    borderRadius: 4,
    backgroundColor: BrandColors.navy,
  },
  reasonText: {
    fontFamily: FontFamily.medium,
    fontSize: 13,
    color: BrandColors.slate,
    flex: 1,
  },
  reasonTextSelected: {
    fontFamily: FontFamily.semiBold,
    color: BrandColors.navy,
  },
  fieldWrap: {
    gap: 6,
  },
  detailsInput: {
    backgroundColor: BrandColors.mist,
    borderRadius: Radius.md,
    padding: 12,
    fontFamily: FontFamily.regular,
    fontSize: 13,
    color: BrandColors.navy,
    borderWidth: 1,
    borderColor: BrandColors.fog,
    textAlignVertical: 'top',
    minHeight: 70,
  },
  submitDisputeBtn: {
    backgroundColor: BrandColors.navy,
    borderRadius: Radius.pill,
    height: 48,
    alignItems: 'center',
    justifyContent: 'center',
    marginTop: 6,
  },
  submitDisputeBtnText: {
    fontFamily: FontFamily.bold,
    fontSize: 14,
    color: BrandColors.mint,
  },
  successDisputeWrap: {
    alignItems: 'center',
    paddingVertical: 20,
    gap: 10,
  },
  successIconBadge: {
    marginBottom: 6,
  },
  disputeSuccessTitle: {
    fontFamily: FontFamily.bold,
    fontSize: 18,
    color: BrandColors.navy,
  },
  disputeSuccessDesc: {
    fontFamily: FontFamily.regular,
    fontSize: 13,
    color: BrandColors.steel,
    textAlign: 'center',
  },
  ticketBadgeWrap: {
    backgroundColor: BrandColors.mist,
    paddingHorizontal: 14,
    paddingVertical: 6,
    borderRadius: Radius.sm,
    borderWidth: 1,
    borderColor: BrandColors.fog,
  },
  ticketBadgeText: {
    fontFamily: FontFamily.bold,
    fontSize: 14,
    color: BrandColors.navy,
    letterSpacing: 1,
  },
  disputeSupportNote: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: BrandColors.steel,
    textAlign: 'center',
    lineHeight: 18,
    paddingHorizontal: 12,
  },
  doneBtn: {
    backgroundColor: BrandColors.mint,
    borderRadius: Radius.pill,
    height: 46,
    width: '100%',
    alignItems: 'center',
    justifyContent: 'center',
    marginTop: 10,
  },
  doneBtnText: {
    fontFamily: FontFamily.bold,
    fontSize: 14,
    color: BrandColors.navy,
  },
});
