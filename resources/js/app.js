import './bootstrap';
import {
    AlertCircle,
    ArrowLeft,
    BookOpen,
    CheckCircle2,
    Clock,
    Eye,
    EyeOff,
    Home,
    IdCard,
    Info,
    KeyRound,
    Lock,
    LogIn,
    LogOut,
    Mail,
    MapPin,
    Phone,
    RefreshCw,
    SearchX,
    ServerCrash,
    ShieldCheck,
    User,
    UserPlus,
    X,
    createIcons,
} from 'lucide';

const appIcons = {
    AlertCircle,
    ArrowLeft,
    BookOpen,
    CheckCircle2,
    Clock,
    Eye,
    EyeOff,
    Home,
    IdCard,
    Info,
    KeyRound,
    Lock,
    LogIn,
    LogOut,
    Mail,
    MapPin,
    Phone,
    RefreshCw,
    SearchX,
    ServerCrash,
    ShieldCheck,
    User,
    UserPlus,
    X,
};

export function renderLucideIcons() {
    createIcons({ icons: appIcons });
}

document.addEventListener('DOMContentLoaded', () => {
    renderLucideIcons();
});
