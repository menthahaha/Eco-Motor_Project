// Data layer for the existing frontend. The public API of StorageUtils is kept
// compatible with the old localStorage implementation, but main entities now
// go through the Laravel REST API.

(function () {
  'use strict';

  const API_BASE = (() => {
    if (window.ECOMOTOR_API_BASE) {
      return window.ECOMOTOR_API_BASE.replace(/\/$/, '');
    }

    if (window.location.protocol === 'file:') {
      return 'http://127.0.0.1:8000/api';
    }

    return new URL('api', window.location.href).toString().replace(/\/$/, '');
  })();

  const STORAGE_KEYS = {
    API_TOKEN: 'eco_motor_api_token',
    USERS: 'eco_motor_users',
    CURRENT_USER: 'eco_motor_current_user',
    SESSION: 'eco_motor_session',
    CONTACTS: 'eco_motor_contacts',
    BOOKINGS: 'eco_motor_bookings',
    REVIEWS: 'eco_motor_reviews',
    DB_CACHE: 'eco_motor_db_cache',
    DB_LAST_SYNC: 'eco_motor_db_last_sync'
  };

  const BUSY_STATUSES = ['created', 'confirmed', 'active'];

  let dbData = {
    users: {},
    bookings: [],
    reviews: readJson(STORAGE_KEYS.REVIEWS, []),
    contacts: readJson(STORAGE_KEYS.CONTACTS, []),
    sessions: {}
  };

  let apiCache = {
    cars: [],
    wheelSets: [],
    tariffs: [],
    storageCells: []
  };

  function readJson(key, fallback) {
    try {
      const raw = localStorage.getItem(key);
      return raw ? JSON.parse(raw) : fallback;
    } catch (error) {
      console.error(`Error reading ${key}:`, error);
      return fallback;
    }
  }

  function writeJson(key, value) {
    localStorage.setItem(key, JSON.stringify(value));
  }

  function getToken() {
    return localStorage.getItem(STORAGE_KEYS.API_TOKEN) || '';
  }

  function normalizeUser(user) {
    if (!user) return null;

    return {
      id: user.id,
      name: user.name,
      email: user.email,
      phone: user.phone || '',
      role: user.role || 'client',
      registeredAt: user.created_at || user.registeredAt || new Date().toISOString(),
      created_at: user.created_at,
      updated_at: user.updated_at
    };
  }

  function saveAuth(token, user) {
    const normalizedUser = normalizeUser(user);
    const session = {
      email: normalizedUser.email,
      loginTime: new Date().toISOString()
    };

    localStorage.setItem(STORAGE_KEYS.API_TOKEN, token);
    writeJson(STORAGE_KEYS.CURRENT_USER, normalizedUser);
    writeJson(STORAGE_KEYS.SESSION, session);

    dbData.users[normalizedUser.email] = normalizedUser;
    return normalizedUser;
  }

  function clearAuth() {
    localStorage.removeItem(STORAGE_KEYS.API_TOKEN);
    localStorage.removeItem(STORAGE_KEYS.CURRENT_USER);
    localStorage.removeItem(STORAGE_KEYS.SESSION);
  }

  async function apiFetch(path, options = {}) {
    const headers = {
      Accept: 'application/json',
      ...(options.headers || {})
    };

    const request = { ...options, headers };

    if (request.body !== undefined) {
      headers['Content-Type'] = headers['Content-Type'] || 'application/json';
      if (typeof request.body !== 'string') {
        request.body = JSON.stringify(request.body);
      }
    }

    const token = getToken();
    if (token) {
      headers.Authorization = `Bearer ${token}`;
    }

    const response = await fetch(`${API_BASE}${path}`, request);
    const data = await response.json().catch(() => ({}));

    if (!response.ok) {
      if (response.status === 401) {
        clearAuth();
      }

      const error = new Error(data.message || 'Ошибка API');
      error.status = response.status;
      error.errors = data.errors;
      throw error;
    }

    return data;
  }

  function validationText(errors) {
    if (!errors) return '';
    return Object.values(errors).flat().join(' ');
  }

  function errorText(error, fallback = 'Ошибка запроса') {
    const details = validationText(error.errors);
    return details ? `${error.message}. ${details}` : (error.message || fallback);
  }

  function currentUser() {
    return readJson(STORAGE_KEYS.CURRENT_USER, null);
  }

  function normalizeStatus(status) {
    if (BUSY_STATUSES.includes(status)) return 'active';
    return status || 'active';
  }

  function displayCellNumber(storageCell, fallbackId) {
    if (!storageCell) return fallbackId;
    if (storageCell.display_number) return Number(storageCell.display_number);
    if (storageCell.cell_number) {
      const match = String(storageCell.cell_number).match(/(\d+)$/);
      if (match) return Number(match[1]);
    }
    return storageCell.id || fallbackId;
  }

  function normalizeBooking(booking, fallbackUser = null) {
    const user = normalizeUser(booking.user || fallbackUser || currentUser());
    const storageCell = booking.storage_cell || booking.storageCell || null;
    const wheelSet = booking.wheel_set || booking.wheelSet || null;
    const tariff = booking.tariff || null;

    return {
      id: booking.id,
      apiId: booking.id,
      cellId: displayCellNumber(storageCell, booking.storage_cell_id),
      storageCellId: booking.storage_cell_id || storageCell?.id,
      userEmail: user?.email || booking.userEmail || null,
      userName: user?.name || booking.userName || '',
      vehicleType: tariff?.name || wheelSet?.type || booking.vehicleType || 'Комплект колес',
      wheelSetId: booking.wheel_set_id || wheelSet?.id,
      tariffId: booking.tariff_id || tariff?.id,
      startDate: booking.start_date || booking.startDate,
      endDate: booking.end_date || booking.endDate,
      date: booking.start_date || booking.startDate,
      status: normalizeStatus(booking.status),
      originalStatus: booking.status,
      totalPrice: Number(booking.total_price || booking.totalPrice || 0),
      bookedAt: booking.created_at || booking.bookedAt || new Date().toISOString(),
      comment: booking.comment || ''
    };
  }

  function pseudoBookingsFromCells(existingBookings = []) {
    const busyCellIds = new Set(
      existingBookings
        .filter((booking) => booking.status === 'active')
        .map((booking) => Number(booking.cellId))
    );

    return apiCache.storageCells
      .filter((cell) => ['reserved', 'occupied'].includes(cell.status))
      .map((cell) => displayCellNumber(cell, cell.id))
      .filter((cellId) => !busyCellIds.has(Number(cellId)))
      .map((cellId) => ({
        id: `cell-${cellId}`,
        cellId,
        userEmail: null,
        vehicleType: 'Занятая ячейка',
        startDate: new Date().toISOString().slice(0, 10),
        endDate: new Date(new Date().setFullYear(new Date().getFullYear() + 1)).toISOString().slice(0, 10),
        date: new Date().toISOString().slice(0, 10),
        status: 'active',
        bookedAt: new Date().toISOString()
      }));
  }

  async function loadPublicCatalogs() {
    const [cellsData, tariffsData] = await Promise.all([
      apiFetch('/storage-cells'),
      apiFetch('/tariffs')
    ]);

    apiCache.storageCells = cellsData.storage_cells || [];
    apiCache.tariffs = tariffsData.tariffs || [];
  }

  async function loadUserCollections() {
    const [carsData, wheelSetsData] = await Promise.all([
      apiFetch('/cars'),
      apiFetch('/wheel-sets')
    ]);

    apiCache.cars = carsData.cars || [];
    apiCache.wheelSets = wheelSetsData.wheel_sets || [];
  }

  async function loadDatabase() {
    dbData.reviews = readJson(STORAGE_KEYS.REVIEWS, []);
    dbData.contacts = readJson(STORAGE_KEYS.CONTACTS, []);

    try {
      await loadPublicCatalogs();

      const token = getToken();
      if (!token) {
        dbData.bookings = pseudoBookingsFromCells();
        writeJson(STORAGE_KEYS.DB_CACHE, dbData);
        return true;
      }

      const profile = await apiFetch('/profile');
      const user = saveAuth(token, profile.user);

      if (user.role === 'admin') {
        const [usersData, bookingsData] = await Promise.all([
          apiFetch('/admin/users'),
          apiFetch('/admin/bookings')
        ]);

        dbData.users = {};
        (usersData.users || []).forEach((item) => {
          const normalized = normalizeUser(item);
          dbData.users[normalized.email] = normalized;
        });

        const bookings = (bookingsData.bookings || []).map((booking) => normalizeBooking(booking));
        dbData.bookings = [...bookings, ...pseudoBookingsFromCells(bookings)];
      } else {
        await loadUserCollections();
        const bookingsData = await apiFetch('/bookings');
        const bookings = (bookingsData.bookings || []).map((booking) => normalizeBooking(booking, user));
        dbData.bookings = [...bookings, ...pseudoBookingsFromCells(bookings)];
      }

      writeJson(STORAGE_KEYS.USERS, dbData.users);
      writeJson(STORAGE_KEYS.BOOKINGS, dbData.bookings);
      writeJson(STORAGE_KEYS.DB_CACHE, dbData);
      localStorage.setItem(STORAGE_KEYS.DB_LAST_SYNC, new Date().toISOString());
      return true;
    } catch (error) {
      console.error('Error loading API database:', error);
      const cached = readJson(STORAGE_KEYS.DB_CACHE, null);
      if (cached) dbData = cached;
      return false;
    }
  }

  async function registerUser(userData) {
    try {
      const data = await apiFetch('/register', {
        method: 'POST',
        body: {
          name: userData.name,
          email: userData.email,
          phone: userData.phone,
          password: userData.password
        }
      });

      const user = saveAuth(data.token, data.user);
      await loadDatabase();
      return { success: true, user };
    } catch (error) {
      return { success: false, error: errorText(error, 'Ошибка регистрации') };
    }
  }

  async function loginUser(email, password) {
    try {
      const data = await apiFetch('/login', {
        method: 'POST',
        body: { email, password }
      });

      const user = saveAuth(data.token, data.user);
      await loadDatabase();
      return { success: true, user };
    } catch (error) {
      return { success: false, error: errorText(error, 'Ошибка входа') };
    }
  }

  function logoutUser() {
    if (getToken()) {
      apiFetch('/logout', { method: 'POST', body: {} }).catch(() => {});
    }
    clearAuth();
    return true;
  }

  function isUserLoggedIn() {
    return !!(getToken() && currentUser());
  }

  function getCurrentUser() {
    return currentUser();
  }

  function getUsers() {
    const user = currentUser();
    if (user && !dbData.users[user.email]) {
      dbData.users[user.email] = user;
    }
    return dbData.users;
  }

  function getBookings() {
    return dbData.bookings || [];
  }

  function getUserBookings(userEmail) {
    return getBookings().filter((booking) => (
      booking.userEmail === userEmail && booking.status === 'active'
    ));
  }

  function inferWheelType(vehicleType) {
    return String(vehicleType).toLowerCase().includes('диск') ? 'tires_with_rims' : 'tires';
  }

  function inferWheelSize(vehicleType, cellId) {
    if (String(vehicleType).toLowerCase().includes('внедорож')) return 'R18';
    if (Number(cellId) >= 21 && Number(cellId) <= 30) return 'R18';
    if (Number(cellId) >= 31) return 'R17';
    return 'R16';
  }

  async function ensureCar(vehicleType) {
    await loadUserCollections();

    if (apiCache.cars.length > 0) {
      return apiCache.cars[0];
    }

    const label = String(vehicleType || 'Автомобиль').split('-')[0].trim();
    const data = await apiFetch('/cars', {
      method: 'POST',
      body: {
        brand: label || 'Автомобиль',
        model: 'Клиента',
        year: new Date().getFullYear()
      }
    });

    apiCache.cars.push(data.car);
    return data.car;
  }

  async function ensureWheelSet(car, bookingData) {
    const wheelType = inferWheelType(bookingData.vehicleType);
    const size = inferWheelSize(bookingData.vehicleType, bookingData.cellId);

    const existing = apiCache.wheelSets.find((wheelSet) => (
      Number(wheelSet.car_id) === Number(car.id) &&
      wheelSet.type === wheelType &&
      wheelSet.size === size
    ));

    if (existing) return existing;

    const data = await apiFetch('/wheel-sets', {
      method: 'POST',
      body: {
        car_id: car.id,
        size,
        season: 'winter',
        type: wheelType,
        condition_notes: 'Создано автоматически из формы бронирования',
        photo_path: null
      }
    });

    apiCache.wheelSets.push(data.wheel_set);
    return data.wheel_set;
  }

  function findStorageCell(cellId) {
    return apiCache.storageCells.find((cell) => (
      Number(cell.id) === Number(cellId) ||
      Number(displayCellNumber(cell, cell.id)) === Number(cellId)
    ));
  }

  function findTariff(wheelType, vehicleType) {
    const suitable = apiCache.tariffs.filter((tariff) => (
      tariff.is_active !== false && tariff.wheel_type === wheelType
    ));

    if (String(vehicleType).toLowerCase().includes('внедорож')) {
      return suitable.find((tariff) => Number(tariff.price) >= 700) || suitable[0];
    }

    return suitable[0] || apiCache.tariffs.find((tariff) => tariff.is_active !== false);
  }

  async function saveBooking(bookingData) {
    try {
      if (!isUserLoggedIn()) {
        return { success: false, error: 'Требуется авторизация' };
      }

      await loadPublicCatalogs();
      const userBookings = getUserBookings(bookingData.userEmail);
      if (userBookings.length >= 2) {
        return {
          success: false,
          error: 'Вы уже забронировали максимальное количество ячеек (2)'
        };
      }

      const car = await ensureCar(bookingData.vehicleType);
      const wheelSet = await ensureWheelSet(car, bookingData);
      const storageCell = findStorageCell(bookingData.cellId);
      const tariff = findTariff(wheelSet.type, bookingData.vehicleType);

      if (!storageCell || !tariff) {
        return { success: false, error: 'Не удалось подобрать ячейку или тариф' };
      }

      const data = await apiFetch('/bookings', {
        method: 'POST',
        body: {
          wheel_set_id: wheelSet.id,
          storage_cell_id: storageCell.id,
          tariff_id: tariff.id,
          start_date: bookingData.startDate,
          end_date: bookingData.endDate,
          comment: bookingData.vehicleType || null
        }
      });

      const normalized = normalizeBooking(data.booking, currentUser());
      dbData.bookings = [
        ...getBookings().filter((booking) => booking.id !== normalized.id && booking.id !== `cell-${normalized.cellId}`),
        normalized
      ];
      writeJson(STORAGE_KEYS.BOOKINGS, dbData.bookings);

      return { success: true, booking: normalized };
    } catch (error) {
      return { success: false, error: errorText(error, 'Ошибка при сохранении бронирования') };
    }
  }

  async function cancelBooking(bookingId, userEmail) {
    try {
      const booking = getBookings().find((item) => String(item.id) === String(bookingId));
      if (!booking || String(booking.id).startsWith('cell-')) {
        return { success: false, error: 'Бронирование не найдено' };
      }

      const user = currentUser();
      if (!user) {
        return { success: false, error: 'Требуется авторизация' };
      }

      if (user.role === 'admin' && booking.userEmail !== user.email) {
        await apiFetch(`/admin/bookings/${booking.apiId || booking.id}/status`, {
          method: 'PUT',
          body: { status: 'cancelled' }
        });
      } else {
        if (booking.userEmail !== userEmail) {
          return { success: false, error: 'Вы не можете отменить чужое бронирование' };
        }
        await apiFetch(`/bookings/${booking.apiId || booking.id}`, {
          method: 'DELETE',
          body: {}
        });
      }

      dbData.bookings = getBookings().map((item) => (
        String(item.id) === String(bookingId)
          ? { ...item, status: 'cancelled', cancelledAt: new Date().toISOString() }
          : item
      ));
      writeJson(STORAGE_KEYS.BOOKINGS, dbData.bookings);

      await loadDatabase();
      return { success: true, booking: dbData.bookings.find((item) => String(item.id) === String(bookingId)) };
    } catch (error) {
      return { success: false, error: errorText(error, 'Ошибка при отмене бронирования') };
    }
  }

  async function updateBookingStatus(bookingId, status) {
    try {
      const booking = getBookings().find((item) => String(item.id) === String(bookingId));
      if (!booking || String(booking.id).startsWith('cell-')) {
        return { success: false, error: 'Бронирование не найдено' };
      }

      const user = currentUser();
      if (!user || user.role !== 'admin') {
        return { success: false, error: 'Доступ запрещен' };
      }

      const data = await apiFetch(`/admin/bookings/${booking.apiId || booking.id}/status`, {
        method: 'PUT',
        body: { status }
      });

      const normalized = normalizeBooking(data.booking);
      dbData.bookings = getBookings().map((item) => (
        String(item.id) === String(bookingId) ? normalized : item
      ));

      await loadDatabase();
      return { success: true, booking: normalized };
    } catch (error) {
      return { success: false, error: errorText(error, 'Ошибка при обновлении статуса') };
    }
  }

  function saveContactForm(formData) {
    try {
      const contacts = getContactForms();
      const contact = {
        id: Date.now().toString(),
        name: formData.name.trim(),
        phone: formData.phone,
        comment: formData.comment.trim(),
        submittedAt: new Date().toISOString()
      };

      dbData.contacts = [...contacts, contact].slice(-100);
      writeJson(STORAGE_KEYS.CONTACTS, dbData.contacts);
      return { success: true, contact };
    } catch (error) {
      return { success: false, error: 'Ошибка при сохранении заявки' };
    }
  }

  function getContactForms() {
    dbData.contacts = readJson(STORAGE_KEYS.CONTACTS, dbData.contacts || []);
    return dbData.contacts;
  }

  async function saveReview(reviewData) {
    try {
      const reviews = getReviews();
      const review = {
        id: Date.now().toString(),
        name: reviewData.name.trim(),
        text: reviewData.text.trim(),
        rating: reviewData.rating || 5,
        date: new Date().toLocaleDateString('ru-RU'),
        status: 'pending',
        userEmail: reviewData.userEmail || null,
        submittedAt: new Date().toISOString()
      };

      dbData.reviews = [...reviews, review].slice(-200);
      writeJson(STORAGE_KEYS.REVIEWS, dbData.reviews);
      return { success: true, review };
    } catch (error) {
      return { success: false, error: 'Ошибка при сохранении отзыва' };
    }
  }

  function getReviews() {
    dbData.reviews = readJson(STORAGE_KEYS.REVIEWS, dbData.reviews || []);
    return dbData.reviews;
  }

  function getApprovedReviews() {
    return getReviews().filter((review) => review.status === 'approved' || !review.status);
  }

  async function updateReviewStatus(reviewId, status) {
    const reviews = getReviews();
    const review = reviews.find((item) => String(item.id) === String(reviewId));

    if (!review) {
      return { success: false, error: 'Отзыв не найден' };
    }

    review.status = status;
    review.updatedAt = new Date().toISOString();
    writeJson(STORAGE_KEYS.REVIEWS, reviews);
    return { success: true, review };
  }

  if (typeof window !== 'undefined') {
    window.StorageUtils = {
      API_BASE,
      loadDatabase,
      saveDatabase: loadDatabase,
      forceSyncFromJSON: loadDatabase,
      registerUser,
      loginUser,
      logoutUser,
      isUserLoggedIn,
      getCurrentUser,
      getUsers,
      saveContactForm,
      getContactForms,
      saveBooking,
      getBookings,
      getUserBookings,
      cancelBooking,
      updateBookingStatus,
      saveReview,
      getReviews,
      getApprovedReviews,
      updateReviewStatus
    };

    loadDatabase();
  }
})();
