import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, router } from '@inertiajs/react';
import axios from 'axios';
import { useState } from 'react';

export default function Index({ plans, exercises, clients }) {
    const [isCreateOpen, setIsCreateOpen] = useState(false);
    const [title, setTitle] = useState('');
    const [assignedClientId, setAssignedClientId] = useState('');
    const [difficultyLevel, setDifficultyLevel] = useState('intermediate');
    const [daysPerWeek, setDaysPerWeek] = useState(3);
    const [selectedExercises, setSelectedExercises] = useState([
        { exercise_id: exercises[0]?.id || '', day_of_week: 'monday', sets: 3, reps: '10', rest_seconds: 60 },
    ]);

    const addExerciseRow = () => {
        setSelectedExercises([
            ...selectedExercises,
            { exercise_id: exercises[0]?.id || '', day_of_week: 'monday', sets: 3, reps: '10', rest_seconds: 60 },
        ]);
    };

    const updateExerciseRow = (index, field, value) => {
        const updated = [...selectedExercises];
        updated[index][field] = value;
        setSelectedExercises(updated);
    };

    const removeExerciseRow = (index) => {
        if (selectedExercises.length > 1) {
            setSelectedExercises(selectedExercises.filter((_, i) => i !== index));
        }
    };

    const handleCreate = async (e) => {
        e.preventDefault();
        try {
            await axios.post('/api/workout-plans', {
                title,
                assigned_client_id: assignedClientId || null,
                difficulty_level: difficultyLevel,
                days_per_week: parseInt(daysPerWeek),
                exercises: selectedExercises.map((ex, idx) => ({
                    ...ex,
                    sets: parseInt(ex.sets),
                    rest_seconds: parseInt(ex.rest_seconds),
                    order: idx + 1,
                })),
            });
            setIsCreateOpen(false);
            setTitle('');
            router.reload({ preserveScroll: true });
        } catch (err) {
            alert(err.response?.data?.message || 'Failed to create workout plan.');
        }
    };

    return (
        <AuthenticatedLayout
            header={
                <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h1 className="text-xl font-bold text-white tracking-tight font-display">
                            Normalized Workout Plan Builder
                        </h1>
                        <p className="text-xs text-zinc-400 mt-0.5">Relational routine programming with exercise targets</p>
                    </div>
                    <button
                        onClick={() => setIsCreateOpen(!isCreateOpen)}
                        className="px-4 py-2 bg-yellow-400 hover:bg-yellow-300 text-black rounded-lg text-xs font-bold uppercase tracking-wider transition shadow-lg shadow-yellow-400/20"
                    >
                        {isCreateOpen ? 'Cancel' : '+ New Workout Plan'}
                    </button>
                </div>
            }
        >
            <Head title="Workout Plans" />

            <div className="space-y-6">
                {isCreateOpen && (
                    <form onSubmit={handleCreate} className="bg-zinc-900 p-6 sm:p-8 rounded-2xl border border-zinc-800 shadow-xl space-y-6">
                        <h3 className="text-sm font-bold text-white uppercase tracking-wider">Configure New Routine</h3>
                        <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label htmlFor="plan_title" className="block text-xs font-semibold text-zinc-300">Plan Title *</label>
                                <input
                                    id="plan_title"
                                    type="text"
                                    required
                                    value={title}
                                    onChange={(e) => setTitle(e.target.value)}
                                    className="mt-1 block w-full bg-zinc-950 border border-zinc-700 text-white rounded-lg px-3 py-2 text-xs focus:ring-yellow-400 focus:border-yellow-400"
                                    placeholder="e.g. 4-Week Hypertrophy Split"
                                />
                            </div>
                            <div>
                                <label htmlFor="plan_client" className="block text-xs font-semibold text-zinc-300">Assign to Client</label>
                                <select
                                    id="plan_client"
                                    value={assignedClientId}
                                    onChange={(e) => setAssignedClientId(e.target.value)}
                                    className="mt-1 block w-full bg-zinc-950 border border-zinc-700 text-white rounded-lg px-3 py-2 text-xs focus:ring-yellow-400 focus:border-yellow-400"
                                >
                                    <option value="">General Plan (Template)</option>
                                    {clients.map((c) => (
                                        <option key={c.id} value={c.id}>{c.name}</option>
                                    ))}
                                </select>
                            </div>
                            <div>
                                <label htmlFor="plan_diff" className="block text-xs font-semibold text-zinc-300">Difficulty</label>
                                <select
                                    id="plan_diff"
                                    value={difficultyLevel}
                                    onChange={(e) => setDifficultyLevel(e.target.value)}
                                    className="mt-1 block w-full bg-zinc-950 border border-zinc-700 text-white rounded-lg px-3 py-2 text-xs focus:ring-yellow-400 focus:border-yellow-400"
                                >
                                    <option value="beginner">Beginner</option>
                                    <option value="intermediate">Intermediate</option>
                                    <option value="advanced">Advanced</option>
                                </select>
                            </div>
                        </div>

                        {/* Exercises Builder Table */}
                        <div className="border-t border-zinc-800 pt-4 space-y-3">
                            <div className="flex justify-between items-center">
                                <h4 className="text-xs font-bold text-white uppercase tracking-wider">Exercise List</h4>
                                <button
                                    type="button"
                                    onClick={addExerciseRow}
                                    className="text-xs font-bold text-yellow-400 hover:text-yellow-300"
                                >
                                    + Add Exercise Row
                                </button>
                            </div>

                            <div className="space-y-2">
                                {selectedExercises.map((row, idx) => (
                                    <div key={idx} className="flex flex-wrap gap-2 items-center bg-zinc-950 p-3 rounded-xl border border-zinc-800">
                                        <select
                                            value={row.exercise_id}
                                            onChange={(e) => updateExerciseRow(idx, 'exercise_id', e.target.value)}
                                            className="bg-zinc-900 border border-zinc-700 text-white text-xs rounded-lg flex-1 py-1.5 focus:ring-yellow-400"
                                        >
                                            {exercises.map((ex) => (
                                                <option key={ex.id} value={ex.id}>{ex.name} ({ex.muscle_group})</option>
                                            ))}
                                        </select>
                                        <select
                                            value={row.day_of_week}
                                            onChange={(e) => updateExerciseRow(idx, 'day_of_week', e.target.value)}
                                            className="bg-zinc-900 border border-zinc-700 text-white text-xs rounded-lg py-1.5 focus:ring-yellow-400"
                                        >
                                            <option value="monday">Monday</option>
                                            <option value="tuesday">Tuesday</option>
                                            <option value="wednesday">Wednesday</option>
                                            <option value="thursday">Thursday</option>
                                            <option value="friday">Friday</option>
                                            <option value="saturday">Saturday</option>
                                            <option value="sunday">Sunday</option>
                                        </select>
                                        <input
                                            type="number"
                                            min="1"
                                            value={row.sets}
                                            placeholder="Sets"
                                            onChange={(e) => updateExerciseRow(idx, 'sets', e.target.value)}
                                            className="w-16 bg-zinc-900 border border-zinc-700 text-white text-xs rounded-lg py-1.5 focus:ring-yellow-400"
                                        />
                                        <input
                                            type="text"
                                            value={row.reps}
                                            placeholder="Reps"
                                            onChange={(e) => updateExerciseRow(idx, 'reps', e.target.value)}
                                            className="w-20 bg-zinc-900 border border-zinc-700 text-white text-xs rounded-lg py-1.5 focus:ring-yellow-400"
                                        />
                                        <input
                                            type="number"
                                            value={row.rest_seconds}
                                            placeholder="Rest (s)"
                                            onChange={(e) => updateExerciseRow(idx, 'rest_seconds', e.target.value)}
                                            className="w-20 bg-zinc-900 border border-zinc-700 text-white text-xs rounded-lg py-1.5 focus:ring-yellow-400"
                                        />
                                        <button
                                            type="button"
                                            onClick={() => removeExerciseRow(idx)}
                                            className="text-red-400 hover:text-red-300 font-bold px-2"
                                        >
                                            ✕
                                        </button>
                                    </div>
                                ))}
                            </div>
                        </div>

                        <div className="flex justify-end pt-2">
                            <button
                                type="submit"
                                className="px-6 py-2 bg-yellow-400 hover:bg-yellow-300 text-black font-bold text-xs uppercase tracking-wider rounded-lg transition shadow-md shadow-yellow-400/20"
                            >
                                Save Workout Plan
                            </button>
                        </div>
                    </form>
                )}

                {/* Plans Grid */}
                <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {plans.data.length === 0 ? (
                        <div className="col-span-2 bg-zinc-900 p-8 rounded-2xl border border-zinc-800 text-center text-zinc-500 text-xs">
                            No workout plans created yet. Click "+ New Workout Plan" above.
                        </div>
                    ) : (
                        plans.data.map((plan) => (
                            <div key={plan.id} className="bg-zinc-900 p-6 rounded-2xl border border-zinc-800 shadow-xl space-y-4">
                                <div className="flex justify-between items-start">
                                    <div>
                                        <h3 className="font-bold text-base text-white font-display">{plan.title}</h3>
                                        <span className="text-xs text-zinc-400">
                                            Assigned to: <span className="text-zinc-200 font-semibold">{plan.assigned_client ? plan.assigned_client.name : 'Template'}</span>
                                        </span>
                                    </div>
                                    <span className="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-yellow-950 text-yellow-300 border border-yellow-800/80">
                                        {plan.difficulty_level}
                                    </span>
                                </div>
                                <div className="divide-y divide-zinc-800/80 text-xs">
                                    {plan.exercises?.map((ex) => (
                                        <div key={ex.id} className="py-2.5 flex justify-between items-center">
                                            <span className="font-semibold text-zinc-200">{ex.exercise?.name}</span>
                                            <span className="text-zinc-400 capitalize">{ex.day_of_week} • {ex.sets} sets × {ex.reps} ({ex.rest_seconds}s rest)</span>
                                        </div>
                                    ))}
                                </div>
                            </div>
                        ))
                    )}
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
