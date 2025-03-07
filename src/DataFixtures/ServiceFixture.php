<?php

namespace App\DataFixtures;

use App\Entity\Service;
use DateTime;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

use Faker\Factory;

class ServiceFixture extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create( "fr_FR" );

        for( $i = 0 ; $i < 7 ; $i++ ) {

            $service = new Service();

            $service->setNom( $faker->text( 20 ) )
            ->setDescription( $faker->realText( 100 ) )
            ->setDtCreation( new DateTime( $faker->date( "d-m-Y" ) ) );
            
            $manager->persist( $service );

            $this->addReference( "service_$i" , $service );
        }

        $manager->flush();
    }
}

?>