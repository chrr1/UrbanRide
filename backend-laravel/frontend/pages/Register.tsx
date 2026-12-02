import { Head } from "@inertiajs/react";
import AuthCard from "@/components/auth/AuthCard";

// Halaman pendaftaran (register) akun baru pengguna UrbanRide
export default function RegisterPage() {
  return (
    <>
      <Head title="Create Account - UrbanRide" />
      <div
        className="min-h-screen w-full flex flex-col items-center justify-center p-4 sm:p-6"
        style={{
          background: `
            radial-gradient(circle at 50% 0%, rgba(224, 231, 255, 0.7) 0%, rgba(243, 244, 246, 0.4) 60%),
            #F0EEF8
          `,
        }}
      >
        {/* Kartu formulir autentikasi pengguna (mode register) */}
        <AuthCard initialMode="register" />
      </div>
    </>
  );
}
