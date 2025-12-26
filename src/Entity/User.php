<?php

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\UniqueConstraint(name: 'UNIQ_IDENTIFIER_EMAIL', fields: ['email'])]
#[UniqueEntity(fields: ['email'], message: 'There is already an account with this email')]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public private(set) ?int $id = null;

    /**
     * @param string $email
     * @param string $password Le mot de passe DOIT déjà être haché ici
     * @param array $roles
     */
    public function __construct(
        #[ORM\Column(length: 180)]
        public private(set) string $email, // Supprimé readonly pour permettre updateEmail()

        #[ORM\Column(length: 255)]
        public private(set) string $password,

        #[ORM\Column(type: 'json')]
        public private(set) array $roles = [],
    ) {
    }

    /**
     * MÉTHODE STATIQUE POUR CRÉER UN UTILISATEUR AVEC HACHAGE
     * Usage: $user = User::create('test@test.com', '123456', $hasher);
     */
    public static function create(
        string $email, 
        string $plainPassword, 
        UserPasswordHasherInterface $hasher
    ): self {
        // 1. On crée une instance vide pour satisfaire le hasher
        $user = new self($email, '', []);
        
        // 2. On hache le mot de passe
        $hashedPassword = $hasher->hashPassword($user, $plainPassword);
        
        // 3. On retourne l'instance finale avec le bon mot de passe
        return new self($email, $hashedPassword);
    }

    public function updateEmail(string $newEmail): void
    {
        $this->email = $newEmail;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function changePassword(string $plainPassword, UserPasswordHasherInterface $hasher): void
    {
        $this->password = $hasher->hashPassword($this, $plainPassword);
    }

    public function getUserIdentifier(): string
    {
        return $this->email;
    }

    public function getRoles(): array
    {
        $roles = $this->roles;
        $roles[] = 'ROLE_USER';
        return array_unique($roles);
    }

    public function eraseCredentials(): void
    {
        // Nettoyage si nécessaire
    }

    public function __serialize(): array
    {
        $data = (array) $this;
        $data["\0".self::class."\0password"] = hash('crc32c', $this->password ?? '');
        return $data;
    }
}
