<?php

namespace Klsoft\Yii3CmsDemoData;

use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;
use Klsoft\Yii3CmsEntities\Data\Entities\Category;
use Klsoft\Yii3CmsEntities\Data\Entities\Nav;
use Klsoft\Yii3CmsEntities\Data\Nav\NavPosition;
use Klsoft\Yii3CmsEntities\Data\Entities\NavItem;
use Klsoft\Yii3CmsEntities\Data\Nav\NavItemType;
use Klsoft\Yii3CmsEntities\Data\Entities\Post;
use Klsoft\Yii3CmsEntities\Data\Entities\PostCategory;
use Klsoft\Yii3CmsEntities\Data\Entities\Slug;
use Klsoft\Yii3CmsEntities\Data\Entities\User;
use Klsoft\Yii3CmsEntities\Data\Post\PostStatus;
use Klsoft\Yii3CmsEntities\Data\Post\PostType;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Yiisoft\Cache\CacheInterface;
use Yiisoft\Yii\Console\ExitCode;

/** @api */
#[AsCommand(
    name: 'seed-demo-data',
    description: 'Seed demo data for the Yii3 CMS',
)]
final class SeedDemoDataCommand extends Command
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly CacheInterface         $siteCache
    ) {
        parent::__construct();
    }

    #[\Override]
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $symfonyStyle = new SymfonyStyle($input, $output);
        $symfonyStyle->title('Seed demo data for the Yii3 CMS');

        $user = $this->entityManager->find(User::class, 1);
        if ($user !== null) {
            $productsSlug = 'products';
            $products = $this->entityManager->find(Category::class, $productsSlug);
            if ($products === null) {
                $slug = new Slug();
                $slug->setId($productsSlug);
                $slug->setEntityClass(Category::class);

                $products = new Category();
                $products->setSlug($slug);
                $products->setName('Products');
                $products->setOrder(1);
                $products->setCreatedByUser($user);

                $this->entityManager->persist($slug);
                $this->entityManager->persist($products);
            }

            $category1Slug = 'category-1';
            $category1 = $this->entityManager->find(Category::class, $category1Slug);
            if ($category1 === null) {
                $slug = new Slug();
                $slug->setId($category1Slug);
                $slug->setEntityClass(Category::class);

                $category1 = new Category();
                $category1->setSlug($slug);
                $category1->setName('Category 1');
                $category1->setParent($products);
                $category1->setOrder(1);
                $category1->setCreatedByUser($user);

                $this->entityManager->persist($slug);
                $this->entityManager->persist($category1);
            }

            $category2Slug = 'category-2';
            $category2 = $this->entityManager->find(Category::class, $category2Slug);
            if ($category2 === null) {
                $slug = new Slug();
                $slug->setId($category2Slug);
                $slug->setEntityClass(Category::class);

                $category2 = new Category();
                $category2->setSlug($slug);
                $category2->setName('Category 2');
                $category2->setParent($products);
                $category2->setOrder(2);
                $category2->setCreatedByUser($user);

                $this->entityManager->persist($slug);
                $this->entityManager->persist($category2);
            }

            $product1Slug = 'product-1';
            $product1 = $this->entityManager->find(Post::class, $product1Slug);
            if ($product1 === null) {
                $slug = new Slug();
                $slug->setId($product1Slug);
                $slug->setEntityClass(Post::class);

                $product1 = new Post();
                $product1->setSlug($slug);
                $product1->setPostType(PostType::Post);
                $product1->setStatus(PostStatus::Active);
                $product1->setName('Product 1');
                $product1->setDateTime(new DateTimeImmutable());
                $product1->setContent('This content was generated as part of the seeded demo data.</br>You can edit it using the <a href="/admin/posts">admin panel</a>.');
                $product1->setCreatedByUser($user);

                $postCategory = new PostCategory();
                $postCategory->setPost($product1);
                $postCategory->setCategory($category1);

                $this->entityManager->persist($slug);
                $this->entityManager->persist($product1);
                $this->entityManager->persist($postCategory);
            }

            $product2Slug = 'product-2';
            $product2 = $this->entityManager->find(Post::class, $product2Slug);
            if ($product2 === null) {
                $slug = new Slug();
                $slug->setId($product2Slug);
                $slug->setEntityClass(Post::class);

                $product2 = new Post();
                $product2->setSlug($slug);
                $product2->setPostType(PostType::Post);
                $product2->setStatus(PostStatus::Active);
                $product2->setName('Product 2');
                $product2->setDateTime(new DateTimeImmutable());
                $product2->setContent('This content was generated as part of the seeded demo data.</br>You can edit it using the <a href="/admin/posts">admin panel</a>.');
                $product2->setCreatedByUser($user);

                $postCategory = new PostCategory();
                $postCategory->setPost($product2);
                $postCategory->setCategory($category2);

                $this->entityManager->persist($slug);
                $this->entityManager->persist($product2);
                $this->entityManager->persist($postCategory);
            }


            $aboutUsSlug = 'about-us';
            $aboutUs = $this->entityManager->find(Post::class, $aboutUsSlug);
            if ($aboutUs === null) {
                $slug = new Slug();
                $slug->setId($aboutUsSlug);
                $slug->setEntityClass(Post::class);

                $aboutUs = new Post();
                $aboutUs->setSlug($slug);
                $aboutUs->setPostType(PostType::Page);
                $aboutUs->setStatus(PostStatus::Active);
                $aboutUs->setName('About Us');
                $aboutUs->setDateTime(new DateTimeImmutable());
                $aboutUs->setContent('This content was generated as part of the seeded demo data.</br>You can edit it using the <a href="/admin/pages">admin panel</a>.');
                $aboutUs->setCreatedByUser($user);

                $this->entityManager->persist($slug);
                $this->entityManager->persist($aboutUs);
            }

            $topNavs = (array) $this->entityManager->createQueryBuilder()->select('n')
                ->from(Nav::class, 'n')
                ->where('n.position = :position')
                ->setParameter('position', NavPosition::Top)
                ->orderBy('n.order', 'ASC')
                ->getQuery()
                ->getResult();
            if (count($topNavs) === 0) {
                $nav = new Nav();
                $nav->setName('Top navigation');
                $nav->setPosition(NavPosition::Top);
                $nav->setOrder(1);
                $nav->setCreatedByUser($user);

                $navItemHome = new NavItem();
                $navItemHome->setName('Home');
                $navItemHome->setNavItemType(NavItemType::Url);
                $navItemHome->setValue('/');
                $navItemHome->setOrder(1);
                $navItemHome->setNav($nav);

                $navItemProducts = new NavItem();
                $navItemProducts->setName($products->getName());
                $navItemProducts->setNavItemType(NavItemType::Slug);
                $navItemProducts->setValue($productsSlug);
                $navItemProducts->setOrder(1);
                $navItemProducts->setNav($nav);

                $this->entityManager->persist($nav);
                $this->entityManager->persist($navItemHome);
                $this->entityManager->persist($navItemProducts);
            }

            $bottomNavs = (array) $this->entityManager->createQueryBuilder()->select('n')
                ->from(Nav::class, 'n')
                ->where('n.position = :position')
                ->setParameter('position', NavPosition::Bottom)
                ->orderBy('n.order', 'ASC')
                ->getQuery()
                ->getResult();
            if (count($bottomNavs) === 0) {
                $nav = new Nav();
                $nav->setName('Products');
                $nav->setPosition(NavPosition::Bottom);
                $nav->setOrder(1);
                $nav->setCreatedByUser($user);

                $navItemProduct1 = new NavItem();
                $navItemProduct1->setName($category1->getName());
                $navItemProduct1->setNavItemType(NavItemType::Slug);
                $navItemProduct1->setValue($category1Slug);
                $navItemProduct1->setOrder(1);
                $navItemProduct1->setNav($nav);

                $navItemProduct2 = new NavItem();
                $navItemProduct2->setName($category2->getName());
                $navItemProduct2->setNavItemType(NavItemType::Slug);
                $navItemProduct2->setValue($category2Slug);
                $navItemProduct2->setOrder(2);
                $navItemProduct2->setNav($nav);

                $this->entityManager->persist($nav);
                $this->entityManager->persist($navItemProduct1);
                $this->entityManager->persist($navItemProduct2);

                $nav = new Nav();
                $nav->setName('Company');
                $nav->setPosition(NavPosition::Bottom);
                $nav->setOrder(2);
                $nav->setCreatedByUser($user);

                $navItemAboutUs = new NavItem();
                $navItemAboutUs->setName($aboutUs->getName());
                $navItemAboutUs->setNavItemType(NavItemType::Slug);
                $navItemAboutUs->setValue($aboutUsSlug);
                $navItemAboutUs->setOrder(1);
                $navItemAboutUs->setNav($nav);

                $this->entityManager->persist($nav);
                $this->entityManager->persist($navItemAboutUs);
            }

            $this->entityManager->flush();

            $this->siteCache->psr()->clear();

            $symfonyStyle->success('The Yii3 CMS has been successfully seeded with demo data!');
        } else {
            $symfonyStyle->warning('The user that was created during initialization could not be found.');
        }

        return ExitCode::OK;
        ;
    }
}
