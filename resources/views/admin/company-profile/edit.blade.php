<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-semibold text-gray-800">
            Profil & Kontak
        </h1>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <a href="{{ route('dashboard') }}"
               class="mb-6 inline-block py-2 text-sm text-blue-700 underline">
                Kembali ke Dashboard
            </a>

            @if (session('success'))
                <div role="status"
                     class="mb-6 rounded-md bg-green-50 p-4 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST"
                  action="{{ route('admin.company-profile.update') }}"
                  enctype="multipart/form-data"
                  class="space-y-6 rounded-lg bg-white p-6 shadow-sm">
                @csrf
                @method('PATCH')

                @php
                    $inputs = [
                        'name' => ['label' => 'Nama usaha', 'type' => 'text'],
                        'service_area' => ['label' => 'Wilayah layanan', 'type' => 'text'],
                        'whatsapp' => ['label' => 'WhatsApp bisnis', 'type' => 'tel'],
                        'email' => ['label' => 'Email bisnis', 'type' => 'email'],
                    ];
                @endphp

                @foreach ($inputs as $field => $input)
                    <div>
                        <label for="{{ $field }}"
                               class="block text-sm font-medium text-gray-700">
                            {{ $input['label'] }}
                        </label>

                        <input id="{{ $field }}"
                               name="{{ $field }}"
                               type="{{ $input['type'] }}"
                               value="{{ old($field, $profile->$field) }}"
                               required
                               @if ($field === 'whatsapp')
                                   aria-describedby="whatsapp-help"
                               @endif
                               class="mt-1 block w-full rounded-md border-gray-300
                                      shadow-sm focus:border-blue-600
                                      focus:ring-blue-600">

                        @if ($field === 'whatsapp')
                            <p id="whatsapp-help" class="mt-2 text-sm text-gray-500">
                                Gunakan format 628, tanpa tanda +, spasi, atau tanda hubung.
                            </p>
                        @endif

                        @error($field)
                            <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>
                @endforeach

                @php
                    $textareas = [
                        'introduction' => 'Pengenalan singkat untuk beranda',
                        'description' => 'Deskripsi usaha dan layanan',
                        'address' => 'Alamat usaha (opsional)',
                    ];
                @endphp

                @foreach ($textareas as $field => $label)
                    <div>
                        <label for="{{ $field }}"
                               class="block text-sm font-medium text-gray-700">
                            {{ $label }}
                        </label>

                        <textarea id="{{ $field }}"
                                  name="{{ $field }}"
                                  rows="{{ $field === 'description' ? 6 : 3 }}"
                                  @required($field !== 'address')
                                  class="mt-1 block w-full rounded-md border-gray-300
                                         shadow-sm focus:border-blue-600
                                         focus:ring-blue-600">{{ old($field, $profile->$field) }}</textarea>

                        @error($field)
                            <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>
                @endforeach

                <div>
                    <label for="hero_image"
                           class="block text-sm font-medium text-gray-700">
                        Foto utama beranda (opsional)
                    </label>

                    @if ($profile->hero_image)
                        <img src="{{ asset('storage/' . $profile->hero_image) }}"
                             alt="Foto utama beranda saat ini"
                             class="mt-3 h-48 w-full rounded-md object-cover">
                    @endif

                    <input id="hero_image"
                           name="hero_image"
                           type="file"
                           accept="image/jpeg,image/png,image/webp"
                           aria-describedby="hero-image-help"
                           class="mt-3 block w-full text-sm">

                    <p id="hero-image-help" class="mt-2 text-sm text-gray-500">
                        JPG, PNG, atau WebP. Maksimal 2 MB.
                        Pilih foto baru untuk mengganti foto yang tersimpan.
                    </p>

                    @error('hero_image')
                        <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                        class="min-h-11 rounded-md bg-blue-800 px-5 py-3
                               font-medium text-white hover:bg-blue-900
                               focus-visible:outline focus-visible:outline-2
                               focus-visible:outline-offset-2
                               focus-visible:outline-blue-700">
                    Simpan Profil
                </button>
            </form>
        </div>
    </div>
</x-app-layout>