/**
 * api.js — ClinicOne Patient Portal
 * Handles all API calls to the Laravel backend
 */

const API_BASE = '/api';
const CURRENT_LOCALE = document.documentElement.lang || 'ar';

/* ──────────────────────────────────────────
   Mock Data (fallback when API is offline)
   ────────────────────────────────────────── */
const MOCK_DOCTORS = [
  {
    id: 1, name: 'د. محمد الطناني', specialty: 'تخصص القلب',
    experience: 14, price: 350, rating: 4.9, reviewCount: 312, clinicId: 1
  }
];

/* ──────────────────────────────────────────
   API Functions
   ────────────────────────────────────────── */

async function fetchDoctors(specialty = null) {
  try {
    const url = specialty && specialty !== 'all'
      ? `${API_BASE}/public/doctors?specialty=${encodeURIComponent(specialty)}`
      : `${API_BASE}/public/doctors`;
    
    const res = await fetch(url, {
      headers: { 'Accept-Language': CURRENT_LOCALE }
    });
    if (!res.ok) throw new Error('API error: ' + res.status);
    const data = await res.json();
    const result = data.data || data;
    return Array.isArray(result) ? result : (result.data || []);
  } catch (err) {
    console.error("fetchDoctors failed:", err);
    return MOCK_DOCTORS;
  }
}

async function fetchDoctor(id) {
  try {
    const res = await fetch(`${API_BASE}/public/doctors/${id}`, {
      headers: { 'Accept-Language': CURRENT_LOCALE }
    });
    if (!res.ok) throw new Error('Not found: ' + res.status);
    const data = await res.json();
    return data.data || data;
  } catch (err) {
    console.error("fetchDoctor failed:", err);
    return MOCK_DOCTORS.find(d => d.id == id) || MOCK_DOCTORS[0];
  }
}

async function fetchSpecialties() {
  try {
    const res = await fetch(`${API_BASE}/public/specialties`, {
      headers: { 'Accept-Language': CURRENT_LOCALE }
    });
    if (!res.ok) throw new Error('API error');
    const data = await res.json();
    return data.data || data;
  } catch (err) {
    console.error("fetchSpecialties failed:", err);
    return ['تخصص القلب', 'تخصص الجلدية', 'تخصص الباطنة'];
  }
}

async function fetchLocations() {
  try {
    const res = await fetch(`${API_BASE}/public/locations`, {
      headers: { 'Accept-Language': CURRENT_LOCALE }
    });
    if (!res.ok) throw new Error('API error');
    const data = await res.json();
    return data.data || data;
  } catch (err) {
    console.error("fetchLocations failed:", err);
    return { cities: ['التجمع الخامس', 'المعادي', 'مدينة نصر'], governorates: ['القاهرة', 'الجيزة'] };
  }
}

async function fetchAvailableSlots(doctorId, date, clinicId = null) {
  try {
    let url = `${API_BASE}/public/appointments/available-slots?doctor_id=${doctorId}&date=${date}`;
    if (clinicId) url += `&clinic_id=${clinicId}`;
    
    const res = await fetch(url, {
      headers: { 'Accept-Language': CURRENT_LOCALE }
    });
    if (!res.ok) throw new Error('API error: ' + res.status);
    const data = await res.json();
    const result = data.data || data;
    
    // Extract array from various possible structures
    if (Array.isArray(result)) return result;
    if (result.available_slots && Array.isArray(result.available_slots)) return result.available_slots;
    if (result.slots && Array.isArray(result.slots)) return result.slots;
    
    return [];
  } catch (err) {
    console.error("fetchAvailableSlots failed:", err);
    return ['09:00 ص', '10:00 ص', '11:00 ص', '01:00 م', '02:00 م'];
  }
}

async function bookAppointment(payload) {
  const res = await fetch(`${API_BASE}/public/appointments/book`, {
    method: 'POST',
    headers: { 
      'Content-Type': 'application/json',
      'Accept-Language': CURRENT_LOCALE
    },
    body: JSON.stringify(payload)
  });
  if (!res.ok) {
    const err = await res.json().catch(() => ({ message: 'خطأ في الحجز' }));
    throw new Error(err.message || 'Booking failed');
  }
  return await res.json();
}

async function fetchReviews(doctorId) {
  try {
    const res = await fetch(`${API_BASE}/public/reviews?doctor_id=${doctorId}`, {
      headers: { 'Accept-Language': CURRENT_LOCALE }
    });
    if (!res.ok) throw new Error('API error');
    const data = await res.json();
    const result = data.data || data;
    return Array.isArray(result) ? result : [];
  } catch {
    return [];
  }
}

export { fetchDoctors, fetchDoctor, fetchSpecialties, fetchLocations, fetchAvailableSlots, bookAppointment, fetchReviews };
