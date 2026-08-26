@extends('layouts.builder')
@section('page_title', 'System Settings')
@section('content')

<div class="animate-fade-in space-y-6 max-w-4xl">
    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-100 rounded-2xl text-emerald-700 font-bold text-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- CONFIGURATION FORM --}}
        <div class="lg:col-span-2 card p-8 bg-white shadow-sm border-0">
            <h3 class="text-xl font-black text-gray-900 mb-6">CRM Customization</h3>
            
            <form action="{{ route('builder.settings.update') }}" method="POST" class="space-y-6">
                @csrf
                
                <div>
                    <label for="company_name" class="text-[10px] font-bold text-gray-400 uppercase block mb-1">Company Name</label>
                    <input type="text" name="company_name" id="company_name" value="{{ old('company_name', $settings['company_name']) }}" class="form-input w-full" required>
                    @error('company_name')
                        <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="default_commission_rate" class="text-[10px] font-bold text-gray-400 uppercase block mb-1">Default Commission Rate (%)</label>
                        <input type="number" step="0.01" name="default_commission_rate" id="default_commission_rate" value="{{ old('default_commission_rate', $settings['default_commission_rate']) }}" class="form-input w-full" required>
                        @error('default_commission_rate')
                            <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="notification_email" class="text-[10px] font-bold text-gray-400 uppercase block mb-1">System Notification Email</label>
                        <input type="email" name="notification_email" id="notification_email" value="{{ old('notification_email', $settings['notification_email']) }}" class="form-input w-full" required>
                        @error('notification_email')
                            <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="pt-4 border-t border-gray-50 flex justify-end">
                    <button type="submit" class="px-6 py-3 bg-purple-600 hover:bg-purple-700 text-white font-bold text-sm rounded-xl transition-all shadow-lg shadow-purple-100 hover:-translate-y-0.5">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>

        {{-- PIPELINE STAGES INFO --}}
        <div class="card p-6 bg-white shadow-sm border-0 space-y-6">
            <div>
                <h3 class="text-sm font-black text-gray-900 uppercase tracking-widest mb-4">Pipeline Stages</h3>
                <p class="text-xs text-gray-400 font-medium mb-6">These are the default stages used across all leads in the system.</p>
            </div>
            <div class="space-y-2">
                @foreach(['new', 'contacted', 'site_visit', 'negotiation', 'booked', 'closed_won', 'closed_lost'] as $s)
                    <div class="flex justify-between items-center p-3 bg-gray-50 hover:bg-purple-50/50 rounded-xl border border-transparent hover:border-purple-100 transition-all">
                        <span class="capitalize text-xs font-bold text-gray-700">{{ str_replace('_', ' ', $s) }}</span>
                        <span class="bg-gray-200 text-gray-400 font-black text-[8px] uppercase tracking-widest px-2 py-0.5 rounded-full">Default</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<style>
    @keyframes fade-in { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    .animate-fade-in { animation: fade-in 0.4s ease-out forwards; }
    .form-input { border: 1px solid #e2e8f0; border-radius: 0.75rem; padding: 0.75rem 1rem; font-size: 0.875rem; color: #1e293b; transition: all 0.2s; }
    .form-input:focus { border-color: #9333ea; outline: none; box-shadow: 0 0 0 3px rgba(147, 51, 234, 0.1); }
</style>

@endsection
