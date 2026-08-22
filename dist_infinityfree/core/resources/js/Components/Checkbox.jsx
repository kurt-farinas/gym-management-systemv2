export default function Checkbox({ className = '', ...props }) {
    return (
        <input
            {...props}
            type="checkbox"
            className={
                'rounded bg-zinc-950 border-zinc-600 text-yellow-400 shadow-sm focus:ring-yellow-500 focus:ring-offset-zinc-950 ' +
                className
            }
        />
    );
}
