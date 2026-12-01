<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Course;
use App\Entity\Level;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use Symfony\Component\String\Slugger\AsciiSlugger;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');
        $slugger = new AsciiSlugger();

        $categories = [];
        foreach (['Développement web', 'Design graphique', 'Photographie', 'Musique'] as $name) {
            $category = (new Category())
                ->setName($name)
                ->setDescription($faker->sentence(10));
            $manager->persist($category);
            $categories[] = $category;
        }

        $levels = [];
        $levelData = [
            'Débutant' => "Aucune connaissance n'est nécessaire.",
            'Intermédiaire' => 'Avoir suivi une formation de base.',
            'Avancé' => 'Bonne maîtrise des bases exigée.',
        ];
        foreach ($levelData as $name => $prerequisite) {
            $level = (new Level())
                ->setName($name)
                ->setPrerequisite($prerequisite);
            $manager->persist($level);
            $levels[] = $level;
        }

        for ($i = 1; $i <= 12; $i++) {
            $name = ucfirst($faker->words(3, true));
            $course = (new Course())
                ->setName($name)
                ->setSlug($slugger->slug($name . ' ' . $i)->lower()->toString())
                ->setSmallDescription($faker->sentence(15))
                ->setFullDescription(implode("\n\n", $faker->paragraphs(4)))
                ->setDuration($faker->numberBetween(2, 40) . ' heures')
                ->setPrice($faker->randomFloat(2, 49, 499))
                ->setCreatedAt(\DateTimeImmutable::createFromMutable($faker->dateTimeBetween('-6 months')))
                ->setIsPublished(true)
                ->setCategory($faker->randomElement($categories))
                ->setLevel($faker->randomElement($levels))
                ->setImage('php.jpg')
                ->setProgram('php.pdf');
            $manager->persist($course);
        }

        $manager->flush();
    }
}
