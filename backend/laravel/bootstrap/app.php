<?php
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        
        //
    })
    ->withExceptions(function (Exceptions $exceptions) {
        
        // 1. FormRequest ValidationException 통일
        $exceptions->renderable(function (ValidationException $e, Request $request) {
            
            if (! $request->expectsJson()) {
                return; 
            }

            return response()->json([
                'success' => false,
                'code' => 'VALIDATION_ERRROR',
                'message' => '요청 데이터가 유효하지 않습니다',
                'errors' => $e->errors(), // 필드별 에러 배열
            ], 422);
        });

        // 2) 모델 또는 라우트 리소스 없음(404)
        $exceptions->renderable(function (ModelNotFoundException | NotFoundHttpException $e, Request $request) {
            if (! $request->expectsJson()) {
                return;
            }

            return response()->json([
                'success' => false,
                'code' => 'NOT_FOUND',
                'message' => '요청하신 리소스를 찾을 수 없습니다.',
            ], 404);
        });

        // 3) 인증 실패 (로그인 안 된 상태에서 보호 자원 접근)
        $exceptions->renderable(function (AuthenticationException | AuthorizationException $e, Request $request) {
            if (! $request->expectsJson()) {
                return;
            }

            return response()->json([
                'success' => false,
                'code' => 'UNAUTHORIZED',
                'message' => '인증이 필요합니다.',
            ], 401);
        });

        // 4) 인가 실패 (권한 없음, policy / Gate 거부)
        $exceptions->renderable(function (HttpException $e, Request $request) {
            if (! $request->expectsJson()) {
                return;
            }

            return response()->json([
                'success' => false,
                'code' => 'FORBIDDEN',
                'message' => '해당 리소스에 접근할 권한이 없습니다.',
            ], 403);
        });

        // 5) 그 외 HTTP 예외 (400, 403, 500 등)
        $exceptions->renderable(function (Throwable $e, Request $request) {
            if (! $request->expectsJson()) {
                return;
            }

            return response()->json([
                'success' => false,
                'code' => 'SERVER_ERROR',
                'message' => $e->getMessage() ?: '서버에서 알 수 없는 오류가 발생했습니다.',
            ], $e->getMessage());
        });
        
        // 6) 아예 예상 못한 모든 예외
        $exceptions->renderable(function (Throwable $e, Request $request) {
            if (! $request->expectsJson()) {
                return;
            }

            if (config('app.debug')) {
                // 개발 모드: 상세 예외 정보 반환
                return response()->json([
                    'success' => false,
                    'code' => 'SERVER_ERROR',
                    'message' => $e->getMessage(),
                ], 500);
            }

            // 운영 모드: 일반 오류 메시지 반환
            // return response()->json([
            //     'success' => false,
            //     'code' => 'SERVER_ERROR',
            //     'message' => '서버에서 알 수 없는 오류가 발생했습니다.',
            // ], 500);
            // });

            
        });
    })->create();