import { Platform } from 'react-native';
import Constants from 'expo-constants';

const getBaseUrl = () => {
  // 1. In browser / React Native Web, use current hostname
  if (Platform.OS === 'web' && typeof window !== 'undefined' && window.location?.hostname) {
    const hostname = window.location.hostname;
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

  // 4. Fallback to local WiFi IP
  return 'http://10.156.234.67:8000/api/v1';
};

export const API_BASE_URL = getBaseUrl();

export interface UserProfile {
  id: number;
  email: string;
  first_name?: string | null;
  middle_name?: string | null;
  last_name?: string | null;
  name?: string | null;
  phone?: string | null;
  wallet_balance: number;
  kyc_tier: number;
  kyc_status: string;
  virtual_account_number?: string | null;
  partner_bank?: string | null;
}

export interface AuthResponse {
  success: boolean;
  message: string;
  token?: string;
  user?: UserProfile;
  requires_onboarding?: boolean;
  has_pin?: boolean;
  data?: any;
  errors?: Record<string, string[]>;
}

// Memory token cache for the active session
let authToken: string | null = null;

export const setAuthToken = (token: string | null) => {
  authToken = token;
};

export const getAuthToken = () => authToken;

const defaultHeaders = () => {
  const headers: Record<string, string> = {
    'Accept': 'application/json',
    'Content-Type': 'application/json',
  };
  if (authToken) {
    headers['Authorization'] = `Bearer ${authToken}`;
  }
  return headers;
};

/**
 * Step 1: Register with Email and Password only.
 * Full name and phone are gathered during onboarding after email OTP.
 */
export async function apiRegister(email: string, password: string): Promise<AuthResponse> {
  try {
    const res = await fetch(`${API_BASE_URL}/auth/register`, {
      method: 'POST',
      headers: defaultHeaders(),
      body: JSON.stringify({ email, password }),
    });
    return await res.json();
  } catch (error: any) {
    return {
      success: false,
      message: error?.message || 'Network connection failed. Please ensure backend server is running.',
    };
  }
}

/**
 * Step 2: Verify 6-digit OTP code sent to email.
 */
export async function apiVerifyOtp(email: string, code: string): Promise<AuthResponse> {
  try {
    const res = await fetch(`${API_BASE_URL}/auth/verify-otp`, {
      method: 'POST',
      headers: defaultHeaders(),
      body: JSON.stringify({ email, code }),
    });
    const data: AuthResponse = await res.json();
    if (data.token) {
      setAuthToken(data.token);
    }
    return data;
  } catch (error: any) {
    return {
      success: false,
      message: error?.message || 'Could not verify code. Please check your internet connection.',
    };
  }
}

/**
 * Resend OTP code.
 */
export async function apiResendOtp(email: string): Promise<AuthResponse> {
  try {
    const res = await fetch(`${API_BASE_URL}/auth/resend-otp`, {
      method: 'POST',
      headers: defaultHeaders(),
      body: JSON.stringify({ email }),
    });
    return await res.json();
  } catch (error: any) {
    return {
      success: false,
      message: error?.message || 'Could not resend OTP code.',
    };
  }
}

/**
 * Log In with Email or Phone + Password.
 */
export async function apiLogin(login: string, password: string): Promise<AuthResponse> {
  try {
    const res = await fetch(`${API_BASE_URL}/auth/login`, {
      method: 'POST',
      headers: defaultHeaders(),
      body: JSON.stringify({ login, password }),
    });
    const data: AuthResponse = await res.json();
    if (data.token) {
      setAuthToken(data.token);
    }
    return data;
  } catch (error: any) {
    return {
      success: false,
      message: error?.message || 'Login failed. Please check your connection.',
    };
  }
}

/**
 * Step 3: Complete Onboarding Profile with separate name columns and phone.
 */
export async function apiOnboard(params: {
  first_name: string;
  middle_name?: string;
  last_name: string;
  phone: string;
  date_of_birth?: string;
}): Promise<AuthResponse> {
  try {
    const res = await fetch(`${API_BASE_URL}/auth/onboard`, {
      method: 'POST',
      headers: defaultHeaders(),
      body: JSON.stringify(params),
    });
    return await res.json();
  } catch (error: any) {
    return {
      success: false,
      message: error?.message || 'Could not save profile details.',
    };
  }
}

/**
 * Step 4: Setup 4-digit transaction PIN.
 */
export async function apiSetupPin(pin: string): Promise<AuthResponse> {
  try {
    const res = await fetch(`${API_BASE_URL}/auth/setup-pin`, {
      method: 'POST',
      headers: defaultHeaders(),
      body: JSON.stringify({ pin }),
    });
    return await res.json();
  } catch (error: any) {
    return {
      success: false,
      message: error?.message || 'Could not setup transaction PIN.',
    };
  }
}

/**
 * Verify 4-digit transaction PIN.
 */
export async function apiVerifyPin(pin: string): Promise<AuthResponse> {
  try {
    const res = await fetch(`${API_BASE_URL}/auth/verify-pin`, {
      method: 'POST',
      headers: defaultHeaders(),
      body: JSON.stringify({ pin }),
    });
    return await res.json();
  } catch (error: any) {
    return {
      success: false,
      message: error?.message || 'Could not verify transaction PIN.',
    };
  }
}

/**
 * Get current user profile and wallet state.
 */
export async function apiGetMe(): Promise<AuthResponse> {
  try {
    const res = await fetch(`${API_BASE_URL}/auth/me`, {
      method: 'GET',
      headers: defaultHeaders(),
    });
    return await res.json();
  } catch (error: any) {
    return {
      success: false,
      message: error?.message || 'Could not fetch profile details.',
    };
  }
}

/**
 * Forgot password request.
 */
export async function apiForgotPassword(email: string): Promise<AuthResponse> {
  try {
    const res = await fetch(`${API_BASE_URL}/auth/forgot-password`, {
      method: 'POST',
      headers: defaultHeaders(),
      body: JSON.stringify({ email }),
    });
    return await res.json();
  } catch (error: any) {
    return {
      success: false,
      message: error?.message || 'Could not request password reset.',
    };
  }
}

/**
 * Reset password with code.
 */
export async function apiResetPassword(email: string, code: string, password: string): Promise<AuthResponse> {
  try {
    const res = await fetch(`${API_BASE_URL}/auth/reset-password`, {
      method: 'POST',
      headers: defaultHeaders(),
      body: JSON.stringify({ email, code, password }),
    });
    return await res.json();
  } catch (error: any) {
    return {
      success: false,
      message: error?.message || 'Could not reset password.',
    };
  }
}

/**
 * Log Out.
 */
export async function apiLogout(): Promise<AuthResponse> {
  try {
    const res = await fetch(`${API_BASE_URL}/auth/logout`, {
      method: 'POST',
      headers: defaultHeaders(),
    });
    setAuthToken(null);
    return await res.json();
  } catch (error: any) {
    setAuthToken(null);
    return {
      success: true,
      message: 'Logged out.',
    };
  }
}
