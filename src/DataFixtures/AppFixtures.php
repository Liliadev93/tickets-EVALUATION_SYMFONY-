<?php

namespace App\DataFixtures;

use App\Entity\Categorie;
use App\Entity\Etat;
use App\Entity\Responsable;
use App\Entity\Ticket;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    // Pour crypter les mots de passe
    public function __construct(private UserPasswordHasherInterface $passwordHasher) {}

    public function load(ObjectManager $manager): void
    {
        //Catégories 
        $nomsCategories = ['Incident', 'Panne', 'Evolution', 'Anomalie', 'Information'];

        foreach ($nomsCategories as $nom) {
            $categorie = new Categorie();
            $categorie->setNom($nom);
            $manager->persist($categorie);
            // On mémorise la catégorie sous une étiquette pour la retrouver plus bas
            $this->addReference('categorie_' . $nom, $categorie);
        }

        // Etats 
        $nomsEtats = ['Nouveau', 'Ouvert', 'Résolu', 'Fermé'];

        foreach ($nomsEtats as $nom) {
            $etat = new Etat();
            $etat->setNom($nom);
            $manager->persist($etat);
            $this->addReference('etat_' . $nom, $etat);
        }

        // Responsables 
        $nomsResponsables = ['Sophie Martin', 'Karim Durand'];

        foreach ($nomsResponsables as $index => $nom) {
            $responsable = new Responsable();
            $responsable->setNom($nom);
            $manager->persist($responsable);
            // Etiquettes exemple: responsable_0, responsable_1
            $this->addReference('responsable_' . $index, $responsable);
        }

        // Tickets 

        // Ticket 1 : nouveau, pas encore de responsable
        $ticket1 = new Ticket();
        $ticket1->setAuteur('client1@exemple.fr');
        $ticket1->setDateOuverture(new \DateTimeImmutable());   // date du jour
        $ticket1->setDescription('Le site affiche une erreur 500 à la connexion.');
        $ticket1->setCategorie($this->getReference('categorie_Incident', Categorie::class));
        $ticket1->setEtat($this->getReference('etat_Nouveau', Etat::class));
        $manager->persist($ticket1);

        // Ticket 2 : ouvert, avec un responsable
        $ticket2 = new Ticket();
        $ticket2->setAuteur('client2@exemple.fr');
        $ticket2->setDateOuverture(new \DateTimeImmutable('-3 days'));
        $ticket2->setDescription('Le formulaire de contact n\'envoie plus de mail.');
        $ticket2->setCategorie($this->getReference('categorie_Panne', Categorie::class));
        $ticket2->setEtat($this->getReference('etat_Ouvert', Etat::class));
        $ticket2->setResponsable($this->getReference('responsable_0', Responsable::class));
        $manager->persist($ticket2);

        // Ticket 3 : fermé, avec une date de clôture
        $ticket3 = new Ticket();
        $ticket3->setAuteur('client3@exemple.fr');
        $ticket3->setDateOuverture(new \DateTimeImmutable('-10 days'));
        $ticket3->setDateCloture(new \DateTimeImmutable('-2 days'));
        $ticket3->setDescription('Demande d\'ajout d\'un filtre par date sur la liste.');
        $ticket3->setCategorie($this->getReference('categorie_Evolution', Categorie::class));
        $ticket3->setEtat($this->getReference('etat_Fermé', Etat::class));
        $ticket3->setResponsable($this->getReference('responsable_1', Responsable::class));
        $manager->persist($ticket3);

        // Utilisateurs 

        // Admin: peut tout gérer
        $admin = new User();
        $admin->setEmail('admin@tickets.fr');
        $admin->setRoles(['ROLE_ADMIN']);
        // Le mot de passe est crypté avant d'être enregistré
        $admin->setPassword($this->passwordHasher->hashPassword($admin, 'Admin123!'));
        $manager->persist($admin);

        // Staff : peut seulement voir les tickets et changer leur état
        $staff = new User();
        $staff->setEmail('staff@tickets.fr');
        $staff->setRoles(['ROLE_STAFF']);
        $staff->setPassword($this->passwordHasher->hashPassword($staff, 'Staff123!'));
        $manager->persist($staff);

        // tout est envoyé en base d'un coup
        $manager->flush();
    }
}
