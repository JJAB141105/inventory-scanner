import React, { createContext, useContext, useState, useEffect, ReactNode, useCallback } from 'react';
import { AuthState, LoginResponse } from '@/types/auth';
import { apiService } from '@/services/api';

interface AuthContextType extends AuthState {
  login: (email: string, password: string) => Promise<void>;
  logout: () => Promise<void>;
  refreshUser: () => Promise<void>;
}

const AuthContext = createContext<AuthContextType | undefined>(undefined);

export function AuthProvider({ children }: { children: ReactNode }) {
  const [state, setState] = useState<AuthState>({
    user: null,
    token: null,
    isLoading: true,
    isAuthenticated: false,
  });

  const refreshUser = useCallback(async () => {
    try {
      const response = await apiService.getInstance().get('/me');
      setState((prev) => ({
        ...prev,
        user: response.data.user,
        isAuthenticated: true,
        isLoading: false,
      }));
    } catch {
      await apiService.clearToken();
      setState((prev) => ({
        ...prev,
        user: null,
        token: null,
        isAuthenticated: false,
        isLoading: false,
      }));
    }
  }, []);

  const loadInitialAuth = useCallback(async () => {
    try {
      const token = await apiService.getToken();
      if (token) {
        setState((prev) => ({ ...prev, token, isLoading: true }));
        await refreshUser();
      } else {
        setState((prev) => ({ ...prev, isLoading: false }));
      }
    } catch {
      setState((prev) => ({ ...prev, isLoading: false }));
    }
  }, [refreshUser]);

  useEffect(() => {
    loadInitialAuth();
  }, [loadInitialAuth]);

  const login = async (email: string, password: string): Promise<void> => {
    setState((prev) => ({ ...prev, isLoading: true }));

    try {
      const response = await apiService.getInstance().post<LoginResponse>('/login', {
        email,
        password,
      });

      const { token, user } = response.data;
      await apiService.setToken(token);

      setState({
        user,
        token,
        isAuthenticated: true,
        isLoading: false,
      });
    } catch (error) {
      setState((prev) => ({ ...prev, isLoading: false }));
      throw error;
    }
  };

  const logout = async (): Promise<void> => {
    try {
      await apiService.getInstance().post('/logout');
    } catch {
    } finally {
      await apiService.clearToken();
      setState({
        user: null,
        token: null,
        isAuthenticated: false,
        isLoading: false,
      });
    }
  };

  return (
    <AuthContext.Provider value={{ ...state, login, logout, refreshUser }}>
      {children}
    </AuthContext.Provider>
  );
}

export function useAuth(): AuthContextType {
  const context = useContext(AuthContext);
  if (!context) {
    throw new Error('useAuth must be used within an AuthProvider');
  }
  return context;
}