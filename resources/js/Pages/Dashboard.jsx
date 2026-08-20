import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link, usePage } from '@inertiajs/react';

export default function Dashboard() {
    const user = usePage().props.auth.user;

    return (
        <AuthenticatedLayout
            header={
                <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h1 className="text-2xl font-black text-white tracking-tight font-display uppercase">
                            Operational Dashboard
                        </h1>
                        <p className="text-xs text-zinc-400 mt-1">
                            {user.role === 'admin' && 'Gym administration, single-source financials, and access control.'}
                            {user.role === 'trainer' && (user.specialization ? `Personal Training • ${user.specialization}` : 'Personal Training & Client Management')}
                            {user.role === 'client' && `Member Portal • Membership Status: ${user.membership_status?.toUpperCase() || 'ACTIVE'}`}
                        </p>
                    </div>

                    <div className="flex items-center space-x-2">
                        {user.role === 'client' && (
                            <Link
                                href={route('client.qr-pass')}
                                className="px-3.5 py-2 rounded-xl bg-yellow-400 hover:bg-yellow-300 text-black text-xs font-bold uppercase tracking-wider transition shadow-md shadow-yellow-400/20"
                            >
                                Show QR Pass
                            </Link>
                        )}

                        {user.role === 'trainer' && (
                            <Link
                                href={route('trainer.bookings.index')}
                                className="px-3.5 py-2 rounded-xl bg-yellow-400 hover:bg-yellow-300 text-black text-xs font-bold uppercase tracking-wider transition shadow-md shadow-yellow-400/20"
                            >
                                View Schedule
                            </Link>
                        )}

                        {user.role === 'admin' && (
                            <Link
                                href={route('admin.analytics.index')}
                                className="px-3.5 py-2 rounded-xl bg-yellow-400 hover:bg-yellow-300 text-black text-xs font-bold uppercase tracking-wider transition shadow-md shadow-yellow-400/20"
                            >
                                View Financials
                            </Link>
                        )}

                        <Link
                            href={route('chat.index')}
                            className="px-3.5 py-2 rounded-xl bg-zinc-800 hover:bg-zinc-700 text-zinc-200 text-xs font-semibold border border-zinc-700 transition"
                        >
                            Messages
                        </Link>
                    </div>
                </div>
            }
        >
            <Head title="Dashboard" />

            <div className="space-y-8 animate-fade-in-up">
                {/* Admin Portals */}
                {user.role === 'admin' && (
                    <section className="space-y-4">
                        <div className="flex items-center space-x-2">
                            <span className="h-2 w-2 rounded-full bg-yellow-400"></span>
                            <h2 className="text-xs font-bold uppercase tracking-wider text-zinc-400 font-display">
                                Administrative Command Modules
                            </h2>
                        </div>

                        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                            <Link
                                href={route('admin.analytics.index')}
                                className="p-5 rounded-2xl bg-zinc-900 border border-zinc-800 hover:border-yellow-400/60 hover:bg-zinc-850 transition duration-200 flex flex-col justify-between group"
                            >
                                <div>
                                    <div className="text-sm font-bold text-white group-hover:text-yellow-400 transition">Financial Analytics</div>
                                    <p className="text-xs text-zinc-400 mt-2 leading-relaxed">
                                        Single-source revenue verification (Membership dues + POS sales), attendance metrics, and maintenance costs.
                                    </p>
                                </div>
                                <span className="text-xs text-yellow-400 font-semibold mt-4 flex items-center gap-1">
                                    Open analytics
                                    <svg className="w-3.5 h-3.5 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}><path strokeLinecap="round" strokeLinejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" /></svg>
                                </span>
                            </Link>

                            <Link
                                href={route('admin.users.index')}
                                className="p-5 rounded-2xl bg-zinc-900 border border-zinc-800 hover:border-yellow-400/60 hover:bg-zinc-850 transition duration-200 flex flex-col justify-between group"
                            >
                                <div>
                                    <div className="text-sm font-bold text-white group-hover:text-yellow-400 transition">User Management</div>
                                    <p className="text-xs text-zinc-400 mt-2 leading-relaxed">
                                        Staff and member accounts, role assignments (Admin, Trainer, Client), and profile access.
                                    </p>
                                </div>
                                <span className="text-xs text-yellow-400 font-semibold mt-4 flex items-center gap-1">
                                    Manage users
                                    <svg className="w-3.5 h-3.5 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}><path strokeLinecap="round" strokeLinejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" /></svg>
                                </span>
                            </Link>

                            <Link
                                href={route('admin.equipment.index')}
                                className="p-5 rounded-2xl bg-zinc-900 border border-zinc-800 hover:border-yellow-400/60 hover:bg-zinc-850 transition duration-200 flex flex-col justify-between group"
                            >
                                <div>
                                    <div className="text-sm font-bold text-white group-hover:text-yellow-400 transition">Equipment & Facilities</div>
                                    <p className="text-xs text-zinc-400 mt-2 leading-relaxed">
                                        Asset statuses (operational, maintenance, out of order), service cost records, and facility zones.
                                    </p>
                                </div>
                                <span className="text-xs text-yellow-400 font-semibold mt-4 flex items-center gap-1">
                                    View equipment
                                    <svg className="w-3.5 h-3.5 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}><path strokeLinecap="round" strokeLinejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" /></svg>
                                </span>
                            </Link>

                            <Link
                                href={route('admin.audit-logs.index')}
                                className="p-5 rounded-2xl bg-zinc-900 border border-zinc-800 hover:border-yellow-400/60 hover:bg-zinc-850 transition duration-200 flex flex-col justify-between group"
                            >
                                <div>
                                    <div className="text-sm font-bold text-white group-hover:text-yellow-400 transition">Security & Audit Logs</div>
                                    <p className="text-xs text-zinc-400 mt-2 leading-relaxed">
                                        Immutable system event logs for account creations, status changes, and authentication lifecycle.
                                    </p>
                                </div>
                                <span className="text-xs text-yellow-400 font-semibold mt-4 flex items-center gap-1">
                                    Inspect audit trail
                                    <svg className="w-3.5 h-3.5 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}><path strokeLinecap="round" strokeLinejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" /></svg>
                                </span>
                            </Link>
                        </div>
                    </section>
                )}

                {/* Trainer Hub */}
                {user.role === 'trainer' && (
                    <section className="space-y-4">
                        <div className="flex items-center space-x-2">
                            <span className="h-2 w-2 rounded-full bg-yellow-400"></span>
                            <h2 className="text-xs font-bold uppercase tracking-wider text-zinc-400 font-display">
                                Trainer Coaching Workspace
                            </h2>
                        </div>

                        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                            <Link
                                href={route('trainer.clients.index')}
                                className="p-5 rounded-2xl bg-zinc-900 border border-zinc-800 hover:border-yellow-400/60 hover:bg-zinc-850 transition duration-200 flex flex-col justify-between group"
                            >
                                <div>
                                    <div className="text-sm font-bold text-white group-hover:text-yellow-400 transition">Assigned Clients</div>
                                    <p className="text-xs text-zinc-400 mt-2 leading-relaxed">
                                        View assigned client profiles, private coaching notes, health conditions, and client fitness logs.
                                    </p>
                                </div>
                                <span className="text-xs text-yellow-400 font-semibold mt-4 flex items-center gap-1">
                                    Open client hub
                                    <svg className="w-3.5 h-3.5 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}><path strokeLinecap="round" strokeLinejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" /></svg>
                                </span>
                            </Link>

                            <Link
                                href={route('trainer.workout-plans.index')}
                                className="p-5 rounded-2xl bg-zinc-900 border border-zinc-800 hover:border-yellow-400/60 hover:bg-zinc-850 transition duration-200 flex flex-col justify-between group"
                            >
                                <div>
                                    <div className="text-sm font-bold text-white group-hover:text-yellow-400 transition">Workout Plan Builder</div>
                                    <p className="text-xs text-zinc-400 mt-2 leading-relaxed">
                                        Build normalized workout routines with exercises, sets, reps, and rest intervals.
                                    </p>
                                </div>
                                <span className="text-xs text-yellow-400 font-semibold mt-4 flex items-center gap-1">
                                    Build workout plans
                                    <svg className="w-3.5 h-3.5 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}><path strokeLinecap="round" strokeLinejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" /></svg>
                                </span>
                            </Link>

                            <Link
                                href={route('trainer.meal-plans.index')}
                                className="p-5 rounded-2xl bg-zinc-900 border border-zinc-800 hover:border-yellow-400/60 hover:bg-zinc-850 transition duration-200 flex flex-col justify-between group"
                            >
                                <div>
                                    <div className="text-sm font-bold text-white group-hover:text-yellow-400 transition">Meal Plan Builder</div>
                                    <p className="text-xs text-zinc-400 mt-2 leading-relaxed">
                                        Configure calorie targets, protein/carbs/fat targets, and relational meal schedules.
                                    </p>
                                </div>
                                <span className="text-xs text-yellow-400 font-semibold mt-4 flex items-center gap-1">
                                    Build meal plans
                                    <svg className="w-3.5 h-3.5 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}><path strokeLinecap="round" strokeLinejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" /></svg>
                                </span>
                            </Link>

                            <Link
                                href={route('trainer.bookings.index')}
                                className="p-5 rounded-2xl bg-zinc-900 border border-zinc-800 hover:border-yellow-400/60 hover:bg-zinc-850 transition duration-200 flex flex-col justify-between group"
                            >
                                <div>
                                    <div className="text-sm font-bold text-white group-hover:text-yellow-400 transition">Schedule & Bookings</div>
                                    <p className="text-xs text-zinc-400 mt-2 leading-relaxed">
                                        Personal training sessions with two-sided conflict detection preventing double-bookings.
                                    </p>
                                </div>
                                <span className="text-xs text-yellow-400 font-semibold mt-4 flex items-center gap-1">
                                    Manage bookings
                                    <svg className="w-3.5 h-3.5 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}><path strokeLinecap="round" strokeLinejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" /></svg>
                                </span>
                            </Link>
                        </div>
                    </section>
                )}

                {/* Client Portal */}
                {user.role === 'client' && (
                    <section className="space-y-4">
                        <div className="flex items-center space-x-2">
                            <span className="h-2 w-2 rounded-full bg-yellow-400"></span>
                            <h2 className="text-xs font-bold uppercase tracking-wider text-zinc-400 font-display">
                                Member Workspace & Services
                            </h2>
                        </div>

                        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            <Link
                                href={route('client.qr-pass')}
                                className="p-5 rounded-2xl bg-zinc-900 border border-zinc-800 hover:border-yellow-400/60 hover:bg-zinc-850 transition duration-200 flex flex-col justify-between group"
                            >
                                <div>
                                    <div className="text-sm font-bold text-white group-hover:text-yellow-400 transition">Digital QR Pass</div>
                                    <p className="text-xs text-zinc-400 mt-2 leading-relaxed">
                                        Access the gym via your unique 64-character turnstile pass with anti-cooldown validation.
                                    </p>
                                </div>
                                <span className="text-xs text-yellow-400 font-semibold mt-4 flex items-center gap-1">
                                    View pass
                                    <svg className="w-3.5 h-3.5 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}><path strokeLinecap="round" strokeLinejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" /></svg>
                                </span>
                            </Link>

                            <Link
                                href={route('client.workouts.index')}
                                className="p-5 rounded-2xl bg-zinc-900 border border-zinc-800 hover:border-yellow-400/60 hover:bg-zinc-850 transition duration-200 flex flex-col justify-between group"
                            >
                                <div>
                                    <div className="text-sm font-bold text-white group-hover:text-yellow-400 transition">My Workouts</div>
                                    <p className="text-xs text-zinc-400 mt-2 leading-relaxed">
                                        Assigned training plans, exercise instructions, prescribed sets, and rep targets.
                                    </p>
                                </div>
                                <span className="text-xs text-yellow-400 font-semibold mt-4 flex items-center gap-1">
                                    View workouts
                                    <svg className="w-3.5 h-3.5 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}><path strokeLinecap="round" strokeLinejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" /></svg>
                                </span>
                            </Link>

                            <Link
                                href={route('client.progress.index')}
                                className="p-5 rounded-2xl bg-zinc-900 border border-zinc-800 hover:border-yellow-400/60 hover:bg-zinc-850 transition duration-200 flex flex-col justify-between group"
                            >
                                <div>
                                    <div className="text-sm font-bold text-white group-hover:text-yellow-400 transition">Progress Logs</div>
                                    <p className="text-xs text-zinc-400 mt-2 leading-relaxed">
                                        Log completed workouts, track meal nutrition calories, and record body measurements.
                                    </p>
                                </div>
                                <span className="text-xs text-yellow-400 font-semibold mt-4 flex items-center gap-1">
                                    Record progress
                                    <svg className="w-3.5 h-3.5 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}><path strokeLinecap="round" strokeLinejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" /></svg>
                                </span>
                            </Link>

                            <Link
                                href={route('client.bookings.index')}
                                className="p-5 rounded-2xl bg-zinc-900 border border-zinc-800 hover:border-yellow-400/60 hover:bg-zinc-850 transition duration-200 flex flex-col justify-between group"
                            >
                                <div>
                                    <div className="text-sm font-bold text-white group-hover:text-yellow-400 transition">Book Coaching</div>
                                    <p className="text-xs text-zinc-400 mt-2 leading-relaxed">
                                        Browse trainer live calendar availability and schedule 1-on-1 personal training sessions.
                                    </p>
                                </div>
                                <span className="text-xs text-yellow-400 font-semibold mt-4 flex items-center gap-1">
                                    Schedule session
                                    <svg className="w-3.5 h-3.5 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}><path strokeLinecap="round" strokeLinejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" /></svg>
                                </span>
                            </Link>

                            <Link
                                href={route('chat.index')}
                                className="p-5 rounded-2xl bg-zinc-900 border border-zinc-800 hover:border-yellow-400/60 hover:bg-zinc-850 transition duration-200 flex flex-col justify-between group"
                            >
                                <div>
                                    <div className="text-sm font-bold text-white group-hover:text-yellow-400 transition">Coach Messaging</div>
                                    <p className="text-xs text-zinc-400 mt-2 leading-relaxed">
                                        Direct 1-on-1 chat with your coach with private photo/attachment sharing.
                                    </p>
                                </div>
                                <span className="text-xs text-yellow-400 font-semibold mt-4 flex items-center gap-1">
                                    Open messages
                                    <svg className="w-3.5 h-3.5 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}><path strokeLinecap="round" strokeLinejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" /></svg>
                                </span>
                            </Link>
                        </div>
                    </section>
                )}
            </div>
        </AuthenticatedLayout>
    );
}
