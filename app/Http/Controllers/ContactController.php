<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

final class ContactController
{
    public function show(Request $request): View
    {
        $topics = config('qma.enquiry_topics');
        $topic = $request->query('topic');

        return view('pages.contact', [
            'topics' => $topics,
            'topic' => is_string($topic) && isset($topics[$topic]) ? $topic : 'general',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        abort_if($request->filled('website'), 422, 'This enquiry could not be submitted.');

        $topics = config('qma.enquiry_topics');
        $fields = $request->only('name', 'email', 'phone', 'topic', 'subject', 'message');
        $validator = Validator::make($fields, [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'max:254', 'email:rfc'],
            'phone' => ['nullable', 'string', 'max:25', 'regex:/\A(?=(?:\D*\d){7,15}\D*\z)\+?[0-9 ()-]+\z/'],
            'topic' => ['required', Rule::in(array_keys($topics))],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['nullable', 'string', 'max:3000'],
        ], [
            'phone.regex' => 'Enter a phone number using digits, spaces, parentheses, or hyphens.',
        ]);

        if ($validator->fails()) {
            return $this->formRedirect()->withErrors($validator)->withInput($fields);
        }

        $data = $validator->validated();
        $transport = config('mail.mailers.'.config('mail.default').'.transport');
        $preview = app()->isLocal() && in_array($transport, ['log', 'array'], true);
        if (! $preview && $transport !== 'smtp') {
            return $this->unavailable($data);
        }

        $topic = $topics[$data['topic']];
        $text = implode("\n", [
            'Name: '.$data['name'],
            'Email: '.$data['email'],
            'Phone: '.($data['phone'] ?? 'Not provided'),
            'Topic: '.$topic,
            'Subject: '.$data['subject'],
            '',
            $data['message'] ?? 'No additional message provided.',
        ]);

        try {
            Mail::mailer($preview ? 'array' : config('mail.default'))->raw($text, function (Message $message) use ($data, $topic): void {
                $message->to(config('qma.email'))
                    ->replyTo($data['email'])
                    ->subject('QMA website enquiry | '.$topic);
            });
        } catch (TransportExceptionInterface $exception) {
            Log::warning('The QMA contact mail transport could not send an enquiry.', ['exception_type' => $exception::class]);

            return $this->unavailable($data);
        }

        return $this->formRedirect($data['topic'])
            ->with('enquiry_status', $preview
                ? 'Your submission passed validation in the local preview. No email was sent.'
                : 'Your enquiry was sent to QMA.');
    }

    private function unavailable(array $data): RedirectResponse
    {
        return $this->formRedirect($data['topic'])->withInput($data)->withErrors([
            'delivery' => 'The contact form is temporarily unavailable. Please email the QMA Secretary directly.',
        ]);
    }

    private function formRedirect(?string $topic = null): RedirectResponse
    {
        $parameters = $topic ? ['topic' => $topic] : [];

        return redirect()->to(route('contact', $parameters).'#enquiry');
    }
}
