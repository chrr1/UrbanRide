// Konteks autentikasi global yang terhubung dengan session Laravel via Inertia
import { createContext, useContext, ReactNode } from "react";
import { router, usePage } from "@inertiajs/react";

export interface UserProfile {
  id?: number;
  name: string;
  email: string;
  wallet_balance?: number;
  avatar?: string;
}

interface SharedAuthProps {
  auth?: {
    user: UserProfile | null;
  };
  [key: string]: unknown;
}

interface AuthContextType {
  isLoggedIn: boolean;
  user: UserProfile | null;
  login: (email?: string, name?: string) => void;
  logout: () => void;
}

const AuthContext = createContext<AuthContextType>({
  isLoggedIn: false,
  user: null,
  login: () => {},
  logout: () => {},
});

export function AuthProvider({ children }: { children: ReactNode }) {
  const { auth } = usePage<SharedAuthProps>().props;
  const user = auth?.user ?? null;
  const isLoggedIn = Boolean(user);

  // Quick login via Laravel session (dipakai tombol sosial / quick-login modal)
  const login = (email: string = "chrs@gmail.com", name: string = "Mahasiswa") => {
    router.post(
      "/quick-login",
      {
        email: email.trim() || "chrs@gmail.com",
        name: name.trim() || "Mahasiswa",
      },
      { preserveScroll: true }
    );
  };

  // Logout: hapus session Laravel melalui POST /logout
  const logout = () => {
    router.post("/logout");
  };

  return (
    <AuthContext.Provider value={{ isLoggedIn, user, login, logout }}>
      {children}
    </AuthContext.Provider>
  );
}

export function useAuth() {
  return useContext(AuthContext);
}
