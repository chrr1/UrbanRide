// Konteks tiket dan riwayat perjalanan yang terhubung ke database Laravel via Inertia
import { createContext, useContext, ReactNode } from "react";
import { router, usePage } from "@inertiajs/react";
import { useAuth } from "@/context/AuthContext";
import { RouteOption, TripHistoryItem } from "@/data/mockData";

export interface PurchasedTicket {
  id: string; // e.g. "UBR-984210"
  routeId: string;
  routeTitle: string;
  vehicleName: string;
  vehicleCode: string;
  vehicleType: "bus" | "train";
  driverName: string;
  driverAvatar: string;
  plateNumber: string;
  originName: string;
  destName: string;
  departureTime: string;
  arrivalTime: string;
  fare: number;
  passengerCount: number;
  passengerName: string;
  paymentMethod: string;
  purchasedAt: string;
  validUntil: string;
  status: "active" | "used" | "expired";
  routeData: RouteOption;
}

interface SharedTicketProps {
  tickets?: PurchasedTicket[];
  tripHistory?: TripHistoryItem[];
  [key: string]: unknown;
}

interface TicketContextType {
  tickets: PurchasedTicket[];
  activeTicket: PurchasedTicket | null;
  history: TripHistoryItem[];
  walletBalance: number;
  buyTicket: (
    ticket: Omit<PurchasedTicket, "id" | "purchasedAt" | "validUntil" | "status">,
    callbacks?: { onSuccess?: () => void; onError?: (message: string) => void }
  ) => PurchasedTicket;
  markTicketUsed: (ticketId: string) => void;
  cancelTicket: (ticketId: string) => void;
  addTripToHistory: (trip: TripHistoryItem) => void;
  deleteTripHistory: (tripId: string) => void;
  clearTickets: () => void;
  topUpWallet: (amount: number) => void;
  hasActiveTicketForRoute: (routeId: string) => boolean;
  getActiveTicketForRoute: (routeId: string) => PurchasedTicket | undefined;
}

const TicketContext = createContext<TicketContextType>({
  tickets: [],
  activeTicket: null,
  history: [],
  walletBalance: 50000,
  buyTicket: () => ({} as PurchasedTicket),
  markTicketUsed: () => {},
  cancelTicket: () => {},
  addTripToHistory: () => {},
  deleteTripHistory: () => {},
  clearTickets: () => {},
  topUpWallet: () => {},
  hasActiveTicketForRoute: () => false,
  getActiveTicketForRoute: () => undefined,
});

export function TicketProvider({ children }: { children: ReactNode }) {
  const { isLoggedIn, user } = useAuth();
  const pageProps = usePage<SharedTicketProps>().props;

  const tickets: PurchasedTicket[] = isLoggedIn ? (pageProps.tickets ?? []) : [];
  const history: TripHistoryItem[] = isLoggedIn ? (pageProps.tripHistory ?? []) : [];
  const walletBalance: number = isLoggedIn ? (user?.wallet_balance ?? 50000) : 50000;

  const buyTicket = (
    data: Omit<PurchasedTicket, "id" | "purchasedAt" | "validUntil" | "status">,
    callbacks?: { onSuccess?: () => void; onError?: (message: string) => void }
  ): PurchasedTicket => {
    const randomHex = Math.floor(100000 + Math.random() * 900000).toString();
    const now = new Date();
    const validUntilDate = new Date(now.getTime() + 4 * 60 * 60 * 1000);
    const ticketCode = `UBR-${randomHex}`;
    const purchasedAt = now.toLocaleTimeString("id-ID", {
      hour: "2-digit",
      minute: "2-digit",
    });
    const validUntil = validUntilDate.toLocaleTimeString("id-ID", {
      hour: "2-digit",
      minute: "2-digit",
    });

    router.post(
      "/tickets",
      {
        ticket_code: ticketCode,
        route_id: data.routeId,
        route_title: data.routeTitle,
        vehicle_name: data.vehicleName,
        vehicle_code: data.vehicleCode,
        vehicle_type: data.vehicleType,
        driver_name: data.driverName,
        driver_avatar: data.driverAvatar,
        plate_number: data.plateNumber,
        origin_name: data.originName,
        dest_name: data.destName,
        departure_time: data.departureTime,
        arrival_time: data.arrivalTime,
        fare: data.fare,
        passenger_count: data.passengerCount,
        passenger_name: data.passengerName,
        payment_method: data.paymentMethod,
        purchased_at: purchasedAt,
        valid_until: validUntil,
        route_data: JSON.parse(JSON.stringify(data.routeData)),
      },
      {
        preserveScroll: true,
        onSuccess: () => callbacks?.onSuccess?.(),
        onError: (errors) => {
          const firstErr = Object.values(errors)[0];
          callbacks?.onError?.(firstErr || "Gagal memproses pembelian tiket.");
        },
      }
    );

    return {
      ...data,
      id: ticketCode,
      purchasedAt,
      validUntil,
      status: "active",
    };
  };

  const markTicketUsed = (ticketId: string) => {
    router.patch(`/tickets/${ticketId}/use`, {}, { preserveScroll: true });
  };

  const cancelTicket = (ticketId: string) => {
    router.delete(`/tickets/${ticketId}`, { preserveScroll: true });
  };

  const addTripToHistory = (trip: TripHistoryItem) => {
    router.post(
      "/trips",
      {
        origin: trip.origin,
        destination: trip.destination,
        route_name: trip.routeName,
        date: trip.date,
        duration_minutes: trip.durationMinutes,
        fare: trip.fare,
        transport_type: trip.transportType,
        ticket_code: trip.ticketCode,
        status: trip.status,
      },
      { preserveScroll: true }
    );
  };

  const deleteTripHistory = (tripId: string) => {
    router.delete(`/trips/${tripId}`, { preserveScroll: true });
  };

  const clearTickets = () => {
    router.post("/tickets/clear", {}, { preserveScroll: true });
  };

  const topUpWallet = (amount: number) => {
    router.post("/wallet/top-up", { amount }, { preserveScroll: true });
  };

  const hasActiveTicketForRoute = (routeId: string): boolean => {
    if (!isLoggedIn) return false;
    return tickets.some((t) => t.routeId === routeId && t.status === "active");
  };

  const getActiveTicketForRoute = (routeId: string): PurchasedTicket | undefined => {
    if (!isLoggedIn) return undefined;
    return tickets.find((t) => t.routeId === routeId && t.status === "active");
  };

  const activeTicket = isLoggedIn
    ? tickets.find((t) => t.status === "active") || null
    : null;

  return (
    <TicketContext.Provider
      value={{
        tickets,
        activeTicket,
        history,
        walletBalance,
        buyTicket,
        markTicketUsed,
        cancelTicket,
        addTripToHistory,
        deleteTripHistory,
        clearTickets,
        topUpWallet,
        hasActiveTicketForRoute,
        getActiveTicketForRoute,
      }}
    >
      {children}
    </TicketContext.Provider>
  );
}

export function useTicket() {
  return useContext(TicketContext);
}
