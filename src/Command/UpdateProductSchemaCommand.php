<?php
declare(strict_types=1);

namespace App\Command;

use App\Entity\OrderItem;
use App\Entity\Product;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;


/**
 * Команда для коррекции цены товаров
 */
class UpdateProductSchemaCommand extends Command
{
    private readonly ObjectManager $em;
    private readonly InputInterface $input;
    private readonly OutputInterface $output;

    public function __construct(
        private readonly ManagerRegistry $managerRegistry,
    )
    {
        $this->em = $this->managerRegistry->getManager();

        ini_set('memory_limit', '2G');
        set_time_limit(0);

        parent::__construct();

        $this->setName('app:fix-products-schema');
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
     */
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $io->section('корректируем цены на товары');
        $this->updateProduct();

        //$io->section('корректируем цены на товары в заказах');
        //$this->updateOrderItem();

        return Command::SUCCESS;
    }

    public function updateProduct(): void
    {
        /** @var Product[] $products */
        $products = $this->em->getRepository(Product::class)->findAll();

        try {
            $i = 0;
            foreach ($products as $product)
            {
                if ($product->getOldPrice() > 0)
                {
                    $oldPrice = $product->getOldPrice();
                    $price = $product->getPrice();

                    var_dump($price);
                    var_dump($oldPrice);

                    $product->setPrice($oldPrice);
                    $product->setDiscountedPrice($price);

                    $this->em->persist($product);

                    ++$i;
                    if (($i % 20) === 0) {
                        $this->em->flush();

                    }
                }
            }

            $this->em->flush();
        } catch (\Throwable $e) {
            dump($e);
        }
    }

    public function updateOrderItem(): void
    {
        /** @var OrderItem[] $orderItems */
        $orderItems = $this->em->getRepository(OrderItem::class)->findAll();


        try {
            $i = 0;
            foreach ($orderItems as $orderItem)
            {

                if ($orderItem->getOldPrice() > 0)
                {
                    $oldPrice = $orderItem->getOldPrice();
                    $price = $orderItem->getPrice();

                    var_dump($price);
                    var_dump($oldPrice);

                    $orderItem->setPrice($oldPrice);
                    $orderItem->setPurchasePrice($price);

                    $this->em->persist($orderItem);

                } else {
                    $price = $orderItem->getPrice();
                    $orderItem->setPrice($price);
                    $orderItem->setPurchasePrice($price);
                    var_dump($price);
                    $this->em->persist($orderItem);


                }

                ++$i;
                if (($i % 20) === 0) {
                    $this->em->flush();

                }
            }

            $this->em->flush();
        } catch (\Throwable $e) {
            dump($e);
        }
    }
}