<?php

namespace App\Repository;

use App\Entity\Categoria;
use App\Entity\Produto;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Produto>
 */
class ProdutoRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Produto::class);
    }

    /**
     * Lista os produtos da vitrine, opcionalmente filtrando por categoria.
     *
     * O filtro usa parâmetro vinculado (:categoria), nunca concatenação de
     * string, então o valor vindo da URL não vira SQL.
     *
     * @return Produto[]
     */
    public function findByCategoria(?Categoria $categoria = null): array
    {
        $queryBuilder = $this->createQueryBuilder('produto')
            // Traz a categoria no mesmo SELECT e evita uma query por produto no Twig.
            ->addSelect('categoria')
            ->innerJoin('produto.categoria', 'categoria')
            ->orderBy('produto.nome', 'ASC');

        if (null !== $categoria) {
            $queryBuilder
                ->andWhere('produto.categoria = :categoria')
                ->setParameter('categoria', $categoria);
        }

        return $queryBuilder->getQuery()->getResult();
    }

//    /**
//     * @return Produto[] Returns an array of Produto objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('p')
//            ->andWhere('p.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('p.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Produto
//    {
//        return $this->createQueryBuilder('p')
//            ->andWhere('p.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
