import React, { useState, useEffect, useCallback } from 'react';
import {
  StyleSheet,
  ScrollView,
  View,
  Text,
  SafeAreaView,
  StatusBar,
  RefreshControl,
} from 'react-native';
import { BrandColors, FontFamily } from '@/constants/theme';
import { SymbolView } from 'expo-symbols';
import Header from '@/components/Header';
import { useAuth } from '@/context/AuthContext';
import { getNotifications, markAllNotificationsRead } from '@/services/api';

interface NotifItem {
  id: string | number;
  ic: any;
  t: string;
  d: string;
  time: string;
  tone: 'ok' | 'warn' | 'err' | 'n';
  read: boolean;
}

export default function NotificationsScreen() {
  const { token, showToast, refreshUser } = useAuth();
  const [loading, setLoading] = useState(true);
  const [notifications, setNotifications] = useState<NotifItem[]>([]);

  const fetchNotifs = useCallback(async () => {
    try {
      setLoading(true);
      const res = await getNotifications(token);
      if (res?.success && Array.isArray(res.data)) {
        const mapped = res.data.map((n: any) => {
          const lowerTitle = (n.title || '').toLowerCase();
          let tone: NotifItem['tone'] = 'n';
          let ic: any = 'bell.fill';

          if (lowerTitle.includes('success') || lowerTitle.includes('received') || lowerTitle.includes('active') || lowerTitle.includes('ready')) {
            tone = 'ok';
            ic = 'checkmark.circle.fill';
          } else if (lowerTitle.includes('pending') || lowerTitle.includes('warn')) {
            tone = 'warn';
            ic = 'clock.fill';
          } else if (lowerTitle.includes('fail') || lowerTitle.includes('refund')) {
            tone = 'err';
            ic = 'exclamationmark.circle.fill';
          }

          const dateStr = n.created_at ? new Date(n.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }) : 'Recent';

          return {
            id: n.id,
            ic,
            t: n.title,
            d: n.message,
            time: dateStr,
            tone,
            read: !!n.read_at,
          };
        });
        setNotifications(mapped);
      }
    } catch (e) {
      console.warn('Error fetching notifications:', e);
    } finally {
      setLoading(false);
    }
  }, [token]);

  useEffect(() => {
    fetchNotifs();
  }, [fetchNotifs]);

  const handleMarkRead = async () => {
    try {
      await markAllNotificationsRead(token);
      showToast?.('All caught up');
      setNotifications((prev) => prev.map((item) => ({ ...item, read: true })));
      refreshUser?.();
    } catch (e) {}
  };

  const getToneColors = (tone: NotifItem['tone']) => {
    switch (tone) {
      case 'ok':
        return { bg: '#E3F7EE', text: BrandColors.evergreen };
      case 'warn':
        return { bg: '#FDF1DC', text: '#9A5B00' };
      case 'err':
        return { bg: '#FBE7E5', text: BrandColors.error };
      case 'n':
      default:
        return { bg: BrandColors.mist, text: BrandColors.navy };
    }
  };

  const hasUnread = notifications.some((n) => !n.read);

  return (
    <SafeAreaView style={styles.safeArea}>
      <StatusBar barStyle="dark-content" />
      <Header
        title="Notifications"
        rightActionLabel={hasUnread ? 'Mark read' : undefined}
        onRightAction={handleMarkRead}
      />

      <ScrollView
        contentContainerStyle={styles.scrollContent}
        showsVerticalScrollIndicator={false}
        refreshControl={<RefreshControl refreshing={loading} onRefresh={fetchNotifs} tintColor={BrandColors.evergreen} />}
      >
        <View style={styles.cardBox}>
          {notifications.map((item, idx) => {
            const toneColors = getToneColors(item.tone);
            const isUnread = !item.read;
            return (
              <View
                key={item.id}
                style={[
                  styles.notifRow,
                  { backgroundColor: isUnread ? '#F4FBF8' : BrandColors.white },
                  idx === notifications.length - 1 && { borderBottomWidth: 0 },
                ]}
              >
                <View style={[styles.iconCircle, { backgroundColor: toneColors.bg }]}>
                  <SymbolView
                    name={item.ic as any}
                    size={18}
                    tintColor={toneColors.text}
                  />
                </View>

                <View style={styles.textWrap}>
                  <Text style={styles.title}>{item.t}</Text>
                  <Text style={styles.desc}>{item.d}</Text>
                </View>

                <Text style={styles.time}>{item.time}</Text>
              </View>
            );
          })}
        </View>
      </ScrollView>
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
  notifRow: {
    flexDirection: 'row',
    paddingHorizontal: 14,
    paddingVertical: 14,
    borderBottomWidth: 1,
    borderBottomColor: BrandColors.cloud,
    gap: 12,
  },
  iconCircle: {
    width: 38,
    height: 38,
    borderRadius: 19,
    alignItems: 'center',
    justifyContent: 'center',
    flexShrink: 0,
  },
  textWrap: {
    flex: 1,
    flexDirection: 'column',
    gap: 3,
  },
  title: {
    fontFamily: FontFamily.semiBold,
    fontSize: 14,
    color: BrandColors.navy,
  },
  desc: {
    fontFamily: FontFamily.regular,
    fontSize: 12,
    color: BrandColors.slate,
    lineHeight: 17,
  },
  time: {
    fontFamily: FontFamily.regular,
    fontSize: 11,
    color: BrandColors.steel,
    flexShrink: 0,
  },
});
