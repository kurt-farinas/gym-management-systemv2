import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head } from '@inertiajs/react';

export default function Workouts({ workoutPlans = [], mealPlans = [] }) {
    return (
        <AuthenticatedLayout
            header={
                <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h1 className="text-xl font-bold text-white tracking-tight font-display">
                            My Workout & Nutrition Routines
                        </h1>
                        <p className="text-xs text-zinc-400 mt-0.5">Personalized plans customized by your trainer</p>
                    </div>
                </div>
            }
        >
            <Head title="My Workouts & Nutrition" />

            <div className="space-y-8">
                {/* Workout Plans */}
                <div className="space-y-4">
                    <h2 className="text-xs font-bold uppercase tracking-wider text-yellow-400">Assigned Training Routines</h2>
                    {workoutPlans.length === 0 ? (
                        <div className="bg-zinc-900 p-8 rounded-2xl border border-zinc-800 text-center text-xs text-zinc-500">
                            No workout plans currently assigned by your trainer.
                        </div>
                    ) : (
                        <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                            {workoutPlans.map((plan) => (
                                <div key={plan.id} className="bg-zinc-900 p-6 rounded-2xl border border-zinc-800 shadow-xl space-y-4">
                                    <div className="flex justify-between items-start">
                                        <div>
                                            <h3 className="font-bold text-white text-base font-display">{plan.title}</h3>
                                            <span className="text-xs text-zinc-400">Coach: {plan.created_by?.name}</span>
                                        </div>
                                        <span className="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-yellow-950 text-yellow-300 border border-yellow-800/80">
                                            {plan.difficulty_level}
                                        </span>
                                    </div>
                                    <div className="divide-y divide-zinc-800/80 text-xs">
                                        {plan.exercises?.map((ex) => (
                                            <div key={ex.id} className="py-2.5 flex justify-between items-center">
                                                <div>
                                                    <span className="font-semibold text-zinc-200 block">{ex.exercise?.name}</span>
                                                    <span className="text-[11px] text-zinc-500 capitalize">{ex.day_of_week}</span>
                                                </div>
                                                <span className="text-yellow-400 font-bold font-mono">{ex.sets} sets × {ex.reps}</span>
                                            </div>
                                        ))}
                                    </div>
                                </div>
                            ))}
                        </div>
                    )}
                </div>

                {/* Meal Plans */}
                <div className="space-y-4">
                    <h2 className="text-xs font-bold uppercase tracking-wider text-emerald-400">Assigned Nutrition Plans</h2>
                    {mealPlans.length === 0 ? (
                        <div className="bg-zinc-900 p-8 rounded-2xl border border-zinc-800 text-center text-xs text-zinc-500">
                            No meal plans currently assigned by your trainer.
                        </div>
                    ) : (
                        <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                            {mealPlans.map((plan) => (
                                <div key={plan.id} className="bg-zinc-900 p-6 rounded-2xl border border-zinc-800 shadow-xl space-y-4">
                                    <div className="flex justify-between items-start">
                                        <div>
                                            <h3 className="font-bold text-white text-base font-display">{plan.title}</h3>
                                            <span className="text-xs text-zinc-400">Coach: {plan.created_by?.name}</span>
                                        </div>
                                        <span className="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-emerald-950 text-emerald-300 border border-emerald-800/80">
                                            {plan.target_daily_calories} kcal/day
                                        </span>
                                    </div>
                                    <div className="divide-y divide-zinc-800/80 text-xs">
                                        {plan.items?.map((item) => (
                                            <div key={item.id} className="py-2.5 flex justify-between items-center">
                                                <div>
                                                    <span className="font-semibold text-zinc-200 block">{item.meal?.name}</span>
                                                    <span className="text-[11px] text-zinc-500 capitalize">{item.day_of_week} • {item.meal_time?.replace('_', ' ') ?? 'any time'}</span>
                                                </div>
                                                <span className="text-emerald-400 font-bold font-mono">×{item.portion_multiplier} portion</span>
                                            </div>
                                        ))}
                                    </div>
                                </div>
                            ))}
                        </div>
                    )}
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
