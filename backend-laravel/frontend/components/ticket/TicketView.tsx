"use client";

import { useState } from "react";
import { QrCode, CheckCircle, Download, X, Bus, Train, ChevronDown } from "lucide-react";
import { RouteOption } from "@/data/mockData";

interface TicketViewProps {
  route?: RouteOption | null;
  onClose?: () => void;
  ticketCode?: string;
  originName?: string;
  destName?: string;
  fare?: number;
  durationMinutes?: number;
}

// Komponen modal boarding pass digital dengan kode QR dan efek holografik
export default function TicketView({
  route,
  onClose,
  ticketCode: propTicketCode,
  originName: propOriginName,
  destName: propDestName,
  fare: propFare,
  durationMinutes: propDuration,
}: TicketViewProps) {
  const [isHolographic, setIsHolographic] = useState(false);
  const [isExpanded, setIsExpanded] = useState(false);
  const [actionMsg, setActionMsg] = useState<string | null>(null);

  const ticketRouteName = route?.title || "Batik Solo Trans K1";
  const originName = propOriginName || route?.legs[0]?.fromName || "Halte Slamet Riyadi";
  const originCode = originName.split(" ").map(w => w[0]).join("").slice(0, 3).toUpperCase();
  const destName = propDestName || route?.stops[route.stops.length - 1]?.name || "Kampus UNS";
  const destCode = destName.split(" ").map(w => w[0]).join("").slice(0, 3).toUpperCase();
  const fareValue = propFare ?? route?.fare ?? 4500;
  const fareFormatted = `Rp ${fareValue.toLocaleString("id-ID")}`;
  const ticketCode = propTicketCode || (route ? `UBR-${route.id.slice(0, 6).toUpperCase()}` : "UBR-SOLO01");
  const durationMin = propDuration ?? route?.totalDurationMinutes ?? 20;
  const duration = `${durationMin} min`;
  const VehicleIcon = route?.vehicle.type === "train" ? Train : Bus;

  return (
    <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70 backdrop-blur-xl">
      {/* Tombol untuk menutup modal boarding pass */}
      {onClose && (
        <button
          onClick={onClose}
          className="absolute top-5 right-5 flex items-center space-x-2 text-white/70 hover:text-white text-xs font-bold transition z-10 px-3 py-2 rounded-xl"
          style={{ background: "rgba(255,255,255,0.08)", border: "1px solid rgba(255,255,255,0.12)" }}
        >
          <X className="w-4 h-4" />
          <span>Close</span>
        </button>
      )}

      <div
        className="relative w-full max-w-sm animate-fadeIn"
        style={{ perspective: "1000px" }}
      >
        {/* Kartu digital boarding pass tiket penumpang */}
        <div
          className={`relative rounded-[28px] overflow-hidden shadow-[0_32px_80px_-10px_rgba(0,0,0,0.5)] transition-all duration-700 cursor-pointer ${
            isHolographic ? "scale-[1.02] rotate-y-3" : ""
          }`}
          style={{
            background: isHolographic
              ? "linear-gradient(135deg, #0a0a0a 0%, #111827 25%, #064e3b 50%, #0a0a0a 75%, #111827 100%)"
              : "linear-gradient(160deg, #111111 0%, #1a1a1a 60%, #0d1f14 100%)",
            backgroundSize: isHolographic ? "400% 400%" : "100% 100%",
          }}
          onClick={() => setIsHolographic(!isHolographic)}
        >
          {/* Holographic Shimmer Overlay */}
          {isHolographic && (
            <div
              className="absolute inset-0 pointer-events-none z-10"
              style={{
                background: "linear-gradient(105deg, transparent 40%, rgba(16,185,129,0.15) 50%, rgba(139,92,246,0.1) 55%, transparent 60%)",
                animation: "holographic-sweep 2s linear infinite",
              }}
            />
          )}

          {/* === TOP SECTION — Airline style header === */}
          <div className="relative z-10 p-6 pb-4">
            {/* Brand Row */}
            <div className="flex items-center justify-between mb-6">
              <div className="flex items-center space-x-3">
                <div className="w-11 h-11 rounded-xl flex items-center justify-center" style={{ background: "rgba(204,255,0,0.1)", border: "1px solid rgba(204,255,0,0.25)" }}>
                  <VehicleIcon className="w-5 h-5" style={{ color: "var(--accent-cyber-lime)" }} />
                </div>
                <div>
                  <p className="text-[10px] font-bold uppercase tracking-[0.2em]" style={{ color: "var(--accent-cyber-lime)" }}>UrbanRide Transit</p>
                  <p className="text-sm font-bold text-white">Digital Boarding Pass</p>
                </div>
              </div>
              <div className="text-right">
                <p className="text-[10px] text-white/40 uppercase tracking-wider">Status</p>
                <div className="flex items-center space-x-1.5 mt-0.5 justify-end">
                  <span className="w-2 h-2 rounded-full animate-pulse" style={{ background: "var(--accent-cyber-lime)" }} />
                  <span className="text-xs font-bold" style={{ color: "var(--accent-cyber-lime)" }}>VALID</span>
                </div>
              </div>
            </div>

            {/* === ROUTE VISUALIZATION — Airport boarding pass style === */}
            <div className="flex items-center justify-between mb-6">
              {/* Origin */}
              <div className="text-center">
                <p className="text-5xl font-black text-white tracking-tighter leading-none font-display">{originCode}</p>
                <p className="text-xs text-white/50 mt-2 max-w-[90px] leading-tight">{originName.split("(")[0].trim()}</p>
              </div>

              {/* Journey Path */}
              <div className="flex-1 mx-3 flex flex-col items-center space-y-1.5">
                <p className="text-[10px] text-white/40 font-bold uppercase tracking-widest">{duration}</p>
                <div className="w-full flex items-center">
                  <div className="w-2.5 h-2.5 rounded-full border-2 border-white/40 shrink-0" />
                  <div className="flex-1 border-t border-dashed border-white/20 relative">
                    <div
                      className="absolute -top-2.5 left-1/2 -translate-x-1/2 w-6 h-6 rounded-full flex items-center justify-center"
                      style={{ background: "rgba(204,255,0,0.15)", border: "1px solid rgba(204,255,0,0.35)" }}
                    >
                      <VehicleIcon className="w-3.5 h-3.5" style={{ color: "var(--accent-cyber-lime)" }} />
                    </div>
                  </div>
                  <div className="w-2.5 h-2.5 rounded-full shrink-0" style={{ background: "var(--accent-cyber-lime)" }} />
                </div>
                <p className="text-[10px] font-bold" style={{ color: "var(--accent-cyber-lime)" }}>{ticketRouteName}</p>
              </div>

              {/* Destination */}
              <div className="text-center">
                <p className="text-5xl font-black text-white tracking-tighter leading-none font-display">{destCode}</p>
                <p className="text-xs text-white/50 mt-2 max-w-[90px] leading-tight">{destName.split("(")[0].trim()}</p>
              </div>
            </div>

            {/* Quick Stats Row */}
            <div className="grid grid-cols-3 gap-2 p-4 rounded-2xl" style={{ background: "rgba(255,255,255,0.05)", border: "1px solid rgba(255,255,255,0.08)" }}>
              <div className="text-center">
                <p className="text-[10px] text-white/40 uppercase tracking-wider font-bold">Date</p>
                <p className="text-sm font-bold text-white mt-1">
                  {new Date().toLocaleDateString("id-ID", { day: "2-digit", month: "short" })}
                </p>
              </div>
              <div className="text-center border-x" style={{ borderColor: "rgba(255,255,255,0.08)" }}>
                <p className="text-[10px] text-white/40 uppercase tracking-wider font-bold">Fare</p>
                <p className="text-sm font-bold mt-1" style={{ color: "var(--accent-cyber-lime)" }}>{fareFormatted}</p>
              </div>
              <div className="text-center">
                <p className="text-[10px] text-white/40 uppercase tracking-wider font-bold">Class</p>
                <p className="text-sm font-bold text-white mt-1">Student</p>
              </div>
            </div>
          </div>

          {/* === TEAR LINE PERFORATION === */}
          <div className="relative flex items-center justify-between h-6" style={{ background: "rgba(255,255,255,0.03)" }}>
            <div className="w-4 h-8 rounded-full bg-black/70 -ml-4 shrink-0" />
            <div className="flex-1 border-t-2 border-dashed mx-1" style={{ borderColor: "rgba(255,255,255,0.12)" }} />
            <div className="w-4 h-8 rounded-full bg-black/70 -mr-4 shrink-0" />
          </div>

          {/* Bagian kode QR tap-in gate stasiun dan kode tiket */}
          <div className="relative z-10 p-6 pt-5">
            <div className="flex items-center justify-between">
              {/* Ticket Code & Barcode info */}
              <div className="space-y-2.5">
                <div>
                  <p className="text-[10px] text-white/40 uppercase tracking-widest font-bold">Ticket Code</p>
                  <p className="text-lg font-black text-white tracking-widest font-mono mt-0.5">{ticketCode}</p>
                </div>
                <p className="text-xs text-white/30 leading-tight max-w-[140px]">Scan at station gate reader or show to conductor</p>
              </div>

              {/* QR Code */}
              <div
                className="p-3.5 rounded-2xl"
                style={{ background: "rgba(255,255,255,0.07)", border: "1px solid rgba(255,255,255,0.12)" }}
              >
                <div className="relative">
                  <QrCode className="w-20 h-20 text-white" />
                  {/* Holographic QR overlay */}
                  {isHolographic && (
                    <div className="absolute inset-0 rounded-lg" style={{ background: "linear-gradient(135deg, rgba(16,185,129,0.3), rgba(139,92,246,0.2))", mixBlendMode: "overlay" }} />
                  )}
                </div>
              </div>
            </div>

            {/* Expand button for details */}
            <button
              onClick={(e) => { e.stopPropagation(); setIsExpanded(!isExpanded); }}
              className="w-full mt-4 flex items-center justify-center space-x-1.5 text-white/40 hover:text-white/70 transition text-xs font-bold uppercase tracking-wider"
            >
              <span>{isExpanded ? "Hide" : "Show"} Journey Details</span>
              <ChevronDown className={`w-3.5 h-3.5 transition-transform ${isExpanded ? "rotate-180" : ""}`} />
            </button>

            {/* Expanded Journey Detail */}
            {isExpanded && route && (
              <div className="mt-3 space-y-2 pt-3 border-t" style={{ borderColor: "rgba(255,255,255,0.08)" }}>
                {route.stops.slice(0, 4).map((stop, i) => (
                  <div key={i} className="flex items-center space-x-2.5">
                    <div className="w-2 h-2 rounded-full shrink-0" style={{ background: i === 0 ? "var(--accent-cyber-lime)" : i === route.stops.length - 1 ? "#a78bfa" : "rgba(255,255,255,0.3)" }} />
                    <p className="text-xs text-white/60 truncate">{stop.name}</p>
                    {stop.time && <p className="text-xs text-white/30 ml-auto shrink-0">{stop.time}</p>}
                  </div>
                ))}
                {route.stops.length > 4 && (
                  <p className="text-xs text-white/30 pl-4">+{route.stops.length - 4} more stops...</p>
                )}
              </div>
            )}
          </div>

          {/* Eco Badge Bottom */}
          <div className="px-6 pb-5 flex items-center justify-between">
            <div className="flex items-center space-x-1.5 px-3 py-1.5 rounded-full" style={{ background: "rgba(204,255,0,0.08)", border: "1px solid rgba(204,255,0,0.18)" }}>
              <span className="text-xs font-bold" style={{ color: "var(--accent-cyber-lime)" }}>🌿</span>
              <span className="text-xs font-bold uppercase tracking-wider" style={{ color: "var(--accent-cyber-lime)" }}>CO₂ Saved: ~1.2 kg</span>
            </div>
            <p className="text-[10px] text-white/20 font-mono">v{new Date().getFullYear()}</p>
          </div>

          {/* Click to toggle hint */}
          <p className="text-center text-[9px] text-white/20 pb-4 tracking-wider">
            {isHolographic ? "✦ Holographic Mode Active" : "TAP CARD TO ACTIVATE HOLOGRAPHIC"}
          </p>
        </div>

        {/* Tombol Download Boarding Pass (PDF langsung tanpa dialog print) */}
        <div className="mt-5">
          <button
            type="button"
            onClick={() => {
              const dateStr = new Date().toLocaleDateString("id-ID", {
                day: "2-digit",
                month: "short",
              });

              const w = 1120;
              const h = 500;
              const canvas = document.createElement("canvas");
              canvas.width = w;
              canvas.height = h;
              const ctx = canvas.getContext("2d");
              if (!ctx) return;

              // Background putih bersih + kartu hitam-putih landscape
              ctx.fillStyle = "#f4f4f5";
              ctx.fillRect(0, 0, w, h);

              ctx.fillStyle = "#ffffff";
              ctx.strokeStyle = "#111111";
              ctx.lineWidth = 3;
              ctx.beginPath();
              ctx.roundRect(20, 20, w - 40, h - 40, 24);
              ctx.fill();
              ctx.stroke();

              const splitX = 780;

              // Header kiri
              ctx.textAlign = "left";
              ctx.fillStyle = "#111111";
              ctx.font = "800 18px sans-serif";
              ctx.fillText("URBANRIDE TRANSIT  •  DIGITAL BOARDING PASS", 56, 72);

              ctx.textAlign = "right";
              ctx.fillStyle = "#111111";
              ctx.font = "bold 16px sans-serif";
              ctx.fillText("STATUS: VALID", splitX - 36, 72);

              // Garis tipis di bawah header
              ctx.strokeStyle = "#e5e7eb";
              ctx.lineWidth = 2;
              ctx.beginPath();
              ctx.moveTo(56, 94);
              ctx.lineTo(splitX - 36, 94);
              ctx.stroke();

              // Origin -> Destination
              ctx.textAlign = "left";
              ctx.fillStyle = "#111111";
              ctx.font = "900 76px sans-serif";
              ctx.fillText(originCode, 56, 205);
              ctx.fillStyle = "#52525b";
              ctx.font = "20px sans-serif";
              ctx.fillText(originName.split("(")[0].trim().slice(0, 26), 56, 240);

              ctx.textAlign = "center";
              ctx.fillStyle = "#52525b";
              ctx.font = "bold 16px sans-serif";
              ctx.fillText(duration.toUpperCase(), (56 + splitX - 36) / 2, 165);
              ctx.fillStyle = "#111111";
              ctx.font = "bold 18px sans-serif";
              ctx.fillText(`───  ${ticketRouteName.slice(0, 26)}  ───`, (56 + splitX - 36) / 2, 198);

              ctx.textAlign = "right";
              ctx.fillStyle = "#111111";
              ctx.font = "900 76px sans-serif";
              ctx.fillText(destCode, splitX - 36, 205);
              ctx.fillStyle = "#52525b";
              ctx.font = "20px sans-serif";
              ctx.fillText(destName.split("(")[0].trim().slice(0, 26), splitX - 36, 240);

              // Info bawah kiri (Date, Fare, Class)
              ctx.fillStyle = "#f4f4f5";
              ctx.strokeStyle = "#e4e4e7";
              ctx.lineWidth = 2;
              ctx.beginPath();
              ctx.roundRect(56, 290, splitX - 92, 110, 16);
              ctx.fill();
              ctx.stroke();

              const col1 = 150;
              const col2 = 400;
              const col3 = 640;
              ctx.textAlign = "center";
              ctx.fillStyle = "#71717a";
              ctx.font = "bold 14px sans-serif";
              ctx.fillText("DATE", col1, 330);
              ctx.fillText("FARE", col2, 330);
              ctx.fillText("CLASS", col3, 330);

              ctx.fillStyle = "#111111";
              ctx.font = "bold 24px sans-serif";
              ctx.fillText(dateStr, col1, 368);
              ctx.fillText(fareFormatted, col2, 368);
              ctx.fillText("Student", col3, 368);

              ctx.textAlign = "left";
              ctx.fillStyle = "#71717a";
              ctx.font = "14px sans-serif";
              ctx.fillText("Powered by UrbanRide Smart Transit System", 56, 444);

              // Garis sobekan vertikal + takik atas bawah
              ctx.strokeStyle = "#a1a1aa";
              ctx.lineWidth = 3;
              ctx.setLineDash([10, 8]);
              ctx.beginPath();
              ctx.moveTo(splitX, 42);
              ctx.lineTo(splitX, h - 42);
              ctx.stroke();
              ctx.setLineDash([]);

              ctx.fillStyle = "#f4f4f5";
              ctx.beginPath();
              ctx.arc(splitX, 20, 16, 0, Math.PI * 2);
              ctx.arc(splitX, h - 20, 16, 0, Math.PI * 2);
              ctx.fill();

              // Stub kanan: Ticket Code + QR hitam-putih
              const stubCenter = splitX + (w - 20 - splitX) / 2;
              ctx.textAlign = "center";
              ctx.fillStyle = "#71717a";
              ctx.font = "bold 14px sans-serif";
              ctx.fillText("TICKET CODE", stubCenter, 82);

              ctx.fillStyle = "#111111";
              ctx.font = "bold 30px monospace";
              ctx.fillText(ticketCode, stubCenter, 120);

              const qrSize = 200;
              const qrX = stubCenter - qrSize / 2;
              const qrY = 150;
              ctx.fillStyle = "#ffffff";
              ctx.strokeStyle = "#111111";
              ctx.lineWidth = 2;
              ctx.beginPath();
              ctx.roundRect(qrX, qrY, qrSize, qrSize, 16);
              ctx.fill();
              ctx.stroke();

              ctx.fillStyle = "#111111";
              const cell = 16;
              for (let r = 0; r < 10; r++) {
                for (let c = 0; c < 10; c++) {
                  const isCorner = (r < 3 && c < 3) || (r < 3 && c > 6) || (r > 6 && c < 3);
                  const hash = (ticketCode.charCodeAt((r + c) % ticketCode.length) + r * 7 + c * 13) % 3 === 0;
                  if (isCorner || hash) {
                    ctx.fillRect(qrX + 22 + c * cell, qrY + 22 + r * cell, cell - 3, cell - 3);
                  }
                }
              }

              ctx.fillStyle = "#52525b";
              ctx.font = "14px sans-serif";
              ctx.fillText("Scan at station gate", stubCenter, 390);
              ctx.fillText("or show to conductor", stubCenter, 412);

              // Convert canvas JPEG -> PDF 1.4 binary & download langsung
              const dataUrl = canvas.toDataURL("image/jpeg", 0.95);
              const base64 = dataUrl.split(",")[1];
              const bin = atob(base64);
              const imgBytes = new Uint8Array(bin.length);
              for (let i = 0; i < bin.length; i++) imgBytes[i] = bin.charCodeAt(i);

              const enc = new TextEncoder();
              const parts: (string | Uint8Array)[] = [];
              const offsets: number[] = [];
              let len = 0;
              const push = (chunk: string | Uint8Array) => {
                parts.push(chunk);
                len += typeof chunk === "string" ? enc.encode(chunk).length : chunk.length;
              };

              push("%PDF-1.4\n");
              offsets.push(len);
              push("1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n");
              offsets.push(len);
              push("2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n");
              offsets.push(len);
              push(`3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 ${w} ${h}] /Resources << /XObject << /Im0 4 0 R >> >> /Contents 5 0 R >>\nendobj\n`);
              offsets.push(len);
              push(`4 0 obj\n<< /Type /XObject /Subtype /Image /Width ${w} /Height ${h} /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode /Length ${imgBytes.length} >>\nstream\n`);
              push(imgBytes);
              push("\nendstream\nendobj\n");
              const contentStream = `q\n${w} 0 0 ${h} 0 0 cm\n/Im0 Do\nQ\n`;
              offsets.push(len);
              push(`5 0 obj\n<< /Length ${contentStream.length} >>\nstream\n${contentStream}endstream\nendobj\n`);

              const xrefPos = len;
              push(`xref\n0 6\n0000000000 65535 f \n`);
              offsets.forEach((off) => push(`${String(off).padStart(10, "0")} 00000 n \n`));
              push(`trailer\n<< /Size 6 /Root 1 0 R >>\nstartxref\n${xrefPos}\n%%EOF`);

              const blobParts = parts.map((p) =>
                typeof p === "string" ? enc.encode(p) : p
              ) as BlobPart[];
              const pdfBlob = new Blob(blobParts, { type: "application/pdf" });
              const url = URL.createObjectURL(pdfBlob);
              const a = document.createElement("a");
              a.href = url;
              a.download = `UrbanRide-BoardingPass-${ticketCode}.pdf`;
              document.body.appendChild(a);
              a.click();
              document.body.removeChild(a);
              URL.revokeObjectURL(url);

              setActionMsg("Boarding Pass PDF terunduh!");
              setTimeout(() => setActionMsg(null), 2500);
            }}
            className="w-full py-3.5 px-4 rounded-2xl font-bold text-sm flex items-center justify-center space-x-2 transition-all active:scale-95 cursor-pointer"
            style={{ background: "rgba(255,255,255,0.12)", border: "1px solid rgba(255,255,255,0.2)", color: "white" }}
          >
            <Download className="w-4.5 h-4.5" style={{ color: "var(--accent-cyber-lime)" }} />
            <span>{actionMsg || "Download Boarding Pass (PDF)"}</span>
          </button>
        </div>

        <p className="text-center text-white/30 text-[10px] mt-3 font-medium">
          Powered by UrbanRide Smart Transit System
        </p>
      </div>
    </div>
  );
}
