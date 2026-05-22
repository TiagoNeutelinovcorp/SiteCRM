<?php

use App\Http\Controllers\AiSuggestionController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\AutomationRuleController;
use App\Http\Controllers\CalendarEventController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DealActivityController;
use App\Http\Controllers\DealController;
use App\Http\Controllers\DealFollowUpController;
use App\Http\Controllers\DealProposalController;
use App\Http\Controllers\EntityController;
use App\Http\Controllers\LeadFormController;
use App\Http\Controllers\PersonController;
use App\Http\Controllers\ProductStatisticsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicLeadFormController;
use App\Http\Controllers\TwoFactorController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::get('/f/{slug}', [PublicLeadFormController::class, 'show'])->name('public.lead-form');
Route::post('/f/{slug}', [PublicLeadFormController::class, 'submit'])->name('public.lead-form.submit');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::resource('entities', EntityController::class);
    Route::resource('people', PersonController::class);
    Route::resource('deals', DealController::class);
    Route::patch('deals/{deal}/stage', [DealController::class, 'updateStage'])->name('deals.update-stage');

    Route::post('deals/{deal}/proposals', [DealProposalController::class, 'store'])->name('deals.proposals.store');
    Route::post('deals/{deal}/proposals/{proposal}/send', [DealProposalController::class, 'send'])->name('deals.proposals.send');
    Route::post('deals/{deal}/follow-up/cancel', [DealFollowUpController::class, 'cancel'])->name('deals.follow-up.cancel');
    Route::post('deals/{deal}/activities', [DealActivityController::class, 'store'])->name('deals.activities.store');

    Route::get('calendar', [CalendarEventController::class, 'index'])->name('calendar.index');
    Route::post('calendar', [CalendarEventController::class, 'store'])->name('calendar.store');
    Route::patch('calendar/{calendarEvent}', [CalendarEventController::class, 'update'])->name('calendar.update');
    Route::delete('calendar/{calendarEvent}', [CalendarEventController::class, 'destroy'])->name('calendar.destroy');

    Route::get('products/statistics', [ProductStatisticsController::class, 'index'])->name('products.statistics');
    Route::get('products/statistics/export', [ProductStatisticsController::class, 'export'])->name('products.statistics.export');
    Route::get('products/{product}', [ProductStatisticsController::class, 'show'])->name('products.show');

    Route::resource('automations', AutomationRuleController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('lead-forms', LeadFormController::class)->except(['show', 'destroy']);

    Route::get('chat', [ChatController::class, 'index'])->name('chat.index');
    Route::post('chat/ask', [ChatController::class, 'ask'])->name('chat.ask');
    Route::post('chat/stream', [ChatController::class, 'stream'])->name('chat.stream');

    Route::get('ai/suggestions', [AiSuggestionController::class, 'index'])->name('ai.index');
    Route::post('ai/suggestions/{aiSuggestion}/accept', [AiSuggestionController::class, 'accept'])->name('ai.accept');
    Route::post('ai/suggestions/{aiSuggestion}/defer', [AiSuggestionController::class, 'defer'])->name('ai.defer');
    Route::post('ai/suggestions/{aiSuggestion}/archive', [AiSuggestionController::class, 'archive'])->name('ai.archive');

    Route::get('audit-logs', [AuditLogController::class, 'index'])->name('audit.index');

    Route::get('two-factor', [TwoFactorController::class, 'show'])->name('two-factor.show');
    Route::post('two-factor/enable', [TwoFactorController::class, 'enable'])->name('two-factor.enable');
    Route::post('two-factor/confirm', [TwoFactorController::class, 'confirm'])->name('two-factor.confirm');
    Route::delete('two-factor', [TwoFactorController::class, 'destroy'])->name('two-factor.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
