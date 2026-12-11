<?php

namespace App\Security\Voter;

use App\Entity\Livre;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Vote;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;
use Symfony\Component\Security\Core\User\UserInterface;

final class LivreVoter extends Voter
{
    public const EDIT = 'LIVRE_EDIT';
    public const VIEW = 'LIVRE_VIEW';
    public const CREATE = 'LIVRE_CREATE';
    public const DELETE = 'LIVRE_DELETE';
    public const LIST = 'LIVRE_LIST';
    public const LIST_ALL = 'LIVRE_LIST_ALL';

    protected function supports(string $attribute, mixed $subject): bool
    {
        return in_array($attribute, [self::CREATE, self::LIST_ALL, self::LIST]) ||
        (
            in_array($attribute, [self::EDIT, self::VIEW, self::DELETE])
            && $subject instanceof Livre
        );
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token, ?Vote $vote = null): bool
    {
        $user = $token->getUser();

        // if the user is anonymous, do not grant access
        if (!$user instanceof UserInterface) {
            $vote?->addReason('The user must be logged in to access this resource.');

            return false;
        }

        // ... (check conditions and return true to grant permission) ...
        switch ($attribute) {
            case self::EDIT:
                return $subject->getUser()->getId() === $user->getId();
            
            case self::LIST:
            case self::VIEW:
            case self::CREATE:
            //case self::LIST_ALL:
                    return true;
        }

        return false;
    }
}
