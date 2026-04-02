<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    cars: {
        type: Array,
        default: () => [],
    },
});

const page = usePage();
const flashSuccess = computed(() => page.props.flash?.success ?? '');
const hasCars = computed(() => Array.isArray(props.cars) && props.cars.length > 0);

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

const formatText = (value) =>
    value && String(value).trim() !== '' ? value : 'N/A';

const deleteCar = (carId) => {
    router.delete(route('cars.destroy', carId), {
        preserveScroll: true,
        onBefore: () => window.confirm('Delete this car record?'),
    });
};
</script>

<template>
    <Head title="Cars" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Cars
                </h2>

                <Link
                    :href="route('cars.create')"
                    class="inline-flex items-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white shadow-sm transition hover:bg-indigo-500"
                >
                    Add Car
                </Link>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-7xl space-y-5 px-4 sm:px-6 lg:px-8">
                <div
                    v-if="flashSuccess"
                    class="rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700"
                >
                    {{ flashSuccess }}
                </div>

                <section
                    class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm"
                >
                    <div
                        v-if="!hasCars"
                        class="px-6 py-10 text-center text-sm text-gray-500"
                    >
                        No cars found yet. Add your first car to get started.
                    </div>

                    <div v-else class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500"
                                    >
                                        Car
                                    </th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500"
                                    >
                                        Year
                                    </th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500"
                                    >
                                        Fuel / Transmission
                                    </th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500"
                                    >
                                        Mileage
                                    </th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500"
                                    >
                                        Price
                                    </th>
                                    <th
                                        class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500"
                                    >
                                        Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white">
                                <tr v-for="car in cars" :key="car.id">
                                    <td class="px-6 py-4 align-top text-sm">
                                        <p class="font-semibold text-gray-900">
                                            {{ car.make }} {{ car.model }}
                                        </p>
                                        <p class="mt-1 text-gray-500">
                                            {{ formatText(car.registration_number) }}
                                        </p>
                                    </td>
                                    <td class="px-6 py-4 align-top text-sm text-gray-700">
                                        {{ car.year }}
                                    </td>
                                    <td class="px-6 py-4 align-top text-sm text-gray-700">
                                        {{ formatText(car.fuel_type) }} /
                                        {{ formatText(car.transmission) }}
                                    </td>
                                    <td class="px-6 py-4 align-top text-sm text-gray-700">
                                        {{ formatText(car.mileage) }}
                                    </td>
                                    <td class="px-6 py-4 align-top text-sm text-gray-700">
                                        {{ formatCurrency(car.price) }}
                                    </td>
                                    <td class="px-6 py-4 text-right align-top text-sm">
                                        <div class="inline-flex items-center gap-2">
                                            <Link
                                                :href="route('cars.show', car.id)"
                                                class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-indigo-200 text-indigo-600 transition hover:bg-indigo-50"
                                                title="View"
                                            >
                                                <span class="sr-only">View</span>
                                                <svg
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    stroke-width="1.8"
                                                    class="h-4 w-4"
                                                >
                                                    <path
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7c-1.274 4.057-5.065 7-9.542 7S3.732 16.057 2.458 12Z"
                                                    />
                                                    <circle cx="12" cy="12" r="3" />
                                                </svg>
                                            </Link>

                                            <Link
                                                :href="route('cars.edit', car.id)"
                                                class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-gray-300 text-gray-700 transition hover:bg-gray-50"
                                                title="Edit"
                                            >
                                                <span class="sr-only">Edit</span>
                                                <svg
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    stroke-width="1.8"
                                                    class="h-4 w-4"
                                                >
                                                    <path
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        d="M16.862 3.487a2.1 2.1 0 1 1 2.97 2.97L8.4 17.89 4 19l1.11-4.4 11.752-11.113Z"
                                                    />
                                                </svg>
                                            </Link>

                                            <button
                                                type="button"
                                                class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-red-200 text-red-600 transition hover:bg-red-50"
                                                title="Delete"
                                                @click="deleteCar(car.id)"
                                            >
                                                <span class="sr-only">Delete</span>
                                                <svg
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    stroke-width="1.8"
                                                    class="h-4 w-4"
                                                >
                                                    <path
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        d="M4 7h16M9 7V5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2m-9 0 1 12a1 1 0 0 0 1 .917h8a1 1 0 0 0 1-.917L18 7"
                                                    />
                                                    <path
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        d="M10 11v6M14 11v6"
                                                    />
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>
        </div>
    </AuthenticatedLayout>
</template>