<?php

namespace Tests\Feature;

use App\Filament\Resources\CustomerResource;
use App\Filament\Resources\CustomerResource\Pages\CustomerBoard;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CrmSidebarNavigationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['app.env' => 'local']);

        $this->actingAs(User::factory()->admin()->create(['name' => 'Admin']));
    }

    protected function sidebarLinks(): array
    {
        $html = $this->get('/admin')->assertSuccessful()->getContent();

        preg_match_all('/<a\s[^>]*href="([^"]+)"[^>]*>(.*?)<\/a>/s', $html, $matches, PREG_SET_ORDER);

        $links = [];

        foreach ($matches as $match) {
            $label = trim(preg_replace('/\s+/', ' ', strip_tags($match[2])));

            if ($label !== '') {
                $links[] = ['label' => $label, 'url' => $match[1]];
            }
        }

        return $links;
    }

    protected function sidebarIndexFor(string $urlSuffix): ?int
    {
        foreach ($this->sidebarLinks() as $index => $link) {
            if (str_ends_with($link['url'], $urlSuffix)) {
                return $index;
            }
        }

        return null;
    }

    public function test_sidebar_has_a_crm_link_pointing_at_the_board(): void
    {
        $links = $this->sidebarLinks();

        $urls = array_column($links, 'url');
        $labels = array_column($links, 'label');

        $this->assertContains('CRM', $labels);
        $this->assertTrue(
            (bool) preg_grep('#/admin/customers/board$#', $urls),
            'No sidebar link points at /admin/customers/board'
        );
    }

    public function test_crm_link_sits_above_the_customer_list_within_the_group(): void
    {
        $crmIndex = $this->sidebarIndexFor('/admin/customers/board');
        $customersIndex = $this->sidebarIndexFor('/admin/customers');

        $this->assertNotNull($crmIndex, 'CRM link missing from sidebar');
        $this->assertNotNull($customersIndex, 'Customer list link missing from sidebar');
        $this->assertLessThan($customersIndex, $crmIndex);
    }

    public function test_crm_link_shows_the_customer_count_as_a_badge(): void
    {
        Customer::factory()->count(3)->create();

        $html = $this->get('/admin')->assertSuccessful()->getContent();

        preg_match('/<a\s[^>]*href="[^"]*\/admin\/customers\/board".*?<\/a>/s', $html, $match);

        $this->assertNotEmpty($match, 'CRM link missing from sidebar');
        $this->assertMatchesRegularExpression('/>\s*3\s*</', $match[0]);
    }

    protected function sidebarItemWrapperFor(string $urlSuffix): string
    {
        $html = $this->get('/admin')->assertSuccessful()->getContent();

        preg_match(
            '/<li[^>]*fi-sidebar-item[^>]*>\s*<a\s[^>]*href="[^"]*' . preg_quote($urlSuffix, '/') . '"/',
            $html,
            $match
        );

        return $match[0] ?? '';
    }

    public function test_crm_link_is_active_while_on_the_board(): void
    {
        $this->get(CustomerBoard::getUrl())->assertSuccessful();

        $wrapper = $this->sidebarItemWrapperFor('/admin/customers/board');

        $this->assertNotEmpty($wrapper, 'CRM link missing from sidebar');
        $this->assertStringContainsString('fi-active', $wrapper);
    }

    public function test_crm_link_is_not_active_on_other_admin_pages(): void
    {
        $this->get('/admin/products')->assertSuccessful();

        $wrapper = $this->sidebarItemWrapperFor('/admin/customers/board');

        $this->assertNotEmpty($wrapper, 'CRM link missing from sidebar');
        $this->assertStringNotContainsString('fi-active', $wrapper);
    }

    public function test_crm_board_route_still_resolves(): void
    {
        $this->get(CustomerResource::getUrl('board'))->assertSuccessful();
    }
}