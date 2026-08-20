import InputError from '@/Components/InputError';
import InputLabel from '@/Components/InputLabel';
import TextInput from '@/Components/TextInput';
import { Transition } from '@headlessui/react';
import { Link, useForm, usePage } from '@inertiajs/react';

export default function UpdateProfileInformation({
    mustVerifyEmail,
    status,
    className = '',
}) {
    const user = usePage().props.auth.user;

    const { data, setData, patch, errors, processing, recentlySuccessful } =
        useForm({
            name: user.name,
            email: user.email,
        });

    const submit = (e) => {
        e.preventDefault();
        patch(route('profile.update'));
    };

    return (
        <section className={className}>
            <header>
                <h2 className="text-base font-bold text-white uppercase tracking-wider font-display">
                    Profile Information
                </h2>

                <p className="mt-1 text-xs text-zinc-400">
                    Update your account name and email address.
                </p>
            </header>

            <form onSubmit={submit} className="mt-6 space-y-4">
                <div>
                    <InputLabel htmlFor="name" value="Name" className="text-xs font-semibold text-zinc-300" />

                    <TextInput
                        id="name"
                        className="mt-1 block w-full bg-zinc-950 border-zinc-700 text-white text-sm rounded-lg focus:border-yellow-400 focus:ring-yellow-400"
                        value={data.name}
                        onChange={(e) => setData('name', e.target.value)}
                        required
                        isFocused
                        autoComplete="name"
                    />

                    <InputError className="mt-1 text-xs text-red-400" message={errors.name} />
                </div>

                <div>
                    <InputLabel htmlFor="email" value="Email" className="text-xs font-semibold text-zinc-300" />

                    <TextInput
                        id="email"
                        type="email"
                        className="mt-1 block w-full bg-zinc-950 border-zinc-700 text-white text-sm rounded-lg focus:border-yellow-400 focus:ring-yellow-400"
                        value={data.email}
                        onChange={(e) => setData('email', e.target.value)}
                        required
                        autoComplete="username"
                    />

                    <InputError className="mt-1 text-xs text-red-400" message={errors.email} />
                </div>

                {mustVerifyEmail && user.email_verified_at === null && (
                    <div>
                        <p className="mt-2 text-xs text-zinc-300">
                            Your email address is unverified.{' '}
                            <Link
                                href={route('verification.send')}
                                method="post"
                                as="button"
                                className="rounded text-xs text-yellow-400 underline hover:text-yellow-300"
                            >
                                Click here to re-send the verification email.
                            </Link>
                        </p>

                        {status === 'verification-link-sent' && (
                            <div className="mt-2 text-xs font-semibold text-emerald-400">
                                A new verification link has been sent to your email address.
                            </div>
                        )}
                    </div>
                )}

                <div className="flex items-center gap-4 pt-2">
                    <button
                        type="submit"
                        disabled={processing}
                        className="px-5 py-2 bg-yellow-400 hover:bg-yellow-300 disabled:opacity-40 text-black font-bold text-xs uppercase tracking-wider rounded-lg transition shadow-md shadow-yellow-400/20"
                    >
                        Save
                    </button>

                    <Transition
                        show={recentlySuccessful}
                        enter="transition ease-in-out"
                        enterFrom="opacity-0"
                        leave="transition ease-in-out"
                        leaveTo="opacity-0"
                    >
                        <p className="text-xs font-semibold text-emerald-400">
                            ✓ Saved.
                        </p>
                    </Transition>
                </div>
            </form>
        </section>
    );
}
