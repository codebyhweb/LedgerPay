import { Platform } from 'react-native';
import Constants from 'expo-constants';

const getBaseUrl = () => {
  if (!__DEV__) {
    return 'https://paytrel.hwebtechnologies.com/api/v1';
  }

  // 1. In browser / React Native Web, use current hostname
  if (Platform.OS === 'web' && typeof window !== 'undefined' && window.location?.hostname) {
    const hostname = window.location.hostname;
    if (hostname.includes('hwebtechnologies.com') || hostname.includes('paytrel.com')) {
      return `https://${hostname}/api/v1`;
    }
    return `http://${hostname}:8000/api/v1`;
  }

  // 2. In Expo Go or development client on physical device or simulator
  const hostUri =
    Constants.expoConfig?.hostUri ||
    (Constants.manifest2 as any)?.extra?.expoGo?.debuggerHost ||
    (Constants as any)?.manifest?.debuggerHost;

  if (hostUri) {
    const ip = hostUri.split(':')[0];
    if (ip && ip !== 'localhost' && ip !== '127.0.0.1') {
      return `http://${ip}:8000/api/v1`;
    }
  }

  // 3. Android Emulator fallback
  if (Platform.OS === 'android') {
    return 'http://10.0.2.2:8000/api/v1';
  }

  return 'https://paytrel.hwebtechnologies.com/api/v1';
};

export const API_BASE_URL = getBaseUrl();

// Generic helper
async function request(endpoint: string, options: RequestInit = {}) {
  try {
    const res = await fetch(`${API_BASE_URL}${endpoint}`, {
      headers: {
        'Content-Type': 'application/json',
        Accept: 'application/json',
        ...(options.headers || {}),
      },
      ...options,
    });
    return await res.json();
  } catch (error) {
    console.warn(`API request error on ${endpoint}:`, error);
    return null;
  }
}

// 1. WALLET & DASHBOARD
export async function getWalletSummary(token?: string | null) {
  return request('/wallet/summary', {
    headers: token ? { Authorization: `Bearer ${token}` } : {},
  });
}

export async function getBankAccounts(token?: string | null) {
  return request('/bank-accounts', {
    headers: token ? { Authorization: `Bearer ${token}` } : {},
  });
}

export async function fundWallet(amount: number, token?: string | null) {
  return request('/wallet/fund', {
    method: 'POST',
    body: JSON.stringify({ amount }),
    headers: token ? { Authorization: `Bearer ${token}` } : {},
  });
}

export async function getTransactions(type?: string, token?: string | null) {
  const query = type ? `?type=${type}` : '';
  return request(`/transactions${query}`, {
    headers: token ? { Authorization: `Bearer ${token}` } : {},
  });
}

// 2. BENEFICIARIES & TRANSFERS
export async function getBeneficiaries(token?: string | null) {
  return request('/beneficiaries', {
    headers: token ? { Authorization: `Bearer ${token}` } : {},
  });
}

export async function saveBeneficiary(data: { name: string; account_number: string; bank_name: string }, token?: string | null) {
  return request('/beneficiaries', {
    method: 'POST',
    body: JSON.stringify(data),
    headers: token ? { Authorization: `Bearer ${token}` } : {},
  });
}

export async function resolveBankAccount(bank_name: string, account_number: string) {
  return request('/transfers/resolve', {
    method: 'POST',
    body: JSON.stringify({ bank_name, account_number }),
  });
}

export async function executeBankTransfer(data: {
  bank_name: string;
  account_number: string;
  account_name: string;
  amount: number;
  pin: string;
  narration?: string;
}, token?: string | null) {
  return request('/transfers/bank', {
    method: 'POST',
    body: JSON.stringify(data),
    headers: token ? { Authorization: `Bearer ${token}` } : {},
  });
}

// 3. AIRTIME & DATA
export async function getAirtimePlans() {
  return request('/services/airtime/plans');
}

export async function buyAirtime(data: {
  network: string;
  phone: string;
  amount: number;
  pin?: string;
}, token?: string | null) {
  return request('/services/airtime/purchase', {
    method: 'POST',
    body: JSON.stringify(data),
    headers: token ? { Authorization: `Bearer ${token}` } : {},
  });
}

export async function getDataPlans() {
  return request('/services/data/plans');
}

export async function buyData(data: {
  network: string;
  phone: string;
  plan_size: string;
  price: number;
  validity?: string;
  pin?: string;
}, token?: string | null) {
  return request('/services/data/purchase', {
    method: 'POST',
    body: JSON.stringify(data),
    headers: token ? { Authorization: `Bearer ${token}` } : {},
  });
}

// 4. ELECTRICITY & CABLE
export async function verifyElectricityMeter(disco: string, meter_number: string) {
  return request('/services/electricity/verify-meter', {
    method: 'POST',
    body: JSON.stringify({ disco, meter_number }),
  });
}

export async function payElectricity(data: {
  disco: string;
  meter_number: string;
  meter_type: string;
  amount: number;
  pin?: string;
}, token?: string | null) {
  return request('/services/electricity/pay', {
    method: 'POST',
    body: JSON.stringify(data),
    headers: token ? { Authorization: `Bearer ${token}` } : {},
  });
}

export async function verifyCableSmartcard(provider: string, smartcard: string) {
  return request('/services/cable/verify-smartcard', {
    method: 'POST',
    body: JSON.stringify({ provider, smartcard }),
  });
}

export async function payCableSubscription(data: {
  provider: string;
  smartcard: string;
  package_name: string;
  price: number;
  pin?: string;
}, token?: string | null) {
  return request('/services/cable/pay', {
    method: 'POST',
    body: JSON.stringify(data),
    headers: token ? { Authorization: `Bearer ${token}` } : {},
  });
}

// 5. SOCIAL BOOST
export async function orderSocialBoost(data: {
  platform: string;
  service: string;
  quantity: number;
  link: string;
  amount: number;
  pin?: string;
}, token?: string | null) {
  return request('/services/social/order', {
    method: 'POST',
    body: JSON.stringify(data),
    headers: token ? { Authorization: `Bearer ${token}` } : {},
  });
}

export async function getSocialOrders(token?: string | null) {
  return request('/services/social/orders', {
    headers: token ? { Authorization: `Bearer ${token}` } : {},
  });
}

export async function reportSocialOrder(data: {
  reference: string;
  issue_type: string;
  details?: string;
}, token?: string | null) {
  return request('/services/social/report', {
    method: 'POST',
    body: JSON.stringify(data),
    headers: token ? { Authorization: `Bearer ${token}` } : {},
  });
}

// 6. VIRTUAL CARDS
export async function getVirtualCards(token?: string | null) {
  return request('/cards', {
    headers: token ? { Authorization: `Bearer ${token}` } : {},
  });
}

export async function createVirtualCard(data: {
  currency: string;
  network: string;
  cardholder_name?: string;
  pin?: string;
}, token?: string | null) {
  return request('/cards/create', {
    method: 'POST',
    body: JSON.stringify(data),
    headers: token ? { Authorization: `Bearer ${token}` } : {},
  });
}

export async function fundVirtualCard(cardId: number, amount_ngn: number, pin?: string, token?: string | null) {
  return request(`/cards/${cardId}/fund`, {
    method: 'POST',
    body: JSON.stringify({ amount_ngn, pin }),
    headers: token ? { Authorization: `Bearer ${token}` } : {},
  });
}

export async function toggleFreezeVirtualCard(cardId: number, token?: string | null) {
  return request(`/cards/${cardId}/freeze`, {
    method: 'POST',
    headers: token ? { Authorization: `Bearer ${token}` } : {},
  });
}

export async function deleteVirtualCard(cardId: number, token?: string | null) {
  return request(`/cards/${cardId}`, {
    method: 'DELETE',
    headers: token ? { Authorization: `Bearer ${token}` } : {},
  });
}

// 7. VIRTUAL NUMBERS
export async function getActiveVirtualNumbers(token?: string | null) {
  return request('/numbers/active', {
    headers: token ? { Authorization: `Bearer ${token}` } : {},
  });
}

export async function getVirtualNumberHistory(token?: string | null) {
  return request('/numbers/history', {
    headers: token ? { Authorization: `Bearer ${token}` } : {},
  });
}

export async function leaseVirtualNumber(data: {
  country: string;
  service: string;
  price: number;
  pin?: string;
}, token?: string | null) {
  return request('/numbers/purchase', {
    method: 'POST',
    body: JSON.stringify(data),
    headers: token ? { Authorization: `Bearer ${token}` } : {},
  });
}

export async function renewVirtualNumber(id: number | string, token?: string | null) {
  return request(`/numbers/${id}/renew`, {
    method: 'POST',
    headers: token ? { Authorization: `Bearer ${token}` } : {},
  });
}

export async function releaseVirtualNumber(id: number | string, token?: string | null) {
  return request(`/numbers/${id}/release`, {
    method: 'POST',
    headers: token ? { Authorization: `Bearer ${token}` } : {},
  });
}

// 8. DIGITAL PRODUCTS
export async function getProductsCatalog() {
  return request('/products/catalog');
}

export async function getProductOrders(token?: string | null) {
  return request('/products/orders', {
    headers: token ? { Authorization: `Bearer ${token}` } : {},
  });
}

export async function purchaseExamPin(data: {
  exam: string;
  quantity: number;
  email: string;
  amount: number;
  pin?: string;
}, token?: string | null) {
  return request('/products/purchase-exam', {
    method: 'POST',
    body: JSON.stringify(data),
    headers: token ? { Authorization: `Bearer ${token}` } : {},
  });
}

export async function purchaseGiftCard(data: {
  brand: string;
  value_usd: number;
  amount_ngn: number;
  pin?: string;
}, token?: string | null) {
  return request('/products/purchase-gift', {
    method: 'POST',
    body: JSON.stringify(data),
    headers: token ? { Authorization: `Bearer ${token}` } : {},
  });
}

// 9. NOTIFICATIONS & SECURITY
export async function getNotifications(token?: string | null) {
  return request('/notifications', {
    headers: token ? { Authorization: `Bearer ${token}` } : {},
  });
}

export async function markAllNotificationsRead(token?: string | null) {
  return request('/notifications/read-all', {
    method: 'POST',
    headers: token ? { Authorization: `Bearer ${token}` } : {},
  });
}

export async function changeTransactionPin(new_pin: string, current_pin?: string, token?: string | null) {
  return request('/security/change-pin', {
    method: 'POST',
    body: JSON.stringify({ new_pin, current_pin }),
    headers: token ? { Authorization: `Bearer ${token}` } : {},
  });
}

export async function toggleAccountFreeze(freeze: boolean, token?: string | null) {
  return request('/security/freeze', {
    method: 'POST',
    body: JSON.stringify({ freeze }),
    headers: token ? { Authorization: `Bearer ${token}` } : {},
  });
}

export async function upgradeKycTier(token?: string | null) {
  return request('/security/upgrade-tier', {
    method: 'POST',
    headers: token ? { Authorization: `Bearer ${token}` } : {},
  });
}

// 10. TRAVEL (FLIGHTS & BUS)
export async function bookFlight(data: {
  airline: string;
  from_city: string;
  to_city: string;
  trip_type?: string;
  cabin_class?: string;
  price: number;
  fee?: number;
  pin?: string;
}, token?: string | null) {
  return request('/services/flights/book', {
    method: 'POST',
    body: JSON.stringify(data),
    headers: token ? { Authorization: `Bearer ${token}` } : {},
  });
}

export async function bookBus(data: {
  operator: string;
  from_city: string;
  to_city: string;
  departure_time?: string;
  seat_number: number;
  price: number;
  fee?: number;
  pin?: string;
}, token?: string | null) {
  return request('/services/bus/book', {
    method: 'POST',
    body: JSON.stringify(data),
    headers: token ? { Authorization: `Bearer ${token}` } : {},
  });
}

// 11. SEARCH & STATEMENT
export async function searchPaytrel(q: string, token?: string | null) {
  return request(`/search?q=${encodeURIComponent(q)}`, {
    headers: token ? { Authorization: `Bearer ${token}` } : {},
  });
}

export async function getWalletStatement(filters?: { from?: string; to?: string; type?: string }, token?: string | null) {
  const params = new URLSearchParams();
  if (filters?.from) params.append('from', filters.from);
  if (filters?.to) params.append('to', filters.to);
  if (filters?.type) params.append('type', filters.type);
  const q = params.toString() ? `?${params.toString()}` : '';
  return request(`/wallet/statement${q}`, {
    headers: token ? { Authorization: `Bearer ${token}` } : {},
  });
}

// 12. REWARDS & SUPPORT
export async function getRewardsOverview(token?: string | null) {
  return request('/rewards/overview', {
    headers: token ? { Authorization: `Bearer ${token}` } : {},
  });
}

export async function redeemPromoCode(code: string, token?: string | null) {
  return request('/rewards/redeem', {
    method: 'POST',
    body: JSON.stringify({ code }),
    headers: token ? { Authorization: `Bearer ${token}` } : {},
  });
}

export async function submitSupportTicket(data: { subject: string; message: string; transaction_ref?: string }, token?: string | null) {
  return request('/support/ticket', {
    method: 'POST',
    body: JSON.stringify(data),
    headers: token ? { Authorization: `Bearer ${token}` } : {},
  });
}

export async function getFaqs() {
  return request('/support/faqs');
}

// 13. P2P PAYTREL TRANSFERS, PROFILE & CARD LIMITS
export async function resolvePaytrelAccount(identifier: string, token?: string | null) {
  return request('/transfers/resolve-paytrel', {
    method: 'POST',
    body: JSON.stringify({ identifier }),
    headers: token ? { Authorization: `Bearer ${token}` } : {},
  });
}

export async function executePaytrelTransfer(data: {
  recipient: string;
  amount: number;
  pin: string;
  narration?: string;
}, token?: string | null) {
  return request('/transfers/paytrel', {
    method: 'POST',
    body: JSON.stringify(data),
    headers: token ? { Authorization: `Bearer ${token}` } : {},
  });
}

export async function updateUserProfile(data: {
  address?: string;
  city?: string;
  state?: string;
  occupation?: string;
  phone?: string;
}, token?: string | null) {
  return request('/auth/profile', {
    method: 'POST',
    body: JSON.stringify(data),
    headers: token ? { Authorization: `Bearer ${token}` } : {},
  });
}

export async function updateCardLimits(cardId: number | string, limits: {
  daily_limit?: number;
  monthly_limit?: number;
}, token?: string | null) {
  return request(`/cards/${cardId}/limits`, {
    method: 'POST',
    body: JSON.stringify(limits),
    headers: token ? { Authorization: `Bearer ${token}` } : {},
  });
}
