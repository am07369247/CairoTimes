<?php

namespace App\Jobs;

use App\Mail\VerifyEmailMail;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeEncrypted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

//ShouldQueue Tells Laravel to push this job onto a queue worker rather than running it immediately during the HTTP request.
// ShouldBeEncrypted Encrypts the serialized job payload in the queue store (useful when payloads carry user data)
class SendVerificationEmailJob implements ShouldQueue, ShouldBeEncrypted
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public User $user,
        public string $url
    ) {}

    public function handle(): void
    {
        Mail::to($this->user)->send(
            new VerifyEmailMail($this->user, $this->url)
        );
    }
}
