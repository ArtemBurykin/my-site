<?php

namespace App\Tests\Controller;

use App\Entity\Portfolio\CaseItem;
use App\Entity\Portfolio\CaseTag;
use App\Tests\Traits\DependenciesTrait;
use DateTimeImmutable;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\DomCrawler\Crawler;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class CasesPageControllerTest extends WebTestCase
{
    use DependenciesTrait;

    private KernelBrowser $client;
    private CaseTag $php;
    private CaseTag $js;

    protected function setUp(): void
    {
        $this->client = static::createClient();

        $em = $this->getEntityManager();

        $this->php = (new CaseTag())->setTitle('PHP');
        $this->js = (new CaseTag())->setTitle('JS');
        $em->persist($this->php);
        $em->persist($this->js);

        $cases = [
            ['case 1', '2024-01-01', [$this->php]],
            ['case 2', '2024-02-01', [$this->js]],
            ['case 3', '2024-03-01', [$this->php, $this->js]],
            ['case 4', '2024-04-01', []],
            ['case 5', '2024-05-01', [$this->php]],
        ];

        foreach ($cases as [$description, $date, $tags]) {
            $case = (new CaseItem())
                ->setTitle('Title of '.$description)
                ->setSlug(str_replace(' ', '-', $description))
                ->setDescription($description)
                ->setDate(new DateTimeImmutable($date));
            foreach ($tags as $tag) {
                $case->addTag($tag);
            }
            $em->persist($case);
        }

        $em->flush();
        $em->clear();
    }

    public function testFirstPage()
    {
        $crawler = $this->client->request(Request::METHOD_GET, '/cases');

        $this->assertResponseIsSuccessful();
        $this->assertEquals('My cases', $crawler->filter('h1')->text());

        /* @see services.yaml::when@test::postsPerPage */
        $this->assertSame(['case 5', 'case 4'], $this->getDescriptions($crawler));
        $this->assertSame('01.05.2024', $crawler->filter('.case-item__date')->first()->text());
        $this->assertSame('Title of case 5', $crawler->filter('.case-item__title')->first()->text());
        $this->assertSame('/cases/case-5', $crawler->filter('.case-item__more')->first()->attr('href'));
        $this->assertSame('1 from 3', $crawler->filter('.pagination__count')->text());
        $this->assertSame(['JS', 'PHP'], $crawler->filter('.case-filter__tag')->each(fn (Crawler $n) => $n->text()));
    }

    public function testFilterByDatesIsInclusive()
    {
        $crawler = $this->client->request(Request::METHOD_GET, '/cases', [
            'dateFrom' => '2024-02-01',
            'dateTo' => '2024-03-01',
        ]);

        $this->assertResponseIsSuccessful();
        $this->assertSame(['case 3', 'case 2'], $this->getDescriptions($crawler));
        $this->assertSame('1 from 1', $crawler->filter('.pagination__count')->text());
        $this->assertSame('2024-02-01', $crawler->filter('input[name="dateFrom"]')->attr('value'));
    }

    public function testFilterByTagIsKeptByPagination()
    {
        $crawler = $this->client->request(Request::METHOD_GET, '/cases', [
            'dateFrom' => '',
            'dateTo' => '',
            'tags' => [$this->php->getId()],
        ]);

        $this->assertResponseIsSuccessful();
        $this->assertSame(['case 5', 'case 3'], $this->getDescriptions($crawler));
        $this->assertSame('1 from 2', $crawler->filter('.pagination__count')->text());
        // all the tags of the case are shown, not only the filtered one
        $this->assertCount(2, $crawler->filter('.case-item')->eq(1)->filter('.case-item__tag'));

        $crawler = $this->client->click($crawler->selectLink('Next >>')->link());

        $this->assertResponseIsSuccessful();
        $this->assertSame(['case 1'], $this->getDescriptions($crawler));
        $this->assertSame('2 from 2', $crawler->filter('.pagination__count')->text());
        $this->assertCount(1, $crawler->filter('.case-filter__tag input[checked]'));
    }

    public function testCaseWithSeveralSelectedTagsIsNotDuplicated()
    {
        $crawler = $this->client->request(Request::METHOD_GET, '/cases', [
            'dateTo' => '2024-03-31',
            'tags' => [$this->php->getId(), $this->js->getId()],
        ]);

        $this->assertResponseIsSuccessful();
        $this->assertSame(['case 3', 'case 2'], $this->getDescriptions($crawler));
        $this->assertSame('1 from 2', $crawler->filter('.pagination__count')->text());
    }

    public function testNothingFound()
    {
        $crawler = $this->client->request(Request::METHOD_GET, '/cases', ['dateFrom' => '2030-01-01']);

        $this->assertResponseIsSuccessful();
        $this->assertCount(0, $crawler->filter('.case-item'));
        $this->assertStringContainsString('No cases found.', $crawler->text());
        $this->assertCount(0, $crawler->filter('.pagination'));
    }

    public function testInvalidDate()
    {
        $this->client->request(Request::METHOD_GET, '/cases', ['dateFrom' => 'invalid']);

        $this->assertResponseStatusCodeSame(Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    /**
     * @return string[]
     */
    private function getDescriptions(Crawler $crawler): array
    {
        return $crawler->filter('.case-item__description')->each(fn (Crawler $node) => $node->text());
    }
}
