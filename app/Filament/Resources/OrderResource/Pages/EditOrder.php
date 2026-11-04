<?php

namespace App\Filament\Resources\OrderResource\Pages;

use App\Filament\Resources\OrderResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditOrder extends EditRecord
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $this->record->loadMissing(['user', 'address', 'items']);

        $data['user_name'] = $this->record->user?->name ?? '-';
        $data['user_email'] = $this->record->user?->email ?? '-';
        $data['user_phone'] = $this->record->user?->phone ?? '-';

        $data['recipient_name'] = $this->record->address?->recipient_name ?? '-';
        $data['delivery_phone'] = $this->record->address?->phone_number ?? '-';
        $data['governorate'] = $this->record->address?->governorate ?? '-';
        $data['city'] = $this->record->address?->city ?? '-';

        $addr = $this->record->address;
        $parts = $addr ? array_filter([
            $addr->street_address,
            $addr->building_number ? __('Building No.').' '.$addr->building_number : null,
            $addr->floor_apartment ? __('Floor / Apartment').' '.$addr->floor_apartment : null,
        ]) : [];
        $data['street_address'] = implode('، ', $parts) ?: '-';
        $data['delivery_notes'] = $this->record->address?->notes ?? '-';

        return $data;
    }
}
