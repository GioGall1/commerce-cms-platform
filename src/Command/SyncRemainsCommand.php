<?php
declare(strict_types=1);

namespace App\Command;

use App\Dto\Response\ActionFailedResponse;
use App\Entity\Product;
use App\Service\External1cService;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\Console\Command\Command;


/**
 * Команда для синхронизации товарных остатков с 1с
 *
 * Пример использования команды:
 * php bin/console app:sync-remains
 */
class SyncRemainsCommand extends Command
{
    private readonly ObjectManager $em;
    private InputInterface $input;
    private OutputInterface $output;
    private SymfonyStyle $io;


    public function __construct(private readonly ManagerRegistry          $managerRegistry,
                                private readonly EventDispatcherInterface $eventDispatcher,
                                private readonly External1cService        $external1cService,
    ) {
        $this->em = $managerRegistry->getManager();

        ini_set('memory_limit', '2G');
        set_time_limit(0);

        parent::__construct();

        $this->setName('app:sync-remains');
    }


    /**
     * Конфигурация команды
     */
    protected function configure(): void
    {
        $this
            ->setDescription('Команда для синхронизации товаров на сайте с 1с')
            ->setHelp(
                'Команда для синхронизации товаров на сайте с 1с' . PHP_EOL
            );
    }

    /**
     * Выполнение команды
     *
     *
     * @param InputInterface  $input
     * @param OutputInterface $output
     *
     * @return int
     */
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        // Синхронизируем остатки
        $this->syncRemains($input, $output);

        // Отключаем товары с остатком = 0
        $this->disableProductsWithoutRemain();

        // отключаем отсутствующие в 1с товары
        $this->disableMissingProducts();
        
        return Command::SUCCESS;
    }

    public function disableMissingProducts(): void
    {

        $siteProducts = $this->em->getRepository(Product::class)->findAll();
        $getProductsRemainsResponse = $this->external1cService->getProductsRemains();

        $nonExistProductInExternal1c = [];
        foreach ($siteProducts as $siteProduct)
        {
            $isProductExist = false;
            foreach ($getProductsRemainsResponse->products as $productResponse)
            {
                $searchNumber = $siteProduct->getSku() ?? '';
                $searchNumberPattern = preg_quote($searchNumber, '/');

                if (preg_match("/(?:^|\D)$searchNumberPattern(?:$|\D)/", $productResponse->productSku)) {
                    $isProductExist = true;
                    break;
                }
            }

            if (!$isProductExist) {
                $nonExistProductInExternal1c[] = $siteProduct->getSku();
                $siteProduct->setIsActive(false);
                $siteProduct->setAvailableForPurchase(false);
                $siteProduct->setAvailableInStock(0);

                $this->em->persist($siteProduct);
            }
        }

        $this->em->flush();

        $this->io->info('Отключены товары которые есть на сайте, но нет в 1с:');
        $this->io->listing($nonExistProductInExternal1c);
        $this->io->info('Всего отсутствующий в 1с товаров: '. count($nonExistProductInExternal1c));
    }


    /**
     * Синхронизировать остатки с 1с
     *
     *
     */
    public function syncRemains(InputInterface $input, OutputInterface $output): bool
    {
        $this->input = $input;
        $this->output = $output;

        $this->io = new SymfonyStyle($input, $output);

        $external1cGetProductsRemainsResponse = $this->external1cService->getProductsRemains();

        if ($external1cGetProductsRemainsResponse instanceof ActionFailedResponse) {
            var_dump($external1cGetProductsRemainsResponse);

            return false;
        }

        $this->io->section('Синхронизируем остатки');
        $this->io->progressStart($external1cGetProductsRemainsResponse->totalProducts);
        /**  Кол-во синхронизированных продуктов */
        $numProductSync = 0;
        /** Не найденные продукты  */
        $productNotSync = [];

        foreach ($external1cGetProductsRemainsResponse->products as $productResponse)
        {
            $products = [];
            /** @var Product[] $products */
            $product = $this->em->getRepository(Product::class)->findOneBy(
                [
                    'external1cId' => $productResponse->productGUID,
                ]
            );

            if (!empty($product)) {
                $products[] = $product;
            }

            if (count($products) == 0)
            {
                /** @var Product[] $productArray */
                $products = $this->em->getRepository(Product::class)->findBy(
                    [
                        'sku' => $productResponse->productSku,
                    ]
                );

                if (count($products) == 0)
                {

// todo: скорректировать поиск по артикулу
//                    $searchNumber = $siteProduct->getSku() ?? '';
//                    $searchNumberPattern = preg_quote($searchNumber, '/');
//
//                    if (preg_match("/(?:^|\D)$searchNumberPattern(?:$|\D)/", $productResponse->productSku)) {
//                        $isProductExist = true;
//                        break;
//                    } else {
//                        $isProductExist = false;
//                    }


                    $_sku = explode('/', $productResponse->productSku);
                    foreach ($_sku as $_s)
                    {
                        /** @var Product[] $productArray */
                        $_products = $this->em->getRepository(Product::class)->findBy([
                                'sku' => trim($_s),
                            ]
                        );
                        if (!empty($_products)) {
                            $products = array_merge($products, $_products);
                        }
                    }
                }
            }

            if (empty($products)) {
                $productNotSync[] = $productResponse->productSku;
                continue;
            } else {
                foreach ($products as $product)
                {
                    $product->setAvailableInStock($productResponse->amount);
                    $product->setAvailableForPurchase(true);
                    $product->setIsActive(true);
                    $product->setExternal1cId($productResponse->productGUID);
                    $this->em->persist($product);
                    $this->em->flush();
                }
                $numProductSync++;
            }
            $this->io->progressAdvance();
        }


        $this->io->progressFinish();
        $this->io->success('Товарные остатки успешно синхронизированы с 1с.');
        $this->io->info('Синхронизировано: '.$numProductSync.' товаров.');
        $this->io->info('Отсутствует на сайте '. count($productNotSync) . ' товаров');
        // $io->listing($productNotSync);

        if ($this->disableNotSyncProducts()) {
            $this->io->info('Товары которые не удалось синхронизировать деактивированы');
        }


        return true;
    }

    /**
     * Деактивируем и убираем возможность покупать товары которые не удалось синхронизировать
     *
     * @param array $skuProductsNotSync
     *
     * @return bool
     */
    public function disableNotSyncProducts(array $skuProductsNotSync = []): bool
    {
        foreach ($skuProductsNotSync as $productSku)
        {
            /** @var Product $productArray */
            $product = $this->em->getRepository(Product::class)->findOneBy(
                [
                    'sku' => $productSku,
                ]
            );

            if ($product) {
                $product->setIsActive(false);
                $product->setAvailableForPurchase(false);
            }

            $this->em->persist($product);
        }

        $this->em->flush();

        return true;
    }

    /**
     * Активировать продукты с остатком > 0 и отключит с остатком = 0
     */
    private function disableProductsWithoutRemain(): void
    {
        /** @var Product[] $products */
        $products = $this->em->getRepository(Product::class)->findAll();

        foreach ($products as $product)
        {
            if (!empty($product->getExternal1cId())) {
                $product->setIsActive(true);
                $product->setAvailableForPurchase(true);
            }

//            if ($product->getAvailableInStock() > 0 && $product->getPrice() > 0) {
//                $product->setIsActive(true);
//                $product->setAvailableForPurchase(true);
//            } else {
//                $product->setIsActive(false);
//                $product->setAvailableForPurchase(false);
//            }

            $this->em->persist($product);
        }

        $this->em->flush();
    }
}