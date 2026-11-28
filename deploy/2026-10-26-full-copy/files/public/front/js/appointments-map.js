(function () {
    'use strict';

    function debounce(fn, wait) {
        var timer;
        return function () {
            var ctx = this, args = arguments;
            clearTimeout(timer);
            timer = setTimeout(function () { fn.apply(ctx, args); }, wait);
        };
    }

    var NOMINATIM = 'https://nominatim.openstreetmap.org';
    var LEAFLET_JS = [
        'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js',
        'https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js',
        'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.js'
    ];
    var LEAFLET_CSS = [
        'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css',
        'https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css'
    ];

    window.appointmentMap = function (config) {
        config = config || {};

        var labels = Object.assign({
            searchPlaceholder: 'Search address, street, city...',
            search: 'Search',
            myLocation: 'My location',
            fitAll: 'Fit all',
            loading: 'Loading map...',
            searching: 'Searching...',
            notFound: 'No results found. Try a different search.',
            geolocating: 'Locating your position...',
            geoDenied: 'Location permission denied or unavailable.',
            libraryError: 'Could not load the map. Please check your connection.',
            selected: 'Selected location',
            loadingAddress: 'Loading address...',
            type: 'Type',
            customer: 'Customer',
            technician: 'Technician',
            status: 'Status',
            date: 'Date',
            unassigned: 'Unassigned',
            noCustomer: '-'
        }, config.labels || {});

        return {
            map: null,
            markerGroup: null,
            selectedMarker: null,
            appointmentMarkers: [],
            loading: true,
            statusMessage: '',
            searchQuery: '',
            statePrefix: 'data.',
            _pushing: false,
            _tileFallback: false,
            _resizeObserver: null,

            appointments: config.appointments || [],
            typeColors: config.typeColors || {},
            typeLabels: config.typeLabels || {},
            statusColors: config.statusColors || {},
            statusLabels: config.statusLabels || {},
            labels: labels,
            initialLocation: config.initialLocation || '',
            initialLat: config.initialLat || null,
            initialLng: config.initialLng || null,
            mapId: config.mapId || 'appointments-map-container',

            get legendItems() {
                var self = this, out = [];
                Object.keys(this.typeLabels).forEach(function (key) {
                    out.push({
                        key: key,
                        label: self.typeLabels[key],
                        color: self.typeColors[key] || '#3b82f6'
                    });
                });
                return out;
            },

            init() {
                var self = this;
                var resolved = this.resolveStatePaths();
                this.statePrefix = resolved.prefix;
                if (resolved.input) {
                    var onType = debounce(function () {
                        self.onLocationFieldChange(resolved.input.value);
                    }, 700);
                    resolved.input.addEventListener('input', onType);
                    resolved.input.addEventListener('change', onType);
                }
                this.ensureLeaflet(function () {
                    self.$nextTick(function () { self.loadMap(); });
                });
            },

            /* ------------------------------------------------------------------ *
             * Filament state binding (works for page forms AND action modals)
             * ------------------------------------------------------------------ */
            resolveStatePaths() {
                var scope = this.$el && this.$el.closest ? this.$el.closest('[wire\\:id]') : null;
                if (!scope) { scope = document; }
                var nodes = scope.querySelectorAll('input, textarea, select');
                var prefix = 'data.', input = null;
                for (var i = 0; i < nodes.length; i++) {
                    var el = nodes[i];
                    if (el.closest('[data-appointment-map]')) { continue; }
                    for (var a = 0; a < el.attributes.length; a++) {
                        var attr = el.attributes[a];
                        if (attr.name.indexOf('wire:model') !== 0) { continue; }
                        var match = (attr.value || '').match(/^(.*?)location$/);
                        if (match) {
                            input = el;
                            prefix = match[1];
                            break;
                        }
                    }
                    if (input) { break; }
                }
                return { prefix: prefix, input: input };
            },

            updateWire(address, lat, lng) {
                if (typeof $wire === 'undefined' || !$wire.set) { return; }
                var prefix = this.statePrefix || 'data.';
                var self = this;
                this._pushing = true;
                try { $wire.set(prefix + 'location', address); } catch (e) {}
                if (lat !== null && lat !== undefined && lat !== '') {
                    try { $wire.set(prefix + 'latitude', lat); } catch (e) {}
                }
                if (lng !== null && lng !== undefined && lng !== '') {
                    try { $wire.set(prefix + 'longitude', lng); } catch (e) {}
                }
                this.initialLocation = address;
                setTimeout(function () { self._pushing = false; }, 600);
            },

            onLocationFieldChange(value) {
                if (this._pushing) { return; }
                var addr = (value || '').trim();
                if (!addr) { return; }
                this.initialLocation = addr;
                var self = this;
                this.geocode(addr).then(function (result) {
                    if (result) { self.placeSelectedMarker([result.lat, result.lon], addr); }
                });
            },

            /* ------------------------------------------------------------------ *
             * Asset loading
             * ------------------------------------------------------------------ */
            ensureLeaflet(done) {
                var self = this;
                this.ensureCss();
                if (window.L) { done(); return; }
                var index = 0;
                (function next() {
                    if (window.L) { done(); return; }
                    if (index >= LEAFLET_JS.length) {
                        self.loading = false;
                        self.statusMessage = self.labels.libraryError;
                        return;
                    }
                    var script = document.createElement('script');
                    script.src = LEAFLET_JS[index++];
                    script.async = true;
                    script.onload = next;
                    script.onerror = next;
                    document.head.appendChild(script);
                })();
            },

            ensureCss() {
                if (document.querySelector('link[href*="leaflet"]')) { return; }
                LEAFLET_CSS.forEach(function (href) {
                    var link = document.createElement('link');
                    link.rel = 'stylesheet';
                    link.href = href;
                    document.head.appendChild(link);
                });
            },

            /* ------------------------------------------------------------------ *
             * Map bootstrap
             * ------------------------------------------------------------------ */
            loadMap() {
                var self = this;
                var el = document.getElementById(this.mapId);
                if (!el || el._leaflet_id || !window.L) { return; }

                this.map = L.map(el, { scrollWheelZoom: true, zoomControl: true })
                    .setView([52.1326, 5.2913], 8);
                this.addTiles();
                this.markerGroup = L.layerGroup().addTo(this.map);
                this.map.on('click', function (e) { self.onMapClick(e.latlng); });

                if (this.initialLat && this.initialLng) {
                    this.placeSelectedMarker([parseFloat(this.initialLat), parseFloat(this.initialLng)], this.initialLocation || this.labels.selected);
                } else if (this.initialLocation) {
                    this.geocode(this.initialLocation).then(function (result) {
                        if (result) { self.placeSelectedMarker([result.lat, result.lon], self.initialLocation); }
                    });
                }

                this.appointments.forEach(function (appointment) { self.addAppointment(appointment); });

                this.loading = false;
                setTimeout(function () { self.invalidate(); }, 200);
                this.observeResize(el);
            },

            addTiles() {
                var self = this;
                var osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap contributors'
                });
                osm.on('tileerror', function () {
                    if (self._tileFallback) { return; }
                    self._tileFallback = true;
                    try { self.map.removeLayer(osm); } catch (e) {}
                    L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
                        maxZoom: 20,
                        subdomains: 'abcd',
                        attribution: '&copy; OpenStreetMap contributors &copy; CARTO'
                    }).addTo(self.map);
                });
                osm.addTo(this.map);
            },

            observeResize(el) {
                var self = this;
                if (window.ResizeObserver) {
                    if (this._resizeObserver) { this._resizeObserver.disconnect(); }
                    this._resizeObserver = new ResizeObserver(function () { self.invalidate(); });
                    this._resizeObserver.observe(el);
                }
                window.addEventListener('resize', function () { self.invalidate(); });
            },

            invalidate() {
                if (this.map) { this.map.invalidateSize(false); }
            },

            /* ------------------------------------------------------------------ *
             * Geocoding (Nominatim) with caching
             * ------------------------------------------------------------------ */
            nominatim(path) {
                return fetch(NOMINATIM + path, {
                    headers: { 'Accept-Language': 'en', 'Accept': 'application/json' }
                }).then(function (response) {
                    return response.ok ? response.json() : null;
                }).catch(function () { return null; });
            },

            geocode(address) {
                if (!address) { return Promise.resolve(null); }
                var key = 'appt_geo_' + address.toLowerCase();
                try {
                    var cached = sessionStorage.getItem(key);
                    if (cached) { return Promise.resolve(JSON.parse(cached)); }
                } catch (e) {}
                return this.nominatim('/search?format=json&limit=1&q=' + encodeURIComponent(address))
                    .then(function (data) {
                        if (data && data[0]) {
                            var result = {
                                lat: parseFloat(data[0].lat),
                                lon: parseFloat(data[0].lon),
                                name: data[0].display_name
                            };
                            try { sessionStorage.setItem(key, JSON.stringify(result)); } catch (e) {}
                            return result;
                        }
                        return null;
                    });
            },

            reverseGeocode(lat, lng) {
                var key = 'appt_rev_' + lat.toFixed(5) + '_' + lng.toFixed(5);
                try {
                    var cached = sessionStorage.getItem(key);
                    if (cached) { return Promise.resolve(cached); }
                } catch (e) {}
                return this.nominatim('/reverse?format=json&lat=' + lat + '&lon=' + lng + '&addressdetails=1')
                    .then(function (data) {
                        var name = (data && data.display_name) ? data.display_name : null;
                        if (name) { try { sessionStorage.setItem(key, name); } catch (e) {} }
                        return name;
                    });
            },

            /* ------------------------------------------------------------------ *
             * Interactions
             * ------------------------------------------------------------------ */
            search() {
                var self = this;
                var query = (this.searchQuery || '').trim();
                if (!query) { return; }
                this.statusMessage = this.labels.searching;
                this.nominatim('/search?format=json&limit=1&q=' + encodeURIComponent(query))
                    .then(function (data) {
                        if (data && data[0]) {
                            var lat = parseFloat(data[0].lat), lon = parseFloat(data[0].lon);
                            self.placeSelectedMarker([lat, lon], data[0].display_name);
                            self.updateWire(data[0].display_name, lat, lon);
                            self.statusMessage = '';
                        } else {
                            self.statusMessage = self.labels.notFound;
                        }
                    });
            },

            locateMe() {
                var self = this;
                if (!navigator.geolocation) {
                    this.statusMessage = this.labels.geoDenied;
                    return;
                }
                this.statusMessage = this.labels.geolocating;
                navigator.geolocation.getCurrentPosition(function (position) {
                    var lat = position.coords.latitude, lng = position.coords.longitude;
                    self.placeSelectedMarker([lat, lng], self.labels.loadingAddress);
                    self.reverseGeocode(lat, lng).then(function (name) {
                        var label = name || (lat.toFixed(5) + ', ' + lng.toFixed(5));
                        self.setSelectedPopup(label);
                        self.updateWire(label, lat, lng);
                        self.statusMessage = '';
                    });
                }, function () {
                    self.statusMessage = self.labels.geoDenied;
                }, { enableHighAccuracy: true, timeout: 10000 });
            },

            onMapClick(latlng) {
                var self = this;
                this.placeSelectedMarker([latlng.lat, latlng.lng], this.labels.loadingAddress);
                this.reverseGeocode(latlng.lat, latlng.lng).then(function (name) {
                    var label = name || (latlng.lat.toFixed(5) + ', ' + latlng.lng.toFixed(5));
                    self.setSelectedPopup(label);
                    self.updateWire(label, latlng.lat, latlng.lng);
                });
            },

            fitAll() {
                if (!this.map) { return; }
                var points = [];
                this.appointmentMarkers.forEach(function (marker) { points.push(marker.getLatLng()); });
                if (this.selectedMarker) { points.push(this.selectedMarker.getLatLng()); }
                if (!points.length) { return; }
                if (points.length === 1) { this.map.setView(points[0], 15); return; }
                this.map.fitBounds(L.latLngBounds(points), { padding: [40, 40], maxZoom: 15 });
            },

            /* ------------------------------------------------------------------ *
             * Markers
             * ------------------------------------------------------------------ */
            placeSelectedMarker(latlng, label) {
                if (!this.map) { return; }
                if (this.selectedMarker) { this.markerGroup.removeLayer(this.selectedMarker); }
                this.selectedMarker = L.marker(latlng, {
                    icon: this.selectedIcon(),
                    draggable: true,
                    zIndexOffset: 1000
                }).addTo(this.markerGroup);
                this.selectedMarker.bindPopup(this.popupHtml(this.labels.selected, label));
                this.selectedMarker.openPopup();
                this.map.setView(latlng, Math.max(this.map.getZoom(), 14));

                var self = this;
                this.selectedMarker.on('dragend', function () {
                    var position = self.selectedMarker.getLatLng();
                    self.reverseGeocode(position.lat, position.lng).then(function (name) {
                        if (name) {
                            self.setSelectedPopup(name);
                            self.updateWire(name, position.lat, position.lng);
                        }
                    });
                });
            },

            setSelectedPopup(label) {
                if (this.selectedMarker) {
                    this.selectedMarker.setPopupContent(this.popupHtml(this.labels.selected, label));
                    this.selectedMarker.openPopup();
                }
            },

            addAppointment(appointment) {
                var self = this;
                var lat = parseFloat(appointment.latitude);
                var lng = parseFloat(appointment.longitude);
                if (!isNaN(lat) && !isNaN(lng) && lat && lng) {
                    this.addAppointmentMarker(appointment, lat, lng);
                    return;
                }
                if (appointment.location) {
                    this.geocode(appointment.location).then(function (result) {
                        if (result) { self.addAppointmentMarker(appointment, result.lat, result.lon); }
                    });
                }
            },

            addAppointmentMarker(appointment, lat, lng) {
                if (!this.map) { return; }
                var typeColor = this.typeColors[appointment.type] || '#3b82f6';
                var statusColor = this.statusColors[appointment.status] || '#6b7280';
                var marker = L.marker([lat, lng], {
                    icon: this.pinIcon(typeColor, statusColor, 24),
                    zIndexOffset: 100
                }).addTo(this.markerGroup);
                marker.bindPopup(this.appointmentPopup(appointment, typeColor, statusColor));
                this.appointmentMarkers.push(marker);
            },

            /* ------------------------------------------------------------------ *
             * Icons + popups
             * ------------------------------------------------------------------ */
            pinIcon(color, ringColor, size) {
                size = size || 24;
                return L.divIcon({
                    className: '',
                    iconSize: [size, size],
                    iconAnchor: [size / 2, size],
                    popupAnchor: [0, -size],
                    html: '<div style="width:' + size + 'px;height:' + size + 'px;border-radius:50% 50% 50% 0;' +
                        'transform:rotate(-45deg);background:' + color + ';border:3px solid ' + (ringColor || '#ffffff') + ';' +
                        'box-shadow:0 2px 8px rgba(0,0,0,.35);display:flex;align-items:center;justify-content:center;">' +
                        '<span style="transform:rotate(45deg);width:6px;height:6px;border-radius:50%;background:#ffffff;display:block;"></span>' +
                        '</div>'
                });
            },

            selectedIcon() {
                return L.divIcon({
                    className: '',
                    iconSize: [34, 34],
                    iconAnchor: [17, 34],
                    popupAnchor: [0, -30],
                    html: '<div class="appt-map-pulse" style="position:relative;width:34px;height:34px;">' +
                        '<span style="position:absolute;left:50%;top:50%;width:34px;height:34px;margin:-17px 0 0 -17px;' +
                        'border-radius:50%;background:rgba(239,68,68,.20);animation:apptMapPulse 1.6s ease-out infinite;"></span>' +
                        '<svg width="34" height="34" viewBox="0 0 24 24" fill="#ef4444" stroke="#ffffff" stroke-width="1.5">' +
                        '<path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/>' +
                        '<circle cx="12" cy="9" r="2.6" fill="#ffffff" stroke="none"/></svg></div>'
                });
            },

            appointmentPopup(appointment, typeColor, statusColor) {
                var typeLabel = this.esc(this.typeLabels[appointment.type] || appointment.type || '');
                var statusLabel = this.esc(this.statusLabels[appointment.status] || appointment.status || '');
                var customer = appointment.customer && appointment.customer.contact_name
                    ? appointment.customer.contact_name
                    : (appointment.customer_name || this.labels.noCustomer);
                var technician = (appointment.assigned_to && appointment.assigned_to.name)
                    || (appointment.assignedTo && appointment.assignedTo.name)
                    || this.labels.unassigned;
                var when = appointment.scheduled_at
                    ? this.esc(new Date(appointment.scheduled_at).toLocaleString())
                    : '';

                return '<div style="font-family:inherit;font-size:13px;line-height:1.55;min-width:190px;">' +
                    '<div style="font-weight:700;color:' + typeColor + ';margin-bottom:4px;">' + typeLabel + '</div>' +
                    '<div><b>' + this.labels.customer + ':</b> ' + this.esc(customer) + '</div>' +
                    '<div><b>' + this.labels.technician + ':</b> ' + this.esc(technician) + '</div>' +
                    '<div><b>' + this.labels.status + ':</b> <span style="color:' + statusColor + ';font-weight:600;">' + statusLabel + '</span></div>' +
                    (when ? '<div><b>' + this.labels.date + ':</b> ' + when + '</div>' : '') +
                    (appointment.location ? '<div style="margin-top:4px;color:#64748b;">' + this.esc(appointment.location) + '</div>' : '') +
                    '</div>';
            },

            popupHtml(title, body) {
                return '<div style="font-family:inherit;font-size:13px;line-height:1.5;min-width:180px;">' +
                    '<b style="color:#ef4444;">' + this.esc(title) + '</b><br>' + this.esc(body || '') + '</div>';
            },

            esc(value) {
                return String(value === null || value === undefined ? '' : value).replace(/[&<>"']/g, function (char) {
                    return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[char];
                });
            }
        };
    };
})();
