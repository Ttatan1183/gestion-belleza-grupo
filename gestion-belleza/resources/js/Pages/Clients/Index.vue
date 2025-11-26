<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';

// Aquí recibimos la variable 'clients' que enviaste desde el ClientController
defineProps({
    clients: Object
});
</script>

<template>
    <Head title="Clientes" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Prueba de Conexión Backend</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-bold mb-4">Si ves datos abajo, tu Backend funciona:</h3>
                    
                    <!-- Esto imprime los datos crudos que vienen de la BD -->
                    <pre class="bg-gray-100 p-4 rounded">{{ clients }}</pre>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>