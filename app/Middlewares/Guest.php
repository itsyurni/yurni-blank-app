<?php

namespace App\Middlewares;

use yurni\Http\Request;
use yurni\Http\Response;

/**
 * وسيط برمجي (Middleware) للتحقق من الضيوف
 * يمكن استخدامه لمنع المستخدمين المسجلين من الوصول لصفحات معينة (مثل Login)
 */
class Guest
{
    /**
     * تنفيذ الوسيط البرمجي
     * 
     * @param Request $request
     * @param Response $response
     * @return bool يعيد true للاستمرار أو يقوم بإعادة التوجيه
     */
    public function __invoke(Request $request, Response $response): bool
    {
        // مثال: إذا كان المستخدم مسجلاً، قم بإعادته للرئيسية
        // if (session('user_id')) {
        //     $response->redirect('/');
        //     return false; 
        // }

        return true;
    }
}
