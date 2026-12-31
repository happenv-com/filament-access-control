<?php

declare(strict_types=1);

namespace Happenv\FilamentAccessControl\Tests\Fixtures\Resources\Users\Pages;

use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Actions\ReplicateAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Pages\EditRecord;
use Happenv\FilamentAccessControl\Forms\Components\PermissionSelector;
use Happenv\FilamentAccessControl\Tests\Fixtures\Resources\Users\UserResource;

/**
 * The edit page of one user whose header also creates, replicates and edits users in a modal, each
 * with the permission field.
 */
class EditUserWithActions extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        $schema = fn (): array => [
            TextInput::make('name')->required(),
            TextInput::make('email')->required(),
            PermissionSelector::make('permissions'),
        ];

        return [
            CreateAction::make()
                ->schema($schema)
                ->mutateDataUsing(fn (array $data): array => [...$data, 'password' => 'password']),
            ReplicateAction::make()->schema($schema),
            EditAction::make()->schema($schema),
        ];
    }
}
