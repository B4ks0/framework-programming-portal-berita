<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class NewsSlugTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_form_rejects_a_colliding_or_empty_slug(): void
    {
        $this->actingAs($this->admin());
        Category::create(['name' => 'Ruang Publik', 'slug' => 'ruang-publik']);

        foreach (['Ruang Publik!', '!!!'] as $name) {
            $this->from(route('admin.categories.create'))
                ->post(route('admin.categories.store'), ['name' => $name])
                ->assertRedirect(route('admin.categories.create'))
                ->assertSessionHasErrors('name');
        }

        $this->assertDatabaseCount('categories', 1);
    }

    public function test_post_form_rejects_a_colliding_slug_and_accepts_the_same_slug_on_edit(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin);
        $category = Category::create(['name' => 'Nasional', 'slug' => 'nasional']);
        $post = $admin->posts()->create([
            'category_id' => $category->id,
            'title' => 'Ruang Publik',
            'slug' => 'ruang-publik',
            'body' => 'Isi berita awal.',
        ]);
        $input = [
            'category_id' => $category->id,
            'title' => 'Ruang Publik!',
            'body' => 'Isi berita yang sudah disunting.',
        ];

        $this->from(route('admin.posts.create'))
            ->post(route('admin.posts.store'), $input)
            ->assertRedirect(route('admin.posts.create'))
            ->assertSessionHasErrors('title');

        $this->put(route('admin.posts.update', $post), $input)
            ->assertRedirect(route('admin.posts.index'));

        $this->assertDatabaseCount('posts', 1);
        $this->assertSame('ruang-publik', $post->refresh()->slug);
        $this->assertSame($input['title'], $post->title);
    }

    private function admin(): User
    {
        return User::factory()->create()->assignRole(Role::create(['name' => 'admin']));
    }
}
