/**
 * AL-TAQWA INSTITUTE — PRAYER TIMING ENGINE
 * Primary: Auto-detected visitor location (GeoJS IP + optional GPS) & AlAdhan REST API.
 * Fallback: Offline astronomical calculations when network is unavailable.
 */

(function (global) {
  "use strict";

  const ALADHAN_BASE = "https://api.aladhan.com/v1";
  const CACHE_PREFIX = "altaqwa_aladhan_";
  const AUTO_CACHE_KEY = "altaqwa_auto_loc";
  const AUTO_CACHE_TTL_MS = 6 * 60 * 60 * 1000; // 6 hours

  // Pre-configured Global Hubs (AlAdhan method IDs: 1=Karachi, 2=ISNA, 3=MWL, 4=UmmAlQura, 8=Gulf)
  const CITIES = {
    auto: { name: "Detecting location...", lat: 19.2608, lng: 76.7744, tz: 5.5, method: 1, resolved: false },
    parbhani: { name: "Parbhani, IN", city: "Parbhani", country: "IN", lat: 19.2608, lng: 76.7744, tz: 5.5, method: 1 },
    mumbai: { name: "Mumbai, IN", city: "Mumbai", country: "IN", lat: 19.0760, lng: 72.8777, tz: 5.5, method: 1 },
    pune: { name: "Pune, IN", city: "Pune", country: "IN", lat: 18.5204, lng: 73.8567, tz: 5.5, method: 1 },
    hyderabad: { name: "Hyderabad, IN", city: "Hyderabad", country: "IN", lat: 17.3850, lng: 78.4867, tz: 5.5, method: 1 },
    delhi: { name: "Delhi, IN", city: "Delhi", country: "IN", lat: 28.7041, lng: 77.1025, tz: 5.5, method: 1 },
    london: { name: "London, UK", city: "London", country: "GB", lat: 51.5074, lng: -0.1278, tz: 0.0, method: 3 },
    dubai: { name: "Dubai, UAE", city: "Dubai", country: "AE", lat: 25.2048, lng: 55.2708, tz: 4.0, method: 8 },
    riyadh: { name: "Riyadh, KSA", city: "Riyadh", country: "SA", lat: 24.7136, lng: 46.6753, tz: 3.0, method: 4 },
    toronto: { name: "Toronto, CA", city: "Toronto", country: "CA", lat: 43.6532, lng: -79.3832, tz: -5.0, method: 2 },
    newyork: { name: "New York, USA", city: "New York", country: "US", lat: 40.7128, lng: -74.0060, tz: -5.0, method: 2 }
  };

  // Offline method fallback angles
  const METHOD_ANGLES = {
    1: { fajr: 18.0, isha: 18.0 },
    2: { fajr: 15.0, isha: 15.0 },
    3: { fajr: 18.0, isha: 17.0 },
    4: { fajr: 18.5, isha: 18.5 },
    8: { fajr: 19.5, isha: 19.5 }
  };

  const COUNTRY_METHOD_MAP = {
    IN: 1, PK: 1, BD: 1, AF: 1,
    US: 2, CA: 2,
    SA: 4,
    AE: 8, KW: 9, QA: 10, BH: 8, OM: 8,
    TR: 13,
    GB: 3, FR: 12, DE: 3, AU: 3
  };

  // Astronomical helpers (offline fallback)
  function dtr(d) { return (d * Math.PI) / 180.0; }
  function rtd(r) { return (r * 180.0) / Math.PI; }
  function fixHour(a) { a = a - 24.0 * Math.floor(a / 24.0); return a < 0 ? a + 24.0 : a; }
  function fixAngle(a) { a = a - 360.0 * Math.floor(a / 360.0); return a < 0 ? a + 360.0 : a; }

  function getSunPosition(julianDate) {
    const D = julianDate - 2451545.0;
    const g = fixAngle(357.529 + 0.98560028 * D);
    const q = fixAngle(280.459 + 0.98564736 * D);
    const L = fixAngle(q + 1.915 * Math.sin(dtr(g)) + 0.020 * Math.sin(dtr(2 * g)));
    const e = 23.439 - 0.00000036 * D;
    const d = rtd(Math.asin(Math.sin(dtr(e)) * Math.sin(dtr(L))));
    let RA = rtd(Math.atan2(Math.cos(dtr(e)) * Math.sin(dtr(L)), Math.cos(dtr(L)))) / 15.0;
    RA = fixHour(RA);
    const EqT = q / 15.0 - RA;
    return { declination: d, equationOfTime: EqT };
  }

  function julian(date) {
    let year = date.getFullYear();
    let month = date.getMonth() + 1;
    const day = date.getDate();
    if (month <= 2) {
      year -= 1;
      month += 12;
    }
    const A = Math.floor(year / 100);
    const B = 2 - A + Math.floor(A / 4);
    return Math.floor(365.25 * (year + 4716)) + Math.floor(30.6001 * (month + 1)) + day + B - 1524.5;
  }

  function computePrayerTimes(lat, lng, tz, date, school, methodId) {
    const JD = julian(date);
    const sun = getSunPosition(JD);
    const angles = METHOD_ANGLES[methodId] || METHOD_ANGLES[1];
    const asrFactor = school === 0 ? 1 : 2; // 0 = Shafi/Standard (1x), 1 = Hanafi (2x)

    const Dhuhr = fixHour(12 + tz - lng / 15.0 - sun.equationOfTime);

    function hourAngle(angle, isAfternoon) {
      const cosH = (Math.sin(dtr(angle)) - Math.sin(dtr(lat)) * Math.sin(dtr(sun.declination))) /
        (Math.cos(dtr(lat)) * Math.cos(dtr(sun.declination)));
      if (cosH > 1 || cosH < -1) return 0;
      const H = rtd(Math.acos(cosH)) / 15.0;
      return isAfternoon ? H : -H;
    }

    const sunriseH = hourAngle(-0.833, false);
    const sunsetH = hourAngle(-0.833, true);
    const fajrH = hourAngle(-angles.fajr, false);
    const ishaH = hourAngle(-angles.isha, true);

    // Sun altitude angle for Asr is positive (above the horizon)
    const asrAngleVal = rtd(Math.atan(1.0 / (asrFactor + Math.tan(dtr(Math.abs(lat - sun.declination))))));
    const asrH = hourAngle(asrAngleVal, true);

    return {
      Fajr: fixHour(Dhuhr + fajrH),
      Sunrise: fixHour(Dhuhr + sunriseH),
      Dhuhr: Dhuhr,
      Asr: fixHour(Dhuhr + asrH),
      Maghrib: fixHour(Dhuhr + sunsetH),
      Isha: fixHour(Dhuhr + ishaH)
    };
  }

  function formatDateDDMMYYYY(date) {
    const dd = String(date.getDate()).padStart(2, "0");
    const mm = String(date.getMonth() + 1).padStart(2, "0");
    const yyyy = date.getFullYear();
    return `${dd}-${mm}-${yyyy}`;
  }

  function parseTimeStringToHours(timeStr) {
    if (!timeStr || typeof timeStr !== "string") return NaN;
    const clean = timeStr.replace(/\s*\([^)]*\)/g, "").trim();
    const parts = clean.split(":");
    if (parts.length < 2) return NaN;
    const h = parseInt(parts[0], 10);
    const m = parseInt(parts[1], 10);
    if (isNaN(h) || isNaN(m)) return NaN;
    return h + m / 60.0;
  }

  function formatTime(hoursFloat, use24 = false) {
    if (isNaN(hoursFloat)) return "--:--";
    const totalMinutes = Math.round(hoursFloat * 60);
    let h = Math.floor(totalMinutes / 60) % 24;
    const m = totalMinutes % 60;
    if (use24) {
      return `${String(h).padStart(2, "0")}:${String(m).padStart(2, "0")}`;
    }
    const ampm = h >= 12 ? "PM" : "AM";
    h = h % 12;
    h = h ? h : 12;
    return `${h}:${String(m).padStart(2, "0")} ${ampm}`;
  }

  function getCityCurrentHours(timeZone, fallbackDate) {
    const now = fallbackDate || new Date();
    if (timeZone) {
      try {
        const parts = new Intl.DateTimeFormat("en-GB", {
          timeZone: timeZone,
          hour: "2-digit",
          minute: "2-digit",
          second: "2-digit",
          hour12: false
        }).formatToParts(now);
        const map = {};
        parts.forEach((p) => { map[p.type] = p.value; });
        const h = parseInt(map.hour, 10) % 24;
        const m = parseInt(map.minute, 10);
        const s = parseInt(map.second, 10);
        if (!isNaN(h) && !isNaN(m) && !isNaN(s)) {
          return h + m / 60.0 + s / 3600.0;
        }
      } catch (e) {
        // Fallback to browser local clock if timeZone string is unsupported
      }
    }
    return now.getHours() + now.getMinutes() / 60.0 + now.getSeconds() / 3600.0;
  }

  function pruneOldCache(todayStr) {
    try {
      const todayPrefix = `${CACHE_PREFIX}${todayStr}_`;
      for (let i = localStorage.length - 1; i >= 0; i--) {
        const k = localStorage.key(i);
        if (k && k.startsWith(CACHE_PREFIX) && !k.startsWith(todayPrefix)) {
          localStorage.removeItem(k);
        }
      }
    } catch (e) {
      // Ignore storage quota / privacy mode errors
    }
  }

  function restoreSavedCoords(storageKey, targetCityKey, fallbackLabel) {
    try {
      const raw = localStorage.getItem(storageKey);
      if (!raw) return false;
      const data = JSON.parse(raw);
      if (data.savedAt && (Date.now() - data.savedAt) > AUTO_CACHE_TTL_MS && targetCityKey === "auto") {
        return false;
      }
      if (typeof data.lat === "number" && typeof data.lng === "number") {
        CITIES[targetCityKey] = {
          name: data.name || fallbackLabel,
          lat: data.lat,
          lng: data.lng,
          tz: -(new Date().getTimezoneOffset() / 60),
          method: data.method || null,
          timezone: data.timezone || null,
          resolved: true
        };
        return true;
      }
    } catch (e) {
      // Ignore invalid JSON
    }
    return false;
  }

  function buildAutoLocationEntry(city, countryCode, lat, lng, timezone) {
    const code = countryCode ? countryCode.toUpperCase() : "";
    const label = city && code ? `${city}, ${code}` : (city || code || "Current Location");
    return {
      name: label,
      lat: lat,
      lng: lng,
      tz: -(new Date().getTimezoneOffset() / 60),
      method: COUNTRY_METHOD_MAP[code] || null,
      timezone: timezone || null,
      resolved: true,
      savedAt: Date.now()
    };
  }

  async function reverseGeocodeCity(lat, lng) {
    try {
      const url = `https://api.bigdatacloud.net/data/reverse-geocode-client?latitude=${encodeURIComponent(lat)}&longitude=${encodeURIComponent(lng)}&localityLanguage=en`;
      const resp = await fetch(url, { headers: { Accept: "application/json" } });
      if (resp.ok) {
        const d = await resp.json();
        const city = d.city || d.locality || "";
        return buildAutoLocationEntry(city, d.countryCode || "", lat, lng, null);
      }
    } catch (e) {
      // Fallback to coordinate-only label
    }
    return null;
  }

  async function detectIpLocation() {
    // Primary: GeoJS (HTTPS, CORS, no API key)
    try {
      const resp = await fetch("https://get.geojs.io/v1/ip/geo.json", { headers: { Accept: "application/json" } });
      if (resp.ok) {
        const d = await resp.json();
        const lat = parseFloat(d.latitude);
        const lng = parseFloat(d.longitude);
        if (!isNaN(lat) && !isNaN(lng)) {
          return buildAutoLocationEntry(d.city, d.country_code, lat, lng, d.timezone);
        }
      }
    } catch (e) {
      // Try secondary IP geolocation provider
    }

    // Secondary: IPWhois (HTTPS, CORS, no API key)
    try {
      const resp = await fetch("https://ipwho.is/", { headers: { Accept: "application/json" } });
      if (resp.ok) {
        const d = await resp.json();
        if (d.success !== false && typeof d.latitude === "number" && typeof d.longitude === "number") {
          const tzId = d.timezone && d.timezone.id ? d.timezone.id : null;
          return buildAutoLocationEntry(d.city, d.country_code, d.latitude, d.longitude, tzId);
        }
      }
    } catch (e) {
      // Fallback below
    }

    return null;
  }

  restoreSavedCoords(AUTO_CACHE_KEY, "auto", "Auto Location");
  restoreSavedCoords("altaqwa_gps", "gps", "Current GPS Location");

  const savedCity = localStorage.getItem("altaqwa_city");
  const savedSchool = parseInt(localStorage.getItem("altaqwa_school") || "1", 10);

  const AltaqwaPrayer = {
    currentCityKey: savedCity && CITIES[savedCity] ? savedCity : "auto",
    school: savedSchool === 0 ? 0 : 1, // 1 = Hanafi (default), 0 = Shafi/Standard
    offsets: JSON.parse(localStorage.getItem("altaqwa_offsets") || '{"Fajr":0,"Dhuhr":0,"Asr":0,"Maghrib":0,"Isha":0}'),
    apiDataByKey: {},
    inFlightKeys: {},

    getCities: function () { return CITIES; },

    getCacheKey: function (cityKey, dateStr) {
      const city = CITIES[cityKey] || CITIES.parbhani;
      const locPart = (cityKey === "gps" || cityKey === "auto")
        ? `${cityKey}_${city.lat.toFixed(2)}_${city.lng.toFixed(2)}`
        : cityKey;
      return `${CACHE_PREFIX}${dateStr}_${locPart}_s${this.school}`;
    },

    getCachedApiEntry: function (cityKey, dateStr) {
      if (cityKey === "auto" && !CITIES.auto.resolved) {
        return null;
      }
      const cacheKey = this.getCacheKey(cityKey, dateStr);
      if (this.apiDataByKey[cacheKey]) {
        return this.apiDataByKey[cacheKey];
      }
      try {
        const raw = localStorage.getItem(cacheKey);
        if (!raw) return null;
        const parsed = JSON.parse(raw);
        if (parsed && parsed.timings) {
          this.apiDataByKey[cacheKey] = parsed;
          return parsed;
        }
      } catch (e) {
        return null;
      }
      return null;
    },

    fetchAlAdhanTimes: async function (cityKey) {
      if (cityKey === "auto" && !CITIES.auto.resolved) {
        return;
      }

      const dateStr = formatDateDDMMYYYY(new Date());
      const cacheKey = this.getCacheKey(cityKey, dateStr);

      if (this.getCachedApiEntry(cityKey, dateStr) || this.inFlightKeys[cacheKey]) {
        return;
      }

      const city = CITIES[cityKey] || CITIES.parbhani;
      let url;
      if (cityKey === "gps" || cityKey === "auto") {
        const methodParam = city.method ? `&method=${city.method}` : "";
        url = `${ALADHAN_BASE}/timings/${dateStr}?latitude=${encodeURIComponent(city.lat)}&longitude=${encodeURIComponent(city.lng)}&school=${this.school}${methodParam}`;
      } else {
        url = `${ALADHAN_BASE}/timingsByCity/${dateStr}?city=${encodeURIComponent(city.city)}&country=${encodeURIComponent(city.country)}&method=${city.method}&school=${this.school}`;
      }

      this.inFlightKeys[cacheKey] = true;
      try {
        const resp = await fetch(url, { headers: { Accept: "application/json" } });
        if (!resp.ok) throw new Error(`HTTP ${resp.status}`);
        const json = await resp.json();
        if (json.code !== 200 || !json.data || !json.data.timings) {
          throw new Error("Invalid AlAdhan response");
        }

        const t = json.data.timings;
        const entry = {
          timings: {
            Fajr: parseTimeStringToHours(t.Fajr),
            Sunrise: parseTimeStringToHours(t.Sunrise),
            Dhuhr: parseTimeStringToHours(t.Dhuhr),
            Asr: parseTimeStringToHours(t.Asr),
            Maghrib: parseTimeStringToHours(t.Maghrib),
            Isha: parseTimeStringToHours(t.Isha)
          },
          timezone: json.data.meta && json.data.meta.timezone ? json.data.meta.timezone : (city.timezone || null),
          methodName: json.data.meta && json.data.meta.method ? json.data.meta.method.name : null
        };

        if (Object.values(entry.timings).some(isNaN)) {
          throw new Error("Incomplete timings in AlAdhan response");
        }

        this.apiDataByKey[cacheKey] = entry;
        pruneOldCache(dateStr);
        try {
          localStorage.setItem(cacheKey, JSON.stringify(entry));
        } catch (e) {
          // Ignore storage errors
        }

        if (this.currentCityKey === cityKey) {
          this.render();
        }
      } catch (err) {
        // Offline astronomical fallback remains active on API failure
      } finally {
        delete this.inFlightKeys[cacheKey];
      }
    },

    applyGpsCoords: async function (cityKey, lat, lng, storageKey) {
      const fallbackName = CITIES[cityKey] && CITIES[cityKey].resolved && CITIES[cityKey].name !== "Detecting location..."
        ? CITIES[cityKey].name
        : "Current GPS Location";
      CITIES[cityKey] = {
        name: fallbackName,
        lat: lat,
        lng: lng,
        tz: -(new Date().getTimezoneOffset() / 60),
        method: (CITIES[cityKey] && CITIES[cityKey].method) || null,
        resolved: true,
        gpsLocked: true,
        savedAt: Date.now()
      };
      if (this.currentCityKey === cityKey) {
        this.render();
        this.fetchAlAdhanTimes(cityKey);
      }

      const geoEntry = await reverseGeocodeCity(lat, lng);
      if (geoEntry) {
        CITIES[cityKey] = { ...geoEntry, gpsLocked: true };
        try {
          localStorage.setItem(storageKey, JSON.stringify(CITIES[cityKey]));
        } catch (e) {
          // Ignore storage errors
        }
        if (this.currentCityKey === cityKey) {
          this.render();
          this.fetchAlAdhanTimes(cityKey);
        }
      }
    },

    resolveAutoLocation: async function (forceRefresh = false) {
      if (!forceRefresh && CITIES.auto.resolved) {
        this.fetchAlAdhanTimes("auto");
        return;
      }

      // Silently refine with browser GPS only if permission was already granted
      if (navigator.permissions && navigator.geolocation) {
        try {
          const status = await navigator.permissions.query({ name: "geolocation" });
          if (status.state === "granted") {
            navigator.geolocation.getCurrentPosition((pos) => {
              if (this.currentCityKey === "auto") {
                this.applyGpsCoords("auto", pos.coords.latitude, pos.coords.longitude, AUTO_CACHE_KEY);
              }
            });
          }
        } catch (e) {
          // Permissions API unsupported; continue with IP detection
        }
      }

      const detected = await detectIpLocation();
      if (detected && !CITIES.auto.gpsLocked) {
        CITIES.auto = detected;
        try {
          localStorage.setItem(AUTO_CACHE_KEY, JSON.stringify(CITIES.auto));
        } catch (e) {
          // Ignore storage errors
        }
        if (this.currentCityKey === "auto") {
          this.render();
          this.fetchAlAdhanTimes("auto");
        }
      } else if (!detected && !CITIES.auto.resolved) {
        // Fallback cleanly to Parbhani, IN if both IP services fail
        CITIES.auto = { ...CITIES.parbhani, resolved: true };
        if (this.currentCityKey === "auto") {
          this.render();
          this.fetchAlAdhanTimes("auto");
        }
      }
    },

    setCity: function (key) {
      if (CITIES[key]) {
        this.currentCityKey = key;
        localStorage.setItem("altaqwa_city", key);
        this.render();
        if (key === "auto") {
          this.resolveAutoLocation();
        } else {
          this.fetchAlAdhanTimes(key);
        }
      }
    },

    setSchool: function (schoolVal) {
      this.school = parseInt(schoolVal, 10) === 0 ? 0 : 1;
      localStorage.setItem("altaqwa_school", String(this.school));
      this.render();
      this.fetchAlAdhanTimes(this.currentCityKey);
    },

    setGpsLocation: function (lat, lng) {
      this.currentCityKey = "gps";
      localStorage.setItem("altaqwa_city", "gps");
      this.applyGpsCoords("gps", lat, lng, "altaqwa_gps");
    },

    getTimes: function (date = new Date()) {
      const city = CITIES[this.currentCityKey] || CITIES.parbhani;
      const dateStr = formatDateDDMMYYYY(date);
      const cachedApi = this.getCachedApiEntry(this.currentCityKey, dateStr);

      const raw = cachedApi
        ? cachedApi.timings
        : computePrayerTimes(city.lat, city.lng, city.tz, date, this.school, city.method || 1);

      const applied = {};
      for (const [p, h] of Object.entries(raw)) {
        const offsetMins = (this.offsets[p] || 0) / 60.0;
        applied[p] = h + offsetMins;
      }

      return {
        Fajr: { start: applied.Fajr, end: applied.Sunrise, label: "Fajr" },
        Sunrise: { start: applied.Sunrise, end: applied.Sunrise, label: "Sunrise" },
        Dhuhr: { start: applied.Dhuhr, end: applied.Asr, label: "Dhuhr" },
        Asr: { start: applied.Asr, end: applied.Maghrib, label: "Asr" },
        Maghrib: { start: applied.Maghrib, end: applied.Isha, label: "Maghrib" },
        Isha: { start: applied.Isha, end: applied.Fajr + 24, label: "Isha" },
        cityName: city.name,
        timezone: cachedApi ? cachedApi.timezone : (city.timezone || null),
        source: cachedApi ? "AlAdhan" : "Calculated"
      };
    },

    getNextPrayer: function () {
      const now = new Date();
      const times = this.getTimes(now);
      const nowHours = getCityCurrentHours(times.timezone, now);

      const sequence = ["Fajr", "Sunrise", "Dhuhr", "Asr", "Maghrib", "Isha"];
      for (const p of sequence) {
        if (nowHours < times[p].start) {
          const diffSeconds = Math.round((times[p].start - nowHours) * 3600);
          return { name: p, diffSeconds, startTime: times[p].start };
        }
      }

      const nextFajr = times.Fajr.start + 24;
      const diffSeconds = Math.round((nextFajr - nowHours) * 3600);
      return { name: "Fajr (Tomorrow)", diffSeconds, startTime: times.Fajr.start };
    },

    syncSelectControls: function () {
      const citySelect = document.getElementById("prayerCitySelect");
      if (citySelect) {
        const autoOpt = citySelect.querySelector('option[value="auto"]');
        if (autoOpt) {
          autoOpt.textContent = CITIES.auto.resolved
            ? `📍Auto (${CITIES.auto.name})`
            : "📍Auto Location";
        }
        if (this.currentCityKey === "gps") {
          let gpsOpt = citySelect.querySelector('option[value="gps"]');
          if (!gpsOpt) {
            gpsOpt = document.createElement("option");
            gpsOpt.value = "gps";
            citySelect.appendChild(gpsOpt);
          }
          gpsOpt.textContent = `📍GPS (${CITIES.gps.name})`;
        }
        citySelect.value = this.currentCityKey;
      }

      const schoolSelect = document.getElementById("prayerSchoolSelect");
      if (schoolSelect) {
        schoolSelect.value = String(this.school);
      }
    },

    render: function () {
      const container = document.getElementById("altaqwaPrayerWidget");
      if (!container) return;

      const times = this.getTimes();
      const next = this.getNextPrayer();

      this.syncSelectControls();

      const cityNameEl = document.getElementById("prayerCityLabel");
      if (cityNameEl) cityNameEl.textContent = times.cityName;

      const prayers = [
        { id: "fajr", key: "Fajr" },
        { id: "dhuhr", key: "Dhuhr" },
        { id: "asr", key: "Asr" },
        { id: "maghrib", key: "Maghrib" },
        { id: "isha", key: "Isha" }
      ];

      prayers.forEach((p) => {
        const startEl = document.getElementById(`prayer-${p.id}-start`);
        const endEl = document.getElementById(`prayer-${p.id}-end`);
        const cardEl = document.getElementById(`prayer-card-${p.id}`);

        if (startEl) startEl.textContent = formatTime(times[p.key].start);
        if (endEl) endEl.textContent = "Ends: " + formatTime(times[p.key].end);
        if (cardEl) {
          const isNext = next.name.toLowerCase().startsWith(p.id);
          cardEl.classList.toggle("active-prayer", isNext);
        }
      });

      const sunriseEl = document.getElementById("prayer-sunrise-time");
      if (sunriseEl) sunriseEl.textContent = formatTime(times.Sunrise.start);

      this.updateCountdown(next);
    },

    updateCountdown: function (next) {
      const el = document.getElementById("prayerCountdown");
      if (!el) return;

      const s = Math.max(0, next.diffSeconds);
      const hrs = Math.floor(s / 3600);
      const mins = Math.floor((s % 3600) / 60);
      const secs = s % 60;

      el.innerHTML = `<strong>${next.name}</strong> in <span class="countdown-badge">${String(hrs).padStart(2, "0")}:${String(mins).padStart(2, "0")}:${String(secs).padStart(2, "0")}</span>`;
    },

    init: function () {
      this.render();
      if (this.currentCityKey === "auto") {
        this.resolveAutoLocation();
      } else {
        this.fetchAlAdhanTimes(this.currentCityKey);
      }

      setInterval(() => {
        const next = this.getNextPrayer();
        this.updateCountdown(next);
      }, 1000);

      const select = document.getElementById("prayerCitySelect");
      if (select) {
        select.addEventListener("change", (e) => {
          this.setCity(e.target.value);
        });
      }

      const schoolSelect = document.getElementById("prayerSchoolSelect");
      if (schoolSelect) {
        schoolSelect.addEventListener("change", (e) => {
          this.setSchool(e.target.value);
        });
      }

      const gpsBtn = document.getElementById("prayerGpsBtn");
      if (gpsBtn && navigator.geolocation) {
        const gpsBtnLabel = gpsBtn.querySelector(".prayer-gps-label");
        if (this.currentCityKey === "gps") {
          gpsBtnLabel.textContent = "GPS Location Active";
        }
        gpsBtn.addEventListener("click", () => {
          gpsBtnLabel.textContent = "Detecting GPS...";
          navigator.geolocation.getCurrentPosition(
            (pos) => {
              this.setGpsLocation(pos.coords.latitude, pos.coords.longitude);
              gpsBtnLabel.textContent = "GPS Location Active";
            },
            () => {
              alert("Location access denied or unavailable.");
              gpsBtnLabel.textContent = "Use My GPS Location";
            }
          );
        });
      }
    }
  };

  global.AltaqwaPrayer = AltaqwaPrayer;

  document.addEventListener("DOMContentLoaded", function () {
    AltaqwaPrayer.init();
  });
})(window);
