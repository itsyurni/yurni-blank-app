<?php

namespace App\Models;

use yurni\Model;

/**
 * نموذج مثال للمستخدمين أو أي جدول آخر
 * يرث من yurni\Model للوصول لعمليات CRUD التلقائية
 */
class User extends Model
{
    /**
     * @var string اسم الجدول في قاعدة البيانات
     */
    protected string $table = 'users';

    /**
     * @var string المفتاح الأساسي للجدول
     */
    protected string $primaryKey = 'id';

    /**
     * @var bool تفعيل الحذف الناعم (Soft Deletes)
     */
    protected bool $softDeletes = false;
}
