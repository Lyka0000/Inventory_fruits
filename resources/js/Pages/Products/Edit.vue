<template>
  <AuthenticatedLayout>
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Product</h2>
    </template>

    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
          <div class="p-6 text-gray-900">

            <form @submit.prevent="submit">

              <!-- Name -->
              <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Name</label>
                <input
                  v-model="form.name"
                  type="text"
                  class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                  required
                />
                <!-- ✅ form.errors, not bare `errors` -->
                <div v-if="form.errors.name" class="text-red-500 text-xs mt-1">{{ form.errors.name }}</div>
              </div>

              <!-- SKU -->
              <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">SKU</label>
                <input
                  v-model="form.sku"
                  type="text"
                  class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                  required
                />
                <div v-if="form.errors.sku" class="text-red-500 text-xs mt-1">{{ form.errors.sku }}</div>
              </div>

              <!-- Description -->
              <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Description</label>
                <textarea
                  v-model="form.description"
                  rows="3"
                  class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                />
                <div v-if="form.errors.description" class="text-red-500 text-xs mt-1">{{ form.errors.description }}</div>
              </div>

              <!-- Price -->
              <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Price (USD)</label>
                <input
                  v-model="form.price"
                  type="number"
                  step="0.01"
                  min="0"
                  class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                  required
                />
                <div v-if="form.errors.price" class="text-red-500 text-xs mt-1">{{ form.errors.price }}</div>
              </div>

              <!-- Supplier -->
              <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Supplier</label>
                <select
                  v-model="form.supplier_id"
                  class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                  required
                >
                  <option value="">Select Supplier</option>
                  <option v-for="supplier in suppliers" :key="supplier.id" :value="supplier.id">
                    {{ supplier.name }}
                  </option>
                </select>
                <div v-if="form.errors.supplier_id" class="text-red-500 text-xs mt-1">{{ form.errors.supplier_id }}</div>
              </div>

              <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Quantity</label>
                <input
                  v-model="form.quantity"
                  type="number"
                  min="0"
                  class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                  required
                />
                <div v-if="form.errors.quantity" class="text-red-500 text-xs mt-1">{{ form.errors.quantity }}</div>
              </div>

              <div class="flex items-center justify-between pt-2">
                <!-- ✅ bg-blue-600 replaces undefined bg-brand-500 -->
                <button
                  type="submit"
                  :disabled="form.processing"
                  class="bg-blue-600 hover:bg-blue-700 disabled:opacity-50 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline"
                >
                  {{ form.processing ? 'Saving…' : 'Update' }}
                </button>
                <Link
                  :href="route('products.index')"
                  class="inline-block align-baseline font-bold text-sm text-blue-500 hover:text-blue-800"
                >
                  Cancel
                </Link>
              </div>

            </form>
          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
// ✅ removed unused `usePage` — crudLinks was never a valid shared prop key
import { Link, useForm } from '@inertiajs/vue3'

const props = defineProps({
  product:   Object,
  suppliers: Array,
})

const form = useForm({
  // ✅ safe optional chaining so the form doesn't crash if prop arrives late
  name:        props.product?.name           ?? '',
  sku:         props.product?.sku            ?? '',
  description: props.product?.description    ?? '',
  price:       props.product?.price          ?? '',
  supplier_id: props.product?.supplier_id    ?? '',
  quantity:    props.product?.inventory?.quantity ?? '',
})

function submit() {
  form.put(route('products.update', props.product.id))
}
</script>