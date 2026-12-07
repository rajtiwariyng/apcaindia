<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * News items (table `tbl_news`, added 2026-12-07; see database/schema/2026-12-07_create_tbl_news.sql).
 * Timestamps are written by the admin controller, like the legacy tables.
 */
class News extends Model
{
    protected $table = 'tbl_news';

    public $timestamps = false;

    protected $guarded = ['id'];
}
