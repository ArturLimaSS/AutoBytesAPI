<?php

namespace App\Handler;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Http;

class ResponseHandler
{
    public static function success(string $message = "Sucesso", array $response): JsonResponse
    {
        return response()->json(array_merge(
            ["message" => $message],
            $response
        ), 200);
    }

    public static function error(string $message, \Throwable $th, ?int $code): JsonResponse
    {
        if (!isset($message)) {
            $message = $th->getMessage();
        }

        $code = $code ?? 500;

        $debug = config('app.debug');

        $obj = [
            "message" => $message,
            "error" => $debug ? $th->getMessage() : null,
            "file" => $debug ? $th->getFile() : null,
            "line" => $debug ? $th->getLine() : null,
            "code" => $debug ? $th->getCode() : null,
            "trace" => $debug ? $th->getTrace() : null,
        ];

        // self::notifyDiscord($obj);

        return response()->json(
            $obj
            ,
            $code
        );

    }

    // private static function notifyDiscord(array $obj): void
    // {
    //     $codigosIgnorados = [400, 401, 403, 404, 422];

    //     if (in_array($obj['code'], $codigosIgnorados))
    //         return;

    //     $webhookUrl = env('DISCORD_WEBHOOK_URL');
    //     if (!$webhookUrl)
    //         return;

    //     $json_pretty = json_encode($obj, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

    //     Http::post($webhookUrl, [
    //         'username' => 'GranjaSmart BOT',
    //         'content' => "**Erro no sistema**",
    //         'embeds' => [
    //             [
    //                 'title' => $obj['message'],
    //                 'description' => "```json\n$json_pretty\n```",
    //                 'color' => hexdec('FF0000'),
    //             ]
    //         ],
    //     ]);
    // }
}