import ApplicationLogo from '@/Components/ApplicationLogo';
import { Link } from '@inertiajs/react';

export default function GuestLayout({ children }) {
    return (
        <div className="flex min-h-screen flex-col items-center justify-center bg-black text-zinc-100 p-4 sm:p-6 selection:bg-yellow-500 selection:text-black">
            <div className="mb-6 flex flex-col items-center text-center">
                <Link href="/" className="flex flex-col items-center space-y-2">
                    <ApplicationLogo className="w-16 h-16 object-contain" />
                    <div>
                        <span className="text-lg font-black tracking-tight text-white uppercase block">
                            Boiyets <span className="text-yellow-400">Fitness Gym</span>
                        </span>
                        <span className="text-[10px] text-red-500 font-bold uppercase tracking-wider">Est. 2024</span>
                    </div>
                </Link>
            </div>

            <div className="w-full max-w-md bg-zinc-950 border border-zinc-800 p-6 sm:p-8 rounded-2xl shadow-2xl">
                {children}
            </div>

            <div className="mt-8 text-center text-xs text-zinc-600">
                Boiyets Fitness Gym Management System
            </div>
        </div>
    );
}
