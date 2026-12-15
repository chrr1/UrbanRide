"use client";

import { useEffect, useRef, useState } from "react";
import L from "leaflet";
import { LocateFixed } from "lucide-react";
import { RouteOption, VehicleInfo, LocationItem, StopItem } from "@/data/mockData";
import { MAP_PROVIDERS } from "@/config/mapConfig";

const DEFAULT_CENTER: [number, number] = [-7.5650, 110.8200];
const DEFAULT_ZOOM = 13;

interface MapViewProps {
  selectedRoute?: RouteOption | null;
  activeVehicle?: VehicleInfo | null;
  locations: LocationItem[];
  originLocation?: LocationItem | null;
  destinationLocation?: LocationItem | null;
  activeJourneyMode?: boolean;
  activeStopIndex?: number;
  onSelectStation?: (location: LocationItem) => void;
  onStopIndexChange?: (stopIndex: number) => void;
}

// Hitung sudut arah (bearing 0-360 derajat) antara 2 koordinat untuk rotasi panah navigasi
function calculateBearing(from: [number, number], to: [number, number]): number {
  const toRad = (deg: number) => (deg * Math.PI) / 180;
  const toDeg = (rad: number) => (rad * 180) / Math.PI;
  const lat1 = toRad(from[0]);
  const lat2 = toRad(to[0]);
  const dLon = toRad(to[1] - from[1]);
  const y = Math.sin(dLon) * Math.cos(lat2);
  const x =
    Math.cos(lat1) * Math.sin(lat2) -
    Math.sin(lat1) * Math.cos(lat2) * Math.cos(dLon);
  return (toDeg(Math.atan2(y, x)) + 360) % 360;
}

export default function MapView({
  selectedRoute,
  activeVehicle,
  locations,
  originLocation,
  destinationLocation,
  activeJourneyMode = false,
  activeStopIndex = 0,
  onSelectStation,
  onStopIndexChange,
}: MapViewProps) {
  const mapRef = useRef<L.Map | null>(null);
  const mapContainerRef = useRef<HTMLDivElement>(null);
  const markersRef = useRef<L.LayerGroup | null>(null);
  const polylinesRef = useRef<L.Polyline[]>([]);
  const navArrowMarkerRef = useRef<L.Marker | null>(null);
  const traveledLineRef = useRef<L.Polyline | null>(null);
  const remainingLineRef = useRef<L.Polyline | null>(null);
  const autoFollowRef = useRef<boolean>(true);
  const initialViewRef = useRef<{ center: L.LatLng; zoom: number } | null>(null);
  const hasSavedInitialViewRef = useRef<boolean>(false);

  const [isMapMoved, setIsMapMoved] = useState<boolean>(false);
  const [activeRoadPath, setActiveRoadPath] = useState<[number, number][]>([]);
  const onStopIndexChangeRef = useRef(onStopIndexChange);
  onStopIndexChangeRef.current = onStopIndexChange;

  // Ambil & simpan jalur jalan raya OSRM hanya ketika selectedRoute berubah (tidak ter-reset saat activeStopIndex naik)
  useEffect(() => {
    if (!selectedRoute || selectedRoute.polylineCoordinates.length === 0) {
      setActiveRoadPath([]);
      return;
    }

    setActiveRoadPath(selectedRoute.polylineCoordinates);
    const stops = selectedRoute.stops;
    if (!stops || stops.length < 2) return;

    let cancelled = false;
    const coordParam = stops.map((s) => `${s.longitude},${s.latitude}`).join(";");
    const osrmUrl = `https://router.project-osrm.org/route/v1/driving/${coordParam}?overview=full&geometries=geojson`;

    fetch(osrmUrl)
      .then((res) => {
        if (!res.ok) throw new Error("OSRM request failed");
        return res.json();
      })
      .then((data) => {
        if (cancelled) return;
        if (data.routes && data.routes[0] && data.routes[0].geometry?.coordinates) {
          const roadCoords: [number, number][] = data.routes[0].geometry.coordinates.map(
            (pt: [number, number]) => [pt[1], pt[0]]
          );
          if (roadCoords.length > 0) {
            setActiveRoadPath(roadCoords);
          }
        }
      })
      .catch(() => {
        // Tetap gunakan polylineCoordinates jika OSRM tidak terjangkau
      });

    return () => {
      cancelled = true;
    };
  }, [selectedRoute]);

  // Inisialisasi peta Leaflet dan canvas utama
  useEffect(() => {
    if (!mapContainerRef.current || mapRef.current) return;

    // Menentukan titik tengah peta (koordinat Jakarta Pusat)
    const map = L.map(mapContainerRef.current, {
      center: DEFAULT_CENTER,
      zoom: DEFAULT_ZOOM,
      zoomControl: false,
    });

    initialViewRef.current = {
      center: L.latLng(DEFAULT_CENTER[0], DEFAULT_CENTER[1]),
      zoom: DEFAULT_ZOOM,
    };

    // Mengambil tile peta dasar dari OpenStreetMap
    const currentProvider = MAP_PROVIDERS.openStreetMap;
    L.tileLayer(currentProvider.url, {
      attribution: currentProvider.attribution,
      maxZoom: currentProvider.maxZoom,
    }).addTo(map);

    // Kontrol zoom peta di pojok kanan bawah
    L.control.zoom({ position: "bottomright" }).addTo(map);

    const layerGroup = L.layerGroup().addTo(map);
    markersRef.current = layerGroup;
    mapRef.current = map;

    // CRITICAL: invalidateSize ensures Leaflet recalculates container
    // dimensions after Next.js dynamic import finishes painting the DOM.
    // Without this, the map renders in a 0x0 container and tiles are blank.
    const rafId = requestAnimationFrame(() => {
      if (mapRef.current) {
        try {
          map.invalidateSize({ animate: false });
        } catch {
          // ignore if unmounted
        }
      }
    });

    // Also listen for container resize (flex layout changes)
    const resizeObserver = new ResizeObserver(() => {
      if (mapRef.current) {
        try {
          map.invalidateSize({ animate: false });
        } catch {
          // ignore if unmounted
        }
      }
    });
    if (mapContainerRef.current) {
      resizeObserver.observe(mapContainerRef.current);
    }

    // Pantau pergeseran/zoom peta untuk menandai apakah posisi berubah dari posisi awal
    const handleViewportChange = () => {
      if (!initialViewRef.current) return;
      const currentCenter = map.getCenter();
      const currentZoom = map.getZoom();
      const distance = currentCenter.distanceTo(initialViewRef.current.center);
      const zoomChanged = Math.abs(currentZoom - initialViewRef.current.zoom) > 0.01;
      setIsMapMoved(distance > 25 || zoomChanged);
    };

    const handleDragStart = () => {
      autoFollowRef.current = false;
    };

    map.on("moveend", handleViewportChange);
    map.on("zoomend", handleViewportChange);
    map.on("dragstart", handleDragStart);

    return () => {
      cancelAnimationFrame(rafId);
      resizeObserver.disconnect();
      map.off("moveend", handleViewportChange);
      map.off("zoomend", handleViewportChange);
      map.off("dragstart", handleDragStart);
      map.remove();
      mapRef.current = null;
    };
  }, []);

  // Update Markers & Polylines when selected route / locations change
  useEffect(() => {
    const map = mapRef.current;
    const layerGroup = markersRef.current;
    if (!map || !layerGroup) return;

    // Clear previous markers & polylines
    layerGroup.clearLayers();
    polylinesRef.current.forEach((pl) => pl.remove());
    polylinesRef.current = [];

    const bounds: [number, number][] = [];

    // Helper: SVG Custom Icon Creators
    const createCustomIcon = (html: string, className = "", iconSize: [number, number] = [36, 36]) => {
      return L.divIcon({
        html,
        className: `custom-leaflet-icon ${className}`,
        iconSize,
        iconAnchor: [iconSize[0] / 2, iconSize[1] / 2],
      });
    };

    // Gabungkan lokasi DB dengan origin/destination custom (misal hasil pencarian OSM) agar pin selalu tampil
    const displayLocations: LocationItem[] = [...locations];
    if (originLocation && !displayLocations.some((l) => l.id === originLocation.id)) {
      displayLocations.push(originLocation);
    }
    if (destinationLocation && !displayLocations.some((l) => l.id === destinationLocation.id)) {
      displayLocations.push(destinationLocation);
    }

    // Menampilkan semua stasiun/halte kota ke peta
    displayLocations.forEach((loc) => {
      bounds.push([loc.latitude, loc.longitude]);

      const isOrigin = originLocation?.id === loc.id;
      const isDest = destinationLocation?.id === loc.id;

      // Default station marker — inline styles only
      let iconHtml = `
        <div style="width:32px;height:32px;border-radius:50%;background:#fff;box-shadow:0 2px 8px rgba(0,0,0,0.18);border:2px solid #1f2937;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:transform 0.15s">
          <div style="width:10px;height:10px;border-radius:50%;background:#1f2937"></div>
        </div>
      `;

      if (isOrigin) {
        iconHtml = `
          <div style="position:relative;display:flex;align-items:center;justify-content:center">
            <div style="width:36px;height:36px;border-radius:50%;background:#10b981;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:11px;box-shadow:0 4px 12px rgba(16,185,129,0.45);border:2px solid #fff;animation:pulse-ring 2s infinite">
              <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
            </div>
          </div>
        `;
      } else if (isDest) {
        iconHtml = `
          <div style="width:40px;height:40px;border-radius:50%;background:#111;color:#fff;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 14px rgba(0,0,0,0.35);border:2px solid #fff">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"/><line x1="4" x2="4" y1="22" y2="15"/></svg>
          </div>
        `;
      }

      const icon = createCustomIcon(iconHtml, "", [40, 40]);
      const marker = L.marker([loc.latitude, loc.longitude], { icon });

      // Custom Popup — inline styles only (Leaflet renders outside React tree)
      const popupContent = `
        <div style="padding:12px;max-width:220px;font-family:Inter,sans-serif">
          <div style="font-size:10px;font-weight:700;color:#6b7280;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:4px">${loc.category}</div>
          <h4 style="font-weight:700;color:#111;font-size:13px;margin:0 0 3px">${loc.name}</h4>
          <p style="font-size:11px;color:#6b7280;margin:0 0 8px">${loc.address}</p>
          <button style="width:100%;padding:6px 12px;background:#111;color:#fff;font-size:11px;font-weight:600;border-radius:8px;border:none;cursor:pointer">
            Set Destination
          </button>
        </div>
      `;

      marker.bindPopup(popupContent, { maxWidth: 240 });
      marker.on("click", () => {
        if (onSelectStation) onSelectStation(loc);
      });
      layerGroup.addLayer(marker);
    });

    // Menggambar garis jalur rute perjalanan terpilih
    if (selectedRoute && selectedRoute.polylineCoordinates.length > 0) {
      const stops = selectedRoute.stops;

      // Fungsi menggambar garis latar dan garis utama rute
      const drawRouteLines = (coords: [number, number][]) => {
        // Clear previous polylines
        polylinesRef.current.forEach((pl) => pl.remove());
        polylinesRef.current = [];

        // Garis latar bayangan rute
        const bgLine = L.polyline(coords, {
          color: "#94a3b8",
          weight: 6,
          opacity: 0.5,
          lineCap: "round",
        });

        // Garis jalur utama rute
        const mainLine = L.polyline(coords, {
          color: "#111111",
          weight: 5,
          opacity: 0.9,
          dashArray: activeJourneyMode ? "10, 10" : undefined,
          className: activeJourneyMode ? "route-active-line" : "",
        });

        bgLine.addTo(map);
        mainLine.addTo(map);
        polylinesRef.current.push(bgLine, mainLine);
      };

      // Menggambar garis jalur rute dari activeRoadPath (tidak memicu ulang animasi Live Tracking)
      if (!activeJourneyMode) {
        drawRouteLines(activeRoadPath.length > 0 ? activeRoadPath : selectedRoute.polylineCoordinates);
      }

      // Menampilkan marker halte/stasiun di sepanjang rute
      selectedRoute.stops.forEach((stop, idx) => {
        const isPassed = activeJourneyMode && idx < activeStopIndex;
        const isCurrent = activeJourneyMode && idx === activeStopIndex;

        let bg = "#fff"; let border = "#111"; let color = "#111"; let scale = "";
        if (isPassed) { bg = "#10b981"; border = "#fff"; color = "#fff"; }
        if (isCurrent) { bg = "#111"; border = "#fff"; color = "#fff"; scale = "transform:scale(1.25);outline:3px solid rgba(52,211,153,0.4);outline-offset:2px;"; }

        const stopHtml = `
          <div style="width:24px;height:24px;border-radius:50%;background:${bg};border:2px solid ${border};color:${color};display:flex;align-items:center;justify-content:center;font-weight:700;font-size:10px;box-shadow:0 2px 6px rgba(0,0,0,0.18);${scale}font-family:Inter,sans-serif">
            ${idx + 1}
          </div>
        `;
        const stopIcon = createCustomIcon(stopHtml, "", [24, 24]);
        const stopMarker = L.marker([stop.latitude, stop.longitude], { icon: stopIcon });
        stopMarker.bindTooltip(`<b>${stop.name}</b><br/>ETA: ${stop.time}`, { direction: "top", offset: [0, -12] });
        layerGroup.addLayer(stopMarker);
      });
    }

    // Menampilkan marker posisi armada kendaraan secara realtime
    const veh = activeVehicle || selectedRoute?.vehicle;
    if (veh) {
      const statusBg = veh.status === "delayed" ? "#f59e0b" : "#10b981";

      const vehicleHtml = `
        <div style="display:inline-flex;align-items:center;cursor:pointer">
          <div style="padding:5px 12px;border-radius:9999px;background:#111;color:#fff;box-shadow:0 4px 16px rgba(0,0,0,0.35);border:2px solid #fff;display:flex;align-items:center;gap:6px;font-weight:700;font-size:11px;font-family:Inter,sans-serif;white-space:nowrap">
            <span style="width:8px;height:8px;border-radius:50%;background:${statusBg};display:inline-block;animation:ping 1s cubic-bezier(0,0,0.2,1) infinite"></span>
            <span>${veh.name}</span>
            <span style="font-size:10px;color:#9ca3af;font-weight:400">| ${veh.estimatedArrivalNextStop}</span>
          </div>
        </div>
      `;

      const vehicleIcon = createCustomIcon(vehicleHtml, "", [160, 36]);
      const vehMarker = L.marker([veh.latitude, veh.longitude], { icon: vehicleIcon, zIndexOffset: 1000 });

      const statusTextStyle = veh.status === "delayed"
        ? "color:#d97706"
        : "color:#059669";

      const vehPopup = `
        <div style="padding:12px;width:200px;font-family:Inter,sans-serif">
          <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:8px">
            <span style="font-size:11px;font-weight:700;${statusTextStyle}">${veh.statusText}</span>
            <span style="font-size:10px;font-weight:600;color:#9ca3af">${veh.plateNumber}</span>
          </div>
          <h4 style="font-weight:700;font-size:14px;color:#111;margin:0 0 2px">${veh.name}</h4>
          <p style="font-size:11px;color:#6b7280;margin:0">Driver: <b>${veh.driverName}</b></p>
          <div style="margin-top:8px;padding-top:8px;border-top:1px solid #e5e7eb;display:flex;align-items:center;justify-content:space-between;font-size:11px">
            <span style="color:#6b7280">Next stop:</span>
            <span style="font-weight:600;color:#111">${veh.nextStopName}</span>
          </div>
        </div>
      `;
      vehMarker.bindPopup(vehPopup, { maxWidth: 240 });
      layerGroup.addLayer(vehMarker);
    }

    // Mengatur sudut pandang kamera peta:
    // - Saat pertama kali dibuka, tampilkan seluruh titik kota dan simpan sebagai posisi awal (Recenter)
    // - Saat rute/asal/tujuan berubah, fokuskan kamera ke area rute & asal-tujuan terpilih
    if (!hasSavedInitialViewRef.current) {
      if (bounds.length > 0) {
        map.fitBounds(L.latLngBounds(bounds), { padding: [80, 80], maxZoom: 15 });
      }
      initialViewRef.current = {
        center: map.getCenter(),
        zoom: map.getZoom(),
      };
      hasSavedInitialViewRef.current = true;
      setIsMapMoved(false);
    } else if (!activeJourneyMode) {
      const focusBounds: [number, number][] = [];
      if (originLocation) {
        focusBounds.push([originLocation.latitude, originLocation.longitude]);
      }
      if (destinationLocation) {
        focusBounds.push([destinationLocation.latitude, destinationLocation.longitude]);
      }
      if (selectedRoute && selectedRoute.polylineCoordinates.length > 0) {
        selectedRoute.polylineCoordinates.forEach((pt) => focusBounds.push(pt));
      }

      if (focusBounds.length >= 2) {
        map.fitBounds(L.latLngBounds(focusBounds), { padding: [90, 90], maxZoom: 15, animate: true });
      } else if (destinationLocation) {
        map.flyTo([destinationLocation.latitude, destinationLocation.longitude], 14, { animate: true, duration: 0.6 });
      }
    }
  }, [selectedRoute, activeVehicle, locations, originLocation, destinationLocation, activeJourneyMode, activeStopIndex, activeRoadPath, onSelectStation]);

  // === LIVE TRACKING BERGAYA GOOGLE MAPS (PANAH NAVIGASI MENYUSURI JALUR OSRM) ===
  useEffect(() => {
    const map = mapRef.current;
    if (!map) return;

    const cleanupTrackingLayers = () => {
      if (navArrowMarkerRef.current) {
        navArrowMarkerRef.current.remove();
        navArrowMarkerRef.current = null;
      }
      if (traveledLineRef.current) {
        traveledLineRef.current.remove();
        traveledLineRef.current = null;
      }
      if (remainingLineRef.current) {
        remainingLineRef.current.remove();
        remainingLineRef.current = null;
      }
    };

    if (!activeJourneyMode || activeRoadPath.length < 2) {
      cleanupTrackingLayers();
      return;
    }

    // Aktifkan auto-follow kamera dan zoom nyaman untuk navigasi
    autoFollowRef.current = true;
    polylinesRef.current.forEach((pl) => pl.remove());
    polylinesRef.current = [];

    const createArrowIcon = (bearingDeg: number) =>
      L.divIcon({
        className: "custom-leaflet-icon",
        iconSize: [44, 44],
        iconAnchor: [22, 22],
        html: `
          <div style="position:relative;width:44px;height:44px;display:flex;align-items:center;justify-content:center">
            <span style="position:absolute;inset:0;border-radius:50%;background:rgba(16,185,129,0.28);animation:ping 1.5s cubic-bezier(0,0,0.2,1) infinite"></span>
            <div style="width:36px;height:36px;border-radius:50%;background:#ffffff;box-shadow:0 4px 14px rgba(0,0,0,0.35);border:2.5px solid #10b981;display:flex;align-items:center;justify-content:center;transform:rotate(${bearingDeg}deg);transition:transform 0.12s linear">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="#10b981" stroke="#064e3b" stroke-width="1.5" stroke-linejoin="round">
                <polygon points="12 2 19 21 12 17 5 21 12 2" />
              </svg>
            </div>
          </div>
        `,
      });

    const traveledLine = L.polyline([], {
      color: "#94a3b8",
      weight: 6,
      opacity: 0.6,
      lineCap: "round",
    }).addTo(map);

    const remainingLine = L.polyline(activeRoadPath, {
      color: "#10b981",
      weight: 6,
      opacity: 0.95,
      lineCap: "round",
    }).addTo(map);

    const initialBearing = calculateBearing(activeRoadPath[0], activeRoadPath[1]);
    const arrowMarker = L.marker(activeRoadPath[0], {
      icon: createArrowIcon(initialBearing),
      zIndexOffset: 1500,
    }).addTo(map);

    traveledLineRef.current = traveledLine;
    remainingLineRef.current = remainingLine;
    navArrowMarkerRef.current = arrowMarker;

    map.setView(activeRoadPath[0], Math.max(map.getZoom(), 15), { animate: true });

    // Hitung total panjang jalur agar kecepatan panah konsisten (sekitar 22 detik sampai tujuan)
    const segLengths: number[] = [];
    let totalDist = 0;
    for (let i = 0; i < activeRoadPath.length - 1; i++) {
      const d = L.latLng(activeRoadPath[i]).distanceTo(L.latLng(activeRoadPath[i + 1]));
      segLengths.push(d);
      totalDist += d;
    }

    const totalDurationMs = Math.max(14000, Math.min(28000, (totalDist / 1000) * 5500));
    const startTime = performance.now();
    let lastPanTime = 0;
    let lastStopNotified = 0;
    let rafId = 0;

    const step = (now: number) => {
      const progress = Math.min(1, (now - startTime) / totalDurationMs);
      const targetDist = progress * totalDist;

      let accum = 0;
      let segIdx = 0;
      while (segIdx < segLengths.length - 1 && accum + segLengths[segIdx] < targetDist) {
        accum += segLengths[segIdx];
        segIdx++;
      }

      const segLen = segLengths[segIdx] || 1;
      const localT = Math.min(1, Math.max(0, (targetDist - accum) / segLen));
      const p1 = activeRoadPath[segIdx];
      const p2 = activeRoadPath[segIdx + 1] || p1;

      const curPos: [number, number] = progress >= 1
        ? activeRoadPath[activeRoadPath.length - 1]
        : [
            p1[0] + (p2[0] - p1[0]) * localT,
            p1[1] + (p2[1] - p1[1]) * localT,
          ];
      const bearing = p1[0] === p2[0] && p1[1] === p2[1]
        ? initialBearing
        : calculateBearing(p1, p2);

      arrowMarker.setLatLng(curPos);
      arrowMarker.setIcon(createArrowIcon(bearing));

      traveledLine.setLatLngs([...activeRoadPath.slice(0, segIdx + 1), curPos]);
      remainingLine.setLatLngs(progress >= 1 ? [] : [curPos, ...activeRoadPath.slice(segIdx + 1)]);

      // Kamera mengikuti panah dengan interval lembut agar tetap responsif
      if (autoFollowRef.current && now - lastPanTime > 450) {
        map.panTo(curPos, { animate: true, duration: 0.4 });
        lastPanTime = now;
      }

      // Sinkronisasi indeks halte pada LiveNavigationPanel sesuai progres jalur
      const stops = selectedRoute?.stops;
      if (stops && stops.length > 1 && onStopIndexChangeRef.current) {
        const stopCount = stops.length;
        const computedStop = progress >= 1
          ? stopCount - 1
          : Math.min(stopCount - 1, Math.floor(progress * (stopCount - 1)));
        if (computedStop > lastStopNotified) {
          lastStopNotified = computedStop;
          onStopIndexChangeRef.current(computedStop);
        }
      }

      if (progress < 1) {
        rafId = requestAnimationFrame(step);
      }
    };

    rafId = requestAnimationFrame(step);

    return () => {
      cancelAnimationFrame(rafId);
      cleanupTrackingLayers();
    };
  }, [activeJourneyMode, activeRoadPath]);

  // Mengembalikan peta ke posisi awal (atau kembali mengikuti panah saat Live Tracking)
  const handleRecenter = () => {
    const map = mapRef.current;
    if (!map) return;

    if (activeJourneyMode && navArrowMarkerRef.current) {
      autoFollowRef.current = true;
      map.flyTo(navArrowMarkerRef.current.getLatLng(), Math.max(map.getZoom(), 15), {
        animate: true,
        duration: 0.5,
      });
      setIsMapMoved(false);
      return;
    }

    const target = initialViewRef.current ?? {
      center: L.latLng(DEFAULT_CENTER[0], DEFAULT_CENTER[1]),
      zoom: DEFAULT_ZOOM,
    };

    map.flyTo(target.center, target.zoom, {
      animate: true,
      duration: 0.6,
    });
    setIsMapMoved(false);
  };

  return (
    <div className="relative w-full h-full min-h-[500px]">
      {/* Tombol Kembali ke Lokasi Awal (Recenter Map) di atas kontrol zoom */}
      <button
        type="button"
        onClick={handleRecenter}
        aria-label="Kembali ke lokasi awal"
        title="Kembali ke lokasi awal"
        className={`absolute bottom-[88px] right-2.5 z-10 w-10 h-10 rounded-xl backdrop-blur-md border shadow-lg flex items-center justify-center transition-all cursor-pointer hover:scale-105 active:scale-95 ${
          isMapMoved ? "ring-2 ring-emerald-500/40" : ""
        }`}
        style={{
          background: "var(--panel-bg)",
          borderColor: isMapMoved ? "var(--accent-cyber-lime)" : "var(--border)",
          color: isMapMoved ? "var(--accent-cyber-lime)" : "var(--foreground)",
        }}
      >
        <LocateFixed className="w-5 h-5" />
      </button>

      <div ref={mapContainerRef} className="w-full h-full rounded-2xl overflow-hidden z-0" />
    </div>
  );
}
