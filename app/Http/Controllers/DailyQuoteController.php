<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Http;

class DailyQuoteController extends Controller
{
    public function index()
    {
        return inertia('DailyQuotes/Index');
    }

    public function fetchQuotes(Request $request)
    {
        if ($request->header('SECRET_TOKEN') !== env('SECRET_TOKEN')) {
            return response()->json([
                'message' => 'Unauthorized: check your secret token', 'code' => Response::HTTP_UNAUTHORIZED
            ], Response::HTTP_UNAUTHORIZED);
        }

        $res = Http::get('https://zenquotes.io/api/quotes');

        if ($res->failed()) {
            return response()->json(
                ['message' => 'Failed to fetch daily quotes', 'code' => Response::HTTP_INTERNAL_SERVER_ERROR],
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }

        $quotes = collect($res->json())->values();

        info($quotes->toArray());

        return response()->json($quotes);
    }
}
