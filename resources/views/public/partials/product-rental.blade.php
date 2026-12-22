<div class="space-y-1">
    <p class="break-words font-semibold tabular-nums">{{ $product->formattedPrice() }} / {{ $product->rentalUnit() }} / hari</p>
    <p class="text-sm text-gray-600">Minimum {{ $product->minimum_quantity }} {{ $product->rentalUnit() }}</p>
</div>
