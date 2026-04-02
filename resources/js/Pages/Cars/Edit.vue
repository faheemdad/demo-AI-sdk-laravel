<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import CarForm from '@/Pages/Cars/Partials/CarForm.vue';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({
    car: {
        type: Object,
        required: true,
    },
    fuelTypes: {
        type: Array,
        default: () => [],
    },
    transmissionTypes: {
        type: Array,
        default: () => [],
    },
});

const form = useForm({
    make: props.car.make ?? '',
    model: props.car.model ?? '',
    year: props.car.year ? String(props.car.year) : '',
    color: props.car.color ?? '',
    registration_number: props.car.registration_number ?? '',
    vin: props.car.vin ?? '',
    mileage:
        props.car.mileage === null || props.car.mileage === undefined
            ? '0'
            : String(props.car.mileage),
    price: props.car.price ?? '',
    fuel_type: props.car.fuel_type ?? props.fuelTypes[0] ?? '',
    transmission:
        props.car.transmission ?? props.transmissionTypes[0] ?? '',
    notes: props.car.notes ?? '',
});

const submit = () => {
    form.put(route('cars.update', props.car.id));
};
</script>

<template>
    <Head :title="`Edit ${car.make} ${car.model}`" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Edit Car
            </h2>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
                <section
                    class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm"
                >
                    <CarForm
                        :form="form"
                        :fuel-types="fuelTypes"
                        :transmission-types="transmissionTypes"
                        submit-label="Update Car"
                        :cancel-href="route('cars.show', car.id)"
                        @submit="submit"
                    />
                </section>
            </div>
        </div>
    </AuthenticatedLayout>
</template>