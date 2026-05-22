<?php

namespace App\Services;

use App\Mail\DealProposalMail;
use App\Models\Deal;
use App\Models\DealProposal;
use App\Models\DealProposalSend;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class DealProposalService
{
    public function store(Deal $deal, UploadedFile $file, User $user): DealProposal
    {
        $path = $file->store('proposals/'.$deal->tenant_id, 'local');

        return DealProposal::create([
            'tenant_id' => $deal->tenant_id,
            'deal_id' => $deal->id,
            'uploaded_by' => $user->id,
            'file_path' => $path,
            'original_name' => $file->getClientOriginalName(),
        ]);
    }

    public function send(Deal $deal, DealProposal $proposal, User $user, string $toEmail, string $subject, string $body): DealProposalSend
    {
        Mail::to($toEmail)->send(new DealProposalMail($subject, $body, $proposal));

        $send = DealProposalSend::create([
            'deal_id' => $deal->id,
            'deal_proposal_id' => $proposal->id,
            'sent_by' => $user->id,
            'to_email' => $toEmail,
            'subject' => $subject,
            'body' => $body,
            'sent_at' => now(),
        ]);

        $deal->update(['last_activity_at' => now()]);
        app(AuditLogService::class)->log('proposal.sent', $deal, ['to' => $toEmail, 'proposal_id' => $proposal->id]);

        return $send;
    }

    public function defaultEmailBody(Deal $deal): string
    {
        $name = $deal->person?->name ?? $deal->entity?->name ?? 'Cliente';

        return "Exmo(a). Sr(a). {$name},\n\nSegue em anexo a nossa proposta comercial referente a «{$deal->title}».\n\nFicamos ao dispor para qualquer esclarecimento.\n\nCom os melhores cumprimentos,\n".auth()->user()->name;
    }
}
