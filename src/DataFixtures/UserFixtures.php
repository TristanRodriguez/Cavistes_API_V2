<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixtures extends Fixture
{
    public UserPasswordHasherInterface $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher) {
        
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');

        //dd($faker);

        $data = [];
           
        for($i=0;$i<100;$i++) {
            $data[] = [
                "login" => $faker->userName,
                "roles" => ($i %2 == 0) ? ["ROLE_ADMIN"] : ["ROLE_USER"],
                "password" => "epfc",
                "firstname" => $faker->firstName,
                "lastname" => $faker->lastName,
            ];
        }
        

        foreach($data as $row) {
            $user = new User();
            $user->setLogin($row["login"]);
            $user->setRoles($row["roles"]);
            $user->setPassword($this->passwordHasher->hashPassword($user, $row["password"]));
            $user->setFirstname($row["firstname"]);
            $user->setLastname($row["lastname"]);
        
            $manager->persist($user);
        }

        $manager->flush();
    }
}
