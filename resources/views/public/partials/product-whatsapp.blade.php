@if ($companyProfile)
    @php
        $draft = "Halo {$companyProfile->name}, saya ingin menanyakan ketersediaan {$product->name}.\nTanggal acara: \nJumlah {$product->rentalUnit()}: ";
    @endphp
    <a href="{{ $companyProfile->whatsappUrl($draft) }}"
       class="{{ $buttonClasses ?? 'inline-flex min-h-11 items-center rounded-md bg-blue-800 px-4 py-2 text-white hover:bg-blue-900' }}"
       aria-label="Tanya {{ $product->name }} via WhatsApp">Tanya via WhatsApp</a>
@endif
