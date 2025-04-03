<?php

namespace App\Controller;

use App\Entity\Conversation;
use App\Entity\Message;
use App\Entity\Utilisateur;
use App\Form\ConversationType;
use App\Form\MessageType;
use App\Repository\ConversationRepository;
use App\Repository\MessageRepository;
use App\Repository\UtilisateurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/messagerie')]
#[IsGranted('ROLE_USER')]
class MessagerieController extends AbstractController
{
    private EntityManagerInterface $entityManager;
    private ConversationRepository $conversationRepository;
    private MessageRepository $messageRepository;
    private UtilisateurRepository $utilisateurRepository;

    public function __construct(
        EntityManagerInterface $entityManager,
        ConversationRepository $conversationRepository,
        MessageRepository $messageRepository,
        UtilisateurRepository $utilisateurRepository
    ) {
        $this->entityManager = $entityManager;
        $this->conversationRepository = $conversationRepository;
        $this->messageRepository = $messageRepository;
        $this->utilisateurRepository = $utilisateurRepository;
    }

    #[Route('/', name: 'app_messagerie_index')]
    public function index(): Response
    {
        /** @var Utilisateur $utilisateur */
        $utilisateur = $this->getUser();
        $conversations = $this->conversationRepository->findConversationsForUser($utilisateur);

        return $this->render('messagerie/index.html.twig', [
            'conversations' => $conversations,
        ]);
    }

    #[Route('/nouvelle', name: 'app_messagerie_nouvelle')]
    public function nouvelleConversation(Request $request): Response
    {
        /** @var Utilisateur $utilisateur */
        $utilisateur = $this->getUser();
        $conversation = new Conversation();
        $conversation->setCreateur($utilisateur);
        $conversation->addParticipant($utilisateur);

        $form = $this->createForm(ConversationType::class, $conversation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $destinataire = $form->get('destinataire')->getData();
            $conversation->addParticipant($destinataire);

            $this->entityManager->persist($conversation);
            $this->entityManager->flush();

            return $this->redirectToRoute('app_messagerie_conversation', [
                'id' => $conversation->getId(),
            ]);
        }

        return $this->render('messagerie/nouvelle.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/conversation/{id}', name: 'app_messagerie_conversation')]
    public function conversation(Conversation $conversation, Request $request): Response
    {
        /** @var Utilisateur $utilisateur */
        $utilisateur = $this->getUser();

        // Vérifier que l'utilisateur est un participant de la conversation
        if (!$conversation->getParticipants()->contains($utilisateur)) {
            throw $this->createAccessDeniedException('Vous n\'avez pas accès à cette conversation.');
        }

        // Marquer les messages comme lus
        $messages = $this->messageRepository->findMessagesByConversation($conversation->getId());
        foreach ($messages as $message) {
            if ($message->getDestinataire() === $utilisateur && !$message->isLu()) {
                $message->setLu(true);
                $this->entityManager->persist($message);
            }
        }
        $this->entityManager->flush();

        // Formulaire pour envoyer un nouveau message
        $message = new Message();
        $message->setExpediteur($utilisateur);
        $message->setConversation($conversation);

        // Trouver le destinataire (l'autre participant)
        $destinataire = null;
        foreach ($conversation->getParticipants() as $participant) {
            if ($participant !== $utilisateur) {
                $destinataire = $participant;
                break;
            }
        }
        $message->setDestinataire($destinataire);

        $form = $this->createForm(MessageType::class, $message);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->entityManager->persist($message);
            $this->entityManager->flush();

            return $this->redirectToRoute('app_messagerie_conversation', [
                'id' => $conversation->getId(),
            ]);
        }

        return $this->render('messagerie/conversation.html.twig', [
            'conversation' => $conversation,
            'messages' => $messages,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/contacter/{id}', name: 'app_messagerie_contacter')]
    public function contacterUtilisateur(Utilisateur $destinataire, Request $request): Response
    {
        /** @var Utilisateur $utilisateur */
        $utilisateur = $this->getUser();

        // Vérifier si une conversation existe déjà entre ces deux utilisateurs
        $conversation = $this->conversationRepository->findOrCreateConversation($utilisateur, $destinataire);

        if (!$conversation) {
            // Créer une nouvelle conversation
            $conversation = new Conversation();
            $conversation->setCreateur($utilisateur);
            $conversation->setSujet('Conversation entre ' . $utilisateur->getNomUtilisateur() . ' et ' . $destinataire->getNomUtilisateur());
            $conversation->addParticipant($utilisateur);
            $conversation->addParticipant($destinataire);

            $this->entityManager->persist($conversation);
            $this->entityManager->flush();
        }

        return $this->redirectToRoute('app_messagerie_conversation', [
            'id' => $conversation->getId(),
        ]);
    }

    #[Route('/support', name: 'app_messagerie_support')]
    public function contacterSupport(Request $request): Response
    {
        /** @var Utilisateur $utilisateur */
        $utilisateur = $this->getUser();

        // Chercher un administrateur à contacter (utiliser any() pour inclure les super admin)
        $administrateur = $this->utilisateurRepository->findOneByRoleAdmin();
        
        if (!$administrateur) {
            // Créer un formulaire pour contacter le support par email si pas d'admin
            return $this->render('messagerie/support.html.twig', [
                'email_support' => 'support@prekar.fr',
                'telephone_support' => '+33 1 23 45 67 89',
                'no_admin' => true
            ]);
        }

        // Vérifier si une conversation existe déjà entre ces deux utilisateurs
        $conversation = $this->conversationRepository->findOrCreateConversation($utilisateur, $administrateur);

        if (!$conversation) {
            // Créer une nouvelle conversation
            $conversation = new Conversation();
            $conversation->setCreateur($utilisateur);
            $conversation->setSujet('Support - ' . $utilisateur->getNomUtilisateur());
            $conversation->addParticipant($utilisateur);
            $conversation->addParticipant($administrateur);

            $this->entityManager->persist($conversation);
            $this->entityManager->flush();
            
            // Ajouter un premier message automatique
            $message = new Message();
            $message->setExpediteur($administrateur);
            $message->setDestinataire($utilisateur);
            $message->setConversation($conversation);
            $message->setContenu("Bonjour et bienvenue au support de Prekar ! Comment pouvons-nous vous aider aujourd'hui ?");
            $message->setLu(false);
            
            $this->entityManager->persist($message);
            $this->entityManager->flush();
        }

        return $this->redirectToRoute('app_messagerie_conversation', [
            'id' => $conversation->getId(),
        ]);
    }
} 