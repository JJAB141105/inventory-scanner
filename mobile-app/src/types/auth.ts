export interface User {
  id: number;
  name: string;
  last_name: string;
  email: string;
  role: string;
  is_active: boolean;
}

export interface LoginResponse {
  token: string;
  user: User;
}

export interface RefreshTokenResponse {
  token: string;
}

export interface AuthState {
  user: User | null;
  token: string | null;
  isLoading: boolean;
  isAuthenticated: boolean;
}