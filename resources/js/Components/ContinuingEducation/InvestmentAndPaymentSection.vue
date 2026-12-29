<script setup>
import AnimatedSectionHeading from '../UI/AnimatedSectionHeading.vue';
import GeometricBackgroundPatterns from '../UI/GeometricBackgroundPatterns.vue';
import ViewportReveal from '../UI/ViewportReveal.vue';

defineProps({
    investment: { type: Object, required: true },
    contact: { type: Object, required: true },
});
</script>

<template>
    <section
        id="costos-y-pagos"
        class="pec-investment-section relative scroll-mt-24 py-16 sm:py-20 lg:py-24"
        aria-labelledby="pec-investment-title"
    >
        <GeometricBackgroundPatterns />

        <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6">
            <ViewportReveal class="max-w-3xl">
                <p class="text-xs font-bold tracking-[0.18em] uppercase text-muted-text">
                    {{ investment.eyebrow }}
                </p>
                <AnimatedSectionHeading
                    id="pec-investment-title"
                    :title="investment.title"
                    underline-color="#DC2626"
                    class="mt-2 font-display text-3xl font-extrabold tracking-tight text-main sm:text-4xl"
                />
                <p class="mt-4 text-justify text-base leading-relaxed text-slate-600">
                    {{ investment.description }}
                </p>
            </ViewportReveal>

            <div class="mt-10 grid items-start gap-8 lg:grid-cols-12">
                <!-- Columna izquierda: Tarifario oficial -->
                <ViewportReveal class="lg:col-span-5" :delay="50">
                    <div class="overflow-hidden rounded-md border border-slate-200 bg-white shadow-sm">
                        <div class="border-b border-slate-200 bg-primary px-5 py-4 text-white">
                            <p class="text-[11px] font-bold tracking-[0.16em] uppercase text-white/80">
                                Costos e Inversión
                            </p>
                            <h3 class="mt-0.5 font-display text-lg font-bold">
                                Tarifas oficiales PEC
                            </h3>
                        </div>

                        <ul class="divide-y divide-slate-200/80">
                            <li
                                v-for="fee in investment.fees"
                                :key="fee.category"
                                class="flex items-center justify-between gap-4 px-5 py-4 transition hover:bg-slate-50/70"
                            >
                                <div>
                                    <p class="font-display text-sm font-bold text-slate-900">
                                        {{ fee.category }}
                                    </p>
                                    <p class="mt-0.5 text-xs text-muted-text">
                                        {{ fee.note }}
                                    </p>
                                </div>
                                <span class="shrink-0 rounded-md bg-primary-soft px-3 py-1.5 font-display text-base font-extrabold text-primary">
                                    {{ fee.amount }}
                                </span>
                            </li>
                        </ul>

                        <div class="border-t border-slate-200 bg-slate-50 px-5 py-3.5 text-xs leading-relaxed text-slate-600">
                            <p>
                                Incluye inscripción, derecho de enseñanza y <strong class="font-semibold text-slate-800">certificación 100 % digital</strong>.
                            </p>
                            <p class="mt-1 text-slate-500">
                                {{ investment.fee_footnote }}
                            </p>
                        </div>
                    </div>
                </ViewportReveal>

                <!-- Columna derecha: Canales de pago + Paso final en plataforma -->
                <ViewportReveal class="space-y-5 lg:col-span-7" :delay="110">
                    <div class="grid gap-5 sm:grid-cols-2">
                        <!-- Canal 1: Banco de la Nación y Págalo.pe -->
                        <article class="flex flex-col rounded-md border border-slate-200 bg-white p-5 shadow-sm">
                            <div class="flex h-14 items-center border-b border-slate-100 pb-3.5">
                                <img
                                    src="/images/payments/metodos_de_pago.png"
                                    alt="Págalo.pe y Banco de la Nación"
                                    class="max-h-11 w-auto object-contain"
                                    loading="lazy"
                                />
                            </div>

                            <div class="mt-4 flex flex-1 flex-col">
                                <div class="flex items-center justify-between gap-2">
                                    <h3 class="font-display text-base font-bold text-slate-900">
                                        Banco de la Nación / Págalo.pe
                                    </h3>
                                </div>
                                <span class="mt-2 inline-flex w-fit rounded-md bg-primary-soft px-2.5 py-1 font-display text-xs font-extrabold tracking-wide text-primary">
                                    Código de pago: 0171
                                </span>
                                <ul class="mt-3 space-y-1.5 text-xs leading-relaxed text-slate-600 sm:text-[13px]">
                                    <li>• Pago en ventanilla indicando el código <strong>0171</strong> o en línea vía <strong>Págalo.pe</strong>.</li>
                                    <li>• Comisión adicional en ventanilla: S/ 1.00.</li>
                                </ul>
                            </div>
                        </article>

                        <!-- Canal 2: Caja Posgrado (Logo EPG + texto) -->
                        <article class="flex flex-col rounded-md border border-slate-200 bg-white p-5 shadow-sm">
                            <div class="flex h-14 items-center gap-3 border-b border-slate-100 pb-3.5">
                                <img
                                    src="/images/logo.png"
                                    alt="Logo Escuela de Posgrado UNA Puno"
                                    class="h-10 w-auto shrink-0 object-contain"
                                    loading="lazy"
                                />
                                <div class="leading-tight">
                                    <p class="font-display text-base font-extrabold tracking-tight text-primary">
                                        Caja Posgrado
                                    </p>
                                    <p class="text-[11px] font-semibold tracking-wider uppercase text-muted-text">
                                        EPG · UNA Puno
                                    </p>
                                </div>
                            </div>

                            <div class="mt-4 flex flex-1 flex-col">
                                <h3 class="font-display text-base font-bold text-slate-900">
                                    Pago presencial en Caja EPG
                                </h3>
                                <span class="mt-2 inline-flex w-fit rounded-md bg-primary-soft px-2.5 py-1 font-display text-xs font-extrabold tracking-wide text-primary">
                                    8:00 a.m. – 5:00 p.m.
                                </span>
                                <ul class="mt-3 space-y-1.5 text-xs leading-relaxed text-slate-600 sm:text-[13px]">
                                    <li>• Escuela de Posgrado — Segundo piso.</li>
                                    <li>• Ciudad Universitaria, Av. Floral Nº 1455, Puno.</li>
                                </ul>
                            </div>
                        </article>
                    </div>

                    <!-- Paso final: Registro en Plataforma PEC tras el pago + consultas -->
                    <div class="pec-platform-wrapper relative pr-1.5 pb-1.5">
                        <div class="pec-platform-backdrop" aria-hidden="true" />

                        <div class="relative z-10 rounded-md border border-slate-200 bg-white p-6 shadow-sm">
                            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                                <div class="max-w-lg">
                                    <p class="text-[11px] font-bold tracking-[0.16em] uppercase text-muted-text">
                                        Una vez realizado el pago
                                    </p>
                                    <h3 class="mt-1 font-display text-lg font-bold leading-snug text-main">
                                        Registra tu inscripción en la Plataforma de Cursos PEC
                                    </h3>
                                    <p class="mt-1.5 text-xs leading-relaxed text-slate-600 sm:text-sm">
                                        Sube tu comprobante de pago para validar tu vacante y acceder a las sesiones y certificación digital.
                                    </p>
                                </div>

                                <a
                                    :href="contact.support.platform_url"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex h-11 shrink-0 items-center justify-center gap-2 rounded-md bg-primary px-4 text-sm font-semibold text-white transition hover:bg-primary-dark"
                                >
                                    <span>Ir a la plataforma</span>
                                    <span aria-hidden="true">↗</span>
                                </a>
                            </div>

                            <div class="mt-5 flex flex-wrap items-center gap-x-5 gap-y-2 border-t border-slate-200 pt-3.5 text-xs text-slate-600">
                                <span class="font-bold tracking-wider uppercase text-muted-text">
                                    Consultas PEC:
                                </span>
                                <a
                                    :href="`tel:${contact.academic.phone.replace(/\s+/g, '')}`"
                                    class="font-semibold text-main underline-offset-4 transition hover:text-primary hover:underline"
                                >
                                    {{ contact.academic.phone }}
                                </a>
                                <a
                                    :href="`mailto:${contact.academic.email}`"
                                    class="font-semibold text-main underline-offset-4 transition hover:text-primary hover:underline"
                                >
                                    {{ contact.academic.email }}
                                </a>
                                <a
                                    :href="`mailto:${contact.support.email}`"
                                    class="font-medium text-slate-600 underline-offset-4 transition hover:text-primary hover:underline"
                                >
                                    Soporte: {{ contact.support.email }}
                                </a>
                            </div>
                        </div>
                    </div>
                </ViewportReveal>
            </div>
        </div>
    </section>
</template>

<style scoped>
.pec-investment-section {
    background-color: var(--color-primary-soft);
    transition: background-color 0.25s ease;
}

.pec-platform-backdrop {
    position: absolute;
    inset: 6px -6px -6px 6px;
    z-index: 0;
    border-radius: 6px;
    background-color: var(--history-tab-bg);
    transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), background-color 0.25s ease;
}

.pec-platform-wrapper:hover .pec-platform-backdrop {
    transform: translate(3px, 3px);
}
</style>
