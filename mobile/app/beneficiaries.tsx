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
  Modal,
  ActivityIndicator,
  RefreshControl,
} from 'react-native';
import { useRouter } from 'expo-router';
import { BrandColors, FontFamily, Radius } from '@/constants/theme';
import { SymbolView } from 'expo-symbols';
import Header from '@/components/Header';
import { useAuth } from '@/context/AuthContext';
import { getBeneficiaries, saveBeneficiary, resolveBankAccount } from '@/services/api';

interface Ben {
  id?: number;
  initials?: string;
  name: string;
  account_number: string;
  bank_name: string;
}

export default function BeneficiariesScreen() {
  const router = useRouter();
  const { token, showToast } = useAuth();

  const [beneficiaries, setBeneficiaries] = useState<Ben[]>([]);
  const [loading, setLoading] = useState(true);
  const [modalVisible, setModalVisible] = useState(false);
  const [bankName, setBankName] = useState('Guaranty Trust Bank');
  const [accountNumber, setAccountNumber] = useState('');
  const [accountName, setAccountName] = useState('');
  const [resolving, setResolving] = useState(false);
  const [saving, setSaving] = useState(false);

  const fetchBens = useCallback(async () => {
    try {
      setLoading(true);
      const res = await getBeneficiaries(token);
      if (res?.success && Array.isArray(res.data)) {
        setBeneficiaries(res.data);
      }
    } catch (e) {
      console.warn('Error fetching beneficiaries', e);
    } finally {
      setLoading(false);
    }
  }, [token]);

  useEffect(() => {
    fetchBens();
  }, [fetchBens]);

  const handlePick = (b: Ben) => {
    router.push({
      pathname: '/transfer' as any,
      params: { name: b.name, bank: b.bank_name, account: b.account_number },
    });
  };

  const handleAccountChange = async (val: string) => {
    setAccountNumber(val);
    if (val.length === 10) {
      setResolving(true);
      try {
        const res = await resolveBankAccount(bankName, val);
        if (res?.success && res.data?.account_name) {
          setAccountName(res.data.account_name);
        }
      } catch (err) {}
      setResolving(false);
    }
  };

  const handleSave = async () => {
    if (accountNumber.length !== 10 || !accountName) {
      showToast?.('Please enter a valid 10-digit account number');
      return;
    }
    setSaving(true);
    try {
      const res = await saveBeneficiary(
        {
          name: accountName,
          account_number: accountNumber,
          bank_name: bankName,
        },
        token
      );
      if (res?.success) {
        showToast?.('Beneficiary saved!');
        setModalVisible(false);
        setAccountNumber('');
        setAccountName('');
        fetchBens();
      } else {
        showToast?.(res?.message || 'Could not save beneficiary');
      }
    } catch (err) {
      showToast?.('Network error saving beneficiary');
    } finally {
      setSaving(false);
    }
  };

  return (
    <SafeAreaView style={styles.safeArea}>
      <StatusBar barStyle="dark-content" />
      <Header title="Beneficiaries" />

      <View style={styles.container}>
        <ScrollView
          contentContainerStyle={styles.scrollContent}
          showsVerticalScrollIndicator={false}
          refreshControl={<RefreshControl refreshing={loading} onRefresh={fetchBens} tintColor={BrandColors.evergreen} />}
        >
          {loading && beneficiaries.length === 0 ? (
            <View style={{ paddingVertical: 40, alignItems: 'center' }}>
              <ActivityIndicator size="large" color={BrandColors.navy} />
            </View>
          ) : beneficiaries.length === 0 ? (
            <View style={styles.emptyCard}>
              <SymbolView
                name={{ ios: 'person.2.fill', android: 'people', web: 'people' } as any}
                size={36}
                tintColor={BrandColors.steel}
              />
              <Text style={styles.emptyTitle}>No saved beneficiaries</Text>
              <Text style={styles.emptySub}>
                Frequent recipients you add or transfer to will appear here for fast 1-tap transfers.
              </Text>
            </View>
          ) : (
            <View style={styles.cardBox}>
              {beneficiaries.map((b, idx) => {
                const initials =
                  b.initials ||
                  b.name
                    .split(' ')
                    .map((w) => w[0])
                    .join('')
                    .slice(0, 2)
                    .toUpperCase();

                return (
                  <TouchableOpacity
                    key={b.id || idx}
                    style={[
                      styles.benRow,
                      idx === beneficiaries.length - 1 && { borderBottomWidth: 0 },
                    ]}
                    onPress={() => handlePick(b)}
                    activeOpacity={0.7}
                  >
                    <View style={styles.avatar}>
                      <Text style={styles.avatarText}>{initials}</Text>
                    </View>
                    <View style={styles.info}>
                      <Text style={styles.name}>{b.name}</Text>
                      <Text style={styles.bank}>{b.bank_name} · {b.account_number}</Text>
                    </View>
                    <Text style={styles.sendText}>Send</Text>
                  </TouchableOpacity>
                );
              })}
            </View>
          )}
        </ScrollView>

        <View style={styles.bottomBar}>
          <TouchableOpacity style={styles.addBtn} onPress={() => setModalVisible(true)} activeOpacity={0.88}>
            <SymbolView
              name={{ ios: 'plus', android: 'add', web: 'add' } as any}
              size={18}
              tintColor={BrandColors.white}
            />
            <Text style={styles.addBtnText}>Add beneficiary</Text>
          </TouchableOpacity>
        </View>
      </View>

      {/* Add Beneficiary Modal */}
      <Modal visible={modalVisible} transparent animationType="fade">
        <View style={styles.modalOverlay}>
          <View style={styles.modalContent}>
            <Text style={styles.modalTitle}>Add Beneficiary</Text>

            <Text style={styles.inputLabel}>Bank Name</Text>
            <TextInput
              style={styles.modalInput}
              value={bankName}
              onChangeText={setBankName}
              placeholder="e.g. GTBank, Access Bank"
            />

            <Text style={styles.inputLabel}>Account Number</Text>
            <TextInput
              style={styles.modalInput}
              value={accountNumber}
              onChangeText={handleAccountChange}
              keyboardType="numeric"
              maxLength={10}
              placeholder="10 digit NUBAN"
            />

            {resolving ? (
              <ActivityIndicator size="small" color={BrandColors.evergreen} style={{ marginVertical: 8 }} />
            ) : accountName ? (
              <View style={styles.resolvedBox}>
                <Text style={styles.resolvedNameText}>{accountName}</Text>
              </View>
            ) : null}

            <View style={styles.modalActions}>
              <TouchableOpacity
                style={styles.cancelBtn}
                onPress={() => setModalVisible(false)}
              >
                <Text style={styles.cancelBtnText}>Cancel</Text>
              </TouchableOpacity>

              <TouchableOpacity
                style={styles.saveBtn}
                onPress={handleSave}
                disabled={saving}
              >
                {saving ? (
                  <ActivityIndicator size="small" color={BrandColors.white} />
                ) : (
                  <Text style={styles.saveBtnText}>Save</Text>
                )}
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
  container: {
    flex: 1,
    justifyContent: 'space-between',
  },
  scrollContent: {
    paddingHorizontal: 20,
    paddingTop: 8,
    paddingBottom: 20,
  },
  cardBox: {
    backgroundColor: BrandColors.white,
    borderRadius: 14,
    overflow: 'hidden',
    shadowColor: BrandColors.navy,
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.04,
    shadowRadius: 5,
    elevation: 2,
  },
  benRow: {
    flexDirection: 'row',
    alignItems: 'center',
    paddingHorizontal: 14,
    paddingVertical: 13,
    borderBottomWidth: 1,
    borderBottomColor: BrandColors.cloud,
    gap: 12,
  },
  avatar: {
    width: 40,
    height: 40,
    borderRadius: 20,
    backgroundColor: BrandColors.mint,
    alignItems: 'center',
    justifyContent: 'center',
  },
  avatarText: {
    fontFamily: FontFamily.bold,
    fontSize: 13,
    color: BrandColors.navy,
  },
  info: {
    flex: 1,
  },
  name: {
    fontFamily: FontFamily.medium,
    fontSize: 14,
    color: BrandColors.navy,
  },
  bank: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: BrandColors.steel,
    marginTop: 2,
  },
  sendText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 13,
    color: BrandColors.evergreen,
  },
  bottomBar: {
    paddingHorizontal: 20,
    paddingBottom: 24,
  },
  addBtn: {
    height: 52,
    borderRadius: Radius.pill,
    backgroundColor: BrandColors.navy,
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'center',
    gap: 8,
  },
  addBtnText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 15,
    color: BrandColors.white,
  },
  modalOverlay: {
    flex: 1,
    backgroundColor: 'rgba(10, 26, 47, 0.45)',
    justifyContent: 'center',
    paddingHorizontal: 24,
  },
  modalContent: {
    backgroundColor: BrandColors.white,
    borderRadius: 16,
    padding: 20,
  },
  modalTitle: {
    fontFamily: FontFamily.bold,
    fontSize: 18,
    color: BrandColors.navy,
    marginBottom: 16,
  },
  inputLabel: {
    fontFamily: FontFamily.medium,
    fontSize: 13,
    color: BrandColors.navy,
    marginBottom: 6,
    marginTop: 10,
  },
  modalInput: {
    height: 48,
    borderWidth: 1,
    borderColor: BrandColors.cloud,
    borderRadius: 8,
    paddingHorizontal: 12,
    fontFamily: FontFamily.regular,
    fontSize: 14,
    color: BrandColors.navy,
  },
  resolvedBox: {
    backgroundColor: BrandColors.successBg,
    padding: 10,
    borderRadius: 8,
    marginTop: 10,
  },
  resolvedNameText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 13,
    color: BrandColors.evergreen,
  },
  modalActions: {
    flexDirection: 'row',
    gap: 12,
    marginTop: 20,
  },
  cancelBtn: {
    flex: 1,
    height: 46,
    borderRadius: Radius.pill,
    backgroundColor: BrandColors.cloud,
    alignItems: 'center',
    justifyContent: 'center',
  },
  cancelBtnText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 14,
    color: BrandColors.navy,
  },
  saveBtn: {
    flex: 1,
    height: 46,
    borderRadius: Radius.pill,
    backgroundColor: BrandColors.evergreen,
    alignItems: 'center',
    justifyContent: 'center',
  },
  saveBtnText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 14,
    color: BrandColors.white,
  },
  emptyCard: {
    backgroundColor: BrandColors.white,
    borderRadius: 14,
    padding: 32,
    alignItems: 'center',
    gap: 8,
  },
  emptyTitle: {
    fontFamily: FontFamily.bold,
    fontSize: 16,
    color: BrandColors.navy,
  },
  emptySub: {
    fontFamily: FontFamily.regular,
    fontSize: 13,
    color: BrandColors.steel,
    textAlign: 'center',
    lineHeight: 18,
  },
});
