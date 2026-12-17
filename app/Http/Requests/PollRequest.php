<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PollRequest extends FormRequest
{
    public function rules(): array
    {
        return ['title' => 'required|string|min:3|max:255', 'description' => 'required|string|max:2000', 'category_id' => 'required|integer|exists:categories,id', 'starts_at' => 'nullable|date', 'ends_at' => 'nullable|date'.($this->starts_at ? '|after:starts_at' : ''), 'questions' => 'required|array|list|min:1', 'questions.*' => 'required|array', 'questions.*.id' => 'nullable|integer', 'questions.*.type' => 'required|in:single,multiple,text,scale', 'questions.*.text' => 'required|string|min:3|max:255', 'questions.*.required' => 'sometimes|boolean', 'questions.*.condition' => 'nullable|string', 'questions.*.options' => 'sometimes|array|list', 'questions.*.options.*' => 'required|array', 'questions.*.options.*.id' => 'nullable|integer', 'questions.*.options.*.text' => 'required|string|max:128', 'questions.*.scale_max' => 'nullable|integer|in:5,10', 'questions.*.min_choices' => 'nullable|integer|min:1|max:6', 'questions.*.max_choices' => 'nullable|integer|min:1|max:6'];
    }

    public function prepareForValidation()
    {
        if (is_string($this->questions)) {
            $this->merge(['questions' => json_decode($this->questions, true)]);
        }
        if (is_array($this->questions)) {
            $this->merge(['questions' => collect($this->questions)->map(function ($q) {
                if (is_array($q)) {
                    array_walk_recursive($q, function (&$v) {
                        if (is_string($v)) {
                            $v = trim($v);
                        }
                    });
                }

                return $q;
            })->all()]);
        }
    }

    public function after()
    {
        return [function ($v) {
            if ($v->errors()->count()) {
                return;
            }
            foreach ($this->questions as $i => $q) {
                $err = fn ($k, $s) => $v->errors()->add("questions.$i.$k", $s);
                $n = count($q['options'] ?? []);
                if (in_array($q['type'], ['single', 'multiple']) ? ($n < 2 || $n > 6) : $n !== 0) {
                    $err('options', 'Проверьте количество вариантов (для выбора от 2 до 6).');
                }
                $seen = [];
                foreach ($q['options'] ?? [] as $j => $o) {
                    $key = mb_strtolower($o['text']);
                    if (isset($seen[$key])) {
                        $err("options.$j.text", 'Повтор варианта');
                    }
                    $seen[$key] = 1;
                }
                if ($q['type'] === 'multiple' ? (! isset($q['min_choices'],$q['max_choices']) || $q['min_choices'] > $q['max_choices'] || $q['max_choices'] > $n) : (isset($q['min_choices']) || isset($q['max_choices']))) {
                    $err('min_choices', 'Проверьте границы выбора');
                }
                if (($q['type'] === 'scale') !== isset($q['scale_max'])) {
                    $err('scale_max', 'Проверьте шкалу');
                }
                if (isset($q['condition']) && $q['condition'] !== '') {
                    $c = $q['condition'];
                    if (! preg_match('/^(\d+):(\d+)$/D', $c, $m) || $m[1] >= $i || ($this->questions[$m[1]]['type'] ?? '') !== 'single' || ! isset($this->questions[$m[1]]['options'][$m[2]])) {
                        $err('condition', 'Укажите вариант предыдущего вопроса');
                    }
                }
            }
        }];
    }
}