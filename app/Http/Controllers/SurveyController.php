<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubmitRequest;
use App\Models\Response;
use App\Services\SubmissionService;
use Illuminate\Support\Facades\DB;

class SurveyController
{
    public function __construct(private SubmissionService $service) {}

    public function show($code)
    {
        if (session()->pull("thanks.$code")) {
            return view('notice', ['message' => 'Спасибо за прохождение опроса']);
        }
        $l = $this->service->access($code);
        if (request()->cookie("done_$code")) {
            return view('notice', ['message' => 'Вы уже прошли этот опрос']);
        }
        if (! request()->cookie("visit_$code")) {
            $l->increment('visits');
            cookie()->queue("visit_$code", '1', 30);
        }
        $p = $l->poll->load('category', 'questions.options');
        $nonce = session("forms.$code.nonce") ?? bin2hex(random_bytes(20));
        if (! session()->has("forms.$code")) {
            session(["forms.$code" => ['nonce' => $nonce, 'start' => time(), 'questions' => $p->questions]]);
        } else {
            $p->setRelation('questions', session("forms.$code.questions"));
        }

        return view('survey', compact('p', 'nonce'));
    }

    public function send($code)
    {
        $r = request();
        $result = DB::transaction(function () use ($r, $code) {
            $l = $this->service->access($code, true);
            if ($r->cookie("done_$code")) {
                return false;
            }
            $r = app(SubmitRequest::class);
            if (Response::whereNonce($r->nonce)->whereLinkId($l->id)->lockForUpdate()->first()) {
                return false;
            }
            $form = session("forms.$code");
            abort_unless($form && hash_equals($form['nonce'], $r->nonce), 422, 'Обновите форму');
            $rows = $this->service->validateAnswers($form['questions'], $r->input('answers') ?? []);
            $l->poll->setRelation('questions', $form['questions']);
            $this->service->persist($l, $rows, time() - $form['start'], $r->nonce, $r->ip(), (string) $r->userAgent(), now());

            return true;
        });
        if (! $result) {
            return view('notice', ['message' => 'Вы уже прошли этот опрос']);
        }
        session()->forget("forms.$code");
        cookie()->queue("done_$code", '1', 2628000);

        return redirect("/$code")->with("thanks.$code",true);
    }
}
