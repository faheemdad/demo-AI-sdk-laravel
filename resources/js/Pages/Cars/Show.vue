<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    car: {
        type: Object,
        required: true,
    },
});

const page = usePage();
const flashSuccess = computed(() => page.props.flash?.success ?? '');

const formatText = (value) =>
    value && String(value).trim() !== '' ? value : 'N/A';

const formatCurrency = (value) => {
    if (value === null || value === '') {
        return 'N/A';
    }

    const amount = Number(value);

    if (Number.isNaN(amount)) {
        return 'N/A';
    }

    return new Intl.NumberFormat(undefined, {
        style: 'currency',
        currency: 'USD',
        maximumFractionDigits: 2,
    }).format(amount);
};

const deleteCar = () => {
    router.delete(route('cars.destroy', props.car.id), {
        onBefore: () => window.confirm('Delete this car record?'),
    });
};
</script>

<template>
    <Head :title="`${car.make} ${car.model}`" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    {{ car.make }} {{ car.model }}
                </h2>

                <div class="flex items-center gap-2">
                    <Link
                        :href="route('cars.index')"
                        class="inline-flex items-center rounded-md border border-gray-300 bg-white px-3 py-2 text-xs font-semibold uppercase tracking-widest text-gray-700 shadow-sm transition hover:bg-gray-50"
                    >
                        Back
                    </Link>
                    <Link
                        :href="route('cars.edit', car.id)"
                        class="inline-flex items-center rounded-md border border-transparent bg-indigo-600 px-3 py-2 text-xs font-semibold uppercase tracking-widest text-white shadow-sm transition hover:bg-indigo-500"
                    >
                        Edit
                    </Link>
                    <button
                        type="button"
                        class="inline-flex items-center rounded-md border border-transparent bg-red-600 px-3 py-2 text-xs font-semibold uppercase tracking-widest text-white shadow-sm transition hover:bg-red-500"
                        @click="deleteCar"
                    >
                        Delete
                    </button>
                </div>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-5xl space-y-4 px-4 sm:px-6 lg:px-8">
                <div
                    v-if="flashSuccess"
                    class="rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700"
                >
                    {{ flashSuccess }}
                </div>

                <section
                    class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm"
                >
                    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Make
                            </p>
                            <p class="mt-1 text-sm text-gray-900">{{ formatText(car.make) }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Model
                            </p>
                            <p class="mt-1 text-sm text-gray-900">{{ formatText(car.model) }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Year
                            </p>
                            <p class="mt-1 text-sm text-gray-900">{{ formatText(car.year) }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Color
                            </p>
                            <p class="mt-1 text-sm text-gray-900">{{ formatText(car.color) }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Registration Number
                            </p>
                            <p class="mt-1 text-sm text-gray-900">
                                {{ formatText(car.registration_number) }}
                            </p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">
                                VIN
                            </p>
                            <p class="mt-1 text-sm text-gray-900">{{ formatText(car.vin) }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Mileage
                            </p>
                            <p class="mt-1 text-sm text-gray-900">{{ formatText(car.mileage) }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Price
                            </p>
                            <p class="mt-1 text-sm text-gray-900">{{ formatCurrency(car.price) }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Fuel Type
                            </p>
                            <p class="mt-1 text-sm text-gray-900">{{ formatText(car.fuel_type) }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Transmission
                            </p>
                            <p class="mt-1 text-sm text-gray-900">
                                {{ formatText(car.transmission) }}
                            </p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Last Updated
                            </p>
                            <p class="mt-1 text-sm text-gray-900">{{ formatText(car.updated_at) }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Created At
                            </p>
                            <p class="mt-1 text-sm text-gray-900">{{ formatText(car.created_at) }}</p>
                        </div>
                    </div>

                    <div class="mt-6 border-t border-gray-200 pt-5">
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">
                            Notes
                        </p>
                        <p class="mt-2 whitespace-pre-wrap text-sm text-gray-900">
                            {{ formatText(car.notes) }}
                        </p>
                    </div>
                </section>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
