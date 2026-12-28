<?php

namespace App\Http\Requests\Quiz;

/**
 * The edit form always submits the full question payload, so the update
 * request reuses the same rules and cross-field validation as store.
 */
class UpdateQuestionRequest extends StoreQuestionRequest
{
}
