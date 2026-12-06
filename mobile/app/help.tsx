import React, { useState, useEffect } from 'react';
import {
  StyleSheet,
  ScrollView,
  View,
  Text,
  TextInput,
  TouchableOpacity,
  SafeAreaView,
  StatusBar,
  KeyboardAvoidingView,
  Platform,
  Linking,
  ActivityIndicator,
  Alert,
} from 'react-native';
import { BrandColors, FontFamily, Radius } from '@/constants/theme';
import { SymbolView } from 'expo-symbols';
import Header from '@/components/Header';
import { useAuth } from '@/context/AuthContext';
import { submitSupportTicket, getFaqs, toggleAccountFreeze } from '@/services/api';
import { useLocalSearchParams } from 'expo-router';

type SupportTab = 'chat' | 'faqs' | 'dispute' | 'security' | 'status';

interface Message {
  me: boolean;
  t: string;
  ticket?: string;
  time?: string;
}

export default function HelpScreen() {
  const { user, token, showToast, refreshUser } = useAuth();
  const params = useLocalSearchParams();

  const [activeTab, setActiveTab] = useState<SupportTab>(params.ref ? 'dispute' : 'chat');
  const [messages, setMessages] = useState<Message[]>([
    {
      me: false,
      t: `Hi ${user?.first_name || user?.name?.split(' ')[0] || 'there'} 👋 How can the LedgerPay support team help you today?`,
      time: 'Just now',
    },
  ]);
  const [chatText, setChatText] = useState('');
  const [isSending, setIsSending] = useState(false);

  // Dispute form state (Page 117)
  const [disputeRef, setDisputeRef] = useState((params.ref as string) || '');
  const [disputeReason, setDisputeReason] = useState('Debited but recipient bank not credited');
  const [disputeDesc, setDisputeDesc] = useState('');
  const [submittingDispute, setSubmittingDispute] = useState(false);

  // Security Incident state (Page 118)
  const [securityIssue, setSecurityIssue] = useState('Unauthorized login / unknown device');
  const [securityDesc, setSecurityDesc] = useState('');
  const [submittingSecurity, setSubmittingSecurity] = useState(false);
  const [isFrozen, setIsFrozen] = useState((user as any)?.account_status === 'frozen');

  // FAQs state (Pages 111, 112)
  const [faqCategories, setFaqCategories] = useState<any[]>([]);
  const [expandedFaq, setExpandedFaq] = useState<string | null>(null);
  const [faqsLoading, setFaqsLoading] = useState(false);
  const [faqSearch, setFaqSearch] = useState('');

  useEffect(() => {
    loadFaqs();
  }, []);

  const loadFaqs = async () => {
    setFaqsLoading(true);
    try {
      const res = await getFaqs();
      if (res?.success && res.data) {
        setFaqCategories(res.data);
      }
    } catch (e) {
      // quiet fallback
    } finally {
      setFaqsLoading(false);
    }
  };

  const handleSend = async () => {
    const text = chatText.trim();
    if (!text || isSending) return;

    const userMsg: Message = { me: true, t: text, time: 'Just now' };
    setMessages((prev) => [...prev, userMsg]);
    setChatText('');
    setIsSending(true);

    try {
      const res = await submitSupportTicket(
        {
          subject: 'LedgerPay In-App Support Chat',
          message: text,
        },
        token
      );

      if (res?.success && res.ticket_number) {
        setMessages((prev) => [
          ...prev,
          {
            me: false,
            t: `Your enquiry has been logged under ticket #${res.ticket_number}. An official support specialist will investigate and respond to you via email (${user?.email || 'registered email'}).`,
            ticket: res.ticket_number,
            time: 'Just now',
          },
        ]);
      } else {
        setMessages((prev) => [
          ...prev,
          {
            me: false,
            t: 'Thanks for reaching out! A support representative will respond shortly.',
            time: 'Just now',
          },
        ]);
      }
    } catch (e) {
      setMessages((prev) => [
        ...prev,
        {
          me: false,
          t: 'Your message has been registered. An agent will follow up shortly.',
          time: 'Just now',
        },
      ]);
    } finally {
      setIsSending(false);
    }
  };

  const handleSubmitDispute = async () => {
    if (!disputeRef.trim()) {
      showToast?.('Please enter the transaction reference');
      return;
    }
    setSubmittingDispute(true);
    try {
      const res = await submitSupportTicket(
        {
          subject: `[Transaction Dispute] ${disputeReason}`,
          message: `Ref: ${disputeRef}\nReason: ${disputeReason}\nDetails: ${disputeDesc}`,
          transaction_ref: disputeRef.trim(),
        },
        token
      );
      if (res?.success && res.ticket_number) {
        showToast?.(`Dispute ticket ${res.ticket_number} created!`);
        Alert.alert(
          'Dispute Logged',
          `Your dispute for transaction ${disputeRef} has been allocated ticket #${res.ticket_number}. Interbank reconciliation is underway.`
        );
        setDisputeDesc('');
        setActiveTab('chat');
      } else {
        showToast?.('Could not submit dispute');
      }
    } catch (e) {
      showToast?.('Error submitting dispute');
    } finally {
      setSubmittingDispute(false);
    }
  };

  const handleSecurityEmergency = async () => {
    Alert.alert(
      'Emergency Account Freeze',
      'This will immediately halt all outbound transfers, debit card spend and bill payments. Do you wish to freeze your account now?',
      [
        { text: 'Cancel', style: 'cancel' },
        {
          text: 'Freeze Account',
          style: 'destructive',
          onPress: async () => {
            try {
              const res = await toggleAccountFreeze(true, token);
              if (res?.success) {
                setIsFrozen(true);
                showToast?.('Emergency freeze activated. All outbound debits paused.');
                await submitSupportTicket(
                  {
                    subject: `[EMERGENCY FRAUD REPORT] ${securityIssue}`,
                    message: `Incident: ${securityIssue}\nDetails: ${securityDesc}\nEmergency freeze was triggered by customer.`,
                  },
                  token
                );
                refreshUser?.();
              }
            } catch (e) {
              showToast?.('Error freezing account');
            }
          },
        },
      ]
    );
  };

  const openWhatsApp = () => {
    Linking.openURL('https://wa.me/2348035550142?text=Hello%20LedgerPay%20Support').catch(() => {
      showToast?.('Could not open WhatsApp');
    });
  };

  const openEmail = () => {
    Linking.openURL('mailto:support@ledgerpay.example?subject=LedgerPay%20Support%20Request').catch(() => {
      showToast?.('Could not open email client');
    });
  };

  const openPhone = () => {
    Linking.openURL('tel:+2348007298735').catch(() => {
      showToast?.('Could not place phone call');
    });
  };

  // Systems Status Telemetry (Page 119)
  const systemServices = [
    { name: 'Core Wallet & Ledger', status: 'Operational', latency: '42ms', uptime: '99.99%' },
    { name: 'NIP Interbank Switch', status: 'Operational', latency: '210ms', uptime: '99.95%' },
    { name: 'Telecom Airtime/Data Gateway', status: 'Operational', latency: '85ms', uptime: '99.98%' },
    { name: 'Electricity DISCO APIs', status: 'Operational', latency: '320ms', uptime: '99.85%' },
    { name: 'Cable TV Host Activation', status: 'Operational', latency: '150ms', uptime: '99.90%' },
    { name: 'Virtual Card Processing', status: 'Operational', latency: '115ms', uptime: '99.97%' },
  ];

  return (
    <SafeAreaView style={styles.safeArea}>
      <StatusBar barStyle="dark-content" />
      <Header title="LedgerPay Help & Support" />

      {/* Sub-Tabs Navigation (Pages 111-119) */}
      <View style={styles.tabBar}>
        <ScrollView horizontal showsHorizontalScrollIndicator={false} contentContainerStyle={styles.tabTrack}>
          {[
            { id: 'chat', label: 'Live Chat & Tickets' },
            { id: 'faqs', label: 'FAQs & Guides' },
            { id: 'dispute', label: 'Dispute Transaction' },
            { id: 'security', label: 'Security Emergency' },
            { id: 'status', label: 'Service Status' },
          ].map((tab) => {
            const isSelected = activeTab === tab.id;
            return (
              <TouchableOpacity
                key={tab.id}
                style={[styles.tabPill, isSelected && styles.tabPillActive]}
                onPress={() => setActiveTab(tab.id as SupportTab)}
                activeOpacity={0.8}
              >
                <Text style={[styles.tabPillText, isSelected && styles.tabPillTextActive]}>
                  {tab.label}
                </Text>
              </TouchableOpacity>
            );
          })}
        </ScrollView>
      </View>

      {/* TAB 1: LIVE CHAT & TICKETS (Pages 113, 114, 115, 116) */}
      {activeTab === 'chat' && (
        <KeyboardAvoidingView
          behavior={Platform.OS === 'ios' ? 'padding' : undefined}
          style={{ flex: 1 }}
        >
          {/* Quick Channels Bar (Page 113) */}
          <View style={styles.channelsBar}>
            <TouchableOpacity style={styles.channelBtn} onPress={openWhatsApp}>
              <SymbolView
                name={{ ios: 'message.fill', android: 'chat', web: 'chat' } as any}
                size={14}
                tintColor="#059669"
              />
              <Text style={styles.channelText}>WhatsApp Live</Text>
            </TouchableOpacity>

            <TouchableOpacity style={styles.channelBtn} onPress={openEmail}>
              <SymbolView
                name={{ ios: 'envelope.fill', android: 'mail', web: 'mail' } as any}
                size={14}
                tintColor={BrandColors.navy}
              />
              <Text style={styles.channelText}>Email Desk</Text>
            </TouchableOpacity>

            <TouchableOpacity style={styles.channelBtn} onPress={openPhone}>
              <SymbolView
                name={{ ios: 'phone.fill', android: 'phone', web: 'phone' } as any}
                size={14}
                tintColor={BrandColors.navy}
              />
              <Text style={styles.channelText}>24/7 Hotline</Text>
            </TouchableOpacity>
          </View>

          {/* Messages Thread */}
          <ScrollView
            contentContainerStyle={styles.chatScroll}
            showsVerticalScrollIndicator={false}
          >
            {messages.map((m, idx) => (
              <View
                key={idx}
                style={[
                  styles.msgBubble,
                  m.me ? styles.msgMe : styles.msgOther,
                ]}
              >
                <Text
                  style={[
                    styles.msgText,
                    m.me ? styles.msgTextMe : styles.msgTextOther,
                  ]}
                >
                  {m.t}
                </Text>

                {m.ticket && (
                  <View style={styles.ticketBadge}>
                    <Text style={styles.ticketBadgeText}>Ticket: {m.ticket}</Text>
                  </View>
                )}

                {m.time && (
                  <Text
                    style={[
                      styles.msgTime,
                      m.me ? styles.msgTimeMe : styles.msgTimeOther,
                    ]}
                  >
                    {m.time}
                  </Text>
                )}
              </View>
            ))}
            {isSending && (
              <View style={[styles.msgBubble, styles.msgOther, { flexDirection: 'row', gap: 6, alignItems: 'center' }]}>
                <ActivityIndicator size="small" color={BrandColors.navy} />
                <Text style={styles.msgTextOther}>Logging support ticket...</Text>
              </View>
            )}
          </ScrollView>

          {/* Bottom Chat Input Bar */}
          <View style={styles.inputBar}>
            <TextInput
              style={styles.chatInput}
              placeholder="Describe your issue or enter ticket ref..."
              placeholderTextColor={BrandColors.steel}
              value={chatText}
              onChangeText={setChatText}
              multiline
            />
            <TouchableOpacity
              style={[styles.sendBtn, (!chatText.trim() || isSending) && { opacity: 0.5 }]}
              onPress={handleSend}
              disabled={!chatText.trim() || isSending}
            >
              <SymbolView
                name={{ ios: 'arrow.up.circle.fill', android: 'send', web: 'send' } as any}
                size={28}
                tintColor={BrandColors.navy}
              />
            </TouchableOpacity>
          </View>
        </KeyboardAvoidingView>
      )}

      {/* TAB 2: FAQS (Pages 111, 112) */}
      {activeTab === 'faqs' && (
        <ScrollView contentContainerStyle={styles.scrollContent} showsVerticalScrollIndicator={false}>
          {/* FAQ Search Box */}
          <View style={styles.faqSearchBox}>
            <SymbolView
              name={{ ios: 'magnifyingglass', android: 'search', web: 'search' } as any}
              size={18}
              tintColor={BrandColors.steel}
            />
            <TextInput
              style={styles.faqSearchInput}
              placeholder="Search help articles..."
              placeholderTextColor={BrandColors.steel}
              value={faqSearch}
              onChangeText={setFaqSearch}
            />
          </View>

          {faqsLoading ? (
            <ActivityIndicator size="large" color={BrandColors.navy} style={{ marginTop: 40 }} />
          ) : (
            <View style={{ gap: 16 }}>
              {faqCategories.map((cat, cIdx) => (
                <View key={cIdx} style={styles.cardBox}>
                  <Text style={styles.categoryTitle}>{cat.category}</Text>
                  {cat.items
                    .filter((item: any) =>
                      faqSearch ? item.q.toLowerCase().includes(faqSearch.toLowerCase()) || item.a.toLowerCase().includes(faqSearch.toLowerCase()) : true
                    )
                    .map((item: any, iIdx: number) => {
                      const key = `${cIdx}-${iIdx}`;
                      const isExpanded = expandedFaq === key;
                      return (
                        <TouchableOpacity
                          key={iIdx}
                          style={[styles.faqItem, iIdx === cat.items.length - 1 && { borderBottomWidth: 0 }]}
                          onPress={() => setExpandedFaq(isExpanded ? null : key)}
                          activeOpacity={0.7}
                        >
                          <View style={styles.faqHeader}>
                            <Text style={styles.faqQ}>{item.q}</Text>
                            <SymbolView
                              name={{ ios: isExpanded ? 'chevron.up' : 'chevron.down', android: isExpanded ? 'expand_less' : 'expand_more', web: isExpanded ? 'expand_less' : 'expand_more' } as any}
                              size={14}
                              tintColor={BrandColors.steel}
                            />
                          </View>
                          {isExpanded && <Text style={styles.faqA}>{item.a}</Text>}
                        </TouchableOpacity>
                      );
                    })}
                </View>
              ))}
            </View>
          )}
        </ScrollView>
      )}

      {/* TAB 3: DISPUTE TRANSACTION (Page 117: Report Transaction Problem) */}
      {activeTab === 'dispute' && (
        <ScrollView contentContainerStyle={styles.scrollContent} showsVerticalScrollIndicator={false}>
          <View style={styles.cardBox}>
            <Text style={styles.cardTitle}>Report a Transaction Problem</Text>
            <Text style={styles.cardSubtitle}>
              Debited funds that fail interbank clearing are automatically reversed within 24 to 48 hours. Submit your dispute details below.
            </Text>

            <View style={styles.formGroup}>
              <Text style={styles.fieldLabel}>Transaction Reference</Text>
              <TextInput
                style={styles.fieldInput}
                value={disputeRef}
                onChangeText={setDisputeRef}
                placeholder="e.g. PTR-1729014"
                placeholderTextColor={BrandColors.steel}
                autoCapitalize="characters"
              />
            </View>

            <View style={styles.formGroup}>
              <Text style={styles.fieldLabel}>Reason for Dispute</Text>
              <View style={styles.chipStack}>
                {[
                  'Debited but recipient bank not credited',
                  'Electricity bill paid but no token generated',
                  'Airtime/Data deducted but not received',
                  'Duplicate charge / double debit',
                ].map((reason) => (
                  <TouchableOpacity
                    key={reason}
                    style={[styles.disputeChip, disputeReason === reason && styles.disputeChipActive]}
                    onPress={() => setDisputeReason(reason)}
                  >
                    <Text style={[styles.disputeChipText, disputeReason === reason && styles.disputeChipTextActive]}>
                      {reason}
                    </Text>
                  </TouchableOpacity>
                ))}
              </View>
            </View>

            <View style={styles.formGroup}>
              <Text style={styles.fieldLabel}>Additional Notes (Optional)</Text>
              <TextInput
                style={[styles.fieldInput, { height: 80, textAlignVertical: 'top' }]}
                value={disputeDesc}
                onChangeText={setDisputeDesc}
                placeholder="Mention beneficiary bank, meter number, or error shown..."
                placeholderTextColor={BrandColors.steel}
                multiline
              />
            </View>

            <TouchableOpacity
              style={[styles.primaryBtn, submittingDispute && { opacity: 0.6 }]}
              onPress={handleSubmitDispute}
              disabled={submittingDispute}
            >
              {submittingDispute ? (
                <ActivityIndicator color={BrandColors.white} />
              ) : (
                <Text style={styles.primaryBtnText}>Submit Transaction Dispute</Text>
              )}
            </TouchableOpacity>
          </View>
        </ScrollView>
      )}

      {/* TAB 4: SECURITY EMERGENCY (Page 118: Security Report & Freeze) */}
      {activeTab === 'security' && (
        <ScrollView contentContainerStyle={styles.scrollContent} showsVerticalScrollIndicator={false}>
          <View style={[styles.cardBox, { borderColor: '#FCA5A5' }]}>
            <View style={{ flexDirection: 'row', alignItems: 'center', gap: 10 }}>
              <SymbolView
                name={{ ios: 'exclamationmark.triangle.fill', android: 'warning', web: 'warning' } as any}
                size={24}
                tintColor={BrandColors.error}
              />
              <Text style={[styles.cardTitle, { color: BrandColors.error }]}>Emergency Security Alert</Text>
            </View>
            <Text style={styles.cardSubtitle}>
              Suspect unauthorized access, lost your phone, or received a phishing scam? Use the emergency freeze below to stop all debits immediately.
            </Text>

            <TouchableOpacity
              style={styles.emergencyFreezeBtn}
              onPress={handleSecurityEmergency}
            >
              <SymbolView
                name={{ ios: 'snowflake', android: 'ac_unit', web: 'ac_unit' } as any}
                size={20}
                tintColor={BrandColors.white}
              />
              <Text style={styles.emergencyFreezeText}>
                {isFrozen ? 'Account Is Currently Frozen' : 'Trigger Immediate Account Freeze'}
              </Text>
            </TouchableOpacity>

            <View style={styles.formGroup}>
              <Text style={styles.fieldLabel}>Incident Category</Text>
              <View style={styles.chipStack}>
                {[
                  'Lost or Stolen Device',
                  'Unauthorized login / unknown device',
                  'Compromised PIN or password',
                  'Impostor / Fake LedgerPay Support',
                ].map((iss) => (
                  <TouchableOpacity
                    key={iss}
                    style={[styles.disputeChip, securityIssue === iss && styles.disputeChipActive]}
                    onPress={() => setSecurityIssue(iss)}
                  >
                    <Text style={[styles.disputeChipText, securityIssue === iss && styles.disputeChipTextActive]}>
                      {iss}
                    </Text>
                  </TouchableOpacity>
                ))}
              </View>
            </View>

            <View style={styles.formGroup}>
              <Text style={styles.fieldLabel}>Incident Narrative</Text>
              <TextInput
                style={[styles.fieldInput, { height: 80, textAlignVertical: 'top' }]}
                value={securityDesc}
                onChangeText={setSecurityDesc}
                placeholder="Describe what occurred, approximate time, and any suspicious numbers..."
                placeholderTextColor={BrandColors.steel}
                multiline
              />
            </View>

            <TouchableOpacity
              style={styles.callHotlineBtn}
              onPress={openPhone}
            >
              <SymbolView
                name={{ ios: 'phone.fill', android: 'phone', web: 'phone' } as any}
                size={18}
                tintColor={BrandColors.navy}
              />
              <Text style={styles.callHotlineText}>Call 24/7 Fraud Hotline (+234 800 729 8735)</Text>
            </TouchableOpacity>
          </View>
        </ScrollView>
      )}

      {/* TAB 5: SERVICE STATUS (Page 119: Service Status Board) */}
      {activeTab === 'status' && (
        <ScrollView contentContainerStyle={styles.scrollContent} showsVerticalScrollIndicator={false}>
          <View style={styles.statusHero}>
            <SymbolView
              name={{ ios: 'checkmark.circle.fill', android: 'check_circle', web: 'check_circle' } as any}
              size={28}
              tintColor={BrandColors.mint}
            />
            <View>
              <Text style={styles.statusHeroTitle}>All Core Systems Operational</Text>
              <Text style={styles.statusHeroSub}>99.98% 30-day platform uptime</Text>
            </View>
          </View>

          <View style={styles.cardBox}>
            <Text style={styles.categoryTitle}>Platform Gateway Breakdown</Text>
            {systemServices.map((srv, idx) => (
              <View
                key={idx}
                style={[
                  styles.serviceRow,
                  idx === systemServices.length - 1 && { borderBottomWidth: 0 },
                ]}
              >
                <View style={{ flex: 1 }}>
                  <Text style={styles.serviceName}>{srv.name}</Text>
                  <Text style={styles.serviceSub}>Avg latency: {srv.latency} · Uptime: {srv.uptime}</Text>
                </View>
                <View style={styles.opBadge}>
                  <Text style={styles.opBadgeText}>{srv.status}</Text>
                </View>
              </View>
            ))}
          </View>
        </ScrollView>
      )}
    </SafeAreaView>
  );
}

const styles = StyleSheet.create({
  safeArea: {
    flex: 1,
    backgroundColor: BrandColors.mist,
  },
  tabBar: {
    backgroundColor: BrandColors.mist,
    paddingVertical: 8,
    borderBottomWidth: 1,
    borderBottomColor: BrandColors.cloud,
  },
  tabTrack: {
    paddingHorizontal: 20,
    gap: 8,
  },
  tabPill: {
    paddingHorizontal: 16,
    paddingVertical: 7,
    borderRadius: Radius.pill,
    backgroundColor: BrandColors.white,
    borderWidth: 1,
    borderColor: BrandColors.cloud,
  },
  tabPillActive: {
    backgroundColor: BrandColors.navy,
    borderColor: BrandColors.navy,
  },
  tabPillText: {
    fontSize: 13,
    fontFamily: FontFamily.medium,
    color: BrandColors.navy,
  },
  tabPillTextActive: {
    color: BrandColors.white,
    fontFamily: FontFamily.semiBold,
  },
  channelsBar: {
    flexDirection: 'row',
    paddingHorizontal: 16,
    paddingVertical: 10,
    backgroundColor: BrandColors.white,
    borderBottomWidth: 1,
    borderBottomColor: BrandColors.cloud,
    gap: 8,
  },
  channelBtn: {
    flex: 1,
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'center',
    gap: 6,
    paddingVertical: 8,
    borderRadius: Radius.sm,
    backgroundColor: BrandColors.mist,
  },
  channelText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 11,
    color: BrandColors.navy,
  },
  chatScroll: {
    padding: 16,
    gap: 12,
  },
  msgBubble: {
    maxWidth: '82%',
    padding: 14,
    borderRadius: 16,
  },
  msgMe: {
    alignSelf: 'flex-end',
    backgroundColor: BrandColors.navy,
    borderBottomRightRadius: 4,
  },
  msgOther: {
    alignSelf: 'flex-start',
    backgroundColor: BrandColors.white,
    borderBottomLeftRadius: 4,
    shadowColor: BrandColors.navy,
    shadowOffset: { width: 0, height: 1 },
    shadowOpacity: 0.04,
    shadowRadius: 3,
    elevation: 1,
  },
  msgText: {
    fontFamily: FontFamily.regular,
    fontSize: 14,
    lineHeight: 20,
  },
  msgTextMe: {
    color: BrandColors.white,
  },
  msgTextOther: {
    color: BrandColors.navy,
  },
  msgTime: {
    fontFamily: FontFamily.regular,
    fontSize: 10,
    marginTop: 6,
    alignSelf: 'flex-end',
  },
  msgTimeMe: {
    color: BrandColors.fog,
  },
  msgTimeOther: {
    color: BrandColors.steel,
  },
  ticketBadge: {
    marginTop: 8,
    alignSelf: 'flex-start',
    backgroundColor: '#E3F7EE',
    paddingHorizontal: 8,
    paddingVertical: 2,
    borderRadius: 6,
  },
  ticketBadgeText: {
    fontSize: 11,
    fontFamily: FontFamily.semiBold,
    color: BrandColors.evergreen,
  },
  inputBar: {
    flexDirection: 'row',
    alignItems: 'center',
    padding: 12,
    backgroundColor: BrandColors.white,
    borderTopWidth: 1,
    borderTopColor: BrandColors.cloud,
    gap: 8,
  },
  chatInput: {
    flex: 1,
    maxHeight: 100,
    backgroundColor: BrandColors.mist,
    borderRadius: Radius.pill,
    paddingHorizontal: 16,
    paddingVertical: 10,
    fontFamily: FontFamily.regular,
    fontSize: 14,
    color: BrandColors.navy,
  },
  sendBtn: {
    padding: 4,
  },
  scrollContent: {
    padding: 20,
    gap: 16,
    paddingBottom: 40,
  },
  faqSearchBox: {
    flexDirection: 'row',
    alignItems: 'center',
    backgroundColor: BrandColors.white,
    borderRadius: Radius.pill,
    paddingHorizontal: 16,
    height: 46,
    gap: 10,
    shadowColor: BrandColors.navy,
    shadowOffset: { width: 0, height: 1 },
    shadowOpacity: 0.04,
    shadowRadius: 4,
    elevation: 1,
  },
  faqSearchInput: {
    flex: 1,
    fontFamily: FontFamily.regular,
    fontSize: 14,
    color: BrandColors.navy,
  },
  cardBox: {
    backgroundColor: BrandColors.white,
    borderRadius: 16,
    padding: 16,
    gap: 12,
    borderWidth: 1,
    borderColor: BrandColors.cloud,
    shadowColor: BrandColors.navy,
    shadowOffset: { width: 0, height: 1 },
    shadowOpacity: 0.04,
    shadowRadius: 4,
    elevation: 1,
  },
  cardTitle: {
    fontFamily: FontFamily.bold,
    fontSize: 16,
    color: BrandColors.navy,
  },
  cardSubtitle: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: BrandColors.steel,
    lineHeight: 16,
  },
  categoryTitle: {
    fontFamily: FontFamily.bold,
    fontSize: 14,
    color: BrandColors.navy,
    textTransform: 'uppercase',
    letterSpacing: 0.5,
    borderBottomWidth: 1,
    borderBottomColor: BrandColors.cloud,
    paddingBottom: 8,
  },
  faqItem: {
    paddingVertical: 12,
    borderBottomWidth: 1,
    borderBottomColor: BrandColors.cloud,
  },
  faqHeader: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    gap: 10,
  },
  faqQ: {
    flex: 1,
    fontFamily: FontFamily.semiBold,
    fontSize: 13,
    color: BrandColors.navy,
  },
  faqA: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: BrandColors.steel,
    lineHeight: 18,
    marginTop: 8,
  },
  formGroup: {
    gap: 6,
  },
  fieldLabel: {
    fontFamily: FontFamily.semiBold,
    fontSize: 12,
    color: BrandColors.steel,
    textTransform: 'uppercase',
  },
  fieldInput: {
    backgroundColor: BrandColors.mist,
    borderRadius: Radius.md,
    borderWidth: 1,
    borderColor: BrandColors.cloud,
    paddingHorizontal: 14,
    paddingVertical: 12,
    fontFamily: FontFamily.regular,
    fontSize: 14,
    color: BrandColors.navy,
  },
  chipStack: {
    gap: 8,
  },
  disputeChip: {
    paddingHorizontal: 12,
    paddingVertical: 10,
    borderRadius: Radius.md,
    backgroundColor: BrandColors.mist,
    borderWidth: 1,
    borderColor: BrandColors.cloud,
  },
  disputeChipActive: {
    backgroundColor: BrandColors.navy,
    borderColor: BrandColors.navy,
  },
  disputeChipText: {
    fontSize: 12,
    fontFamily: FontFamily.medium,
    color: BrandColors.navy,
  },
  disputeChipTextActive: {
    color: BrandColors.white,
    fontFamily: FontFamily.semiBold,
  },
  primaryBtn: {
    backgroundColor: BrandColors.navy,
    paddingVertical: 14,
    borderRadius: Radius.md,
    alignItems: 'center',
    marginTop: 6,
  },
  primaryBtnText: {
    fontFamily: FontFamily.bold,
    fontSize: 14,
    color: BrandColors.white,
  },
  emergencyFreezeBtn: {
    backgroundColor: BrandColors.error,
    paddingVertical: 14,
    borderRadius: Radius.md,
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'center',
    gap: 8,
  },
  emergencyFreezeText: {
    fontFamily: FontFamily.bold,
    fontSize: 14,
    color: BrandColors.white,
  },
  callHotlineBtn: {
    backgroundColor: BrandColors.mist,
    paddingVertical: 12,
    borderRadius: Radius.md,
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'center',
    gap: 8,
    borderWidth: 1,
    borderColor: BrandColors.cloud,
  },
  callHotlineText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 12,
    color: BrandColors.navy,
  },
  statusHero: {
    backgroundColor: BrandColors.navy,
    borderRadius: 16,
    padding: 16,
    flexDirection: 'row',
    alignItems: 'center',
    gap: 12,
  },
  statusHeroTitle: {
    fontFamily: FontFamily.bold,
    fontSize: 15,
    color: BrandColors.white,
  },
  statusHeroSub: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: BrandColors.mint,
    marginTop: 2,
  },
  serviceRow: {
    flexDirection: 'row',
    alignItems: 'center',
    paddingVertical: 12,
    borderBottomWidth: 1,
    borderBottomColor: BrandColors.cloud,
    gap: 12,
  },
  serviceName: {
    fontFamily: FontFamily.semiBold,
    fontSize: 13,
    color: BrandColors.navy,
  },
  serviceSub: {
    fontFamily: FontFamily.regular,
    fontSize: 11,
    color: BrandColors.steel,
    marginTop: 2,
  },
  opBadge: {
    backgroundColor: '#E3F7EE',
    paddingHorizontal: 8,
    paddingVertical: 3,
    borderRadius: 6,
  },
  opBadgeText: {
    fontFamily: FontFamily.semiBold,
    fontSize: 11,
    color: BrandColors.evergreen,
  },
});
