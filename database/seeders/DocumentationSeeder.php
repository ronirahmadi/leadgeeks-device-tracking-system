<?php

namespace Database\Seeders;

use App\Enums\DocumentationStatus;
use App\Enums\FaqStatus;
use App\Models\Documentation;
use App\Models\DocumentationCategory;
use App\Models\Faq;
use App\Models\ReleaseNote;
use App\Models\User;
use Database\Seeders\Documentation\DocumentationArticleCatalog;
use Database\Seeders\Documentation\FaqCatalog;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DocumentationSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('email', 'admin@leadgeeks.com')->first();

        $categories = [
            ['name' => 'Getting Started', 'slug' => 'getting-started', 'sort_order' => 1, 'description' => 'Universal guides for all users.'],
            ['name' => 'System Administration', 'slug' => 'system-administration', 'sort_order' => 2, 'description' => 'Super administrator platform guide.'],
            ['name' => 'Administration Guide', 'slug' => 'administration-guide', 'sort_order' => 3, 'description' => 'Administrator operational handbook.'],
            ['name' => 'IT Operations Guide', 'slug' => 'it-operations-guide', 'sort_order' => 4, 'description' => 'IT staff workflows and procedures.'],
            ['name' => 'Employee Guide', 'slug' => 'employee-guide', 'sort_order' => 5, 'description' => 'Employee self-service and responsibilities.'],
        ];

        $activeSlugs = collect($categories)->pluck('slug')->all();

        DocumentationCategory::query()
            ->whereNotIn('slug', $activeSlugs)
            ->update(['is_active' => false]);

        foreach ($categories as $cat) {
            DocumentationCategory::query()->updateOrCreate(
                ['slug' => $cat['slug']],
                [
                    'name' => $cat['name'],
                    'sort_order' => $cat['sort_order'],
                    'description' => $cat['description'],
                    'is_active' => true,
                ],
            );
        }

        $rolesByName = Role::query()
            ->where('guard_name', 'web')
            ->whereIn('name', ['super-admin', 'admin', 'it-staff', 'employee'])
            ->pluck('id', 'name');

        $catalogSlugs = [];

        foreach (DocumentationArticleCatalog::articles() as $article) {
            $category = DocumentationCategory::query()->where('slug', $article['category'])->first();
            if (! $category) {
                continue;
            }

            $roleIds = collect($article['roles'] ?? [])
                ->map(fn (string $name) => $rolesByName[$name] ?? null)
                ->filter()
                ->values()
                ->all();

            $doc = Documentation::query()->updateOrCreate(
                ['slug' => $article['slug']],
                [
                    'category_id' => $category->id,
                    'title' => $article['title'],
                    'excerpt' => $article['excerpt'],
                    'content' => $article['content'],
                    'sort_order' => $article['sort_order'],
                    'status' => DocumentationStatus::Published,
                    'created_by' => $admin?->id,
                    'updated_by' => $admin?->id,
                    'published_at' => now(),
                ],
            );

            $doc->roles()->sync($roleIds);
            $catalogSlugs[] = $article['slug'];
        }

        Documentation::query()
            ->whereNotIn('slug', $catalogSlugs)
            ->whereHas('category', fn ($q) => $q->whereIn('slug', $activeSlugs))
            ->delete();

        foreach (FaqCatalog::entries() as $index => $faq) {
            Faq::query()->updateOrCreate(
                ['question' => $faq['question']],
                [
                    'answer' => $faq['answer'],
                    'sort_order' => $index + 1,
                    'status' => FaqStatus::Published,
                    'created_by' => $admin?->id,
                    'updated_by' => $admin?->id,
                ],
            );
        }

        $releaseNotes = [
            [
                'version' => '1.0.0',
                'title' => 'Initial Asset Management System',
                'content' => '<ul><li>Device inventory with types and statuses</li><li>Employee and department management</li><li>Role-based access control</li><li>Dashboard and basic reporting</li></ul>',
                'release_date' => '2026-01-15',
            ],
            [
                'version' => '1.1.0',
                'title' => 'Assignment Module Added',
                'content' => '<ul><li>Device assignment, transfer, and return workflows</li><li>Assignment history and audit trail</li><li>Employee device views on profiles</li></ul>',
                'release_date' => '2026-03-01',
            ],
            [
                'version' => '1.2.0',
                'title' => 'Maintenance Module Added',
                'content' => '<ul><li>Maintenance ticket creation and status workflow</li><li>Device In Repair status integration</li><li>Warranty monitoring and alerts</li><li>Device history reporting</li></ul>',
                'release_date' => '2026-05-01',
            ],
            [
                'version' => '1.3.0',
                'title' => 'Documentation Center Added',
                'content' => '<ul><li>Role-based documentation center with full knowledge base</li><li>FAQ module with search</li><li>Release notes publishing</li><li>Article version history and restore</li><li>Table of contents and article navigation</li></ul>',
                'release_date' => '2026-06-08',
            ],
        ];

        foreach ($releaseNotes as $note) {
            ReleaseNote::query()->updateOrCreate(
                ['version' => $note['version']],
                [
                    'title' => $note['title'],
                    'content' => $note['content'],
                    'release_date' => $note['release_date'],
                    'is_published' => true,
                    'created_by' => $admin?->id,
                    'updated_by' => $admin?->id,
                ],
            );
        }
    }
}
