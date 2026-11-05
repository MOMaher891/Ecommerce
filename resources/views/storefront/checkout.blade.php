@extends('layouts.storefront', ['title' => __('Express Atelier Checkout') . ' • Minimalist Atelier'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-16"
     x-data="{
         currentStep: 1,
         savedAddressesMap: @js($savedAddresses->keyBy('id')),
         selectedAddressId: '{{ $initialAddress['address_id'] }}',
         paymentMethod: 'Cash on Delivery',
         locations: @js($egyptianLocations),
         selectedGov: '{{ addslashes($initialAddress['governorate']) }}',
         selectedCity: '{{ addslashes($initialAddress['city']) }}',
         customCityMode: false,
         customCityText: '',
         form: {
             recipient_name: '{{ addslashes($initialAddress['recipient_name']) }}',
             phone_number: '{{ addslashes($initialAddress['phone_number']) }}',
             street_address: '{{ addslashes($initialAddress['street_address']) }}',
             building_number: '{{ addslashes($initialAddress['building_number']) }}',
             floor_apartment: '{{ addslashes($initialAddress['floor_apartment']) }}',
             delivery_notes: '{{ addslashes($initialAddress['delivery_notes']) }}',
         },
         selectSavedAddress(id) {
             const addr = this.savedAddressesMap[id];
             if (addr) {
                 this.selectedAddressId = id;
                 this.form.recipient_name = addr.recipient_name || '';
                 this.form.phone_number = addr.phone_number || '';
                 this.selectedGov = addr.governorate || '';
                 this.form.street_address = addr.street_address || '';
                 this.form.building_number = addr.building_number || '';
                 this.form.floor_apartment = addr.floor_apartment || '';
                 this.form.delivery_notes = addr.notes || '';
                 this.syncCity(addr.city);
             }
         },
         clearForNewAddress() {
             this.selectedAddressId = '';
             this.selectedGov = '';
             this.selectedCity = '';
             this.customCityMode = false;
             this.customCityText = '';
             this.form.street_address = '';
             this.form.building_number = '';
             this.form.floor_apartment = '';
             this.form.delivery_notes = '';
         },
         syncCity(cityName) {
             if (!cityName) {
                 this.selectedCity = '';
                 this.customCityMode = false;
                 this.customCityText = '';
                 return;
             }
             const cities = this.currentCities;
             if (cities.includes(cityName)) {
                 this.selectedCity = cityName;
                 this.customCityMode = false;
                 this.customCityText = '';
             } else {
                 this.selectedCity = '';
                 this.customCityMode = true;
                 this.customCityText = cityName;
             }
         },
         init() {
             if (this.selectedGov && this.selectedCity) {
                 this.syncCity(this.selectedCity);
             }
         },
         get currentCities() {
             if (!this.selectedGov) return [];
             const lang = '{{ app()->getLocale() }}';
             for (const [key, val] of Object.entries(this.locations)) {
                 if (val.name_ar === this.selectedGov || val.name_en === this.selectedGov || key === this.selectedGov) {
                     return lang === 'ar' ? val.cities.map(c => c.name_ar) : val.cities.map(c => c.name_en);
                 }
             }
             return [];
         },
         onGovChange() {
             this.selectedCity = '';
             this.customCityMode = false;
             this.customCityText = '';
         },
         setStep(step) {
             if (step > 1) {
                 if (!this.form.recipient_name || !this.form.phone_number || !this.selectedGov || (!this.selectedCity && !this.customCityText) || !this.form.street_address) {
                     alert('{{ app()->getLocale() === "ar" ? "يرجى استكمال بيانات العنوان (الاسم، الهاتف، المحافظة، المدينة، والشارع)" : "Please complete required shipping fields (Name, Phone, Governorate, City, and Street Address)." }}');
                     this.currentStep = 1;
                     return;
                 }
             }
             this.currentStep = step;
         }
     }">

    <div class="border-b border-taupe-200 pb-4 sm:pb-6 mb-6 sm:mb-10 flex flex-col sm:flex-row sm:items-baseline justify-between gap-3">
        <div>
            <h1 class="font-serif text-2xl sm:text-4xl text-olive-950 font-normal">{{ __('Express Atelier Checkout') }}</h1>
            <p class="text-[11px] sm:text-xs uppercase tracking-wider text-taupe-700 font-semibold mt-0.5 sm:mt-1">{{ __('Verified Client') }} • {{ Auth::user()->email }}</p>
        </div>
        <!-- Responsive Step Pills -->
        <div class="flex items-center gap-1.5 sm:gap-2 text-[10px] sm:text-xs uppercase tracking-wider text-taupe-700 font-semibold overflow-x-auto pb-1 sm:pb-0">
            <span :class="currentStep === 1 ? 'bg-olive-700 text-white px-2.5 py-1 font-bold shadow-xs' : (currentStep > 1 ? 'text-olive-950 font-bold' : '')">
                {{ __('1. Shipping') }}
            </span>
            <span class="text-taupe-400">→</span>
            <span :class="currentStep === 2 ? 'bg-olive-700 text-white px-2.5 py-1 font-bold shadow-xs' : (currentStep > 2 ? 'text-olive-950 font-bold' : '')">
                {{ __('2. Review') }}
            </span>
            <span class="text-taupe-400">→</span>
            <span :class="currentStep === 3 ? 'bg-olive-700 text-white px-2.5 py-1 font-bold shadow-xs' : ''">
                {{ __('3. Payment') }}
            </span>
        </div>
    </div>

    @if(session('coupon_success'))
        <div class="mb-4 sm:mb-6 bg-olive-50 border border-olive-200 text-olive-900 text-xs px-4 py-3 tracking-wide">
            {{ session('coupon_success') }}
        </div>
    @endif
    @if(session('coupon_error'))
        <div class="mb-4 sm:mb-6 bg-red-50 border border-red-200 text-red-800 text-xs px-4 py-3 tracking-wide">
            {{ session('coupon_error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12">
        <!-- Main Accordion Steps Column -->
        <div class="lg:col-span-8 space-y-4 sm:space-y-6">
            <form id="checkout-form" action="{{ route('checkout.process') }}" method="POST">
                @csrf

                <!-- STEP 1: Address Selection Accordion -->
                <div class="bg-white border border-taupe-200 overflow-hidden mb-4 sm:mb-6 shadow-xs">
                    <div class="p-3.5 sm:p-6 bg-taupe-100/60 border-b border-taupe-200 flex items-center justify-between cursor-pointer"
                         @click="setStep(1)">
                        <div class="flex items-center gap-2.5 sm:gap-3">
                            <span class="w-6 h-6 rounded-full bg-olive-700 text-white text-xs flex items-center justify-center font-bold">1</span>
                            <h2 class="font-serif text-base sm:text-lg text-olive-950 font-medium">{{ __('Delivery Address Snapshot') }}</h2>
                        </div>
                        <button type="button" class="text-[11px] sm:text-xs uppercase tracking-widest text-taupe-700 hover:text-olive-950 font-semibold">
                            <span x-text="currentStep === 1 ? '{{ __('Collapse') }}' : '{{ __('Modify') }}'"></span>
                        </button>
                    </div>

                    <div x-show="currentStep === 1" x-transition class="p-3.5 sm:p-6 space-y-4 sm:space-y-6">
                        @if($savedAddresses->isNotEmpty())
                            <div class="space-y-2.5 sm:space-y-3">
                                <div class="flex items-center justify-between">
                                    <label class="block text-xs uppercase tracking-wider font-bold text-olive-950">
                                        {{ __('Saved Shipping Addresses') }}
                                    </label>
                                    <button type="button" @click="clearForNewAddress()"
                                            :class="selectedAddressId === '' ? 'text-olive-950 font-bold underline' : 'text-taupe-700 hover:text-olive-950'"
                                            class="text-xs transition-colors font-medium">
                                        {{ __('+ Add New Address') }}
                                    </button>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 sm:gap-3">
                                    @foreach($savedAddresses as $addr)
                                        <div @click="selectSavedAddress('{{ $addr->id }}')"
                                             :class="selectedAddressId == '{{ $addr->id }}' ? 'border-olive-700 bg-taupe-100/70 ring-2 ring-olive-700 shadow-sm' : 'border-taupe-200 bg-white hover:border-taupe-400'"
                                             class="border p-3 sm:p-3.5 cursor-pointer transition-all relative">
                                             <div class="flex items-center justify-between mb-1">
                                                 <span class="font-bold text-xs text-olive-950">{{ $addr->recipient_name }}</span>
                                                 <div class="flex items-center gap-1.5">
                                                     @if($addr->is_default)
                                                         <span class="text-[9px] uppercase tracking-widest bg-taupe-200 text-olive-950 px-1.5 py-0.5 font-bold">{{ __('Default') }}</span>
                                                     @endif
                                                     <span x-show="selectedAddressId == '{{ $addr->id }}'" class="text-[10px] text-olive-800 font-bold bg-taupe-200 px-1.5 py-0.5 border border-taupe-300">
                                                         {{ __('Selected') }}
                                                     </span>
                                                 </div>
                                             </div>
                                             <p class="text-[11px] sm:text-xs text-taupe-800">{{ $addr->phone_number }}</p>
                                             <p class="text-[11px] sm:text-xs text-taupe-800 truncate">{{ $addr->street_address }}</p>
                                             @if($addr->building_number || $addr->floor_apartment)
                                                 <p class="text-[10px] sm:text-[11px] text-taupe-600">
                                                     @if($addr->building_number){{ __('Building No.') }}: {{ $addr->building_number }} @endif
                                                     @if($addr->floor_apartment) • {{ __('Floor / Apartment') }}: {{ $addr->floor_apartment }}@endif
                                                 </p>
                                             @endif
                                             <p class="text-[10px] sm:text-[11px] text-taupe-600">{{ $addr->city }}، {{ $addr->governorate }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <input type="hidden" name="address_id" :value="selectedAddressId">
                        <input type="hidden" name="address_option" :value="selectedAddressId ? 'saved' : 'new'">

                        <!-- Pre-filled & Editable Address Form Fields -->
                        <div class="space-y-3.5 sm:space-y-4 bg-taupe-50 p-3.5 sm:p-6 border border-taupe-200">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between border-b border-taupe-200 pb-2.5 sm:pb-3 mb-2 gap-1">
                                <div>
                                    <h3 class="text-xs font-bold uppercase tracking-wider text-olive-950">
                                        {{ __('Recipient & Courier Details') }}
                                    </h3>
                                    <p class="text-[10px] sm:text-[11px] text-taupe-700 mt-0.5">
                                        {{ __('Data is pre-filled from your profile/previous order. You can freely edit any field below.') }}
                                    </p>
                                </div>
                                <span x-show="selectedAddressId" class="self-start sm:self-auto text-[10px] sm:text-[11px] text-olive-800 bg-white px-2 py-0.5 sm:py-1 border border-taupe-200 font-semibold">
                                    {{ __('Editing / Using Saved Address') }}
                                </span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                                <div>
                                    <label class="block text-[10px] sm:text-[11px] uppercase tracking-wider font-semibold text-olive-900 mb-1">{{ __('Recipient Name *') }}</label>
                                    <input type="text" name="recipient_name" x-model="form.recipient_name" required
                                           placeholder="{{ app()->getLocale() === 'ar' ? 'محمد ماهر' : 'Karim El-Sayed' }}"
                                           class="w-full bg-white border border-taupe-300 p-2.5 text-sm sm:text-xs text-olive-950 focus:ring-2 focus:ring-olive-700 focus:border-olive-700 rounded-none">
                                </div>
                                <div>
                                    <label class="block text-[10px] sm:text-[11px] uppercase tracking-wider font-semibold text-olive-900 mb-1">{{ __('Egyptian Phone Number *') }}</label>
                                    <input type="text" name="phone_number" x-model="form.phone_number" required
                                           placeholder="01012345678"
                                           class="w-full bg-white border border-taupe-300 p-2.5 text-sm sm:text-xs text-olive-950 focus:ring-2 focus:ring-olive-700 focus:border-olive-700 rounded-none">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                                <div>
                                    <label class="block text-[10px] sm:text-[11px] uppercase tracking-wider font-semibold text-olive-900 mb-1">{{ __('Governorate *') }}</label>
                                    <select name="governorate" x-model="selectedGov" @change="onGovChange()" required
                                            class="w-full bg-white border border-taupe-300 p-2.5 text-sm sm:text-xs text-olive-950 focus:ring-2 focus:ring-olive-700 focus:border-olive-700 rounded-none">
                                        <option value="">{{ __('Select Governorate') }}</option>
                                        <template x-for="(data, key) in locations" :key="key">
                                            <option :value="'{{ app()->getLocale() }}' === 'ar' ? data.name_ar : data.name_en"
                                                    x-text="'{{ app()->getLocale() }}' === 'ar' ? data.name_ar : data.name_en">
                                            </option>
                                        </template>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-[10px] sm:text-[11px] uppercase tracking-wider font-semibold text-olive-900 mb-1">{{ __('City / District *') }}</label>

                                    <!-- Dynamic Dropdown if cities are found and not in custom manual mode -->
                                    <div x-show="currentCities.length > 0 && !customCityMode">
                                        <select x-model="selectedCity"
                                                @change="if (selectedCity === '__other__') { customCityMode = true; selectedCity = ''; customCityText = ''; }"
                                                :name="!customCityMode ? 'city' : ''"
                                                class="w-full bg-white border border-taupe-300 p-2.5 text-sm sm:text-xs text-olive-950 focus:ring-2 focus:ring-olive-700 focus:border-olive-700 rounded-none">
                                            <option value="">{{ app()->getLocale() === 'ar' ? 'اختر المدينة / الحي' : 'Select City / District' }}</option>
                                            <template x-for="city in currentCities" :key="city">
                                                <option :value="city" x-text="city"></option>
                                            </template>
                                            <option value="__other__">{{ app()->getLocale() === 'ar' ? '+ حي / منطقة أخرى غير مذكورة' : '+ Other Area / Custom' }}</option>
                                        </select>
                                    </div>

                                    <!-- Manual text input if no cities list or in custom manual mode -->
                                    <div x-show="currentCities.length === 0 || customCityMode" class="space-y-1">
                                        <div class="flex items-center">
                                            <input type="text"
                                                   :name="currentCities.length === 0 || customCityMode ? 'city' : ''"
                                                   x-model="customCityText"
                                                   placeholder="{{ app()->getLocale() === 'ar' ? 'اكتب اسم الحي / المدينة / المركز هنا' : 'Enter city or district name' }}"
                                                   class="w-full bg-white border border-taupe-300 p-2.5 text-sm sm:text-xs text-olive-950 focus:ring-2 focus:ring-olive-700 focus:border-olive-700 rounded-none">
                                            <button type="button" x-show="currentCities.length > 0 && customCityMode"
                                                    @click="customCityMode = false; selectedCity = '';"
                                                    class="mx-2 text-[10px] text-taupe-700 hover:text-olive-950 underline whitespace-nowrap font-medium">
                                                {{ app()->getLocale() === 'ar' ? 'الرجوع للقائمة' : 'Back to list' }}
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label class="block text-[10px] sm:text-[11px] uppercase tracking-wider font-semibold text-olive-900 mb-1">{{ __('Street Address *') }}</label>
                                <input type="text" name="street_address" x-model="form.street_address" required
                                       placeholder="{{ app()->getLocale() === 'ar' ? 'اسم الشارع، بجوار علامة مميزة' : 'Street name and landmark' }}"
                                       class="w-full bg-white border border-taupe-300 p-2.5 text-sm sm:text-xs text-olive-950 focus:ring-2 focus:ring-olive-700 focus:border-olive-700 rounded-none">
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                                <div>
                                    <label class="block text-[10px] sm:text-[11px] uppercase tracking-wider font-semibold text-olive-900 mb-1">{{ __('Building No.') }}</label>
                                    <input type="text" name="building_number" x-model="form.building_number" placeholder="14"
                                           class="w-full bg-white border border-taupe-300 p-2.5 text-sm sm:text-xs text-olive-950 focus:ring-2 focus:ring-olive-700 focus:border-olive-700 rounded-none">
                                </div>
                                <div>
                                    <label class="block text-[10px] sm:text-[11px] uppercase tracking-wider font-semibold text-olive-900 mb-1">{{ __('Floor / Apartment') }}</label>
                                    <input type="text" name="floor_apartment" x-model="form.floor_apartment" placeholder="301"
                                           class="w-full bg-white border border-taupe-300 p-2.5 text-sm sm:text-xs text-olive-950 focus:ring-2 focus:ring-olive-700 focus:border-olive-700 rounded-none">
                                </div>
                            </div>

                            <div>
                                <label class="block text-[10px] sm:text-[11px] uppercase tracking-wider font-semibold text-olive-900 mb-1">{{ __('Courier Delivery Instructions / Gate Code') }}</label>
                                <textarea name="delivery_notes" rows="2" x-model="form.delivery_notes"
                                          placeholder="{{ app()->getLocale() === 'ar' ? 'ملاحظات للبوابة أو الاتصال قبل الوصول' : 'Ring intercom or call upon arrival' }}"
                                          class="w-full bg-white border border-taupe-300 p-2.5 text-sm sm:text-xs text-olive-950 focus:ring-2 focus:ring-olive-700 focus:border-olive-700 rounded-none"></textarea>
                            </div>

                            <div class="pt-1 sm:pt-2">
                                <label class="flex items-center gap-2 text-xs text-olive-900 cursor-pointer">
                                    <input type="checkbox" name="save_address" value="1" checked class="text-olive-700 focus:ring-olive-700">
                                    <span>{{ __('Save and update this address in my account for future orders') }}</span>
                                </label>
                            </div>
                        </div>

                        <div class="pt-2 sm:pt-4 flex justify-end">
                            <button type="button" @click="setStep(2)" class="w-full sm:w-auto bg-olive-700 hover:bg-olive-800 text-white px-8 py-3.5 sm:py-3 text-xs uppercase tracking-widest font-bold transition-colors shadow-md">
                                {{ __('Continue to Review') }} &larr;
                            </button>
                        </div>
                    </div>
                </div>

                <!-- STEP 2: Order Review & Variant Confirmation Accordion -->
                <div class="bg-white border border-taupe-200 overflow-hidden mb-4 sm:mb-6 shadow-xs">
                    <div class="p-3.5 sm:p-6 bg-taupe-100/60 border-b border-taupe-200 flex items-center justify-between cursor-pointer"
                         @click="setStep(2)">
                        <div class="flex items-center gap-2.5 sm:gap-3">
                            <span class="w-6 h-6 rounded-full bg-olive-700 text-white text-xs flex items-center justify-center font-bold">2</span>
                            <h2 class="font-serif text-base sm:text-lg text-olive-950 font-medium">{{ __('Garment Review & Variant Confirmation') }}</h2>
                        </div>
                        <button type="button" class="text-[11px] sm:text-xs uppercase tracking-widest text-taupe-700 hover:text-olive-950 font-semibold">
                            <span x-text="currentStep === 2 ? '{{ __('Collapse') }}' : '{{ __('Review') }}'"></span>
                        </button>
                    </div>

                    <div x-show="currentStep === 2" x-transition class="p-3.5 sm:p-6 space-y-4">
                        <div class="divide-y divide-taupe-200">
                            @foreach($cartItems as $item)
                                <div class="py-3 sm:py-4 flex items-center justify-between gap-3 sm:gap-4">
                                    <div class="flex items-center gap-3 sm:gap-4">
                                        <div class="w-14 h-18 sm:w-16 sm:h-20 shrink-0 bg-taupe-100 overflow-hidden border border-taupe-200">
                                            <img src="{{ $item->product->primary_image_url ?? $item->product->images->first()?->url ?? '' }}"
                                                 alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                                        </div>
                                        <div>
                                            <h4 class="text-xs font-semibold text-olive-950">{{ $item->product->name }}</h4>
                                            @if($item->variant)
                                                <p class="text-[10px] sm:text-[11px] text-taupe-700 tracking-wider uppercase">
                                                    {{ __('Tailored Size') }}: <strong class="text-olive-950">{{ $item->variant->size }}</strong> • {{ __('Colorway:') }} <strong class="text-olive-950">{{ $item->variant->color_name }}</strong>
                                                </p>
                                            @endif
                                            <p class="text-xs text-taupe-700">{{ $item->quantity }} &times; @currency($item->unit_price)</p>
                                        </div>
                                    </div>
                                    <span class="font-serif font-bold text-xs sm:text-sm text-olive-950 shrink-0">
                                        @currency($item->total_price)
                                    </span>
                                </div>
                            @endforeach
                        </div>

                        <div class="pt-3 sm:pt-4 flex flex-col sm:flex-row justify-between items-center gap-3">
                            <button type="button" @click="setStep(1)" class="w-full sm:w-auto text-xs text-taupe-700 hover:text-olive-950 hover:underline uppercase tracking-wider py-2">&rarr; {{ __('Back to Address') }}</button>
                            <button type="button" @click="setStep(3)" class="w-full sm:w-auto bg-olive-700 hover:bg-olive-800 text-white px-8 py-3.5 sm:py-3 text-xs uppercase tracking-widest font-bold transition-colors shadow-md">
                                {{ __('Continue to Payment') }} &larr;
                            </button>
                        </div>
                    </div>
                </div>

                <!-- STEP 3: Payment Selection Accordion -->
                <div class="bg-white border border-taupe-200 overflow-hidden mb-4 sm:mb-6 shadow-xs">
                    <div class="p-3.5 sm:p-6 bg-taupe-100/60 border-b border-taupe-200 flex items-center justify-between cursor-pointer"
                         @click="setStep(3)">
                        <div class="flex items-center gap-2.5 sm:gap-3">
                            <span class="w-6 h-6 rounded-full bg-olive-700 text-white text-xs flex items-center justify-center font-bold">3</span>
                            <h2 class="font-serif text-base sm:text-lg text-olive-950 font-medium">{{ __('Payment Selection') }}</h2>
                        </div>
                        <button type="button" class="text-[11px] sm:text-xs uppercase tracking-widest text-taupe-700 hover:text-olive-950 font-semibold">
                            <span x-text="currentStep === 3 ? '{{ __('Collapse') }}' : '{{ __('Select') }}'"></span>
                        </button>
                    </div>

                    <div x-show="currentStep === 3" x-transition class="p-3.5 sm:p-6 space-y-4 sm:space-y-6">
                        <div class="space-y-3 sm:space-y-4">
                            <!-- Cash on Delivery -->
                            <label class="block border p-3 sm:p-4 cursor-pointer transition-all"
                                   :class="paymentMethod === 'Cash on Delivery' ? 'border-olive-700 bg-taupe-100/70 ring-2 ring-olive-700 shadow-xs' : 'border-taupe-200 hover:border-taupe-400 bg-white'">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2.5 sm:gap-3">
                                        <input type="radio" name="payment_method" value="Cash on Delivery"
                                               x-model="paymentMethod"
                                               class="text-olive-700 focus:ring-olive-700">
                                        <span class="text-xs font-bold uppercase tracking-wider text-olive-950">{{ __('Cash on Delivery (COD)') }}</span>
                                    </div>
                                    <span class="text-[10px] uppercase tracking-widest text-olive-800 font-bold bg-taupe-200 px-1.5 py-0.5 border border-taupe-300">{{ __('No Gateway Fee') }}</span>
                                </div>
                                <p class="text-[11px] sm:text-xs text-taupe-700 {{ app()->getLocale() === 'ar' ? 'pr-6 sm:pr-7' : 'pl-6 sm:pl-7' }} mt-1 font-light">
                                    {{ __('Pay safely in cash directly to our luxury courier upon physical garment inspection at your doorstep.') }}
                                </p>
                            </label>

                            <!-- Credit / Debit Card -->
                            <label class="block border p-3 sm:p-4 cursor-pointer transition-all"
                                   :class="paymentMethod === 'Card' ? 'border-olive-700 bg-taupe-100/70 ring-2 ring-olive-700 shadow-xs' : 'border-taupe-200 hover:border-taupe-400 bg-white'">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2.5 sm:gap-3">
                                        <input type="radio" name="payment_method" value="Card"
                                               x-model="paymentMethod"
                                               class="text-olive-700 focus:ring-olive-700">
                                        <span class="text-xs font-bold uppercase tracking-wider text-olive-950">{{ __('Credit / Debit Card (Visa, Mastercard, Meeza)') }}</span>
                                    </div>
                                    <span class="text-[10px] uppercase tracking-widest text-taupe-700 font-semibold">{{ __('Instant Settlement') }}</span>
                                </div>
                                <div x-show="paymentMethod === 'Card'" class="mt-3 {{ app()->getLocale() === 'ar' ? 'pr-6 sm:pr-7' : 'pl-6 sm:pl-7' }} text-xs space-y-2">
                                    <p class="text-taupe-700 font-light text-[11px] sm:text-xs">{{ __('Encrypted 256-bit payment gateway tokenization. Fast & verified.') }}</p>
                                    <div class="bg-white p-2.5 border border-taupe-200 text-taupe-700 text-[11px] sm:text-xs italic">
                                        {{ app()->getLocale() === 'ar' ? 'بوابة الدفع الإلكتروني مفعّلة تجريبياً. سيتم تسجيل وتأكيد الطلب فوراً.' : 'Card payment gateway simulator active. Order will be settled and confirmed automatically.' }}
                                    </div>
                                </div>
                            </label>
                        </div>

                        <div>
                            <label class="block text-[10px] sm:text-[11px] uppercase tracking-wider font-semibold text-olive-900 mb-1">
                                {{ __('Additional Atelier Order Notes (Optional)') }}
                            </label>
                            <textarea name="order_notes" rows="2" placeholder="{{ app()->getLocale() === 'ar' ? 'أي ملاحظات خاصة بطلبك، كارت إهداء، تعليمات خاصة بالتغليف...' : 'Special packaging requests, gift card note, etc.' }}"
                                      class="w-full bg-white border border-taupe-300 p-2.5 text-sm sm:text-xs text-olive-950 focus:ring-2 focus:ring-olive-700 focus:border-olive-700 rounded-none"></textarea>
                        </div>

                        <div class="pt-3 sm:pt-4 border-t border-taupe-200 flex flex-col sm:flex-row justify-between items-center gap-3">
                            <button type="button" @click="setStep(2)" class="w-full sm:w-auto text-xs text-taupe-700 hover:text-olive-950 hover:underline uppercase tracking-wider py-2">&rarr; {{ __('Back to Review') }}</button>
                            <button type="submit"
                                     class="w-full sm:w-auto bg-olive-700 hover:bg-olive-800 text-white px-8 sm:px-10 py-3.5 sm:py-4 text-xs uppercase tracking-[0.2em] font-bold transition-colors shadow-lg">
                                {{ __('Complete Order') }} (@currency($total))
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- Right Summary & Coupon Column -->
        <div class="lg:col-span-4 space-y-6">
            <!-- Order Financial Ledger -->
            <div class="bg-white p-4 sm:p-8 border border-taupe-200 space-y-5 sm:space-y-6 sticky top-28 shadow-xs">
                <h3 class="font-serif text-lg sm:text-xl text-olive-950 font-normal border-b border-taupe-200 pb-3 sm:pb-4">
                    {{ __('Summary Breakdown') }}
                </h3>

                <!-- Coupon Application Box -->
                <div class="space-y-2">
                    <label class="block text-[10px] sm:text-[11px] uppercase tracking-widest text-taupe-700 font-semibold">
                        {{ __('Promo / Atelier Voucher Code') }}
                    </label>
                    @if($appliedDiscount)
                        <div class="bg-taupe-100/60 border border-taupe-300 p-2.5 sm:p-3 flex items-center justify-between text-xs">
                            <div>
                                <span class="font-bold text-olive-950 tracking-wider">{{ $appliedDiscount->code }}</span>
                                <span class="text-taupe-700 block text-[10px]">
                                    -{{ $appliedDiscount->type === 'percentage' ? $appliedDiscount->value . '%' : \App\Services\EgyptianLocations::currency($appliedDiscount->value) }}
                                </span>
                            </div>
                            <form action="{{ route('checkout.coupon.remove') }}" method="POST">
                                @csrf
                                <button type="submit" class="text-red-600 text-xs hover:underline uppercase tracking-wider font-semibold">
                                    {{ __('Remove') }}
                                </button>
                            </form>
                        </div>
                    @else
                        <form action="{{ route('checkout.coupon') }}" method="POST" class="flex">
                            @csrf
                            <input type="text" name="coupon_code" placeholder="WELCOME10, VIBE20..."
                                   class="flex-1 bg-white border border-taupe-300 p-2 text-xs uppercase tracking-wider focus:ring-2 focus:ring-olive-700 focus:border-olive-700 rounded-none">
                            <button type="submit" class="bg-olive-700 hover:bg-olive-800 text-white px-3.5 sm:px-4 text-xs uppercase tracking-widest font-bold transition-colors">
                                {{ __('Apply') }}
                            </button>
                        </form>
                        <p class="text-[10px] text-taupe-600 font-light">{{ app()->getLocale() === 'ar' ? 'أكواد متاحة للتجربة:' : 'Try codes:' }} <code class="text-olive-950 font-bold">WELCOME10</code>، <code class="text-olive-950 font-bold">VIBE20</code>، <code class="text-olive-950 font-bold">EID50</code></p>
                    @endif
                </div>

                <div class="space-y-2.5 sm:space-y-3 text-xs tracking-wider border-t border-taupe-200 pt-3 sm:pt-4">
                    <div class="flex justify-between text-taupe-800">
                        <span>{{ __('Subtotal') }} ({{ $cartItems->sum('quantity') }} {{ __('Garment') }})</span>
                        <span class="text-olive-950 font-bold">@currency($subtotal)</span>
                    </div>

                    @if($discountAmount > 0)
                        <div class="flex justify-between text-red-600 font-medium">
                            <span>{{ __('Voucher Discount') }}</span>
                            <span>-@currency($discountAmount)</span>
                        </div>
                    @endif

                    <div class="flex justify-between text-taupe-800">
                        <span>{{ __('Courier Shipping') }}</span>
                        @if($shippingFee == 0)
                            <span class="text-olive-800 font-bold uppercase">{{ __('Complimentary') }}</span>
                        @else
                            <span class="text-olive-950 font-semibold">@currency($shippingFee)</span>
                        @endif
                    </div>

                    <div class="border-t border-taupe-200 pt-3 sm:pt-4 flex justify-between text-sm sm:text-base font-bold text-olive-950">
                        <span class="font-serif">{{ __('Total Due') }}</span>
                        <span class="font-serif text-lg sm:text-xl">@currency($total)</span>
                    </div>
                </div>

                <div class="bg-taupe-50 p-3 sm:p-4 border border-taupe-200 text-[10px] sm:text-[11px] text-taupe-700 space-y-1">
                    <p class="font-semibold text-olive-950 uppercase tracking-wider">{{ __('Atelier Purchase Protection') }}</p>
                    <p class="font-light">{{ __('Every garment is wrapped in recycled tissue paper with an individual authentication certificate.') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
