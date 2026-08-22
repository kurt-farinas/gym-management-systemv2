import InputError from '@/Components/InputError';
import InputLabel from '@/Components/InputLabel';
import TextInput from '@/Components/TextInput';
import GuestLayout from '@/Layouts/GuestLayout';
import { Head, Link, useForm } from '@inertiajs/react';

export default function Register() {
    const { data, setData, post, processing, errors, reset } = useForm({
        name: '',
        email: '',
        password: '',
        password_confirmation: '',
    });

    const submit = (e) => {
        e.preventDefault();

        post(route('register'), {
            onFinish: () => reset('password', 'password_confirmation'),
        });
    };

    return (
        <GuestLayout>
            <Head title="Create Member Account" />

            <div className="mb-6">
                <h2 className="text-xl font-bold text-white tracking-tight font-display">
                    Member Registration
                </h2>
                <p className="text-xs text-zinc-400 mt-1">
                    Create your Boiyets Fitness Gym account to get your digital QR pass
                </p>
            </div>

            <form onSubmit={submit} className="space-y-4">
                <div>
                    <InputLabel htmlFor="name" value="Full Name" className="text-xs font-semibold text-zinc-300" />

                    <TextInput
                        id="name"
                        name="name"
                        value={data.name}
                        className="mt-1 block w-full bg-zinc-900 border-zinc-700 text-white text-sm rounded-lg focus:border-yellow-400 focus:ring-yellow-400"
                        autoComplete="name"
                        isFocused={true}
                        onChange={(e) => setData('name', e.target.value)}
                        required
                    />

                    <InputError message={errors.name} className="mt-1 text-xs text-red-400" />
                </div>

                <div>
                    <InputLabel htmlFor="email" value="Email address" className="text-xs font-semibold text-zinc-300" />

                    <TextInput
                        id="email"
                        type="email"
                        name="email"
                        value={data.email}
                        className="mt-1 block w-full bg-zinc-900 border-zinc-700 text-white text-sm rounded-lg focus:border-yellow-400 focus:ring-yellow-400"
                        autoComplete="username"
                        onChange={(e) => setData('email', e.target.value)}
                        required
                    />

                    <InputError message={errors.email} className="mt-1 text-xs text-red-400" />
                </div>

                <div>
                    <InputLabel htmlFor="password" value="Password" className="text-xs font-semibold text-zinc-300" />

                    <TextInput
                        id="password"
                        type="password"
                        name="password"
                        value={data.password}
                        className="mt-1 block w-full bg-zinc-900 border-zinc-700 text-white text-sm rounded-lg focus:border-yellow-400 focus:ring-yellow-400"
                        autoComplete="new-password"
                        onChange={(e) => setData('password', e.target.value)}
                        required
                    />

                    <InputError message={errors.password} className="mt-1 text-xs text-red-400" />
                </div>

                <div>
                    <InputLabel
                        htmlFor="password_confirmation"
                        value="Confirm Password"
                        className="text-xs font-semibold text-zinc-300"
                    />

                    <TextInput
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        value={data.password_confirmation}
                        className="mt-1 block w-full bg-zinc-900 border-zinc-700 text-white text-sm rounded-lg focus:border-yellow-400 focus:ring-yellow-400"
                        autoComplete="new-password"
                        onChange={(e) =>
                            setData('password_confirmation', e.target.value)
                        }
                        required
                    />

                    <InputError
                        message={errors.password_confirmation}
                        className="mt-1 text-xs text-red-400"
                    />
                </div>

                <button
                    type="submit"
                    disabled={processing}
                    className="w-full py-2.5 px-4 rounded-xl bg-yellow-400 hover:bg-yellow-300 disabled:opacity-50 text-black font-bold text-xs uppercase tracking-wider transition shadow-lg shadow-yellow-400/20 mt-4"
                >
                    {processing ? 'Creating account...' : 'Create Account'}
                </button>

                <div className="text-center text-xs text-zinc-500 pt-2">
                    Already registered?{' '}
                    <Link
                        href={route('login')}
                        className="text-yellow-400 font-semibold hover:underline"
                    >
                        Sign in here
                    </Link>
                </div>
            </form>
        </GuestLayout>
    );
}
