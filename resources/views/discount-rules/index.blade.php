@extends('layouts.app')

@section('title', 'Discount Rules')
@section('page-title', 'Discount Rules')

@section('content')
<div x-data="discountRulesPage()" x-init="init()" class="space-y-6">

    {{-- Alert --}}
    <div x-show="alert.message" x-cloak
         :class="alert.type === 'error' ? 'bg-red-50 border-red-300 text-red-700' : 'bg-green-50 border-green-300 text-green-700'"
         class="border rounded-lg px-4 py-3 text-sm flex items-center justify-between">
        <span x-text="alert.message"></span>
        <button @click="alert.message = ''" class="ml-4 font-bold">×</button>
    </div>

    {{-- Filter Bar --}}
    <div class="bg-white rounded-xl border border-gray-200 px-6 py-4 flex flex-wrap items-end gap-4">
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Company</label>
            <select x-model="filters.company_id" class="border border-gray-300 rounded-lg px-3 py-2 text-sm min-w-[150px] focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <option value="">All Companies</option>
                <template x-for="c in companies" :key="c.id">
                    <option :value="c.id" x-text="c.name"></option>
                </template>
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Class</label>
            <select x-model="filters.insurance_class" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <option value="">All Classes</option>
                <template x-for="cls in insuranceClasses" :key="cls">
                    <option :value="cls" x-text="cls"></option>
                </template>
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Repair Type</label>
            <select x-model="filters.repair_type" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <option value="">All Types</option>
                <option value="company">Company</option>
                <option value="dealer">Dealer</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Customer Type</label>
            <select x-model="filters.is_existing_customer" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <option value="">All</option>
                <option value="1">Existing</option>
                <option value="0">New</option>
            </select>
        </div>
        <button @click="load()"
                class="px-4 py-2 bg-gray-700 text-white text-sm rounded-lg hover:bg-gray-800 transition">
            Apply Filters
        </button>
        <div class="ml-auto">
            <button @click="openAdd()"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Add Rule
            </button>
        </div>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider w-10">#</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Company</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Class</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Type</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Car Model</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Customer</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Discount %</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <template x-if="loading">
                    <tr><td colspan="9" class="px-6 py-8 text-center text-gray-400">Loading...</td></tr>
                </template>
                <template x-if="!loading && rules.length === 0">
                    <tr><td colspan="9" class="px-6 py-8 text-center text-gray-400">No discount rules found.</td></tr>
                </template>
                <template x-for="(rule, index) in rules" :key="rule.id">
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3 text-sm text-gray-500" x-text="index + 1"></td>
                        <td class="px-4 py-3 text-sm text-gray-700" x-text="rule.insurance_company?.name ?? '-'"></td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 bg-blue-100 text-blue-700 rounded text-xs font-medium" x-text="rule.insurance_class"></span>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-700 capitalize" x-text="rule.repair_type"></td>
                        <td class="px-4 py-3 text-sm text-gray-800" x-text="rule.car_model?.model_name ?? '-'"></td>
                        <td class="px-4 py-3">
                            <span :class="rule.is_existing_customer ? 'bg-purple-100 text-purple-700' : 'bg-orange-100 text-orange-700'"
                                  class="px-2 py-0.5 rounded text-xs font-medium"
                                  x-text="rule.is_existing_customer ? 'Existing' : 'New'"></span>
                        </td>
                        <td class="px-4 py-3">
                            <span class="text-lg font-bold text-indigo-600" x-text="parseFloat(rule.discount_percentage).toFixed(2) + '%'"></span>
                        </td>
                        <td class="px-4 py-3">
                            <span :class="rule.is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500'"
                                  class="px-2.5 py-0.5 rounded-full text-xs font-medium"
                                  x-text="rule.is_active ? 'Active' : 'Inactive'"></span>
                        </td>
                        <td class="px-4 py-3 text-right space-x-2">
                            <button @click="openEdit(rule)"
                                    class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">Edit</button>
                            <button @click="deleteRule(rule)"
                                    class="text-red-500 hover:text-red-700 text-sm font-medium">Delete</button>
                        </td>
                    </tr>
                </template>
            </tbody>
        </table>
    </div>

    {{-- Add/Edit Modal --}}
    <div x-show="modal.open" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/40"
         @keydown.escape.window="modal.open = false">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-lg mx-4 max-h-screen overflow-y-auto" @click.stop>
            <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between sticky top-0 bg-white">
                <h3 class="text-lg font-semibold text-gray-800" x-text="modal.mode === 'add' ? 'Add Discount Rule' : 'Edit Discount Rule'"></h3>
                <button @click="modal.open = false" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <form @submit.prevent="save()" class="px-6 py-4 space-y-4">

                {{-- Company --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Company <span class="text-red-500">*</span></label>
                    <template x-if="modal.mode === 'edit'">
                        <p class="text-sm text-gray-600 bg-gray-50 rounded-lg px-3 py-2 border border-gray-200" x-text="editMeta.company_name"></p>
                    </template>
                    <template x-if="modal.mode === 'add'">
                        <select x-model="form.insurance_company_id"
                                @change="form.insurance_company_id = $event.target.value; form.car_model_id = ''; availableCarModels = []; fetchCarModels()"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <option value="">Select company...</option>
                            <template x-for="c in companies" :key="c.id">
                                <option :value="c.id" x-text="c.name"></option>
                            </template>
                        </select>
                    </template>
                    <p x-show="errors.insurance_company_id" x-text="errors.insurance_company_id" class="mt-1 text-xs text-red-500"></p>
                </div>

                {{-- Insurance Class --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Insurance Class <span class="text-red-500">*</span></label>
                    <template x-if="modal.mode === 'edit'">
                        <p class="text-sm text-gray-600 bg-gray-50 rounded-lg px-3 py-2 border border-gray-200" x-text="editMeta.insurance_class"></p>
                    </template>
                    <template x-if="modal.mode === 'add'">
                        <select x-model="form.insurance_class"
                                @change="form.insurance_class = $event.target.value; form.car_model_id = ''; availableCarModels = []; fetchCarModels()"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <option value="">Select class...</option>
                            <template x-for="cls in insuranceClasses" :key="cls">
                                <option :value="cls" x-text="cls"></option>
                            </template>
                        </select>
                    </template>
                    <p x-show="errors.insurance_class" x-text="errors.insurance_class" class="mt-1 text-xs text-red-500"></p>
                </div>

                {{-- Repair Type --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Repair Type <span class="text-red-500">*</span></label>
                    <template x-if="modal.mode === 'edit'">
                        <p class="text-sm text-gray-600 bg-gray-50 rounded-lg px-3 py-2 border border-gray-200 capitalize" x-text="editMeta.repair_type"></p>
                    </template>
                    <template x-if="modal.mode === 'add'">
                        <select x-model="form.repair_type"
                                @change="form.repair_type = $event.target.value; form.car_model_id = ''; availableCarModels = []; fetchCarModels()"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <option value="">Select type...</option>
                            <option value="company">Company</option>
                            <option value="dealer">Dealer</option>
                        </select>
                    </template>
                    <p x-show="errors.repair_type" x-text="errors.repair_type" class="mt-1 text-xs text-red-500"></p>
                </div>

                {{-- Car Model (cascading) --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Car Model <span class="text-red-500">*</span></label>
                    <template x-if="modal.mode === 'edit'">
                        <p class="text-sm text-gray-600 bg-gray-50 rounded-lg px-3 py-2 border border-gray-200" x-text="editMeta.model_name"></p>
                    </template>
                    <template x-if="modal.mode === 'add'">
                        <div>
                            <select x-model="form.car_model_id"
                                    :disabled="loadingCarModels || availableCarModels.length === 0"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 disabled:bg-gray-100 disabled:cursor-not-allowed">
                                <option value="">
                                    <span x-text="loadingCarModels ? 'Loading...' : (availableCarModels.length === 0 ? 'Select company, class & type first' : 'Select car model...')"></span>
                                </option>
                                <template x-for="m in availableCarModels" :key="m.id">
                                    <option :value="m.id" x-text="m.model_name"></option>
                                </template>
                            </select>
                        </div>
                    </template>
                    <p x-show="errors.car_model_id" x-text="errors.car_model_id" class="mt-1 text-xs text-red-500"></p>
                </div>

                {{-- Customer Type --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Customer Type <span class="text-red-500">*</span></label>
                    <template x-if="modal.mode === 'edit'">
                        <p class="text-sm text-gray-600 bg-gray-50 rounded-lg px-3 py-2 border border-gray-200"
                           x-text="editMeta.is_existing_customer ? 'Existing Customer' : 'New Customer'"></p>
                    </template>
                    <template x-if="modal.mode === 'add'">
                        <div class="flex gap-4">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" x-model="form.is_existing_customer" :value="false" class="text-indigo-600">
                                <span class="text-sm text-gray-700">New Customer</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" x-model="form.is_existing_customer" :value="true" class="text-indigo-600">
                                <span class="text-sm text-gray-700">Existing Customer</span>
                            </label>
                        </div>
                    </template>
                    <p x-show="errors.is_existing_customer" x-text="errors.is_existing_customer" class="mt-1 text-xs text-red-500"></p>
                </div>

                {{-- Discount % --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Discount % <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <input x-model="form.discount_percentage" type="number" min="0" max="100" step="0.01"
                               placeholder="0.00"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 pr-8 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <span class="absolute right-3 top-2.5 text-gray-400 text-sm">%</span>
                    </div>
                    <p x-show="errors.discount_percentage" x-text="errors.discount_percentage" class="mt-1 text-xs text-red-500"></p>
                </div>

                {{-- is_active (edit only) --}}
                <template x-if="modal.mode === 'edit'">
                    <div class="flex items-center gap-3">
                        <input x-model="form.is_active" type="checkbox" id="rule-active" class="rounded">
                        <label for="rule-active" class="text-sm text-gray-700">Active</label>
                    </div>
                </template>

                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" @click="modal.open = false"
                            class="px-4 py-2 text-sm border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</button>
                    <button type="submit" :disabled="saving"
                            class="px-4 py-2 text-sm bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 disabled:opacity-50">
                        <span x-text="saving ? 'Saving...' : 'Save'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
function discountRulesPage() {
    return {
        rules: [],
        companies: [],
        availableCarModels: [],
        insuranceClasses: ['VMI1', 'VMI2', 'VMI2+', 'VMI3', 'VMI3+'],
        loading: true,
        loadingCarModels: false,
        saving: false,
        alert: { message: '', type: 'success' },
        modal: { open: false, mode: 'add' },
        form: {
            insurance_company_id: '',
            insurance_class: '',
            repair_type: '',
            car_model_id: '',
            is_existing_customer: false,
            discount_percentage: '',
            is_active: true,
        },
        editId: null,
        editMeta: {},
        errors: {},
        filters: { company_id: '', insurance_class: '', repair_type: '', is_existing_customer: '' },

        async init() {
            const res = await fetch('/api/v1/insurance-companies?active_only=true');
            const json = await res.json();
            this.companies = json.data;
            await this.load();

        },

        async load() {
            this.loading = true;
            try {
                const params = new URLSearchParams();
                if (this.filters.company_id) params.set('company_id', this.filters.company_id);
                if (this.filters.insurance_class) params.set('insurance_class', this.filters.insurance_class);
                if (this.filters.repair_type) params.set('repair_type', this.filters.repair_type);
                if (this.filters.is_existing_customer !== '') params.set('is_existing_customer', this.filters.is_existing_customer);

                const res = await fetch(`/api/v1/discount-rules?${params}`);
                const json = await res.json();
                this.rules = json.data;
            } catch (e) {
                this.showAlert('Failed to load discount rules.', 'error');
            } finally {
                this.loading = false;
            }
        },

        openAdd() {
            this.form = {
                insurance_company_id: '',
                insurance_class: '',
                repair_type: '',
                car_model_id: '',
                is_existing_customer: false,
                discount_percentage: '',
                is_active: true,
            };
            this.availableCarModels = [];
            this.errors = {};
            this.editId = null;
            this.modal = { open: true, mode: 'add' };
        },

        openEdit(rule) {
            this.form = {
                discount_percentage: parseFloat(rule.discount_percentage),
                is_active: rule.is_active,
            };
            this.editMeta = {
                company_name: rule.insurance_company?.name ?? '',
                insurance_class: rule.insurance_class,
                repair_type: rule.repair_type,
                model_name: rule.car_model?.model_name ?? '',
                is_existing_customer: rule.is_existing_customer,
            };
            this.errors = {};
            this.editId = rule.id;
            this.modal = { open: true, mode: 'edit' };
        },

        async fetchCarModels() {
            const { insurance_company_id, insurance_class, repair_type } = this.form;
            if (!insurance_company_id || !insurance_class || !repair_type) return;

            this.loadingCarModels = true;
            try {
                const params = new URLSearchParams({
                    company_id: insurance_company_id,
                    insurance_class,
                    repair_type,
                });
                const res = await fetch(`/api/v1/car-models?${params}`);
                const json = await res.json();
                this.availableCarModels = json.data.filter(m => m.is_active);
            } catch (e) {
                this.showAlert('Failed to load car models.', 'error');
            } finally {
                this.loadingCarModels = false;
            }
        },

        async save() {
            this.errors = {};
            this.saving = true;
            try {
                const isEdit = this.modal.mode === 'edit';
                const url = isEdit ? `/api/v1/discount-rules/${this.editId}` : '/api/v1/discount-rules';
                const method = isEdit ? 'PUT' : 'POST';

                const payload = isEdit
                    ? { discount_percentage: this.form.discount_percentage, is_active: this.form.is_active }
                    : this.form;

                const res = await fetch(url, {
                    method,
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify(payload),
                });
                const json = await res.json();

                if (!res.ok) {
                    if (res.status === 422 && json.errors) {
                        Object.keys(json.errors).forEach(k => { this.errors[k] = json.errors[k][0]; });
                    } else {
                        this.showAlert(json.message || 'An error occurred.', 'error');
                    }
                    return;
                }

                this.modal.open = false;
                this.showAlert(isEdit ? 'Rule updated.' : 'Rule added.', 'success');
                await this.load();
            } catch (e) {
                this.showAlert('Request failed.', 'error');
            } finally {
                this.saving = false;
            }
        },

        async deleteRule(rule) {
            if (!confirm(`Delete discount rule for "${rule.car_model?.model_name}"? This cannot be undone.`)) return;
            try {
                const res = await fetch(`/api/v1/discount-rules/${rule.id}`, {
                    method: 'DELETE',
                    headers: { 'Accept': 'application/json' },
                });
                const json = await res.json();
                if (!res.ok) {
                    this.showAlert(json.message || 'Cannot delete.', 'error');
                    return;
                }
                this.showAlert('Rule deleted.', 'success');
                await this.load();
            } catch (e) {
                this.showAlert('Request failed.', 'error');
            }
        },

        showAlert(message, type = 'success') {
            this.alert = { message, type };
            setTimeout(() => { this.alert.message = ''; }, 4000);
        },
    };
}
</script>
@endsection
