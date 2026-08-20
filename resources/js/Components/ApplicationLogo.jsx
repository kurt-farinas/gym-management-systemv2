export default function ApplicationLogo({ className = 'h-9 w-auto', ...props }) {
    return (
        <img
            src="/images/boiyets-logo.png"
            alt="Boiyets Fitness Gym Logo"
            className={`object-contain rounded-md ${className}`}
            {...props}
        />
    );
}
