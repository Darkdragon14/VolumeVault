import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

import ar from './locales/ar.json';
import cs from './locales/cs.json';
import de from './locales/de.json';
import en from './locales/en.json';
import es from './locales/es.json';
import fr from './locales/fr.json';
import hu from './locales/hu.json';
import it from './locales/it.json';
import nl from './locales/nl.json';
import ru from './locales/ru.json';

type Locale = 'en' | 'fr' | 'es' | 'it' | 'de' | 'cs' | 'nl' | 'hu' | 'ru' | 'ar';
type Replacements = Record<string, string | number | null | undefined>;
type Catalog = Record<string, string>;

const defaultLocale: Locale = 'en';

export const languageNames: Record<Locale, string> = {
    en: 'English',
    fr: 'Francais',
    es: 'Espanol',
    it: 'Italiano',
    de: 'Deutsch',
    cs: 'Cestina',
    nl: 'Nederlands',
    hu: 'Magyar',
    ru: 'Russian',
    ar: 'Arabic',
};

const translations: Record<Locale, Catalog> = { en, fr, es, it, de, cs, nl, hu, ru, ar };

function interpolate(text: string, replacements: Replacements = {}): string {
    return text.replace(/\{(\w+)\}/g, (_, key: string) => String(replacements[key] ?? `{${key}}`));
}

function resolveLocale(value?: string | null): Locale {
    return Object.prototype.hasOwnProperty.call(translations, value || '') ? value as Locale : defaultLocale;
}

export function useI18n() {
    const page = usePage();
    const locale = computed(() => resolveLocale((page.props.auth as any)?.user?.locale || (page.props.app as any)?.locale));
    const locales = computed(() => ((page.props.app as any)?.locales || Object.keys(translations)) as Locale[]);
    const dateLocale = computed(() => (page.props.auth as any)?.user?.date_locale || (page.props.app as any)?.dateLocale || locale.value);
    const timezone = computed(() => (page.props.app as any)?.timezone || 'UTC');

    const t = (key: string, replacements: Replacements = {}) => {
        const text = translations[locale.value][key] || translations[defaultLocale][key] || key;

        return interpolate(text, replacements);
    };

    // Backend validation messages arrive as plain English strings. Most map
    // directly onto a catalog key; the host-path allowlist message embeds the
    // configured prefixes, so we extract them and translate the template.
    const translateError = (message?: string | null): string => {
        if (!message) {
            return '';
        }

        const allowlist = message.match(/^Host path is outside VOLUMEVAULT_HOST_PATH_ALLOWLIST\. Allowed prefixes: (.+)\.$/);

        if (allowlist) {
            return t('Host path is outside VOLUMEVAULT_HOST_PATH_ALLOWLIST. Allowed prefixes: {prefixes}.', { prefixes: allowlist[1] });
        }

        return t(message);
    };

    const formatDate = (value?: string | null, fallback = 'Never') => value
        ? new Date(value).toLocaleString(dateLocale.value, {
            day: '2-digit',
            hour: '2-digit',
            hour12: false,
            minute: '2-digit',
            month: '2-digit',
            second: '2-digit',
            timeZone: timezone.value,
            timeZoneName: 'short',
            year: 'numeric',
        })
        : t(fallback);

    return { t, translateError, locale, locales, dateLocale, languageNames, formatDate, timezone };
}
