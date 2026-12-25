<?php

namespace App\Tests\Controller;

use App\Entity\Portfolio\CaseItem;
use App\Entity\Portfolio\CaseTag;
use App\Tests\Traits\DependenciesTrait;
use DateTimeImmutable;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\DomCrawler\Crawler;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class CasePageControllerTest extends WebTestCase
{
    use DependenciesTrait;

    public function testNotFound()
    {
        $client = static::createClient();

        $client->request(Request::METHOD_GET, '/cases/other');

        $this->assertResponseStatusCodeSame(Response::HTTP_NOT_FOUND);
    }

    public function testSuccessful()
    {
        $client = static::createClient();

        $em = $this->getEntityManager();

        $php = (new CaseTag())->setTitle('PHP');
        $js = (new CaseTag())->setTitle('JS');
        $em->persist($php);
        $em->persist($js);
        $em->persist((new CaseItem())
            ->setTitle('My case')
            ->setSlug('my-case')
            ->setDate(new DateTimeImmutable('2024-05-01'))
            ->setDescription('case <b>text</b>')
            ->addTag($php)
            ->addTag($js));
        $em->persist((new CaseItem())->setTitle('Other case')->setSlug('other-case')->setDescription('other text'));

        $em->flush();
        $em->clear();

        $crawler = $client->request(Request::METHOD_GET, '/cases/my-case');

        $this->assertResponseIsSuccessful();
        $this->assertSame('My case', $crawler->filter('h1')->text());
        $this->assertCount(0, $crawler->filter('.case-item__title'));
        $this->assertSame('01.05.2024', $crawler->filter('.case-item__date')->text());
        $this->assertSame('case <b>text</b>', $crawler->filter('.case-item__description')->text());
        $this->assertEqualsCanonicalizing(
            ['PHP', 'JS'],
            $crawler->filter('.case-item__tag')->each(fn (Crawler $node) => $node->text())
        );
        $this->assertCount(0, $crawler->filter('.case-item__more'));
        $this->assertSame('My case | Artem Burykin', $crawler->filter('title')->text());
        $this->assertSame('case <b>text</b>', $crawler->filter('meta[name="description"]')->attr('content'));
    }
}
