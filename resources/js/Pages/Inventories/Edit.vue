<template>
  <AuthenticatedLayout>
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Inventory</h2>
    </template>

    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
          <div class="p-6 text-gray-900">

            <form @submit.prevent="submit">

              <!-- Product -->
              <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Product</label>
                <select
                  v-model="form.product_id"
                  class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700"
                  required
                >
                  <option value="">Select Product</option>
                  <option v-for="product in products" :key="product.id" :value="product.id">
                    {{ product.name }}
                  </option>
                </select>
                <!-- ✅ use form.errors, not a bare `errors` variable -->
                <div v-if="form.errors.product_id" class="text-red-500 text-xs mt-1">
                  {{ form.errors.product_id }}
                </div>
              </div>

              <!-- Quantity -->
              <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Quantity</label>
                <input
                  v-model="form.quantity"
                  type="number"
                  min="0"
                  class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700"
                  required
                />
                <div v-if="form.errors.quantity" class="text-red-500 text-xs mt-1">
                  {{ form.errors.quantity }}
                </div>
              </div>

              <!-- Warehouse Location -->
              <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Warehouse Location</label>
                <input
                  v-model="form.warehouse_location"
                  type="text"
                  class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700"
                  required
                />
                <div v-if="form.errors.warehouse_location" class="text-red-500 text-xs mt-1">
                  {{ form.errors.warehouse_location }}
                </div>
              </div>

              <!-- Last Restocked -->
              <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Last Restocked Date</label>
                <input
                  v-model="form.last_restocked_at"
                  type="date"
                  class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700"
                />
                <div v-if="form.errors.last_restocked_at" class="text-red-500 text-xs mt-1">
                  {{ form.errors.last_restocked_at }}
                </div>
              </div>

              <!-- Status -->
              <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Status</label>
                <select v-model="form.status" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700">
                  <option value="in_stock">In Stock</option>
                  <option value="low_stock">Low Stock</option>
                  <option value="out_of_stock">Out of Stock</option>
                </select>
                <div v-if="form.errors.status" class="text-red-500 text-xs mt-1">
                  {{ form.errors.status }}
                </div>
              </div>

              <div class="flex items-center justify-between">
                <!-- ✅ bg-blue-600 instead of undefined bg-brand-500 -->
                <button
                  type="submit"
                  :disabled="form.processing"
                  class="bg-blue-600 hover:bg-blue-700 disabled:opacity-50 text-white font-bold py-2 px-4 rounded"
                >
                  {{ form.processing ? 'Saving…' : 'Update' }}
                </button>
                <Link
                  :href="route('inventories.index')"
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
// ✅ removed unused `usePage` import
import { Link, useForm } from '@inertiajs/vue3'

const props = defineProps({
  inventory: Object,
  products:  Array,
})

const form = useForm({
  // ✅ safe optional chaining so the form doesn't crash if prop arrives late
  product_id:         props.inventory?.product_id ?? '',
  quantity:           props.inventory?.quantity ?? '',
  warehouse_location: props.inventory?.warehouse_location ?? '',
  last_restocked_at:  props.inventory?.last_restocked_at ?? '',
  status:             props.inventory?.status ?? 'in_stock',
})

function submit() {
  form.put(route('inventories.update', props.inventory.id))
}
</script>