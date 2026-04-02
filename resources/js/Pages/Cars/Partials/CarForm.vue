<script setup>
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Link } from '@inertiajs/vue3';

defineProps({
    form: {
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
    submitLabel: {
        type: String,
        default: 'Save Car',
    },
    cancelHref: {
        type: String,
        required: true,
    },
});

defineEmits(['submit']);

const optionLabel = (value) =>
    value.charAt(0).toUpperCase() + value.slice(1);

const selectClasses =
    'mt-1 block w-full rounded-lg border-gray-300 bg-white text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500';
</script>

<template>
    <form class="space-y-6" @submit.prevent="$emit('submit')">
        <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
            <div>
                <InputLabel for="make" value="Make" />
                <TextInput
                    id="make"
                    v-model="form.make"
                    class="mt-1 block w-full"
                    required
                    autofocus
                    autocomplete="off"
                    placeholder="Toyota"
                />
                <InputError :message="form.errors.make" class="mt-1" />
            </div>

            <div>
                <InputLabel for="model" value="Model" />
                <TextInput
                    id="model"
                    v-model="form.model"
                    class="mt-1 block w-full"
                    required
                    autocomplete="off"
                    placeholder="Camry"
                />
                <InputError :message="form.errors.model" class="mt-1" />
            </div>

            <div>
                <InputLabel for="year" value="Year" />
                <TextInput
                    id="year"
                    v-model="form.year"
                    type="number"
                    min="1900"
                    class="mt-1 block w-full"
                    required
                />
                <InputError :message="form.errors.year" class="mt-1" />
            </div>

            <div>
                <InputLabel for="color" value="Color" />
                <TextInput
                    id="color"
                    v-model="form.color"
                    class="mt-1 block w-full"
                    autocomplete="off"
                    placeholder="White"
                />
                <InputError :message="form.errors.color" class="mt-1" />
            </div>

            <div>
                <InputLabel for="registration_number" value="Registration Number" />
                <TextInput
                    id="registration_number"
                    v-model="form.registration_number"
                    class="mt-1 block w-full"
                    autocomplete="off"
                    placeholder="AB12CD3456"
                />
                <InputError :message="form.errors.registration_number" class="mt-1" />
            </div>

            <div>
                <InputLabel for="vin" value="VIN" />
                <TextInput
                    id="vin"
                    v-model="form.vin"
                    maxlength="17"
                    class="mt-1 block w-full uppercase"
                    autocomplete="off"
                    placeholder="17 character VIN"
                />
                <InputError :message="form.errors.vin" class="mt-1" />
            </div>

            <div>
                <InputLabel for="mileage" value="Mileage" />
                <TextInput
                    id="mileage"
                    v-model="form.mileage"
                    type="number"
                    min="0"
                    class="mt-1 block w-full"
                    required
                />
                <InputError :message="form.errors.mileage" class="mt-1" />
            </div>

            <div>
                <InputLabel for="price" value="Price" />
                <TextInput
                    id="price"
                    v-model="form.price"
                    type="number"
                    min="0"
                    step="0.01"
                    class="mt-1 block w-full"
                />
                <InputError :message="form.errors.price" class="mt-1" />
            </div>

            <div>
                <InputLabel for="fuel_type" value="Fuel Type" />
                <select
                    id="fuel_type"
                    v-model="form.fuel_type"
                    :class="selectClasses"
                    required
                >
                    <option
                        v-for="fuelType in fuelTypes"
                        :key="fuelType"
                        :value="fuelType"
                    >
                        {{ optionLabel(fuelType) }}
                    </option>
                </select>
                <InputError :message="form.errors.fuel_type" class="mt-1" />
            </div>

            <div>
                <InputLabel for="transmission" value="Transmission" />
                <select
                    id="transmission"
                    v-model="form.transmission"
                    :class="selectClasses"
                    required
                >
                    <option
                        v-for="transmissionType in transmissionTypes"
                        :key="transmissionType"
                        :value="transmissionType"
                    >
                        {{ optionLabel(transmissionType) }}
                    </option>
                </select>
                <InputError :message="form.errors.transmission" class="mt-1" />
            </div>

            <div class="lg:col-span-2">
                <InputLabel for="notes" value="Notes" />
                <textarea
                    id="notes"
                    v-model="form.notes"
                    rows="4"
                    class="mt-1 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    placeholder="Optional notes about this car"
                />
                <InputError :message="form.errors.notes" class="mt-1" />
            </div>
        </div>

        <div class="flex flex-col-reverse gap-3 border-t border-gray-200 pt-5 sm:flex-row sm:items-center sm:justify-end">
            <Link
                :href="cancelHref"
                class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-xs font-semibold uppercase tracking-widest text-gray-700 shadow-sm transition hover:bg-gray-50"
            >
                Cancel
            </Link>
            <PrimaryButton :disabled="form.processing" class="justify-center">
                {{ submitLabel }}
            </PrimaryButton>
        </div>
    </form>
</template>