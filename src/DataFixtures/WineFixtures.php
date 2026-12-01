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
                "name" => $faker->firstName,
                "year" => $faker->year,
                "grapes" => $faker->firstName,
                "country" => $faker->country,
                "region" => $faker->firstName,
                "description" => $faker->text,
                "picture" => $faker->firstName,
                "price" => $faker->number_format,
                "capacity" => $faker->number_format,
                "color" => $faker->firstName,
                "extra" => $faker->firstName,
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

            $manager->persist($wine);
        }


        $manager->flush();
    }
}
