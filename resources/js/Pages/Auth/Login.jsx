import Checkbox from '@/Components/Checkbox';
import InputError from '@/Components/InputError';
import InputLabel from '@/Components/InputLabel';
import TextInput from '@/Components/TextInput';
import GuestLayout from '@/Layouts/GuestLayout';
import { Head, Link, useForm } from '@inertiajs/react';

export default function Login({ status, canResetPassword }) {
    const { data, setData, post, processing, errors, reset } = useForm({
        email: '',
        password: '',
        remember: false,
    });

    const submit = (e) => {
        e.preventDefault();
        post(route('login'), {
            onFinish: () => reset('password'),
        });
    };

    const fillCredentials = (email, password = 'password') => {
        setData((prev) => ({
            ...prev,
            email,
            password,
        }));
    };

    return (
        <GuestLayout>
            <Head title="Sign In" />

            <div className="mb-6">
                <h2 className="text-xl font-bold text-white tracking-tight font-display">
                    Sign in to your account
                </h2>
                <p className="text-xs text-zinc-400 mt-1">
                    Enter your email and password to access the portal
                </p>
            </div>

            {status && (
                <div className="mb-4 text-xs font-semibold text-emerald-400 p-3 rounded-lg bg-emerald-950/60 border border-emerald-800">
                    {status}
                </div>
            )}

            {/* Quick Demo Fill Selector */}
            <div className="mb-6 p-3 rounded-xl bg-zinc-900 border border-zinc-800">
                <span className="text-[10px] font-bold uppercase tracking-wider text-zinc-400 block mb-2">
                    Quick Demo Autofill:
                </span>
                <div className="grid grid-cols-3 gap-1.5">
                    <button
                        type="button"
                        onClick={() => fillCredentials('admin@gym.com')}
                        className="px-2 py-1.5 text-[11px] font-semibold rounded bg-zinc-800 hover:bg-zinc-700 text-zinc-200 border border-zinc-700 transition"
                    >
                        Admin
                    </button>
                    <button
                        type="button"
                        onClick={() => fillCredentials('alex@gym.com')}
                        className="px-2 py-1.5 text-[11px] font-semibold rounded bg-zinc-800 hover:bg-zinc-700 text-yellow-400 border border-zinc-700 transition"
                    >
                        Trainer
                    </button>
                    <button
                        type="button"
                        onClick={() => fillCredentials('john@gym.com')}
                        className="px-2 py-1.5 text-[11px] font-semibold rounded bg-zinc-800 hover:bg-zinc-700 text-emerald-400 border border-zinc-700 transition"
                    >
                        Client
                    </button>
                </div>
            </div>

            <form onSubmit={submit} className="space-y-4">
                <div>
                    <InputLabel htmlFor="email" value="Email address" className="text-xs font-semibold text-zinc-300" />
                    <TextInput
                        id="email"
                        type="email"
                        name="email"
                        value={data.email}
                        className="mt-1 block w-full bg-zinc-900 border-zinc-700 text-white text-sm rounded-lg focus:border-yellow-400 focus:ring-yellow-400"
                        autoComplete="username"
                        isFocused={true}
                        onChange={(e) => setData('email', e.target.value)}
                    />
                    <InputError message={errors.email} className="mt-1 text-xs text-red-400" />
                </div>

                <div>
                    <div className="flex items-center justify-between">
                        <InputLabel htmlFor="password" value="Password" className="text-xs font-semibold text-zinc-300" />
                        {canResetPassword && (
                            <Link
                                href={route('password.request')}
                                className="text-[11px] text-zinc-400 hover:text-yellow-400 transition"
                            >
                                Forgot password?
                            </Link>
                        )}
                    </div>

                    <TextInput
                        id="password"
                        type="password"
                        name="password"
                        value={data.password}
                        className="mt-1 block w-full bg-zinc-900 border-zinc-700 text-white text-sm rounded-lg focus:border-yellow-400 focus:ring-yellow-400"
                        autoComplete="current-password"
                        onChange={(e) => setData('password', e.target.value)}
                    />
                    <InputError message={errors.password} className="mt-1 text-xs text-red-400" />
                </div>

                <div className="flex items-center justify-between pt-1">
                    <label className="flex items-center">
                        <Checkbox
                            name="remember"
                            checked={data.remember}
                            className="rounded bg-zinc-900 border-zinc-700 text-yellow-400 focus:ring-yellow-400"
                            onChange={(e) => setData('remember', e.target.checked)}
                        />
                        <span className="ms-2 text-xs text-zinc-400">
                            Remember me
                        </span>
                    </label>
                </div>

                <button
                    type="submit"
                    disabled={processing}
                    className="w-full py-2.5 px-4 rounded-xl bg-yellow-400 hover:bg-yellow-300 disabled:opacity-50 text-black font-bold text-xs uppercase tracking-wider transition shadow-lg shadow-yellow-400/20 mt-4"
                >
                    {processing ? 'Signing in...' : 'Sign In'}
                </button>

                <div className="text-center text-xs text-zinc-500 pt-2">
                    Need a member account?{' '}
                    <Link href={route('register')} className="text-yellow-400 font-semibold hover:underline">
                        Register here
                    </Link>
                </div>
            </form>
        </GuestLayout>
    );
}
