<?php

namespace App\Domain;
use App\Domain\Date;
use App\Models\UserRequesting as User;

class ClientTrazability
{
    private function __construct(
        private Date $dateCreate,
        private Date $lastDateUpdate,
        private User $user,
        private bool $isByNewSystem  = true
    )
    {
    }
    public function getDateCreate(): Date
    {
        return $this->dateCreate;
    }

    public function getLastDateUpdate(): Date
    {
        return $this->lastDateUpdate;
    }

    public function getUser(): User
    {
        return $this->user;
    }

    public function isByNewSystem(): bool
    {
        return $this->isByNewSystem;
    }
    //setters
    public function updateLastDate(Date $lastDateUpdate): void
    {
        $this->lastDateUpdate = $lastDateUpdate;
    }
    public function updateUser(User $user): void
    {
        $this->user = $user;
    }
    public static function new(User $user ): self
    {
        return new self(
            dateCreate: Date::now(),
            lastDateUpdate: Date::now(),
            user: $user,
            isByNewSystem: true
        );
    }
}