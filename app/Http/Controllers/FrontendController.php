<?php

namespace App\Http\Controllers;

use App\Models\HomeSection;
use App\Models\ToolSection;
use App\Models\AboutSection;
use App\Models\SkillSection;
use Illuminate\Http\Request;
use App\Models\ProjectSection;
use App\Models\ExperienceSection;
use App\Models\SocialLink;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class FrontendController extends Controller
{
    public function index()
    {
        $homeSection    = HomeSection::first();
        $aboutSection   = AboutSection::first();
        $skills         = SkillSection::orderBy('id', 'DESC')->get();
        $tools          = ToolSection::orderBy('id', 'DESC')->get();
        $projects       = ProjectSection::orderBy('id', 'DESC')->get();
        $experiences    = ExperienceSection::orderBy('id', 'DESC')->get();
        $socialLinks    = SocialLink::active()->get();
        return view('index', [
            'homeSection'   => $homeSection,
            'aboutSection'  => $aboutSection,
            'skills'        => $skills,
            'tools'         => $tools,
            'projects'      => $projects,
            'experiences'   => $experiences,
            'socialLinks'   => $socialLinks,
        ]);
    }

    public function sendEmail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'message' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $adminAddress = config('mail.to.address') ?: config('mail.from.address');

        if (empty($adminAddress)) {
            return response()->json([
                'success' => false,
                'message' => 'Admin email belum dikonfigurasi.',
            ], 500);
        }

        $mailData = [
            'user_name'    => $request->name,
            'user_email'   => $request->email,
            'user_message' => $request->message,
        ];

        Mail::send('emails.contact', $mailData, function ($email) use ($request) {
            $email->to(config('mail.to.address') ?: config('mail.from.address'))
                ->from(config('mail.from.address'), config('mail.from.name'))
                ->replyTo($request->email, $request->name)
                ->subject('New Message');
        });

        return response()->json([
            'success'   => true,
            'message'   => 'Email sent successfully!',
            'data'      => $mailData,
        ]);
    }
}
