<?php

namespace App\Repository;

use App\Entity\Conversation;
use App\Entity\Utilisateur;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Conversation>
 *
 * @method Conversation|null find($id, $lockMode = null, $lockVersion = null)
 * @method Conversation|null findOneBy(array $criteria, array $orderBy = null)
 * @method Conversation[]    findAll()
 * @method Conversation[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ConversationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Conversation::class);
    }

    /**
     * Récupère toutes les conversations d'un utilisateur
     */
    public function findConversationsForUser(Utilisateur $utilisateur): array
    {
        return $this->createQueryBuilder('c')
            ->innerJoin('c.participants', 'p')
            ->andWhere('p.id = :userId')
            ->setParameter('userId', $utilisateur->getId())
            ->orderBy('c.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Récupère une conversation entre deux utilisateurs (ou la crée si elle n'existe pas)
     */
    public function findOrCreateConversation(Utilisateur $utilisateur1, Utilisateur $utilisateur2): ?Conversation
    {
        $qb = $this->createQueryBuilder('c');
        $qb->innerJoin('c.participants', 'p1')
            ->innerJoin('c.participants', 'p2')
            ->andWhere('p1.id = :user1Id')
            ->andWhere('p2.id = :user2Id')
            ->setParameter('user1Id', $utilisateur1->getId())
            ->setParameter('user2Id', $utilisateur2->getId())
            ->setMaxResults(1);

        $conversation = $qb->getQuery()->getOneOrNullResult();

        return $conversation;
    }

    /**
     * Récupère les conversations avec des messages non lus pour un utilisateur
     */
    public function findUnreadConversationsForUser(Utilisateur $utilisateur): array
    {
        return $this->createQueryBuilder('c')
            ->innerJoin('c.participants', 'p')
            ->innerJoin('c.messages', 'm')
            ->andWhere('p.id = :userId')
            ->andWhere('m.destinataire = :user')
            ->andWhere('m.lu = false')
            ->setParameter('userId', $utilisateur->getId())
            ->setParameter('user', $utilisateur)
            ->groupBy('c.id')
            ->orderBy('c.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }
} 