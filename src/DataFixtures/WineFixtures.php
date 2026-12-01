<?php

namespace App\DataFixtures;

use App\Entity\Wine;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class WineFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {

        $faker = Factory::create('fr_FR');

        //dd($faker);

        $data = [
            [
                "name" => $faker->,
                "year" => $faker->,
                "grapes" => $faker->,
                "country" => $faker->,
                "region" => $faker->,
                "description" => $faker->,
                "picture" => $faker->,
                "price" => $faker->,
                "capacity" => $faker->,
                "color" => $faker->,
                "extra" => $faker->,
            ]
        ];

        foreach($data as $row) {
            $wine = new Wine();
            $wine->setName($row['name']);
            $wine->setYear($row['year']);
            $wine->setGrapes($row['grapes']);
            $wine->setCountry($row['country']);
            $wine->setRegion($row['region']);
            $wine->setDescription($row['description']);
            $wine->setPicture($row['picture']);
            $wine->setPrice($row['price']);
            $wine->setCapacity($row['capacity']);
            $wine->setColor($row['color']);
            $wine->setExtra($row['extra']);
        }
        
        // $product = new Product();
        // $manager->persist($product);

        $manager->flush();
    }
}
