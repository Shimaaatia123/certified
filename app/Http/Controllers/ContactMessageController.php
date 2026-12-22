<?php

namespace App\Http\Controllers;

use App\Models\Contact_Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class ContactMessageController extends Controller
{
    public function index()
    {
        return view('Contact_Message', ['contact' => Contact_Message::all()]);
    }

    public function show($id)
    {
        return view('Contact_Message.show', ['contact' => Contact_Message::findOrFail($id)]);
    }

    public function create()
    {
        return view('Contact_Message.create');
    }

    public function edit($id)
    {
        return view('Contact_Message.edit', ['contact' => Contact_Message::findOrFail($id)]);
    }

    /** Validation rules shared by the public form and the admin forms. */
    private function messageRules(): array
    {
        return [
            'name'    => ['required', 'string', 'min:3', 'max:255'],
            'email'   => ['required', 'email', 'max:255'],
            'subject' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ];
    }

    /** Public contact form: save the message, then email it. */
    public function send(Request $request)
    {
        // Honeypot: real visitors never see this field.
        if ($request->filled('website')) {
            return response()->json(['reference' => '#00000']);
        }

        $validator = Validator::make($request->all(), $this->messageRules());

        if ($validator->fails()) {
            return $request->expectsJson()
                ? response()->json(['errors' => $validator->errors()], 422)
                : redirect()->to(route('contact') . '#contact-form')->withErrors($validator)->withInput();
        }

        $data = $validator->validated();
        $contact = Contact_Message::create($data + ['status' => 'new']);

        try {
            Mail::raw(
                "From: {$data['name']} <{$data['email']}>\n\n{$data['message']}",
                fn ($mail) => $mail->to(config('mail.contact_to'))
                    ->replyTo($data['email'], $data['name'])
                    ->subject('Certified contact: ' . ($data['subject'] ?? 'New message'))
            );
        } catch (\Throwable $e) {
            report($e); // The message is already saved in the dashboard.
        }

        return $request->expectsJson()
            ? response()->json(['reference' => '#' . str_pad($contact->id, 5, '0', STR_PAD_LEFT)])
            : redirect()->route('contact')->with('contact_message', __('contact.success'));
    }

    /** Admin dashboard: create a message. */
    public function store(Request $request)
    {
        $data = $request->validate($this->messageRules());
        Contact_Message::create($data + ['status' => 'new']);

        return redirect()->route('admin.dashboard')
            ->with('contacts_message', 'Contact Message Created Successfully ✨');
    }

    public function update(Request $request, $id)
    {
        $contact = Contact_Message::findOrFail($id);
        $contact->update($request->validate($this->messageRules() + ['status' => ['required']]));

        return redirect()->route('admin.dashboard')
            ->with('contacts_message', 'Contact Message Updated Successfully ✨');
    }

    public function delete($id)
    {
        Contact_Message::findOrFail($id)->delete();

        return redirect()->route('admin.dashboard')
            ->with('contacts_message', 'Contact_Message Deleted Successfully✨');
    }
}