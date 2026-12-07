<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Courses (2026-12-07): unpublished courses are "not found"; the APCA Programs menu is built
 * from courses.show_in_menu / menu_order / menu_title and edited in Admin > Manage Coursepage.
 * Local DB from .env inside a rolled-back transaction.
 */
class CourseMenuTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->useLocalMysqlDatabase();
        if (! DB::getSchemaBuilder()->hasColumn('courses', 'show_in_menu')) {
            $this->markTestSkipped('run database/schema/2026-12-07_courses_menu_columns.sql');
        }
        DB::connection('mysql')->beginTransaction();
    }

    protected function tearDown(): void
    {
        DB::connection('mysql')->rollBack();
        parent::tearDown();
    }

    /** [slug => name] of the APCA Programs menu on a page. */
    private function menuOn(string $url): array
    {
        $html = $this->get($url)->assertOk()->getContent();
        preg_match('#single-column-menu">\s*<div class="row">\s*<ul>(.*?)</ul>#s', $html, $m);
        preg_match_all('#href="[^"]*/course/([^"]+)">([^<]+)</a>#', $m[1] ?? '', $items, PREG_SET_ORDER);

        return array_map(fn ($i) => [$i[1], html_entity_decode($i[2])], $items);
    }

    public function test_unpublished_course_is_not_found(): void
    {
        $course = DB::table('courses')->where('status', 1)->first();
        $this->get('/course/'.$course->slug)->assertOk();
        DB::table('courses')->where('id', $course->id)->update(['status' => 0]);
        $this->get('/course/'.$course->slug)->assertNotFound();
        $this->get('/sitemap.xml')->assertDontSee('/course/'.$course->slug.'<', false);
    }

    public function test_menu_follows_the_database_on_every_header(): void
    {
        DB::table('courses')->update(['show_in_menu' => 0]);
        $a = DB::table('courses')->where('status', 1)->orderBy('id')->first();
        $b = DB::table('courses')->where('status', 1)->orderBy('id')->skip(1)->first();
        $off = DB::table('courses')->where('status', 1)->orderBy('id')->skip(2)->first();
        DB::table('courses')->where('id', $a->id)->update(['show_in_menu' => 1, 'menu_order' => 2, 'menu_title' => 'Test Menu Name A']);
        DB::table('courses')->where('id', $b->id)->update(['show_in_menu' => 1, 'menu_order' => 1, 'menu_title' => '']);
        DB::table('courses')->where('id', $off->id)->update(['show_in_menu' => 1, 'menu_order' => 3, 'status' => 0]);

        $expected = [[$b->slug, $b->title], [$a->slug, 'Test Menu Name A']];
        foreach (['/', '/faq', '/bangalore'] as $url) { // header-home, header, header-fixed
            $this->assertSame($expected, $this->menuOn($url), $url);
        }
    }

    public function test_admin_saves_menu_fields(): void
    {
        $course = DB::table('courses')->where('status', 1)->orderBy('id')->first();
        $this->withSession(['sessionadmin' => ['userid' => 1, 'name' => 'Test Admin', 'email' => 'test@example.com']])
            ->post('/admin/coursepage/addupdate', [
                'uniqueid' => $course->uniqueid, 'title' => $course->title, 'slug' => $course->slug,
                'duration' => $course->duration, 'schedule' => $course->schedule, 'overview' => $course->overview,
                'image_name' => $course->image, 'imagePath' => $course->image, 'publishingStatus' => '1',
                'show_in_menu' => '1', 'menu_title' => 'Test Short Name', 'menu_order' => '7',
            ])->assertJson(['status' => '200']);

        $saved = DB::table('courses')->where('id', $course->id)->first();
        $this->assertSame([1, 'Test Short Name', 7], [(int) $saved->show_in_menu, $saved->menu_title, (int) $saved->menu_order]);
        $this->assertContains([$course->slug, 'Test Short Name'], $this->menuOn('/faq'));
    }
}
