import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import InputError from '@/Components/InputError';
import InputLabel from '@/Components/InputLabel';
import TextInput from '@/Components/TextInput';
import { Head, Link, useForm } from '@inertiajs/react';

export default function Create({ trainers }) {
    const { data, setData, post, processing, errors } = useForm({
        name: '',
        email: '',
        password: '',
        role: 'client',
        status: 'active',
        phone: '',
        membership_type: 'monthly',
        membership_status: 'active',
        membership_expires_at: '',
        assigned_trainer_id: '',
        emergency_contact_name: '',
        emergency_contact_phone: '',
        health_conditions: '',
        notes: '',
        specialization: '',
        bio: '',
    });

    const submit = (e) => {
        e.preventDefault();
        post(route('admin.users.store'));
    };

    return (
        <AuthenticatedLayout
            header={
                <div className="flex items-center justify-between">
                    <div>
                        <h1 className="text-2xl font-black text-white tracking-tight font-display uppercase">
                            Create New User Account
                        </h1>
                        <p className="text-xs text-zinc-400 mt-1">Register administrative staff, certified personal trainers, or gym members</p>
                    </div>
                    <Link
                        href={route('admin.users.index')}
                        className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-zinc-900 border border-zinc-800 text-xs font-semibold text-zinc-300 hover:text-white hover:bg-zinc-800 transition"
                    >
                        <svg className="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}><path strokeLinecap="round" strokeLinejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>
                        <span>Back to Users</span>
                    </Link>
                </div>
            }
        >
            <Head title="Create User" />

            <div className="max-w-4xl mx-auto animate-fade-in-up">
                <form onSubmit={submit} className="bg-zinc-900 p-6 sm:p-8 rounded-2xl border border-zinc-800 shadow-xl space-y-6">
                    <header className="border-b border-zinc-800 pb-3">
                        <h2 className="text-sm font-bold text-white uppercase tracking-wider font-display">Account Credentials & Role</h2>
                    </header>

                    <div className="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <div>
                            <InputLabel htmlFor="name" value="Full Name *" className="text-xs font-semibold text-zinc-300 mb-1" />
                            <TextInput
                                id="name"
                                type="text"
                                value={data.name}
                                className="w-full text-sm"
                                onChange={(e) => setData('name', e.target.value)}
                                required
                            />
                            <InputError message={errors.name} className="mt-1 text-xs text-red-400" />
                        </div>

                        <div>
                            <InputLabel htmlFor="email" value="Email Address *" className="text-xs font-semibold text-zinc-300 mb-1" />
                            <TextInput
                                id="email"
                                type="email"
                                value={data.email}
                                className="w-full text-sm"
                                onChange={(e) => setData('email', e.target.value)}
                                required
                            />
                            <InputError message={errors.email} className="mt-1 text-xs text-red-400" />
                        </div>

                        <div>
                            <InputLabel htmlFor="password" value="Password *" className="text-xs font-semibold text-zinc-300 mb-1" />
                            <TextInput
                                id="password"
                                type="password"
                                value={data.password}
                                className="w-full text-sm"
                                onChange={(e) => setData('password', e.target.value)}
                                required
                            />
                            <InputError message={errors.password} className="mt-1 text-xs text-red-400" />
                        </div>

                        <div>
                            <InputLabel htmlFor="phone" value="Phone Number" className="text-xs font-semibold text-zinc-300 mb-1" />
                            <TextInput
                                id="phone"
                                type="text"
                                value={data.phone}
                                className="w-full text-sm"
                                onChange={(e) => setData('phone', e.target.value)}
                            />
                            <InputError message={errors.phone} className="mt-1 text-xs text-red-400" />
                        </div>

                        <div>
                            <InputLabel htmlFor="role" value="Role *" className="text-xs font-semibold text-zinc-300 mb-1" />
                            <select
                                id="role"
                                value={data.role}
                                onChange={(e) => setData('role', e.target.value)}
                                className="w-full bg-zinc-950 border border-zinc-700 text-white rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500"
                            >
                                <option value="client">Client (Gym Member)</option>
                                <option value="trainer">Trainer (Personal Coach)</option>
                                <option value="admin">Admin (System Administrator)</option>
                            </select>
                            <InputError message={errors.role} className="mt-1 text-xs text-red-400" />
                        </div>

                        <div>
                            <InputLabel htmlFor="status" value="Account Status *" className="text-xs font-semibold text-zinc-300 mb-1" />
                            <select
                                id="status"
                                value={data.status}
                                onChange={(e) => setData('status', e.target.value)}
                                className="w-full bg-zinc-950 border border-zinc-700 text-white rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500"
                            >
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="suspended">Suspended</option>
                            </select>
                            <InputError message={errors.status} className="mt-1 text-xs text-red-400" />
                        </div>
                    </div>

                    {/* Client specific section */}
                    {data.role === 'client' && (
                        <div className="border-t border-zinc-800 pt-6 space-y-6">
                            <header className="pb-2">
                                <h3 className="text-sm font-bold text-white uppercase tracking-wider font-display">Client Membership Details</h3>
                            </header>
                            <div className="grid grid-cols-1 gap-6 sm:grid-cols-2">
                                <div>
                                    <InputLabel htmlFor="membership_type" value="Membership Type" className="text-xs font-semibold text-zinc-300 mb-1" />
                                    <select
                                        id="membership_type"
                                        value={data.membership_type}
                                        onChange={(e) => setData('membership_type', e.target.value)}
                                        className="w-full bg-zinc-950 border border-zinc-700 text-white rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500"
                                    >
                                        <option value="monthly">Monthly</option>
                                        <option value="quarterly">Quarterly</option>
                                        <option value="annual">Annual</option>
                                        <option value="session_pass">Session Pass</option>
                                    </select>
                                </div>

                                <div>
                                    <InputLabel htmlFor="membership_status" value="Membership Status" className="text-xs font-semibold text-zinc-300 mb-1" />
                                    <select
                                        id="membership_status"
                                        value={data.membership_status}
                                        onChange={(e) => setData('membership_status', e.target.value)}
                                        className="w-full bg-zinc-950 border border-zinc-700 text-white rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500"
                                    >
                                        <option value="active">Active</option>
                                        <option value="expired">Expired</option>
                                        <option value="none">None</option>
                                    </select>
                                </div>

                                <div>
                                    <InputLabel htmlFor="membership_expires_at" value="Membership Expiry Date" className="text-xs font-semibold text-zinc-300 mb-1" />
                                    <TextInput
                                        id="membership_expires_at"
                                        type="date"
                                        value={data.membership_expires_at}
                                        className="w-full text-sm"
                                        onChange={(e) => setData('membership_expires_at', e.target.value)}
                                    />
                                </div>

                                <div>
                                    <InputLabel htmlFor="assigned_trainer_id" value="Assigned Trainer" className="text-xs font-semibold text-zinc-300 mb-1" />
                                    <select
                                        id="assigned_trainer_id"
                                        value={data.assigned_trainer_id}
                                        onChange={(e) => setData('assigned_trainer_id', e.target.value)}
                                        className="w-full bg-zinc-950 border border-zinc-700 text-white rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500"
                                    >
                                        <option value="">No Trainer Assigned</option>
                                        {trainers.map((t) => (
                                            <option key={t.id} value={t.id}>
                                                {t.name} ({t.specialization || 'General'})
                                            </option>
                                        ))}
                                    </select>
                                </div>
                            </div>
                        </div>
                    )}

                    {/* Trainer specific section */}
                    {data.role === 'trainer' && (
                        <div className="border-t border-zinc-800 pt-6 space-y-6">
                            <header className="pb-2">
                                <h3 className="text-sm font-bold text-white uppercase tracking-wider font-display">Trainer Professional Profile</h3>
                            </header>
                            <div>
                                <InputLabel htmlFor="specialization" value="Specialization" className="text-xs font-semibold text-zinc-300 mb-1" />
                                <TextInput
                                    id="specialization"
                                    type="text"
                                    value={data.specialization}
                                    className="w-full text-sm"
                                    placeholder="e.g. Strength Training, Hypertrophy, HIIT, Powerlifting"
                                    onChange={(e) => setData('specialization', e.target.value)}
                                />
                            </div>
                            <div>
                                <InputLabel htmlFor="bio" value="Biography" className="text-xs font-semibold text-zinc-300 mb-1" />
                                <textarea
                                    id="bio"
                                    rows="3"
                                    value={data.bio}
                                    placeholder="Certifications, coaching background, target demographics..."
                                    className="w-full bg-zinc-950 border border-zinc-700 text-white rounded-xl p-3 text-sm focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 placeholder-zinc-500"
                                    onChange={(e) => setData('bio', e.target.value)}
                                />
                            </div>
                        </div>
                    )}

                    <div className="flex justify-end space-x-3 pt-4 border-t border-zinc-800">
                        <Link
                            href={route('admin.users.index')}
                            className="px-4 py-2.5 text-xs font-semibold text-zinc-400 hover:text-white bg-zinc-800 hover:bg-zinc-700 rounded-xl transition"
                        >
                            Cancel
                        </Link>
                        <button
                            type="submit"
                            disabled={processing}
                            className="px-6 py-2.5 bg-yellow-400 hover:bg-yellow-300 active:scale-[0.98] text-black font-bold text-xs uppercase tracking-wider rounded-xl transition shadow-md shadow-yellow-400/20 disabled:opacity-50 flex items-center gap-2"
                        >
                            {processing ? 'Creating User...' : 'Create User'}
                        </button>
                    </div>
                </form>
            </div>
        </AuthenticatedLayout>
    );
}
