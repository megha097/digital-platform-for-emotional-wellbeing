<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\BlogLike;
use App\Models\BlogView;
use App\Models\Expert;
use App\Models\ExpertCourse;
use App\Models\ExpertSession;
use App\Models\Message;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DummySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    : void
    {
        Schema::disableForeignKeyConstraints();
        BlogLike::query()->truncate();
        BlogView::query()->truncate();
        Blog::query()->truncate();
        Message::query()->truncate();
        DB::table('course_session')->truncate();
        ExpertCourse::query()->truncate();
        ExpertSession::query()->truncate();
        Expert::query()->truncate();
        User::query()->truncate();
        User::factory(10)->create();
        Schema::enableForeignKeyConstraints();
    }
}
