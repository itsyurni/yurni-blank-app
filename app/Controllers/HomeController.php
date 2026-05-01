<?php

namespace App\Controllers;

use yurni\Http\Request;
use yurni\Http\Response;
use yurni\Controller;

class HomeController extends Controller
{
    /**
     * الصفحة الرئيسية للموقع - تصميم احترافي
     */
    public function index(Request $request, Response $response)
    {
        return $this->render('home', [
            'title' => 'Yurni - الإبداع يبدأ من هنا',
            'message' => 'مساحة المبدعين، مدعومة بـ Yurni'
        ]);
    }
}
