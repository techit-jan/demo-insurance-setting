@extends('layouts.app')

@section('title', 'Car Models')
@section('page-title', 'Car Models')

@section('content')
<div x-data="carModelsPage()" x-init="init()" class="space-y-6">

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
            <select x-model="filters.company_id" class="border border-gray-300 rounded-lg px-3 py-2 text-sm min-w-[160px] focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <option value="">All Companies</option>
                <template x-for="c in companies" :key="c.id">
                    <option :value="c.id" x-text="c.name"></option>
                </template>
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Insurance Class</label>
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
                Add Car Model
            </button>
        </div>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider w-12">#</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Company</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Class</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Repair Type</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Model Name</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <template x-if="loading">
                    <tr><td colspan="7" class="px-6 py-8 text-center text-gray-400">Loading...</td></tr>
                </template>
                <template x-if="!loading && carModels.length === 0">
                    <tr><td colspan="7" class="px-6 py-8 text-center text-gray-400">No car models found.</td></tr>
                </template>
                <template x-for="(model, index) in carModels" :key="model.id">
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 text-sm text-gray-500" x-text="index + 1"></td>
                        <td class="px-6 py-4 text-sm text-gray-700" x-text="model.insurance_company?.name ?? '-'"></td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-0.5 bg-blue-100 text-blue-700 rounded text-xs font-medium" x-text="model.insurance_class"></span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-700 capitalize" x-text="model.repair_type"></td>
                        <td class="px-6 py-4 text-sm font-medium text-gray-800" x-text="model.model_name"></td>
                        <td class="px-6 py-4">
                            <span :class="model.is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500'"
                                  class="px-2.5 py-0.5 rounded-full text-xs font-medium"
                                  x-text="model.is_active ? 'Active' : 'Inactive'"></span>
                        </td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <button @click="openEdit(model)"
                                    class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">Edit</button>
                            <button @click="deleteModel(model)"
                                    class="text-red-500 hover:text-red-700 text-sm font-medium">Delete</button>
                        </td>
                    </tr>
                </template>
            </tbody>
        </table>
    </div>

    {{-- Modal --}}
    <div x-show="modal.open" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/40"
         @keydown.escape.window="modal.open = false">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-lg mx-4" @click.stop>
            <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-800" x-text="modal.mode === 'add' ? 'Add Car Model' : 'Edit Car Model'"></h3>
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
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <option value="">Select type...</option>
                            <option value="company">Company</option>
                            <option value="dealer">Dealer</option>
                        </select>
                    </template>
                    <p x-show="errors.repair_type" x-text="errors.repair_type" class="mt-1 text-xs text-red-500"></p>
                </div>
                {{-- Model Name --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Model Name <span class="text-red-500">*</span></label>
                    <input x-model="form.model_name" type="text" maxlength="200" placeholder="e.g. Toyota Camry 2.5"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <p x-show="errors.model_name" x-text="errors.model_name" class="mt-1 text-xs text-red-500"></p>
                </div>
                {{-- is_active (edit only) --}}
                <template x-if="modal.mode === 'edit'">
                    <div class="flex items-center gap-3">
                        <input x-model="form.is_active" type="checkbox" id="carmodel-active" class="rounded">
                        <label for="carmodel-active" class="text-sm text-gray-700">Active</label>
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
function carModelsPage() {
    return {
        carModels: [],
        companies: [],
        insuranceClasses: ['VMI1', 'VMI2', 'VMI2+', 'VMI3', 'VMI3+'],
        loading: true,
        saving: false,
        alert: { message: '', type: 'success' },
        modal: { open: false, mode: 'add' },
        form: { insurance_company_id: '', insurance_class: '', repair_type: '', model_name: '', is_active: true },
        editId: null,
        editMeta: {},
        errors: {},
        filters: { company_id: '', insurance_class: '', repair_type: '' },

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

                const res = await fetch(`/api/v1/car-models?${params}`);
                const json = await res.json();
                this.carModels = json.data;
            } catch (e) {
                this.showAlert('Failed to load car models.', 'error');
            } finally {
                this.loading = false;
            }
        },

        openAdd() {
            this.form = { insurance_company_id: '', insurance_class: '', repair_type: '', model_name: '', is_active: true };
            this.errors = {};
            this.editId = null;
            this.modal = { open: true, mode: 'add' };
        },

        openEdit(model) {
            this.form = { model_name: model.model_name, is_active: model.is_active };
            this.editMeta = {
                company_name: model.insurance_company?.name ?? '',
                insurance_class: model.insurance_class,
                repair_type: model.repair_type,
            };
            this.errors = {};
            this.editId = model.id;
            this.modal = { open: true, mode: 'edit' };
        },

        async save() {
            this.errors = {};
            this.saving = true;
            try {
                const isEdit = this.modal.mode === 'edit';
                const url = isEdit ? `/api/v1/car-models/${this.editId}` : '/api/v1/car-models';
                const method = isEdit ? 'PUT' : 'POST';

                const res = await fetch(url, {
                    method,
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify(this.form),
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
                this.showAlert(isEdit ? 'Car model updated.' : 'Car model added.', 'success');
                await this.load();
            } catch (e) {
                this.showAlert('Request failed.', 'error');
            } finally {
                this.saving = false;
            }
        },

        async deleteModel(model) {
            if (!confirm(`Delete car model "${model.model_name}"? This cannot be undone.`)) return;
            try {
                const res = await fetch(`/api/v1/car-models/${model.id}`, {
                    method: 'DELETE',
                    headers: { 'Accept': 'application/json' },
                });
                const json = await res.json();
                if (!res.ok) {
                    this.showAlert(json.message || 'Cannot delete.', 'error');
                    return;
                }
                this.showAlert('Car model deleted.', 'success');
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
