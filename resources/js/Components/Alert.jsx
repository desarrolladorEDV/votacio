import { useEffect } from 'react';
import { usePage } from '@inertiajs/react';

export default function Alert() {
    const { flash } = usePage().props;

    useEffect(() => {
        if (flash?.message) {
            const timer = setTimeout(() => {
                flash.message = null;
            }, 5000);
            return () => clearTimeout(timer);
        }
    }, [flash]);

    if (!flash?.message) return null;

    return (
        <div className={`fixed top-4 right-4 p-4 rounded-md text-white 
            ${flash.type === 'success' ? 'bg-green-500' : 'bg-red-500'}`}>
            {flash.message}
        </div>
    );
}