<?php

namespace App\Notifications;

use App\Models\Review;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Filament\Notifications\Notification as FilamentNotification;
use Filament\Actions\Action;
use Illuminate\Contracts\Queue\ShouldQueue;

class NewReviewNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Review $review
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return FilamentNotification::make()
            ->title('Новый отзыв')
            ->body('Отзыв на товар «' . $this->review->product->title . '» от ' . $this->review->user->name)
            ->icon('heroicon-o-chat-bubble-left')
            ->iconColor('warning')
            ->actions([
                Action::make('view')
                        ->label('Посмотреть')
                        ->url('/product/' . $this->review->product->slug)
                        ->button(),
            ])
            ->getDatabaseMessage();
    }
}