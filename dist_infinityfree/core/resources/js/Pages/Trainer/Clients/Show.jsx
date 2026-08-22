import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link, useForm } from '@inertiajs/react';

export default function Show({ client }) {
    const { data, setData, patch, processing } = useForm({
        notes: client.notes || '',
        health_conditions: client.health_conditions || '',
    });

    const handleUpdateNotes = (e) => {
        e.preventDefault();
        patch(route('trainer.clients.notes', client.id));
    };

    return (
        <AuthenticatedLayout
            header={
                <div className="flex items-center justify-between">
                    <div>
                        <h1 className="text-2xl font-black text-white tracking-tight font-display uppercase">
                            Client Hub: {client.name}
                        </h1>
                        <p className="text-xs text-zinc-400 mt-1">Confidential coaching records, private progress observations, and medical limitations</p>
                    </div>
                    <Link
                        href={route('trainer.clients.index')}
                        className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-zinc-900 border border-zinc-800 text-xs font-semibold text-zinc-300 hover:text-white hover:bg-zinc-800 transition"
                    >
                        <svg className="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}><path strokeLinecap="round" strokeLinejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>
                        <span>Back to My Clients</span>
                    </Link>
                </div>
            }
        >
            <Head title={`Client: ${client.name}`} />

            <div className="space-y-6 max-w-4xl mx-auto animate-fade-in-up">
                {/* Client Info Grid */}
                <section className="bg-zinc-900 p-6 sm:p-8 rounded-2xl border border-zinc-800 shadow-xl grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <span className="text-[11px] font-bold text-zinc-400 uppercase tracking-wider block">Contact Information</span>
                        <div className="mt-1.5 font-bold text-white text-sm">{client.email}</div>
                        <div className="text-xs text-zinc-400 mt-0.5">{client.phone || 'No phone provided'}</div>
                    </div>
                    <div>
                        <span className="text-[11px] font-bold text-zinc-400 uppercase tracking-wider block">Membership Pass</span>
                        <div className="mt-1.5 flex items-center space-x-2">
                            <span className={`inline-flex items-center rounded-lg px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider border ${
                                client.membership_status === 'active'
                                    ? 'bg-emerald-950 text-emerald-300 border-emerald-800/80'
                                    : 'bg-red-950 text-red-300 border-red-800/80'
                            }`}>
                                {client.membership_status}
                            </span>
                            <span className="text-xs text-zinc-400 capitalize">({client.membership_type || 'Standard'})</span>
                        </div>
                        {client.membership_expires_at && (
                            <span className="text-[11px] text-zinc-500 font-mono block mt-1">Expires: {client.membership_expires_at}</span>
                        )}
                    </div>
                    <div>
                        <span className="text-[11px] font-bold text-zinc-400 uppercase tracking-wider block">Emergency Contact</span>
                        <div className="mt-1.5 text-xs font-bold text-white">{client.emergency_contact_name || 'N/A'}</div>
                        <div className="text-xs text-zinc-400 mt-0.5">{client.emergency_contact_phone || 'N/A'}</div>
                    </div>
                </section>

                {/* Trainer Notes & Health Conditions Form */}
                <form onSubmit={handleUpdateNotes} className="bg-zinc-900 p-6 sm:p-8 rounded-2xl border border-zinc-800 shadow-xl space-y-5">
                    <header className="border-b border-zinc-800 pb-3">
                        <h2 className="text-sm font-bold text-white uppercase tracking-wider font-display">Coaching Notes & Medical Limits</h2>
                    </header>
                    <div>
                        <label htmlFor="health_conditions" className="block text-xs font-semibold text-zinc-300 mb-1">
                            Health Conditions / Physical Limitations
                        </label>
                        <textarea
                            id="health_conditions"
                            rows="2"
                            value={data.health_conditions}
                            onChange={(e) => setData('health_conditions', e.target.value)}
                            placeholder="e.g. Lower back sensitivity, knee surgery recovery, avoid heavy lumbar spinal loading..."
                            className="w-full bg-zinc-950 border border-zinc-700 text-white rounded-xl p-3 text-xs focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 placeholder-zinc-500"
                        />
                    </div>
                    <div>
                        <label htmlFor="notes" className="block text-xs font-semibold text-zinc-300 mb-1">
                            Private Trainer Notes & Goal Roadmap
                        </label>
                        <textarea
                            id="notes"
                            rows="4"
                            value={data.notes}
                            onChange={(e) => setData('notes', e.target.value)}
                            placeholder="Add private observations, progressive overload milestones, upcoming deload weeks..."
                            className="w-full bg-zinc-950 border border-zinc-700 text-white rounded-xl p-3 text-xs focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 placeholder-zinc-500"
                        />
                    </div>
                    <div className="flex justify-end pt-2">
                        <button
                            type="submit"
                            disabled={processing}
                            className="px-6 py-2.5 bg-yellow-400 hover:bg-yellow-300 active:scale-[0.98] disabled:opacity-40 text-black font-bold text-xs uppercase tracking-wider rounded-xl transition shadow-md shadow-yellow-400/20 flex items-center gap-2"
                        >
                            {processing ? 'Saving Notes...' : 'Save Coaching Notes'}
                        </button>
                    </div>
                </form>
            </div>
        </AuthenticatedLayout>
    );
}
