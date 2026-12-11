<?php

namespace App\Security\Voter;

use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Vote;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;
use Symfony\Component\Security\Core\User\UserInterface;

final class GenericVoter extends Voter
{
    public const EDIT = 'LIVRE_EDIT';
    public const VIEW = 'LIVRE_VIEW';
    public const CREATE = 'LIVRE_CREATE';
    public const DELETE = 'LIVRE_DELETE';
    public const LIST = 'LIVRE_LIST';
    public const LIST_ALL = 'LIST_ALL';

    protected function supports(string $attribute, mixed $subject): bool
    {
        $supportedAttributes = [self::CREATE, self::LIST_ALL, self::LIST, self::EDIT, self::VIEW, self::DELETE];

        if(!in_array($attribute, $supportedAttributes, true)) {
            return false;
        }

        if(in_array($attribute, [self::CREATE, self::VIEW, self::LIST, self::LIST_ALL], true)) {
            return true;
        }

        return is_object($subject) && method_exists($subject, 'getUser');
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
                $owner = $subject->getUser();
                if($owner === null) {
                    return false;
                }
                return $owner->getId() === $user->getId();

            case self::LIST:
            case self::VIEW:
            case self::CREATE:
            case self::DELETE:   
                return true;

            case self::LIST_ALL:
                $allowedRoles = ['ROLE_ADMIN', 'ROLE_MANAGER', 'ROLE_PDG'];
                return count(array_intersect($allowedRoles, $user->getRoles())) > 0;
                
        }

        return false;
    }
}
