<?php

namespace App\DataFixtures;

use App\Entity\ImageVoiture;
use App\Entity\Marque;
use App\Entity\Voiture;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // $product = new Product();
        // $manager->persist($product);
        $faker = Factory::create();
        $marques =[
            'Porsche',
            'Ferrari',
            'Lamborghini',
            'Mercedes',
            'BMW',
            'Audi',
            'Bugatti',
            'Rolls Royce',

        ];
        $myMarques = [];

    

        foreach($marques as $m){
            $marque = new Marque();
            $marque->setNom($m);
            $manager->persist($marque);
            $myMarques[] = $marque;
        }
        for($i = 1; $i <= 30; $i++){
            $voiture = new Voiture();$title = $faker->sentence();
            $imageCover = 'https://picsum.photos/id/'.$i.'/1000/350';
            $description = $faker->paragraph(2);
            $voiture->setModele("Voiture $i")
                    ->setMarque($faker->randomElement($myMarques))
                    ->setDescription($description)
                    ->setImageCover($imageCover)
                    ->setPrix(mt_rand(90000, 10000000))
                    ->setCarburant(
                $faker->randomElement([
                    'Essence',
                    'Diesel',
                    'Hybride',
                    'Electrique'
                ])
            )       ->setDateCirculation(
                        $faker->dateTimeBetween('-20 years', 'now')
                    )
                    ->setKm(
                        $faker->numberBetween(5000, 200000)
                    )
                    ->setCylindre(
                        $faker ->numberBetween(1, 100)
                    )
                    ->setPuissance(
                        $faker->numberBetween(50, 1000)
                    )
                    ->setTransmission(
                        $faker->randomElement([
                            'Manuelle',
                            'Automatique'
                        ])
                    )
                    ->setOptions(
                        $faker->randomElement([
                            'GPS',
                            'Climatisation',
                            'Toit ouvrant',
                            'Caméra de recul',
                            'Sièges chauffants',
                            'Bluetooth',
                            'Régulateur de vitesse',
                            'Système audio haut de gamme'
                        ])
                    )
                    ->setNbrProprietaire(
                        $faker->numberBetween(1, 5)
                    )
                    ->setSlug($faker->slug());
            for($j = 1; $j <= mt_rand(2, 5); $j++){
                $image = new ImageVoiture();
                $image->setCaption($faker->sentence())
                      ->setUrl('https://picsum.photos/id/'.mt_rand(1, 100).'/1000/350')
                      ->setVoiture($voiture);
                $manager->persist($image);
                    
            }
        
        $manager->persist($voiture);
        }   
        
        
        $manager->flush();
    }
}
