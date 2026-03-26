<?php

namespace App\Repository;

use App\Entity\SoftwareVersion;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class SoftwareVersionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, SoftwareVersion::class);
    }

    /**
     * Find a matching software version entry given the version string and hardware flags.
     *
     * @param string $version    The version string entered by the customer (leading "v" already stripped)
     * @param bool   $isLci      Whether the hardware is LCI
     * @param string $lciHwType  For LCI hardware: "CIC", "NBT", or "EVO"
     */
    public function findMatch(string $version, bool $isLci, string $lciHwType): ?SoftwareVersion
    {
        $qb = $this->createQueryBuilder('sv')
            ->where('LOWER(sv.systemVersion) = LOWER(:version)')
            ->andWhere('sv.isLci = :isLci')
            ->setParameter('version', $version)
            ->setParameter('isLci', $isLci);

        if ($isLci && $lciHwType !== '') {
            $qb->andWhere('sv.lciHwType = :lciHwType')
               ->setParameter('lciHwType', $lciHwType);
        }

        return $qb->setMaxResults(1)->getQuery()->getOneOrNullResult();
    }

    /**
     * Return all versions ordered by name then system version.
     *
     * @return SoftwareVersion[]
     */
    public function findAllOrdered(): array
    {
        return $this->createQueryBuilder('sv')
            ->orderBy('sv.name', 'ASC')
            ->addOrderBy('sv.systemVersion', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
