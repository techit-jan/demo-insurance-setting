@extends('layouts.app')

@section('title', 'Insurance Companies')
@section('page-title', 'Insurance Companies')

@section('content')
<div x-data="companiesPage()" x-init="load()" class="space-y-6">

    {{-- Toolbar --}}
    <div class="flex justify-end">
        <button @click="openAdd()"
                class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Add Company
        </button>
    </div>

    {{-- Alert --}}
    <div x-show="alert.message" x-cloak
         :class="alert.type === 'error' ? 'bg-red-50 border-red-300 text-red-700' : 'bg-green-50 border-green-300 text-green-700'"
         class="border rounded-lg px-4 py-3 text-sm flex items-center justify-between">
        <span x-text="alert.message"></span>
        <button @click="alert.message = ''" class="ml-4 font-bold">×</button>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider w-12">#</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Code</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <template x-if="loading">
                    <tr><td colspan="5" class="px-6 py-8 text-center text-gray-400">Loading...</td></tr>
                </template>
                <template x-if="!loading && companies.length === 0">
                    <tr><td colspan="5" class="px-6 py-8 text-center text-gray-400">No companies found.</td></tr>
                </template>
                <template x-for="(company, index) in companies" :key="company.id">
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 text-sm text-gray-500" x-text="index + 1"></td>
                        <td class="px-6 py-4 text-sm font-mono font-semibold text-gray-700" x-text="company.code"></td>
                        <td class="px-6 py-4 text-sm text-gray-800" x-text="company.name"></td>
                        <td class="px-6 py-4">
                            <span :class="company.is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500'"
                                  class="px-2.5 py-0.5 rounded-full text-xs font-medium"
                                  x-text="company.is_active ? 'Active' : 'Inactive'"></span>
                        </td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <button @click="openEdit(company)"
                                    class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">Edit</button>
                            <button @click="toggleActive(company)"
                                    :class="company.is_active ? 'text-red-500 hover:text-red-700' : 'text-green-600 hover:text-green-800'"
                                    class="text-sm font-medium"
                                    x-text="company.is_active ? 'Deactivate' : 'Activate'"></button>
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
        <div class="bg-white rounded-xl shadow-xl w-full max-w-md mx-4" @click.stop>
            <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-800" x-text="modal.mode === 'add' ? 'Add Company' : 'Edit Company'"></h3>
                <button @click="modal.open = false" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <form @submit.prevent="save()" class="px-6 py-4 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Code <span class="text-red-500">*</span></label>
                    <input x-model="form.code" type="text" maxlength="20" placeholder="e.g. VRI"
                           :readonly="modal.mode === 'edit'"
                           :class="modal.mode === 'edit' ? 'bg-gray-50 cursor-not-allowed' : ''"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <p x-show="errors.code" x-text="errors.code" class="mt-1 text-xs text-red-500"></p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Name <span class="text-red-500">*</span></label>
                    <input x-model="form.name" type="text" maxlength="200" placeholder="Company full name"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <p x-show="errors.name" x-text="errors.name" class="mt-1 text-xs text-red-500"></p>
                </div>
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
function companiesPage() {
    return {
        companies: [],
        loading: true,
        saving: false,
        alert: { message: '', type: 'success' },
        modal: { open: false, mode: 'add' },
        form: { code: '', name: '' },
        editId: null,
        errors: {},

        async load() {
            this.loading = true;
            try {
                const res = await fetch('/api/v1/insurance-companies');
                const json = await res.json();
                this.companies = json.data;
            } catch (e) {
                this.showAlert('Failed to load companies.', 'error');
            } finally {
                this.loading = false;
            }
        },

        openAdd() {
            this.form = { code: '', name: '' };
            this.errors = {};
            this.editId = null;
            this.modal = { open: true, mode: 'add' };
        },

        openEdit(company) {
            this.form = { code: company.code, name: company.name };
            this.errors = {};
            this.editId = company.id;
            this.modal = { open: true, mode: 'edit' };
        },

        async save() {
            this.errors = {};
            this.saving = true;
            try {
                const isEdit = this.modal.mode === 'edit';
                const url = isEdit
                    ? `/api/v1/insurance-companies/${this.editId}`
                    : '/api/v1/insurance-companies';
                const method = isEdit ? 'PUT' : 'POST';

                const res = await fetch(url, {
                    method,
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify(this.form),
                });
                const json = await res.json();

                if (!res.ok) {
                    if (res.status === 422 && json.errors) {
                        Object.keys(json.errors).forEach(k => {
                            this.errors[k] = json.errors[k][0];
                        });
                    } else {
                        this.showAlert(json.message || 'An error occurred.', 'error');
                    }
                    return;
                }

                this.modal.open = false;
                this.showAlert(isEdit ? 'Company updated.' : 'Company added.', 'success');
                await this.load();
            } catch (e) {
                this.showAlert('Request failed.', 'error');
            } finally {
                this.saving = false;
            }
        },

        async toggleActive(company) {
            const action = company.is_active ? 'deactivate' : 'activate';
            if (!confirm(`Are you sure you want to ${action} "${company.name}"?`)) return;

            try {
                if (company.is_active) {
                    const res = await fetch(`/api/v1/insurance-companies/${company.id}`, {
                        method: 'DELETE',
                        headers: { 'Accept': 'application/json' },
                    });
                    const json = await res.json();
                    if (!res.ok) {
                        this.showAlert(json.message || 'Cannot deactivate.', 'error');
                        return;
                    }
                } else {
                    const res = await fetch(`/api/v1/insurance-companies/${company.id}`, {
                        method: 'PUT',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                        body: JSON.stringify({ is_active: true }),
                    });
                    if (!res.ok) {
                        this.showAlert('Failed to activate.', 'error');
                        return;
                    }
                }
                this.showAlert(`Company ${action}d.`, 'success');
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
