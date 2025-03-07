<?php

namespace App\DataFixtures;

use App\Entity\Employe;
use App\Entity\Service;
use DateTime;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

use Faker\Factory;

class EmployeFixture extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        // $product = new Product();
        // $manager->persist($product);

        $faker = Factory::create( "fr_FR" );

        $poste = [ "Secrétaire" , "Commercial" , "Chef de projet" , "Développeur" , "Administrateur réseau" , "Chef de service" , "DRH" ];
        $nbPostes = count( $poste ) - 1;

        for( $i = 0 ; $i < 50 ; $i++ ) {

            $employe = new Employe();

            $employe->setPrenom( $faker->firstName() )
            ->setNom( $faker->lastName() )
            ->setTelephone( $faker->phoneNumber() )
            ->setEmail( $faker->email() )
            ->setAdresse( $faker->address() )
            ->setPoste( $poste[ random_int( 0 , $nbPostes ) ] )
            ->setSalaire( random_int( 1801 , 3000 ) )
            ->setDtNaissance( new DateTime( $faker->date( "d-m-Y" ) ) )
            ->setIsactive( random_int( 0 , 1 ) )
            ->setService( $this->getReference( "service_". $faker->numberBetween( 0 , 6 ) , Service::class ) );

            $manager->persist( $employe );
        }

        $manager->flush();
    }

    public function getDependencies(): array {
         return(
             [ ServiceFixture::class ]
         );
    }
}

?>
