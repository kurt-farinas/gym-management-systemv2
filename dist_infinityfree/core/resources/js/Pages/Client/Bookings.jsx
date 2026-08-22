import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, router } from '@inertiajs/react';
import axios from 'axios';
import { useEffect, useState } from 'react';

export default function Bookings({ bookings, assignedTrainer, availableTrainers }) {
    const [selectedTrainerId, setSelectedTrainerId] = useState(assignedTrainer?.id || availableTrainers[0]?.id || '');
    const [selectedDate, setSelectedDate] = useState(new Date().toISOString().split('T')[0]);
    const [selectedSlot, setSelectedSlot] = useState('');
    const [sessionType, setSessionType] = useState('personal_training');
    const [notes, setNotes] = useState('');
    const [busySlots, setBusySlots] = useState([]);
    const [loadingSlots, setLoadingSlots] = useState(false);
    const [submitting, setSubmitting] = useState(false);
    const [message, setMessage] = useState(null);
    const [error, setError] = useState(null);

    // Generate standard hourly operating slots from 08:00 to 19:00
    const timeSlots = [
        { label: '08:00 AM - 09:00 AM', start: '08:00:00', end: '09:00:00' },
        { label: '09:00 AM - 10:00 AM', start: '09:00:00', end: '10:00:00' },
        { label: '10:00 AM - 11:00 AM', start: '10:00:00', end: '11:00:00' },
        { label: '11:00 AM - 12:00 PM', start: '11:00:00', end: '12:00:00' },
        { label: '01:00 PM - 02:00 PM', start: '13:00:00', end: '14:00:00' },
        { label: '02:00 PM - 03:00 PM', start: '14:00:00', end: '15:00:00' },
        { label: '03:00 PM - 04:00 PM', start: '15:00:00', end: '16:00:00' },
        { label: '04:00 PM - 05:00 PM', start: '16:00:00', end: '17:00:00' },
        { label: '05:00 PM - 06:00 PM', start: '17:00:00', end: '18:00:00' },
        { label: '06:00 PM - 07:00 PM', start: '18:00:00', end: '19:00:00' },
    ];

    useEffect(() => {
        if (!selectedTrainerId || !selectedDate) return;

        setLoadingSlots(true);
        setError(null);

        axios.get(`/api/trainers/${selectedTrainerId}/availability?date=${selectedDate}`)
            .then((res) => {
                setBusySlots(res.data.busy_slots || []);
            })
            .catch(() => {
                setBusySlots([]);
            })
            .finally(() => {
                setLoadingSlots(false);
            });
    }, [selectedTrainerId, selectedDate]);

    const isSlotBooked = (slot) => {
        const slotStart = `${selectedDate} ${slot.start}`;
        const slotEnd = `${selectedDate} ${slot.end}`;

        return busySlots.some((busy) => {
            return (
                (busy.starts_at < slotEnd && busy.ends_at > slotStart)
            );
        });
    };

    const handleBook = async (e) => {
        e.preventDefault();
        if (!selectedSlot) {
            setError('Please select a time slot.');
            return;
        }

        const slot = timeSlots.find((s) => s.start === selectedSlot);
        if (!slot) return;

        setSubmitting(true);
        setError(null);
        setMessage(null);

        const startsAt = `${selectedDate} ${slot.start}`;
        const endsAt = `${selectedDate} ${slot.end}`;

        try {
            await axios.post('/api/trainer-bookings', {
                trainer_user_id: selectedTrainerId,
                starts_at: startsAt,
                ends_at: endsAt,
                session_type: sessionType,
                notes,
            });

            setMessage('Booking requested successfully! Your coach will confirm shortly.');
            setSelectedSlot('');
            setNotes('');
            router.reload({ preserveScroll: true });
        } catch (err) {
            setError(err.response?.data?.message || err.response?.data?.errors?.starts_at?.[0] || 'Failed to book session.');
        } finally {
            setSubmitting(false);
        }
    };

    return (
        <AuthenticatedLayout
            header={
                <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h1 className="text-2xl font-black text-white tracking-tight font-display uppercase">
                            Coaching & Personal Training Booking
                        </h1>
                        <p className="text-xs text-zinc-400 mt-1">Schedule 1-on-1 coaching sessions with your certified Boiyets trainer</p>
                    </div>
                </div>
            }
        >
            <Head title="Book Coaching Session" />

            <div className="space-y-8 animate-fade-in-up">
                {message && (
                    <div className="p-4 rounded-xl bg-emerald-950/80 text-emerald-300 border border-emerald-800 text-xs font-semibold flex items-center gap-2 animate-fade-in-up">
                        <svg className="w-4 h-4 text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2.5}><path strokeLinecap="round" strokeLinejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                        <span>{message}</span>
                    </div>
                )}
                {error && (
                    <div className="p-4 rounded-xl bg-red-950/80 text-red-300 border border-red-800 text-xs font-semibold flex items-center gap-2 animate-fade-in-up">
                        <svg className="w-4 h-4 text-red-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2.5}><path strokeLinecap="round" strokeLinejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                        <span>{error}</span>
                    </div>
                )}

                <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    {/* Booking Form (2 Cols) */}
                    <form onSubmit={handleBook} className="lg:col-span-2 bg-zinc-900 p-6 sm:p-8 rounded-2xl border border-zinc-800 shadow-xl space-y-6">
                        <header className="border-b border-zinc-800 pb-3">
                            <h2 className="text-sm font-bold text-white uppercase tracking-wider font-display">Schedule a Session</h2>
                        </header>

                        <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label htmlFor="trainer_select" className="block text-xs font-semibold text-zinc-300 mb-1">Select Coach</label>
                                <select
                                    id="trainer_select"
                                    value={selectedTrainerId}
                                    onChange={(e) => setSelectedTrainerId(e.target.value)}
                                    className="w-full bg-zinc-950 border border-zinc-700 text-white rounded-xl px-3.5 py-2.5 text-xs focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500"
                                >
                                    {availableTrainers.map((t) => (
                                        <option key={t.id} value={t.id}>
                                            {t.name} {t.specialization ? `(${t.specialization})` : ''} {assignedTrainer?.id === t.id ? '• [Assigned Coach]' : ''}
                                        </option>
                                    ))}
                                </select>
                            </div>

                            <div>
                                <label htmlFor="date_select" className="block text-xs font-semibold text-zinc-300 mb-1">Session Date</label>
                                <input
                                    id="date_select"
                                    type="date"
                                    min={new Date().toISOString().split('T')[0]}
                                    value={selectedDate}
                                    onChange={(e) => setSelectedDate(e.target.value)}
                                    className="w-full bg-zinc-950 border border-zinc-700 text-white rounded-xl px-3.5 py-2.5 text-xs focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500"
                                />
                            </div>
                        </div>

                        <div>
                            <label htmlFor="session_type" className="block text-xs font-semibold text-zinc-300 mb-1">Session Objective</label>
                            <select
                                id="session_type"
                                value={sessionType}
                                onChange={(e) => setSessionType(e.target.value)}
                                className="w-full bg-zinc-950 border border-zinc-700 text-white rounded-xl px-3.5 py-2.5 text-xs focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 capitalize"
                            >
                                <option value="personal_training">Personal Training (Hypertrophy / Progressive Overload)</option>
                                <option value="assessment">Fitness & InBody Body Composition Assessment</option>
                                <option value="nutrition_consultation">Nutrition & Macro Breakdown Consultation</option>
                                <option value="mobility_rehab">Mobility, Flexibility & Joint Recovery</option>
                            </select>
                        </div>

                        {/* Available Time Slots Grid */}
                        <div>
                            <div className="flex justify-between items-center mb-2">
                                <label className="block text-xs font-semibold text-zinc-300">Choose Time Slot</label>
                                {loadingSlots && (
                                    <span className="text-xs text-yellow-400 flex items-center gap-1.5 animate-pulse">
                                        <svg className="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24"><circle className="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="4"></circle><path className="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                        Checking live calendar...
                                    </span>
                                )}
                            </div>
                            <div className="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                                {timeSlots.map((slot) => {
                                    const booked = isSlotBooked(slot);
                                    const selected = selectedSlot === slot.start;

                                    return (
                                        <button
                                            type="button"
                                            key={slot.start}
                                            disabled={booked}
                                            onClick={() => setSelectedSlot(slot.start)}
                                            className={`p-3.5 rounded-xl border text-left text-xs font-semibold transition-all duration-150 ${
                                                booked
                                                    ? 'opacity-40 bg-zinc-950/50 border-zinc-800 text-zinc-600 cursor-not-allowed line-through'
                                                    : selected
                                                    ? 'bg-yellow-400 text-black border-yellow-400 shadow-md shadow-yellow-400/20 font-bold scale-[1.02]'
                                                    : 'bg-zinc-950 border-zinc-800 text-zinc-200 hover:border-yellow-400/60 hover:bg-zinc-900 active:scale-95'
                                            }`}
                                        >
                                            <div className="font-mono">{slot.label}</div>
                                            <div className="text-[10px] mt-1 opacity-80 uppercase tracking-wider">
                                                {booked ? 'Booked' : selected ? '✓ Selected Slot' : 'Available'}
                                            </div>
                                        </button>
                                    );
                                })}
                            </div>
                        </div>

                        <div>
                            <label htmlFor="notes" className="block text-xs font-semibold text-zinc-300 mb-1">Special Notes or Focus Areas (Optional)</label>
                            <textarea
                                id="notes"
                                rows="2"
                                value={notes}
                                onChange={(e) => setNotes(e.target.value)}
                                placeholder="e.g. Focus on squat form, lower back sensitivity, or progressive overload review..."
                                className="w-full bg-zinc-950 border border-zinc-700 text-white rounded-xl p-3 text-xs focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 placeholder-zinc-500"
                            />
                        </div>

                        <div className="flex justify-end pt-2">
                            <button
                                type="submit"
                                disabled={submitting || !selectedSlot}
                                className="px-6 py-3 bg-yellow-400 hover:bg-yellow-300 active:scale-[0.98] disabled:opacity-40 text-black font-bold text-xs uppercase tracking-wider rounded-xl transition shadow-lg shadow-yellow-400/20 flex items-center gap-2"
                            >
                                {submitting ? 'Confirming Booking...' : 'Request Booking'}
                            </button>
                        </div>
                    </form>

                    {/* Assigned Trainer Profile Card (1 Col) */}
                    <aside className="space-y-6">
                        <div className="bg-zinc-900 p-6 rounded-2xl border border-zinc-800 shadow-xl space-y-4">
                            <h3 className="text-xs font-bold uppercase tracking-wider text-yellow-400 font-display">Head Coach Profile</h3>
                            {assignedTrainer ? (
                                <div className="space-y-3">
                                    <div className="font-bold text-white text-base">{assignedTrainer.name}</div>
                                    <div className="text-xs text-zinc-400 font-semibold">{assignedTrainer.specialization || 'Strength & Conditioning Specialist'}</div>
                                    <p className="text-xs text-zinc-300 leading-relaxed">{assignedTrainer.bio || 'Dedicated to helping members hit progressive overload and body recomposition targets.'}</p>
                                    <div className="text-[11px] text-zinc-500 font-mono pt-2 border-t border-zinc-800">
                                        Contact: {assignedTrainer.email}
                                    </div>
                                </div>
                            ) : (
                                <div className="text-xs text-zinc-400">No designated personal coach currently assigned. You can schedule sessions with any available trainer above.</div>
                            )}
                        </div>
                    </aside>
                </div>

                {/* Booking History Table */}
                <section className="bg-zinc-900 border border-zinc-800 rounded-2xl overflow-hidden shadow-xl">
                    <div className="p-6 border-b border-zinc-800">
                        <h3 className="text-sm font-bold text-white uppercase tracking-wider font-display">My Coaching Sessions</h3>
                    </div>
                    <div className="overflow-x-auto">
                        <table className="min-w-full divide-y divide-zinc-800 text-xs">
                            <thead className="bg-zinc-950/80">
                                <tr>
                                    <th className="px-6 py-3 text-left font-bold text-zinc-400 uppercase tracking-wider">Coach</th>
                                    <th className="px-6 py-3 text-left font-bold text-zinc-400 uppercase tracking-wider">Time Slot</th>
                                    <th className="px-6 py-3 text-left font-bold text-zinc-400 uppercase tracking-wider">Objective</th>
                                    <th className="px-6 py-3 text-left font-bold text-zinc-400 uppercase tracking-wider">Status</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-zinc-800/80">
                                {bookings.length === 0 ? (
                                    <tr>
                                        <td colSpan="4" className="px-6 py-8 text-center text-zinc-500 font-sans">
                                            No coaching bookings yet. Select a slot above to schedule your first session.
                                        </td>
                                    </tr>
                                ) : (
                                    bookings.map((b) => (
                                        <tr key={b.id} className="hover:bg-zinc-800/40 transition">
                                            <td className="px-6 py-4 font-bold text-white">{b.trainer?.name}</td>
                                            <td className="px-6 py-4 text-zinc-300 font-mono">
                                                <div className="font-semibold text-white">{b.starts_at}</div>
                                                <div className="text-zinc-500 text-[11px]">to {b.ends_at}</div>
                                            </td>
                                            <td className="px-6 py-4 capitalize text-zinc-300">
                                                {b.session_type ? b.session_type.replace('_', ' ') : 'Personal Training'}
                                                {b.notes && <div className="text-zinc-500 text-[11px] font-normal">{b.notes}</div>}
                                            </td>
                                            <td className="px-6 py-4">
                                                <span className={`px-2.5 py-0.5 rounded-lg text-[10px] font-bold uppercase tracking-wider border ${
                                                    b.status === 'confirmed' ? 'bg-emerald-950 text-emerald-300 border-emerald-800' :
                                                    b.status === 'pending' ? 'bg-yellow-950 text-yellow-300 border-yellow-800' :
                                                    'bg-red-950 text-red-300 border-red-800'
                                                }`}>
                                                    {b.status}
                                                </span>
                                            </td>
                                        </tr>
                                    ))
                                )}
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>
        </AuthenticatedLayout>
    );
}
