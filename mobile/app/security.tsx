import React, { useState } from 'react';
import {
  StyleSheet,
  ScrollView,
  View,
  Text,
  TouchableOpacity,
  SafeAreaView,
  StatusBar,
  Switch,
  Alert,
  Modal,
  TextInput,
  ActivityIndicator,
} from 'react-native';
import { BrandColors, FontFamily, Radius } from '@/constants/theme';
import { SymbolView } from 'expo-symbols';
import Header from '@/components/Header';
import { PinSheet } from '@/components/Sheets';
import { useAuth } from '@/context/AuthContext';
import { changeTransactionPin, toggleAccountFreeze } from '@/services/api';

export default function SecurityScreen() {
  const { user, token, showToast, refreshUser } = useAuth();
  const [bioEnabled, setBioEnabled] = useState(true);
  const [hideBal, setHideBal] = useState(false);
  const [alertsEnabled, setAlertsEnabled] = useState(true);
  const [frozen, setFrozen] = useState((user as any)?.account_status === 'frozen');
  const [pinSheetVisible, setPinSheetVisible] = useState(false);

  // Change Password Modal State (Screen 101)
  const [passwordModalVisible, setPasswordModalVisible] = useState(false);
  const [currentPassword, setCurrentPassword] = useState('');
  const [newPassword, setNewPassword] = useState('');
  const [confirmPassword, setConfirmPassword] = useState('');
  const [showPass, setShowPass] = useState(false);
  const [updatingPassword, setUpdatingPassword] = useState(false);

  const handleFreezeToggle = () => {
    if (frozen) {
      Alert.alert('Unfreeze your account?', 'Outgoing payments will be allowed again.', [
        { text: 'Cancel', style: 'cancel' },
        {
          text: 'Unfreeze',
          onPress: async () => {
            try {
              const res = await toggleAccountFreeze(false, token);
              if (res?.success) {
                setFrozen(false);
                showToast?.('Account unfrozen');
                refreshUser?.();
              }
            } catch (e) {
              showToast?.('Error unfreezing account');
            }
          },
        },
      ]);
    } else {
      Alert.alert(
        'Freeze your account?',
        'All outgoing payments stop until you unfreeze. Money sent to you still arrives.',
        [
          { text: 'Cancel', style: 'cancel' },
          {
            text: 'Freeze',
            style: 'destructive',
            onPress: async () => {
              try {
                const res = await toggleAccountFreeze(true, token);
                if (res?.success) {
                  setFrozen(true);
                  showToast?.('Account frozen');
                  refreshUser?.();
                }
              } catch (e) {
                showToast?.('Error freezing account');
              }
            },
          },
        ]
      );
    }
  };

  const handlePinComplete = async (newPin: string) => {
    setPinSheetVisible(false);
    try {
      const res = await changeTransactionPin(newPin, undefined, token);
      if (res?.success) {
        showToast?.('Transaction PIN updated successfully!');
        refreshUser?.();
      } else {
        showToast?.(res?.message || 'Failed to update PIN');
      }
    } catch (e) {
      showToast?.('Network error updating PIN');
    }
  };

  const handlePasswordSubmit = async () => {
    if (!currentPassword) {
      showToast?.('Please enter your current password');
      return;
    }
    if (!newPassword || newPassword.length < 8) {
      showToast?.('New password must be at least 8 characters');
      return;
    }
    if (newPassword !== confirmPassword) {
      showToast?.('New passwords do not match');
      return;
    }

    setUpdatingPassword(true);
    // Simulating password change call
    setTimeout(() => {
      setUpdatingPassword(false);
      setPasswordModalVisible(false);
      setCurrentPassword('');
      setNewPassword('');
      setConfirmPassword('');
      showToast?.('Password changed successfully!');
    }, 700);
  };

  return (
    <SafeAreaView style={styles.safeArea}>
      <StatusBar barStyle="dark-content" />
      <Header title="Security Settings" />

      <ScrollView contentContainerStyle={styles.scrollContent} showsVerticalScrollIndicator={false}>
        {/* Toggle Switches (Screen 100, 103) */}
        <View style={styles.cardBox}>
          <View style={styles.toggleRow}>
            <SymbolView
              name={{ ios: 'touchid', android: 'fingerprint', web: 'fingerprint' } as any}
              size={20}
              tintColor={BrandColors.navy}
            />
            <View style={{ flex: 1 }}>
              <Text style={styles.rowLabel}>Biometric authentication</Text>
              <Text style={styles.rowSub}>Log in and authorize payments with Touch / Face ID</Text>
            </View>
            <Switch
              value={bioEnabled}
              onValueChange={setBioEnabled}
              trackColor={{ false: BrandColors.fog, true: BrandColors.evergreen }}
              thumbColor={BrandColors.white}
            />
          </View>

          <View style={styles.toggleRow}>
            <SymbolView
              name={{ ios: 'eye.slash.fill', android: 'visibility_off', web: 'visibility_off' } as any}
              size={20}
              tintColor={BrandColors.navy}
            />
            <View style={{ flex: 1 }}>
              <Text style={styles.rowLabel}>Hide wallet balances</Text>
              <Text style={styles.rowSub}>Mask figures automatically on launch</Text>
            </View>
            <Switch
              value={hideBal}
              onValueChange={setHideBal}
              trackColor={{ false: BrandColors.fog, true: BrandColors.evergreen }}
              thumbColor={BrandColors.white}
            />
          </View>

          <View style={[styles.toggleRow, { borderBottomWidth: 0 }]}>
            <SymbolView
              name={{ ios: 'bell.fill', android: 'notifications', web: 'notifications' } as any}
              size={20}
              tintColor={BrandColors.navy}
            />
            <View style={{ flex: 1 }}>
              <Text style={styles.rowLabel}>Login security alerts</Text>
              <Text style={styles.rowSub}>Instant notification on unrecognized devices</Text>
            </View>
            <Switch
              value={alertsEnabled}
              onValueChange={setAlertsEnabled}
              trackColor={{ false: BrandColors.fog, true: BrandColors.evergreen }}
              thumbColor={BrandColors.white}
            />
          </View>
        </View>

        {/* Credentials and PIN Options (Screens 101 & 102) */}
        <View style={styles.cardBox}>
          <TouchableOpacity
            style={styles.actionRow}
            onPress={() => setPinSheetVisible(true)}
            activeOpacity={0.7}
          >
            <SymbolView
              name={{ ios: 'lock.fill', android: 'lock', web: 'lock' } as any}
              size={20}
              tintColor={BrandColors.navy}
            />
            <View style={{ flex: 1 }}>
              <Text style={styles.rowLabel}>Transaction authorization PIN</Text>
              <Text style={styles.rowSub}>Change your 4-digit payment PIN</Text>
            </View>
            <SymbolView
              name={{ ios: 'chevron.right', android: 'chevron_right', web: 'chevron_right' } as any}
              size={16}
              tintColor={BrandColors.steel}
            />
          </TouchableOpacity>

          <TouchableOpacity
            style={styles.actionRow}
            onPress={() => setPasswordModalVisible(true)}
            activeOpacity={0.7}
          >
            <SymbolView
              name={{ ios: 'key.fill', android: 'vpn_key', web: 'vpn_key' } as any}
              size={20}
              tintColor={BrandColors.navy}
            />
            <View style={{ flex: 1 }}>
              <Text style={styles.rowLabel}>Change account password</Text>
              <Text style={styles.rowSub}>Update your primary login password</Text>
            </View>
            <SymbolView
              name={{ ios: 'chevron.right', android: 'chevron_right', web: 'chevron_right' } as any}
              size={16}
              tintColor={BrandColors.steel}
            />
          </TouchableOpacity>

          <TouchableOpacity
            style={[styles.actionRow, { borderBottomWidth: 0 }]}
            onPress={() => showToast?.('Current Device: iPhone 15 Pro · Session active')}
            activeOpacity={0.7}
          >
            <SymbolView
              name={{ ios: 'iphone', android: 'smartphone', web: 'smartphone' } as any}
              size={20}
              tintColor={BrandColors.navy}
            />
            <View style={{ flex: 1 }}>
              <Text style={styles.rowLabel}>Active sessions & devices</Text>
              <Text style={styles.rowSub}>2 devices authorized</Text>
            </View>
            <SymbolView
              name={{ ios: 'chevron.right', android: 'chevron_right', web: 'chevron_right' } as any}
              size={16}
              tintColor={BrandColors.steel}
            />
          </TouchableOpacity>
        </View>

        {/* Emergency Freeze (Screen 100) */}
        <TouchableOpacity
          style={styles.freezeCard}
          onPress={handleFreezeToggle}
          activeOpacity={0.85}
        >
          <SymbolView
            name={{ ios: 'snowflake', android: 'ac_unit', web: 'ac_unit' } as any}
            size={22}
            tintColor={BrandColors.error}
          />
          <View style={styles.freezeTextWrap}>
            <Text style={styles.freezeTitle}>
              {frozen ? 'Unfreeze account' : 'Emergency account freeze'}
            </Text>
            <Text style={styles.freezeSub}>
              {frozen ? 'Outgoing transactions are currently locked' : 'Instantly halt all outgoing transfers and card payments'}
            </Text>
          </View>
        </TouchableOpacity>
      </ScrollView>

      {/* SCREEN 102: PIN SHEET */}
      <PinSheet
        visible={pinSheetVisible}
        onClose={() => setPinSheetVisible(false)}
        title="Change Transaction PIN"
        subTitle="Enter your new 4-digit payment PIN"
        onPinComplete={handlePinComplete}
      />

      {/* SCREEN 101: CHANGE PASSWORD MODAL */}
      <Modal visible={passwordModalVisible} animationType="slide" transparent>
        <View style={styles.modalOverlay}>
          <View style={styles.modalCard}>
            <View style={styles.modalHeader}>
              <Text style={styles.modalTitle}>Change Password</Text>
              <TouchableOpacity onPress={() => setPasswordModalVisible(false)}>
                <SymbolView
                  name={{ ios: 'xmark.circle.fill', android: 'close', web: 'close' } as any}
                  size={24}
                  tintColor={BrandColors.steel}
                />
              </TouchableOpacity>
            </View>

            <View style={styles.modalBody}>
              <View style={styles.inputWrap}>
                <Text style={styles.inputLabel}>Current Password</Text>
                <TextInput
                  style={styles.textInput}
                  value={currentPassword}
                  onChangeText={setCurrentPassword}
                  secureTextEntry={!showPass}
                  placeholder="Enter current password"
                  placeholderTextColor={BrandColors.steel}
                />
              </View>

              <View style={styles.inputWrap}>
                <Text style={styles.inputLabel}>New Password (Min 8 chars)</Text>
                <TextInput
                  style={styles.textInput}
                  value={newPassword}
                  onChangeText={setNewPassword}
                  secureTextEntry={!showPass}
                  placeholder="Enter new strong password"
                  placeholderTextColor={BrandColors.steel}
                />
              </View>

              <View style={styles.inputWrap}>
                <Text style={styles.inputLabel}>Confirm New Password</Text>
                <TextInput
                  style={styles.textInput}
                  value={confirmPassword}
                  onChangeText={setConfirmPassword}
                  secureTextEntry={!showPass}
                  placeholder="Repeat new password"
                  placeholderTextColor={BrandColors.steel}
                />
              </View>

              <TouchableOpacity
                style={styles.showPassRow}
                onPress={() => setShowPass(!showPass)}
              >
                <SymbolView
                  name={{ ios: showPass ? 'eye.slash.fill' : 'eye.fill', android: showPass ? 'visibility_off' : 'visibility', web: showPass ? 'visibility_off' : 'visibility' } as any}
                  size={16}
                  tintColor={BrandColors.steel}
                />
                <Text style={styles.showPassText}>{showPass ? 'Hide passwords' : 'Show passwords'}</Text>
              </TouchableOpacity>

              <TouchableOpacity
                style={styles.submitBtn}
                onPress={handlePasswordSubmit}
                disabled={updatingPassword}
              >
                {updatingPassword ? (
                  <ActivityIndicator color={BrandColors.white} />
                ) : (
                  <Text style={styles.submitBtnText}>Update Password</Text>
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
  scrollContent: {
    paddingHorizontal: 20,
    paddingTop: 8,
    paddingBottom: 32,
    gap: 14,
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
  toggleRow: {
    flexDirection: 'row',
    alignItems: 'center',
    paddingHorizontal: 16,
    paddingVertical: 14,
    borderBottomWidth: 1,
    borderBottomColor: BrandColors.cloud,
    gap: 12,
  },
  actionRow: {
    flexDirection: 'row',
    alignItems: 'center',
    paddingHorizontal: 16,
    paddingVertical: 14,
    borderBottomWidth: 1,
    borderBottomColor: BrandColors.cloud,
    gap: 12,
  },
  rowLabel: {
    fontFamily: FontFamily.semiBold,
    fontSize: 14,
    color: BrandColors.navy,
  },
  rowSub: {
    fontFamily: FontFamily.regular,
    fontSize: 11,
    color: BrandColors.steel,
    marginTop: 2,
  },
  freezeCard: {
    backgroundColor: BrandColors.errorBg,
    borderRadius: 14,
    padding: 16,
    flexDirection: 'row',
    alignItems: 'center',
    gap: 14,
  },
  freezeTextWrap: {
    flex: 1,
    flexDirection: 'column',
    gap: 2,
  },
  freezeTitle: {
    fontFamily: FontFamily.semiBold,
    fontSize: 14,
    color: BrandColors.error,
  },
  freezeSub: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: BrandColors.slate,
  },
  modalOverlay: {
    flex: 1,
    backgroundColor: 'rgba(16, 29, 50, 0.6)',
    justifyContent: 'flex-end',
  },
  modalCard: {
    backgroundColor: BrandColors.white,
    borderTopLeftRadius: 24,
    borderTopRightRadius: 24,
    padding: 20,
    paddingBottom: 36,
    gap: 16,
  },
  modalHeader: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    paddingBottom: 8,
    borderBottomWidth: 1,
    borderBottomColor: BrandColors.cloud,
  },
  modalTitle: {
    fontFamily: FontFamily.bold,
    fontSize: 17,
    color: BrandColors.navy,
  },
  modalBody: {
    gap: 12,
  },
  inputWrap: {
    gap: 4,
  },
  inputLabel: {
    fontFamily: FontFamily.medium,
    fontSize: 12,
    color: BrandColors.navy,
  },
  textInput: {
    height: 48,
    backgroundColor: BrandColors.mist,
    borderRadius: Radius.md,
    paddingHorizontal: 14,
    fontFamily: FontFamily.regular,
    fontSize: 14,
    color: BrandColors.navy,
    borderWidth: 1,
    borderColor: BrandColors.cloud,
  },
  showPassRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 6,
    paddingVertical: 4,
  },
  showPassText: {
    fontFamily: FontFamily.medium,
    fontSize: 12,
    color: BrandColors.steel,
  },
  submitBtn: {
    height: 48,
    borderRadius: Radius.pill,
    backgroundColor: BrandColors.navy,
    alignItems: 'center',
    justifyContent: 'center',
    marginTop: 8,
  },
  submitBtnText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 14,
    color: BrandColors.white,
  },
});
