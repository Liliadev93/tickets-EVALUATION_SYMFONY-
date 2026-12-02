<?php

namespace App\DataFixtures;

use App\Entity\Categorie;
use App\Entity\Etat;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // Liste des catégories demandées par l'énoncé
        $nomsCategories = ['Incident', 'Panne', 'Evolution', 'Anomalie', 'Information'];
        $nomsEtats = ['Nouveau', 'Ouvert', 'Résolu', 'Fermé'];

        // On crée une entité pour chaque nom
        foreach ($nomsCategories as $nom) {
            $categorie = new Categorie();
            $categorie->setNom($nom);
            $manager->persist($categorie);
        }
        foreach ($nomsEtats as $nom) {
            $etat = new Etat();
            $etat->setNom($nom);
            $manager->persist($etat);
        }

        $manager->flush();
    }
}
