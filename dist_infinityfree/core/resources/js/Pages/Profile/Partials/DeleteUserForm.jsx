import InputError from '@/Components/InputError';
import InputLabel from '@/Components/InputLabel';
import Modal from '@/Components/Modal';
import TextInput from '@/Components/TextInput';
import { useForm } from '@inertiajs/react';
import { useRef, useState } from 'react';

export default function DeleteUserForm({ className = '' }) {
    const [confirmingUserDeletion, setConfirmingUserDeletion] = useState(false);
    const passwordInput = useRef();

    const {
        data,
        setData,
        delete: destroy,
        processing,
        reset,
        errors,
        clearErrors,
    } = useForm({
        password: '',
    });

    const confirmUserDeletion = () => {
        setConfirmingUserDeletion(true);
    };

    const deleteUser = (e) => {
        e.preventDefault();

        destroy(route('profile.destroy'), {
            preserveScroll: true,
            onSuccess: () => closeModal(),
            onError: () => passwordInput.current.focus(),
            onFinish: () => reset(),
        });
    };

    const closeModal = () => {
        setConfirmingUserDeletion(false);
        clearErrors();
        reset();
    };

    return (
        <section className={`space-y-6 ${className}`}>
            <header>
                <h2 className="text-base font-bold text-red-400 uppercase tracking-wider font-display">
                    Delete Account
                </h2>

                <p className="mt-1 text-xs text-zinc-400">
                    Once your account is deleted, all associated resources and personal progress data will be permanently removed.
                </p>
            </header>

            <button
                type="button"
                onClick={confirmUserDeletion}
                className="px-4 py-2 bg-red-600 hover:bg-red-500 text-white font-bold text-xs uppercase tracking-wider rounded-lg transition shadow-md shadow-red-600/20"
            >
                Delete Account
            </button>

            <Modal show={confirmingUserDeletion} onClose={closeModal}>
                <form onSubmit={deleteUser} className="p-6 bg-zinc-950 text-zinc-100 border border-zinc-800 rounded-2xl">
                    <h2 className="text-lg font-bold text-white font-display">
                        Are you sure you want to delete your account?
                    </h2>

                    <p className="mt-2 text-xs text-zinc-400">
                        Please enter your password to confirm permanent account deletion.
                    </p>

                    <div className="mt-4">
                        <InputLabel
                            htmlFor="password"
                            value="Password"
                            className="sr-only"
                        />

                        <TextInput
                            id="password"
                            type="password"
                            name="password"
                            ref={passwordInput}
                            value={data.password}
                            onChange={(e) =>
                                setData('password', e.target.value)
                            }
                            className="mt-1 block w-full bg-zinc-900 border-zinc-700 text-white text-sm rounded-lg focus:border-red-400 focus:ring-red-400"
                            isFocused
                            placeholder="Confirm with your password"
                        />

                        <InputError
                            message={errors.password}
                            className="mt-1 text-xs text-red-400"
                        />
                    </div>

                    <div className="mt-6 flex justify-end space-x-3">
                        <button
                            type="button"
                            onClick={closeModal}
                            className="px-4 py-2 text-xs font-semibold text-zinc-400 hover:text-white bg-zinc-900 rounded-lg transition"
                        >
                            Cancel
                        </button>

                        <button
                            type="submit"
                            disabled={processing}
                            className="px-5 py-2 bg-red-600 hover:bg-red-500 disabled:opacity-40 text-white font-bold text-xs uppercase tracking-wider rounded-lg transition"
                        >
                            Confirm Deletion
                        </button>
                    </div>
                </form>
            </Modal>
        </section>
    );
}
